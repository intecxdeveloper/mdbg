<?php

namespace App\Http\Controllers;

use App\Services\AssessmentLotSnapService;
use App\Services\PostgisLayerService;
use App\Services\SmartAssessmentService;
use App\Support\KawasanOperasiBoundary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as LaravelResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Throwable;

class SmartAssessmentDataController extends Controller
{
    private const LAYERS = [
        'penilaian' => 'MDBG:Penilaian',
        'cbk' => 'MDBG:CBK',
    ];

    private const WMS_LAYERS = [
        'cbk' => 'MDBG:CBK',
        'penilaian' => 'MDBG:Penilaian',
        'jalan_mdbg' => 'MDBG:Jalan_MDBG',
        'sungai' => 'MDBG:Sungai_MDBG',
        'negeri' => 'MDBG:Daerah_Perak',
        'daerah' => 'MDBG:Daerah_MDBG',
        'mukim' => 'MDBG:Mukim_MDBG',
        'kawasan_operasi' => 'MDBG:kaw_oper_shp',
        'taman' => 'MDBG:Taman_MDBG',
        'guna_semasa' => 'MDBG:gunatanah_semasa_shp',
        'guna_zoning' => 'MDBG:gunatanah_zoning_shp',
        'lot_ndcdb' => 'MDBG:LOT_NDCDB_MDBG',
    ];

    public function __construct(
        protected SmartAssessmentService $service,
        protected KawasanOperasiBoundary $kawasanOperasi,
        protected AssessmentLotSnapService $lotSnap
    ) {
    }

    public function lotSnap(): JsonResponse
    {
        $payload = $this->lotSnap->payload();
        $lots = [];
        $akaun = [];
        $points = [];

        foreach ((array) ($payload['points'] ?? []) as $key => $row) {
            if (! is_array($row)) {
                continue;
            }
            $upi = trim((string) ($row['upi'] ?? ''));
            if ($upi === '') {
                $upi = sprintf('%.5f,%.5f', (float) ($row['lat'] ?? 0), (float) ($row['lng'] ?? 0));
            }
            if (! isset($lots[$upi])) {
                $lots[$upi] = [
                    'lat' => $row['lat'] ?? null,
                    'lng' => $row['lng'] ?? null,
                    'lot' => $row['lot'] ?? null,
                    'upi' => $row['upi'] ?? $upi,
                    'akaun' => [],
                ];
            }
            if (str_starts_with($key, 'T') && $lots[$upi]['akaun'] === []) {
                $lots[$upi]['akaun'][] = $key;
            }
            $akaun[$key] = $upi;
            $points[$key] = [
                'lat' => $row['lat'] ?? null,
                'lng' => $row['lng'] ?? null,
                'lot' => $row['lot'] ?? null,
                'upi' => $row['upi'] ?? $upi,
                'primary' => ($row['primary'] ?? true) !== false,
            ];
        }

        return response()->json([
            'enabled' => $this->lotSnap->isEnabled(),
            'lots' => $lots,
            'akaun' => $akaun,
            'points' => $points,
            'edits' => $this->lotSnap->manualEdits(),
        ]);
    }

    public function saveTaksiranPoint(Request $request): JsonResponse
    {
        $data = $request->validate([
            'no_akaun' => ['required', 'string', 'max:40'],
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $this->lotSnap->saveManualEdit(
            $data['no_akaun'],
            (float) $data['lat'],
            (float) $data['lng']
        );

        return response()->json(['ok' => true]);
    }

    public function kawasanOperasiBoundary(): JsonResponse
    {
        return response()->json($this->kawasanOperasi->geojson());
    }

    public function config(): JsonResponse
    {
        return response()->json($this->service->config());
    }

    public function dashboard(): JsonResponse
    {
        try {
            $payload = Cache::remember('smartassessment.dashboard.v2', now()->addMinutes(10), function () {
                return $this->service->dashboardPayload();
            });

            return response()->json($payload);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'statusBayaran' => [],
                'mukim' => [],
                'kategori' => [],
                'summary' => ['premis' => 0, 'kategori_premis' => 0, 'mukim' => 0],
                'config' => $this->service->config(),
                'message' => 'Data dashboard Smart Assessment tidak dapat dimuatkan.',
            ], 502);
        }
    }

    public function search(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', $request->input('q', '')));

        if ($query === '') {
            return response()->json(['items' => []]);
        }

        $items = array_map(
            fn (array $item) => $this->lotSnap->applyToItem($item),
            $this->kawasanOperasi->filterItems($this->service->searchPenilaian($query))
        );

        return response()->json([
            'items' => $items,
        ]);
    }

    public function statusBayaranGis(): JsonResponse
    {
        $items = $this->lotSnap->applyAndDedupe(
            $this->kawasanOperasi->filterItems($this->service->getStatusBayaranTaksiranGis())
        );
        $stats = $this->service->tunggakanIndexFileStats();

        if (($stats['indexed'] ?? 0) < count($items)) {
            dispatch(function () {
                $this->service->indexTunggakanChunk(200);
            })->afterResponse();
        }

        $tunggakan = 0;
        foreach ($items as $item) {
            if (is_array($item) && in_array('T', $item['status_layers'] ?? [], true)) {
                $tunggakan++;
            }
        }

        return response()->json([
            'items' => $items,
            'meta' => [
                'tunggakan_mode' => 'jumlah_gt_1',
                'tunggakan_indexed' => $stats['indexed'] ?? 0,
                'tunggakan_total' => count($items),
                'tunggakan_gt1' => $tunggakan,
            ],
        ]);
    }

    public function updatePremis(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'no_akaun' => ['nullable', 'string', 'max:254'],
            'nam_pmlk' => ['nullable', 'string', 'max:254'],
            'almt_hrt' => ['nullable', 'string', 'max:254'],
            'jln_hrt' => ['nullable', 'string', 'max:254'],
            'kwsn_hrt' => ['nullable', 'string', 'max:254'],
            'kate_tak' => ['nullable', 'string', 'max:254'],
            'no_lot' => ['nullable', 'string', 'max:254'],
            'no_hkmlk' => ['nullable', 'string', 'max:254'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $row = DB::table('assessment.penilaian_shp')->where('id', $id)->first();
        if (! $row) {
            return response()->json(['message' => 'Rekod tidak dijumpai.'], 404);
        }

        $updates = [
            'no_akaun' => $data['no_akaun'] ?? $row->no_akaun,
            'nam_pmlk' => $data['nam_pmlk'] ?? $row->nam_pmlk,
            'almt_hrt' => $data['almt_hrt'] ?? $row->almt_hrt,
            'jln_hrt' => $data['jln_hrt'] ?? $row->jln_hrt,
            'kwsn_hrt' => $data['kwsn_hrt'] ?? $row->kwsn_hrt,
            'kate_tak' => $data['kate_tak'] ?? $row->kate_tak,
            'no_lot' => $data['no_lot'] ?? $row->no_lot,
            'no_hkmlk' => $data['no_hkmlk'] ?? $row->no_hkmlk,
            'updt_date' => now('Asia/Kuala_Lumpur')->toDateString(),
        ];

        $lat = isset($data['lat']) && $data['lat'] !== null ? (float) $data['lat'] : (float) $row->lat;
        $lng = isset($data['lng']) && $data['lng'] !== null ? (float) $data['lng'] : (float) $row->long;
        $updates['lat'] = $lat;
        $updates['long'] = $lng;

        DB::table('assessment.penilaian_shp')->where('id', $id)->update($updates);

        if ((isset($data['lat']) && $data['lat'] !== null) || (isset($data['lng']) && $data['lng'] !== null)) {
            DB::update(
                'update assessment.penilaian_shp set geom = ST_SetSRID(ST_MakePoint(?, ?), 4326) where id = ?',
                [$lng, $lat, $id]
            );
        }

        $this->forgetPremisCaches();

        $fresh = DB::table('assessment.penilaian_shp')->where('id', $id)->first();

        return response()->json([
            'ok' => true,
            'item' => $this->premisPayload($fresh),
        ]);
    }

    public function deletePremis(int $id): JsonResponse
    {
        $deleted = DB::table('assessment.penilaian_shp')->where('id', $id)->delete();
        if (! $deleted) {
            return response()->json(['message' => 'Rekod tidak dijumpai.'], 404);
        }

        $this->forgetPremisCaches();

        return response()->json(['ok' => true]);
    }

    public function penilaianEpbt(Request $request): JsonResponse
    {
        $akaun = trim((string) $request->query('noakaun', $request->input('noakaun', '')));
        if ($akaun === '') {
            return response()->json([]);
        }

        $detail = $this->service->fetchPenilaianEpbt($akaun);

        return response()->json($detail ? [$detail] : []);
    }

    public function penilaianEpbtBatch(Request $request): JsonResponse
    {
        $akaunList = $request->input('akaun', $request->query('akaun', []));
        if (is_string($akaunList)) {
            $akaunList = preg_split('/\s*,\s*/', $akaunList) ?: [];
        }
        if (! is_array($akaunList)) {
            $akaunList = [];
        }

        $akaunList = array_values(array_filter(array_map(
            static fn ($value) => trim((string) $value),
            $akaunList
        ), static fn ($value) => $value !== ''));

        $items = $this->service->fetchPenilaianEpbtMany($akaunList, 20);

        // Persist real ePBT names into nam_pmlk so the list keeps them after reload.
        foreach ($items as $akaun => $detail) {
            $nama = trim((string) ($detail['nama_pemilik'] ?? ''));
            if ($nama === '') {
                continue;
            }

            try {
                DB::table('assessment.penilaian_shp')
                    ->where('no_akaun', $akaun)
                    ->where(function ($query) {
                        $query->whereNull('nam_pmlk')
                            ->orWhere('nam_pmlk', '')
                            ->orWhereRaw("LOWER(TRIM(nam_pmlk)) IN ('null','-','n/a','none')");
                    })
                    ->update(['nam_pmlk' => $nama]);
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return response()->json([
            'items' => $items,
        ]);
    }

    public function wms(Request $request): LaravelResponse
    {
        $aliases = array_values(array_filter(explode(',', (string) $request->query('layers'))));
        abort_if($aliases === [], 400);

        $layers = [];
        foreach ($aliases as $alias) {
            abort_unless(array_key_exists($alias, self::WMS_LAYERS), 404);
            $layers[] = self::WMS_LAYERS[$alias];
        }

        $query = $request->query();
        $query['service'] = 'WMS';
        $query['layers'] = implode(',', $layers);
        unset($query['render']);

        try {
            $response = Http::timeout(45)
                ->get((string) config('services.mdbg.geoserver_wms_url'), $query)
                ->throw();

            return response($response->body(), 200, [
                'Content-Type' => $response->header('Content-Type') ?: 'image/png',
                'Cache-Control' => 'public, max-age=900',
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response('', 502, ['Content-Type' => 'image/png']);
        }
    }

    public function layer(Request $request, string $layer): JsonResponse
    {
        abort_unless(array_key_exists($layer, self::LAYERS), 404);

        // Penilaian has ~38k points (same as GeoServer MDBG:Penilaian numberMatched).
        // PHP-FPM default 128M is too small to map + cache the full set.
        if (function_exists('ini_set')) {
            @ini_set('memory_limit', '512M');
        }

        $maxFeatures = min(max((int) $request->integer('limit', 40000), 1), 40000);
        // v6: previous v5 file-cache entries were capped at 8000 and kept being served.
        $cacheKey = "smartassessment.layer.{$layer}.v6.{$maxFeatures}";

        try {
            $data = Cache::get($cacheKey);

            if (! is_array($data) || ! isset($data['features']) || ! is_array($data['features'])) {
                $response = app(PostgisLayerService::class)->featureCollection(
                    self::LAYERS[$layer],
                    null,
                    null,
                    $maxFeatures
                );

                $data = [
                    'type' => 'FeatureCollection',
                    'total' => (int) ($response['totalFeatures'] ?? count($response['features'] ?? [])),
                    'features' => collect($response['features'] ?? [])
                        ->map(fn (array $feature) => $this->mapFeature($feature, $layer))
                        ->filter()
                        ->values()
                        ->all(),
                ];

                // Cache write must not wipe a successful build (permission / size issues).
                try {
                    Cache::put($cacheKey, $data, now()->addMinutes(15));
                } catch (Throwable $cacheException) {
                    report($cacheException);
                }
            }

            if ($layer === 'penilaian') {
                $data['features'] = $this->kawasanOperasi->filterMappedFeatures($data['features'] ?? []);
                $data['features'] = $this->applyLotSnapToFeatures($data['features']);
                // Drop again after lot-snap / overlap nudge so final coords stay inside operasi.
                $data['features'] = $this->kawasanOperasi->filterMappedFeatures($data['features']);
                $data['features'] = $this->hydratePemilikNames($data['features']);
                $data['total'] = count($data['features']);
            }

            return response()->json($data);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'type' => 'FeatureCollection',
                'total' => 0,
                'features' => [],
                'message' => 'Data Smart Assessment tidak dapat dimuatkan daripada GeoServer MDBG.',
            ], 502);
        }
    }

    public function reportOptions(): JsonResponse
    {
        try {
            $tamanPayload = $this->service->getFilteredTaman();
            $tamanList = collect($tamanPayload['taman'] ?? $tamanPayload)
                ->map(function ($row) {
                    if (is_string($row)) {
                        return trim($row);
                    }

                    return trim((string) (
                        $row['kwsn_hrt']
                        ?? $row['nama_tmn']
                        ?? $row['name_taman']
                        ?? $row['taman']
                        ?? $row['name']
                        ?? ''
                    ));
                })
                ->filter(fn ($value) => $value !== '' && strcasecmp($value, 'NULL') !== 0)
                ->unique(fn ($value) => mb_strtolower($value))
                ->sort(SORT_NATURAL | SORT_FLAG_CASE)
                ->values()
                ->all();

            if ($tamanList === []) {
                $tamanList = collect($this->service->getPenilaianData())
                    ->map(fn ($row) => trim((string) ($row['kwsn_hrt'] ?? $row['nama_tmn'] ?? '')))
                    ->filter(fn ($value) => $value !== '' && strcasecmp($value, 'NULL') !== 0)
                    ->unique(fn ($value) => mb_strtolower($value))
                    ->sort(SORT_NATURAL | SORT_FLAG_CASE)
                    ->values()
                    ->all();
            }

            $kategoriTaksiran = collect($this->service->moreFilterReport([
                'type' => 'taksiran',
                'data' => 'Semua',
            ]))
                ->pluck('kate_tak')
                ->filter()
                ->unique()
                ->sort(SORT_NATURAL | SORT_FLAG_CASE)
                ->values()
                ->all();

            if ($kategoriTaksiran === []) {
                $kategoriTaksiran = collect($this->service->getPenilaianData())
                    ->pluck('kate_tak')
                    ->filter()
                    ->unique()
                    ->sort(SORT_NATURAL | SORT_FLAG_CASE)
                    ->values()
                    ->all();
            }

            $cbkKategori = collect($this->service->getKategoriCbkData()['kate_cbk']
                ?? $this->service->getKategoriCbkData())
                ->map(function ($row) {
                    return is_string($row) ? $row : ($row['kate_cbk'] ?? null);
                })
                ->filter()
                ->unique()
                ->sort(SORT_NATURAL | SORT_FLAG_CASE)
                ->values()
                ->all();

            if ($cbkKategori === []) {
                $cbkKategori = collect($this->service->getKategoriCbk())
                    ->pluck('kate_cbk')
                    ->filter()
                    ->unique()
                    ->sort(SORT_NATURAL | SORT_FLAG_CASE)
                    ->values()
                    ->all();
            }

            return response()->json([
                'taksiran' => [
                    'taman' => $tamanList,
                    'kategori' => $kategoriTaksiran,
                ],
                'cbk' => [
                    'kategori' => $cbkKategori,
                    'subkategori' => [],
                ],
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'taksiran' => ['taman' => [], 'kategori' => []],
                'cbk' => ['kategori' => [], 'subkategori' => []],
            ]);
        }
    }

    public function reportFilterOptions(Request $request): JsonResponse
    {
        $type = (string) $request->query('type', 'taksiran');
        $data = (string) $request->query('data', '');

        $rows = $this->service->moreFilterReport([
            'type' => $type,
            'data' => $data,
        ]);

        if ($type === 'cbk') {
            $values = collect($rows)->pluck('skate_cbk')->filter()->unique()->sort()->values()->all();

            return response()->json(['subkategori' => $values]);
        }

        $values = collect($rows)->pluck('kate_tak')->filter()->unique()->sort()->values()->all();

        return response()->json(['kategori' => $values]);
    }

    public function statistics(): JsonResponse
    {
        try {
            $statistics = Cache::remember('smartassessment.statistics.v4', now()->addMinutes(15), function () {
                $statusBayaran = collect($this->service->getStatusBayaranTaksiran())
                    ->mapWithKeys(function ($row) {
                        $code = strtoupper(trim((string) ($row['status'] ?? '')));
                        $label = match ($code) {
                            'B' => 'Bil',
                            'R' => 'Resit',
                            'J' => 'Jurnal',
                            'T' => 'Tertunggak',
                            default => null,
                        };

                        return $label ? [$label => (float) ($row['amount'] ?? 0)] : [];
                    })
                    ->all();

                $cbkKategori = collect($this->service->getKategoriCbk())
                    ->mapWithKeys(function ($row) {
                        $label = trim((string) ($row['kate_cbk'] ?? ''));
                        if ($label === '') {
                            return [];
                        }

                        return [$label => (int) ($row['total'] ?? 0)];
                    })
                    ->all();

                $premisPrint = $this->service->getKategoriPremisTaksiranPrint();
                $premisRows = [];
                $premisTotals = [
                    'bil' => 0,
                    'resit' => 0,
                    'tertunggak' => 0,
                    'jurnal' => 0,
                ];

                foreach ($premisPrint as $bucket) {
                    if (! is_array($bucket)) {
                        continue;
                    }

                    $row = is_array($bucket[0] ?? null) ? $bucket[0] : $bucket;
                    $label = trim((string) ($row['kategori'] ?? $row['kate_tak'] ?? ''));
                    if ($label === '') {
                        continue;
                    }

                    $bil = (int) ($row['bil'] ?? 0);
                    $resit = (int) ($row['resit'] ?? 0);
                    $tertunggak = (int) ($row['tertunggak'] ?? 0);
                    $jurnal = (int) ($row['jurnal'] ?? 0);

                    $premisRows[] = [
                        'kategori' => $label,
                        'bil' => $bil,
                        'resit' => $resit,
                        'tertunggak' => $tertunggak,
                        'jurnal' => $jurnal,
                    ];

                    $premisTotals['bil'] += $bil;
                    $premisTotals['resit'] += $resit;
                    $premisTotals['tertunggak'] += $tertunggak;
                    $premisTotals['jurnal'] += $jurnal;
                }

                // Legacy single-series (kate_tak totals) kept for any older consumers.
                $premisKategori = [];
                foreach ($premisRows as $row) {
                    $premisKategori[$row['kategori']] = $row['bil'] + $row['resit'] + $row['tertunggak'] + $row['jurnal'];
                }

                if ($premisRows === []) {
                    $premisKategori = collect($this->service->getPenilaianData())
                        ->groupBy(fn ($item) => trim((string) ($item['kate_tak'] ?? 'Tidak Dinyatakan')) ?: 'Tidak Dinyatakan')
                        ->map(fn ($rows) => $rows->count())
                        ->sortDesc()
                        ->all();

                    foreach ($premisKategori as $label => $total) {
                        $premisRows[] = [
                            'kategori' => $label,
                            'bil' => (int) $total,
                            'resit' => 0,
                            'tertunggak' => 0,
                            'jurnal' => 0,
                        ];
                        $premisTotals['bil'] += (int) $total;
                    }
                }

                arsort($premisKategori);
                arsort($cbkKategori);

                return [
                    'summary' => [
                        'premis' => array_sum($premisTotals),
                        'cbk' => array_sum($cbkKategori),
                        'kategori_premis' => count($premisRows),
                        'kawasan' => collect($this->service->getPenilaianLokasi())->count(),
                    ],
                    'status_bayaran' => $statusBayaran,
                    'premis_kategori' => $premisKategori,
                    'premis_kategori_rows' => $premisRows,
                    'premis_kategori_totals' => $premisTotals,
                    'cbk_kategori' => $cbkKategori,
                ];
            });

            return response()->json(array_merge($statistics, [
                'updated_at' => now()->toIso8601String(),
            ]));
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Statistik Smart Assessment tidak dapat dimuatkan.',
            ], 502);
        }
    }

    public function report(Request $request): JsonResponse
    {
        $type = (string) $request->query('type', 'taksiran');
        abort_unless(in_array($type, ['taksiran', 'cbk'], true), 422);

        $taman = (string) $request->query('taman', '');
        $kategori = (string) $request->query('kategori', '');
        $subkategori = (string) $request->query('subkategori', '');
        $keyword = trim((string) $request->query('q', ''));

        // Angular sends "Semua" for unfiltered report requests.
        $tamanApi = $taman !== '' ? $taman : 'Semua';
        $kategoriApi = $kategori !== '' ? $kategori : 'Semua';
        $subkategoriApi = $subkategori !== '' ? $subkategori : 'Semua';

        $rows = collect();

        try {
            $payload = $type === 'taksiran'
                ? [
                    'type' => 'taksiran',
                    'tmn' => $tamanApi,
                    'taman' => $tamanApi,
                    'taman_kod' => $tamanApi,
                    'taman_name' => $tamanApi,
                    'data' => $kategoriApi,
                    'kategori_taksiran' => $kategoriApi,
                ]
                : [
                    'type' => 'cbk',
                    'kategori' => $kategoriApi,
                    'data' => $subkategoriApi,
                ];

            $apiRows = $this->service->assessmentReport($payload);
            $rows = collect($this->normalizeReportRows($apiRows, $type));
            // Always re-apply local filters — API may ignore / mishandle taman.
            $rows = $this->applyReportFilters($rows, $type, $taman, $kategori, $subkategori);
        } catch (Throwable $exception) {
            report($exception);
        }

        if ($rows->isEmpty()) {
            try {
                $rows = collect($this->reportRows($type));
                $rows = $this->applyReportFilters($rows, $type, $taman, $kategori, $subkategori);
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        // Same as Angular: fall back to penilaian_data when report API / WFS is empty.
        if ($rows->isEmpty() && $type === 'taksiran') {
            try {
                $rows = collect($this->normalizeReportRows($this->service->getPenilaianData(), $type));
                $rows = $this->applyReportFilters($rows, $type, $taman, $kategori, $subkategori);
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        if ($keyword !== '') {
            $needle = mb_strtolower($keyword);
            $rows = $rows->filter(function (array $row) use ($needle) {
                return str_contains(mb_strtolower(implode(' ', $row)), $needle);
            });
        }

        $rows = $rows->values();

        return response()->json([
            'type' => $type,
            'total' => $rows->count(),
            'items' => $rows->all(),
        ]);
    }

    private function applyReportFilters($rows, string $type, string $taman, string $kategori, string $subkategori)
    {
        if ($type === 'taksiran') {
            return $rows
                ->when($taman !== '', function ($items) use ($taman) {
                    $needle = mb_strtolower(trim($taman));

                    return $items->filter(function (array $row) use ($needle) {
                        $candidates = [
                            $row['taman'] ?? '',
                            $row['kod_taman'] ?? '',
                            $row['nama_tmn'] ?? '',
                        ];

                        foreach ($candidates as $candidate) {
                            if ($candidate !== '' && mb_strtolower(trim((string) $candidate)) === $needle) {
                                return true;
                            }
                        }

                        return false;
                    });
                })
                ->when($kategori !== '', function ($items) use ($kategori) {
                    $needle = mb_strtolower(trim($kategori));

                    return $items->filter(function (array $row) use ($needle) {
                        $value = mb_strtolower(trim((string) ($row['kategori'] ?? $row['status'] ?? '')));

                        return $value === $needle;
                    });
                });
        }

        return $rows
            ->when($kategori !== '', function ($items) use ($kategori) {
                $needle = mb_strtolower(trim($kategori));

                return $items->filter(fn (array $row) => mb_strtolower(trim((string) ($row['kategori'] ?? ''))) === $needle);
            })
            ->when($subkategori !== '', function ($items) use ($subkategori) {
                $needle = mb_strtolower(trim($subkategori));

                return $items->filter(fn (array $row) => mb_strtolower(trim((string) ($row['subkategori'] ?? ''))) === $needle);
            });
    }

    private function normalizeReportRows(array $payload, string $type): array
    {
        $rows = $payload['data']
            ?? $payload['report']
            ?? $payload['assessment_report']
            ?? $payload['penilaian']
            ?? $payload['taksiran']
            ?? $payload['result']
            ?? $payload['penilaian_data']
            ?? $payload;

        if (! is_array($rows)) {
            return [];
        }

        if (! array_is_list($rows)) {
            $rows = array_values($rows);
        }

        return collect($rows)
            ->map(function ($row) use ($type) {
                if (! is_array($row)) {
                    return null;
                }

                if ($type === 'taksiran') {
                    return [
                        'id' => $row['gid'] ?? $row['bil'] ?? $row['no_akaun'] ?? '-',
                        'maklumat' => $row['no_akaun'] ?? $row['maklumat'] ?? '-',
                        'alamat' => collect([
                            $row['almt_hrt'] ?? null,
                            $row['jln_hrt'] ?? null,
                            $row['kwsn_hrt'] ?? null,
                        ])->filter()->implode(', ') ?: ($row['alamat'] ?? '-'),
                        'taman' => $row['kwsn_hrt'] ?? $row['taman'] ?? $row['nama_tmn'] ?? '-',
                        'kod_taman' => $row['kod_taman'] ?? $row['kod_tmn'] ?? '',
                        'status' => $row['kate_tak'] ?? $row['status'] ?? '-',
                        'kategori' => $row['kate_tak'] ?? $row['kategori'] ?? '-',
                        'no_lot' => $row['no_lot'] ?? '-',
                        'no_hakmilik' => $row['no_hkmlk'] ?? $row['no_hakmilik'] ?? '-',
                        'tarikh' => '-',
                    ];
                }

                return [
                    'id' => $row['gid'] ?? $row['bil'] ?? $row['peg_akaun'] ?? '-',
                    'maklumat' => $row['peg_akaun'] ?? $row['no_akaun'] ?? '-',
                    'alamat' => $row['peg_adpg1'] ?? $row['alamat'] ?? '-',
                    'taman' => $row['nam_kwsn'] ?? $row['kawasan'] ?? '-',
                    'status' => $row['kate_cbk'] ?? '-',
                    'kategori' => $row['kate_cbk'] ?? '-',
                    'subkategori' => $row['skate_cbk'] ?? '-',
                    'tarikh' => '-',
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @param  list<array<string, mixed>>  $features
     * @return list<array<string, mixed>>
     */
    private function applyLotSnapToFeatures(array $features): array
    {
        return $this->lotSnap->applyAndDedupe($features);
    }

    /**
     * Fill blank nama_pemilik from the ePBT pemilik cache index (and DB nam_pmlk).
     *
     * @param  list<array<string, mixed>>  $features
     * @return list<array<string, mixed>>
     */
    private function hydratePemilikNames(array $features): array
    {
        foreach ($features as &$feature) {
            if (! is_array($feature)) {
                continue;
            }

            $properties = $feature['properties'] ?? null;
            if (! is_array($properties)) {
                continue;
            }

            $current = $this->cleanPemilikName((string) ($properties['nama_pemilik'] ?? ''));
            if ($current !== '') {
                $properties['nama_pemilik'] = $current;
                $feature['properties'] = $properties;

                continue;
            }

            $akaun = (string) ($properties['no_akaun'] ?? '');
            $cached = $this->service->lookupPemilikName($akaun);
            if ($cached !== '') {
                $properties['nama_pemilik'] = $cached;
                $feature['properties'] = $properties;
            }
        }
        unset($feature);

        return $features;
    }

    private function forgetPremisCaches(): void
    {
        foreach ([40000, 25000, 7000, 2500] as $limit) {
            Cache::forget("smartassessment.layer.penilaian.v5.{$limit}");
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function premisPayload(object $row): array
    {
        $alamat = trim(collect([
            $row->almt_hrt ?? null,
            $row->jln_hrt ?? null,
            $row->kwsn_hrt ?? null,
            $row->dae_hrt ?? null,
            $row->pskd_hrt ?? null,
            $row->neg_hrt ?? null,
        ])->filter()->implode(', '));

        return [
            'record_id' => $row->id,
            'id' => $row->id,
            'no_akaun' => $row->no_akaun,
            'nam_pmlk' => $row->nam_pmlk,
            'nama_pemilik' => $this->cleanPemilikName((string) ($row->nam_pmlk ?? '')),
            'almt_hrt' => $row->almt_hrt,
            'jln_hrt' => $row->jln_hrt,
            'kwsn_hrt' => $row->kwsn_hrt,
            'kate_tak' => $row->kate_tak,
            'kategori' => $row->kate_tak,
            'no_lot' => $row->no_lot,
            'no_hkmlk' => $row->no_hkmlk,
            'alamat' => $alamat,
            'lat' => $row->lat !== null ? (float) $row->lat : null,
            'lng' => $row->long !== null ? (float) $row->long : null,
        ];
    }

    private function mapFeature(array $feature, string $layer = 'penilaian'): ?array
    {
        $properties = $feature['properties'] ?? [];
        $coordinates = $feature['geometry']['coordinates'] ?? null;
        $lng = is_array($coordinates) ? (float) ($coordinates[0] ?? 0) : (float) ($properties['long'] ?? 0);
        $lat = is_array($coordinates) ? (float) ($coordinates[1] ?? 0) : (float) ($properties['lat'] ?? 0);

        if ($lat === 0.0 || $lng === 0.0) {
            return null;
        }

        if ($layer === 'cbk') {
            return [
                'lat' => $lat,
                'lng' => $lng,
                'properties' => [
                    'id' => $properties['gid'] ?? $properties['bil'] ?? '-',
                    'no_akaun' => $properties['peg_akaun'] ?? '-',
                    'kategori' => $properties['kate_cbk'] ?? '-',
                    'nama_pemilik' => $properties['pmk_nmbil'] ?? '-',
                    'alamat' => trim(collect([
                        $properties['peg_adpg1'] ?? null,
                        $properties['nam_jln'] ?? null,
                        $properties['poskod'] ?? null,
                        $properties['nam_kwsn'] ?? null,
                        $properties['negeri'] ?? null,
                    ])->filter()->implode(', ')),
                    'gambar_1' => $properties['gambar_1'] ?? null,
                    'layer' => 'cbk',
                ],
            ];
        }

        $statusCbk = strtoupper(trim((string) ($properties['status_cbk'] ?? $properties['Status_CBK'] ?? $properties['stat_cbk'] ?? '')));

        return [
            'lat' => $lat,
            'lng' => $lng,
            'properties' => [
                'id' => $properties['id'] ?? $properties['gid'] ?? $properties['bil'] ?? '-',
                'record_id' => $properties['id'] ?? null,
                'no_akaun' => $properties['no_akaun'] ?? '-',
                'no_lot' => $properties['no_lot'] ?? null,
                'no_hkmlk' => $properties['no_hkmlk'] ?? null,
                'alamat' => trim(collect([
                    $properties['almt_hrt'] ?? null,
                    $properties['jln_hrt'] ?? null,
                    $properties['kwsn_hrt'] ?? null,
                    $properties['dae_hrt'] ?? null,
                    $properties['pskd_hrt'] ?? null,
                    $properties['neg_hrt'] ?? null,
                ])->filter()->implode(', ')),
                'almt_hrt' => $properties['almt_hrt'] ?? null,
                'jln_hrt' => $properties['jln_hrt'] ?? null,
                'kwsn_hrt' => $properties['kwsn_hrt'] ?? null,
                'pskd_hrt' => $properties['pskd_hrt'] ?? null,
                'neg_hrt' => $properties['neg_hrt'] ?? null,
                'kategori' => $properties['kate_tak'] ?? '-',
                'status_cbk' => $statusCbk,
                'gambar_1' => $properties['gambar_1'] ?? null,
                'nama_pemilik' => $this->cleanPemilikName((string) ($properties['nama_pemilik'] ?? $properties['nam_pmlk'] ?? '')),
                'layer' => 'penilaian',
            ],
        ];
    }

    private function cleanPemilikName(string $value): string
    {
        $nama = trim($value);
        if ($nama === '' || in_array(mb_strtolower($nama), ['null', '-', 'n/a', 'none'], true)) {
            return '';
        }

        return $nama;
    }

    private function reportRows(string $type): array
    {
        $cacheKey = "smartassessment.report.{$type}.v3";

        return Cache::remember($cacheKey, now()->addMinutes(15), function () use ($type) {
            // CBK is not in local PostGIS — keep empty here; report() already falls back to API/local.
            if ($type !== 'taksiran') {
                return [];
            }

            $features = app(PostgisLayerService::class)
                ->featureCollection('penilaian', null, null, 40000)['features'] ?? [];

            return collect($features)
                ->map(function (array $feature) {
                    $properties = $feature['properties'] ?? [];
                    if (! is_array($properties)) {
                        return null;
                    }

                    $taman = $this->cleanValue($properties['kwsn_hrt'] ?? '');
                    $status = $this->cleanValue($properties['kate_tak'] ?? '');

                    return [
                        'id' => $properties['gid'] ?? $properties['bil'] ?? $properties['id'] ?? '-',
                        'maklumat' => $this->cleanValue($properties['no_akaun'] ?? '') ?: '-',
                        'alamat' => collect([
                            $properties['almt_hrt'] ?? null,
                            $properties['jln_hrt'] ?? null,
                            $taman ?: null,
                        ])->filter()->implode(', '),
                        'taman' => $taman ?: '-',
                        'status' => $status ?: '-',
                        'kategori' => $status ?: '-',
                        'no_lot' => $this->cleanValue($properties['no_lot'] ?? '') ?: '-',
                        'no_hakmilik' => $this->cleanValue($properties['no_hkmlk'] ?? '') ?: '-',
                        'tarikh' => '-',
                    ];
                })
                ->filter()
                ->values()
                ->all();
        });
    }

    private function cleanValue(mixed $value): string
    {
        return trim((string) $value);
    }

    private function wfsUrl(): string
    {
        return (string) config('services.mdbg.geoserver_wfs_url');
    }
}
