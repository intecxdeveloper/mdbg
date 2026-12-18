<?php

namespace App\Services\Module;

class DroneModuleService extends BaseModuleService
{
    public function dashboardData(): array
    {
        $droneFiles = $this->api->getPublic('getDroneFile') ?? [];
        $countFile = $this->api->getPublic('getCountFile') ?? [];
        $rows = $droneFiles['File_details'] ?? $droneFiles['drone_file'] ?? $droneFiles['data'] ?? [];

        return [
            'charts' => [
                'droneFile' => $this->countFileChart($countFile),
            ],
            'mapMarkers' => [
                'drone' => $this->droneMarkers($rows),
            ],
            'files' => collect($rows)
                ->take(20)
                ->values()
                ->all(),
        ];
    }

    public function gisData(): array
    {
        $droneFiles = $this->api->getPublic('getDroneFile') ?? [];
        $rows = $droneFiles['File_details'] ?? $droneFiles['drone_file'] ?? $droneFiles['data'] ?? [];

        return [
            'mapMarkers' => [
                'drone' => $this->droneMarkers($rows, 200),
            ],
            'files' => collect($rows)
                ->values()
                ->all(),
        ];
    }

    public function reportFilters(): array
    {
        return [
            'statuses' => ['Pending', 'Upload', 'Approved', 'Rejected'],
        ];
    }

    public function statisticData(): array
    {
        return $this->dashboardData();
    }

    protected function countFileChart(mixed $countFile): array
    {
        if (! is_array($countFile) || isset($countFile['Error Message'])) {
            return ['labels' => [], 'values' => []];
        }

        if (isset($countFile[0]['status'])) {
            return ChartDataBuilder::statusChart($countFile);
        }

        $labels = [];
        $values = [];

        foreach ($countFile as $key => $value) {
            if (is_scalar($value)) {
                $labels[] = (string) $key;
                $values[] = (int) $value;
            }
        }

        return ['labels' => $labels, 'values' => $values];
    }

    protected function droneMarkers(array $rows, int $limit = 100): array
    {
        return ChartDataBuilder::extractMarkersFromRows($rows, $limit, 'lat', 'lng');
    }
}
