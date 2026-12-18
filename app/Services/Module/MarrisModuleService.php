<?php

namespace App\Services\Module;

class MarrisModuleService extends BaseModuleService
{
    public function dashboardData(): array
    {
        $marris = $this->api->getPublic('marris_dashboard') ?? [];
        $facility = $this->api->getPublic('facility/facilityDashboard') ?? [];
        $marrisRoads = $this->api->getPublic('jln_marris') ?? [];
        $bonggol = $this->api->getPublic('list_bonggol') ?? [];
        $bonggolRows = $bonggol['bonggol_list'] ?? $bonggol['bonggol'] ?? [];

        $jrb = (float) ($marrisRoads['JRB'] ?? 0);
        $plb = (float) ($marrisRoads['PLB'] ?? 0);

        return [
            'kpis' => [
                ['label' => 'Jalan Marris (km)', 'value' => number_format($jrb + $plb, 1)],
                ['label' => 'Bonggol', 'value' => count($bonggolRows)],
                ['label' => 'Lampu', 'value' => (int) ($facility['lampu_jalan'] ?? 0)],
                ['label' => 'Papan Tanda', 'value' => $this->papanTandaTotal($marris)],
            ],
            'charts' => [
                'lampu' => ChartDataBuilder::lampuFromFacility($facility),
                'bonggol' => $this->bonggolChart($bonggol),
                'jalanMarris' => ChartDataBuilder::marrisRoads($marrisRoads),
                'papanTanda' => ChartDataBuilder::papanTandaFromMarris($marris),
            ],
            'mukimRanking' => collect($marris['Total_jln'] ?? [])
                ->sortByDesc('total')
                ->take(10)
                ->values()
                ->all(),
            'mapMarkers' => $this->marrisMarkers(),
        ];
    }

    public function gisData(): array
    {
        return [
            'mapMarkers' => $this->marrisMarkers(800),
            'defaultLayers' => ['Jln_marris_JRB', 'Jln_marris_PLB'],
        ];
    }

    public function bonggolData(): array
    {
        $bonggol = $this->api->getPublic('list_bonggol') ?? [];
        $rows = $bonggol['bonggol_list'] ?? $bonggol['bonggol'] ?? [];

        return [
            'items' => collect($rows)->take(100)->values()->all(),
            'mapMarkers' => [
                'marris' => ChartDataBuilder::extractMarkersFromRows($rows, 500),
            ],
        ];
    }

    public function papanTandaData(): array
    {
        $data = $this->api->getPublic('list_papan_tanda') ?? [];
        $rows = $data['papan_tanda_list'] ?? $data['papan_tanda'] ?? $data['data'] ?? [];

        return [
            'items' => collect($rows)->take(100)->values()->all(),
            'mapMarkers' => [
                'marris' => ChartDataBuilder::extractMarkersFromRows($rows, 500),
            ],
        ];
    }

    public function tiangLampuData(): array
    {
        $data = $this->api->getPublic('marris/getStreetLamp') ?? [];
        $rows = $data['street_Lamp'] ?? $data['street_lamp'] ?? $data['data'] ?? [];

        return [
            'items' => collect($rows)->take(100)->values()->all(),
            'mapMarkers' => [
                'marris' => ChartDataBuilder::extractMarkersFromRows($rows, 500),
            ],
        ];
    }

    public function reportFilters(): array
    {
        return [
            'taman' => $this->api->getPublic('list_taman') ?? [],
        ];
    }

    public function statisticData(): array
    {
        return $this->dashboardData();
    }

    protected function marrisMarkers(int $limit = 500): array
    {
        $marrisData = $this->api->getPublic('marris/getMarrisData') ?? [];
        $rows = collect($marrisData['bonggol_list'] ?? [])
            ->merge($marrisData['papan_tanda_list'] ?? [])
            ->merge($marrisData['street_Lamp'] ?? [])
            ->values()
            ->all();

        return [
            'marris' => ChartDataBuilder::extractMarkersFromRows($rows, $limit),
        ];
    }

    protected function bonggolChart(array $bonggol): array
    {
        $rows = $bonggol['bonggol_list'] ?? $bonggol['bonggol'] ?? (is_array($bonggol) ? $bonggol : []);
        $grouped = collect($rows)
            ->groupBy(fn (array $row) => $row['jns_bonggol'] ?? $row['jenis'] ?? 'Lain-lain')
            ->map->count()
            ->sortDesc()
            ->take(8);

        if ($grouped->isEmpty()) {
            return ['labels' => ['Bonggol'], 'values' => [count($rows)]];
        }

        return [
            'labels' => $grouped->keys()->values()->all(),
            'values' => $grouped->values()->all(),
        ];
    }
}
