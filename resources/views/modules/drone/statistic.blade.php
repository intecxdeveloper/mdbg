@extends('layouts.module')

@section('content')
@include('partials.modules.assets')

<div class="eis-card eis-card-compact">
    <h3 class="section-title">Statistik Fail Drone</h3>
    @if(!empty($pageData['charts']['droneFile']['labels']))
    <div class="eis-chart-wrap"><canvas id="droneFileChart"></canvas></div>
    @else
    <p class="text-sm text-slate-500 mt-4">Data statistik drone tidak tersedia pada masa ini.</p>
    @endif
</div>

@include('partials.modules.chart-scripts')

@push('scripts')
<script>
(function () {
const pageData = @json($pageData);
if (pageData.charts.droneFile && pageData.charts.droneFile.labels.length) {
    createBarChart('droneFileChart', pageData.charts.droneFile.labels, pageData.charts.droneFile.values);
}
})();
</script>
@endpush
@endsection
