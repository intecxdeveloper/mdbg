@if(!empty($kpis))
<div class="grid grid-cols-1 gap-4">
    @foreach($kpis as $kpi)
    <div class="eis-kpi-card">
        <h3>{{ $kpi['label'] }}</h3>
        <span>{{ ($kpi['prefix'] ?? '') . (is_numeric($kpi['value']) ? number_format($kpi['value']) : $kpi['value']) }}</span>
    </div>
    @endforeach
</div>
@endif
