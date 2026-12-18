<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')

    <title>Papan Pemuka Smart Facility</title>

    @vite([
        'resources/css/app.css',
        'resources/css/dashboard.css',
        'resources/css/facility.css'
    ])

    <link rel="preconnect"
          href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css">

    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css">

    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>

</head>

<body class="min-h-screen bg-slate-50 pt-24">

<!-- <div class="bg-watermark"></div> -->

<!-- NAVBAR -->
<!-- <nav class="glass-nav fixed top-0 left-0 right-0 z-[9999] px-6 py-3">

    <div class="max-w-7xl mx-auto flex items-center justify-between">

        <div class="flex items-center gap-3">

            <img src="{{ asset('images/logo.png') }}"
                 class="h-12 w-auto">

            <div>

                <h1 class="text-sm font-bold">
                    MDBXGIS
                </h1>

                <p class="text-xs text-slate-500">
                    Executive Information System
                </p>

            </div>

        </div>

        <a href="{{ route('dashboard') }}"
           class="text-sm text-[#0F4C81] font-medium">

            ← Papan Pemuka

        </a>

    </div>

</nav> -->
@include('facility.partials.navbar')

<!-- <div class="h-20"></div> -->


    <!-- MAIN CONTENT -->

    <main class="max-w-7xl mx-auto px-6 py-10">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">

            <div>

                <h1 class="text-3xl font-bold text-slate-900">
                    Papan Pemuka Smart Facility
                </h1>

                <p class="text-slate-500 mt-2">
                    Gambaran Keseluruhan Pengurusan Fasiliti
                </p>

            </div>

        </div>

        <!-- KPI -->

        @include('facility.partials.kpi-cards')

        <!-- MAP + SUMMARY -->

        <div class="grid grid-cols-1 xl:grid-cols-10 gap-6 mt-6">

            <div class="xl:col-span-7">

                @include('facility.partials.map')

            </div>

            <div class="xl:col-span-3">

                @include('facility.partials.summary')

            </div>

        </div>

        <!-- CHARTS -->

        <div class="mt-6">

            @include('facility.partials.charts')

        </div>

    </main>

    <script>
        const facilityData = @json($data ?? []);

        const publicLocation = @json($publicLocation ?? []);

        const dashboardPapanTanda = @json($papanTanda ?? []);

        const dashboardHarta = @json($harta ?? []);

        const dashboardSewaan = @json($sewaan ?? []);

        const dashboardGisConfig = @json($gisConfig ?? []);

        console.log('Facility Dashboard', facilityData);

        console.log('Public Location', publicLocation);

    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    function createFacilityPieChart(canvasId) {

        const canvas = document.getElementById(canvasId);

        const chartItems = window.facilityAnalyticsPieCharts?.[canvasId] ?? [];

        if (!canvas || !chartItems.length) {
            return;
        }

        const labels = chartItems.map(item => item.label);

        const values = chartItems.map(item => Number(item.total));

        const colors = chartItems.map(item => item.color);

        const total = values.reduce((sum, value) => sum + value, 0) || 1;

        new Chart(
            canvas,
            {
                type: 'pie',
                data: {
                    labels,
                    datasets: [
                        {
                            data: values,
                            backgroundColor: colors,
                            borderColor: '#ffffff',
                            borderWidth: 2,
                            hoverOffset: 8
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: 4
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleColor: '#ffffff',
                            bodyColor: '#e2e8f0',
                            borderColor: 'rgba(255,255,255,.12)',
                            borderWidth: 1,
                            padding: 12,
                            displayColors: true,
                            callbacks: {
                                title: function () {
                                    return '';
                                },
                                label: function (context) {
                                    const value = Number(context.raw ?? 0);
                                    const percent = ((value / total) * 100).toFixed(1);

                                    return `${context.label} ${percent}% (${value.toLocaleString()})`;
                                }
                            }
                        }
                    }
                }
            }
        );
    }

    createFacilityPieChart('lampuPieChart');
    createFacilityPieChart('tanahPieChart');
    createFacilityPieChart('papanPieChart');
    createFacilityPieChart('parkingPieChart');

    // Harta
    const hartaCanvas = document.getElementById('hartaChart');

    const hartaChart = window.facilityHartaChart ?? { labels: [], data: [] };

    if (hartaCanvas && hartaChart.labels.length > 0) {
        new Chart(
            hartaCanvas,
            {
                type:'line',

                data:{
                    labels:hartaChart.labels,

                    datasets:[
                        {
                            label:'Jumlah Harta',

                            data:hartaChart.data,

                            borderColor:'#0F4C81',
                            backgroundColor:'rgba(15,76,129,0.15)',
                            fill:true,
                            tension:0.4,
                            pointRadius:6,
                            pointHoverRadius:8,
                            pointBackgroundColor:'#0F4C81',
                            borderWidth:3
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
                        tooltip:{
                            callbacks:{
                                label:function(context){
                                    return Number(context.raw ?? 0).toLocaleString();
                                }
                            }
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
    } else if (hartaCanvas) {
        hartaCanvas.parentElement.innerHTML = `
            <div class="h-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 flex items-center justify-center text-sm font-medium text-slate-500">
                Tiada data harta daripada API
            </div>
        `;
    }

});
</script>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
@include('partials.leaflet-wms-helpers')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const facilityMap = L.map(
        'facilityMap',
        {
            zoomControl: false
        }
    ).setView(
        [4.47, 101.04],
        12
    );

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution: '© OpenStreetMap'
        }
    ).addTo(facilityMap);

    console.log(L);
    console.log(L.markerClusterGroup);

    // const markers = L.markerClusterGroup();
    const markers = L.markerClusterGroup({

        disableClusteringAtZoom: 18,
        spiderfyOnMaxZoom: true,
        showCoverageOnHover: false,
        maxClusterRadius: 50
    });

    // console.log(markers.length);

    function mapIcon(url, size = 24) {
        return L.icon({
            iconUrl: url,
            iconSize: [size, size],
            iconAnchor: [size / 2, size],
            popupAnchor: [0, -size]
        });
    }

    function swatchIcon(color) {
        return L.divIcon({
            className: '',
            html: `<span style="display:block;width:18px;height:18px;border-radius:4px;background:${color};border:2px solid #fff;box-shadow:0 4px 10px rgba(15,23,42,.22)"></span>`,
            iconSize: [18, 18],
            iconAnchor: [9, 9]
        });
    }

    function itemText(item, keys, fallback = '-') {
        for (const key of keys) {
            if (item?.[key] !== undefined && item[key] !== null && item[key] !== '') {
                return item[key];
            }
        }

        return fallback;
    }

    function itemCoordinate(item, keys) {
        return parseFloat(itemText(item, keys, NaN));
    }

    const icons = {
        lampuLysaght: mapIcon(@json(\App\Support\MapAssets::map('lampu_jalan.png')), 24),
        lampuKonkrit: mapIcon(@json(\App\Support\MapAssets::map('street_light.png')), 24),
        parking: mapIcon(@json(\App\Support\MapAssets::map('parking.png')), 24),
        papanAmaran: mapIcon(@json(\App\Support\MapAssets::map('pt-amaran.png')), 24),
        papanArah: mapIcon(@json(\App\Support\MapAssets::map('pt-arah.png')), 24),
        papanJalan: mapIcon(@json(\App\Support\MapAssets::map('pt-jalan.png')), 24),
        papanTaman: mapIcon(@json(\App\Support\MapAssets::map('pt-taman.png')), 24),
        harta: mapIcon(@json(\App\Support\MapAssets::map('harta.png')), 24),
        sewaan: mapIcon(@json(\App\Support\MapAssets::map('sewaan.png')), 24),
        padang: swatchIcon('#20d728'),
        warta: swatchIcon('#cbeeff'),
        tidakWarta: swatchIcon('#ffd77a')
    };

    const geoserverUrl = dashboardGisConfig.geoserverURL || 'http://175.139.242.50:8090/geoserver/MDBG/wms';

    const wmsOptions = {
        format: 'image/png',
        transparent: true,
        version: '1.1.1'
    };

    L.tileLayer.wms(geoserverUrl, {
        ...wmsOptions,
        layers: 'MDBG:tanah_lapang_shp',
        opacity: .75
    }).addTo(facilityMap);

    L.tileLayer.wms(geoserverUrl, {
        ...wmsOptions,
        layers: 'MDBG:tanah_lapang_shp',
        cql_filter: "aktiviti ILIKE '%padang%' OR aktiviti2 ILIKE '%padang%'",
        opacity: .9
    }).addTo(facilityMap);

    const papanTandaData = @json($papanTanda ?? []);
    const papanTandaList = Array.isArray(papanTandaData.papan_tanda_list) ? papanTandaData.papan_tanda_list : [];
    console.log(
        'Papan Tanda Count:',
        papanTandaList.length
    );

    papanTandaList.forEach(item => {
        if(!item.latitude || !item.longitude)
            return;

        const jenisPapan = itemText(item, ['jenis_papan_tanda', 'jenis', 'kategori'], '').toString().toLowerCase();

        const papanIcon = jenisPapan.includes('arah')
            ? icons.papanArah
            : jenisPapan.includes('jalan')
                ? icons.papanJalan
                : jenisPapan.includes('taman')
                    ? icons.papanTaman
                    : icons.papanAmaran;

        markers.addLayer(
            L.marker(
                [
                    parseFloat(item.latitude),
                    parseFloat(item.longitude)
                ],
                {
                    icon: papanIcon
                }
            )
            .bindPopup(`
                 <b>${itemText(item, ['nama_jalan', 'nam_jln', 'nama'])}</b><br>
                Jenis: ${itemText(item, ['jenis_papan_tanda', 'jenis', 'kategori'])}
            `)
        );
    });

    const facilityMerge = Array.isArray(facilityData.facilityMerge) ? facilityData.facilityMerge : [];

    console.log(
        'Jumlah Data Fasiliti:',
        facilityMerge.length
    );

    facilityMerge.forEach(item => {

        const lat = itemCoordinate(item, ['lat', 'ILLAT', 'latitude']);
        const lng = itemCoordinate(item, ['long', 'ILLON', 'longitude']);

        // Filter coordinate pelik
        if (
            isNaN(lat) ||
            isNaN(lng) ||
            lat < 4 ||
            lat > 5 ||
            lng < 100 ||
            lng > 102
        )
        {
            return;
        }

        const jenisLampu = itemText(item, ['jns_lampu', 'JNS_LAMPU', 'jenis_lampu'], '').toString().toLowerCase();

        const marker = L.marker([lat, lng],
            {
                icon: jenisLampu.includes('konkrit') ? icons.lampuKonkrit : icons.lampuLysaght
            }
        );

        marker.bindPopup(`
            <div style="min-width:220px">

                <h3 style="
                    font-weight:bold;
                    font-size:16px;
                    margin-bottom:8px;
                ">
                    ${item.NAM_JLN ?? '-'}
                </h3>

                <table style="width:100%">
                    <tr>
                        <td><strong>Jenis</strong></td>
                        <td>${itemText(item, ['jns_lampu', 'JNS_LAMPU', 'jenis_lampu'])}</td>
                    </tr>

                    <tr>
                        <td><strong>Taman</strong></td>
                        <td>${item.NAM_TMN ?? '-'}</td>
                    </tr>

                    <tr>
                        <td><strong>PIC</strong></td>
                        <td>${item.PIC ?? '-'}</td>
                    </tr>

                    <tr>
                        <td><strong>Daerah</strong></td>
                        <td>${item.DAERAH ?? '-'}</td>
                    </tr>
                </table>

            </div>
        `);

        markers.addLayer(marker);

    });

    // Parking
    const parkingList = Array.isArray(publicLocation.parking) ? publicLocation.parking : [];

    parkingList.forEach(item => {
        const lat = parseFloat(item.latitude);
        const lng = parseFloat(item.longitude);

        if (
            isNaN(lat) || 
            isNaN(lng)
        )
        {
            return;
        }

        const marker = L.marker(
            [lat, lng],
            {
                icon: icons.parking
            }
        );

        marker.bindPopup(`
            <div style="min-width:220px">
            
                <h3 style="
                    font-weight: bold;
                    font-size: 16px;
                    margin-bottom: 8px;
                ">
                    ${item.nam_jln ?? '-'}
                </h3>
                
                <table style="width:100%">
                    <tr>
                        <td><strong>Kategori</strong></td>
                        <td>${item.category ?? '-'}</td>
                    </tr>
                    
                    <tr>
                        <td><strong>Taman</strong></td>
                        <td>${item.nam_tmn ?? '-'}</td>
                    </tr>
                    
                    <tr>
                        <td><strong>Daerah</strong></td>
                        <td>${item.daerah ?? '-'}</td>
                    </tr>
                </table>
                
            </div>
        `);
        
        markers.addLayer(marker);
    });

    const hartaList = Array.isArray(dashboardHarta.Harta) ? dashboardHarta.Harta : [];

    hartaList.forEach(item => {
        const lat = itemCoordinate(item, ['latitude', 'lat', 'LAT', 'ILLAT']);
        const lng = itemCoordinate(item, ['longitude', 'lng', 'long', 'LNG', 'ILLON']);

        if (isNaN(lat) || isNaN(lng)) {
            return;
        }

        markers.addLayer(
            L.marker([lat, lng], { icon: icons.harta })
                .bindPopup(`
                    <b>${itemText(item, ['NO_AKAUN', 'no_akaun', 'nama', 'alamat'], 'Harta')}</b><br>
                    Lokasi: ${itemText(item, ['NAM_TMN', 'nam_tmn', 'NAM_MUKIM', 'mukim', 'lokasi'])}
                `)
        );
    });

    const sewaanList = Array.isArray(dashboardSewaan.list_sewaan)
        ? dashboardSewaan.list_sewaan
        : (Array.isArray(dashboardSewaan.data) ? dashboardSewaan.data : []);

    sewaanList.forEach(item => {
        const lat = itemCoordinate(item, ['latitude', 'lat', 'LAT']);
        const lng = itemCoordinate(item, ['longitude', 'lng', 'long', 'LNG']);

        if (isNaN(lat) || isNaN(lng)) {
            return;
        }

        markers.addLayer(
            L.marker([lat, lng], { icon: icons.sewaan })
                .bindPopup(`
                    <b>${itemText(item, ['nama', 'no_akaun', 'alamat'], 'Sewaan')}</b><br>
                    Status: ${itemText(item, ['status', 'STATUS', 'jenis'])}
                `)
        );
    });

    console.log(
        'Valid Marker:',
        markers.getLayers().length
    );

    facilityMap.addLayer(markers);

    console.log(
        'Cluster Added:', 
        markers.getLayers().length
    );

    console.log(publicLocation.parking[0]);

    // Untuk sementara lock dekat Batu Gajah
    facilityMap.setView(
        [4.47, 101.04],
        12
    );

});

</script>

<script>
lucide.createIcons();
</script>

<script>

function toggleFacilityLegend()
{
    const legend = document.getElementById('facilityLegend');
    const toggle = document.getElementById('facilityLegendToggle');

    legend.classList.toggle('hidden');

    const isLegendHidden = legend.classList.contains('hidden');

    toggle.classList.toggle('hidden', !isLegendHidden);
    toggle.style.display = isLegendHidden ? 'grid' : 'none';
}

</script>

</body>

</html>
