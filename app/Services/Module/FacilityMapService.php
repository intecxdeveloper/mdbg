<?php

namespace App\Services\Module;

use App\Services\GeoServerService;

class FacilityMapService
{
    public function __construct(
        protected GeoServerService $geoServer,
    ) {}

    public function getMapConfig(): array
    {
        return $this->geoServer->mapConfigFor(config('map_layers.facility', []));
    }

    public function getMapData(): array
    {
        $legendItems = collect(config('facility_map_legend.items', []))
            ->map(function (array $item) {
                if (($item['type'] ?? '') !== 'wms' || empty($item['layer'])) {
                    return $item;
                }

                $layerMeta = $this->geoServer->getLayer($item['layer']);

                if (! $layerMeta) {
                    return $item;
                }

                $item['wms'] = $layerMeta;

                if (! empty($item['style'])) {
                    $item['wms']['style'] = $item['style'];
                }

                return $item;
            })
            ->values()
            ->all();

        return [
            'legend' => $legendItems,
            'defaultVisible' => collect($legendItems)
                ->filter(fn (array $item) => ! empty($item['default']))
                ->pluck('key')
                ->values()
                ->all(),
        ];
    }
}
