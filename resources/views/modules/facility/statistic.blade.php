@extends('layouts.module')

@section('content')
@include('partials.modules.assets')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Jenis Lampu</h3>
        <div class="eis-chart-wrap eis-chart-wrap--donut"><canvas id="lampuChart"></canvas></div>
    </div>
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Parking</h3>
        <div class="eis-chart-wrap eis-chart-wrap--donut"><canvas id="parkingChart"></canvas></div>
    </div>
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Status Bayaran Sewaan</h3>
        <div class="eis-chart-wrap eis-chart-wrap--donut"><canvas id="sewaanStatusChart"></canvas></div>
    </div>
</div>

@include('partials.modules.chart-scripts')

@push('scripts')
<script>
(function () {
const pageData = @json($pageData);
createPieChart('lampuChart', pageData.charts.lampu.labels, pageData.charts.lampu.values);
createDoughnutChart('parkingChart', pageData.charts.parking.labels, pageData.charts.parking.values);
if (pageData.charts.sewaanStatus) {
    createDoughnutChart('sewaanStatusChart', pageData.charts.sewaanStatus.labels, pageData.charts.sewaanStatus.values);
}
})();
</script>
@endpush
@endsection
