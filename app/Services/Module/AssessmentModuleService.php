<?php

namespace App\Services\Module;

class AssessmentModuleService extends BaseModuleService
{
    public function dashboardData(): array
    {
        $penilaian = $this->api->getPublic('assessment/penilaian_lokasi') ?? [];
        $statusBayaran = $this->epbt->get('get_status_bayaran_taksiran.php') ?? [];

        return [
            'kpis' => $this->paymentKpis(is_array($statusBayaran) ? $statusBayaran : [], true),
            'charts' => [
                'statusBayaran' => ChartDataBuilder::statusChart(is_array($statusBayaran) ? $statusBayaran : []),
                'lokasiPremis' => ChartDataBuilder::mukimChart($penilaian, 'penilaian_lokasi', 'mukim'),
                'kategoriPremis' => ChartDataBuilder::categoryChart($penilaian, 'penilaian_lokasi', 'kate_tak'),
            ],
            'mapMarkers' => [
                'penilaian' => ChartDataBuilder::extractMarkers($penilaian, 'penilaian_lokasi', 500),
            ],
        ];
    }

    public function gisData(): array
    {
        $penilaian = $this->api->getPublic('assessment/penilaian_lokasi') ?? [];
        $sewaan = $this->api->getPublic('assessment/sewaan_data') ?? [];

        return [
            'mapMarkers' => [
                'penilaian' => ChartDataBuilder::extractMarkers($penilaian, 'penilaian_lokasi', 800),
                'sewaan' => ChartDataBuilder::extractMarkers($sewaan, 'sewaan_data', 500),
            ],
        ];
    }

    public function reportFilters(): array
    {
        return [
            'taman' => $this->api->getPublic('list_taman_assessment') ?? [],
            'kategori' => $this->api->getPublic('assessment/kategori_premis') ?? [],
            'kategoriCbk' => $this->api->getPublic('assessment/kategori_cbk') ?? [],
        ];
    }

    public function statisticData(): array
    {
        $dashboard = $this->dashboardData();
        $kategoriCbk = $this->api->getPublic('assessment/kategori_cbk') ?? [];

        $dashboard['charts']['kategoriCbk'] = ChartDataBuilder::categoryChart(
            is_array($kategoriCbk) ? ['items' => $kategoriCbk] : [],
            'items',
            'kategori'
        );

        return $dashboard;
    }

    protected function paymentKpis(array $rows, bool $withAmount = false): array
    {
        $labels = ['B' => 'Bil', 'R' => 'Resit', 'J' => 'Jurnal', 'T' => 'Tertunggak'];
        $mapped = collect($rows)->mapWithKeys(fn (array $row) => [
            $row['status'] ?? '' => $row,
        ]);

        return collect($labels)->map(function (string $label, string $key) use ($mapped, $withAmount) {
            $row = $mapped[$key] ?? [];
            $value = $withAmount
                ? (float) ($row['amount'] ?? $row['total'] ?? 0)
                : (int) ($row['total'] ?? 0);

            return [
                'label' => $label,
                'value' => $value,
                'prefix' => $withAmount ? 'RM ' : '',
            ];
        })->values()->all();
    }
}
