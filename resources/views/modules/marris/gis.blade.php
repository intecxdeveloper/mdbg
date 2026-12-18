@extends('layouts.module')

@section('content')
@include('partials.modules.assets')

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-9">
        <div class="eis-card eis-card-map">
            <h3 class="section-title">GIS Jalan Marris</h3>
            <div id="gis-map"></div>
        </div>
    </div>
    <div class="lg:col-span-3">
        <div class="eis-card eis-card-compact layer-panel">
            <h3 class="section-title mb-4">Lapisan Peta</h3>
            @foreach($mapConfig['layers'] ?? [] as $layer)
            <label class="layer-item">
                <input type="checkbox" checked disabled>
                <span>{{ $layer['layer'] }}</span>
            </label>
            @endforeach
        </div>
    </div>
</div>

@include('partials.modules.map-script', [
    'mapId' => 'gis-map',
    'basemap' => 'esriSatellite',
    'defaultLayers' => $pageData['defaultLayers'] ?? ['Jln_marris_JRB', 'Jln_marris_PLB'],
])
@endsection
