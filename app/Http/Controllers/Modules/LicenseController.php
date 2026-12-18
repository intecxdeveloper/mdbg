<?php

namespace App\Http\Controllers\Modules;

use App\Services\GeoServerService;
use App\Services\MdbgSummaryService;
use App\Services\Module\LicenseModuleService;
use App\Services\SmartCityAuthService;
use Illuminate\View\View;

class LicenseController extends ModuleController
{
    public function __construct(
        SmartCityAuthService $authService,
        MdbgSummaryService $summary,
        protected LicenseModuleService $service,
        protected GeoServerService $geoServer,
    ) {
        parent::__construct($authService, $summary);
    }

    protected function moduleKey(): string
    {
        return 'license';
    }

    public function dashboard(): View
    {
        return $this->render('modules.license.dashboard', 'dashboard', [
            'pageData' => $this->service->dashboardData(),
            'mapConfig' => $this->geoServer->mapConfigFor(config('map_layers.license', [])),
        ]);
    }

    public function gis(): View
    {
        return $this->render('modules.license.gis', 'gis', [
            'pageData' => $this->service->gisData(),
            'mapConfig' => $this->geoServer->mapConfigFor(config('map_layers.license', [])),
        ]);
    }

    public function report(): View
    {
        return $this->render('modules.license.report', 'report', [
            'filters' => $this->service->reportFilters(),
        ]);
    }

    public function statistic(): View
    {
        return $this->render('modules.license.statistic', 'statistic', [
            'pageData' => $this->service->statisticData(),
        ]);
    }
}
