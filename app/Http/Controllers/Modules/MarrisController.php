<?php

namespace App\Http\Controllers\Modules;

use App\Services\GeoServerService;
use App\Services\MdbgSummaryService;
use App\Services\Module\MarrisModuleService;
use App\Services\SmartCityAuthService;
use Illuminate\View\View;

class MarrisController extends ModuleController
{
    public function __construct(
        SmartCityAuthService $authService,
        MdbgSummaryService $summary,
        protected MarrisModuleService $service,
        protected GeoServerService $geoServer,
    ) {
        parent::__construct($authService, $summary);
    }

    protected function moduleKey(): string
    {
        return 'marris';
    }

    public function dashboard(): View
    {
        return $this->render('modules.marris.dashboard', 'dashboard', [
            'pageData' => $this->service->dashboardData(),
            'mapConfig' => $this->geoServer->mapConfigFor(config('map_layers.marris', [])),
        ]);
    }

    public function gis(): View
    {
        return $this->render('modules.marris.gis', 'gis', [
            'pageData' => $this->service->gisData(),
            'mapConfig' => $this->geoServer->mapConfigFor(config('map_layers.marris', [])),
        ]);
    }

    public function bonggol(): View
    {
        return $this->render('modules.marris.bonggol', 'bonggol', [
            'pageData' => $this->service->bonggolData(),
            'mapConfig' => $this->geoServer->mapConfigFor(['bonggol']),
        ]);
    }

    public function papanTanda(): View
    {
        return $this->render('modules.marris.papan-tanda', 'papan-tanda', [
            'pageData' => $this->service->papanTandaData(),
            'mapConfig' => $this->geoServer->mapConfigFor(['Pt_Arah', 'PT_Nm_Jln', 'PT_Nm_Tmn', 'Pt_Amaran']),
        ]);
    }

    public function tiangLampu(): View
    {
        return $this->render('modules.marris.tiang-lampu', 'tiang-lampu', [
            'pageData' => $this->service->tiangLampuData(),
            'mapConfig' => $this->geoServer->mapConfigFor(['lampu_jalan']),
        ]);
    }

    public function report(): View
    {
        return $this->render('modules.marris.report', 'report', [
            'filters' => $this->service->reportFilters(),
        ]);
    }

    public function statistic(): View
    {
        return $this->render('modules.marris.statistic', 'statistic', [
            'pageData' => $this->service->statisticData(),
        ]);
    }
}
