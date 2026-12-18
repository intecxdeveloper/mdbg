<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class KawasanOperasiBoundary
{
    private ?array $geojson = null;

    /**
     * @return array{type: string, features: list<array<string, mixed>>}
     */
    public function geojson(): array
    {
        if ($this->geojson !== null) {
            return $this->geojson;
        }

        $this->geojson = $this->fetchGeojson();

        return $this->geojson;
    }

    /**
     * @return array{type: string, features: list<array<string, mixed>>}
     */
    private function fetchGeojson(): array
    {
        try {
            $geojson = Cache::remember(
                'mdbg.kawasan_operasi.boundary.v1',
                now()->addHours(6),
                function () {
                    return app(\App\Services\PostgisLayerService::class)
                        ->featureCollection('kaw_oper_shp', null, null, 50);
                }
            );

            return is_array($geojson)
                ? $geojson
                : ['type' => 'FeatureCollection', 'features' => []];
        } catch (Throwable $exception) {
            report($exception);

            return ['type' => 'FeatureCollection', 'features' => []];
        }
    }

    public function contains(float $lat, float $lng): bool
    {
        foreach ((array) data_get($this->geojson(), 'features', []) as $feature) {
            $geometry = $feature['geometry'] ?? null;
            if (is_array($geometry) && $this->pointInGeometry($lng, $lat, $geometry)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  list<array<string, mixed>>  $features
     * @return list<array<string, mixed>>
     */
    public function filterMappedFeatures(array $features): array
    {
        if (! $this->hasGeometries()) {
            return $features;
        }

        return array_values(array_filter($features, function ($feature) {
            if (! is_array($feature)) {
                return false;
            }

            $lat = (float) ($feature['lat'] ?? $feature['latitude'] ?? 0);
            $lng = (float) ($feature['lng'] ?? $feature['longitude'] ?? $feature['long'] ?? 0);

            return $lat !== 0.0 && $lng !== 0.0 && $this->contains($lat, $lng);
        }));
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @return list<array<string, mixed>>
     */
    public function filterItems(array $items): array
    {
        if (! $this->hasGeometries()) {
            return $items;
        }

        return array_values(array_filter($items, function ($item) {
            if (! is_array($item)) {
                return false;
            }

            $lat = (float) ($item['lat'] ?? $item['latitude'] ?? 0);
            $lng = (float) ($item['lng'] ?? $item['longitude'] ?? $item['long'] ?? 0);

            return $lat !== 0.0 && $lng !== 0.0 && $this->contains($lat, $lng);
        }));
    }

    public function hasGeometries(): bool
    {
        return collect((array) data_get($this->geojson(), 'features', []))
            ->contains(fn ($feature) => is_array($feature['geometry'] ?? null));
    }

    private function pointInGeometry(float $lng, float $lat, array $geometry): bool
    {
        $type = (string) ($geometry['type'] ?? '');

        if ($type === 'Polygon') {
            return $this->pointInPolygonCoordinates($lng, $lat, (array) ($geometry['coordinates'] ?? []));
        }

        if ($type === 'MultiPolygon') {
            foreach ((array) ($geometry['coordinates'] ?? []) as $polygon) {
                if ($this->pointInPolygonCoordinates($lng, $lat, (array) $polygon)) {
                    return true;
                }
            }
        }

        return false;
    }

    private function pointInPolygonCoordinates(float $lng, float $lat, array $rings): bool
    {
        if ($rings === []) {
            return false;
        }

        if (! $this->pointInRing($lng, $lat, (array) $rings[0])) {
            return false;
        }

        for ($index = 1, $count = count($rings); $index < $count; $index++) {
            if ($this->pointInRing($lng, $lat, (array) $rings[$index])) {
                return false;
            }
        }

        return true;
    }

    private function pointInRing(float $lng, float $lat, array $ring): bool
    {
        $inside = false;
        $count = count($ring);

        if ($count < 3) {
            return false;
        }

        for ($index = 0, $previous = $count - 1; $index < $count; $previous = $index++) {
            $xi = (float) ($ring[$index][0]);
            $yi = (float) ($ring[$index][1]);
            $xj = (float) ($ring[$previous][0]);
            $yj = (float) ($ring[$previous][1]);

            $intersects = (($yi > $lat) !== ($yj > $lat))
                && ($lng < (($xj - $xi) * ($lat - $yi) / (($yj - $yi) ?: 1e-12)) + $xi);

            if ($intersects) {
                $inside = ! $inside;
            }
        }

        return $inside;
    }
}
