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
                <h2>{{ $title }}</h2>
                <p id="gisDataStatus" class="gis-data-status"></p>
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

                <div class="layer-group gis-legend-section">
                    <b class="gis-legend-heading">{{ $groupTitle }}</b>

                    @foreach ($assetLayers as $layer)
                        <label class="gis-layer-option">
                            <input
                                type="checkbox"
                                @if (($vectorAsset ?? null) === $layer['key'])
                                    data-vector-layer="{{ $layer['key'] }}"
                                @else
                                    data-wms-layer="{{ $layer['key'] }}"
                                @endif
                                @checked($layer['checked'] ?? true)
                            >

                            @if (!empty($layer['icon']))
                                <img src="{{ asset($layer['icon']) }}" class="inline-icon" alt="">
                            @else
                                <span class="gis-color-box" style="--legend-color: {{ $layer['color'] ?? '#0F4C81' }}"></span>
                            @endif

                            {{ $layer['label'] }}
                        </label>
                    @endforeach
                </div>

                <div class="layer-group gis-legend-section">
                    <label class="gis-layer-option gis-layer-parent">
                        <input type="checkbox" data-road-layer="jalan_mdbg">
                        <b>Jalan MDBG</b>
                    </label>

                    <div class="gis-legend-detail"><span class="gis-line-swatch road-plus"></span>Lebuhraya PLUS</div>
                    <div class="gis-legend-detail"><span class="gis-line-swatch road-raya"></span>Jalanraya</div>
                    <div class="gis-legend-detail"><span class="gis-line-swatch road-jkr"></span>Jalan JKR</div>
                    <div class="gis-legend-detail"><span class="gis-line-swatch road-majlis"></span>Jalan Majlis</div>
                </div>

                <div class="layer-group gis-legend-section">
                    <label class="gis-layer-option gis-layer-parent">
                        <input type="checkbox" data-wms-layer="sungai">
                        <span class="gis-line-swatch river-swatch"></span>
                        <b>Sungai</b>
                    </label>
                </div>

                <div class="layer-group gis-legend-section">
                    <b class="gis-legend-heading">Sempadan</b>

                    <label class="gis-layer-option is-disabled" title="Layer negeri tidak tersedia">
                        <input type="checkbox" disabled>
                        <span class="gis-outline-box outline-negeri"></span> Negeri
                    </label>

                    <label class="gis-layer-option">
                        <input type="checkbox" data-wms-layer="daerah">
                        <span class="gis-outline-box outline-daerah"></span> Daerah
                    </label>

                    <label class="gis-layer-option">
                        <input type="checkbox" data-wms-layer="mukim">
                        Mukim
                    </label>

                    <div class="gis-legend-detail"><span class="gis-color-box mukim-belanja"></span>Belanja (Tronoh)</div>
                    <div class="gis-legend-detail"><span class="gis-color-box mukim-kampar"></span>Kampar</div>
                    <div class="gis-legend-detail"><span class="gis-color-box mukim-raia"></span>Sungai Raia</div>
                    <div class="gis-legend-detail"><span class="gis-color-box mukim-terap"></span>Sungai Terap</div>
                    <div class="gis-legend-detail"><span class="gis-color-box mukim-tualang"></span>Tanjung Tualang</div>
                    <div class="gis-legend-detail"><span class="gis-color-box mukim-kinta"></span>Ulu Kinta</div>

                    <label class="gis-layer-option">
                        <input type="checkbox" data-wms-layer="kawasan_operasi">
                        <span class="gis-outline-box outline-operasi"></span> Kawasan Operasi
                    </label>

                    <label class="gis-layer-option">
                        <input type="checkbox" data-wms-layer="taman">
                        <span class="gis-outline-box outline-taman"></span> Taman MDBG
                    </label>
                </div>

                <div class="layer-group gis-legend-section">
                    <b class="gis-legend-heading">Guna Tanah</b>

                    <label class="gis-layer-option">
                        <input type="checkbox" data-wms-layer="guna_semasa"> Semasa
                    </label>
                    <label class="gis-layer-option">
                        <input type="checkbox" data-wms-layer="guna_zoning"> Zoning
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
    const wmsUrl = @json(config('services.mdbg.geoserver_wms_url'));
    const layerBaseUrl = @json(url('/emarris/data/layer'));
    const vectorAsset = @json($vectorAsset ?? null);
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
        lot_ndcdb: 'MDBG:LOT_NDCDB_MDBG',
        bonggol: 'MDBG:bonggol',
        papan_amaran: 'MDBG:Pt_Amaran',
        papan_arah: 'MDBG:Pt_Arah',
        papan_jalan: 'MDBG:Pt_Nm_Jln',
        papan_taman: 'MDBG:Pt_Nm_Tmn',
        lampu: 'MDBG:lampu_jalan'
    };

    const toWmsLayerName = layerName => wmsLayerNames[layerName] || layerName;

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

    const selectedLayers = new Set();
    let compositeLayer = null;
    let ndcdbLayer = null;
    let refreshTimer = null;
    let assetVectorLayer = null;
    let roadVectorLayer = null;
    let roadVectorRequest = null;
    const status = document.getElementById('gisDataStatus');

    function roadCategory(properties) {
        const name = String(properties.N_JLN || properties.NAM_JLN || '').toLocaleUpperCase('ms-MY');

        if (name.includes('PLUS') || name.includes('LEBUHRAYA')) return 'plus';
        if (/JALAN (IPOH|GOPENG|LAHAT|KAMPAR|BATU GAJAH|TANJUNG TUALANG)/.test(name)) return 'jkr';
        if (name.startsWith('JALAN ') || name.startsWith('PERSIARAN ')) return 'raya';
        return 'majlis';
    }

    function roadStyle(feature) {
        const category = roadCategory(feature.properties || {});
        const styles = {
            plus: { color: '#46db14', weight: 3.4 },
            raya: { color: '#cc6500', weight: 2.8 },
            jkr: { color: '#ff9f00', weight: 3.2 },
            majlis: { color: '#0a2c65', weight: 2.3 }
        };

        return {
            ...styles[category],
            opacity: .95,
            lineCap: 'round',
            lineJoin: 'round'
        };
    }

    function loadRoadVectorLayer() {
        if (roadVectorLayer) return Promise.resolve(roadVectorLayer);
        if (roadVectorRequest) return roadVectorRequest;

        roadVectorRequest = fetch(`${layerBaseUrl}/jalan_mdbg?limit=7000`, {
            headers: { Accept: 'application/json' }
        })
            .then(response => response.ok ? response.json() : Promise.reject(response))
            .then(geoJson => {
                roadVectorLayer = L.geoJSON(geoJson, {
                    renderer: L.canvas({ padding: .5 }),
                    style: roadStyle,
                    onEachFeature(feature, layer) {
                        const properties = feature.properties || {};
                        const categoryLabels = {
                            plus: 'Lebuhraya PLUS',
                            raya: 'Jalanraya',
                            jkr: 'Jalan JKR',
                            majlis: 'Jalan Majlis'
                        };

                        layer.bindPopup(`
                            <div class="gis-popup">
                                <strong>${properties.N_JLN || properties.NAM_JLN || 'Jalan MDBG'}</strong>
                                <span>${categoryLabels[roadCategory(properties)]}</span>
                            </div>
                        `);
                    }
                });

                return roadVectorLayer;
            })
            .finally(() => {
                roadVectorRequest = null;
            });

        return roadVectorRequest;
    }

    function refreshCompositeLayer() {
        clearTimeout(refreshTimer);

        refreshTimer = setTimeout(() => {
            const layers = Array.from(selectedLayers);
            const wantsNdcdb = layers.includes('lot_ndcdb');
            const wmsLayers = layers
                .filter((name) => name !== 'lot_ndcdb')
                .map(toWmsLayerName);

            if (wantsNdcdb && window.MdbgLeafletWms) {
                if (!ndcdbLayer) {
                    ndcdbLayer = window.MdbgLeafletWms.createNdcdbLayer(gisMap, wmsUrl, {
                        layers: toWmsLayerName('lot_ndcdb'),
                        opacity: 0.92
                    });
                }
                if (!gisMap.hasLayer(ndcdbLayer)) {
                    ndcdbLayer.addTo(gisMap);
                }
            } else if (ndcdbLayer && gisMap.hasLayer(ndcdbLayer)) {
                gisMap.removeLayer(ndcdbLayer);
            }

            if (!layers.length) {
                if (compositeLayer && gisMap.hasLayer(compositeLayer)) {
                    gisMap.removeLayer(compositeLayer);
                }

                const vectorInput = document.querySelector('input[data-vector-layer]');

                if (!vectorInput?.checked) {
                    status.textContent = '';
                    status.classList.remove('is-ready', 'has-error');
                }
                return;
            }

            if (!wmsLayers.length) {
                if (compositeLayer && gisMap.hasLayer(compositeLayer)) {
                    gisMap.removeLayer(compositeLayer);
                }
                status.textContent = '';
                status.classList.add('is-ready');
                return;
            }

            status.textContent = '';
            status.classList.remove('is-ready', 'has-error');

            const wmsOptions = window.MdbgLeafletWms
                ? window.MdbgLeafletWms.baseTileWmsOptions({
                    opacity: .92,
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
                    opacity: .92,
                    maxZoom: 24,
                    maxNativeZoom: 24,
                    updateWhenIdle: false,
                    updateWhenZooming: true,
                    updateInterval: 80,
                    keepBuffer: 0,
                    className: 'gis-wms-tile'
                };

            if (!compositeLayer) {
                compositeLayer = L.tileLayer.wms(wmsUrl, {
                    ...wmsOptions,
                    layers: wmsLayers.join(',')
                });

                compositeLayer.on('load', function () {
                    status.textContent = '';
                    status.classList.add('is-ready');
                });

                compositeLayer.on('tileerror', function () {
                    status.textContent = '';
                    status.classList.add('has-error');
                });

                compositeLayer.addTo(gisMap);
            } else {
                compositeLayer.setParams({
                    layers: wmsLayers.join(',')
                }, false);

                if (!gisMap.hasLayer(compositeLayer)) {
                    compositeLayer.addTo(gisMap);
                } else {
                    compositeLayer.redraw();
                }
            }
        }, 180);
    }

    document.querySelectorAll('input[data-wms-layer]').forEach(input => {
        input.addEventListener('change', function () {
            const option = this.closest('.gis-layer-option');

            if (this.checked) {
                selectedLayers.add(this.dataset.wmsLayer);
            } else {
                selectedLayers.delete(this.dataset.wmsLayer);
            }

            option?.classList.toggle('is-active', this.checked);
            option?.classList.remove('has-error');
            refreshCompositeLayer();
        });

        if (input.checked) {
            selectedLayers.add(input.dataset.wmsLayer);
            input.closest('.gis-layer-option')?.classList.add('is-active');
        }
    });

    document.querySelectorAll('input[data-road-layer]').forEach(input => {
        input.addEventListener('change', async function () {
            const option = this.closest('.gis-layer-option');

            if (!this.checked) {
                if (roadVectorLayer && gisMap.hasLayer(roadVectorLayer)) {
                    gisMap.removeLayer(roadVectorLayer);
                }
                option?.classList.remove('is-active', 'is-loading');
                return;
            }

            option?.classList.add('is-loading');
            option?.classList.remove('has-error');

            try {
                const layer = await loadRoadVectorLayer();
                if (this.checked && !gisMap.hasLayer(layer)) layer.addTo(gisMap);
                option?.classList.add('is-active');
                status.textContent = '';
                status.classList.add('is-ready');
            } catch (error) {
                this.checked = false;
                option?.classList.add('has-error');
            } finally {
                option?.classList.remove('is-loading');
            }
        });
    });

    function unusedClusterAssetLayer(layerName) {
        return Promise.reject(new Error(`Legacy layer ${layerName} is disabled.`));

        if (assetVectorLayers[layerName]) return Promise.resolve(assetVectorLayers[layerName]);
        if (assetVectorRequests[layerName]) return assetVectorRequests[layerName];

        status.textContent = '';
        status.classList.remove('is-ready', 'has-error');

        const clusterLayer = L.markerClusterGroup({
            chunkedLoading: true,
            chunkInterval: 120,
            chunkDelay: 30,
            maxClusterRadius: 44,
            disableClusteringAtZoom: 17,
            removeOutsideVisibleBounds: true,
            showCoverageOnHover: false,
            spiderfyOnMaxZoom: true
        });
        const pageSize = 750;
        const maximum = assetLimits[layerName] || 2500;

        assetVectorRequests[layerName] = fetch(
            `${layerBaseUrl}/${layerName}?limit=${pageSize}&offset=0`,
            { headers: { Accept: 'application/json' } }
        )
            .then(response => response.ok ? response.json() : Promise.reject(response))
            .then(geoJson => {
                const firstMarkers = (geoJson.features || [])
                    .map(feature => unusedAssetMarker(feature, layerName))
                    .filter(Boolean);

                clusterLayer.addLayers(firstMarkers);
                assetVectorLayers[layerName] = clusterLayer;
                status.textContent = '';
                status.classList.add('is-ready');

                (async () => {
                    let loaded = firstMarkers.length;

                    for (let offset = pageSize; offset < maximum; offset += pageSize) {
                        const response = await fetch(
                            `${layerBaseUrl}/${layerName}?limit=${pageSize}&offset=${offset}`,
                            { headers: { Accept: 'application/json' } }
                        );
                        if (!response.ok) break;

                        const page = await response.json();
                        const features = page.features || [];
                        if (!features.length) break;

                        const markers = features
                            .map(feature => unusedAssetMarker(feature, layerName))
                            .filter(Boolean);
                        clusterLayer.addLayers(markers);
                        loaded += markers.length;
                        status.textContent = '';

                        if (features.length < pageSize) break;
                    }
                })().catch(() => {
                    status.textContent = '';
                });

                return clusterLayer;
            })
            .catch(error => {
                const fallbackLayer = L.tileLayer.wms(wmsUrl, {
                    layers: toWmsLayerName(layerName),
                    format: 'image/png',
                    transparent: true,
                    version: '1.1.1',
                    opacity: .95,
                    updateWhenIdle: true,
                    updateWhenZooming: false,
                    keepBuffer: 4,
                    tileSize: 512,
                    className: 'gis-wms-tile'
                });

                assetVectorLayers[layerName] = fallbackLayer;
                status.textContent = 'GeoServer perlahan — data dipaparkan melalui lapisan sandaran.';
                status.classList.add('is-ready');
                return fallbackLayer;
            })
            .finally(() => delete assetVectorRequests[layerName]);

        return assetVectorRequests[layerName];
    }

    document.querySelectorAll('input[data-unused-vector-layer]').forEach(input => {
        input.addEventListener('change', async function () {
            const option = this.closest('.gis-layer-option');
            const layerName = this.dataset.vectorLayer;

            if (!this.checked) {
                const layer = assetVectorLayers[layerName];
                if (layer && gisMap.hasLayer(layer)) {
                    gisMap.removeLayer(layer);
                }
                option?.classList.remove('is-active');
                return;
            }

            try {
                option?.classList.add('is-loading');
                option?.classList.remove('has-error');
                const layer = await unusedClusterAssetLayer(layerName);

                if (this.checked && !gisMap.hasLayer(layer)) {
                    layer.addTo(gisMap);
                }
                option?.classList.add('is-active');
            } catch (error) {
                this.checked = false;
                option?.classList.add('has-error');
            } finally {
                option?.classList.remove('is-loading');
            }
        });

        if (input.checked) {
            const option = input.closest('.gis-layer-option');
            option?.classList.add('is-loading');

            unusedClusterAssetLayer(input.dataset.vectorLayer)
                .then(layer => {
                    layer.addTo(gisMap);
                    option?.classList.add('is-active');
                })
                .catch(() => {
                    input.checked = false;
                    option?.classList.add('has-error');
                })
                .finally(() => option?.classList.remove('is-loading'));
        }
    });

    function loadAssetVectorLayer() {
        if (assetVectorLayer) return Promise.resolve(assetVectorLayer);

        status.textContent = '';

        assetVectorLayer = L.tileLayer.wms(wmsUrl, {
            layers: toWmsLayerName(vectorAsset),
            format: 'image/png',
            transparent: true,
            version: '1.1.1',
            opacity: .95,
            updateWhenIdle: false,
            updateWhenZooming: true,
            updateInterval: 80,
            keepBuffer: 0,
            className: 'gis-wms-tile'
        });

        assetVectorLayer.on('load', function () {
            status.textContent = '';
            status.classList.add('is-ready');
        });

        assetVectorLayer.on('tileerror', function () {
            status.textContent = '';
            status.classList.add('has-error');
        });

        return Promise.resolve(assetVectorLayer);
    }

    document.querySelectorAll('input[data-vector-layer]').forEach(input => {
        input.addEventListener('change', async function () {
            const option = this.closest('.gis-layer-option');

            if (!this.checked) {
                if (assetVectorLayer && gisMap.hasLayer(assetVectorLayer)) {
                    gisMap.removeLayer(assetVectorLayer);
                }
                option?.classList.remove('is-active');
                return;
            }

            try {
                option?.classList.add('is-loading');
                option?.classList.remove('has-error');
                const layer = await loadAssetVectorLayer();

                if (this.checked && !gisMap.hasLayer(layer)) {
                    layer.addTo(gisMap);
                }
                option?.classList.add('is-active');
            } catch (error) {
                this.checked = false;
                option?.classList.add('has-error');
            } finally {
                option?.classList.remove('is-loading');
            }
        });

        if (input.checked) {
            const option = input.closest('.gis-layer-option');
            option?.classList.add('is-loading');

            loadAssetVectorLayer()
                .then(layer => {
                    layer.addTo(gisMap);
                    option?.classList.add('is-active');
                })
                .catch(() => {
                    input.checked = false;
                    option?.classList.add('has-error');
                })
                .finally(() => option?.classList.remove('is-loading'));
        }
    });

    refreshCompositeLayer();

    gisMap.on('mousemove', function (event) {
        document.getElementById('longitude').textContent = event.latlng.lng.toFixed(6);
        document.getElementById('latitude').textContent = event.latlng.lat.toFixed(6);
    });

    document.getElementById('homeMap').addEventListener('click', () => {
        gisMap.setView(defaultView, defaultZoom);
    });

    document.getElementById('zoomIn').addEventListener('click', () => gisMap.zoomIn());
    document.getElementById('zoomOut').addEventListener('click', () => gisMap.zoomOut());
    document.getElementById('clearMap').addEventListener('click', () => gisMap.closePopup());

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

    document.getElementById('locateMap').addEventListener('click', function () {
        gisMap.locate({ setView: true, maxZoom: 16 });
    });

    const toggleLayerPanel = document.getElementById('toggleLayerPanel');
    const layerPanel = document.getElementById('layerPanel');

    toggleLayerPanel.addEventListener('change', function () {
        layerPanel.classList.toggle('show', this.checked);
    });

    gisMap.on('zoomstart', function () {
        status.textContent = 'Melaras paparan data mengikut zoom...';
    });

    gisMap.on('zoomend', function () {
        compositeLayer?.redraw();
        assetVectorLayer?.redraw();
    });
</script>

</body>
</html>
