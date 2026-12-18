<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')

    <title>Facility GIS</title>

    @vite([
        'resources/css/app.css',
        'resources/css/dashboard.css',
        'resources/css/facility.css'
    ])

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css"/>

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css"/>

</head>

<body class="bg-slate-100">

    <div class="p-6">

        <div class="flex items-center justify-between mb-4">

            <h1 class="text-3xl font-bold">
                Facility GIS
            </h1>

            <a href="{{ route('dashboard') }}"
               class="text-sm font-medium text-slate-600 hover:text-[#0F4C81] transition">
                ← Papan Pemuka Utama
            </a>

        </div>

        <div class="relative bg-white rounded-3xl shadow-sm p-4">

            <!-- Hamburger -->

            <div class="absolute top-6 left-6 z-[1000]">

                <button
                    onclick="toggleLayers()"
                    class="mt-3 bg-white shadow-xl rounded-2xl w-14 h-14 text-xl">

                    ☰

                </button>

                <div id="legendPanel"
                     class="hidden mt-3 bg-white rounded-2xl shadow-xl p-4 w-60">

                     <!-- <div id="layerPanel" class="hidden mt-3 bg-white rounded-2xl shadow-xl p-4 w-60"> -->

                        <h4 class="font-bold mb-4">
                            Petunjuk
                        </h4>

                        <div class="space-y-3">

                            <label class="flex items-center gap-3">
                                <input type="checkbox" id="toggleParking" checked>
                                Parking
                            </label>

                            <label class="flex items-center gap-3">
                                <input type="checkbox" id="toggleLampu" checked>
                                Lampu Jalan
                            </label>

                            <label class="flex items-center gap-3">
                                <input type="checkbox" id="togglePapan" checked>
                                Papan Tanda
                            </label>
                        
                        </div>

                    </div>

                </div>

            <div id="gisMap"
                 class="h-[85vh] rounded-3xl overflow-hidden">
            </div>

            <div class="mt-6">
                
                <div class="flex items-center justify-between mb-4">

                    <input 
                        type="text"
                        id="searchInput"
                        placeholder="Carian..."
                        class="w-96 px-4 py-3 rounded-2xl border border-slate-200">
                    
                    <button class="bg-blue-600 text-white px-6 py-3 rounded-2xl">
                        Tambah
                    </button>
                </div> 

                <div class="bg-white rounded-3xl overflow-hidden shadow-sm">

                    <table class="w-full">

                        <thead>
                            <tr class="bg-slate-50">

                                <th class="text-left p-4">
                                    Nama
                                </th>

                                <th class="text-left p-4">
                                    Jenis
                                </th>

                                <th class="text-left p-4">
                                    Latitude
                                </th>

                                <th class="text-left p-4">
                                    Longitude
                                </th>

                            </tr>

                        </thead>

                        <tbody id="parkingTable"></tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>

<script>

const facilityData = @json($data);
const publicLocation = @json($publicLocation);
const papanTandaData = @json($papanTanda);

console.log('Papan Tanda GIS');
console.log(papanTandaData);

console.log(publicLocation);

</script>

<script>

function toggleLayers()
{
    document
        .getElementById('legendPanel')
        .classList
        .toggle('hidden');
}

</script>

<script>

const gisMap = L.map(
    'gisMap',
    {
        zoomControl:false
    }
);

gisMap.setView(
    [4.47,101.04],
    12
);

L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
    attribution:'© OpenStreetMap'
}).addTo(gisMap);

const parkingIcon = L.icon({
    iconUrl: "{{ asset('images/map/parking.png') }}",
    iconSize: [22,22],
    iconAnchor: [11,11]
});

const parkingCluster = L.markerClusterGroup({

    disableClusteringAtZoom: 18,
    spiderfyOnMaxZoom: true,
    showCoverageOnHover: false,
    maxClusterRadius: 50
});

const parkingTable = document.getElementById('parkingTable');

publicLocation.parking.forEach(item => {
    if (
        !item.latitude ||
        !item.longitude
    )
    {
        return;
    }

    parkingCluster.addLayer(
        L.marker(
            [
                parseFloat(item.latitude),
                parseFloat(item.longitude)
            ],
            {
                icon: parkingIcon
            }
        )
        .bindPopup(`
            <b>${item.nam_jln ?? '-'}</b>
            <br>
            ${item.category ?? '-'}
        `)
    );

    parkingTable.innerHTML += `
    <tr class="border-b">

        <td class="p-4">
            ${item.nam_jln ?? '-'}
        </td>

        <td class="p-4">
            Parking
        </td>

        <td class="p-4">
            ${item.latitude}
        </td>

        <td class="p-4">
            ${item.longitude}
        </td>

    </tr>
    `;
});

gisMap.addLayer(parkingCluster);

console.log('Parking GIS:', publicLocation.parking.length);

const papanIcon = L.icon({
    iconUrl: "{{ asset('images/map/pt-amaran.png') }}",
    iconSize: [22,22],
    iconAnchor: [11,11]
});

const papanCluster = L.markerClusterGroup({
    disableClusteringAtZoom: 18,
    spiderfyOnMaxZoom: true,
    showCoverageOnHover: false,
    maxClusterRadius: 50
});

papanTandaData.papan_tanda_list.forEach(item => {

    if(
        !item.latitude ||
        !item.longitude
    ){
        return;
    }

    papanCluster.addLayer(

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
            <b>${item.nama_jalan ?? '-'}</b>
            <br>
            ${item.jenis_papan_tanda ?? '-'}
        `)

    );

});

gisMap.addLayer(papanCluster);

console.log(
    'Papan Tanda GIS:',
    papanTandaData.papan_tanda_list.length
);

</script>

<script>

console.log(facilityData);

console.log(publicLocation);

console.log(papanTandaData);

</script>

</body>

</html>