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

    <link rel="preconnect" href="https://fonts.googleapis.com">
<script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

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

    $premisTaksiran = 37793;
    $premisPelesenan = 2948;
    $facilityAmount = 12154;
    $droneAmount = 0;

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

                    <div class="eis-card">

                        <h3 class="section-title">
                            Papan Tanda
                        </h3>

                        <div class="h-44">
                            <canvas id="ppnTandaChart"></canvas>
                        </div>
                        
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center">
                                <span class="w-3 h-3 rounded-full bg-[#0F4C81] mr-2"></span>
                                <span>Amaran</span>
                            </div>
                                <span>1,540</span>
                        </div>

                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center">
                                <span class="w-3 h-3 rounded-full bg-[#5B9CF0] mr-2"></span>
                                <span>Jalan</span>
                            </div>
                                <span>1,619</span>
                        </div>

                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center">
                                <span class="w-3 h-3 rounded-full bg-[#2E73D6] mr-2"></span>
                                <span>Arah</span>
                            </div>
                                <span>106</span>
                        </div>

                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center">
                                <span class="w-3 h-3 rounded-full bg-[#A9D0FF] mr-2"></span>
                                <span>Taman</span>
                            </div>
                                <span>64</span>
                        </div>

                            
                    </div>

                </div>

                <!-- Lampu -->
                <div class="lg:col-span-3">

                    <div class="eis-card">

                        <h3 class="section-title">
                            Lampu
                        </h3>

                        <div class="relative h-[240px]">
                            <canvas id="lampuChart"></canvas>
                        </div>

                    </div>

                </div>

                <!-- Parking -->
                <div class="lg:col-span-6">

                    <div class="eis-card">

                        <h3 class="section-title">
                            Parking Mengikut Taman
                        </h3>

                        <div class="relative h-[260px]">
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

                    <div class="relative h-[260px]">
                        <canvas id="marrisChart"></canvas>
                    </div>

                </div>

                <!-- Tanah Lapang -->
                <div class="eis-card">

                    <h3 class="section-title">
                        Tanah Lapang
                    </h3>

                    <div class="relative h-[260px]">
                        <canvas id="tanahLapangChart"></canvas>
                    </div>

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

            <div class="grid gird-cols-1 lg:grid-cols-2 gap-6">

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

                    <div class="relative h-[280px]">
                        <canvas id="premisPerniagaanKategori"></canvas>
                    </div>

                </div>

            </div>

            <div class="mt-6">

                <div class="eis-card">

                    <h3 class="section-title">
                        Premis Taksiran Mengikut Kategori
                    </h3>

                    <div class="relative h-[300px]">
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="eis-card">

                    <h3 class="section-title">
                        Premis Sewaan Mengikut Mukim
                    </h3>

                    <div class="relative h-[260px]">
                        <canvas id="sewaanMukim"></canvas>
                    </div>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">
                        Jumlah Premis Perniagaan Mengikut Mukim
                    </h3>

                    <div class="relative h-[260px]">
                        <canvas id="perniagaanMukim"></canvas>
                    </div>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">
                        Jumlah Premis Taksiran Mengikut Mukim
                    </h3>

                    <div class="relative h-[260px]">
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
                    
                    <div class="relative h-[350px]">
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
console.log(eisChartData);
</script>

<script>

const map = L.map('map', {
    zoomControl: false
});

setTimeout(() => {
    map.invalidateSize();
}, 200);

L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
    attribution:'© OpenStreetMap'
}).addTo(map);

map.setView(
    [4.5975, 101.0901],
    10
);

// JRB Layer 
const jrbLayer = L.tileLayer.wms(
    'http://175.139.242.50:8090/geoserver/MDBG/wms',
    {
        layers: 'Jln_marris_JRB',
        format: 'image/png',
        transparent: true,
        version: '1.1.1'
    }
);

jrbLayer.addTo(map);

// PLB Layer
const plbLayer = L.tileLayer.wms(
    'http://175.139.242.50:8090/geoserver/MDBG/wms',
    {
        layers: 'Jln_marris_PLB',
        format: 'image/png',
        transparent: true,
        version: '1.1.1'
    }
);

plbLayer.addTo(map);

const bonggolLayer = L.tileLayer.wms(
    'http://175.139.242.50:8090/geoserver/MDBG/wms',
    {
        layers: 'bonggol',
        format: 'image/png',
        transparent: true,
        version: '1.1.1'
    }
);

const lampuLayer = L.tileLayer.wms(
    'http://175.139.242.50:8090/geoserver/MDBG/wms',
    {
        layers: 'lampu_jalan',
        format: 'image/png',
        transparent: true,
        opacity: '1.1.1'
    }
);

const overlayMaps = {
    "Jalan Marris JRB": jrbLayer,
    "Jalan Marris PLB": plbLayer,
    "Bonggol": bonggolLayer,
    "Lampu Jalan": lampuLayer
};

L.control.layers(null, overlayMaps).addTo(map);

const penilaianIcon = L.icon({
    iconUrl: '/images/map/penilaian.png',
    iconSize:[24,30],
    iconAnchor:[12,36],
    popupAnchor:[0,-36]
});

const pelesenanIcon = L.icon({
    iconUrl: '/images/map/pelesenan.png',
    iconSize:[24,30],
    iconAnchor:[12,36],
    popupAnchor:[0,-36]
});

const sewaanIcon = L.icon({
    iconUrl: '/images/map/sewaan.png',
    iconSize:[24,30],
    iconAnchor:[12,36],
    popupAnchor:[0,-36]
});

const parkingIcon = L.icon({
    iconUrl: '/images/map/parking.png',
    iconSize:[26,26],
    iconAnchor:[12,36],
    popupAnchor:[0,-36]
});

const penilaianCluster = L.markerClusterGroup();
const pelesenanCluster = L.markerClusterGroup();
const sewaanCluster = L.markerClusterGroup();
const parkingCluster = L.markerClusterGroup();

for(let i = 0; i < 50; i++)
{
    const lat =
        4.51 +
        ((Math.random() - 0.5) * 0.30);

    const lng =
        101.14 +
        ((Math.random() - 0.5) * 0.30);

    penilaianCluster.addLayer(
        L.marker(
            [lat,lng],
            {
                icon: penilaianIcon
            }
        )
    );
}

for(let i = 0; i < 40; i++)
{
    const lat =
        4.51 +
        ((Math.random() - 0.5) * 0.30);

    const lng =
        101.14 +
        ((Math.random() - 0.5) * 0.30);

    pelesenanCluster.addLayer(
        L.marker(
            [lat,lng],
            {
                icon: pelesenanIcon
            }
        )
    );
}

for(let i = 0; i < 30; i++)
{
    const lat =
        4.51 +
        ((Math.random() - 0.5) * 0.30);

    const lng =
        101.14 +
        ((Math.random() - 0.5) * 0.30);

    sewaanCluster.addLayer(
        L.marker(
            [lat,lng],
            {
                icon: sewaanIcon
            }
        )
    );
}

for(let i = 0; i < 20; i++)
{
    const lat =
        4.51 +
        ((Math.random() - 0.5) * 0.30);

    const lng =
        101.14 +
        ((Math.random() - 0.5) * 0.30);

    parkingCluster.addLayer(
        L.marker(
            [lat,lng],
            {
                icon: parkingIcon
            }
        )
    );
}


// map.addLayer(markers);
map.addLayer(penilaianCluster);
map.addLayer(pelesenanCluster);
map.addLayer(sewaanCluster);
map.addLayer(parkingCluster);

const chartColor = [
    '#0F4C81',
    '#1D70B8',
    '#4F9CF9',
    '#8EC5FF',
    '#D6E9FF'
];

new Chart(
    document.getElementById('ppnTandaChart'),
    {
        type: 'doughnut',

        data: {
            labels: [
                'Amaran',
                'Arah',
                'Jalan',
                'Taman'
            ],

            datasets: [{
                data: [
                    1540,
                    106,
                    1619,
                    64
                ],

                backgroundColor: [
                    '#0F4C81',
                    '#1D70B8',
                    '#4F9CF9',
                    '#8EC5FF'
                ]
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
            labels:[
                'LED',
                'Solar',
                'High Mast',
                'Dekoratif'
            ],

            datasets: [
                {
                    data: [
                        4200,
                        850,
                        120,
                        300
                    ],

                    backgroundColor: [
                        '#0F4C81',
                        '#1D70B8',
                        '#4F9CF9',
                        '#8EC5FF'
                    ]
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom'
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
            labels:[
                'Taman Meru',
                'Taman Chemor',
                'Bandar Baru',
                'Taman Ria',
                'Taman Impian'
            ],

            datasets:[
                {
                    label:'Jumlah Parking',
                    data:[
                        520,
                        410,
                        330,
                        250,
                        180
                    ],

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
                }
            }
        }
    }
);

new Chart(
    document.getElementById('marrisChart'),
    {
        type:'doughnut',

        data:{
            labels:[
                'Jalan Utama',
                'Jalan Perumahan',
                'Jalan Industri',
                'Jalan Kampung'
            ],

            datasets:[
                {
                    data:[
                        120,
                        340,
                        80,
                        160
                    ],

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
    document.getElementById('tanahLapangChart'),
    {
        type:'pie',

        data:{
            labels:[
                'Aktif',
                'Dalam Penyelenggaraan',
                'Belum Dibangunkan'
            ],

            datasets:[
                {
                    data:[
                        45,
                        20,
                        15
                    ],

                    backgroundColor:[
                        '#0F4C81',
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
    document.getElementById('premisSewaanKategori'),
    {
        type:'bar',

        data:{
            labels:[
                'Gerai',
                'Medan Selera',
                'Kompleks',
                'Kiosk',
                'Pasar'
            ],

            datasets:[
                {
                    label:'Jumlah Premis',
                    data:[
                        320,
                        180,
                        90,
                        150,
                        120
                    ],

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
                }
            }
        }
    }
);

new Chart(
    document.getElementById('premisPerniagaanKategori'),
    {
        type:'bar',

        data:{
            labels:[
                'Sungai Raia',
                'Sungai Terap',
                'Ulu Kinta',
                'Teja',
                'Belanja'
            ],

            datasets:[
                {
                    label:'Jumlah Premis',
                    data:[
                        210,
                        180,
                        320,
                        95,
                        60
                    ],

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
                }
            }
        }
    }
);

new Chart(
    document.getElementById('premisTaksiranKategori'),
    {
        type:'bar',

        data:{
            labels:[
                'Sungai Raia',
                'Sungai Terap',
                'Ulu Kinta',
                'Teja',
                'Belanja'
            ],

            datasets:[
                {
                    label:'Jumlah Premis',
                    data:[
                        420,
                        380,
                        510,
                        170,
                        120
                    ],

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
        labels:
        [
            'Badan Air',
            'Hutan',
            'Industri',
            'Infrastruktur',
            'Institusi',
            'Komersial',
            'Pembangunan\nBercampur',
            'Pengangkutan',
            'Pertanian',
            'Perumahan',
            'Tanah Lapang'
        ],

        datasets:
        [{
            label: 'Jumlah',

            data:
            [
                0.959,
                0.810,
                0.133,
                0.026,
                0.074,
                0.013,
                30.296,
                0.009,
                0.795,
                0,
                0.136
            ],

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
            labels:
            [
                'Sungai Terap',
                'Tanjung Tualang',
                'Sungai Raia',
                'Belanja',
                'Ulu Kinta'
            ],

            datasets:
            [{
                label: 'Jumlah Harta',

                data:
                [
                    20312,
                    2975,
                    4493,
                    7889,
                    2037
                ],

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
            labels:[
                'Perumahan',
                'Komersial',
                'Industri',
                'Institusi',
                'Rekreasi'
            ],

            datasets:[
                {
                    label: 'Keluasan (Ha)',

                    data:[
                        12500,
                        4200,
                        3800,
                        1700,
                        950
                    ],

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
            labels:[
                'Perumahan',
                'Pertanian',
                'Komersial',
                'Industri',
                'Tanah Kosong'
            ],

            datasets:[
                {
                    label: 'Keluasan (Ha)',

                    data:[
                        11800,
                        6200,
                        3900,
                        2100,
                        1400
                    ],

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
            labels:[
                'Sungai Raia',
                'Sungai Terap',
                'Ulu Kinta',
                'Teja',
                'Belanja'
            ],

            datasets:[
                {
                    label:'Jumlah Premis',
                    data:[
                        210,
                        180,
                        320,
                        95,
                        60
                    ],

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
                }
            }
        }
    }
);

new Chart(
    document.getElementById('perniagaanMukim'),
    {
        type:'bar',

        data:{
            labels:[
                'Sungai Raia',
                'Sungai Terap',
                'Ulu Kinta',
                'Teja',
                'Belanja'
            ],

            datasets:[
                {
                    label:'Jumlah Premis',
                    data:[
                        420,
                        380,
                        510,
                        170,
                        120
                    ],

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
                }
            }
        }
    }
);

new Chart(
    document.getElementById('taksiranMukim'),
    {
        type: 'bar',

        data:{
            labels:[
                'Sungai Raia',
                'Sungai Terap',
                'Ulu Kinta',
                'Teja',
                'Belanja'
            ],

            datasets:[
                {
                    label: 'Jumlah Premis',
                    data:[
                        1500,
                        1300,
                        2200,
                        890,
                        670
                    ],  

                    backgroundColor: '#4F9CF9',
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
    document.getElementById('bayaranTaksiran'),
    {
        type: 'doughnut',

        data:{
            labels:[
                'Bil',
                'Resit',
                'Jurnal',
                'Tertunggak'
            ],

            datasets:[
                {
                    data:[
                        120000,
                        95000,
                        15000,
                        30000
                    ],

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
            labels:[
                'Bil',
                'Resit',
                'Jurnal',
                'Tertunggak'
            ],

            datasets:[
                {
                    data:[
                        45000,
                        38000,
                        5000,
                        12000
                    ],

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
            labels:[
                'Bil',
                'Resit',
                'Jurnal',
                'Tertunggak'
            ],

            datasets:[
                {
                    data:[
                        80000,
                        72000,
                        7000,
                        18000
                    ],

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
        type:'doughnut',

        data:{
            labels:[
                'Pelesenan',
                'Taksiran',
                'Sewaan'
            ],

            datasets:[
                {
                    data:[
                        2948,
                        37793,
                        850
                    ],

                    backgroundColor:[
                        '#0F4C81',
                        '#1D70B8',
                        '#4F9CF9'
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
    document.getElementById('epbtBangsa'),
    {
        type:'pie',

        data:{
            labels: eisChartData.epbtBangsa.map(
                item => item.bangsa
            ),

            datasets:[
                {
                    data: eisChartData.epbtBangsa.map(
                        item => Number(item.jumlah)
                    ),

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
            labels:[
                'Makanan',
                'Peruncitan',
                'Perkhidmatan',
                'Industri',
                'Lain-lain'
            ],

            datasets:[
                {
                    label:'Jumlah Lesen',
                    data:[
                        580,
                        420,
                        310,
                        170,
                        95
                    ],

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
                }
            }
        }
    }
);

new Chart(
    document.getElementById('epbtKutipan'),
    {
        type:'line',

        data:{
            labels:[
                'Jan',
                'Feb',
                'Mac',
                'Apr',
                'Mei',
                'Jun'
            ],

            datasets:[
                {
                    label:'Kutipan (RM)',
                    data:[
                        120000,
                        145000,
                        138000,
                        165000,
                        172000,
                        190000
                    ],

                    borderColor:'#0F4C81',
                    backgroundColor:'#0F4C81',
                    tension:0.3
                }
            ]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false
        }
    }
);

new Chart(
    document.getElementById('epbtBill'),
    {
        type:'line',

        data:{
            labels:[
                'Bil',
                'Resit',
                'Jurnal',
                'Tertunggak'
            ],

            datasets:[
                {
                    label:'Jumlah (Bil)',
                    data:[
                        850,
                        720,
                        95,
                        140
                    ],

                    borderColor:'#0F4C81',
                    backgroundColor:'#0F4C81',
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
            labels:[
                '2020',
                '2021',
                '2022',
                '2023',
                '2024'
            ],

            datasets:[
                {
                    label:'Jumlah (RM)',
                    data:[
                        35000,
                        42000,
                        38000,
                        29000,
                        21000
                    ],

                    borderColor:'#0F4C81',
                    backgroundColor:'#0F4C81',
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

</script>

</body>
</html>