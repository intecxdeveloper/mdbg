<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')
    <title>Smart License GIS</title>

    @vite([
        'resources/css/app.css',
        'resources/css/dashboard.css',
        'resources/css/facility.css',
        'resources/css/license.css'
    ])

    @include('partials.map-asset-config')

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
</head>

<body class="license-gis-page min-h-screen bg-slate-50 pt-24">
    @include('license.partials.navbar')

    <main class="max-w-7xl mx-auto px-6 py-8">
        <section class="license-gis-heading">
            <div>
                <p class="license-eyebrow">Smart License GIS</p>
                <h1>Taburan Premis Perniagaan</h1>
                <p>Pantau lokasi, kategori dan status premis perniagaan dalam kawasan pentadbiran MDBG.</p>
            </div>

            <div class="license-gis-actions">
                <label class="license-layer-switch">
                    <input id="licenseLayerToggle" type="checkbox" checked>
                    <span></span>
                    <b>Lapisan Data</b>
                </label>

                <button id="licenseEpbtButton" type="button">
                    <i data-lucide="refresh-cw"></i>
                    <span>ePBT</span>
                </button>
            </div>
        </section>

        <section class="license-gis-map-card">
            <div class="license-gis-map-stage">
                <div class="license-gis-toolbar">
                    <button id="licenseBasemapButton" type="button" title="Jenis peta" aria-expanded="false" aria-controls="licenseBasemapMenu">
                        <i data-lucide="map"></i>
                    </button>
                    <button id="licenseHomeButton" type="button" title="Paparan asal">
                        <i data-lucide="home"></i>
                    </button>
                    <button id="licenseZoomInButton" type="button" title="Zoom masuk">
                        <i data-lucide="zoom-in"></i>
                    </button>
                    <button id="licenseZoomOutButton" type="button" title="Zoom keluar">
                        <i data-lucide="zoom-out"></i>
                    </button>
                    <button id="licenseSearchFocusButton" type="button" title="Fokus carian">
                        <i data-lucide="search"></i>
                    </button>
                    <button id="licenseLocateButton" type="button" title="Lokasi semasa">
                        <i data-lucide="map-pin"></i>
                    </button>
                </div>

                <div id="licenseBasemapMenu" class="license-basemap-menu hidden" role="radiogroup" aria-label="Jenis peta">
                    <label><input type="radio" name="licenseBasemap" value="osm"><span>OSM</span></label>
                    <label><input type="radio" name="licenseBasemap" value="terrain"><span>Google Terrain</span></label>
                    <label><input type="radio" name="licenseBasemap" value="satellite" checked><span>Google Satellite</span></label>
                </div>

                <div id="licenseMapLegend" class="license-gis-legend gis-angular-legend">
                    <div class="license-legend-header">
                        <h2>Lapisan Data</h2>
                        <button id="licenseLegendCollapse" type="button" aria-label="Tutup legenda">
                            <i data-lucide="chevron-down" id="licenseLegendArrow"></i>
                        </button>
                    </div>
                    <div id="licenseLegendBody" class="license-legend-body">
                        <label class="gis-layer-row">
                            <input id="licenseBusinessToggle" type="checkbox" class="legend-checkbox" checked>
                            <img src="{{ asset('images/map/pelesenan.png') }}" class="w-7 h-7 object-contain" alt="">
                            <span class="font-bold">Perniagaan</span>
                        </label>

                        <div class="license-legend-group">
                            <p class="license-legend-group-title">Status Lesen</p>
                            <div class="license-legend-group-items">
                                <label class="gis-layer-row compact">
                                    <input id="licenseStatusActiveToggle" type="checkbox" class="legend-checkbox">
                                    <img src="{{ asset('images/epbt_status_resit.png') }}" class="w-7 h-7 object-contain" alt="">
                                    <span>Lesen masih sah</span>
                                </label>
                                <label class="gis-layer-row compact">
                                    <input id="licenseStatusTamatToggle" type="checkbox" class="legend-checkbox">
                                    <img src="{{ asset('images/epbt_status_tertunggak.png') }}" class="w-7 h-7 object-contain" alt="">
                                    <span>Lesen tamat tempoh</span>
                                </label>
                            </div>
                        </div>

                        <label class="gis-layer-row">
                            <input id="licenseRoadToggle" type="checkbox" class="legend-checkbox">
                            <span class="font-bold">Jalan MDBG</span>
                        </label>

                        <label class="gis-layer-row">
                            <input id="licenseRiverToggle" type="checkbox" class="legend-checkbox">
                            <span class="legend-line" style="background:#4c8de8;"></span>
                            <span class="font-bold">Sungai</span>
                        </label>

                        <div class="license-legend-group">
                            <p class="license-legend-group-title">Sempadan</p>
                            <div class="license-legend-group-items">
                                <label class="gis-layer-row compact">
                                    <input id="licenseStateToggle" type="checkbox" class="legend-checkbox">
                                    <span>Negeri</span>
                                </label>
                                <label class="gis-layer-row compact">
                                    <input id="licenseDistrictToggle" type="checkbox" class="legend-checkbox">
                                    <span>Daerah</span>
                                </label>
                                <label class="gis-layer-row compact">
                                    <input id="licenseMukimToggle" type="checkbox" class="legend-checkbox" checked>
                                    <span>Mukim</span>
                                </label>
                                <label class="gis-layer-row compact">
                                    <input id="licenseAreaToggle" type="checkbox" class="legend-checkbox" checked>
                                    <span>Kawasan Operasi</span>
                                </label>
                                <label class="gis-layer-row compact">
                                    <input id="licenseTamanToggle" type="checkbox" class="legend-checkbox">
                                    <span>Taman MDBG</span>
                                </label>
                            </div>
                        </div>

                        <div class="license-legend-group">
                            <p class="license-legend-group-title">Guna Tanah</p>
                            <div class="license-legend-group-items">
                                <label class="gis-layer-row compact">
                                    <input id="licenseSemasaToggle" type="checkbox" class="legend-checkbox">
                                    <span>Semasa</span>
                                </label>
                                <label class="gis-layer-row compact">
                                    <input id="licenseZoningToggle" type="checkbox" class="legend-checkbox">
                                    <span>Zoning</span>
                                </label>
                                <label class="gis-layer-row compact">
                                    <input id="licenseNdcdbToggle" type="checkbox" class="legend-checkbox">
                                    <span>NDCDB Lot</span>
                                </label>
                            </div>
                        </div>

                    </div>
                </div>

                <div id="licenseGisMap"></div>

                <div class="license-coordinate-card">
                    <div>Longitud : <span id="licenseLongitude">-</span></div>
                    <div>Latitud : <span id="licenseLatitude">-</span></div>
                </div>
            </div>
        </section>

        <section class="license-gis-table-card">
            <div class="license-gis-table-toolbar">
                <div class="license-gis-search">
                    <input id="licensePremisSearch" type="search" placeholder="Carian Data">
                    <button id="licenseClearSearch" type="button" aria-label="Kosongkan carian">
                        <i data-lucide="x"></i>
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="license-gis-table">
                    <thead>
                        <tr>
                            <th>Nama Syarikat</th>
                            <th>Alamat</th>
                            <th>Kategori</th>
                            <th>Taman</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>
                    <tbody id="licensePremisTableBody"></tbody>
                </table>
            </div>

            <div class="license-gis-pagination">
                <label>
                    Item setiap halaman:
                    <select id="licenseRowsPerPage">
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="25">25</option>
                    </select>
                </label>
                <span id="licenseResultText">0 - 0 daripada 0</span>
                <button id="licensePrevPage" type="button" aria-label="Halaman sebelumnya"><i data-lucide="chevron-left"></i></button>
                <button id="licenseNextPage" type="button" aria-label="Halaman seterusnya"><i data-lucide="chevron-right"></i></button>
            </div>
        </section>
    </main>

    <div id="pelesenanEpbtModal" class="license-epbt-modal" aria-hidden="true">
        <div class="license-epbt-backdrop" data-epbt-close></div>
        <section class="license-epbt-dialog" role="dialog" aria-modal="true" aria-labelledby="pelesenanEpbtTitle">
            <div class="license-epbt-header">
                <h2 id="pelesenanEpbtTitle">Maklumat Tambahan Premis Perniagaan</h2>
                <button type="button" class="license-epbt-close" data-epbt-close aria-label="Tutup">&times;</button>
            </div>
            <div id="licenseEpbtLoader" class="license-epbt-loader hidden">Memuatkan...</div>
            <div id="licenseEpbtNoData" class="license-epbt-empty hidden">Harap Maaf, Tiada Rekod Ditemui!</div>
            <div id="licenseEpbtData" class="license-epbt-body">
                <table>
                    <tr><th>No. Akaun</th><td id="epbt_no_akaun">-</td></tr>
                    <tr><th>Nama Syarikat</th><td id="epbt_nama_syrkt">-</td></tr>
                    <tr><th>Rujukan Fail</th><td id="epbt_ruj_fail">-</td></tr>
                    <tr><th>Alamat Premis</th><td id="epbt_almt_premis">-</td></tr>
                    <tr><th>Nama Pemilik</th><td id="epbt_nama_pmlk">-</td></tr>
                    <tr><th>Tarikh Mula</th><td id="epbt_trkh_mula">-</td></tr>
                    <tr><th>Tarikh Tamat</th><td id="epbt_trkh_tamat">-</td></tr>
                    <tr><th>Amaun Tunggakan (RM)</th><td id="epbt_amaun_tungg">-</td></tr>
                    <tr><th>Status</th><td id="epbt_status">-</td></tr>
                    <tr><th>Amaun (RM)</th><td id="epbt_amaun_lesen">-</td></tr>
                    <tr><th>Nilai Tahunan (RM)</th><td id="epbt_nilai_tahun">-</td></tr>
                </table>
            </div>
        </section>
    </div>

    <script>
        window.licenseData = @json($licenseData ?? []);
    </script>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @include('partials.leaflet-wms-helpers')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            lucide.createIcons();

            const initialView = { center: [4.5975, 101.0901], zoom: 10 };
            const gisConfig = window.licenseData?.gisConfig || {};
            const geoserverURL = gisConfig.geoserverURL || 'http://175.139.242.50/geoserver/MDBG/wms';
            const epbtURL = (gisConfig.epbtURL || 'http://175.139.242.50/epbtMDBG').replace(/\/$/, '');
            const imageURL = (gisConfig.imageURL || 'http://175.139.242.50/smartx_mdbg_img').replace(/\/$/, '');
            const mapAssetBase = (gisConfig.mapAssetBase || window.mapAssetBase || @json(rtrim(asset('images/map'), '/'))).replace(/\/$/, '');
            const statusSahIconUrl = @json(asset('images/epbt_status_resit.png'));
            const statusTamatIconUrl = @json(asset('images/epbt_status_tertunggak.png'));
            const transparentTile = 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=';
            const premisRows = normalisePremis(window.licenseData?.premis || []);
            const statusLesenRows = unwrapStatusLesenRows(window.licenseData?.statusLesenGis);
            const mapCard = document.querySelector('.license-gis-map-card');
            let allRows = premisRows;
            let filteredRows = [...allRows];
            let currentPage = 1;
            let perPage = 5;
            const markers = new Map();
            const wmsLayers = {};
            const statusGroups = {
                Active: L.layerGroup(),
                Tamat: L.layerGroup()
            };
            const premisMarkerGroup = L.layerGroup();
            const mapMaxZoom = window.MdbgLeafletWms?.DEFAULT_MAX_ZOOM || 24;

            const map = L.map('licenseGisMap', { zoomControl: false, maxZoom: mapMaxZoom }).setView(initialView.center, initialView.zoom);
            window.MdbgLeafletWms?.applyMapMaxZoom(map);

            if (!map.getPane('statusPane')) {
                map.createPane('statusPane');
                map.getPane('statusPane').style.zIndex = 450;
                map.getPane('statusPane').style.pointerEvents = 'none';
            }
            const baseLayers = {
                osm: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors',
                    maxZoom: mapMaxZoom,
                    maxNativeZoom: 19,
                    errorTileUrl: transparentTile
                }),
                terrain: L.tileLayer('https://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', {
                    attribution: '&copy; Google',
                    maxZoom: mapMaxZoom,
                    maxNativeZoom: 20,
                    subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
                    errorTileUrl: transparentTile
                }),
                satellite: L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
                    attribution: '&copy; Google',
                    maxZoom: mapMaxZoom,
                    maxNativeZoom: 20,
                    subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
                    errorTileUrl: transparentTile
                })
            };
            let activeBase = baseLayers.satellite.addTo(map);

            const wmsOptions = window.MdbgLeafletWms
                ? window.MdbgLeafletWms.baseTileWmsOptions({ errorTileUrl: transparentTile })
                : {
                    format: 'image/png',
                    transparent: true,
                    version: '1.1.1',
                    tiled: true,
                    uppercase: true,
                    maxZoom: mapMaxZoom,
                    maxNativeZoom: mapMaxZoom,
                    errorTileUrl: transparentTile
                };

            // Layer names/styles mirrored from Angular map-layer.ts (license-gis)
            // Perniagaan uses clickable Leaflet markers so popups work.
            // Do not also add WMS MDBG:pelesenan — that paints a second unclickable duplicate.
            const definitions = {
                jalan: { layers: 'MDBG:Jalan_MDBG', styles: '' },
                sungai: { layers: 'MDBG:Sungai_MDBG', styles: 'MDBG_Sungai' },
                negeri: { layers: 'MDBG:Daerah_Perak', styles: 'MDBG:Sempadan_negeri' },
                daerah: { layers: 'MDBG:Daerah_MDBG', styles: '' },
                mukim: { layers: 'MDBG:Mukim_MDBG', styles: '' },
                kawasan: { layers: 'MDBG:kaw_oper_shp', styles: '' },
                taman: { layers: 'MDBG:Taman_MDBG', styles: '' },
                semasa: { layers: 'MDBG:Gunatanah_Semasa', styles: 'gunatanah_semasa' },
                zoning: { layers: 'MDBG:gunatanah_zoning_shp', styles: '' },
                ndcdb: { layers: 'MDBG:LOT_NDCDB_MDBG', styles: '' }
            };

            Object.entries(definitions).forEach(function ([key, def]) {
                if (key === 'ndcdb' && window.MdbgLeafletWms) {
                    wmsLayers[key] = window.MdbgLeafletWms.createNdcdbLayer(map, geoserverURL, {
                        layers: def.layers,
                        styles: def.styles || ''
                    });
                    return;
                }

                wmsLayers[key] = L.tileLayer.wms(geoserverURL, {
                    ...wmsOptions,
                    layers: def.layers,
                    styles: def.styles || ''
                });
            });

            L.control.zoom({ position: 'bottomright' }).addTo(map);
            addPremisMarkers(allRows);
            addStatusLesenMarkers(statusLesenRows);
            bindLayerGroupToggle('licenseBusinessToggle', premisMarkerGroup, true);
            setTimeout(function () { map.invalidateSize(); }, 250);

            map.on('mousemove', function (event) {
                document.getElementById('licenseLongitude').textContent = event.latlng.lng.toFixed(6);
                document.getElementById('licenseLatitude').textContent = event.latlng.lat.toFixed(6);
            });

            document.getElementById('licenseLayerToggle')?.addEventListener('change', function () {
                document.getElementById('licenseMapLegend')?.classList.toggle('hidden', !this.checked);
            });

            document.getElementById('licenseLegendCollapse')?.addEventListener('click', function () {
                document.getElementById('licenseLegendBody')?.classList.toggle('hidden');
                document.getElementById('licenseLegendArrow')?.classList.toggle('rotate-180');
            });

            bindStatusToggle('licenseStatusActiveToggle', 'Active');
            bindStatusToggle('licenseStatusTamatToggle', 'Tamat');
            bindWmsToggle('licenseRoadToggle', 'jalan');
            bindWmsToggle('licenseRiverToggle', 'sungai');
            bindWmsToggle('licenseStateToggle', 'negeri');
            bindWmsToggle('licenseDistrictToggle', 'daerah');
            bindWmsToggle('licenseMukimToggle', 'mukim', true);
            bindWmsToggle('licenseAreaToggle', 'kawasan', true);
            bindWmsToggle('licenseTamanToggle', 'taman');
            bindWmsToggle('licenseSemasaToggle', 'semasa');
            bindWmsToggle('licenseZoningToggle', 'zoning');
            bindWmsToggle('licenseNdcdbToggle', 'ndcdb');

            document.getElementById('licenseHomeButton')?.addEventListener('click', function () {
                map.setView(initialView.center, initialView.zoom);
            });
            document.getElementById('licenseZoomInButton')?.addEventListener('click', function () { map.zoomIn(); });
            document.getElementById('licenseZoomOutButton')?.addEventListener('click', function () { map.zoomOut(); });
            document.getElementById('licenseSearchFocusButton')?.addEventListener('click', function () {
                document.getElementById('licensePremisSearch')?.focus();
            });
            document.getElementById('licenseLocateButton')?.addEventListener('click', function () {
                map.locate({ setView: true, maxZoom: 16 });
            });
            map.on('locationerror', function () {
                alert('Lokasi semasa tidak dapat dikesan.');
            });

            const basemapButton = document.getElementById('licenseBasemapButton');
            const basemapMenu = document.getElementById('licenseBasemapMenu');

            basemapButton?.addEventListener('click', function (event) {
                event.stopPropagation();
                basemapMenu.classList.toggle('hidden');
                basemapButton.setAttribute('aria-expanded', basemapMenu.classList.contains('hidden') ? 'false' : 'true');
            });
            basemapMenu?.addEventListener('click', function (event) {
                event.stopPropagation();
            });
            document.addEventListener('click', function () {
                basemapMenu?.classList.add('hidden');
                basemapButton?.setAttribute('aria-expanded', 'false');
            });
            document.querySelectorAll('input[name="licenseBasemap"]').forEach(function (input) {
                input.addEventListener('change', function () {
                    if (!input.checked || !baseLayers[input.value]) {
                        return;
                    }
                    map.removeLayer(activeBase);
                    activeBase = baseLayers[input.value].addTo(map);
                    activeBase.bringToBack();
                });
            });

            document.getElementById('licenseEpbtButton')?.addEventListener('click', function () {
                location.reload();
            });
            document.getElementById('licensePremisSearch')?.addEventListener('input', applySearch);
            document.getElementById('licenseClearSearch')?.addEventListener('click', function () {
                document.getElementById('licensePremisSearch').value = '';
                applySearch();
            });
            document.getElementById('licenseRowsPerPage')?.addEventListener('change', function () {
                perPage = parseInt(this.value, 10);
                currentPage = 1;
                renderTable();
            });
            document.getElementById('licensePrevPage')?.addEventListener('click', function () {
                if (currentPage > 1) {
                    currentPage -= 1;
                    renderTable();
                }
            });
            document.getElementById('licenseNextPage')?.addEventListener('click', function () {
                const maxPage = Math.max(1, Math.ceil(filteredRows.length / perPage));
                if (currentPage < maxPage) {
                    currentPage += 1;
                    renderTable();
                }
            });

            document.querySelectorAll('[data-epbt-close]').forEach(function (el) {
                el.addEventListener('click', closeLicensingEpbtModal);
            });

            window.get_pelesenan_epbt = getLicensingEpbt;

            renderTable();

            function bindWmsToggle(id, key, defaultOn) {
                const toggle = document.getElementById(id);
                if (!toggle || !wmsLayers[key]) {
                    return;
                }
                if (defaultOn || toggle.checked) {
                    toggle.checked = true;
                    map.addLayer(wmsLayers[key]);
                }
                toggle.addEventListener('change', function () {
                    if (this.checked) {
                        map.addLayer(wmsLayers[key]);
                    } else {
                        map.removeLayer(wmsLayers[key]);
                    }
                });
            }

            function bindLayerGroupToggle(id, layerGroup, defaultOn) {
                const toggle = document.getElementById(id);
                if (!toggle || !layerGroup) {
                    return;
                }
                if (defaultOn || toggle.checked) {
                    toggle.checked = true;
                    if (!map.hasLayer(layerGroup)) {
                        map.addLayer(layerGroup);
                    }
                } else if (map.hasLayer(layerGroup)) {
                    map.removeLayer(layerGroup);
                }
                toggle.addEventListener('change', function () {
                    if (this.checked) {
                        map.addLayer(layerGroup);
                    } else {
                        map.removeLayer(layerGroup);
                    }
                });
            }

            function bindStatusToggle(id, status) {
                const toggle = document.getElementById(id);
                toggle?.addEventListener('change', function () {
                    if (this.checked) {
                        map.addLayer(statusGroups[status]);
                        if (map.hasLayer(premisMarkerGroup) && typeof premisMarkerGroup.bringToFront === 'function') {
                            premisMarkerGroup.bringToFront();
                        }
                    } else {
                        map.removeLayer(statusGroups[status]);
                    }
                });
            }

            function applySearch() {
                const query = (document.getElementById('licensePremisSearch')?.value || '').toLowerCase().trim();
                filteredRows = allRows.filter(function (row) {
                    return `${row.name} ${row.address} ${row.category} ${row.taman}`.toLowerCase().includes(query);
                });
                currentPage = 1;
                renderTable();
            }

            function renderTable() {
                const tbody = document.getElementById('licensePremisTableBody');
                const result = document.getElementById('licenseResultText');
                const prev = document.getElementById('licensePrevPage');
                const next = document.getElementById('licenseNextPage');
                const total = filteredRows.length;
                const maxPage = Math.max(1, Math.ceil(total / perPage));
                currentPage = Math.min(currentPage, maxPage);
                const start = total === 0 ? 0 : ((currentPage - 1) * perPage) + 1;
                const end = Math.min(total, currentPage * perPage);
                const rows = filteredRows.slice(start - 1, end);

                tbody.innerHTML = rows.map(function (row) {
                    return `
                        <tr>
                            <td>${escapeHtml(row.name)}</td>
                            <td>${escapeHtml(row.address)}</td>
                            <td>${escapeHtml(row.category)}</td>
                            <td>${escapeHtml(row.taman)}</td>
                            <td>
                                <div class="license-row-actions">
                                    <button type="button" data-license-action="view" data-id="${row.id}" title="Lihat">
                                        <i data-lucide="eye"></i>
                                    </button>
                                    <button type="button" data-license-action="zoom" data-id="${row.id}" title="Fokus peta">
                                        <i data-lucide="refresh-cw"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');

                result.textContent = `${start} - ${end} daripada ${total}`;
                prev.disabled = currentPage <= 1;
                next.disabled = currentPage >= maxPage;

                tbody.querySelectorAll('[data-license-action]').forEach(function (button) {
                    button.addEventListener('click', function () {
                        focusPremis(parseInt(button.dataset.id, 10));
                    });
                });

                lucide.createIcons();
            }

            function addPremisMarkers(rows) {
                const icon = L.icon({
                    iconUrl: `${mapAssetBase}/pelesenan.png`,
                    iconSize: [24, 30],
                    iconAnchor: [12, 30],
                    popupAnchor: [0, -28]
                });

                rows.forEach(function (row) {
                    if (!Number.isFinite(row.lat) || !Number.isFinite(row.lng)) {
                        return;
                    }

                    const photo = row.gambar
                        ? `<a href="${escapeHtml(imageURL + '/sml/' + row.gambar)}" target="_blank" rel="noopener">
                                <img src="${escapeHtml(imageURL + '/sml/' + row.gambar)}" alt="" class="license-popup-photo">
                           </a>`
                        : '';

                    const marker = L.marker([row.lat, row.lng], { icon }).bindPopup(`
                        <div class="license-popup license-popup-rich">
                            <div class="license-popup-grid">
                                <div>
                                    <strong>Maklumat Premis Perniagaan</strong>
                                    <p><b>Nama Syarikat:</b> ${escapeHtml(row.name)}</p>
                                    <p><b>No. Akaun:</b> ${escapeHtml(row.noAkaun)}</p>
                                    <p><b>Jenis Lesen:</b> ${escapeHtml(row.jenisLesen)}</p>
                                    <p><b>Jenis Premis:</b> ${escapeHtml(row.taman)}</p>
                                    <p><b>Alamat:</b> ${escapeHtml(row.address)}</p>
                                </div>
                                <div class="license-popup-side">
                                    ${photo}
                                    <button type="button" class="license-more-info-btn" data-no-akaun="${escapeAttr(row.noAkaun)}">
                                        <u>Maklumat Tambahan</u>
                                    </button>
                                </div>
                            </div>
                        </div>
                    `);

                    premisMarkerGroup.addLayer(marker);
                    markers.set(row.id, marker);
                });

                premisMarkerGroup.off('click');
                map.on('popupopen', function (event) {
                    const button = event.popup?.getElement()?.querySelector('[data-no-akaun]');
                    if (!button || button.dataset.bound === '1') {
                        return;
                    }
                    button.dataset.bound = '1';
                    button.addEventListener('click', function () {
                        getLicensingEpbt(button.getAttribute('data-no-akaun') || '');
                    });
                });
            }

            function unwrapStatusLesenRows(payload) {
                if (Array.isArray(payload)) {
                    return payload;
                }

                if (!payload || typeof payload !== 'object') {
                    return [];
                }

                if (Array.isArray(payload.data)) {
                    return payload.data;
                }

                if (Array.isArray(payload.items)) {
                    return payload.items;
                }

                const values = Object.values(payload);
                return values.length && values.every(function (item) {
                    return item && typeof item === 'object' && !Array.isArray(item);
                }) ? values : [];
            }

            function licenseAkaunKeys(value) {
                const raw = String(value || '').trim().toUpperCase().replace(/\s+/g, '');
                if (!raw || raw === '-') {
                    return [];
                }
                const digits = raw.replace(/\D/g, '');
                const digitsShort = digits.replace(/^0+/, '') || digits;
                return Array.from(new Set([raw, digits, digitsShort].filter(Boolean)));
            }

            function addStatusLesenMarkers(rows) {
                const icons = {
                    Active: createStatusLegendIcon(statusSahIconUrl),
                    Tamat: createStatusLegendIcon(statusTamatIconUrl)
                };
                const premisByAkaun = new Map();

                allRows.forEach(function (row) {
                    if (!Number.isFinite(row.lat) || !Number.isFinite(row.lng)) {
                        return;
                    }
                    licenseAkaunKeys(row.noAkaun).forEach(function (key) {
                        if (!premisByAkaun.has(key)) {
                            premisByAkaun.set(key, { lat: row.lat, lng: row.lng });
                        }
                    });
                });

                rows.forEach(function (item) {
                    const status = resolveLicenseStatus(item);
                    const keys = licenseAkaunKeys(item.no_akaun || item.noAkaun || item.akaun || '');
                    const matched = keys.map(function (key) {
                        return premisByAkaun.get(key);
                    }).find(Boolean) || null;

                    // Prefer the pelesenan pin location so status never floats alone.
                    const lat = matched ? matched.lat : parseFloat(item.latitude ?? item.lat);
                    const lng = matched ? matched.lng : parseFloat(item.longitude ?? item.long ?? item.lng);

                    if (!Number.isFinite(lat) || !Number.isFinite(lng) || !icons[status]) {
                        return;
                    }

                    statusGroups[status].addLayer(L.marker([lat, lng], {
                        icon: icons[status],
                        pane: 'statusPane',
                        keyboard: false,
                        interactive: false
                    }));
                });
            }

            function resolveLicenseStatus(item) {
                const raw = String(item.status_lesen || item.status || '').trim().toLowerCase();

                if (['aktif', 'active', 'sah', 'masih sah', 'valid'].includes(raw)) {
                    return 'Active';
                }

                if (['tamat', 'expired', 'tamat tempoh', 'tidak sah'].includes(raw)) {
                    return 'Tamat';
                }

                const expiry = parseLicenseDate(item.tarikh_tamat || item.trkh_tamat || item.tamat);
                if (expiry) {
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);
                    return expiry >= today ? 'Active' : 'Tamat';
                }

                return '';
            }

            function parseLicenseDate(value) {
                if (!value) {
                    return null;
                }

                const text = String(value).trim();
                const iso = Date.parse(text);
                if (!Number.isNaN(iso)) {
                    const date = new Date(iso);
                    date.setHours(0, 0, 0, 0);
                    return date;
                }

                const parts = text.match(/^(\d{1,2})[\/\-.](\d{1,2})[\/\-.](\d{2,4})$/);
                if (!parts) {
                    return null;
                }

                const day = parseInt(parts[1], 10);
                const month = parseInt(parts[2], 10) - 1;
                let year = parseInt(parts[3], 10);
                if (year < 100) {
                    year += 2000;
                }

                const date = new Date(year, month, day);
                date.setHours(0, 0, 0, 0);
                return Number.isNaN(date.getTime()) ? null : date;
            }

            function createStatusLegendIcon(url) {
                return L.divIcon({
                    className: 'license-status-icon',
                    html: `<img src="${url}" alt="" width="40" height="40" draggable="false">`,
                    iconSize: [40, 40],
                    iconAnchor: [20, 32]
                });
            }

            function focusPremis(id) {
                const row = allRows.find(function (item) { return item.id === id; });
                const marker = markers.get(id);

                if (!row || !marker) {
                    return;
                }

                if (!map.hasLayer(premisMarkerGroup)) {
                    map.addLayer(premisMarkerGroup);
                    const toggle = document.getElementById('licenseBusinessToggle');
                    if (toggle) toggle.checked = true;
                }

                mapCard?.scrollIntoView({
                    behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
                    block: 'start'
                });
                map.setView([row.lat, row.lng], 17);
                marker.openPopup();

                window.setTimeout(function () {
                    map.invalidateSize();
                    map.setView([row.lat, row.lng], 17);
                    marker.openPopup();
                }, 450);
            }

            function getLicensingEpbt(noAkaun) {
                const modal = document.getElementById('pelesenanEpbtModal');
                const loader = document.getElementById('licenseEpbtLoader');
                const gotData = document.getElementById('licenseEpbtData');
                const noData = document.getElementById('licenseEpbtNoData');

                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                loader.classList.remove('hidden');
                gotData.classList.remove('hidden');
                noData.classList.add('hidden');

                ['epbt_no_akaun','epbt_nama_syrkt','epbt_ruj_fail','epbt_almt_premis','epbt_nama_pmlk','epbt_trkh_mula','epbt_trkh_tamat','epbt_amaun_tungg','epbt_status','epbt_amaun_lesen','epbt_nilai_tahun']
                    .forEach(function (id) {
                        document.getElementById(id).textContent = '-';
                    });

                fetch(epbtURL + '/get_pelesenan_epbt.php?noakaun=' + encodeURIComponent(noAkaun), {
                    headers: { 'Accept': 'application/json' }
                })
                    .then(function (response) { return response.json(); })
                    .then(function (data) {
                        loader.classList.add('hidden');
                        const row = Array.isArray(data) ? data[0] : null;
                        if (!row) {
                            gotData.classList.add('hidden');
                            noData.classList.remove('hidden');
                            return;
                        }

                        document.getElementById('epbt_no_akaun').textContent = row.no_akaun ?? '-';
                        document.getElementById('epbt_nama_syrkt').textContent = row.nama_syarikat ?? '-';
                        document.getElementById('epbt_ruj_fail').textContent = row.ruj_fail ?? '-';
                        document.getElementById('epbt_almt_premis').textContent = row.alamat_premis ?? '-';
                        document.getElementById('epbt_nama_pmlk').textContent = row.nama_pemilik ?? '-';
                        document.getElementById('epbt_trkh_mula').textContent = row.tarikh_mula ?? '-';
                        document.getElementById('epbt_trkh_tamat').textContent = row.tarikh_tamat ?? '-';
                        document.getElementById('epbt_amaun_tungg').textContent = row.amaun_tunggak ?? '-';
                        document.getElementById('epbt_status').textContent = row.status ?? '-';
                        document.getElementById('epbt_amaun_lesen').textContent = row.amaun_lesen ?? '-';
                        document.getElementById('epbt_nilai_tahun').textContent = row.nilai_tahunan ?? '-';
                    })
                    .catch(function () {
                        loader.classList.add('hidden');
                        gotData.classList.add('hidden');
                        noData.classList.remove('hidden');
                    });
            }

            function closeLicensingEpbtModal() {
                const modal = document.getElementById('pelesenanEpbtModal');
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
            }

            function normalisePremis(items) {
                return Array.isArray(items) ? items.map(function (item, index) {
                    const addressParts = [
                        item.almt_syrkt,
                        item.jln_syrkt,
                        item.pskd_syrkt,
                        item.dae_syrkt,
                        item.neg_syrkt
                    ].filter(function (value) {
                        return value !== null && value !== undefined && String(value).trim() !== '';
                    });

                    return {
                        id: index + 1,
                        name: item.nam_syrkt || item.nama_syarikat || item.nama || item.name || 'Premis Perniagaan',
                        noAkaun: item.no_akaun || item.noAkaun || '',
                        jenisLesen: item.kete_lesen || item.jenis_lesen || item.kate_lsn || '-',
                        address: addressParts.length ? addressParts.join(', ') : (item.alamat || item.address || '-'),
                        category: item.kate_lsn || item.kategori || item.category || 'Lesen Perniagaan',
                        taman: item.lok_syrkt || item.taman || item.nam_tmn || '-',
                        gambar: item.gambar_1 || item.gambar || null,
                        lat: parseFloat(item.lat ?? item.latitude ?? item.LAT ?? item.y),
                        lng: parseFloat(item.long ?? item.lng ?? item.longitude ?? item.LNG ?? item.x)
                    };
                }).filter(function (row) {
                    return row.name;
                }) : [];
            }

            function escapeHtml(value) {
                return String(value ?? '-')
                    .replaceAll('&', '&amp;')
                    .replaceAll('<', '&lt;')
                    .replaceAll('>', '&gt;')
                    .replaceAll('"', '&quot;')
                    .replaceAll("'", '&#039;');
            }

            function escapeAttr(value) {
                return String(value ?? '')
                    .replaceAll('&', '&amp;')
                    .replaceAll('"', '&quot;')
                    .replaceAll("'", '&#039;');
            }
        });
    </script>
</body>

</html>
