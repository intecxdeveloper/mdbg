<?php

namespace App\Http\Controllers;

use App\Services\FacilityDashboardService;
use App\Support\FacilityReportExporter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    protected $service;

    public function __construct(FacilityDashboardService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $data = $this->service->getDashboardData() ?? [];

        $marris = $this->service->getMarrisDashboard() ?? [];

        $publicLocation = $this->service->getPubLocation() ?? [];

        $papanTanda = $this->service->getPapanTanda() ?? [];

        $lampu = $this->service->getLampu() ?? [];

        $harta = $this->service->getHarta() ?? [];

        $sewaan = $this->service->getSewaan() ?? [];

        $gisConfig = $this->service->getGisConfig();

        return view(
            'facility.dashboard',
            compact('data', 'marris', 'publicLocation', 'papanTanda', 'lampu', 'harta', 'sewaan', 'gisConfig')
        );
    }

    public function gis()
    {
        $publicLocation = $this->service->getPubLocation();

        $marrisRecords = $this->service->getMarrisFacilityRecords();

        // Angular menggunakan endpoint gabungan ini untuk Bonggol, Lampu dan Papan Tanda.
        // Dataset lama hanya dimuatkan sebagai fallback supaya data besar tidak diduplikasi.
        $data = empty($marrisRecords) ? $this->service->getDashboardData() : [];
        $papanTanda = empty($marrisRecords) ? $this->service->getPapanTanda() : [];
        $lampu = [];
        $harta = [];
        $sewaan = [];
        // Same EPBT JSON Angular uses for Sewaan Bil/Resit/Tertunggak/Jurnal markers.
        $sewaanStatusGis = $this->service->getSewaanStatusGis();

        $gisConfig = $this->service->getGisConfig();

        return view(
            'facility.gis',
            compact(
                'data',
                'publicLocation',
                'marrisRecords',
                'papanTanda',
                'lampu',
                'harta',
                'sewaan',
                'sewaanStatusGis',
                'gisConfig'
            )
        );
    }

    public function sewaanStatusGis(): JsonResponse
    {
        return response()->json([
            'items' => $this->service->getSewaanStatusGis(),
        ]);
    }

    public function report()
    {
        $data = $this->service->getDashboardData() ?? [];

        $marris = $this->service->getMarrisDashboard() ?? [];

        $publicLocation = $this->service->getPubLocation() ?? [];

        $papanTanda = $this->service->getPapanTanda() ?? [];

        $lampu = $this->service->getLampu() ?? [];

        $harta = $this->service->getHarta() ?? [];

        $sewaan = $this->service->getSewaan() ?? [];

        $mukimHartaResponse = $this->service->getMukimHarta();
        $mukimHarta = $mukimHartaResponse['Mukim'] ?? [];

        $mukimSewaanResponse = $this->service->getMukimSewaan();
        $mukimSewaan = $mukimSewaanResponse['MukimSewaan'] ?? [];

        $mukimResponse = $this->service->getMukim();
        $mukimTanahLapang = collect($mukimResponse['Mukim'] ?? [])
            ->reject(fn ($item) => strtoupper((string) ($item['mukim'] ?? '')) === 'KAMPAR')
            ->values()
            ->all();

        $tamanResponse = $this->service->getTaman();
        $tamanList = $tamanResponse['List_taman'] ?? $tamanResponse['Taman'] ?? $tamanResponse['taman'] ?? $tamanResponse;
        $tamanList = is_array($tamanList) ? $tamanList : [];

        return view(
            'facility.report',
            compact('data', 'marris', 'publicLocation', 'papanTanda', 'lampu', 'harta', 'sewaan', 'mukimHarta', 'mukimSewaan', 'mukimTanahLapang', 'tamanList')
        );
    }

    public function reportJenisHarta(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'mukim' => ['required', 'string', 'max:100'],
        ]);

        return response()->json($this->service->getJenisHarta($validated['mukim']));
    }

    public function reportDependentOptions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:harta,sewaan,tanah_lapang,lampu_jalan,pptnda_arh,pptnda_amran'],
            'mukim' => ['nullable', 'string', 'max:100'],
            'tmn' => ['nullable', 'string', 'max:100'],
        ]);

        $result = match ($validated['type']) {
            'harta' => $this->service->getJenisHarta($validated['mukim']),
            'sewaan' => $this->service->getKategoriSewaan($validated['mukim']),
            'tanah_lapang' => $this->service->getStatusWarta($validated['mukim']),
            'lampu_jalan' => $this->service->getJenisLampu($validated['tmn'] ?? 'Semua'),
            'pptnda_arh', 'pptnda_amran' => $this->service->getKandunganPapanTanda($validated['type'], $validated['tmn'] ?? 'Semua'),
        };

        return response()->json($result);
    }

    public function reportData(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:harta,sewaan,tanah_lapang,padang,parking,lampu_jalan,pptnda_arh,pptnda_tmn,pptnda_amran,pptnda_jln'],
            'mukim' => ['nullable', 'string', 'max:100'],
            'tmn' => ['nullable', 'string', 'max:100'],
            'jenisHarta' => ['nullable', 'string', 'max:255'],
            'kategoriSewa' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:255'],
            'jenisLampu' => ['nullable', 'string', 'max:255'],
            'kandungan' => ['nullable', 'string', 'max:255'],
        ]);

        // Harta + Lampu Jalan: match Angular payloads / working data sources.
        if ($validated['type'] === 'harta') {
            return response()->json([
                'result' => $this->hartaReportRows($validated),
            ]);
        }

        if ($validated['type'] === 'lampu_jalan') {
            return response()->json([
                'result' => $this->lampuJalanReportRows($validated),
            ]);
        }

        if ($validated['type'] === 'padang') {
            return response()->json([
                'result' => $this->service->getPadangReportRows($validated['tmn'] ?? 'Semua'),
            ]);
        }

        if ($validated['type'] === 'parking') {
            $parking = $this->service->getFacilityReport($validated);
            $rows = $parking['result'] ?? [];
            if (! is_array($rows) || $rows === []) {
                $rows = $this->service->getParkingReportRows($validated['tmn'] ?? 'Semua');
            }

            return response()->json(['result' => $rows]);
        }

        $marrisTypes = ['pptnda_arh', 'pptnda_tmn', 'pptnda_amran', 'pptnda_jln'];
        $upstreamFilters = $validated;
        if (($upstreamFilters['tmn'] ?? null) === 'Semua') {
            $upstreamFilters['tmn'] = '00';
        }

        $result = in_array($validated['type'], $marrisTypes, true)
            ? $this->service->getMarrisReport($upstreamFilters)
            : $this->service->getFacilityReport($upstreamFilters);

        if (
            empty($result['result'])
            && $validated['type'] === 'pptnda_amran'
            && in_array($validated['tmn'] ?? 'Semua', ['Semua', '00'], true)
            && ($validated['kandungan'] ?? 'Semua') === 'Semua'
        ) {
            $result = ['result' => $this->papanTandaAmaranRows()];
        }

        if (empty($result['result']) && in_array($validated['type'], ['harta', 'padang', 'parking', 'pptnda_arh', 'pptnda_tmn', 'pptnda_jln', 'pptnda_amran'], true)) {
            $result = ['result' => $this->fallbackReportRows($validated)];
        }

        if (isset($result['result']) && is_array($result['result'])) {
            $rows = collect($result['result']);

            if (($validated['kandungan'] ?? 'Semua') !== 'Semua') {
                $rows = $rows->where('kandungan', $validated['kandungan']);
            }

            $result['result'] = $rows
                ->map(function ($row) {
                    return collect($row)->map(function ($value) {
                        if ($value === null || (is_string($value) && trim($value) === '')) {
                            return 'N/A';
                        }

                        return $value;
                    })->all();
                })
                ->values()
                ->all();
        }

        return response()->json($result);
    }

    /**
     * Angular: POST /facility/facility_report {type, mukim, jenisHarta}.
     * Current API SQL is broken for harta — fall back to WFS MDBG:harta (full rows).
     */
    private function hartaReportRows(array $filters): array
    {
        $mukim = $filters['mukim'] ?? 'Semua';
        $jenis = $filters['jenisHarta'] ?? 'Semua';

        $upstream = $this->service->getFacilityReport([
            'type' => 'harta',
            'mukim' => $mukim,
            'jenisHarta' => $jenis,
        ]);

        $rows = collect($upstream['result'] ?? []);

        if ($rows->isEmpty()) {
            $rows = collect($this->service->getHartaWfsFeatures())
                ->map(function ($feature) {
                    $props = is_array($feature['properties'] ?? null) ? $feature['properties'] : [];

                    return [
                        'jenis_hrt' => $props['jenis_hrt'] ?? 'N/A',
                        'nilai_sms' => $props['nilai_sms'] ?? 'N/A',
                        'luas' => $props['luas'] ?? 'N/A',
                        'dae_hrt' => $props['dae_hrt'] ?? $props['daerah'] ?? 'N/A',
                        'mukim_hrt' => $props['mukim_hrt'] ?? $props['field_2'] ?? 'N/A',
                        'field_2' => $props['field_2'] ?? 'N/A',
                        'total' => 1,
                    ];
                });
        }

        return $rows
            ->filter(function ($item) use ($mukim) {
                if ($mukim === 'Semua') {
                    return true;
                }

                return strcasecmp((string) ($item['mukim_hrt'] ?? ''), (string) $mukim) === 0
                    || strcasecmp((string) ($item['field_2'] ?? ''), (string) $mukim) === 0;
            })
            ->filter(function ($item) use ($jenis) {
                if ($jenis === 'Semua') {
                    return true;
                }

                return strcasecmp((string) ($item['jenis_hrt'] ?? ''), (string) $jenis) === 0;
            })
            ->map(function ($row) {
                return collect($row)->only([
                    'jenis_hrt', 'nilai_sms', 'luas', 'dae_hrt', 'mukim_hrt', 'field_2', 'total',
                ])->map(function ($value) {
                    if ($value === null || (is_string($value) && trim($value) === '')) {
                        return 'N/A';
                    }

                    return $value;
                })->all();
            })
            ->values()
            ->all();
    }

    /**
     * Angular: preload ReportMarris {type:lampu_jalan, tmn:'00'} then filter client-side.
     * Current /report_marris SQL is broken — use marris/getMarrisData street_Lamp.
     */
    private function lampuJalanReportRows(array $filters): array
    {
        $tmn = $filters['tmn'] ?? 'Semua';
        $jenis = $filters['jenisLampu'] ?? 'Semua';

        $upstreamTmn = in_array($tmn, ['Semua', '00'], true) ? '00' : $tmn;
        $upstream = $this->service->getMarrisReport([
            'type' => 'lampu_jalan',
            'tmn' => $upstreamTmn,
        ]);

        $rows = collect($upstream['result'] ?? []);

        if ($rows->isEmpty()) {
            $records = $this->service->getMarrisFacilityRecords()['street_Lamp'] ?? [];
            if (empty($records)) {
                $records = $this->service->getDashboardData()['facilityMerge'] ?? [];
            }

            $rows = collect($records)->map(fn ($item) => [
                'jns_lampu' => $item['jns_lampu'] ?? $item['JNS_LAMPU'] ?? 'N/A',
                'bil_lampu' => $item['bil_lampu'] ?? $item['BIL_LAMPU'] ?? 'N/A',
                'nam_jln' => $item['nam_jln'] ?? $item['NAM_JLN'] ?? $item['nama_jalan'] ?? 'N/A',
                'nam_tmn' => $item['nam_tmn'] ?? $item['NAM_TMN'] ?? 'N/A',
                'poskod' => $item['poskod'] ?? $item['POSKOD'] ?? 'N/A',
                'lat' => $item['lat'] ?? $item['LAT'] ?? $item['latitude'] ?? $item['ILLAT'] ?? 'N/A',
                'long' => $item['long'] ?? $item['LONG'] ?? $item['longitude'] ?? $item['ILLON'] ?? 'N/A',
                'kod_taman' => $item['kod_taman'] ?? $item['KOD_TAMAN'] ?? null,
                'total' => 1,
            ]);
        }

        return $rows
            ->filter(fn ($item) => $this->matchesTaman(
                is_array($item) ? $item : [],
                (string) $tmn
            ))
            ->filter(function ($item) use ($jenis) {
                if ($jenis === 'Semua') {
                    return true;
                }

                return strcasecmp((string) ($item['jns_lampu'] ?? ''), (string) $jenis) === 0;
            })
            ->map(function ($row) {
                return collect($row)->only([
                    'jns_lampu', 'bil_lampu', 'nam_jln', 'nam_tmn', 'poskod', 'lat', 'long', 'total',
                ])->map(function ($value) {
                    if ($value === null || (is_string($value) && trim($value) === '')) {
                        return 'N/A';
                    }

                    return $value;
                })->all();
            })
            ->values()
            ->all();
    }

    private function papanTandaAmaranRows(): array
    {
        return $this->papanTandaReportRows('pptnda_amran', ['tmn' => 'Semua', 'kandungan' => 'Semua']);
    }

    private function papanTandaReportRows(string $type, array $filters): array
    {
        $records = $this->service->getMarrisFacilityRecords()['papan_tanda_list'] ?? [];
        if ($records === []) {
            $records = $this->service->getPapanTanda()['papan_tanda_list'] ?? [];
        }

        $needle = match ($type) {
            'pptnda_arh' => 'arah',
            'pptnda_tmn' => 'taman',
            'pptnda_jln' => 'jalan',
            default => 'amaran',
        };

        return collect($records)
            ->filter(function ($item) use ($needle, $type) {
                $jenis = strtolower((string) ($item['jenis_papan_tanda'] ?? $item['jenis'] ?? $item['kategori'] ?? ''));
                if ($type === 'pptnda_amran') {
                    return $jenis === '' || str_contains($jenis, 'amaran') || str_contains($jenis, 'tiang')
                        || (! str_contains($jenis, 'arah') && ! str_contains($jenis, 'jalan') && ! str_contains($jenis, 'taman'));
                }

                return str_contains($jenis, $needle);
            })
            ->filter(fn ($item) => $this->matchesTaman(is_array($item) ? $item : [], $filters['tmn'] ?? 'Semua'))
            ->filter(function ($item) use ($filters) {
                $selected = $filters['kandungan'] ?? 'Semua';
                if ($selected === 'Semua') {
                    return true;
                }

                return strcasecmp((string) ($item['kandungan'] ?? ''), $selected) === 0;
            })
            ->map(fn ($item) => [
                'jns_pt' => $item['jenis_papan_tanda'] ?? $item['jenis'] ?? 'N/A',
                'kandungan' => $item['kandungan'] ?? 'N/A',
                'nam_jln' => $item['nama_jalan'] ?? $item['nam_jln'] ?? 'N/A',
                'nam_tmn' => $item['taman'] ?? $item['nam_tmn'] ?? 'N/A',
                'poskod' => $item['poskod'] ?? 'N/A',
                'daerah' => $item['daerah'] ?? 'N/A',
                'lat' => $item['latitude'] ?? $item['lat'] ?? 'N/A',
                'long' => $item['longitude'] ?? $item['long'] ?? $item['lng'] ?? 'N/A',
                'total' => 1,
            ])
            ->values()
            ->all();
    }

    private function fallbackReportRows(array $filters): array
    {
        $type = $filters['type'];

        if ($type === 'harta') {
            if (($filters['jenisHarta'] ?? 'Semua') !== 'Semua') {
                return [];
            }

            return collect($this->service->getHarta()['Harta'] ?? [])
                ->filter(function ($item) use ($filters) {
                    return ($filters['mukim'] ?? 'Semua') === 'Semua'
                        || strcasecmp((string) ($item['field_2'] ?? ''), (string) $filters['mukim']) === 0;
                })
                ->map(fn ($item) => [
                    'jenis_hrt' => 'N/A',
                    'nilai_sms' => 'N/A',
                    'luas' => 'N/A',
                    'dae_hrt' => 'N/A',
                    'mukim_hrt' => $item['field_2'] ?? 'N/A',
                    'total' => (int) ($item['total'] ?? 0),
                ])
                ->values()
                ->all();
        }

        if ($type === 'parking') {
            return $this->service->getParkingReportRows($filters['tmn'] ?? 'Semua');
        }

        if (in_array($type, ['pptnda_arh', 'pptnda_tmn', 'pptnda_jln', 'pptnda_amran'], true)) {
            return $this->papanTandaReportRows($type, $filters);
        }

        if ($type === 'padang') {
            return $this->service->getPadangReportRows($filters['tmn'] ?? 'Semua');
        }

        if (in_array($type, ['lampu_jalan', 'pptnda_arh', 'pptnda_amran'], true)) {
            $dashboard = $this->service->getDashboardData();

            if ($type === 'lampu_jalan') {
                return collect($dashboard['facilityMerge'] ?? [])
                    ->filter(fn ($item) => $this->matchesTaman($item, $filters['tmn'] ?? 'Semua'))
                    ->filter(function ($item) use ($filters) {
                        return ($filters['jenisLampu'] ?? 'Semua') === 'Semua'
                            || strcasecmp((string) ($item['jns_lampu'] ?? ''), (string) $filters['jenisLampu']) === 0;
                    })
                    ->map(fn ($item) => [
                        'jns_lampu' => $item['jns_lampu'] ?? 'N/A',
                        'bil_lampu' => $item['BIL_LAMPU'] ?? 'N/A',
                        'nam_jln' => $item['NAM_JLN'] ?? 'N/A',
                        'nam_tmn' => $item['NAM_TMN'] ?? 'N/A',
                        'poskod' => $item['POSKOD'] ?? 'N/A',
                        'lat' => $item['lat'] ?? $item['ILLAT'] ?? 'N/A',
                        'long' => $item['long'] ?? $item['ILLON'] ?? 'N/A',
                        'total' => 1,
                    ])
                    ->values()
                    ->all();
            }

            $prefix = $type === 'pptnda_arh' ? 'PTAR' : 'PTAM';

            return collect($dashboard['marrisMerge'] ?? [])
                ->filter(fn ($item) => str_starts_with(strtoupper((string) ($item['OBJ_ID'] ?? '')), $prefix))
                ->filter(fn ($item) => $this->matchesTaman($item, $filters['tmn'] ?? 'Semua'))
                ->filter(function ($item) use ($filters) {
                    return ($filters['kandungan'] ?? 'Semua') === 'Semua'
                        || strcasecmp((string) ($item['KANDUNGAN'] ?? ''), (string) $filters['kandungan']) === 0;
                })
                ->map(fn ($item) => [
                    'jns_pt' => $item['jns_pt'] ?? 'N/A',
                    'kandungan' => $item['KANDUNGAN'] ?? 'N/A',
                    'nam_jln' => $item['NAM_JLN'] ?? 'N/A',
                    'nam_tmn' => $item['NAM_TMN'] ?? 'N/A',
                    'poskod' => $item['POSKOD'] ?? 'N/A',
                    'daerah' => $item['DAERAH'] ?? 'N/A',
                    'lat' => $item['lat'] ?? 'N/A',
                    'long' => $item['long'] ?? 'N/A',
                    'total' => 1,
                ])
                ->values()
                ->all();
        }

        return [];
    }

    private function matchesTaman(array $item, string $selected): bool
    {
        if ($selected === 'Semua' || $selected === '00') {
            return true;
        }

        $candidates = [
            $item['NAM_TMN'] ?? null,
            $item['nam_tmn'] ?? null,
            $item['nama_tmn'] ?? null,
            $item['KOD_TAMAN'] ?? null,
            $item['kod_taman'] ?? null,
        ];

        return collect($candidates)
            ->filter(fn ($value) => filled($value))
            ->contains(fn ($value) => strcasecmp((string) $value, $selected) === 0);
    }

    public function reportExport(Request $request, string $format)
    {
        abort_unless(in_array($format, ['pdf', 'excel'], true), 404);

        $validated = $request->validate([
            'reportType' => ['required', 'string', 'max:100'],
            'reportLabel' => ['required', 'string', 'max:100'],
            'rows' => ['required', 'array', 'min:1'],
            'rows.*' => ['array'],
            'headers' => ['required', 'array'],
            'headers.*' => ['string', 'max:100'],
            'total' => ['required', 'numeric'],
        ]);

        if ($format === 'pdf') {
            $binary = FacilityReportExporter::pdf(
                $validated['reportLabel'],
                $validated['headers'],
                $validated['rows'],
                $validated['total']
            );

            return response($binary, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="FacilityReport.pdf"',
            ]);
        }

        $binary = FacilityReportExporter::xlsx(
            $validated['reportLabel'],
            $validated['headers'],
            $validated['rows'],
            $validated['total']
        );

        return response($binary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="FacilityReport.xlsx"',
        ]);
    }
}
