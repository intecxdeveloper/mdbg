<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as LaravelResponse;
use App\Services\PostgisLayerService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Throwable;

class EmarrisDataController extends Controller
{
    private const LAYERS = [
        'jalan_jrb' => 'MDBG:Jln_marris_JRB',
        'jalan_plb' => 'MDBG:Jln_marris_PLB',
        'mula_jrb' => 'MDBG:Pt_Mula_JRB',
        'mula_plb' => 'MDBG:Pt_Mula_PLB',
        'akhir_jrb' => 'MDBG:Pt_Akhir_JRB',
        'akhir_plb' => 'MDBG:Pt_Akhir_PLB',
        'papan_amaran' => 'MDBG:Pt_Amaran',
        'papan_arah' => 'MDBG:Pt_Arah',
        'papan_jalan' => 'MDBG:Pt_Nm_Jln',
        'papan_taman' => 'MDBG:Pt_Nm_Tmn',
        'bonggol' => 'MDBG:bonggol',
        'lampu' => 'MDBG:lampu_jalan',
        'mukim' => 'MDBG:Mukim_MDBG',
        'jalan_mdbg' => 'MDBG:Jalan_MDBG',
        'sungai' => 'MDBG:Sungai_MDBG',
        'daerah' => 'MDBG:Daerah_MDBG',
        'kawasan_operasi' => 'MDBG:kaw_oper_shp',
        'taman' => 'MDBG:Taman_MDBG',
    ];

    private const WMS_LAYERS = [
        'jalan_jrb' => 'MDBG:Jln_marris_JRB',
        'jalan_plb' => 'MDBG:Jln_marris_PLB',
        'mula_jrb' => 'MDBG:Pt_Mula_JRB',
        'mula_plb' => 'MDBG:Pt_Mula_PLB',
        'akhir_jrb' => 'MDBG:Pt_Akhir_JRB',
        'akhir_plb' => 'MDBG:Pt_Akhir_PLB',
        'jalan_mdbg' => 'MDBG:Jalan_MDBG',
        'sungai' => 'MDBG:Sungai_MDBG',
        'daerah' => 'MDBG:Daerah_MDBG',
        'mukim' => 'MDBG:Mukim_MDBG',
        'kawasan_operasi' => 'MDBG:kaw_oper_shp',
        'taman' => 'MDBG:Taman_MDBG',
        'guna_semasa' => 'MDBG:gunatanah_semasa_shp',
        'guna_zoning' => 'MDBG:gunatanah_zoning_shp',
        'lot_ndcdb' => 'MDBG:LOT_NDCDB_MDBG',
        'bonggol' => 'MDBG:bonggol',
        'papan_amaran' => 'MDBG:Pt_Amaran',
        'papan_arah' => 'MDBG:Pt_Arah',
        'papan_jalan' => 'MDBG:Pt_Nm_Jln',
        'papan_taman' => 'MDBG:Pt_Nm_Tmn',
        'lampu' => 'MDBG:lampu_jalan',
    ];

    public function page()
    {
        return view('emarris-module.emarris', [
            'initialDashboardData' => $this->dashboardFallbackData(),
        ]);
    }

    public function dashboard(): JsonResponse
    {
        try {
            $data = Cache::remember('emarris.dashboard.directdb.v1', now()->addMinutes(15), function () {
                $jalanJrbCount = (int) DB::table('marris.jrb_shp')->count();
                $jalanPlbCount = (int) DB::table('marris.plb_shp')->count();
                $lampuCount = (int) DB::table('facility.lampu_jalan_shp')->count();
                $bonggolCount = (int) DB::table('marris.bonggol_shp')->count();
                $amaran = (int) DB::table('marris.pt_amaran_shp')->count();
                $arah = (int) DB::table('marris.pt_arah_shp')->count();
                $jalanPt = (int) DB::table('marris.pt_nm_jln_shp')->count();
                $tamanPt = (int) DB::table('marris.pt_nm_tmn_shp')->count();
                $mulaJrb = (int) DB::table('marris.pt_mula_jrb_shp')->count();
                $mulaPlb = (int) DB::table('marris.pt_mula_plb_shp')->count();
                $akhirJrb = (int) DB::table('marris.pt_akhir_jrb_shp')->count();
                $akhirPlb = (int) DB::table('marris.pt_akhir_plb_shp')->count();

                $lampuJenis = DB::table('facility.lampu_jalan_shp')
                    ->select('jns_lampu', DB::raw('count(*) as total'))
                    ->groupBy('jns_lampu')
                    ->pluck('total', 'jns_lampu')
                    ->all();
                $bonggolJenis = DB::table('marris.bonggol_shp')
                    ->select('jns_bong', DB::raw('count(*) as total'))
                    ->groupBy('jns_bong')
                    ->pluck('total', 'jns_bong')
                    ->all();
                $jalanLokasi = DB::table('marris.jrb_shp')
                    ->select('nam_tmn', DB::raw('count(*) as total'))
                    ->groupBy('nam_tmn')
                    ->orderByDesc('total')
                    ->limit(12)
                    ->pluck('total', 'nam_tmn')
                    ->all();
                $mukimRows = DB::table('mukim_mdbg_shp')->select('mukim', 'luas_ha')->get();
                $mukim = $mukimRows->map(fn ($row) => [
                    'name' => $row->mukim,
                    'area_ha' => (float) $row->luas_ha,
                ])->all();

                $panjang = (float) DB::table('marris.jrb_shp')->sum('pjg_jln') + (float) DB::table('marris.plb_shp')->sum('pjg_jln');

                return [
                    'administration' => [
                        'district' => [
                            'name' => 'Kinta',
                            'area_ha' => 112805,
                        ],
                        'mdbg' => [
                            'name' => 'Kawasan Pentadbiran MDBG',
                            'area_ha' => 66119,
                        ],
                        'mukim' => $mukim,
                        'population' => 144988,
                        'source' => 'Unjuran RT MDBG 2025',
                    ],
                    'summary' => [
                        'jalan_jrb' => $jalanJrbCount,
                        'jalan_plb' => $jalanPlbCount,
                        'jumlah_jalan' => $jalanJrbCount + $jalanPlbCount,
                        'panjang_jalan_km' => round($panjang, 2),
                        'lampu' => $lampuCount,
                        'bonggol' => $bonggolCount,
                        'papan_tanda' => $amaran + $arah + $jalanPt + $tamanPt,
                    ],
                    'lampu' => $lampuJenis,
                    'lampu_jenis' => $lampuJenis,
                    'bonggol_jenis' => $bonggolJenis,
                    'jalan_lokasi' => $jalanLokasi,
                    'papan_tanda' => [
                        'Amaran' => $amaran,
                        'Arah' => $arah,
                        'Jalan' => $jalanPt,
                        'Taman' => $tamanPt,
                    ],
                    'point_mula' => [
                        'JRB' => $mulaJrb,
                        'PLB' => $mulaPlb,
                    ],
                    'point_akhir' => [
                        'JRB' => $akhirJrb,
                        'PLB' => $akhirPlb,
                    ],
                    'updated_at' => now()->toIso8601String(),
                ];
            });

            return response()->json($data);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json($this->dashboardFallbackData());
        }
    }

    private function dashboardFallbackData(): array
    {
        return [
            'administration' => [
                'district' => ['name' => 'Kinta', 'area_ha' => 112805],
                'mdbg' => ['name' => 'Kawasan Pentadbiran MDBG', 'area_ha' => 66119],
                'mukim' => [
                    ['name' => 'SUNGAI RAIA', 'area_ha' => 31618.7],
                    ['name' => 'SUNGAI TERAP', 'area_ha' => 10067],
                    ['name' => 'ULU KINTA', 'area_ha' => 63656.7],
                    ['name' => 'TEJA', 'area_ha' => 25160.9],
                    ['name' => 'TANJUNG TUALANG', 'area_ha' => 14262],
                    ['name' => 'BELANJA', 'area_ha' => 11269.2],
                ],
                'population' => 144988,
                'source' => 'Unjuran RT MDBG 2025',
            ],
            'summary' => [
                'jalan_jrb' => 1990,
                'jalan_plb' => 579,
                'jumlah_jalan' => 2569,
                'panjang_jalan_km' => 0,
                'lampu' => 6607,
                'bonggol' => 667,
                'papan_tanda' => 3329,
            ],
            'lampu' => [
                'KONKRIT' => 6122,
                'LYSAGHT' => 323,
                'GALVANI' => 144,
                'DEKORATIF' => 14,
                'Tidak Dinyatakan' => 4,
            ],
            'lampu_jenis' => [
                'KONKRIT' => 6122,
                'LYSAGHT' => 323,
                'GALVANI' => 144,
                'DEKORATIF' => 14,
                'Tidak Dinyatakan' => 4,
            ],
            'bonggol_jenis' => ['BITUMEN' => 667],
            'jalan_lokasi' => [
                'TAMAN TRONOH UNIVERSITI' => 46,
                'RPT SENTANG' => 39,
                'TAMAN BEMBAN RAYA' => 35,
                'TAMAN BATU GAJAH PERDANA' => 33,
                'BANDAR SRI PENGKALAN' => 32,
                'KAMPUNG BARU SUNGAI DURIAN' => 30,
                'J. PERINDUSTRIAN PENGKALAN II @SILVERVALLEY' => 29,
                'TAMAN MESRA RIA' => 28,
                'TAMAN SRI WANGSA' => 27,
                'TAMAN PUSING BARU' => 27,
                'TAMAN DESA SENTRAL' => 26,
                'RPT DESA CHANGKAT III' => 26,
            ],
            'papan_tanda' => [
                'Amaran' => 1540,
                'Arah' => 106,
                'Jalan' => 1619,
                'Taman' => 64,
            ],
            'point_mula' => ['JRB' => 1990, 'PLB' => 579],
            'point_akhir' => ['JRB' => 1990, 'PLB' => 579],
            'offline' => true,
            'updated_at' => now()->toIso8601String(),
        ];
    }

    public function layer(Request $request, string $layer): JsonResponse
    {
        abort_unless(array_key_exists($layer, self::LAYERS), 404);

        $maxFeatures = min(max((int) $request->integer('limit', 2500), 1), 7000);
        $cacheKey = "emarris.layer.{$layer}.{$maxFeatures}";

        try {
            $geoJson = Cache::remember($cacheKey.'.directdb', now()->addMinutes(15), function () use ($layer, $maxFeatures) {
                return app(PostgisLayerService::class)->featureCollection(
                    self::LAYERS[$layer],
                    null,
                    null,
                    $maxFeatures
                );
            });

            return response()->json($geoJson);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'type' => 'FeatureCollection',
                'features' => [],
                'message' => 'Layer GeoServer MDBG tidak dapat dimuatkan.',
            ], 502);
        }
    }

    public function wms(Request $request): LaravelResponse
    {
        $aliases = array_filter(explode(',', (string) $request->query('layers')));
        abort_if($aliases === [], 400);

        $layers = [];

        foreach ($aliases as $alias) {
            abort_unless(array_key_exists($alias, self::WMS_LAYERS), 404);
            $layers[] = self::WMS_LAYERS[$alias];
        }

        $query = $request->query();
        $query['layers'] = implode(',', $layers);
        $query['service'] = 'WMS';

        if (($query['render'] ?? null) === 'small_lamp_points' && $aliases === ['lampu']) {
            $query['sld_body'] = $this->lampPointSld();
        }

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

            return response('', 502, [
                'Content-Type' => 'image/png',
            ]);
        }
    }

    public function report(Request $request): JsonResponse
    {
        $type = (string) $request->query('type', '');
        $search = trim((string) $request->query('search', ''));
        $taman = trim((string) $request->query('taman', ''));
        $page = max((int) $request->integer('page', 1), 1);
        $perPage = min(max((int) $request->integer('per_page', 10), 1), 100);

        $reportLayers = $this->reportLayers();

        abort_if($type !== '' && ! array_key_exists($type, $reportLayers), 422);

        try {
            $selectedLayers = $type !== '' ? [$type => $reportLayers[$type]] : $reportLayers;
            $cacheScope = $type !== '' ? $type : 'all';

            $items = $this->reportItems($selectedLayers, $cacheScope);

            $items = array_values(array_filter($items, function (array $item) use ($taman, $search) {
                if ($taman !== '' && strcasecmp($item['taman'], $taman) !== 0) {
                    return false;
                }

                if ($search !== '') {
                    $haystack = mb_strtolower(implode(' ', $item));

                    if (! str_contains($haystack, mb_strtolower($search))) {
                        return false;
                    }
                }

                return true;
            }));

            $total = count($items);
            $offset = ($page - 1) * $perPage;

            return response()->json([
                'data' => array_values(array_slice($items, $offset, $perPage)),
                'meta' => [
                    'page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'last_page' => max((int) ceil($total / $perPage), 1),
                ],
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Data laporan tidak dapat dimuatkan.',
            ], 502);
        }
    }

    public function reportOptions(): JsonResponse
    {
        $reportLayers = $this->reportLayers();
        $types = collect($reportLayers)
            ->map(fn (array $config, string $key) => [
                'value' => $key,
                'label' => $config['label'],
            ])
            ->values()
            ->all();

        try {
            $features = app(PostgisLayerService::class)
                ->featureCollection(self::LAYERS['taman'], null, null, 5000)['features'] ?? [];

            $taman = collect($features)
                ->map(function (array $feature) {
                    return $this->extractTamanName($this->properties($feature));
                })
                ->merge($this->fallbackTamanOptions())
                ->filter()
                ->unique(fn (string $name) => mb_strtolower($name))
                ->sort(SORT_NATURAL | SORT_FLAG_CASE)
                ->values()
                ->all();

            return response()->json([
                'types' => $types,
                'taman' => $taman,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'types' => $types,
                'taman' => $this->fallbackTamanOptions(),
            ]);
        }
    }

    private function fallbackTamanOptions(): array
    {
        return collect([
            'Anjung Bemban Maju',
            'Bandar Baru Puspa',
            'Bandar Baru Siputeh',
            'Bandar Pulai Jaya',
            'Bandar Seri Botani',
            'Bandar Sri Pengkalan',
            'Bandar Tasik Idaman',
            'Dataran Bemban Jaya',
            'Kampung Baru Sungai Durian',
            'Kampung Serani',
            'L/B P Bemban Raya 11/12',
            'L/B P Pinji Perdana 15',
            'L/B P Pinji Selatan 27',
            'L Tepi T/H 6 Taman Tronoh Hijau',
            'Medan Bali Emas',
            'RPT Desa Changkat III',
            'RPT Sentang',
            'Taman Aman',
            'Taman Batu Gajah Perdana',
            'Taman Bemban Raya',
            'Taman Bemban Setia',
            'Taman Bemban Suria',
            'Taman Desa Changkat',
            'Taman Desa Sentral',
            'Taman Halaman Tualang Indah',
            'Taman Kwong Yik',
            'Taman Mesra Ria',
            'Taman Pinji Perdana',
            'Taman Pusing Baru',
            'Taman Senawi',
            'Taman Seri Raia',
            'Taman Sri Wangsa',
            'Taman Tronoh',
            'Taman Tronoh Hijau',
            'Taman Tronoh Universiti',
            'Tronoh Akasia 8',
        ])
            ->map(fn (string $name) => trim($name))
            ->unique(fn (string $name) => mb_strtolower($name))
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
            ->all();
    }

    private function reportLayers(): array
    {
        return [
            'papan_arah' => ['label' => 'Papan Tanda Arah', 'fields' => 'OBJ_ID,NAM_JLN,NAM_TMN,KANDUNGAN'],
            'papan_taman' => ['label' => 'Papan Tanda Taman', 'fields' => null],
            'papan_amaran' => ['label' => 'Papan Tanda Amaran', 'fields' => 'OBJ_ID,NAM_JLN,NAM_TMN,KANDUNGAN'],
            'papan_jalan' => ['label' => 'Papan Tanda Jalan', 'fields' => 'OBJ_ID,NAM_JLN,NAM_TMN'],
            'bonggol' => ['label' => 'Bonggol', 'fields' => 'OBJ_ID,nama_jalan,NAM_TMN,JNS_BONG'],
            'jalan_jrb' => ['label' => 'Jalan MARRIS JRB', 'fields' => 'OBJ_ID,NAM_JLN,NAM_TMN,REMARKS'],
            'jalan_plb' => ['label' => 'Jalan MARRIS PLB', 'fields' => 'OBJ_ID,NAM_TMN,REMARKS'],
            'lampu' => ['label' => 'Tiang Lampu', 'fields' => 'OBJ_ID,NAM_JLN,NAM_TMN,JNS_LAMPU'],
        ];
    }

    private function reportItems(array $selectedLayers, string $cacheScope): array
    {
        return Cache::remember("emarris.report.items.v3.{$cacheScope}", now()->addMinutes(15), function () use ($selectedLayers) {
            $postgis = app(PostgisLayerService::class);
            $reportItems = [];

            foreach ($selectedLayers as $key => $config) {
                $features = $postgis->featureCollection(
                    self::LAYERS[$key],
                    null,
                    null,
                    7000
                )['features'] ?? [];

                foreach ($features as $feature) {
                    if (! is_array($feature)) {
                        continue;
                    }

                    $reportItems[] = $this->reportItem(
                        $key,
                        $config['label'],
                        $this->properties($feature),
                        $feature['geometry'] ?? null
                    );
                }
            }

            usort($reportItems, fn (array $a, array $b) => strcmp($a['maklumat'], $b['maklumat']));

            return $reportItems;
        });
    }

    private function wfsUrl(): string
    {
        return (string) config('services.mdbg.geoserver_wfs_url');
    }

    private function lampPointSld(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<sld:StyledLayerDescriptor version="1.0.0"
    xmlns:sld="http://www.opengis.net/sld"
    xmlns:ogc="http://www.opengis.net/ogc"
    xmlns:xlink="http://www.w3.org/1999/xlink"
    xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
    <sld:NamedLayer>
        <sld:Name>MDBG:lampu_jalan</sld:Name>
        <sld:UserStyle>
            <sld:FeatureTypeStyle>
                <sld:Rule>
                    <ogc:Filter><ogc:PropertyIsEqualTo><ogc:PropertyName>JNS_LAMPU</ogc:PropertyName><ogc:Literal>KONKRIT</ogc:Literal></ogc:PropertyIsEqualTo></ogc:Filter>
                    <sld:PointSymbolizer><sld:Graphic><sld:Mark><sld:WellKnownName>circle</sld:WellKnownName><sld:Fill><sld:CssParameter name="fill">#0F4C81</sld:CssParameter></sld:Fill><sld:Stroke><sld:CssParameter name="stroke">#ffffff</sld:CssParameter><sld:CssParameter name="stroke-width">0.5</sld:CssParameter></sld:Stroke></sld:Mark><sld:Size>5</sld:Size></sld:Graphic></sld:PointSymbolizer>
                </sld:Rule>
                <sld:Rule>
                    <ogc:Filter><ogc:PropertyIsEqualTo><ogc:PropertyName>JNS_LAMPU</ogc:PropertyName><ogc:Literal>LYSAGHT</ogc:Literal></ogc:PropertyIsEqualTo></ogc:Filter>
                    <sld:PointSymbolizer><sld:Graphic><sld:Mark><sld:WellKnownName>circle</sld:WellKnownName><sld:Fill><sld:CssParameter name="fill">#38bdf8</sld:CssParameter></sld:Fill><sld:Stroke><sld:CssParameter name="stroke">#ffffff</sld:CssParameter><sld:CssParameter name="stroke-width">0.5</sld:CssParameter></sld:Stroke></sld:Mark><sld:Size>5</sld:Size></sld:Graphic></sld:PointSymbolizer>
                </sld:Rule>
                <sld:Rule>
                    <ogc:Filter><ogc:PropertyIsEqualTo><ogc:PropertyName>JNS_LAMPU</ogc:PropertyName><ogc:Literal>GALVANI</ogc:Literal></ogc:PropertyIsEqualTo></ogc:Filter>
                    <sld:PointSymbolizer><sld:Graphic><sld:Mark><sld:WellKnownName>circle</sld:WellKnownName><sld:Fill><sld:CssParameter name="fill">#f59e0b</sld:CssParameter></sld:Fill><sld:Stroke><sld:CssParameter name="stroke">#ffffff</sld:CssParameter><sld:CssParameter name="stroke-width">0.5</sld:CssParameter></sld:Stroke></sld:Mark><sld:Size>5</sld:Size></sld:Graphic></sld:PointSymbolizer>
                </sld:Rule>
                <sld:Rule>
                    <ogc:Filter><ogc:PropertyIsEqualTo><ogc:PropertyName>JNS_LAMPU</ogc:PropertyName><ogc:Literal>DEKORATIF</ogc:Literal></ogc:PropertyIsEqualTo></ogc:Filter>
                    <sld:PointSymbolizer><sld:Graphic><sld:Mark><sld:WellKnownName>circle</sld:WellKnownName><sld:Fill><sld:CssParameter name="fill">#ef4444</sld:CssParameter></sld:Fill><sld:Stroke><sld:CssParameter name="stroke">#ffffff</sld:CssParameter><sld:CssParameter name="stroke-width">0.5</sld:CssParameter></sld:Stroke></sld:Mark><sld:Size>5</sld:Size></sld:Graphic></sld:PointSymbolizer>
                </sld:Rule>
                <sld:Rule>
                    <sld:ElseFilter/>
                    <sld:PointSymbolizer><sld:Graphic><sld:Mark><sld:WellKnownName>circle</sld:WellKnownName><sld:Fill><sld:CssParameter name="fill">#22c55e</sld:CssParameter></sld:Fill><sld:Stroke><sld:CssParameter name="stroke">#ffffff</sld:CssParameter><sld:CssParameter name="stroke-width">0.5</sld:CssParameter></sld:Stroke></sld:Mark><sld:Size>5</sld:Size></sld:Graphic></sld:PointSymbolizer>
                </sld:Rule>
            </sld:FeatureTypeStyle>
        </sld:UserStyle>
    </sld:NamedLayer>
</sld:StyledLayerDescriptor>
XML;
    }

    private function featureQuery(string $layer, ?string $properties = null): array
    {
        return array_filter([
            'service' => 'WFS',
            'version' => '1.1.0',
            'request' => 'GetFeature',
            'typeName' => $layer,
            'outputFormat' => 'application/json',
            'srsName' => 'EPSG:4326',
            'propertyName' => $properties,
        ]);
    }

    private function hitsQuery(string $layer): array
    {
        return [
            'service' => 'WFS',
            'version' => '1.1.0',
            'request' => 'GetFeature',
            'typeName' => $layer,
            'resultType' => 'hits',
        ];
    }

    private function numberMatched(string $xml): int
    {
        preg_match('/numberOfFeatures="(\d+)"/', $xml, $matches);

        return (int) ($matches[1] ?? 0);
    }

    private function properties(array $feature): array
    {
        $properties = $feature['properties'] ?? [];
        if (! is_array($properties)) {
            return [];
        }

        // PostGIS to_jsonb keys are lowercase; report helpers still expect GeoServer-style names.
        $normalized = [];
        foreach ($properties as $key => $value) {
            $normalized[(string) $key] = $value;
            $upper = strtoupper((string) $key);
            if (! array_key_exists($upper, $normalized)) {
                $normalized[$upper] = $value;
            }
        }

        return $normalized;
    }

    private function sumProperty(array $features, string $property): float
    {
        return array_reduce($features, function (float $total, array $feature) use ($property) {
            return $total + (float) ($this->properties($feature)[$property] ?? 0);
        }, 0.0);
    }

    private function groupByProperty(array $features, string $property, ?string $sumProperty = null): array
    {
        $groups = [];

        foreach ($features as $feature) {
            $properties = $this->properties($feature);
            $label = trim((string) ($properties[$property] ?? 'Tidak Dinyatakan'));
            $label = $label !== '' ? $label : 'Tidak Dinyatakan';
            $value = $sumProperty ? max((int) ($properties[$sumProperty] ?? 1), 1) : 1;
            $groups[$label] = ($groups[$label] ?? 0) + $value;
        }

        arsort($groups);

        return $groups;
    }

    private function groupRoadLocations(array $features): array
    {
        $groups = $this->groupByProperty($features, 'NAM_TMN');
        $groups = array_filter($groups, fn (int $value, string $key) => $key !== 'Tidak Dinyatakan', ARRAY_FILTER_USE_BOTH);

        return $groups;
    }

    private function administrationMukim(array $features): array
    {
        $displayedMukim = [
            'SUNGAI RAIA',
            'SUNGAI TERAP',
            'ULU KINTA',
            'TEJA',
            'TANJUNG TUALANG',
            'BELANJA',
        ];

        $mukim = [];

        foreach ($features as $feature) {
            $properties = $this->properties($feature);
            $name = strtoupper(trim((string) ($properties['MUKIM'] ?? '')));

            if (! in_array($name, $displayedMukim, true)) {
                continue;
            }

            $mukim[$name] = (float) ($properties['LUAS_HA'] ?? 0);
        }

        return array_map(
            fn (string $name) => [
                'name' => $name,
                'area_ha' => $mukim[$name] ?? 0,
            ],
            $displayedMukim
        );
    }

    private function reportItem(string $type, string $label, array $properties, ?array $geometry = null): array
    {
        $road = $properties['NAM_JLN'] ?? $properties['nama_jalan'] ?? '';
        $taman = $this->extractTamanName($properties);
        $category = $properties['JNS_BONG']
            ?? $properties['JNS_LAMPU']
            ?? $properties['KANDUNGAN']
            ?? $properties['REMARKS']
            ?? '';

        $detail = collect([$label, $road, $category])
            ->filter(fn ($value) => trim((string) $value) !== '')
            ->implode(' - ');

        [$longitude, $latitude] = $this->pointCoordinates($geometry);

        return [
            'id' => (string) ($properties['OBJ_ID'] ?? $properties['obj_id'] ?? '-'),
            'type' => $type,
            'maklumat' => $detail !== '' ? $detail : $label,
            'taman' => $taman !== '' ? (string) $taman : '-',
            'status' => (string) ($properties['REMARKS'] ?? 'Aktif'),
            'tarikh' => (string) ($properties['UPDT_DATE'] ?? $properties['CRTD_DATE'] ?? '-'),
            'nama_taman' => $taman !== '' ? (string) $taman : $this->firstProperty($properties, ['NAMA_TMN', 'NAM_TMN', 'NAMA', 'NAME'], '-'),
            'kod_taman' => $this->firstProperty($properties, ['KOD_TMN', 'KOD_TAMAN', 'KD_TAMAN', 'KD_TMN', 'KOD', 'CODE'], 'N/A'),
            'poskod' => $this->firstProperty($properties, ['POSKOD', 'POSTCODE', 'POS_KOD', 'POSTALCODE'], '-'),
            'daerah' => $this->firstProperty($properties, ['DAERAH', 'DISTRICT', 'NAMA_DAERAH'], 'KINTA'),
            'latitud' => $latitude !== null ? round($latitude, 10) : $this->firstProperty($properties, ['LATITUD', 'LATITUDE', 'LAT'], '-'),
            'longitud' => $longitude !== null ? round($longitude, 10) : $this->firstProperty($properties, ['LONGITUD', 'LONGITUDE', 'LON', 'LNG'], '-'),
            'jumlah' => 1,
        ];
    }

    private function firstProperty(array $properties, array $fields, string $default = '-'): string
    {
        foreach ($fields as $field) {
            $value = trim((string) ($properties[$field] ?? ''));

            if ($value !== '') {
                return $value;
            }
        }

        return $default;
    }

    private function pointCoordinates(?array $geometry): array
    {
        if (! $geometry || ($geometry['type'] ?? '') !== 'Point') {
            return [null, null];
        }

        $coordinates = $geometry['coordinates'] ?? [];

        return [
            isset($coordinates[0]) ? (float) $coordinates[0] : null,
            isset($coordinates[1]) ? (float) $coordinates[1] : null,
        ];
    }

    private function extractTamanName(array $properties): string
    {
        $preferredFields = [
            'NAMA_TMN',
            'NAM_TMN',
            'NAMA_TAMAN',
            'NM_TAMAN',
            'NM_TMN',
            'NAMA_TM',
            'NAMATAMAN',
            'NAMATMN',
            'TAMAN',
            'NAMA',
            'NAME',
            'nama_taman',
            'Nama_Taman',
        ];

        foreach ($preferredFields as $field) {
            $value = trim((string) ($properties[$field] ?? ''));

            if ($value !== '') {
                return $value;
            }
        }

        foreach ($properties as $field => $value) {
            $fieldName = mb_strtolower((string) $field);

            if (
                (str_contains($fieldName, 'taman') || str_contains($fieldName, 'tmn'))
                && trim((string) $value) !== ''
            ) {
                return trim((string) $value);
            }
        }

        return '';
    }
}
