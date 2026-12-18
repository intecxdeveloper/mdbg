@extends('layouts.module')

@section('content')
@include('partials.modules.assets')

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Jenis Lampu</h3>
        <div class="eis-chart-wrap eis-chart-wrap--donut"><canvas id="lampuChart"></canvas></div>
    </div>
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Jalan Marris</h3>
        <div class="eis-chart-wrap eis-chart-wrap--donut"><canvas id="jalanMarrisChart"></canvas></div>
    </div>
</div>

@include('partials.modules.chart-scripts')

@push('scripts')
<script>
(function () {
const pageData = @json($pageData);
createPieChart('lampuChart', pageData.charts.lampu.labels, pageData.charts.lampu.values);
createPieChart('jalanMarrisChart', pageData.charts.jalanMarris.labels, pageData.charts.jalanMarris.values);
})();
</script>
@endpush
@endsection
