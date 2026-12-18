<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')
    <title>Drone Data GIS</title>

    @vite(['resources/css/dronedata.css'])
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @include('partials.leaflet-wms-helpers')
</head>
<body>
@include('dronedata-module.partials.navbardrone')

<main class="drone-gis-page">
    <aside class="drone-gis-sidebar">
        <div><i data-lucide="layers"></i><span>GIS</span></div>
    </aside>

    <section class="drone-gis-content">
        <div class="drone-gis-title-row">
            <div>
                <h2>Taburan Imej Drone</h2>
                <p id="droneGisStatus"></p>
            </div>

            <label class="drone-layer-switch">
                <input id="toggleDroneLayers" type="checkbox">
                <span></span>
                <b>Lapisan Data</b>
            </label>
        </div>

        <div class="drone-gis-map-wrapper">
            <div id="droneGisMap"></div>

            <div class="drone-gis-tools">
                <button id="basemapButton" type="button" title="Tukar Basemap"><i data-lucide="map"></i></button>
                <button id="homeButton" type="button" title="Paparan Asal"><i data-lucide="home"></i></button>
                <button id="zoomInButton" type="button" title="Zoom Masuk"><i data-lucide="zoom-in"></i></button>
                <button id="zoomOutButton" type="button" title="Zoom Keluar"><i data-lucide="zoom-out"></i></button>
                <button id="searchButton" type="button" title="Carian Lokasi"><i data-lucide="search"></i></button>
                <button id="locateButton" type="button" title="Lokasi Semasa"><i data-lucide="map-pin"></i></button>
            </div>

            <div id="droneBasemapPanel" class="drone-basemap-panel">
                <label><input type="radio" name="droneBasemap" value="osm"> OSM</label>
                <label><input type="radio" name="droneBasemap" value="terrain"> Google Terrain</label>
                <label><input type="radio" name="droneBasemap" value="satellite" checked> Google Satellite</label>
            </div>

            <div id="droneLayerPanel" class="drone-layer-panel">
                <h3>Lapisan Data</h3>

                <div class="drone-layer-group">
                    <label class="drone-layer-option">
                        <input type="checkbox" data-layer="jalan_mdbg">
                        <b>Jalan MDBG</b>
                    </label>
                    <div><span class="drone-legend-line road-plus"></span>Lebuhraya PLUS</div>
                    <div><span class="drone-legend-line road-raya"></span>Jalanraya</div>
                    <div><span class="drone-legend-line road-jkr"></span>Jalan JKR</div>
                    <div><span class="drone-legend-line road-majlis"></span>Jalan Majlis</div>
                </div>

                <div class="drone-layer-group">
                    <label class="drone-layer-option">
                        <input type="checkbox" data-layer="sungai">
                        <span class="drone-legend-line river"></span><b>Sungai</b>
                    </label>
                </div>

                <div class="drone-layer-group">
                    <b>Sempadan</b>
                    <label class="drone-layer-option disabled">
                        <input type="checkbox" disabled><span class="drone-outline negeri"></span>Negeri
                    </label>
                    <label class="drone-layer-option">
                        <input type="checkbox" data-layer="daerah"><span class="drone-outline daerah"></span>Daerah
                    </label>
                    <label class="drone-layer-option">
                        <input type="checkbox" data-layer="mukim">Mukim
                    </label>

                    <div class="mukim-key"><span style="--key:#00E5D4"></span>Belanja</div>
                    <div class="mukim-key"><span style="--key:#F6B1FF"></span>Ulu Kinta</div>
                    <div class="mukim-key"><span style="--key:#D9B2FF"></span>Kampar</div>
                    <div class="mukim-key"><span style="--key:#FFC04D"></span>Sungai Raia</div>
                    <div class="mukim-key"><span style="--key:#C7E76A"></span>Sungai Terap</div>
                    <div class="mukim-key"><span style="--key:#8AA8FF"></span>Tanjung Tualang</div>

                    <label class="drone-layer-option">
                        <input type="checkbox" data-layer="kawasan_operasi">
                        <span class="drone-outline operasi"></span>Kawasan Operasi
                    </label>
                    <label class="drone-layer-option">
                        <input type="checkbox" data-layer="taman">
                        <span class="drone-outline taman"></span>Taman MDBG
                    </label>
                </div>

                <div class="drone-layer-group">
                    <b>Guna Tanah</b>
                    <label class="drone-layer-option">
                        <input type="checkbox" data-layer="guna_semasa">Semasa
                    </label>
                    <label class="drone-layer-option">
                        <input type="checkbox" data-layer="guna_zoning">Zoning
                    </label>

                    <div class="land-key"><span style="--key:#e98564"></span>Perumahan</div>
                    <div class="land-key"><span style="--key:#0000ff"></span>Komersial</div>
                    <div class="land-key"><span style="--key:#ae22ae"></span>Industri</div>
                    <div class="land-key"><span style="--key:#f76b61"></span>Institusi dan Kemudahan Masyarakat</div>
                    <div class="land-key"><span style="--key:#82e600"></span>Tanah Lapang dan Rekreasi</div>
                    <div class="land-key"><span style="--key:#6a6a00"></span>Tanah Pembangunan</div>
                    <div class="land-key"><span style="--key:#ffff00"></span>Pengangkutan</div>
                    <div class="land-key"><span style="--key:#ffffff"></span>Infrastruktur dan Utiliti</div>
                    <div class="land-key"><span style="--key:#70c066"></span>Pertanian</div>
                    <div class="land-key"><span style="--key:#365e3b"></span>Penternakan</div>
                    <div class="land-key"><span style="--key:#007d00"></span>Hutan</div>
                    <div class="land-key"><span style="--key:#00ffff"></span>Badan Air</div>
                    <div class="land-key"><span style="--key:#ffcdcd"></span>Pembangunan Bercampur</div>

                    <label class="drone-layer-option">
                        <input type="checkbox" data-layer="lot_ndcdb">
                        <span class="drone-outline lot"></span>Lot NDCDB
                    </label>
                </div>
            </div>

            <div class="drone-coordinate-box">
                <span>Longitud: <b id="droneLongitude">101.041100</b></span>
                <span>Latitud: <b id="droneLatitude">4.469600</b></span>
            </div>
        </div>

        <div class="drone-file-table">
            <div class="drone-file-header">
                <span>Nama Fail</span>
                <span>Tarikh Muat Naik</span>
                <span>Masa Muat Naik</span>
                <span>Muat Naik Oleh</span>
                <span>Status</span>
            </div>
            <div class="drone-file-empty">
                <i data-lucide="image-off"></i>
                <span>Tiada metadata imej drone diterima daripada API.</span>
            </div>
        </div>
    </section>
</main>

<script>
    lucide.createIcons();

    const defaultView = [4.4696, 101.0411];
    const defaultZoom = 10;
    const wmsUrl = @json(config('services.mdbg.geoserver_wms_url'));
    const droneWmsLayers = {
        jalan_mdbg: 'MDBG:Jalan_MDBG',
        sungai: 'MDBG:Sungai_MDBG',
        daerah: 'MDBG:Daerah_MDBG',
        mukim: 'MDBG:Mukim_MDBG',
        kawasan_operasi: 'MDBG:kaw_oper_shp',
        taman: 'MDBG:Taman_MDBG',
        guna_semasa: 'MDBG:gunatanah_semasa_shp',
        guna_zoning: 'MDBG:gunatanah_zoning_shp',
        lot_ndcdb: 'MDBG:LOT_NDCDB_MDBG'
    };
    const mapMaxZoom = window.MdbgLeafletWms?.DEFAULT_MAX_ZOOM || 24;
    const map = L.map('droneGisMap', { zoomControl: false, maxZoom: mapMaxZoom }).setView(defaultView, defaultZoom);
    window.MdbgLeafletWms?.applyMapMaxZoom(map);
    const baseMaps = {
        osm: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: mapMaxZoom,
            maxNativeZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }),
        terrain: L.tileLayer('https://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', {
            maxZoom: mapMaxZoom,
            maxNativeZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; Google'
        }),
        satellite: L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
            maxZoom: mapMaxZoom,
            maxNativeZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; Google'
        })
    };

    let activeBasemap = 'satellite';
    let dataLayer = null;
    let refreshTimer = null;
    const selectedLayers = new Set();
    baseMaps.satellite.addTo(map);

    function refreshLayers() {
        clearTimeout(refreshTimer);
        refreshTimer = setTimeout(() => {
            const layers = Array.from(selectedLayers);
            const status = document.getElementById('droneGisStatus');

            if (dataLayer && map.hasLayer(dataLayer)) map.removeLayer(dataLayer);
            if (!layers.length) {
                dataLayer = null;
                status.textContent = '';
                return;
            }

            status.textContent = '';
            const tileLayers = layers.map(layerName => {
                const layerId = droneWmsLayers[layerName] || layerName;
                if (layerName === 'lot_ndcdb' && window.MdbgLeafletWms) {
                    return window.MdbgLeafletWms.createNdcdbLayer(map, wmsUrl, {
                        layers: layerId,
                        opacity: 0.92
                    });
                }

                const options = window.MdbgLeafletWms
                    ? window.MdbgLeafletWms.baseTileWmsOptions({
                        opacity: ['guna_semasa', 'guna_zoning', 'mukim'].includes(layerName) ? .55 : .92,
                        updateWhenIdle: true,
                        keepBuffer: 2
                    })
                    : {
                        format: 'image/png',
                        transparent: true,
                        version: '1.1.1',
                        maxZoom: 24,
                        maxNativeZoom: 24,
                        opacity: ['guna_semasa', 'guna_zoning', 'mukim'].includes(layerName) ? .55 : .92,
                        updateWhenIdle: true,
                        keepBuffer: 2
                    };

                const layer = L.tileLayer.wms(wmsUrl, {
                    ...options,
                    layers: layerId
                });

                layer.on('tileerror', () => {
                    status.textContent = '';
                    status.className = 'error';
                });

                return layer;
            });

            dataLayer = L.layerGroup(tileLayers);
            dataLayer.addTo(map);

            status.textContent = '';
            status.className = 'ready';
        }, 160);
    }

    document.querySelectorAll('[data-layer]').forEach(input => {
        input.addEventListener('change', function () {
            this.checked ? selectedLayers.add(this.dataset.layer) : selectedLayers.delete(this.dataset.layer);
            this.closest('.drone-layer-option')?.classList.toggle('active', this.checked);
            refreshLayers();
        });
        if (input.checked) input.closest('.drone-layer-option')?.classList.add('active');
    });

    map.on('mousemove', event => {
        document.getElementById('droneLongitude').textContent = event.latlng.lng.toFixed(6);
        document.getElementById('droneLatitude').textContent = event.latlng.lat.toFixed(6);
    });

    document.getElementById('homeButton').addEventListener('click', () => map.setView(defaultView, defaultZoom));
    document.getElementById('zoomInButton').addEventListener('click', () => map.zoomIn());
    document.getElementById('zoomOutButton').addEventListener('click', () => map.zoomOut());
    document.getElementById('locateButton').addEventListener('click', () => map.locate({ setView: true, maxZoom: 16 }));
    document.getElementById('searchButton').addEventListener('click', () => {
        const value = window.prompt('Masukkan nama lokasi:');
        if (!value) return;
        fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(value)}, Perak, Malaysia`)
            .then(response => response.json())
            .then(results => results.length
                ? map.setView([Number(results[0].lat), Number(results[0].lon)], 15)
                : window.alert('Lokasi tidak dijumpai.'));
    });

    const basemapPanel = document.getElementById('droneBasemapPanel');
    document.getElementById('basemapButton').addEventListener('click', () => basemapPanel.classList.toggle('show'));
    document.querySelectorAll('input[name="droneBasemap"]').forEach(input => {
        input.addEventListener('change', function () {
            map.removeLayer(baseMaps[activeBasemap]);
            activeBasemap = this.value;
            baseMaps[activeBasemap].addTo(map).bringToBack();
        });
    });
    document.getElementById('toggleDroneLayers').addEventListener('change', function () {
        document.getElementById('droneLayerPanel').classList.toggle('show', this.checked);
    });

    refreshLayers();
</script>
</body>
</html>
