<div class="eis-map-wrap">
    <div id="{{ $mapId ?? 'map' }}"></div>
    @include('partials.modules.map-legend-panel', ['mapData' => $mapData, 'mapId' => $mapId ?? 'map'])
</div>

@include('partials.modules.legend-map-script', [
    'mapId' => $mapId ?? 'map',
    'mapConfig' => $mapConfig,
    'mapData' => $mapData,
    'basemap' => $basemap ?? 'osm',
])
