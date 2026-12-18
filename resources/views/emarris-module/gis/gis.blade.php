<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>eMARRIS GIS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')

    @vite([
        'resources/css/emarris.css',
        'resources/css/emarris-gis.css'
    ])

    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @include('partials.leaflet-wms-helpers')
</head>

<body>

@include('emarris-module.partials.navbarmarris')

<main class="gis-page">

    @include('emarris-module.partials.gis-sidebar')

    <section class="gis-content">

        <div class="gis-title-row">
            <div>
                <h2>Taburan Jalan MARRIS</h2>
                <p class="gis-data-status" id="gisDataStatus"></p>
            </div>

            <label class="layer-switch">
                <input type="checkbox" id="toggleLayerPanel">
                <span></span>
                <p>Lapisan Data</p>
            </label>
        </div>

        <div class="gis-map-wrapper">
            <div id="gisMap"></div>

            <div class="gis-tools">
                <button type="button" title="Ukur"><i data-lucide="ruler"></i></button>
                <button type="button" title="Kosongkan Popup" id="clearMap"><i data-lucide="eraser"></i></button>
                <button type="button" title="Lihat Data"><i data-lucide="binoculars"></i></button>
                <button type="button" title="Tukar Basemap" id="basemapMap"><i data-lucide="map"></i></button>
                <button type="button" title="Paparan Asal" id="homeMap"><i data-lucide="home"></i></button>
                <button type="button" title="Zoom In" id="zoomIn"><i data-lucide="zoom-in"></i></button>
                <button type="button" title="Zoom Out" id="zoomOut"><i data-lucide="zoom-out"></i></button>
                <button type="button" title="Carian Data" id="searchMap"><i data-lucide="search"></i></button>
                <button type="button" title="Lokasi Semasa" id="locateMap"><i data-lucide="map-pin"></i></button>
            </div>

            <div id="basemapPanel" class="gis-basemap-panel">
                <label>
                    <input type="radio" name="gisBasemap" value="osm">
                    <span>OSM</span>
                </label>
                <label>
                    <input type="radio" name="gisBasemap" value="terrain">
                    <span>Google Terrain</span>
                </label>
                <label>
                    <input type="radio" name="gisBasemap" value="satellite" checked>
                    <span>Google Satellite</span>
                </label>
            </div>

            <div id="layerPanel" class="gis-layer-panel">
                <h3>Lapisan Data</h3>
                <p class="layer-panel-help">Pilih lapisan untuk dimuatkan daripada GeoServer MDBG.</p>

                <div class="layer-group">
                    <div class="layer-title">
                        <img src="{{ asset('images/point_mula_jrb_plb.png') }}" alt="">
                        <b>Point Mula</b>
                    </div>
                    <label class="gis-layer-option">
                        <input type="checkbox" data-layer="mula_jrb"> JRB
                    </label>
                    <label class="gis-layer-option">
                        <input type="checkbox" data-layer="mula_plb"> PLB
                    </label>
                </div>

                <div class="layer-group">
                    <div class="layer-title">
                        <img src="{{ asset('images/point_akhir_jrb_plb.png') }}" alt="">
                        <b>Point Akhir</b>
                    </div>
                    <label class="gis-layer-option">
                        <input type="checkbox" data-layer="akhir_jrb"> JRB
                    </label>
                    <label class="gis-layer-option">
                        <input type="checkbox" data-layer="akhir_plb"> PLB
                    </label>
                </div>

                <div class="layer-group">
                    <label class="gis-layer-option">
                        <input type="checkbox" data-road-group checked>
                        <b>Jalan MARRIS</b>
                    </label>
                    <div class="gis-legend-detail">JRB</div>
                    <div class="gis-legend-detail">PLB</div>
                    <input type="checkbox" data-layer="jalan_jrb" checked hidden>
                    <input type="checkbox" data-layer="jalan_plb" checked hidden>
                </div>

                <div class="layer-group">
                    <label class="gis-layer-option gis-layer-parent">
                        <input type="checkbox" data-layer="jalan_mdbg">
                        <b>Jalan MDBG</b>
                    </label>
                    <div class="gis-legend-detail"><span class="gis-line-swatch road-plus"></span>Lebuhraya PLUS</div>
                    <div class="gis-legend-detail"><span class="gis-line-swatch road-raya"></span>Jalanraya</div>
                    <div class="gis-legend-detail"><span class="gis-line-swatch road-jkr"></span>Jalan JKR</div>
                    <div class="gis-legend-detail"><span class="gis-line-swatch road-majlis"></span>Jalan Majlis</div>
                </div>

                <div class="layer-group">
                    <label class="gis-layer-option gis-layer-parent">
                        <input type="checkbox" data-layer="sungai">
                        <span class="gis-line-swatch river-swatch"></span>
                        <b>Sungai</b>
                    </label>
                </div>

                <div class="layer-group">
                    <b>Sempadan</b>
                    <label class="gis-layer-option is-disabled" title="Layer negeri tidak tersedia dalam workspace GeoServer MDBG">
                        <input type="checkbox" disabled>
                        <span class="gis-outline-box outline-negeri"></span> Negeri
                    </label>
                    <label class="gis-layer-option">
                        <input type="checkbox" data-layer="daerah">
                        <span class="gis-outline-box outline-daerah"></span> Daerah
                    </label>
                    <label class="gis-layer-option">
                        <input type="checkbox" data-layer="mukim"> Mukim
                    </label>
                    <div class="gis-legend-detail"><span class="gis-color-box mukim-belanja"></span>Belanja (Tronoh)</div>
                    <div class="gis-legend-detail"><span class="gis-color-box mukim-kampar"></span>Kampar</div>
                    <div class="gis-legend-detail"><span class="gis-color-box mukim-raia"></span>Sungai Raia</div>
                    <div class="gis-legend-detail"><span class="gis-color-box mukim-terap"></span>Sungai Terap</div>
                    <div class="gis-legend-detail"><span class="gis-color-box mukim-tualang"></span>Tanjung Tualang</div>
                    <div class="gis-legend-detail"><span class="gis-color-box mukim-kinta"></span>Ulu Kinta</div>
                    <label class="gis-layer-option">
                        <input type="checkbox" data-layer="kawasan_operasi">
                        <span class="gis-outline-box outline-operasi"></span> Kawasan Operasi
                    </label>
                    <label class="gis-layer-option">
                        <input type="checkbox" data-layer="taman">
                        <span class="gis-outline-box outline-taman"></span> Taman MDBG
                    </label>
                </div>

                <div class="layer-group">
                    <b>Guna Tanah</b>
                    <label class="gis-layer-option">
                        <input type="checkbox" data-layer="guna_semasa"> Semasa
                    </label>
                    <label class="gis-layer-option">
                        <input type="checkbox" data-layer="guna_zoning"> Zoning
                    </label>
                    <div class="gis-legend-detail"><span class="gis-color-box land-hutan"></span>Hutan</div>
                    <div class="gis-legend-detail"><span class="gis-color-box land-industri"></span>Industri</div>
                    <div class="gis-legend-detail"><span class="gis-color-box land-infra"></span>Infrastruktur dan Utiliti</div>
                    <div class="gis-legend-detail"><span class="gis-color-box land-institusi"></span>Institusi dan Kemudahan Masyarakat</div>
                    <div class="gis-legend-detail"><span class="gis-color-box land-ekologi"></span>Kawasan Ekologi Semulajadi</div>
                    <div class="gis-legend-detail"><span class="gis-color-box land-komersial"></span>Komersial</div>
                    <div class="gis-legend-detail"><span class="gis-color-box land-pelancongan"></span>Pelancongan</div>
                    <div class="gis-legend-detail"><span class="gis-color-box land-pertanian"></span>Pertanian</div>
                    <div class="gis-legend-detail"><span class="gis-color-box land-perumahan"></span>Perumahan</div>
                    <div class="gis-legend-detail"><span class="gis-color-box land-lapang"></span>Tanah Lapang</div>
                    <div class="gis-legend-detail"><span class="gis-color-box land-rekreasi"></span>Tanah Lapang dan Rekreasi</div>
                    <label class="gis-layer-option">
                        <input type="checkbox" data-layer="lot_ndcdb">
                        <span class="gis-outline-box outline-lot"></span> Lot NDCDB
                    </label>
                </div>

            </div>

            <div class="coordinate-box">
                Longitude: <span id="longitude">-</span><br>
                Latitude: <span id="latitude">-</span>
            </div>
        </div>

    </section>

</main>

<script>
    lucide.createIcons();

    const defaultView = [4.4696, 101.0411];
    const defaultZoom = 11;
    const layerBaseUrl = @json(url('/emarris/data/layer'));
    const wmsUrl = @json(config('services.mdbg.geoserver_wms_url'));
    const wmsLayerNames = {
        jalan_jrb: 'MDBG:Jln_marris_JRB',
        jalan_plb: 'MDBG:Jln_marris_PLB',
        mula_jrb: 'MDBG:Pt_Mula_JRB',
        mula_plb: 'MDBG:Pt_Mula_PLB',
        akhir_jrb: 'MDBG:Pt_Akhir_JRB',
        akhir_plb: 'MDBG:Pt_Akhir_PLB',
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
    const gisMap = L.map('gisMap', {
        zoomControl: false,
        preferCanvas: true,
        zoomAnimation: false,
        fadeAnimation: false,
        markerZoomAnimation: false,
        maxZoom: mapMaxZoom
    }).setView(defaultView, defaultZoom);
    window.MdbgLeafletWms?.applyMapMaxZoom(gisMap);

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

    let activeBaseMap = 'satellite';
    baseMaps.satellite.addTo(gisMap);

    const markerIcons = {
        mula_jrb: "{{ asset('images/point_mula_jrb_plb.png') }}",
        mula_plb: "{{ asset('images/point_mula_jrb_plb.png') }}",
        akhir_jrb: "{{ asset('images/point_akhir_jrb_plb.png') }}",
        akhir_plb: "{{ asset('images/point_akhir_jrb_plb.png') }}"
    };

    // Colours copied from GeoServer MDBG SLDs (PostGIS still serves the data).
    const mukimFillByKod = {
        '01': '#00E5D4',
        '02': '#F6B1FF',
        '03': '#D9B2FF',
        '04': '#FFC04D',
        '05': '#C7E76A',
        '06': '#8AA8FF',
        '07': '#BFBFBF'
    };

    const vectorConfigs = {
        jalan_jrb: {
            limit: 2500,
            style: { color: '#0000FF', weight: 2.2, opacity: .9 }
        },
        jalan_plb: {
            limit: 1000,
            style: { color: '#0000FF', weight: 2.2, opacity: .95 }
        },
        mula_jrb: { limit: 1990, icon: true },
        mula_plb: { limit: 579, icon: true },
        akhir_jrb: { limit: 1990, icon: true },
        akhir_plb: { limit: 579, icon: true },
        jalan_mdbg: {
            limit: 3000,
            // GeoServer Jalan_MDBG default style is a single blue line.
            style: { color: '#0000FF', weight: 2.2, opacity: .95, lineCap: 'round', lineJoin: 'round' }
        },
        sungai: {
            limit: 1000,
            style: { color: '#0099cc', weight: 2, opacity: .9 }
        },
        daerah: {
            limit: 10,
            style: { color: '#ff0000', weight: 2, fillOpacity: 0 }
        },
        mukim: {
            limit: 20,
            style(feature) {
                const kod = String(feature.properties?.kod_muk || feature.properties?.KOD_MUK || '').padStart(2, '0');
                const fill = mukimFillByKod[kod] || '#94a3b8';
                return {
                    color: '#000000',
                    weight: 0.8,
                    fillColor: fill,
                    fillOpacity: kod === '07' ? 0 : 0.45
                };
            }
        },
        kawasan_operasi: {
            limit: 5,
            style: { color: '#ff0000', weight: 2, fillColor: '#ffffff', fillOpacity: 0 }
        },
        taman: {
            limit: 500,
            style: { color: '#00FF00', weight: 0.5, fillColor: '#FFFF00', fillOpacity: 0 }
        }
    };

    const wmsConfigs = {
        guna_semasa: { opacity: .55 },
        guna_zoning: { opacity: .55 },
        lot_ndcdb: { opacity: .8 }
    };

    const mapLayers = {};
    const layerPromises = {};
    const searchableFeatures = [];

    const escapeHtml = value => String(value ?? '-')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');

    function featureTitle(properties) {
        return properties.NAM_JLN
            || properties.N_JLN
            || properties.NAM_TMN
            || properties.NAMA_TMN
            || properties.NAM_KWSN
            || properties.MUKIM
            || properties.daerah
            || properties.KETERANGAN
            || properties.Name_River
            || properties.OBJ_ID
            || properties.obj_id
            || 'Data MDBG';
    }

    function featureCategory(properties) {
        return properties.JNS_JLN
            || properties.JKPM
            || properties.J_KAT
            || properties.KAT_SUBJLN
            || properties.gtn1
            || properties.CATEGORY
            || properties.REMARKS
            || '-';
    }

    function createVectorLayer(layerName, geoJson, config) {
        return L.geoJSON(geoJson, {
            renderer: L.canvas({ padding: .4 }),
            style: config.style,
            pointToLayer(feature, latlng) {
                const icon = L.icon({
                    iconUrl: markerIcons[layerName],
                    iconSize: [24, 24],
                    iconAnchor: [12, 24],
                    popupAnchor: [0, -22]
                });

                return L.marker(latlng, {
                    icon,
                    riseOnHover: true
                });
            },
            onEachFeature(feature, layer) {
                const properties = feature.properties || {};
                const title = featureTitle(properties);
                const objectId = properties.OBJ_ID || properties.obj_id || properties.OBJECTID || '-';

                layer.bindPopup(`
                    <div class="gis-popup">
                        <strong>${escapeHtml(title)}</strong>
                        <span>Kategori: ${escapeHtml(featureCategory(properties))}</span>
                        <span>ID: ${escapeHtml(objectId)}</span>
                    </div>
                `);

                searchableFeatures.push({
                    text: `${title} ${objectId}`.toLocaleLowerCase('ms-MY'),
                    layer
                });
            }
        });
    }

    async function loadVectorLayer(layerName) {
        if (mapLayers[layerName]) return mapLayers[layerName];
        if (layerPromises[layerName]) return layerPromises[layerName];

        const config = vectorConfigs[layerName];
        const url = `${layerBaseUrl}/${layerName}?limit=${config.limit}`;

        layerPromises[layerName] = fetch(url, {
            headers: { Accept: 'application/json' }
        })
            .then(response => {
                if (!response.ok) throw new Error(`Layer ${layerName} gagal dimuatkan`);
                return response.json();
            })
            .then(geoJson => {
                mapLayers[layerName] = createVectorLayer(layerName, geoJson, config);
                return mapLayers[layerName];
            })
            .finally(() => delete layerPromises[layerName]);

        return layerPromises[layerName];
    }

    function loadWmsLayer(layerName) {
        if (!mapLayers[layerName]) {
            const layerId = wmsLayerNames[layerName] || layerName;
            if (layerName === 'lot_ndcdb' && window.MdbgLeafletWms) {
                mapLayers[layerName] = window.MdbgLeafletWms.createNdcdbLayer(gisMap, wmsUrl, {
                    layers: layerId,
                    opacity: wmsConfigs[layerName]?.opacity ?? .8
                });
            } else {
                const options = window.MdbgLeafletWms
                    ? window.MdbgLeafletWms.baseTileWmsOptions({
                        opacity: wmsConfigs[layerName]?.opacity ?? .92,
                        updateWhenIdle: false,
                        updateWhenZooming: true,
                        updateInterval: 80,
                        keepBuffer: 0,
                        className: 'gis-wms-tile'
                    })
                    : {
                        format: 'image/png',
                        transparent: true,
                        version: '1.1.1',
                        opacity: wmsConfigs[layerName]?.opacity ?? .92,
                        maxZoom: 24,
                        maxNativeZoom: 24,
                        updateWhenIdle: false,
                        updateWhenZooming: true,
                        updateInterval: 80,
                        keepBuffer: 0,
                        className: 'gis-wms-tile'
                    };

                mapLayers[layerName] = L.tileLayer.wms(wmsUrl, {
                    ...options,
                    layers: layerId
                });
            }
        }

        return mapLayers[layerName];
    }

    function setOptionState(input, state) {
        const option = input.closest('.gis-layer-option');
        option?.classList.toggle('is-loading', state === 'loading');
        option?.classList.toggle('has-error', state === 'error');
    }

    async function toggleDataLayer(input) {
        const layerName = input.dataset.layer;
        const option = input.closest('.gis-layer-option');
        if (!layerName) return;

        if (!input.checked) {
            const existingLayer = mapLayers[layerName];
            if (existingLayer && gisMap.hasLayer(existingLayer)) {
                gisMap.removeLayer(existingLayer);
            }
            option?.classList.remove('is-active');
            return;
        }

        setOptionState(input, 'loading');

        try {
            const layer = vectorConfigs[layerName]
                ? await loadVectorLayer(layerName)
                : loadWmsLayer(layerName);

            if (input.checked && !gisMap.hasLayer(layer)) {
                layer.addTo(gisMap);
            }

            option?.classList.add('is-active');
            setOptionState(input, 'ready');
        } catch (error) {
            if (wmsLayerNames[layerName]) {
                const fallbackLayer = loadWmsLayer(layerName);

                if (input.checked && !gisMap.hasLayer(fallbackLayer)) {
                    fallbackLayer.addTo(gisMap);
                }

                option?.classList.add('is-active');
                setOptionState(input, 'ready');
                document.getElementById('gisDataStatus').textContent = 'Data dipaparkan melalui lapisan GeoServer.';
                document.getElementById('gisDataStatus').classList.add('is-ready');
                return;
            }

            input.checked = false;
            option?.classList.remove('is-active');
            setOptionState(input, 'error');
        }
    }

    document.querySelectorAll('.gis-layer-option input[data-layer]').forEach(input => {
        input.addEventListener('change', () => toggleDataLayer(input));
    });

    document.querySelector('[data-road-group]').addEventListener('change', function () {
        ['jalan_jrb', 'jalan_plb'].forEach(layerName => {
            const input = document.querySelector(`input[data-layer="${layerName}"]`);
            input.checked = this.checked;
            toggleDataLayer(input);
        });

        this.closest('.gis-layer-option')?.classList.toggle('is-active', this.checked);
    });

    async function loadDefaultRoads() {
        const status = document.getElementById('gisDataStatus');
        const inputs = [
            document.querySelector('input[data-layer="jalan_jrb"]'),
            document.querySelector('input[data-layer="jalan_plb"]')
        ];

        const results = await Promise.allSettled(inputs.map(async input => {
            await toggleDataLayer(input);
            return mapLayers[input.dataset.layer];
        }));

        const bounds = [];

        results.forEach(result => {
            if (result.status === 'fulfilled' && result.value?.getBounds().isValid()) {
                bounds.push(result.value.getBounds());
            }
        });

        if (bounds.length) {
            gisMap.fitBounds(
                bounds.reduce((combined, current) => combined.extend(current)),
                { padding: [24, 24], maxZoom: 14 }
            );
            status.textContent = '';
            status.classList.add('is-ready');
        } else {
            status.textContent = '';
            status.classList.add('has-error');
        }
    }

    gisMap.on('mousemove', function (event) {
        document.getElementById('longitude').textContent = event.latlng.lng.toFixed(6);
        document.getElementById('latitude').textContent = event.latlng.lat.toFixed(6);
    });

    document.getElementById('homeMap').addEventListener('click', function () {
        gisMap.setView(defaultView, defaultZoom);
    });

    document.getElementById('zoomIn').addEventListener('click', function () {
        gisMap.zoomIn();
    });

    document.getElementById('zoomOut').addEventListener('click', function () {
        gisMap.zoomOut();
    });

    document.getElementById('clearMap').addEventListener('click', function () {
        gisMap.closePopup();
    });

    const basemapPanel = document.getElementById('basemapPanel');

    function setBaseMap(type) {
        if (!baseMaps[type] || type === activeBaseMap) return;

        gisMap.removeLayer(baseMaps[activeBaseMap]);
        activeBaseMap = type;
        baseMaps[activeBaseMap].addTo(gisMap).bringToBack();
    }

    document.getElementById('basemapMap').addEventListener('click', function () {
        basemapPanel.style.top = `${this.offsetTop}px`;
        basemapPanel.style.left = `${this.offsetLeft + this.offsetWidth + 8}px`;
        basemapPanel.classList.toggle('show');
    });

    document.querySelectorAll('input[name="gisBasemap"]').forEach(input => {
        input.addEventListener('change', function () {
            setBaseMap(this.value);
        });
    });

    document.getElementById('searchMap').addEventListener('click', function () {
        const query = window.prompt('Masukkan nama jalan, taman atau ID data:');
        if (!query) return;

        const match = searchableFeatures.find(item =>
            item.text.includes(query.trim().toLocaleLowerCase('ms-MY'))
        );

        if (!match) {
            window.alert('Data tidak dijumpai dalam lapisan yang sedang dimuatkan.');
            return;
        }

        if (typeof match.layer.getLatLng === 'function') {
            gisMap.setView(match.layer.getLatLng(), 17);
        } else if (typeof match.layer.getBounds === 'function') {
            gisMap.fitBounds(match.layer.getBounds(), { padding: [30, 30], maxZoom: 17 });
        }

        match.layer.openPopup();
    });

    document.getElementById('locateMap').addEventListener('click', function () {
        gisMap.locate({ setView: true, maxZoom: 16 });
    });

    const toggleLayerPanel = document.getElementById('toggleLayerPanel');
    const layerPanel = document.getElementById('layerPanel');

    toggleLayerPanel.addEventListener('change', function () {
        layerPanel.classList.toggle('show', this.checked);
    });

    loadDefaultRoads();

    gisMap.on('zoomend', function () {
        Object.values(mapLayers).forEach(layer => {
            if (typeof layer.redraw === 'function') {
                layer.redraw();
            }
        });
    });
</script>

</body>
</html>
