<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')

    <title>EIS MDBG</title>

    @vite([
        'resources/css/app.css',
        'resources/css/dashboard.css',
        'resources/css/eis.css'
    ])

    @include('partials.map-asset-config')

    <link rel="preconnect" href="https://fonts.googleapis.com">
<script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @include('partials.leaflet-wms-helpers')

    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css"/>

    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css"/>

    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body class="min-h-screen bg-slate-50">

<!-- <div class="bg-watermark"></div> -->

@include('eis.partials.navbar')

<!-- CONTENT -->
<main class="max-w-7xl mx-auto px-6 pt-28 pb-10">

    <!-- HEADER -->

    <div class="mb-8">

        <h1 class="text-3xl font-bold text-slate-900">
            EIS Dashboard
        </h1>

        <p class="text-slate-500 mt-2">
            Executive Information System MDBG
        </p>

    </div>

    @php

    $epbtJumlah = $chartData['epbtJumlah'] ?? [];
    $facilityDashboard = $chartData['facilityDashboard'] ?? [];
    $publicLocation = $chartData['publicLocation'] ?? [];
    $papanTanda = $chartData['papanTanda'] ?? [];
    $eisDashboard = $chartData['eisDashboard'] ?? [];

    $papanCount = count($papanTanda['papan_tanda_list'] ?? []);
    $parkingCount = (int) ($facilityDashboard['parking_count'] ?? count($publicLocation['parking'] ?? []));
    $lampuCount = (int) ($facilityDashboard['lampu_jalan'] ?? count($facilityDashboard['facilityMerge'] ?? []));
    $tanahCount = (int) ($facilityDashboard['tanah_lapang'] ?? 0);

    $premisTaksiran = (int) ($eisDashboard['premis_taksiran'] ?? 0);
    $premisPelesenan = (int) ($eisDashboard['premis_pelesenan'] ?? 0);
    $facilityAmount = (int) ($eisDashboard['facility_amount'] ?? ($parkingCount + $lampuCount + $papanCount + $tanahCount));
    $droneAmount = 13;
    $papanList = collect($papanTanda['papan_tanda_list'] ?? []);
    $papanStats = [
        [
            'label' => 'Amaran',
            'color' => '#0F4C81',
            'total' => $papanList->filter(fn ($item) => str_contains(strtolower($item['jenis_papan_tanda'] ?? ''), 'amaran'))->count()
                ?: $papanList->filter(fn ($item) => str_contains(strtolower($item['jenis_papan_tanda'] ?? ''), 'tiang'))->count(),
        ],
        [
            'label' => 'Jalan',
            'color' => '#5B9CF0',
            'total' => $papanList->filter(fn ($item) => str_contains(strtolower($item['jenis_papan_tanda'] ?? ''), 'jalan'))->count(),
        ],
        [
            'label' => 'Arah',
            'color' => '#2E73D6',
            'total' => $papanList->filter(fn ($item) => str_contains(strtolower($item['jenis_papan_tanda'] ?? ''), 'arah'))->count(),
        ],
        [
            'label' => 'Taman',
            'color' => '#A9D0FF',
            'total' => $papanList->filter(fn ($item) => str_contains(strtolower($item['jenis_papan_tanda'] ?? ''), 'taman'))->count(),
        ],
    ];

    @endphp

    <!-- KPI CARDS -->

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">

        <div class="eis-kpi-card">
            <h3>Premis Taksiran</h3>
            <span>{{ number_format($premisTaksiran) }}</span>
        </div>

        <div class="eis-kpi-card">
            <h3>Premis Pelesenan</h3>
            <span>{{ number_format($premisPelesenan) }}</span>
        </div>

        <div class="eis-kpi-card">
            <h3>Fasiliti</h3>
            <span>{{ number_format($facilityAmount) }}</span>
        </div>

        <div class="eis-kpi-card">
            <h3>Imej Drone</h3>
            <span>{{ number_format($droneAmount) }}</span>
        </div>

    </div>

    <!-- MAP + SUMMARY -->

    <div class="grid lg:grid-cols-12 gap-6">

        <!-- MAP -->
        <div class="col-span-12 lg:col-span-9">

            <div class="eis-card">

                <h3 class="section-title">
                    GIS Overview
                </h3>

                <div class="relative">

            <!-- PETUNJUK -->
            <div class="absolute top-4 left-4 z-[1000]">

                <button onclick="toggleLegend()" class="bg-white shadow-lg rounded-xl px-4 py-2 font-semibold text-slate-800">
                    ☰
                </button>

                <div id="legendPanel" class="mt-2 bg-white/95 backdrop-blur-sm rounded-xl shadow-lg p-3 w-44">

                    <h4 class="font-bold text-base mb-2">
                        Petunjuk
                    </h4>

                    <div class="space-y-2">

                        <div class="flex items-center gap-2">
                            <img src="{{ asset('images/map/penilaian.png') }}" class="w-5 h-6">
                            <span class="text-sm">Taksiran</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/map/harta.png') }}" class="w-5 h-6">
                            <span class="text-sm">Harta</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/map/sewaan.png') }}" class="w-5 h-6">
                            <span class="text-sm">Sewaan</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/map/cbk.png') }}" class="w-5 h-6">
                            <span class="text-sm">CBK</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/map/pelesenan.png') }}" class="w-5 h-6">
                            <span class="text-sm">Perniagaan</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/map/parking.png') }}" class="w-5 h-5">
                            <span class="text-sm">Parking</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/map/bonggol.png') }}" class="w-5 h-5">
                            <span class="text-sm">Bonggol</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/map/lampu_jalan.png') }}" class="w-5 h-5">
                            <span class="text-sm">Lampu</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/map/pt-amaran.png') }}" class="w-5 h-5">
                            <span class="text-sm">Papan Tanda</span>
                        </div>

                    </div>

                </div>

            </div>

            <!-- MAP -->
            <div id="map"></div>

        </div>

            </div>

        </div>


        <!-- summary -->
        <div class="col-span-12 lg:col-span-3">

        <div class="eis-card h-full">

            <h3 class="text-2xl font-bold text-slate-800 mb-5">
                Maklumat Ringkas MDBG
            </h3>

            <!-- Pentadbiran -->
            <div class="border-b pb-5 mb-5">

                <p class="text-xs uppercase tracking-wider text-slate-500 mb-2">
                    Kawasan Pentadbiran
                </p>

                <div class="space-y-3">

                    <div class="flex justify-between">
                        <span class="text-slate-600">Daerah</span>
                        <span class="font-semibold">Kinta</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-slate-600">Kawasan Pentadbiran</span>
                        <span class="font-semibold text-blue-700">66,119 Ha</span>
                    </div>
                    
                </div>

            </div>

            <!-- Mukim -->
            <div class="border-b pb-5 mb-5">

                <p class="text-xs uppercase tracking-wider text-slate-500 mb-3">
                    Mukim
                </p>

                <div class="space-y-3">

                    <div class="flex justify-between">
                        <span>Sungai Raia</span>
                        <span class="font-semibold">31,618 Ha</span>
                    </div>

                    <div class="flex justify-between">
                        <span>Sungai Terap</span>
                        <span class="font-semibold">10,067 Ha</span>
                    </div>

                    <div class="flex justify-between">
                        <span>Ulu Kinta</span>
                        <span class="font-semibold">25,160 Ha</span>
                    </div>

                    <div class="flex justify-between">
                        <span>Tanjung Tualang</span>
                        <span class="font-semibold">14,262 Ha</span>
                    </div>

                    <div class="flex justify-between">
                        <span>Belanja</span>
                        <span class="font-semibold">11,269 Ha</span>
                    </div>
                    
                </div>

            </div>

            <!-- Population -->
            <div class="text-center">

                <p class="text-xs uppercase tracking-wider text-slate-500">
                    Jumlah Penduduk
                </p>

                <h2 class="text-4xl font-bold text-blue-700 mt-2">
                    144, 988
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    Orang
                </p>

            </div>
            
        </div>

    </div>

</div>

        <!-- Analitik Fasiliti -->
         <section class="mt-12">

            <div class="mb-6">

                <h2 class="text-2xl font-bold text-slate-900">
                    Analitik Fasiliti
                </h2>

                <p class="text-slate-500">
                    Ringkasan infrastruktur dan kemudahan awam
                </p>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <!-- Papan Tanda -->
                <div class="lg:col-span-3">

                    <div class="eis-card h-full">

                        <h3 class="section-title">
                            Papan Tanda
                        </h3>

                        <div class="eis-pie-chart-box h-44">
                            <canvas id="ppnTandaChart"></canvas>
                        </div>
                        
                        @foreach($papanStats as $papanStat)
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center">
                                    <span class="w-3 h-3 rounded-full mr-2" style="background: {{ $papanStat['color'] }}"></span>
                                    <span>{{ $papanStat['label'] }}</span>
                                </div>
                                <span>{{ number_format($papanStat['total']) }}</span>
                            </div>
                        @endforeach

                            
                    </div>

                </div>

                <!-- Lampu -->
                <div class="lg:col-span-3">

                    <div class="eis-card h-full">

                        <h3 class="section-title">
                            Lampu
                        </h3>

                        <div class="eis-pie-chart-box h-44">
                            <canvas id="lampuChart"></canvas>
                        </div>

                        <div id="lampuLegend" class="eis-chart-stat-list mt-4"></div>

                    </div>

                </div>

                <!-- Parking -->
                <div class="lg:col-span-6">

                    <div class="eis-card h-full">

                        <h3 class="section-title">
                            Parking Mengikut Taman
                        </h3>

                        <div class="relative h-[320px]">
                            <canvas id="parkingChart"></canvas>
                        </div>
                    </div>

                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">

                <!-- Jalan Marris -->
                <div class="eis-card">

                    <h3 class="section-title">
                        Jalan Marris
                    </h3>

                    <div class="eis-pie-chart-box h-[260px]">
                        <canvas id="marrisChart"></canvas>
                    </div>

                    <div id="marrisLegend" class="eis-chart-legend mt-4"></div>

                </div>

                <!-- Tanah Lapang -->
                <div class="eis-card">

                    <h3 class="section-title">
                        Tanah Lapang
                    </h3>

                    <div class="eis-pie-chart-box h-[260px]">
                        <canvas id="tanahLapangChart"></canvas>
                    </div>

                    <div id="tanahLapangLegend" class="eis-chart-legend mt-4"></div>

                </div>

            </div>

         </section>

         <section class="mt-12">

            <div class="mb-6">

                <h2 class="text-2xl font-bold text-slate-900">
                    Analitik Harta
                </h2>

                <p class="text-slate-500">
                    Ringkasan harta dan penilaian
                </p>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="eis-card">

                    <h3 class="section-title">
                        Premis Sewaan Mengikut Kategori
                    </h3>

                    <div class="relative h-[280px]">
                        <canvas id="premisSewaanKategori"></canvas>
                    </div>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">
                        Premis Perniagaan Mengikut Kategori
                    </h3>

                    <div class="relative h-[340px]">
                        <canvas id="premisPerniagaanKategori"></canvas>
                    </div>

                </div>

            </div>

            <div class="mt-6">

                <div class="eis-card">

                    <h3 class="section-title">
                        Premis Taksiran Mengikut Kategori
                    </h3>

                    <div class="relative h-[400px]">
                        <canvas id="premisTaksiranKategori"></canvas>
                    </div>

                </div>

            </div>

         </section>

         <section class="mt-12">

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-slate-900">
                    Analitik CBK
                </h2>

                <p class="text-slate-500">
                    Community and public facility category analysis
                </p>
            </div>

            <div class="eis-card">

                <h3 class="section-title mb-4">
                    Jumlah CBK Mengikut Kategori
                </h3>

                <div class="relative h-[320px]">
                    <canvas id="cbkKategoriChart"></canvas>
                </div>

            </div>

         </section>

         <section class="mt-12">

            <div class="mb-6">

                <h2 class="text-2xl font-bold text-slate-900">
                    Analitik Guna Tanah
                </h2>

                <p class="text-slate-500">
                    Land zoning and current land use distribution
                </p>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="eis-card">

                    <h3 class="section-title">
                        Zon Guna Tanah
                    </h3>

                    <div class="relative h-[350px]">
                        <canvas id="zonGunaTanah"></canvas>
                    </div>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">
                        Guna Tanah Semasa
                    </h3>

                    <div class="relative h-[350px]">
                        <canvas id="gunaTanahSemasa"></canvas>
                    </div>

                </div>

            </div>

         </section>

         <section class="mt-12">

            <div class="mb-6">

                <h2 class="text-2xl font-bold text-slate-900">
                    Location Analytics
                </h2>

                <p class="text-slate-500">
                    Distribution by mukim and administrative area
                </p>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="eis-card">

                    <h3 class="section-title">
                        Premis Sewaan Mengikut Mukim
                    </h3>

                    <div class="relative h-[340px]">
                        <canvas id="sewaanMukim"></canvas>
                    </div>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">
                        Jumlah Premis Perniagaan Mengikut Mukim
                    </h3>

                    <div class="relative h-[340px]">
                        <canvas id="perniagaanMukim"></canvas>
                    </div>

                </div>

                <div class="eis-card lg:col-span-2">

                    <h3 class="section-title">
                        Jumlah Premis Taksiran Mengikut Mukim
                    </h3>

                    <div class="relative h-[360px]">
                        <canvas id="taksiranMukim"></canvas>
                    </div>

                </div>

            </div>

         </section>

         <section class="mt-12">

            <div class="mb-6">

                <h2 class="text-2xl font-bold text-slate-900">
                    Analitik Kewangan
                </h2>

                <p class="text-slate-500">
                    Revenue collection and payment monitoring
                </p>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="eis-card">

                    <h3 class="section-title">
                        Jumlah Harta Tidak Alih MDBG Mengikut Lokasi
                    </h3>

                    <div class="relative h-[260px]">
                        <canvas id="hartaTidakAlihChart"></canvas>
                    </div>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">
                        Bayaran Cukai Taksiran
                    </h3>

                    <div class="relative h-[260px]">
                        <canvas id="bayaranTaksiran"></canvas>
                    </div>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">
                        Bayaran Sewaan
                    </h3>

                    <div class="relative h-[260px]">
                        <canvas id="bayaranSewaan"></canvas>
                    </div>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">
                        Bayaran Lesen
                    </h3>

                    <div class="relative h-[260px]">
                        <canvas id="bayaranLesen"></canvas>
                    </div>

                </div>

            </div>
            
         </section>

         <section class="mt-12 mb-12">

            <div class="mb-6">

                <h2 class="text-2xl font-bold text-slate-900">
                    ePBT Analytics
                </h2>

                <p class="text-slate-500">
                    Ringkasan sistem pengurusan pihak berkuasa tempatan luaran
                </p>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="eis-card">

                    <h3 class="section-title">Jumlah Data ePBT</h3>

                    <div class="relative h-[260px]">
                        <canvas id="epbtData"></canvas>
                    </div>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">Pelesenan Mengikut Bangsa</h3>
                    
                    <div class="relative h-[260px]">
                        <canvas id="epbtBangsa"></canvas>
                    </div>

                </div>

                <div class="eis-card lg:col-span-2">

                    <h3 class="section-title">Kategori Pelesenan</h3>
                    
                    <div class="relative h-[410px]">
                        <canvas id="epbtKategori"></canvas>
                    </div>

                </div>

                <div class="eis-card lg:col-span-2">

                    <h3 class="section-title">Prestasi Kutipan Lesen</h3>
                    
                    <div class="relative h-[350px]">
                        <canvas id="epbtKutipan"></canvas>
                    </div>

                </div>

                <div class="eis-card lg:col-span-2">

                    <h3 class="section-title">Transaksi Bil & Kutipan</h3>
                    
                    <div class="relative h-[350px]">
                        <canvas id="epbtBill"></canvas>
                    </div>

                </div>

                <div class="eis-card lg:col-span-2">

                    <h3 class="section-title">Tunggakan Sewaan</h3>
                    
                    <div class="relative h-[350px]">
                        <canvas id="epbtSewaan"></canvas>
                    </div>
                    
                </div>

            </div>
            
         </section>

    </div>

</main>

<script>
lucide.createIcons();
</script>

<script>
function toggleLegend() {
    document
        .getElementById('legendPanel')
        .classList.toggle('hidden');
}
</script>

<script>
const eisChartData = @json($chartData);

let eisFacilityData = eisChartData.facilityDashboard ?? {};
let eisPublicLocation = eisChartData.publicLocation ?? {};
let eisPapanTanda = eisChartData.papanTanda ?? {};
let eisHartaData = eisChartData.harta ?? {};
let eisSewaanData = eisChartData.sewaan ?? {};
const eisGisConfig = eisChartData.gisConfig ?? {};
const mapAssetBase = (eisGisConfig.mapAssetBase || window.mapAssetBase || '').replace(/\/$/, '');

const apiArray = (value) => Array.isArray(value) ? value : [];
const apiNumber = (value) => Number(value ?? 0) || 0;
const apiLabel = (value, fallback = 'Tidak Diketahui') => {
    if (value === null || value === undefined || value === '') {
        return fallback;
    }

    return String(value);
};
const apiSum = (items, key) => apiArray(items).reduce((sum, item) => sum + apiNumber(item[key]), 0);
const apiTop = (items, labelKey, valueKey, limit = 8) => apiArray(items)
    .map(item => ({
        label: apiLabel(item[labelKey]),
        value: apiNumber(item[valueKey])
    }))
    .sort((a, b) => b.value - a.value)
    .slice(0, limit);
const apiGroup = (items, labelKeys, valueKeys = ['total', 'jumlah', 'count'], limit = 8) => {
    const grouped = {};

    apiArray(items).forEach((item) => {
        const label = apiLabel(labelKeys.map(key => item[key]).find(value => value !== null && value !== undefined && value !== ''));
        const value = apiNumber(valueKeys.map(key => item[key]).find(value => value !== null && value !== undefined)) || 1;

        grouped[label] = (grouped[label] ?? 0) + value;
    });

    return Object.entries(grouped)
        .map(([label, value]) => ({ label, value }))
        .sort((a, b) => b.value - a.value)
        .slice(0, limit);
};
const countPapan = (needle) => apiArray(eisPapanTanda.papan_tanda_list)
    .filter(item => apiLabel(item.jenis_papan_tanda ?? item.jenis ?? item.kategori, '').toLowerCase().includes(needle))
    .length;
const chartColors = ['#0F4C81', '#1D70B8', '#4F9CF9', '#8EC5FF', '#D6E9FF', '#7DB7FF', '#5B9CFF', '#B8D3EA'];
const chartDataset = (items) => ({
    labels: items.map(item => item.label),
    values: items.map(item => item.value)
});
const eisEmptyStatePlugin = {
    id: 'eisEmptyState',
    afterDraw(chart) {
        const hasData = chart.data.datasets.some(dataset =>
            apiArray(dataset.data).some(value => Number(value) !== 0)
        );

        if (hasData) {
            return;
        }

        const { ctx, chartArea } = chart;
        if (!chartArea) {
            return;
        }

        ctx.save();
        ctx.fillStyle = '#64748b';
        ctx.font = '600 14px Inter, system-ui, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('Tiada data', (chartArea.left + chartArea.right) / 2, (chartArea.top + chartArea.bottom) / 2);
        ctx.restore();
    }
};
Chart.register(eisEmptyStatePlugin);
const withFallback = (items, fallback) => items.length ? items : fallback;
const withReadableFallback = (items, fallback) => {
    const usefulItems = items.filter((item) => item.label !== 'Tidak Diketahui' || item.value > 1);

    if (!usefulItems.length || (usefulItems.length === 1 && usefulItems[0].label === 'Tidak Diketahui')) {
        return fallback;
    }

    return usefulItems;
};
const compactNumber = (value) => {
    const number = Number(value ?? 0);

    if (Math.abs(number) >= 1000000) {
        return `${(number / 1000000).toFixed(number % 1000000 === 0 ? 0 : 1)}M`;
    }

    if (Math.abs(number) >= 1000) {
        return `${(number / 1000).toFixed(number % 1000 === 0 ? 0 : 1)}K`;
    }

    return number.toLocaleString();
};
const wrapAxisLabel = (value, maxLength = 16, maxLines = 2) => {
    const words = apiLabel(value).split(/\s+/);
    const lines = [];
    let line = '';

    words.forEach((word) => {
        const next = line ? `${line} ${word}` : word;

        if (next.length > maxLength && line) {
            lines.push(line);
            line = word;
        } else {
            line = next;
        }
    });

    if (line) {
        lines.push(line);
    }

    if (lines.length > maxLines) {
        const clipped = lines.slice(0, maxLines);
        clipped[maxLines - 1] = `${clipped[maxLines - 1].replace(/\.+$/, '')}...`;

        return clipped;
    }

    return lines;
};
const neatBarScales = (labelLength = 16) => ({
    y: {
        beginAtZero: true,
        ticks: {
            color: '#64748b',
            callback: compactNumber
        },
        grid: {
            color: 'rgba(148,163,184,.18)'
        }
    },
    x: {
        ticks: {
            color: '#64748b',
            autoSkip: false,
            maxRotation: 0,
            minRotation: 0,
            padding: 8,
            font: {
                size: 11
            },
            callback: function (value) {
                return wrapAxisLabel(this.getLabelForValue(value), labelLength, 2);
            }
        },
        grid: {
            display: false
        }
    }
});
const horizontalBarScales = (labelLength = 18) => ({
    x: {
        beginAtZero: true,
        ticks: {
            color: '#64748b',
            callback: compactNumber
        },
        grid: {
            color: 'rgba(148,163,184,.18)'
        }
    },
    y: {
        ticks: {
            color: '#64748b',
            autoSkip: false,
            font: {
                size: 11
            },
            callback: function (value) {
                return wrapAxisLabel(this.getLabelForValue(value), labelLength, 2);
            }
        },
        grid: {
            display: false
        }
    }
});
const fullLabelTooltip = {
    callbacks: {
        title: function (items) {
            return items?.[0]?.label ?? '';
        }
    }
};
const renderChartLegend = (elementId, items, colors) => {
    const legend = document.getElementById(elementId);

    if (!legend) {
        return;
    }

    legend.innerHTML = items.map((item, index) => `
        <span>
            <i style="background:${colors[index % colors.length]}"></i>
            ${apiLabel(item.label)}
        </span>
    `).join('');
};
const renderChartStatList = (elementId, items, colors) => {
    const list = document.getElementById(elementId);

    if (!list) {
        return;
    }

    list.innerHTML = items.map((item, index) => `
        <div class="eis-chart-stat-row">
            <span><i style="background:${colors[index % colors.length]}"></i>${apiLabel(item.label)}</span>
            <strong>${Number(item.value || 0).toLocaleString('ms-MY')}</strong>
        </div>
    `).join('');
};
const formatPopup = (title, item, fields) => `
    <strong>${title}</strong><br>
    ${fields.map(([label, value]) => `${label}: ${apiLabel(value, '-')}`).join('<br>')}
`;
</script>

<script>

const map = L.map('map', {
    zoomControl: false
});
const transparentTile = 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=';

setTimeout(() => {
    map.invalidateSize();
}, 200);

L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
    attribution:'© OpenStreetMap'
}).addTo(map);

const streetMap = L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        attribution:'&copy; OpenStreetMap contributors'
    }
);

const topographicMap = L.tileLayer(
    'https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png',
    {
        attribution:'Map data: &copy; OpenStreetMap contributors, SRTM | Map style: &copy; OpenTopoMap',
        maxZoom:17
    }
);

const darkMap = L.tileLayer(
    'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png',
    {
        attribution:'&copy; OpenStreetMap contributors &copy; CARTO',
        subdomains:'abcd',
        maxZoom:20
    }
);

map.eachLayer((layer) => map.removeLayer(layer));
streetMap.addTo(map);

map.setView(
    [4.51000, 101.14000],
    10.5
);

const geoserverUrl = eisGisConfig.geoserverURL || 'http://175.139.242.50/geoserver/MDBG/wms';
const geoserverWfsUrl = eisGisConfig.geoserverWfsURL || 'http://175.139.242.50/geoserver/MDBG/ows';

const createWmsLayer = (layers, styles = '') => {
    const options = {
        layers,
        format: 'image/png',
        transparent: true,
        version: '1.1.1',
        errorTileUrl: transparentTile,
        updateWhenIdle: true,
        updateWhenZooming: false,
        keepBuffer: 1,
    };

    if (styles) {
        options.styles = styles;
    }

    return L.tileLayer.wms(geoserverUrl, options);
};

// JRB Layer 
const jrbLayer = createWmsLayer('MDBG:Jln_marris_JRB');

// PLB Layer
const plbLayer = createWmsLayer('MDBG:Jln_marris_PLB');

const bonggolLayer = createWmsLayer('MDBG:bonggol');

const lampuLayer = createWmsLayer('MDBG:lampu_jalan');

const mukimLayer = createWmsLayer('MDBG:Mukim_MDBG');
const kawasanLayer = createWmsLayer('MDBG:kaw_oper_shp');
const pointMulaJrbLayer = createWmsLayer('MDBG:Pt_Mula_JRB', 'point_mula_jrb_plb');
const pointMulaPlbLayer = createWmsLayer('MDBG:Pt_Mula_PLB', 'point_mula_jrb_plb');
const pointAkhirJrbLayer = createWmsLayer('MDBG:Pt_Akhir_JRB', 'point_akhir_jrb_plb');
const pointAkhirPlbLayer = createWmsLayer('MDBG:Pt_Akhir_PLB', 'point_akhir_jrb_plb');

mukimLayer.addTo(map);
kawasanLayer.addTo(map);
pointMulaJrbLayer.addTo(map);
pointMulaPlbLayer.addTo(map);
pointAkhirJrbLayer.addTo(map);
pointAkhirPlbLayer.addTo(map);

const baseMaps = {
    "Street": streetMap,
    "Topographic": topographicMap,
    "Dark": darkMap
};

const overlayMaps = {
    "Mukim": mukimLayer,
    "Kawasan Operasi": kawasanLayer,
    "Jalan Marris JRB": jrbLayer,
    "Jalan Marris PLB": plbLayer,
    "Bonggol": bonggolLayer,
    "Lampu Jalan": lampuLayer,
    "Point Mula JRB": pointMulaJrbLayer,
    "Point Mula PLB": pointMulaPlbLayer,
    "Point Akhir JRB": pointAkhirJrbLayer,
    "Point Akhir PLB": pointAkhirPlbLayer,
};

L.control.layers(baseMaps, overlayMaps, {
    collapsed: true
}).addTo(map);

const penilaianIcon = L.icon({
    iconUrl: `${mapAssetBase}/penilaian.png`,
    iconSize:[24,30],
    iconAnchor:[12,36],
    popupAnchor:[0,-36]
});

const pelesenanIcon = L.icon({
    iconUrl: `${mapAssetBase}/pelesenan.png`,
    iconSize:[24,30],
    iconAnchor:[12,36],
    popupAnchor:[0,-36]
});

const sewaanIcon = L.icon({
    iconUrl: `${mapAssetBase}/sewaan.png`,
    iconSize:[24,30],
    iconAnchor:[12,36],
    popupAnchor:[0,-36]
});

const parkingIcon = L.icon({
    iconUrl: `${mapAssetBase}/parking.png`,
    iconSize:[26,26],
    iconAnchor:[12,36],
    popupAnchor:[0,-36]
});

const hartaIcon = L.icon({
    iconUrl: `${mapAssetBase}/harta.png`,
    iconSize:[24,30],
    iconAnchor:[12,36],
    popupAnchor:[0,-36]
});

const lampuIcon = L.icon({
    iconUrl: `${mapAssetBase}/lampu_jalan.png`,
    iconSize:[24,24],
    iconAnchor:[12,24],
    popupAnchor:[0,-24]
});

const papanIcon = L.icon({
    iconUrl: `${mapAssetBase}/pt-amaran.png`,
    iconSize:[24,24],
    iconAnchor:[12,24],
    popupAnchor:[0,-24]
});

const bonggolIcon = L.icon({
    iconUrl: `${mapAssetBase}/bonggol.png`,
    iconSize:[24,24],
    iconAnchor:[12,24],
    popupAnchor:[0,-24]
});

const cbkIcon = L.icon({
    iconUrl: `${mapAssetBase}/cbk.png`,
    iconSize:[24,30],
    iconAnchor:[12,36],
    popupAnchor:[0,-36]
});

const ptArahIcon = L.icon({
    iconUrl: `${mapAssetBase}/pt-arah.png`,
    iconSize:[24,24],
    iconAnchor:[12,24],
    popupAnchor:[0,-24]
});

const ptJalanIcon = L.icon({
    iconUrl: `${mapAssetBase}/pt-jalan.png`,
    iconSize:[24,24],
    iconAnchor:[12,24],
    popupAnchor:[0,-24]
});

const ptTamanIcon = L.icon({
    iconUrl: `${mapAssetBase}/pt-taman.png`,
    iconSize:[24,24],
    iconAnchor:[12,24],
    popupAnchor:[0,-24]
});

const getCoordinate = (item, keys) => {
    for (const key of keys) {
        const value = parseFloat(item?.[key]);

        if (!Number.isNaN(value)) {
            return value;
        }
    }

    return NaN;
};

const isValidCoordinate = (lat, lng) => (
    !Number.isNaN(lat) &&
    !Number.isNaN(lng) &&
    lat >= 4 &&
    lat <= 5 &&
    lng >= 100 &&
    lng <= 102
);

const addApiMarkers = (items, cluster, icon, title, popupFields) => {
    apiArray(items).forEach((item) => {
        const lat = getCoordinate(item, ['latitude', 'lat', 'ILLAT', 'LAT']);
        const lng = getCoordinate(item, ['longitude', 'long', 'lng', 'ILLON', 'LNG']);

        if (!isValidCoordinate(lat, lng)) {
            return;
        }

        cluster.addLayer(
            L.marker([lat, lng], { icon })
                .bindPopup(formatPopup(title, item, popupFields(item)))
        );
    });
};

const penilaianCluster = L.markerClusterGroup();
const pelesenanCluster = L.markerClusterGroup();
const eisWfsCluster = L.markerClusterGroup();
const sewaanCluster = L.markerClusterGroup();
const parkingCluster = L.markerClusterGroup();
const hartaCluster = L.markerClusterGroup();
const lampuCluster = L.markerClusterGroup();
const papanCluster = L.markerClusterGroup();
const bonggolCluster = L.markerClusterGroup();

const renderEisMapMarkers = () => {
    [
        sewaanCluster,
        parkingCluster,
        hartaCluster,
        lampuCluster,
        papanCluster,
        bonggolCluster
    ].forEach((cluster) => cluster.clearLayers());

    addApiMarkers(eisPublicLocation.parking, parkingCluster, parkingIcon, 'Parking', item => [
        ['Jalan', item.nam_jln ?? item.NAM_JLN],
        ['Taman', item.nam_tmn ?? item.NAM_TMN],
        ['Koordinat', `${item.latitude ?? item.lat}, ${item.longitude ?? item.long}`],
    ]);

    addApiMarkers(eisFacilityData.facilityMerge, lampuCluster, lampuIcon, 'Lampu Jalan', item => [
        ['Jenis', item.jns_lampu],
        ['Jalan', item.NAM_JLN],
        ['Taman', item.NAM_TMN],
    ]);

    addApiMarkers(eisFacilityData.marrisMerge, bonggolCluster, bonggolIcon, 'Bonggol', item => [
        ['Jalan', item.NAM_JLN],
        ['Taman', item.NAM_TMN],
        ['Kandungan', item.KANDUNGAN],
    ]);

    addApiMarkers(eisPapanTanda.papan_tanda_list, papanCluster, papanIcon, 'Papan Tanda', item => [
        ['Jenis', item.jenis_papan_tanda],
        ['Jalan', item.nama_jalan],
        ['Koordinat', `${item.latitude}, ${item.longitude}`],
    ]);

    addApiMarkers(eisHartaData.Harta ?? eisFacilityData.Harta, hartaCluster, hartaIcon, 'Harta', item => [
        ['Nama', item.nama ?? item.NAMA ?? item.NAM_TMN],
        ['Mukim', item.mukim ?? item.NAM_MUKIM],
    ]);

    addApiMarkers(eisSewaanData.sewaan ?? eisSewaanData.Sewaan ?? [], sewaanCluster, sewaanIcon, 'Sewaan', item => [
        ['Nama', item.nama ?? item.NAMA ?? item.NAM_TMN],
        ['Kategori', item.kategori ?? item.jenis],
    ]);
};

map.addLayer(penilaianCluster);
map.addLayer(pelesenanCluster);
map.addLayer(eisWfsCluster);
map.addLayer(sewaanCluster);
map.addLayer(parkingCluster);
map.addLayer(hartaCluster);
map.addLayer(lampuCluster);
map.addLayer(papanCluster);
map.addLayer(bonggolCluster);

const coordsFromGeometry = (geometry) => {
    if (!geometry) {
        return null;
    }

    if (geometry.type === 'Point') {
        return geometry.coordinates;
    }

    if (geometry.type === 'MultiPoint' && geometry.coordinates?.[0]) {
        return geometry.coordinates[0];
    }

    return null;
};

const getMapBbox = () => {
    const bounds = map.getBounds();

    return `${bounds.getWest()},${bounds.getSouth()},${bounds.getEast()},${bounds.getNorth()},EPSG:4326`;
};

const fetchWfsFeatures = async (typeName) => {
    try {
        const params = new URLSearchParams({
            service: 'WFS',
            version: '1.1.0',
            request: 'GetFeature',
            typeName,
            outputFormat: 'application/json',
            srsName: 'EPSG:4326',
            bbox: getMapBbox(),
        });

        const response = await fetch(`${geoserverWfsUrl}?${params}`);

        if (!response.ok) {
            return [];
        }

        const geojson = await response.json();

        return geojson.features ?? [];
    } catch (error) {
        return [];
    }
};

const isPenilaianCbk = (properties) => {
    const status = String(properties?.status_cbk ?? properties?.STATUS_CBK ?? '').trim().toUpperCase();

    return status === 'CBK' || status === 'Y' || status === 'YES' || status === '1';
};

const eisLayerIcon = (layerType) => {
    const type = String(layerType || '').toUpperCase();

    if (type === 'BONGGOL') {
        return bonggolIcon;
    }

    if (type === 'LETAK_KENDERAAN') {
        return parkingIcon;
    }

    if (['KONKRIT', 'GALVANI', 'DEKORATIF', 'LYSAGHT'].includes(type)) {
        return lampuIcon;
    }

    if (type === 'PT_AMARAN') {
        return papanIcon;
    }

    if (type === 'PT_ARAH') {
        return ptArahIcon;
    }

    if (type === 'PT_NM_JLN') {
        return ptJalanIcon;
    }

    if (type === 'PT_NM_TMN') {
        return ptTamanIcon;
    }

    return lampuIcon;
};

const loadPenilaianWfs = async () => {
    penilaianCluster.clearLayers();

    const features = await fetchWfsFeatures('MDBG:Penilaian');

    features.forEach((feature) => {
        const coords = coordsFromGeometry(feature.geometry);

        if (!coords) {
            return;
        }

        const [lng, lat] = coords;

        if (!isValidCoordinate(lat, lng)) {
            return;
        }

        const properties = feature.properties ?? {};
        const icon = isPenilaianCbk(properties) ? cbkIcon : penilaianIcon;

        penilaianCluster.addLayer(
            L.marker([lat, lng], { icon })
                .bindPopup(formatPopup('Penilaian', properties, [
                    ['ID', properties.id_penilaian ?? properties.ID],
                    ['Mukim', properties.mukim ?? properties.MUKIM],
                    ['Kategori', properties.kate_tak ?? properties.KATE_TAK],
                ]))
        );
    });
};

const loadPelesenanWfs = async () => {
    pelesenanCluster.clearLayers();

    const features = await fetchWfsFeatures('MDBG:pelesenan');

    features.forEach((feature) => {
        const coords = coordsFromGeometry(feature.geometry);

        if (!coords) {
            return;
        }

        const [lng, lat] = coords;

        if (!isValidCoordinate(lat, lng)) {
            return;
        }

        const properties = feature.properties ?? {};

        pelesenanCluster.addLayer(
            L.marker([lat, lng], { icon: pelesenanIcon })
                .bindPopup(formatPopup('Pelesenan', properties, [
                    ['ID', properties.id_pelesenan ?? properties.ID],
                    ['Mukim', properties.mukim ?? properties.MUKIM],
                    ['Kategori', properties.kate_lsn ?? properties.KATE_LSN],
                ]))
        );
    });
};

const loadEisPointWfs = async () => {
    eisWfsCluster.clearLayers();

    const features = await fetchWfsFeatures('MDBG:eis_point_cluster');

    features.forEach((feature) => {
        const coords = coordsFromGeometry(feature.geometry);

        if (!coords) {
            return;
        }

        const [lng, lat] = coords;

        if (!isValidCoordinate(lat, lng)) {
            return;
        }

        const properties = feature.properties ?? {};
        const layerType = properties.layer_type ?? properties.LAYER_TYPE;
        const icon = eisLayerIcon(layerType);

        eisWfsCluster.addLayer(
            L.marker([lat, lng], { icon })
                .bindPopup(formatPopup('Fasiliti EIS', properties, [
                    ['Jenis', layerType],
                    ['Jalan', properties.nam_jln ?? properties.NAM_JLN],
                    ['Taman', properties.nam_tmn ?? properties.NAM_TMN],
                ]))
        );
    });
};

let wfsReloadTimer = null;

const loadWfsMapLayers = async () => {
    await Promise.all([
        loadPenilaianWfs(),
        loadPelesenanWfs(),
        loadEisPointWfs(),
    ]);
};

const scheduleWfsReload = () => {
    clearTimeout(wfsReloadTimer);
    wfsReloadTimer = setTimeout(loadWfsMapLayers, 400);
};

map.on('moveend', scheduleWfsReload);
scheduleWfsReload();

const fetchMdbgData = async (endpoint) => {
    if (!eisGisConfig.apiUrl) {
        return {};
    }

    const controller = new AbortController();
    const timeout = setTimeout(() => controller.abort(), 8000);

    try {
        const response = await fetch(`${eisGisConfig.apiUrl}${endpoint}`, {
            signal: controller.signal
        });

        if (!response.ok) {
            return {};
        }

        return await response.json();
    } catch (error) {
        return {};
    } finally {
        clearTimeout(timeout);
    }
};

const hydrateMdbgChartData = async () => {
    if (!apiArray(eisFacilityData.parking).length && !apiArray(eisFacilityData.jenis_lampu).length) {
        const data = await fetchMdbgData('/facility/facilityDashboard');

        if (Object.keys(data).length) {
            eisFacilityData = data;
        }
    }

    if (!apiArray(eisPublicLocation.parking).length) {
        const data = await fetchMdbgData('/facility/getPub_location');

        if (Object.keys(data).length) {
            eisPublicLocation = data;
        }
    }

    if (!apiArray(eisPapanTanda.papan_tanda_list).length) {
        const data = await fetchMdbgData('/list_papan_tanda');

        if (Object.keys(data).length) {
            eisPapanTanda = data;
        }
    }

    if (!apiArray(eisHartaData.Harta).length) {
        const data = await fetchMdbgData('/list_harta');

        if (Object.keys(data).length) {
            eisHartaData = data;
        }
    }

};

hydrateMdbgChartData().finally(() => {

renderEisMapMarkers();
scheduleWfsReload();

const chartColor = [
    '#0F4C81',
    '#1D70B8',
    '#4F9CF9',
    '#8EC5FF',
    '#D6E9FF'
];

const papanChartItems = [
    { label: 'Amaran', value: countPapan('amaran') || countPapan('tiang') },
    { label: 'Arah', value: countPapan('arah') },
    { label: 'Jalan', value: countPapan('jalan') },
    { label: 'Taman', value: countPapan('taman') },
];
const lampuChartItems = apiTop(eisFacilityData.jenis_lampu, 'jns_lampu', 'total', 30);
const parkingChartItems = apiTop(eisFacilityData.parking, 'nam_tmn', 'total', 30);
const tanahChartItems = apiGroup(eisFacilityData.jenis_tanah, ['sts_warta'], ['total'], 30);
const marrisChartItems = apiArray(eisChartData.marrisDashboard?.point_akhir).map((item, index) => ({
    label: item.name ?? item.nama ?? item.kategori ?? (index === 0 ? 'JRB' : 'PLB'),
    value: apiNumber(item.details_amount ?? item.total),
}));
const hartaChartItems = apiGroup(eisHartaData.Harta ?? eisFacilityData.Harta, ['field_2'], ['total'], 30);
const cbkKategoriItems = [];
const epbtJumlahApi = eisChartData.epbtJumlah ?? {};
const epbtJumlah = {
    jumlah_lesen_aktif: apiNumber(epbtJumlahApi.jumlah_lesen_aktif),
    jumlah_lesen_tamat: apiNumber(epbtJumlahApi.jumlah_lesen_tamat),
    jumlah_taksiran: apiNumber(epbtJumlahApi.jumlah_taksiran),
    jumlah_sewaan: apiNumber(epbtJumlahApi.jumlah_sewaan),
    jumlah_TelahDisewa: apiNumber(epbtJumlahApi.jumlah_TelahDisewa),
    jumlah_BelumDisewa: apiNumber(epbtJumlahApi.jumlah_BelumDisewa),
};
const assessmentItems = apiArray(eisChartData.assessment?.penilaian_data ?? eisChartData.assessment);
const licenseItems = apiArray(eisChartData.license?.pelesenan_data ?? eisChartData.license);
const premisTaksiranKategoriItems = apiGroup(assessmentItems, ['kate_tak'], ['total', 'jumlah', 'count'], 30);
const premisPerniagaanKategoriItems = apiGroup(licenseItems, ['kate_lsn'], ['total', 'jumlah', 'count'], 30);
const premisTaksiranMukimItems = apiGroup(assessmentItems, ['mukim'], ['total', 'jumlah', 'count'], 30);
const premisPerniagaanMukimItems = apiGroup(licenseItems, ['mukim'], ['total', 'jumlah', 'count'], 30);
const statusTaksiranItems = apiArray(eisChartData.statusTaksiran).map(item => ({
    label: ({ B: 'Bil', R: 'Resit', J: 'Jurnal', T: 'Tertunggak' })[item.status] ?? apiLabel(item.status),
    value: apiNumber(item.amount ?? item.total),
}));
const zoningItems = apiTop(eisChartData.eisDashboard?.gunatanah_zoning, 'zoning', 'jum_ha', 30);
const semasaItems = apiTop(eisChartData.eisDashboard?.gunatanah_semasa, 'semasa', 'jum_ha', 30);
const epbtKategoriItems = (apiArray(eisChartData.epbtKategori).length
    ? apiArray(eisChartData.epbtKategori).map(item => ({
        label: apiLabel(item.kategori ?? item.kate_lsn ?? item.nama),
        value: apiNumber(item.jumlah ?? item.bil ?? item.total ?? ((item.aktif ?? 0) + (item.tamat ?? 0))),
    }))
    : premisPerniagaanKategoriItems
).filter(item => item.value > 0);
const epbtBangsaItems = apiArray(eisChartData.epbtBangsa).map(item => ({
    label: apiLabel(item.bangsa ?? item.kaum ?? item.nama ?? item.label),
    value: apiNumber(item.jumlah ?? item.total ?? item.bil),
})).filter(item => item.value > 0);
const epbtPrestasiItems = apiArray(eisChartData.epbtPrestasi).map(item => ({
    label: apiLabel(item.bulan),
    kutipan: apiNumber(item.kutipan),
    billing: apiNumber(item.billing),
    jurnal: apiNumber(item.jurnal),
}));
const epbtTaksiranItems = apiArray(eisChartData.epbtTaksiran).map(item => ({
    label: apiLabel(item.bulan),
    billing: apiNumber(item.billing_sms),
    bayaran: apiNumber(item.bayaran_sms),
    billingTunggakan: apiNumber(item.billing_tgk),
    bayaranTunggakan: apiNumber(item.bayaran_tgk),
    lebihan: apiNumber(item.lebihan),
}));
const epbtSewaanItems = apiArray(eisChartData.epbtSewaan).map(item => ({
    label: apiLabel(item.bulan),
    billing: apiNumber(item.billing_sms),
    bayaran: apiNumber(item.bayaran_sms),
    tunggakan: apiNumber(item.billing_tgk),
}));
const epbtSummaryLabels = [
    'Lesen Aktif',
    'Lesen Tamat',
    'Jumlah Taksiran',
    'Sewaan Disewa',
    'Sewaan Belum Disewa',
    'Jumlah Sewaan',
];
const epbtSummaryValues = [
    epbtJumlah.jumlah_lesen_aktif,
    epbtJumlah.jumlah_lesen_tamat,
    epbtJumlah.jumlah_taksiran,
    epbtJumlah.jumlah_TelahDisewa,
    epbtJumlah.jumlah_BelumDisewa,
    epbtJumlah.jumlah_sewaan,
];
const papanChartColors = ['#0F4C81', '#1D70B8', '#4F9CF9', '#8EC5FF'];
const lampuChartColors = ['#0F4C81', '#1D70B8', '#4F9CF9', '#8EC5FF', '#D6E9FF', '#7DB7FF'];
const marrisChartColors = ['#0F4C81', '#1D70B8', '#4F9CF9', '#8EC5FF', '#D6E9FF', '#7DB7FF'];
const tanahChartColors = ['#0F4C81', '#1D70B8', '#4F9CF9', '#8EC5FF', '#D6E9FF', '#7DB7FF'];

renderChartStatList('lampuLegend', lampuChartItems, lampuChartColors);
renderChartLegend('marrisLegend', marrisChartItems, marrisChartColors);
renderChartLegend('tanahLapangLegend', tanahChartItems, tanahChartColors);

new Chart(
    document.getElementById('ppnTandaChart'),
    {
        type: 'doughnut',

        data: {
            labels: papanChartItems.map(item => item.label),

            datasets: [{
                data: papanChartItems.map(item => item.value),

                backgroundColor: papanChartColors
            }]
        },

        options: {
            responsive: true, 
            maintainAspectRatio: false,

            plugins:{
                legend: {
                    display: false
                }
            }
        }
    }
);

new Chart(
    document.getElementById('lampuChart'),
    {
        type: 'doughnut',

        data: {
            labels: lampuChartItems.map(item => item.label),

            datasets: [
                {
                    data: lampuChartItems.map(item => item.value),

                    backgroundColor: lampuChartColors
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            }
        }
    }
);

new Chart(
    document.getElementById('parkingChart'),
    {
        type:'bar',

        data:{
            labels: parkingChartItems.map(item => item.label),

            datasets:[
                {
                    label:'Jumlah Parking',
                    data: parkingChartItems.map(item => item.value),

                    backgroundColor:'#0F4C81',
                    borderRadius:8
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            indexAxis:'y',

            plugins:{
                legend:{
                    display:false
                },
                tooltip: fullLabelTooltip
            },
            scales: horizontalBarScales(22)
        }
    }
);

new Chart(
    document.getElementById('marrisChart'),
    {
        type:'doughnut',

        data:{
            labels: marrisChartItems.map(item => item.label),

            datasets:[
                {
                    data: marrisChartItems.map(item => item.value),

                    backgroundColor: marrisChartColors
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            plugins:{
                legend:{
                    display:false
                }
            }
        }
    }
);

new Chart(
    document.getElementById('tanahLapangChart'),
    {
        type:'pie',

        data:{
            labels: tanahChartItems.map(item => item.label),

            datasets:[
                {
                    data: tanahChartItems.map(item => item.value),

                    backgroundColor: tanahChartColors
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            plugins:{
                legend:{
                    display:false
                }
            }
        }
    }
);

new Chart(
    document.getElementById('premisSewaanKategori'),
    {
        type:'bar',

        data:{
            labels:[],

            datasets:[
                {
                    label:'Jumlah Premis',
                    data:[],

                    backgroundColor:'#0F4C81',
                    borderRadius:8
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            plugins:{
                legend:{
                    display:false
                },
                tooltip: fullLabelTooltip
            },
            scales: neatBarScales(14)
        }
    }
);

new Chart(
    document.getElementById('premisPerniagaanKategori'),
    {
        type:'bar',

        data:{
            labels: premisPerniagaanKategoriItems.map(item => item.label),

            datasets:[
                {
                    label:'Jumlah Premis',
                    data: premisPerniagaanKategoriItems.map(item => item.value),

                    backgroundColor:'#0F4C81',
                    borderRadius:8
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            plugins:{
                legend:{
                    display:false
                },
                tooltip: fullLabelTooltip
            },
            scales: neatBarScales(12)
        }
    }
);

new Chart(
    document.getElementById('premisTaksiranKategori'),
    {
        type:'bar',

        plugins:[{
            id:'premisTaksiranValueLabels',
            afterDatasetsDraw(chart){
                const {ctx}=chart;
                const fontFamily=getComputedStyle(document.body).fontFamily;
                ctx.save();
                ctx.fillStyle='#17324d';
                ctx.font=`600 9px ${fontFamily}`;
                ctx.textAlign='center';
                ctx.textBaseline='bottom';
                chart.getDatasetMeta(0).data.forEach((bar,index)=>{
                    const value=chart.data.datasets[0].data[index];
                    if(Number(value)>0)ctx.fillText(compactNumber(value),bar.x,Math.max(bar.y-4,12));
                });
                ctx.restore();
            }
        }],

        data:{
            labels: premisTaksiranKategoriItems.map(item => item.label),

            datasets:[
                {
                    label:'Jumlah Premis',
                    data: premisTaksiranKategoriItems.map(item => item.value),

                    backgroundColor:'#1D70B8',
                    borderRadius:8
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            plugins:{
                legend:{
                    display:false
                },
                tooltip: fullLabelTooltip
            },
            layout:{padding:{top:18,bottom:4}},
            scales:{
                y:{
                    beginAtZero:true,
                    ticks:{
                        color:'#64748b',
                        callback:compactNumber,
                        font:{family:getComputedStyle(document.body).fontFamily,size:11}
                    },
                    grid:{
                        color:'rgba(148,163,184,.18)'
                    }
                },
                x:{
                    ticks:{
                        color:'#52637d',
                        autoSkip:false,
                        maxRotation:42,
                        minRotation:42,
                        padding:6,
                        font:{
                            family:getComputedStyle(document.body).fontFamily,
                            size:10,
                            weight:'500',
                            lineHeight:1.15
                        }
                    },
                    grid:{
                        display:false
                    }
                }
            }
        }
    }
);

const cbkKategoriChart =
new Chart(
    document.getElementById('cbkKategoriChart'),
{
    type: 'bar',

    data:
    {
        labels: cbkKategoriItems.map(item => item.label),

        datasets:
        [{
            label: 'Jumlah',

            data: cbkKategoriItems.map(item => item.value),

            backgroundColor:
            [
                '#0F4C81',
                '#1D70B8',
                '#4F9CF9',
                '#8EC5FF',
                '#D6E9FF',
                '#0F4C81',
                '#1D70B8',
                '#4F9CF9',
                '#8EC5FF',
                '#D6E9FF',
                '#0F4C81'
            ],

            borderRadius: 8,
            borderSkipped: false
        }]
    },

    options:
    {
        responsive: true,
        maintainAspectRatio: false,

        plugins:{
            legend:{
                display: false
            },

            tooltip:{
                callbacks:{
                    label:
                    function(context)
                    {
                        return context.raw + ' Ha';
                    }
                }
            }
        },

        scales:{
            y:{
                beginAtZero: true,

                ticks:{
                    color: '#64748b'
                },

                grid:{
                    color: 'rgba(148,163,184,.15)'
                }
            },

            x:{
                ticks:{
                    color: '#64748b',
                    maxRotation: 30,
                    minRotation: 30
                },

                grid:{
                    display: false
                }
            }
        }
    }
});

new Chart(
    document.getElementById('hartaTidakAlihChart'),
    {
        type: 'bar',

        data:
        {
            labels: hartaChartItems.map(item => item.label),

            datasets:
            [{
                label: 'Jumlah Harta',

                data: hartaChartItems.map(item => item.value),

                backgroundColor:
                [
                    '#A8C0C8',
                    '#B9E37D',
                    '#C483A5',
                    '#C95353',
                    '#F1A6E7'
                ],

                borderRadius: 8,
                borderSkipped: false
            }]
        },

        options:
        {
            responsive: true,
            maintainAspectRatio: false,

            plugins:
            {
                legend:
                {
                    display: false
                }
            },

            scales:
            {
                y:
                {
                    beginAtZero: true,

                    ticks:
                    {
                        color: '#64748b'
                    },

                    grid:
                    {
                        color: 'rgba(148,163,184,.15)'
                    }
                },

                x:
                {
                    ticks:
                    {
                        color: '#64748b'
                    },

                    grid:
                    {
                        display: false
                    }
                }
            }
        }
    }
);

new Chart(
    document.getElementById('zonGunaTanah'),
    {
        type: 'bar',

        data:{
            labels: zoningItems.map(item => item.label),

            datasets:[
                {
                    label: 'Keluasan (Ha)',

                    data: zoningItems.map(item => item.value),

                    backgroundColor: '#0C4F81',
                    borderRadius: 8
                }
            ]
        },

        options:{
            responsive: true,
            maintainAspectRatio: false,

            plugins:{
                legend:{
                    display: false
                }
            }
        }
    }
);

new Chart(
    document.getElementById('gunaTanahSemasa'),
    {
        type:'bar',

        data:{
            labels: semasaItems.map(item => item.label),

            datasets:[
                {
                    label: 'Keluasan (Ha)',

                    data: semasaItems.map(item => item.value),

                    backgroundColor: '#1D70B8',
                    borderRadius: 8
                }
            ]
        },

        options:{
            responsive: true,
            maintainAspectRatio: false,

            plugins:{
                legend:{
                    display: false
                }
            }
        }
    }
);

new Chart(
    document.getElementById('sewaanMukim'),
    {
        type:'bar',

        data:{
            labels: [],

            datasets:[
                {
                    label:'Jumlah Premis',
                    data: [],

                    backgroundColor:'#0F4C81',
                    borderRadius:8
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,
            indexAxis:'y',

            plugins:{
                legend:{
                    display:false
                },
                tooltip: fullLabelTooltip
            },
            scales: horizontalBarScales(18)
        }
    }
);

new Chart(
    document.getElementById('perniagaanMukim'),
    {
        type:'bar',

        data:{
            labels: premisPerniagaanMukimItems.map(item => item.label),

            datasets:[
                {
                    label:'Jumlah Premis',
                    data: premisPerniagaanMukimItems.map(item => item.value),

                    backgroundColor:'#1D70B8',
                    borderRadius:8
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,
            indexAxis:'y',

            plugins:{
                legend:{
                    display:false
                },
                tooltip: fullLabelTooltip
            },
            scales: horizontalBarScales(18)
        }
    }
);

new Chart(
    document.getElementById('taksiranMukim'),
    {
        type: 'line',

        data:{
            labels: premisTaksiranMukimItems.map(item => item.label),

            datasets:[
                {
                    label: 'Jumlah Premis',
                    data: premisTaksiranMukimItems.map(item => item.value),  

                    borderColor: '#4F9CF9',
                    backgroundColor: 'rgba(79,156,249,.16)',
                    borderWidth: 3,
                    tension: .35,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }
            ]
        },

        options:{
            responsive: true,
            maintainAspectRatio: false,

            plugins:{
                legend:{
                    display: false
                },
                tooltip: fullLabelTooltip
            },
            scales: neatBarScales(12)
        }
    }
);

new Chart(
    document.getElementById('bayaranTaksiran'),
    {
        type: 'doughnut',

        data:{
            labels: statusTaksiranItems.map(item => item.label),

            datasets:[
                {
                    data: statusTaksiranItems.map(item => item.value),

                    backgroundColor:[
                        '#0F4C81',
                        '#1D70B8',
                        '#4F9CF9',
                        '#8EC5FF'
                    ]
                }
            ]
        },

        options:{
            responsive: true,
            maintainAspectRatio: false,

            plugins:{
                legend:{
                    position: 'bottom'
                }
            }
        }
    }
);

new Chart(
    document.getElementById('bayaranSewaan'),
    {
        type:'doughnut',

        data:{
            labels:[],

            datasets:[
                {
                    data:[],

                    backgroundColor:[
                        '#0F4C81',
                        '#1D70B8',
                        '#4F9CF9',
                        '#8EC5FF'
                    ]
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            plugins:{
                legend:{
                    position:'bottom'
                }
            }
        }
    }
);

new Chart(
    document.getElementById('bayaranLesen'),
    {
        type: 'doughnut',

        data:{
            labels:[],

            datasets:[
                {
                    data:[],

                    backgroundColor:[
                        '#0F4C81',
                        '#1D70B8',
                        '#4F9CF9',
                        '#8EC5FF'
                    ]
                }
            ]
        },

        options:{
            responsive: true,
            maintainAspectRatio: false,

            plugins:{
                legend:{
                    position: 'bottom'
                }
            }
        }
    }
);

new Chart(
    document.getElementById('epbtData'),
    {
        type:'bar',

        data:{
            labels: epbtSummaryLabels,

            datasets:[
                {
                    label: 'Jumlah',
                    data: epbtSummaryValues,

                    backgroundColor:[
                        '#0F4C81',
                        '#1D70B8',
                        '#4F9CF9',
                        '#8EC5FF',
                        '#D6E9FF',
                        '#7DB7FF'
                    ],
                    borderRadius: 8
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,
            indexAxis: 'y',

            plugins:{
                legend:{
                    display: false
                },
                tooltip: fullLabelTooltip
            },
            scales: horizontalBarScales(18)
        }
    }
);

new Chart(
    document.getElementById('epbtBangsa'),
    {
        type:'pie',

        data:{
            labels: epbtBangsaItems.map(item => item.label),

            datasets:[
                {
                    data: epbtBangsaItems.map(item => item.value),

                    backgroundColor:[
                        '#0F4C81',
                        '#1D70B8',
                        '#4F9CF9',
                        '#8EC5FF',
                        '#D6E9FF',
                        '#7DB7FF',
                        '#5B9CFF'
                    ]
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            plugins:{
                legend:{
                    position:'bottom'
                }
            }
        }
    }
);

new Chart(
    document.getElementById('epbtKategori'),
    {
        type:'bar',

        data:{
            labels: epbtKategoriItems.map(item => item.label),

            datasets:[
                {
                    label:'Jumlah Lesen',
                    data: epbtKategoriItems.map(item => item.value),

                    backgroundColor:'#0F4C81',
                    borderRadius:8
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            plugins:{
                legend:{
                    display:false
                },
                tooltip: fullLabelTooltip
            },
            scales: neatBarScales(18)
        }
    }
);

new Chart(
    document.getElementById('epbtKutipan'),
    {
        type:'line',

        data:{
            labels: epbtPrestasiItems.map(item => item.label),

            datasets:[
                {
                    label:'Kutipan (RM)',
                    data: epbtPrestasiItems.map(item => item.kutipan),

                    borderColor:'#0F4C81',
                    backgroundColor:'#0F4C81',
                    tension:0.3
                },
                {
                    label:'Billing (RM)',
                    data: epbtPrestasiItems.map(item => item.billing),

                    borderColor:'#1D70B8',
                    backgroundColor:'#1D70B8',
                    tension:0.3
                },
                {
                    label:'Jurnal (RM)',
                    data: epbtPrestasiItems.map(item => item.jurnal),

                    borderColor:'#4F9CF9',
                    backgroundColor:'#4F9CF9',
                    tension:0.3
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            plugins:{
                legend:{
                    display: true,
                    position: 'top'
                }
            }
        }
    }
);

new Chart(
    document.getElementById('epbtBill'),
    {
        type:'line',

        data:{
            labels: epbtTaksiranItems.map(item => item.label),

            datasets:[
                {
                    label:'Billing Semasa',
                    data: epbtTaksiranItems.map(item => item.billing),

                    borderColor:'#0F4C81',
                    backgroundColor:'#0F4C81',
                    borderWidth:3,
                    tension:0.4,
                    fill:false,
                    pointRadius:5,
                    pointHoverRadius:7
                },
                {
                    label:'Bayaran Semasa',
                    data: epbtTaksiranItems.map(item => item.bayaran),

                    borderColor:'#1D70B8',
                    backgroundColor:'#1D70B8',
                    borderWidth:3,
                    tension:0.4,
                    fill:false,
                    pointRadius:5,
                    pointHoverRadius:7
                },
                {
                    label:'Billing Tunggakan',
                    data: epbtTaksiranItems.map(item => item.billingTunggakan),

                    borderColor:'#4F9CF9',
                    backgroundColor:'#4F9CF9',
                    borderWidth:3,
                    tension:0.4,
                    fill:false,
                    pointRadius:5,
                    pointHoverRadius:7
                },
                {
                    label:'Bayaran Tunggakan',
                    data: epbtTaksiranItems.map(item => item.bayaranTunggakan),

                    borderColor:'#8EC5FF',
                    backgroundColor:'#8EC5FF',
                    borderWidth:3,
                    tension:0.4,
                    fill:false,
                    pointRadius:5,
                    pointHoverRadius:7
                },
                {
                    label:'Lebihan',
                    data: epbtTaksiranItems.map(item => item.lebihan),

                    borderColor:'#D6E9FF',
                    backgroundColor:'#D6E9FF',
                    borderWidth:3,
                    tension:0.4,
                    fill:false,
                    pointRadius:5,
                    pointHoverRadius:7
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            plugins:{
                legend:{
                    display:true,
                    position:'top'
                }
            },

            scales:{
                y:{
                    beginAtZero:true
                }
            }
        }
    }
);

new Chart(
    document.getElementById('epbtSewaan'),
    {
        type:'line',

        data:{
            labels: epbtSewaanItems.map(item => item.label),

            datasets:[
                {
                    label:'Billing Semasa (RM)',
                    data: epbtSewaanItems.map(item => item.billing),

                    borderColor:'#0F4C81',
                    backgroundColor:'#0F4C81',
                    borderWidth:3,
                    tension:0.4,
                    fill:false,
                    pointRadius:5,
                    pointHoverRadius:7
                },
                {
                    label:'Bayaran Semasa (RM)',
                    data: epbtSewaanItems.map(item => item.bayaran),

                    borderColor:'#1D70B8',
                    backgroundColor:'#1D70B8',
                    borderWidth:3,
                    tension:0.4,
                    fill:false,
                    pointRadius:5,
                    pointHoverRadius:7
                },
                {
                    label:'Billing Tunggakan (RM)',
                    data: epbtSewaanItems.map(item => item.tunggakan),

                    borderColor:'#4F9CF9',
                    backgroundColor:'#4F9CF9',
                    borderWidth:3,
                    tension:0.4,
                    fill:false,
                    pointRadius:5,
                    pointHoverRadius:7
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            plugins:{
                legend:{
                    display:true,
                    position:'top'
                }
            },

            scales:{
                y:{
                    beginAtZero:false
                }
            }
        }
    }
);

});

</script>

</body>
</html>
