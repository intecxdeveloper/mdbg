<?php

namespace App\Services;

use App\Support\MapAssets;
use Illuminate\Support\Facades\Http;

class SmartLicenseService
{
    private string $epbtUrl;

    private string $mdbgApiUrl;

    private string $geoserverWmsUrl;

    private string $imageUrl;

    private string $iconUrl;

    public function __construct()
    {
        // Match Angular environment.ts (working License GIS source of truth).
        $this->epbtUrl = rtrim((string) config('services.mdbg.epbt_url', env('EPBT_URL', 'http://175.139.242.50/epbtMDBG')), '/');

        $this->mdbgApiUrl = rtrim((string) config('services.mdbg.api_url', 'http://175.139.242.50/web-serviceMDBG/public/api'), '/');

        $this->geoserverWmsUrl = (string) config('services.mdbg.geoserver_wms_url', 'http://175.139.242.50/geoserver/MDBG/wms');

        $this->imageUrl = rtrim((string) config('services.mdbg.image_url', 'http://175.139.242.50/smartx_mdbg_img'), '/');

        $this->iconUrl = rtrim((string) config('services.mdbg.local_image_url', 'http://175.139.242.50/mdbg_icon'), '/');
    }

    public function getDashboardData(): array
    {
        $pelesenan = $this->getMdbgJson('/license/pelesenan_data');
        $premis = $pelesenan['pelesenan_data'] ?? (is_array($pelesenan) && array_is_list($pelesenan) ? $pelesenan : []);

        return [
            'jumlah' => $this->getJson('/get_jumlahEPBT_lesen_taksiran_sewa.php'),
            'bangsa' => $this->getJson('/get_statistik_bangsa_epbt.php'),
            'kategori' => $this->getJson('/get_statistik_kategori_pelesenEPBT.php'),
            'prestasi' => $this->getJson('/get_statistik_prestasi_kutipanLesen_epbt.php'),
            'statusBayaran' => $this->getJson('/get_status_bayaran.php'),
            'premis' => $premis,
            'mukim' => $this->groupPremisByMukim($premis),
            'gisConfig' => $this->gisConfig(),
        ];
    }

    public function getGisData(): array
    {
        $pelesenan = $this->getMdbgJson('/license/pelesenan_data');
        $premis = $pelesenan['pelesenan_data'] ?? (is_array($pelesenan) && array_is_list($pelesenan) ? $pelesenan : []);

        return [
            'premis' => $premis,
            // Same source as Angular LicenseService.data_status_pelesenan_gis()
            'statusLesenGis' => $this->unwrapList($this->getJson('/get_status_lesen_gis.json')),
            'gisConfig' => $this->gisConfig(),
        ];
    }

    public function getMdbgOptions(string $endpoint): array
    {
        return $this->getMdbgJson($endpoint);
    }

    public function postMdbgOptions(string $endpoint, array $payload): array
    {
        return $this->postMdbgJson($endpoint, $payload);
    }

    public function getLicenseReport(array $payload): array
    {
        return $this->postMdbgJson('/license/license_report', $payload);
    }

    private function gisConfig(): array
    {
        return array_merge([
            'geoserverURL' => url('/gis/geojson'),
            'geoserverWfsURL' => url('/gis/wfs'),
            'geojsonURL' => url('/gis/geojson'),
            'directGis' => true,
            'epbtURL' => $this->epbtUrl,
            'imageURL' => $this->imageUrl,
            'iconURL' => $this->iconUrl,
        ], MapAssets::config());
    }

    private function groupPremisByMukim(array $premis): array
    {
        return collect($premis)
            ->groupBy(fn ($item) => trim((string) ($item['mukim'] ?? $item['dae_syrkt'] ?? 'Tidak Diketahui')) ?: 'Tidak Diketahui')
            ->map(fn ($rows, $mukim) => [
                'mukim' => $mukim,
                'jumlah' => $rows->count(),
            ])
            ->sortByDesc('jumlah')
            ->values()
            ->all();
    }

    private function getMdbgJson(string $endpoint): array
    {
        return app(DirectMdbgService::class)->get($endpoint);
    }

    private function postMdbgJson(string $endpoint, array $payload): array
    {
        $json = app(DirectMdbgService::class)->post($endpoint, $payload);

        return is_array($json) && isset($json['Error Message']) ? [] : (is_array($json) ? $json : []);
    }

    private function getJson(string $endpoint): array
    {
        try {
            $response = Http::connectTimeout(5)
                ->timeout(30)
                ->acceptJson()
                ->get($this->epbtUrl.$endpoint);

            if (! $response->successful()) {
                return [];
            }

            $json = $response->json() ?? [];

            return is_array($json) ? $json : [];
        } catch (\Throwable $exception) {
            return [];
        }
    }

    private function unwrapList(array $payload): array
    {
        if (array_is_list($payload)) {
            return $payload;
        }

        $nested = $payload['data'] ?? $payload['items'] ?? $payload['result'] ?? null;

        return is_array($nested) && array_is_list($nested) ? $nested : [];
    }
}
