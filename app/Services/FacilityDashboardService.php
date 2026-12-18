<?php

namespace App\Services;

use App\Support\MapAssets;
use Illuminate\Support\Facades\Http;

class FacilityDashboardService
{
    private string $baseUrl;

    private string $geoserverBaseUrl;

    private string $geoserverWmsUrl;

    private string $epbtUrl;

    private string $iconUrl;

    public function __construct()
    {
        // Match Angular environment.ts (working Facility GIS source of truth).
        $this->baseUrl = rtrim((string) config('services.mdbg.api_url', 'http://175.139.242.50/web-serviceMDBG/public/api'), '/');

        $this->geoserverBaseUrl = rtrim((string) config('services.mdbg.geoserver_base_url', 'http://175.139.242.50'), '/');

        $this->geoserverWmsUrl = (string) config(
            'services.mdbg.geoserver_wms_url',
            'http://175.139.242.50/geoserver/MDBG/wms'
        );

        $this->epbtUrl = rtrim((string) config('services.mdbg.epbt_url', 'http://175.139.242.50/epbtMDBG'), '/');

        $this->iconUrl = rtrim((string) config('services.mdbg.local_image_url', 'http://175.139.242.50/mdbg_icon'), '/');
    }

    public const PADANG_CQL = "aktiviti ILIKE '%padang%' OR aktiviti2 ILIKE '%padang%'";

    public function getDashboardData()
    {
        $data = $this->getJson('/facility/facilityDashboard');

        return $this->enrichDashboardData(is_array($data) ? $data : []);
    }

    /**
     * Padang lives in tanah_lapang_shp (aktiviti contains "padang"), not empty padang_shp.
     * Dashboard KPI, laporan, and GIS must all use this same definition.
     */
    public function enrichDashboardData(array $data): array
    {
        $derived = $this->countPadang();
        if ($derived > 0) {
            $data['padang'] = $derived;
        }

        return $data;
    }

    public function isPadangActivity(array $item): bool
    {
        $activity = strtolower(trim(
            (string) ($item['aktiviti'] ?? '').' '.(string) ($item['aktiviti2'] ?? '')
        ));

        return str_contains($activity, 'padang');
    }

    public function countPadang(): int
    {
        return (int) collect($this->getPadangReportRows())->sum(
            fn ($row) => (int) ($row['total'] ?? 1)
        );
    }

    /**
     * Same rows as EIS / Facility laporan type=padang.
     *
     * @return list<array<string, mixed>>
     */
    public function getPadangReportRows(string $taman = 'Semua'): array
    {
        return collect($this->getTanahLapangRows())
            ->filter(fn ($item) => is_array($item) && $this->isPadangActivity($item))
            ->filter(function ($item) use ($taman) {
                if (in_array($taman, ['Semua', '00', ''], true)) {
                    return true;
                }

                return strcasecmp((string) ($item['n_lokasi'] ?? ''), $taman) === 0
                    || strcasecmp((string) ($item['nama_tmn'] ?? ''), $taman) === 0;
            })
            ->map(function ($item) {
                $hectare = is_numeric($item['luashek'] ?? null) ? (float) $item['luashek'] : null;

                return [
                    'nama_tmn' => $item['n_lokasi'] ?? $item['nama_tmn'] ?? 'N/A',
                    'luas_km' => $hectare === null ? 'N/A' : round($hectare / 100, 6),
                    'luas_h' => $hectare ?? 'N/A',
                    'luas_ekar' => $hectare === null ? 'N/A' : round($hectare * 2.47105, 6),
                    'aktiviti' => $item['aktiviti'] ?? 'N/A',
                    'aktiviti2' => $item['aktiviti2'] ?? 'N/A',
                    'total' => (int) ($item['total'] ?? 1),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getTanahLapangRows(): array
    {
        $response = $this->getFacilityReport([
            'type' => 'tanah_lapang',
            'mukim' => 'Semua',
            'status' => 'Semua',
        ]);

        $rows = $response['result'] ?? [];

        return is_array($rows) ? $rows : [];
    }

    /**
     * Same source as dashboard parking KPI / GIS markers.
     *
     * @return list<array<string, mixed>>
     */
    public function getParkingReportRows(string $taman = 'Semua'): array
    {
        return collect($this->getPubLocation()['parking'] ?? [])
            ->filter(function ($item) use ($taman) {
                if (! is_array($item)) {
                    return false;
                }
                if (in_array($taman, ['Semua', '00', ''], true)) {
                    return true;
                }

                return strcasecmp((string) ($item['nam_tmn'] ?? ''), $taman) === 0
                    || strcasecmp((string) ($item['NAM_TMN'] ?? ''), $taman) === 0
                    || strcasecmp((string) ($item['kod_taman'] ?? ''), $taman) === 0;
            })
            ->map(fn ($item) => [
                'nam_tmn' => $item['nam_tmn'] ?? $item['NAM_TMN'] ?? 'N/A',
                'latitude' => $item['latitude'] ?? $item['lat'] ?? 'N/A',
                'longitude' => $item['longitude'] ?? $item['long'] ?? $item['lng'] ?? 'N/A',
                'no_petak' => $item['no_petak'] ?? 'N/A',
                'total' => 1,
            ])
            ->values()
            ->all();
    }

    public function getMarrisDashboard()
    {
        return $this->getJson('/marris_dashboard');
    }

    public function getMarrisFacilityRecords()
    {
        return $this->getJson('/marris/getMarrisData', 120);
    }

    public function getPubLocation()
    {
        return $this->getJson('/facility/getPub_location');
    }

    public function getPapanTanda()
    {
        return $this->getJson('/list_papan_tanda');
    }

    public function getLampu()
    {
        return $this->getJson('/facility/getStreetLamp');
    }

    public function getHarta()
    {
        return $this->getJson('/list_harta');
    }

    public function getMukimHarta(): array
    {
        return $this->getJson('/get_mukim_list_harta');
    }

    public function getMukimSewaan(): array
    {
        return $this->getJson('/get_mukim_list_sewaan');
    }

    public function getMukim(): array
    {
        return $this->getJson('/mukim');
    }

    public function getTaman(): array
    {
        return $this->getJson('/list_taman');
    }

    public function getJenisHarta(string $mukim): array
    {
        return $this->postJson('/facility/jenis_harta', [
            'mukim' => $mukim,
        ]);
    }

    public function getStatusWarta(string $mukim): array
    {
        return $this->postJson('/facility/status_warta', [
            'mukim' => $mukim,
        ]);
    }

    public function getKategoriSewaan(string $mukim): array
    {
        return $this->postJson('/facility/kategori_sewaan', [
            'mukim' => $mukim,
        ]);
    }

    public function getJenisLampu(string $taman): array
    {
        return $this->postJson('/facility/jenis_lampu', [
            'tmn' => $taman,
        ]);
    }

    public function getKandunganPapanTanda(string $type, string $taman): array
    {
        return $this->postJson('/facility/kandungan_pt', [
            'type' => $type,
            'tmn' => $taman,
        ]);
    }

    public function getMarrisReport(array $filters): array
    {
        return $this->postJson('/report_marris', $filters);
    }

    public function generateFacilityPdf(array $payload, bool $useGeneralTemplate): array
    {
        return $this->postJson(
            $useGeneralTemplate ? '/pdf' : '/facility/pdfFacility',
            $payload,
            120
        );
    }

    public function generateFacilityExcel(array $payload): ?string
    {
        try {
            $response = Http::timeout(120)
                ->accept('*/*')
                ->post($this->baseUrl . '/file-export', $payload);

            return $response->successful() ? $response->body() : null;
        } catch (\Throwable $exception) {
            return null;
        }
    }

    public function getFacilityReport(array $filters): array
    {
        return $this->postJson('/facility/facility_report', $filters);
    }

    /**
     * Full Harta rows from GeoServer WFS (Angular map layer MDBG:harta).
     * Used when POST /facility/facility_report type=harta fails on the API SQL.
     */
    public function getHartaWfsFeatures(): array
    {
        $payload = app(PostgisLayerService::class)->featureCollection('harta', null, null, 8000);
        $features = $payload['features'] ?? [];

        return is_array($features) ? $features : [];
    }

    public function getSewaan()
    {
        return $this->getJson('/list_sewaan', 20);
    }

    /**
     * Sewaan payment-status markers (Bil/Resit/Tertunggak/Jurnal).
     * Same source as Angular AssessmentService.data_sewaan_gis().
     */
    public function getSewaanStatusGis(): array
    {
        $json = $this->getEpbtGisPayload('/get_status_bayaran_sewaan_gis.json');
        if ($json !== []) {
            return $json;
        }

        return $this->getEpbtGisPayload('/get_status_bayaran_sewaan_gis.php');
    }

    private function getEpbtGisPayload(string $endpoint): array
    {
        try {
            $response = Http::timeout(90)
                ->acceptJson()
                ->get($this->epbtUrl.$endpoint);

            if (! $response->successful()) {
                return [];
            }

            $payload = $response->json();

            if (! is_array($payload)) {
                return [];
            }

            if (array_is_list($payload)) {
                return $payload;
            }

            $rows = $payload['data'] ?? $payload['items'] ?? [];

            return is_array($rows) && array_is_list($rows) ? $rows : [];
        } catch (\Throwable $exception) {
            return [];
        }
    }

    public function getGisConfig()
    {
        return array_merge([
            'apiUrl' => $this->baseUrl,
            'geoserverBaseURL' => $this->geoserverBaseUrl,
            'geoserverURL' => url('/gis/geojson'),
            'geoserverWfsURL' => url('/gis/wfs'),
            'geojsonURL' => url('/gis/geojson'),
            'directGis' => true,
            'epbtURL' => $this->epbtUrl,
            'iconURL' => $this->iconUrl,
        ], MapAssets::config());
    }

    private function getJson(string $endpoint, int $timeout = 60): array
    {
        return app(DirectMdbgService::class)->get($endpoint);
    }

    private function postJson(string $endpoint, array $payload, int $timeout = 60): array
    {
        $json = app(DirectMdbgService::class)->post($endpoint, $payload);

        if (is_array($json) && isset($json['Error Message'])) {
            return [];
        }

        return is_array($json) ? $json : [];
    }
}
