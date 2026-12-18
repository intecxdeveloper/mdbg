@extends('layouts.module')

@section('content')
@include('partials.modules.assets')

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8 items-start">
    <div class="lg:col-span-6">
        <div class="eis-card eis-card-map">
            <h3 class="section-title">TABURAN eMARRIS</h3>
            <div id="map"></div>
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
        <h3 class="section-title">Jenis Lampu</h3>
        <div class="eis-chart-wrap eis-chart-wrap--donut"><canvas id="lampuChart"></canvas></div>
    </div>
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Bonggol</h3>
        <div class="eis-chart-wrap eis-chart-wrap--donut"><canvas id="bonggolChart"></canvas></div>
    </div>
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Jalan Marris</h3>
        <div class="eis-chart-wrap eis-chart-wrap--donut"><canvas id="jalanMarrisChart"></canvas></div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Papan Tanda</h3>
        <div class="eis-chart-wrap"><canvas id="papanTandaChart"></canvas></div>
    </div>
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Jalan Marris Mengikut Lokasi</h3>
        <div class="data-table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>Taman</th><th class="text-right">Jumlah</th></tr>
                </thead>
                <tbody>
                    @foreach($pageData['mukimRanking'] ?? [] as $row)
                    <tr>
                        <td>{{ $row['nam_tmn'] ?? '-' }}</td>
                        <td class="text-right">{{ $row['total'] ?? 0 }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('partials.modules.map-script', ['defaultLayers' => ['Jln_marris_JRB', 'Jln_marris_PLB']])
@include('partials.modules.chart-scripts')

@push('scripts')
<script>
(function () {
const pageData = @json($pageData);
createPieChart('lampuChart', pageData.charts.lampu.labels, pageData.charts.lampu.values);
createPieChart('bonggolChart', pageData.charts.bonggol.labels, pageData.charts.bonggol.values);
createPieChart('jalanMarrisChart', pageData.charts.jalanMarris.labels, pageData.charts.jalanMarris.values);
createBarChart('papanTandaChart', pageData.charts.papanTanda.map(i => i.label), pageData.charts.papanTanda.map(i => i.total));
})();
</script>
@endpush
@endsection
