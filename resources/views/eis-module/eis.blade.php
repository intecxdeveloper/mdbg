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

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap"
          rel="stylesheet">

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

    <div class="grid grid-cols-12 gap-6">

        <!-- MAP -->

        <!-- <div class="col-span-12 lg:col-span-8"> -->
        <div class="col-span-12 gap-6">


            <div class="eis-card">

                <h3 class="section-title">
                    GIS Overview
                </h3>

                <div id="map">

                    MAP COMING SOON

                </div>

            </div>

        </div>

       <!-- SUMMARY  -->

        <!-- <div class="col-span-12 lg:col-span-4">

            <div class="eis-card">

                <h3 class="section-title">
                    Ringkasan
                </h3>

                <div class="space-y-4 mt-4">

                    <div>
                        Taksiran
                    </div>

                    <div>
                        Sewaan
                    </div>

                    <div>
                        Lesen
                    </div>

                    <div>
                        Aset
                    </div>

                </div>

            </div>

        </div> -->
    </div>

        <!-- ANALYTICS
    
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">

            <div class="eis-card">

                <h3 class="section-title">
                    Analisis Harta
                </h3>

                <canvas id="propertyChart"></canvas>
            
            </div>

            <div class="eis-card">

                <h3 class="section-title">
                    Revenue Analysis
                </h3>

                <canvas id="revenueChart"></canvas>
            
            </div>

            <div class="eis-card">

                <h3 class="section-title">
                    License Analysis
                </h3>

                <canvas id="licenseChart"></canvas>
            
            </div>

            <div class="eis-card">

                <h3 class="section-title">
                    Asset Analysis
                </h3>

                <canvas id="assetChart"></canvas>
            
            </div>

            <div class="eis-card lg:col-span-2">

                <h3 class="section-title">
                    Analisis Guna Tanah
                </h3>

                <canvas id="landUseChart"></canvas>
            </div>
        
        </div> -->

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

                        <canvas id="lampuChart"></canvas>

                    </div>

                </div>

                <!-- Parking -->
                <div class="lg:col-span-6">

                    <div class="eis-card">

                        <h3 class="section-title">
                            Parking Mengikut Taman
                        </h3>

                        <canvas id="parkingChart"></canvas>

                    </div>

                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">

                <!-- Jalan Marris -->
                <div class="eis-card">

                    <h3 class="section-title">
                        Jalan Marris
                    </h3>

                    <canvas id="marrisChart"></canvas>

                </div>

                <!-- Tanah Lapang -->
                <div class="eis-card">

                    <h3 class="section-title">
                        Tanah Lapang
                    </h3>

                    <canvas id="tanahLapangChart"></canvas>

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

                    <canvas id="premisSewaanKategori"></canvas>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">
                        Premis Perniagaan Mengikut Kategori
                    </h3>

                    <canvas id="premisPerniagaanKategori"></canvas>

                </div>

            </div>

            <div class="mt-6">

                <div class="eis-card">

                    <h3 class="section-title">
                        Premis Taksiran Mengikut Kategori
                    </h3>

                    <canvas id="premisTaksiranKategori"></canvas>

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

                    <canvas id="zonGunaTanah"></canvas>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">
                        Guna Tanah Semasa
                    </h3>

                    <canvas id="gunaTanahSemasa"></canvas>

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

                    <canvas id="sewaanMukim"></canvas>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">
                        Premis Perniagaan Mengikut Mukim
                    </h3>

                    <canvas id="perniagaanMukim"></canvas>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">
                        Premis Taksiran Mengikut Musim
                    </h3>

                    <canvas id="taksiranMukim"></canvas>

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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="eis-card">

                    <h3 class="section-title">
                        Bayaran Cukai Taksiran
                    </h3>

                    <canvas id="bayaranTaksiran"></canvas>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">
                        Bayaran Sewaan
                    </h3>

                    <canvas id="bayaranSewaan"></canvas>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">
                        Bayaran Lesen
                    </h3>

                    <canvas id="bayaranLesen"></canvas>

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
                    <canvas id="epbtData"></canvas>

                </div>

                <div class="eis-card">

                    <h3 class="section-title">Pelesenan Mengikut Bangsa</h3>
                    <canvas id="epbtBangsa"></canvas>

                </div>

                <div class="eis-card lg:col-span-2">

                    <h3 class="section-title">Kategori Pelesenan</h3>
                    <canvas id="epbtKategori"></canvas>

                </div>

                <div class="eis-card lg:col-span-2">

                    <h3 class="section-title">Prestasi Kutipan Lesen</h3>
                    <canvas id="epbtKutipan"></canvas>

                </div>

                <div class="eis-card lg:col-span-2">

                    <h3 class="section-title">Transaksi Bil & Kutipan</h3>
                    <canvas id="epbtBill"></canvas>

                </div>

                <div class="eis-card lg:col-span-2">

                    <h3 class="section-title">Tunggakan Sewaan</h3>
                    <canvas id="epbtSewaan"></canvas>
                    
                </div>

            </div>
            
         </section>

    </div>

</main>

<script>
lucide.createIcons();
</script>

<script>

const map = L.map('map').setView(
    [4.51000,101.14000],
    13
);

L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
    attribution:'© OpenStreetMap'
}).addTo(map);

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

// for(let i = 0; i < 200; i++)
// {
//     const lat = 4.51 + ((Math.random() - 0.5) * 0.30);

//     const lng = 101.14 + ((Math.random() - 0.5) * 0.30);
    
//     markers.addLayer(
//         L.marker([lat,lng])
//     );
// }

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

// new Chart(
//     document.getElementById('propertyChart'),
//     {
//         type:'doughnut',

//         data:{
//             labels:[
//                 'Premis Taksiran',
//                 'Premis Pelesenan',
//                 'Facility',
//                 'Drone'
//             ],

//             datasets:[
//                 {
//                     data:[
//                         37793,
//                         2948,
//                         12154,
//                         0
//                     ],

//                     backgroundColor:[
//                         '#0F4C81',
//                         '#3B82F6',
//                         '#93C5FD'
//                     ]
//                 }
//             ]
//         }
//     }
// );

// new Chart(
//     document.getElementById('revenueChart'),
//     {
//         type:'bar',

//         data:{
//             labels:[
//                 'Bil',
//                 'Resit',
//                 'Jurnal',
//                 'Tertunggak'
//             ],

//             datasets:[
//                 {
//                     label:'Revenue',

//                     data:[
//                         12,
//                         19,
//                         15,
//                         22,
//                         28
//                     ],

//                     backgroundColor:'#0F4C81'
//                 }
//             ]
//         }
//     }
// );

// new Chart(
//     document.getElementById('licenseChart'),
//     {
//         type:'doughnut',

//         data:{
//             labels:[
//                 'Aktif',
//                 'Tamat',
//                 'Digantung'
//             ],

//             datasets:[
//                 {
//                     data:[
//                         70,
//                         20,
//                         10
//                     ],

//                     backgroundColor:[
//                         '#22C55E',
//                         '#F59E0B',
//                         '#EF4444'
//                     ]
//                 }
//             ]
//         }
//     }
// );

// new Chart(
//     document.getElementById('assetChart'),
//     {
//         type:'bar',

//         data:{
//             labels:[
//                 'Road',
//                 'Building',
//                 'Taman',
//                 'Lamp'
//             ],

//             datasets:[
//                 {
//                     label:'Asset',

//                     data:[
//                         '300',
//                         '150',
//                         '80',
//                         '450'
//                     ],

//                     backgroundColor:'#0F4C81'
//                 }
//             ]
//         }
//     }
// );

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

</script>

</body>
</html>