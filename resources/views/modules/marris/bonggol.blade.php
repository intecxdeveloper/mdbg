@extends('layouts.module')

@section('content')
@include('partials.modules.assets')

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7">
        <div class="eis-card eis-card-compact">
            <h3 class="section-title">Senarai Bonggol</h3>
            <div class="data-table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Jalan</th>
                            <th>Jenis</th>
                            <th>Daerah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pageData['items'] ?? [] as $item)
                        <tr>
                            <td>{{ $item['NAM_JLN'] ?? $item['nam_jln'] ?? '-' }}</td>
                            <td>{{ $item['KANDUNGAN'] ?? $item['jns_bonggol'] ?? '-' }}</td>
                            <td>{{ $item['DAERAH'] ?? $item['daerah'] ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-slate-500">Tiada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="lg:col-span-5">
        <div class="eis-card eis-card-map">
            <h3 class="section-title">Peta Bonggol</h3>
            <div id="map"></div>
        </div>
    </div>
</div>

@include('partials.modules.map-script')
@endsection
