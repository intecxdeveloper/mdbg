<?php

namespace App\Services\Module;

class LicenseModuleService extends BaseModuleService
{
    public function dashboardData(): array
    {
        $pelesenan = $this->api->getPublic('license/pelesenan_data') ?? [];
        $statusBayaran = $this->epbt->get('get_status_bayaran.php') ?? [];

        return [
            'kpis' => $this->paymentKpis(is_array($statusBayaran) ? $statusBayaran : []),
            'charts' => [
                'statusBayaran' => ChartDataBuilder::statusChart(is_array($statusBayaran) ? $statusBayaran : []),
                'lokasiPremis' => ChartDataBuilder::mukimChart($pelesenan, 'pelesenan_data', 'mukim'),
                'kategoriPremis' => ChartDataBuilder::categoryChart($pelesenan, 'pelesenan_data', 'kate_lsn'),
            ],
            'mapMarkers' => [
                'pelesenan' => ChartDataBuilder::extractMarkers($pelesenan, 'pelesenan_data', 40000),
            ],
        ];
    }

    public function gisData(): array
    {
        $pelesenan = $this->api->getPublic('license/pelesenan_data') ?? [];

        return [
            'mapMarkers' => [
                'pelesenan' => ChartDataBuilder::extractMarkers($pelesenan, 'pelesenan_data', 40000),
            ],
        ];
    }

    public function reportFilters(): array
    {
        return [
            'taman' => $this->api->getPublic('license/list_taman_rmhKedai') ?? [],
            'mukim' => $this->api->getPublic('license/list_mukim_kilang') ?? [],
        ];
    }

    public function statisticData(): array
    {
        return $this->dashboardData();
    }

    protected function paymentKpis(array $rows): array
    {
        $labels = ['B' => 'Bil', 'R' => 'Resit', 'J' => 'Jurnal', 'T' => 'Tertunggak'];
        $mapped = collect($rows)->mapWithKeys(fn (array $row) => [
            $row['status'] ?? '' => (int) ($row['total'] ?? 0),
        ]);

        return collect($labels)->map(fn (string $label, string $key) => [
            'label' => $label,
            'value' => (int) ($mapped[$key] ?? 0),
        ])->values()->all();
    }
}
