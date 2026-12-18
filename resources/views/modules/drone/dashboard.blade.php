@extends('layouts.module')

@section('content')
@include('partials.modules.assets')

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8 items-start">
    <div class="lg:col-span-8">
        <div class="eis-card eis-card-map">
            <h3 class="section-title">TABURAN DRONE</h3>
            <div id="map"></div>
        </div>
    </div>
    <div class="lg:col-span-4">
        @include('partials.modules.summary')
    </div>
</div>

@if(!empty($pageData['charts']['droneFile']['labels']))
<div class="eis-card eis-card-compact mb-8">
    <h3 class="section-title">Fail Drone</h3>
    <div class="eis-chart-wrap"><canvas id="droneFileChart"></canvas></div>
</div>
@endif

@include('partials.modules.map-script')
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
