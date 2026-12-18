@extends('layouts.module')

@section('content')
@include('partials.modules.assets')

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8 items-start">
    <div class="lg:col-span-6">
        <div class="eis-card eis-card-map">
            <h3 class="section-title">TABURAN FASILITI</h3>
            @include('partials.modules.legend-map', [
                'mapId' => 'map',
                'mapConfig' => $mapConfig,
                'mapData' => $mapData,
            ])
        </div>
    </div>
    <div class="lg:col-span-4">
        @include('partials.modules.summary')
    </div>
    <div class="lg:col-span-2">
        @include('partials.modules.kpis', ['kpis' => $pageData['kpis'] ?? []])
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Jumlah Lampu Mengikut Jenis</h3>
        <div class="eis-chart-wrap"><canvas id="lampuChart"></canvas></div>
    </div>
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Jumlah Tanah Lapang Mengikut Status</h3>
        <div class="eis-chart-wrap"><canvas id="tanahLapangChart"></canvas></div>
    </div>
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Jumlah Papan Tanda Mengikut Jenis</h3>
        <div class="eis-chart-wrap"><canvas id="papanTandaChart"></canvas></div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 eis-card eis-card-compact">
        <h3 class="section-title">Jumlah Harta Tidak Alih MDBG Mengikut Lokasi</h3>
        <div class="eis-chart-wrap"><canvas id="hartaChart"></canvas></div>
    </div>
    <div class="lg:col-span-5 eis-card eis-card-compact">
        <h3 class="section-title">Jumlah Parking Mengikut Taman</h3>
        <div class="eis-chart-wrap eis-chart-wrap--pie-right"><canvas id="parkingChart"></canvas></div>
    </div>
</div>

@include('partials.modules.chart-scripts')

@push('scripts')
<script>
(function () {
    const pageData = @json($pageData);
    createPieChart('lampuChart', pageData.charts.lampu.labels, pageData.charts.lampu.values);
    createPieChart('tanahLapangChart', pageData.charts.tanahLapang.labels, pageData.charts.tanahLapang.values);
    createPieChart('papanTandaChart', pageData.charts.papanTanda.labels, pageData.charts.papanTanda.values);
    createBarChart('hartaChart', pageData.charts.harta.labels, pageData.charts.harta.values, 'Jumlah');
    createPieChart('parkingChart', pageData.charts.parking.labels, pageData.charts.parking.values, 'right');
})();
</script>
@endpush
@endsection
