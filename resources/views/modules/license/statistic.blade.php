@extends('layouts.module')

@section('content')
@include('partials.modules.assets')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Status Bayaran</h3>
        <div class="eis-chart-wrap eis-chart-wrap--donut"><canvas id="statusPaymentChart"></canvas></div>
    </div>
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Lokasi Premis</h3>
        <div class="eis-chart-wrap"><canvas id="lokasiPremisChart"></canvas></div>
    </div>
    <div class="eis-card eis-card-compact">
        <h3 class="section-title">Kategori Premis</h3>
        <div class="eis-chart-wrap"><canvas id="kategoriPremisChart"></canvas></div>
    </div>
</div>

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
