<?php

namespace App\Http\Controllers\Modules;

use App\Services\GeoServerService;
use App\Services\MdbgSummaryService;
use App\Services\Module\DroneModuleService;
use App\Services\SmartCityAuthService;
use Illuminate\View\View;

class DroneController extends ModuleController
{
    public function __construct(
        SmartCityAuthService $authService,
        MdbgSummaryService $summary,
        protected DroneModuleService $service,
        protected GeoServerService $geoServer,
    ) {
        parent::__construct($authService, $summary);
    }

    protected function moduleKey(): string
    {
        return 'drone';
    }

    public function dashboard(): View
    {
        return $this->render('modules.drone.dashboard', 'dashboard', [
            'pageData' => $this->service->dashboardData(),
            'mapConfig' => $this->geoServer->mapConfigFor(config('map_layers.drone', [])),
        ]);
    }

    public function gis(): View
    {
        return $this->render('modules.drone.gis', 'gis', [
            'pageData' => $this->service->gisData(),
            'mapConfig' => $this->geoServer->mapConfigFor(config('map_layers.drone', [])),
        ]);
    }

    public function report(): View
    {
        return $this->render('modules.drone.report', 'report', [
            'filters' => $this->service->reportFilters(),
        ]);
    }

    public function statistic(): View
    {
        return $this->render('modules.drone.statistic', 'statistic', [
            'pageData' => $this->service->statisticData(),
        ]);
    }
}
