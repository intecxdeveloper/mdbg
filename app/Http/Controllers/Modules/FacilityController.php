<?php

namespace App\Http\Controllers\Modules;

use App\Services\MdbgSummaryService;
use App\Services\Module\FacilityMapService;
use App\Services\Module\FacilityModuleService;
use App\Services\SmartCityAuthService;
use Illuminate\View\View;

class FacilityController extends ModuleController
{
    public function __construct(
        SmartCityAuthService $authService,
        MdbgSummaryService $summary,
        protected FacilityModuleService $service,
        protected FacilityMapService $mapService,
    ) {
        parent::__construct($authService, $summary);
    }

    protected function moduleKey(): string
    {
        return 'facility';
    }

    public function dashboard(): View
    {
        return $this->render('modules.facility.dashboard', 'dashboard', [
            'pageData' => $this->service->dashboardData(),
            'mapConfig' => $this->mapService->getMapConfig(),
            'mapData' => $this->mapService->getMapData(),
        ]);
    }

    public function gis(): View
    {
        return $this->render('modules.facility.gis', 'gis', [
            'mapConfig' => $this->mapService->getMapConfig(),
            'mapData' => $this->mapService->getMapData(),
        ]);
    }

    public function report(): View
    {
        return $this->render('modules.facility.report', 'report', [
            'filters' => $this->service->reportFilters(),
        ]);
    }

    public function statistic(): View
    {
        return $this->render('modules.facility.statistic', 'statistic', [
            'pageData' => $this->service->statisticData(),
        ]);
    }
}
