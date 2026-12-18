<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class GeoServerService
{
    protected ?array $layers = null;

    public function wmsUrl(): string
    {
        return url('/gis/geojson');
    }

    public function wfsUrl(): string
    {
        return url('/gis/wfs');
    }

    public function allLayers(): array
    {
        if ($this->layers !== null) {
            return $this->layers;
        }

        $this->layers = Cache::remember('map_layers_registry', 3600, function () {
            return $this->parseMapLayersFile();
        });

        return $this->layers;
    }

    public function getLayer(string $layerName): ?array
    {
        return collect($this->allLayers())->firstWhere('layer', $layerName);
    }

    public function getEisDashboardWmsLayers(): array
    {
        return $this->resolveLayers(config('map_layers.eis_dashboard', []));
    }

    public function resolveLayers(array $layerNames): array
    {
        return collect($this->allLayers())
            ->whereIn('layer', $layerNames)
            ->sortBy(fn (array $layer) => array_search($layer['layer'], $layerNames, true))
            ->values()
            ->all();
    }

    public function mapConfigFor(array $layerNames): array
    {
        return [
            'wmsUrl' => $this->wmsUrl(),
            'workspace' => config('smartcity.geoserver_workspace'),
            'center' => config('map_layers.center'),
            'zoom' => config('map_layers.zoom'),
            'layers' => $this->resolveLayers($layerNames),
        ];
    }

    public function mapConfig(): array
    {
        return $this->mapConfigFor(config('map_layers.eis_dashboard', []));
    }

    public function featureCount(string $layer): int
    {
        return app(PostgisLayerService::class)->featureCount($layer);
    }

    public function getDaerahMdbg(): ?array
    {
        $collection = app(PostgisLayerService::class)->featureCollection('Daerah_MDBG', null, null, 1);
        $feature = $collection['features'][0]['properties'] ?? null;

        return is_array($feature) ? $feature : null;
    }

    protected function parseMapLayersFile(): array
    {
        $path = public_path('map-layers.txt');

        if (! is_readable($path)) {
            return [];
        }

        $layers = [];

        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);

            if ($line === '' || str_starts_with($line, 'WMS') || str_starts_with($line, 'Format')) {
                continue;
            }

            $parts = array_map('trim', explode('|', $line));

            if (count($parts) < 5) {
                continue;
            }

            [$fullName, $state, $style, $table, $workspace] = $parts;

            if (! str_contains($fullName, ':')) {
                continue;
            }

            [, $layer] = explode(':', $fullName, 2);

            $layers[] = [
                'workspace' => $workspace,
                'layer' => $layer,
                'visible' => strtolower($state) === 'visible',
                'style' => $style === '(default)' ? null : $style,
                'table' => $table,
                'wmsName' => "{$workspace}:{$layer}",
            ];
        }

        return $layers;
    }
}
