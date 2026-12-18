@extends('layouts.module')

@section('content')
@include('partials.modules.assets')

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8 items-start">
    <div class="lg:col-span-6">
        <div class="eis-card eis-card-map">
            <h3 class="section-title">TABURAN TAKSIRAN</h3>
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

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Status Bayaran Taksiran</h3>
        <div class="eis-chart-wrap eis-chart-wrap--donut mx-auto"><canvas id="statusPaymentChart"></canvas></div>
    </div>
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Lokasi Premis</h3>
        <div class="eis-chart-wrap"><canvas id="lokasiPremisChart"></canvas></div>
    </div>
</div>

<div class="eis-card eis-card-compact">
    <h3 class="section-title">Kategori Premis</h3>
    <div class="eis-chart-wrap"><canvas id="kategoriPremisChart"></canvas></div>
</div>

@include('partials.modules.map-script')
@include('partials.modules.chart-scripts')

@push('scripts')
<script>
(function () {
const pageData = @json($pageData);
createDoughnutChart('statusPaymentChart', pageData.charts.statusPayment.labels, pageData.charts.statusPayment.values);
createBarChart('lokasiPremisChart', pageData.charts.lokasiPremis.labels, pageData.charts.lokasiPremis.values);
createBarChart('kategoriPremisChart', pageData.charts.kategoriPremis.labels, pageData.charts.kategoriPremis.values);
})();
</script>
@endpush
@endsection
