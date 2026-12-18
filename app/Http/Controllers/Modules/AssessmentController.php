<?php

namespace App\Http\Controllers\Modules;

use App\Services\GeoServerService;
use App\Services\MdbgSummaryService;
use App\Services\Module\AssessmentModuleService;
use App\Services\SmartCityAuthService;
use Illuminate\View\View;

class AssessmentController extends ModuleController
{
    public function __construct(
        SmartCityAuthService $authService,
        MdbgSummaryService $summary,
        protected AssessmentModuleService $service,
        protected GeoServerService $geoServer,
    ) {
        parent::__construct($authService, $summary);
    }

    protected function moduleKey(): string
    {
        return 'assessment';
    }

    public function dashboard(): View
    {
        return $this->render('modules.assessment.dashboard', 'dashboard', [
            'pageData' => $this->service->dashboardData(),
            'mapConfig' => $this->geoServer->mapConfigFor(config('map_layers.assessment', [])),
        ]);
    }

    public function gis(): View
    {
        return $this->render('modules.assessment.gis', 'gis', [
            'pageData' => $this->service->gisData(),
            'mapConfig' => $this->geoServer->mapConfigFor(config('map_layers.assessment', [])),
        ]);
    }

    public function report(): View
    {
        return $this->render('modules.assessment.report', 'report', [
            'filters' => $this->service->reportFilters(),
        ]);
    }

    public function statistic(): View
    {
        return $this->render('modules.assessment.statistic', 'statistic', [
            'pageData' => $this->service->statisticData(),
        ]);
    }
}
