<?php

namespace App\Services\Module;

use App\Services\EpbtApiClient;
use App\Services\GeoServerService;
use App\Services\MdbgSummaryService;
use App\Services\SmartCityApiClient;

abstract class BaseModuleService
{
    public function __construct(
        protected SmartCityApiClient $api,
        protected EpbtApiClient $epbt,
        protected GeoServerService $geoServer,
        protected MdbgSummaryService $summary,
    ) {}

    public function getMapConfig(string $moduleKey): array
    {
        return $this->geoServer->mapConfigFor(config("map_layers.{$moduleKey}", []));
    }

    public function getMdbgSummary(): array
    {
        return $this->summary->get();
    }

    protected function papanTandaTotal(array $marrisDashboard): int
    {
        return (int) ($marrisDashboard['amaran_amount'] ?? 0)
            + (int) ($marrisDashboard['arah_amount'] ?? 0)
            + (int) ($marrisDashboard['jln_amount'] ?? 0)
            + (int) ($marrisDashboard['taman_amount'] ?? 0);
    }

    protected function facilityMarkers(array $pubLocation, int $limit = 500): array
    {
        $rows = collect($pubLocation['parking'] ?? [])
            ->merge($pubLocation['awam'] ?? [])
            ->values()
            ->all();

        return ChartDataBuilder::extractMarkersFromRows($rows, $limit);
    }
}
