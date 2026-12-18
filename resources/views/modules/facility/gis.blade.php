@extends('layouts.module')

@section('content')
@include('partials.modules.assets')

<div class="eis-card eis-card-map">
    <h3 class="section-title">GIS Fasiliti Awam</h3>
    @include('partials.modules.legend-map', [
        'mapId' => 'gis-map',
        'mapConfig' => $mapConfig,
        'mapData' => $mapData,
        'basemap' => 'esriSatellite',
    ])
</div>
@endsection
