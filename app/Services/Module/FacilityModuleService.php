<?php

namespace App\Services\Module;

class FacilityModuleService extends BaseModuleService
{
    public function dashboardData(): array
    {
        $facility = app(\App\Services\FacilityDashboardService::class)->getDashboardData();
        $marris = $this->api->getPublic('marris_dashboard') ?? [];

        return [
            'kpis' => [
                ['label' => 'Padang', 'value' => (int) ($facility['padang'] ?? 0)],
                ['label' => 'Tanah Lapang', 'value' => (int) ($facility['tanah_lapang'] ?? 0)],
                ['label' => 'Lampu', 'value' => (int) ($facility['lampu_jalan'] ?? 0)],
                ['label' => 'Parking', 'value' => (int) ($facility['parking_count'] ?? 0)],
                ['label' => 'Papan Tanda', 'value' => $this->papanTandaTotal($marris)],
            ],
            'charts' => [
                'lampu' => ChartDataBuilder::lampuFromFacility($facility),
                'tanahLapang' => ChartDataBuilder::tanahLapang($facility),
                'papanTanda' => ChartDataBuilder::papanTandaPie($marris),
                'harta' => ChartDataBuilder::hartaByLokasi($facility),
                'parking' => ChartDataBuilder::parkingFromFacility($facility),
            ],
        ];
    }

    public function reportFilters(): array
    {
        return [
            'taman' => $this->api->getPublic('list_taman') ?? [],
            'mukim' => $this->api->getPublic('mukim') ?? [],
        ];
    }

    public function statisticData(): array
    {
        $dashboard = $this->dashboardData();
        $sewaanStatus = $this->epbt->get('get_status_bayaran_sewaan.php') ?? [];

        $dashboard['charts']['sewaanStatus'] = ChartDataBuilder::statusChart(is_array($sewaanStatus) ? $sewaanStatus : []);

        return $dashboard;
    }
}
