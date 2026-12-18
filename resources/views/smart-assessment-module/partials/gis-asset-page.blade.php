<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.lock-page-zoom')
    <title>{{ $pageTitle ?? 'Smart Assessment GIS' }}</title>

    @vite([
        'resources/css/smartassessment.css',
        'resources/css/smartassessment-gis.css'
    ])

    @include('partials.map-asset-config')

    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
    @include('partials.leaflet-wms-helpers')
    <style>
        .map-toolbox button[data-tool="edit-point"] { position: relative; }
        .map-toolbox button[data-tool="edit-point"] span {
            position: absolute;
            left: calc(100% + 10px);
            top: 50%;
            transform: translateY(-50%);
            padding: 6px 10px;
            border-radius: 6px;
            background: #fff;
            color: #0f172a;
            font-size: 12px;
            font-weight: 700;
            line-height: 1;
            white-space: nowrap;
            box-shadow: 0 8px 18px rgba(15, 23, 42, .18);
            opacity: 0;
            pointer-events: none;
        }
        .map-toolbox button[data-tool="edit-point"]:hover span,
        .map-toolbox button[data-tool="edit-point"].is-active span { opacity: 1; }
        .map-toolbox button[data-tool="edit-point"].is-active { background: #0f4c81; color: #fff; }
        #smartGisMap.is-editing-points { cursor: crosshair; }
        .assessment-gis-table-card { margin-top: 1.75rem; background: #fff; border: 1px solid #e8eef6; border-radius: 24px; box-shadow: 0 14px 40px #0f4c8114; overflow: hidden; }
        .assessment-gis-table-toolbar { display: flex; justify-content: flex-end; padding: 1.25rem; border-bottom: 1px solid #eef2f7; }
        .assessment-gis-search { position: relative; width: min(360px, 100%); }
        .assessment-gis-search input { width: 100%; height: 42px; padding: 0 2.55rem 0 .95rem; border: 1px solid #d8e2ef; border-radius: 12px; background: #fff; color: #334155; font-size: .9rem; font-weight: 600; outline: none; }
        .assessment-gis-search input:focus { border-color: #0F4C81; box-shadow: 0 0 0 4px rgba(15,76,129,.1); }
        .assessment-gis-search > button { position: absolute; top: 50%; right: .35rem; width: 32px; height: 32px; display: grid; place-items: center; transform: translateY(-50%); border: 0; border-radius: 9px; background: transparent; color: #0f172a; }
        .assessment-search-suggest { position: absolute; top: calc(100% + 6px); left: 0; right: 0; z-index: 40; max-height: 260px; overflow: auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 16px 32px rgba(15,23,42,.14); }
        .assessment-search-suggest button { display: flex; flex-direction: column; gap: 2px; width: 100%; padding: .7rem .9rem; border: 0; border-bottom: 1px solid #f1f5f9; background: #fff; text-align: left; cursor: pointer; }
        .assessment-search-suggest button:hover { background: #f8fafc; }
        .assessment-search-suggest strong { color: #0F4C81; font-size: .88rem; }
        .assessment-search-suggest span { color: #64748b; font-size: .78rem; }
        .assessment-gis-table { width: 100%; border-collapse: collapse; }
        .assessment-gis-table th, .assessment-gis-table td { padding: 1rem 1.25rem; border-bottom: 1px solid #eef2f7; text-align: left; vertical-align: top; color: #0f172a; font-size: .92rem; }
        .assessment-gis-table th { background: #f8fafc; font-weight: 800; }
        .assessment-gis-table td { font-weight: 600; line-height: 1.55; }
        .assessment-row-actions { display: flex; align-items: center; gap: .35rem; }
        .assessment-row-actions button { width: 40px; height: 40px; display: grid; place-items: center; border: 0; border-radius: 9px; background: #0F6FFF; color: #fff; }
        .assessment-row-actions button[data-assess-action="delete"] { background: #dc2626; }
        .assessment-row-actions button[data-assess-action="edit"] { background: #0F4C81; }
        .assessment-gis-pagination { display: flex; align-items: center; justify-content: flex-end; gap: 1.2rem; padding: 1.15rem 1.25rem; color: #64748b; font-size: .88rem; font-weight: 600; }
        .assessment-gis-pagination button { width: 36px; height: 36px; display: grid; place-items: center; border: 1px solid #e2e8f0; border-radius: 10px; background: #fff; }
        .assessment-gis-pagination button:disabled { opacity: .4; }
        .assessment-edit-form { display: grid; gap: .85rem; padding: 1.1rem 1.25rem 1.4rem; }
        .assessment-edit-form label { display: grid; gap: .35rem; color: #334155; font-size: .82rem; font-weight: 700; }
        .assessment-edit-form input { height: 40px; padding: 0 .8rem; border: 1px solid #d8e2ef; border-radius: 10px; font-weight: 600; }
        .assessment-edit-coords { display: grid; grid-template-columns: 1fr 1fr; gap: .8rem; }
        .assessment-edit-actions { display: flex; justify-content: flex-end; gap: .7rem; margin-top: .4rem; }
        .assessment-edit-cancel, .assessment-edit-save { height: 40px; padding: 0 1.1rem; border: 0; border-radius: 10px; font-weight: 700; cursor: pointer; }
        .assessment-edit-cancel { background: #e2e8f0; color: #334155; }
        .assessment-edit-save { background: #0F4C81; color: #fff; }
        .assessment-edit-dialog { max-width: 560px; }
    </style>
</head>

<body class="min-h-screen">

@include('smart-assessment-module.partials.navbarsmart')

<div class="smart-gis-layout">
    @include('smart-assessment-module.partials.gis-sidebar')

    <main class="smart-gis-main">
        <div class="smart-gis-header">
            <div>
                <h2>{{ strtoupper($title ?? 'Taburan Premis Taksiran') }}</h2>
                <p id="smartGisDataStatus" class="gis-data-status"></p>
            </div>

            <div class="smart-gis-actions">
                <label class="layer-switch">
                    <input id="layerPanelSwitch" type="checkbox">
                    <span></span>
                    <strong>Lapisan Data</strong>
                </label>

                <button type="button" class="epbt-btn" id="reloadAssessmentData">
                    <i data-lucide="refresh-cw"></i>
                    <span>ePBT</span>
                </button>
            </div>
        </div>

        <div class="smart-map-card">
            <div id="smartGisMap"></div>

            <div class="map-toolbox">
                <button type="button" data-tool="layers"><i data-lucide="map"></i></button>
                <button type="button" data-tool="home" title="Paparan asal"><i data-lucide="home"></i></button>
                <button type="button" data-tool="zoom-in"><i data-lucide="zoom-in"></i></button>
                <button type="button" data-tool="zoom-out"><i data-lucide="zoom-out"></i></button>
                <button type="button" data-tool="edit-point" title="Edit point taksiran" aria-pressed="false">
                    <i data-lucide="pencil"></i>
                    <span>Edit point taksiran</span>
                </button>
                <button type="button" data-tool="search" title="Carian"><i data-lucide="search"></i></button>
                <button type="button" data-tool="pin"><i data-lucide="map-pin"></i></button>
            </div>

            <div id="smartBasemapPanel" class="smart-basemap-panel">
                <label>
                    <input type="radio" name="smartBasemap" value="osm">
                    <span>OSM</span>
                </label>
                <label>
                    <input type="radio" name="smartBasemap" value="terrain">
                    <span>Google Terrain</span>
                </label>
                <label>
                    <input type="radio" name="smartBasemap" value="satellite" checked>
                    <span>Google Satellite</span>
                </label>
            </div>

            <div id="smartSearchPanel" class="smart-search-panel" hidden>
                <label class="smart-search-label" for="smartGisSearchInput">Carian Premis Taksiran</label>
                <div class="smart-search-row">
                    <input id="smartGisSearchInput" type="search" placeholder="No. akaun, nama pemilik, atau alamat" autocomplete="off">
                    <button id="smartGisSearchButton" type="button" title="Cari">
                        <i data-lucide="search"></i>
                    </button>
                </div>
                <p id="smartGisSearchHint" class="smart-search-hint">Cari no. akaun, nama pemilik atau alamat harta.</p>
                <div id="smartGisSearchResults" class="smart-search-results" hidden></div>
            </div>

            <aside id="layerPanel" class="smart-layer-panel">
                <h3>Lapisan Data</h3>

                <div class="layer-group">
                    <strong>Smart Assessment</strong>
                    <label>
                        <input type="checkbox" data-layer="assessment" checked>
                        <img src="{{ asset('images/map/penilaian.png') }}" class="legend-img-taksiran" alt="Taksiran" width="22" height="28">
                        Taksiran <small id="smartGisTaksiranCount"></small>
                    </label>
                    <label>
                        <input type="checkbox" data-layer="status_b">
                        <span class="legend-dot status-bil"></span> Status Bil
                    </label>
                    <label>
                        <input type="checkbox" data-layer="status_r">
                        <span class="legend-dot status-resit"></span> Status Resit
                    </label>
                    <label>
                        <input type="checkbox" data-layer="status_t">
                        <span class="legend-dot status-tertunggak"></span> Status Tertunggak
                    </label>
                    <label>
                        <input type="checkbox" data-layer="status_j">
                        <span class="legend-dot status-jurnal"></span> Status Jurnal
                    </label>
                    <label><input type="checkbox" data-layer="cbk"> <span class="legend-dot cbk"></span> CBK</label>
                </div>

                <div class="layer-group">
                    <label><input type="checkbox" data-layer="jalan_mdbg"> <b>Jalan MDBG</b></label>
                    <label><input type="checkbox" data-layer="sungai"> <span class="legend-line river"></span><b>Sungai</b></label>
                </div>

                <div class="layer-group">
                    <strong>Sempadan</strong>
                    <label><input type="checkbox" data-layer="negeri"> <span class="legend-outline negeri"></span> Negeri</label>
                    <label><input type="checkbox" data-layer="daerah"> <span class="legend-outline daerah"></span> Daerah</label>
                    <label><input type="checkbox" data-layer="mukim"> Mukim</label>
                    <label><input type="checkbox" data-layer="kawasan_operasi"> <span class="legend-outline operasi"></span> Kawasan Operasi</label>
                    <label><input type="checkbox" data-layer="taman"> <span class="legend-outline taman"></span> Taman MDBG</label>
                </div>

                <div class="layer-group">
                    <strong>Guna Tanah</strong>
                    <label><input type="checkbox" data-layer="guna_semasa"> Semasa</label>
                    <label><input type="checkbox" data-layer="guna_zoning"> Zoning</label>
                    <label><input type="checkbox" data-layer="lot_ndcdb"> <span class="legend-outline lot"></span> Lot NDCDB</label>
                </div>

            </aside>

            <div id="coordinateBox" class="coordinate-box">
                Longitud: 101.0411<br>
                Latitud: 4.4696
            </div>
        </div>

        <section class="assessment-gis-table-card">
            <div class="assessment-gis-table-toolbar">
                <div class="assessment-gis-search">
                    <input id="assessmentPremisSearch" type="search" placeholder="Carian Data" autocomplete="off">
                    <button id="assessmentClearSearch" type="button" aria-label="Kosongkan carian">
                        <i data-lucide="x"></i>
                    </button>
                    <div id="assessmentSearchSuggest" class="assessment-search-suggest" hidden></div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="assessment-gis-table">
                    <thead>
                        <tr>
                            <th>No. Akaun</th>
                            <th>Nama Pemilik</th>
                            <th>Alamat</th>
                            <th>Kategori</th>
                            <th>Taman</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>
                    <tbody id="assessmentPremisTableBody"></tbody>
                </table>
            </div>

            <div class="assessment-gis-pagination">
                <label>
                    Item setiap halaman:
                    <select id="assessmentRowsPerPage">
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="25">25</option>
                    </select>
                </label>
                <span id="assessmentResultText">0 - 0 daripada 0</span>
                <button id="assessmentPrevPage" type="button" aria-label="Halaman sebelumnya"><i data-lucide="chevron-left"></i></button>
                <button id="assessmentNextPage" type="button" aria-label="Halaman seterusnya"><i data-lucide="chevron-right"></i></button>
            </div>
        </section>
    </main>
</div>

<div id="statusToastStack" class="status-toast-stack" aria-live="polite" aria-atomic="false"></div>

<div id="penilaianEpbtModal" class="assessment-epbt-modal" aria-hidden="true">
    <div class="assessment-epbt-backdrop" data-epbt-close></div>
    <section class="assessment-epbt-dialog" role="dialog" aria-modal="true">
        <div class="assessment-epbt-header">
            <h2>Maklumat Tambahan Premis Taksiran</h2>
            <button type="button" class="assessment-epbt-close" data-epbt-close aria-label="Tutup">&times;</button>
        </div>
        <div id="assessmentEpbtLoader" class="assessment-epbt-loader hidden">Memuatkan...</div>
        <div id="assessmentEpbtNoData" class="assessment-epbt-empty hidden">Harap Maaf, Tiada Rekod Ditemui!</div>
        <div id="assessmentEpbtData" class="assessment-epbt-body">
            <table>
                <tr><th>No. Akaun</th><td id="epbt_no_akaun">-</td></tr>
                <tr><th>Rujukan Fail</th><td id="epbt_rujukan_fail">-</td></tr>
                <tr><th>Alamat Harta</th><td id="epbt_alamat_harta">-</td></tr>
                <tr><th>Nama Pemilik</th><td id="epbt_nama_pemilik">-</td></tr>
                <tr><th>Alamat Surat</th><td id="epbt_alamat_surat">-</td></tr>
                <tr><th>No. Tel. Pemilik</th><td id="epbt_no_tel1">-</td></tr>
                <tr><th>No. Hakmilik</th><td id="epbt_no_hakmilik">-</td></tr>
                <tr><th>No. PT / No. Lot</th><td id="epbt_no_pt_lot">-</td></tr>
                <tr><th>Kadar (%)</th><td id="epbt_kadar">-</td></tr>
                <tr><th>Cukai Taksiran (RM)</th><td id="epbt_cukai_taksiran1">-</td></tr>
                <tr><th>Jumlah Tunggakan (RM)</th><td id="epbt_jumlah_tunggakan">-</td></tr>
                <tr><th>Status Bayaran</th><td id="epbt_status_bayaran">-</td></tr>
                <tr><th>Status CBK</th><td id="epbt_status_cbk">-</td></tr>
                <tr><th>Nilai Tahunan (RM)</th><td id="epbt_nilai_tahunan">-</td></tr>
            </table>
        </div>
    </section>
</div>

<div id="assessmentEditModal" class="assessment-epbt-modal" aria-hidden="true">
    <div class="assessment-epbt-backdrop" data-edit-close></div>
    <section class="assessment-epbt-dialog assessment-edit-dialog" role="dialog" aria-modal="true" aria-labelledby="assessmentEditTitle">
        <div class="assessment-epbt-header">
            <h2 id="assessmentEditTitle">Edit Premis Taksiran</h2>
            <button type="button" class="assessment-epbt-close" data-edit-close aria-label="Tutup">&times;</button>
        </div>
        <form id="assessmentEditForm" class="assessment-edit-form">
            <input type="hidden" name="record_id" id="edit_record_id">
            <label>No. Akaun<input name="no_akaun" id="edit_no_akaun" required></label>
            <label>Nama Pemilik<input name="nam_pmlk" id="edit_nam_pmlk"></label>
            <label>Alamat Harta<input name="almt_hrt" id="edit_almt_hrt"></label>
            <label>Jalan<input name="jln_hrt" id="edit_jln_hrt"></label>
            <label>Taman / Kawasan<input name="kwsn_hrt" id="edit_kwsn_hrt"></label>
            <label>Kategori<input name="kate_tak" id="edit_kate_tak"></label>
            <label>No. Lot<input name="no_lot" id="edit_no_lot"></label>
            <label>No. Hakmilik<input name="no_hkmlk" id="edit_no_hkmlk"></label>
            <div class="assessment-edit-coords">
                <label>Latitud<input name="lat" id="edit_lat" type="number" step="0.000001"></label>
                <label>Longitud<input name="lng" id="edit_lng" type="number" step="0.000001"></label>
            </div>
            <div class="assessment-edit-actions">
                <button type="button" class="assessment-edit-cancel" data-edit-close>Batal</button>
                <button type="submit" class="assessment-edit-save">Simpan</button>
            </div>
        </form>
    </section>
</div>

@php
    $activeLayers = $activeLayers ?? ['assessment'];
    // Must be absolute (include /smartcity_new) — relative /smartassessment/... 404s under the app subdirectory.
    $penilaianEpbtUrl = url('/smartassessment/data/penilaian-epbt');
@endphp

@include('partials.kawasan-operasi-filter')
@include('partials.lot-snap-filter')

<script>
    lucide.createIcons();

    const defaultCenter = [4.4696, 101.0411];
    const assessmentLayerUrl = @json(route('smartassessment.data.layer', ['layer' => 'penilaian']));
    const assessmentSearchUrl = @json(route('smartassessment.data.search'));
    const statusBayaranGisUrl = @json(route('smartassessment.data.status-bayaran-gis'));
    const kawasanOperasiUrl = @json(route('smartassessment.data.kawasan-operasi'));
    const lotSnapUrl = @json(route('smartassessment.data.lot-snap'));
    const saveTaksiranPointUrl = @json(route('smartassessment.data.taksiran-point'));
    const assessmentPremisUpdateUrl = @json(url('/smartassessment/data/premis'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const penilaianEpbtUrl = @json($penilaianEpbtUrl);
    const assessmentDirectWfsUrl = @json(config('services.mdbg.geoserver_wfs_url'));
    const assessmentWmsUrl = @json(config('services.mdbg.geoserver_wms_url'));
    const epbtURL = @json(rtrim((string) config('services.mdbg.epbt_url', 'http://175.139.242.50/epbtMDBG'), '/'));
    const imageURL = @json(rtrim((string) config('services.mdbg.image_url', 'http://175.139.242.50/smartx_mdbg_img'), '/'));

    const wmsDefinitions = {
        cbk: { layers: 'MDBG:CBK', styles: 'CBK_Icon' },
        jalan_mdbg: { layers: 'MDBG:Jalan_MDBG', styles: '' },
        sungai: { layers: 'MDBG:Sungai_MDBG', styles: 'MDBG_Sungai' },
        negeri: { layers: 'MDBG:Daerah_Perak', styles: 'MDBG:Sempadan_negeri' },
        daerah: { layers: 'MDBG:Daerah_MDBG', styles: '' },
        mukim: { layers: 'MDBG:Mukim_MDBG', styles: '' },
        kawasan_operasi: { layers: 'MDBG:kaw_oper_shp', styles: '' },
        taman: { layers: 'MDBG:Taman_MDBG', styles: '' },
        guna_semasa: { layers: 'MDBG:Gunatanah_Semasa', styles: 'gunatanah_semasa' },
        guna_zoning: { layers: 'MDBG:gunatanah_zoning_shp', styles: '' },
        lot_ndcdb: { layers: 'MDBG:LOT_NDCDB_MDBG', styles: '' }
    };

    const map = L.map('smartGisMap', {
        zoomControl: false,
        maxZoom: window.MdbgLeafletWms?.DEFAULT_MAX_ZOOM || 24
    }).setView(defaultCenter, 11);
    window.MdbgLeafletWms?.applyMapMaxZoom(map);

    const baseMaps = {
        osm: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: window.MdbgLeafletWms?.DEFAULT_MAX_ZOOM || 24,
            maxNativeZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }),
        terrain: L.tileLayer('https://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', {
            maxZoom: window.MdbgLeafletWms?.DEFAULT_MAX_ZOOM || 24,
            maxNativeZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; Google'
        }),
        satellite: L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
            maxZoom: window.MdbgLeafletWms?.DEFAULT_MAX_ZOOM || 24,
            maxNativeZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; Google'
        })
    };

    let activeBaseMap = 'satellite';
    baseMaps.satellite.addTo(map);

    L.control.scale({ imperial: false, metric: true, position: 'bottomleft' }).addTo(map);

    // Status circles sit behind the normal taksiran pin icons.
    if (!map.getPane('statusPane')) {
        map.createPane('statusPane');
        map.getPane('statusPane').style.zIndex = 450;
    }

    const assessmentCluster = L.markerClusterGroup({
        chunkedLoading: true,
        chunkInterval: 180,
        chunkDelay: 35,
        maxClusterRadius: 36,
        spiderfyOnMaxZoom: true,
        showCoverageOnHover: false,
        iconCreateFunction(cluster) {
            return L.divIcon({
                html: `<span>${cluster.getChildCount()}</span>`,
                className: 'smart-assessment-cluster',
                iconSize: [42, 42]
            });
        }
    });

    const statusColors = {
        B: '#2563eb',
        R: '#16a34a',
        T: '#ef4444',
        J: '#38bdf8'
    };

    const statusLabels = {
        B: 'Bil',
        R: 'Resit',
        T: 'Tertunggak',
        J: 'Jurnal'
    };

    // Status bayaran is a real map layer: large colour circle with taksiran pin inside.
    const createStatusClusterGroup = (color) => L.markerClusterGroup({
        chunkedLoading: true,
        chunkInterval: 100,
        chunkDelay: 30,
        maxClusterRadius: 50,
        spiderfyOnMaxZoom: false,
        showCoverageOnHover: false,
        disableClusteringAtZoom: 15,
        iconCreateFunction(cluster) {
            const count = cluster.getChildCount();
            const size = count > 500 ? 48 : count > 100 ? 42 : 36;
            return L.divIcon({
                className: 'smart-status-cluster',
                html: `<div style="width:${size}px;height:${size}px;border-radius:999px;background:${color};border:2px solid #fff;color:#fff;font:800 11px/1 DM Sans,sans-serif;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 10px rgba(15,23,42,.3)">${count.toLocaleString('en-US')}</div>`,
                iconSize: [size, size]
            });
        }
    });

    const statusGroups = {
        B: createStatusClusterGroup(statusColors.B),
        R: createStatusClusterGroup(statusColors.R),
        T: createStatusClusterGroup(statusColors.T),
        J: createStatusClusterGroup(statusColors.J)
    };

    const statusItemsByCode = { B: [], R: [], T: [], J: [] };
    const statusBuilt = { B: false, R: false, T: false, J: false };
    const statusBuildPromises = { B: null, R: null, T: null, J: null };
    const statusReady = { B: false, R: false, T: false, J: false };
    const statusMarkersByAkaun = { B: new Map(), R: new Map(), T: new Map(), J: new Map() };
    const statusItemByAkaun = new Map();
    let gisStatusItems = [];
    let hydrateTunggakanBusy = false;
    const statusLayerCode = {
        status_b: 'B',
        status_r: 'R',
        status_t: 'T',
        status_j: 'J'
    };

    // Taksiran coordinates by No. Akaun — status circles snap to these.
    const assessmentCoordByAkaun = new Map();
    const searchableAssessments = [];
    const searchableByAkaun = new Map();

    const taksiranIconUrl = @json(asset('images/map/penilaian.png'));
    const cbkIconUrl = @json(asset('images/map/cbk.png'));

    function createStatusBadgeIcon(code) {
        const color = statusColors[code];
        // Anchor near bottom so the circle sits under the pin body/tip.
        return L.divIcon({
            className: 'taksiran-status-icon',
            html: `<div style="
                    width:40px;
                    height:40px;
                    border-radius:999px;
                    background:${color};
                    border:3px solid #ffffff;
                    box-shadow:0 3px 10px rgba(15,23,42,.35);
                "></div>`,
            iconSize: [40, 40],
            iconAnchor: [20, 32]
        });
    }

    const statusBadgeIcons = {
        B: createStatusBadgeIcon('B'),
        R: createStatusBadgeIcon('R'),
        T: createStatusBadgeIcon('T'),
        J: createStatusBadgeIcon('J')
    };

    function createAssessmentIcon(isCbk) {
        const pinUrl = isCbk ? cbkIconUrl : taksiranIconUrl;
        return L.icon({
            iconUrl: pinUrl,
            iconSize: [30, 38],
            iconAnchor: [15, 38],
            popupAnchor: [0, -36]
        });
    }

    const wmsOptions = window.MdbgLeafletWms
        ? window.MdbgLeafletWms.baseTileWmsOptions()
        : {
            format: 'image/png',
            transparent: true,
            version: '1.1.1',
            tiled: true,
            uppercase: true,
            maxZoom: 24,
            maxNativeZoom: 24
        };

    const layers = {
        assessment: assessmentCluster,
        status_b: statusGroups.B,
        status_r: statusGroups.R,
        status_t: statusGroups.T,
        status_j: statusGroups.J
    };

    Object.entries(wmsDefinitions).forEach(([key, def]) => {
        if (key === 'lot_ndcdb' && window.MdbgLeafletWms) {
            // Viewport GetMap — stays visible on the final max-zoom scroll.
            layers[key] = window.MdbgLeafletWms.createNdcdbLayer(map, assessmentWmsUrl, {
                layers: def.layers,
                styles: def.styles || ''
            });
            return;
        }

        layers[key] = L.tileLayer.wms(assessmentWmsUrl, {
            ...wmsOptions,
            layers: def.layers,
            styles: def.styles || ''
        });
    });

    const activeLayers = @json($activeLayers);
    const statusElement = document.getElementById('smartGisDataStatus');
    const taksiranCountElement = document.getElementById('smartGisTaksiranCount');
    const assessmentCheckbox = document.querySelector('[data-layer="assessment"]');
    const reloadButton = document.getElementById('reloadAssessmentData');

    activeLayers.forEach((key) => {
        if (layers[key]) layers[key].addTo(map);
        const checkbox = document.querySelector(`[data-layer="${key}"]`);
        if (checkbox) checkbox.checked = true;
    });

    if (!map.hasLayer(assessmentCluster)) {
        assessmentCluster.addTo(map);
    }

    document.querySelectorAll('[data-layer]').forEach((checkbox) => {
        checkbox.addEventListener('change', async () => {
            const key = checkbox.dataset.layer;
            const layer = layers[key];
            if (!layer) return;

            const statusCode = statusLayerCode[key];
            if (statusCode) {
                if (checkbox.checked) {
                    if (!statusBuilt[statusCode]) {
                        statusElement.textContent = `Memuatkan Status ${statusLabels[statusCode]}...`;
                        checkbox.disabled = true;
                        try {
                            await ensureStatusLayerBuilt(statusCode);
                        } finally {
                            checkbox.disabled = false;
                        }
                        statusElement.textContent = '';
                    }

                    if (!map.hasLayer(layer)) {
                        layer.addTo(map);
                    }
                    syncStatusMarkersToTaksiran();
                    // Keep taksiran pins above status circles.
                    if (map.hasLayer(assessmentCluster) && typeof assessmentCluster.bringToFront === 'function') {
                        assessmentCluster.bringToFront();
                    }
                } else {
                    map.removeLayer(layer);
                }
                return;
            }

            checkbox.checked ? layer.addTo(map) : map.removeLayer(layer);
        });
    });

    const layerPanel = document.getElementById('layerPanel');
    document.getElementById('layerPanelSwitch').addEventListener('change', (event) => {
        layerPanel.classList.toggle('show', event.target.checked);
    });

    document.querySelector('[data-tool="zoom-in"]').addEventListener('click', () => map.zoomIn());
    document.querySelector('[data-tool="zoom-out"]').addEventListener('click', () => map.zoomOut());
    document.querySelector('[data-tool="home"]').addEventListener('click', () => map.setView(defaultCenter, 11));

    const pointEditButton = document.querySelector('[data-tool="edit-point"]');
    const pointEditHint = 'Mod edit: zum dekat, seret pin taksiran. Atau klik pin, kemudian klik peta untuk letak semula.';
    let pointEditMode = false;
    let selectedEditMarker = null;
    let ignoreNextMapClick = false;

    function suppressMapClick() {
        ignoreNextMapClick = true;
        setTimeout(() => {
            ignoreNextMapClick = false;
        }, 0);
    }

    function syncTaksiranDragging() {
        assessmentCluster.eachLayer((marker) => {
            if (!marker?.dragging) return;
            marker.options.draggable = pointEditMode;
            if (pointEditMode && marker._map) {
                marker.dragging.enable();
                if (marker._icon) marker._icon.style.cursor = 'grab';
            } else {
                marker.dragging.disable();
                if (marker._icon) marker._icon.style.cursor = '';
            }
        });
    }

    function setPointEditMode(enabled) {
        pointEditMode = enabled;
        selectedEditMarker = null;
        pointEditButton?.classList.toggle('is-active', enabled);
        pointEditButton?.setAttribute('aria-pressed', enabled ? 'true' : 'false');
        map.getContainer().classList.toggle('is-editing-points', enabled);
        assessmentCluster.options.disableClusteringAtZoom = enabled ? 16 : null;
        if (typeof assessmentCluster.refreshClusters === 'function') {
            assessmentCluster.refreshClusters();
        }
        syncTaksiranDragging();
        statusElement.textContent = enabled ? pointEditHint : '';
    }

    function moveLinkedStatus(akaun, latlng) {
        const keys = [
            normalizeAkaunKey(akaun),
            normalizeAkaunKey(parsePenilaianAkaun(akaun))
        ];
        keys.forEach((key) => {
            if (!key || key === '-') return;
            assessmentCoordByAkaun.set(key, { lat: latlng.lat, lng: latlng.lng });
            ['B', 'R', 'T', 'J'].forEach((code) => {
                statusMarkersByAkaun[code]?.get(key)?.setLatLng(latlng);
            });
        });
    }

    function commitTaksiranPointMove(marker) {
        const akaun = marker._assessmentAkaun || '';
        const latlng = marker.getLatLng();
        if (!akaun || !latlng) return;

        window.MdbgLotSnap.rememberEdit(akaun, latlng.lat, latlng.lng);
        upsertSearchableAssessment({
            no_akaun: akaun,
            lat: latlng.lat,
            lng: latlng.lng,
            marker
        });
        moveLinkedStatus(akaun, latlng);
        if (typeof assessmentCluster.refreshClusters === 'function') {
            assessmentCluster.refreshClusters();
        }

        const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
        fetch(saveTaksiranPointUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                no_akaun: akaun,
                lat: latlng.lat,
                lng: latlng.lng
            })
        }).then((response) => {
            if (!response.ok) throw new Error('save');
            if (pointEditMode) statusElement.textContent = 'Titik taksiran dipindahkan.';
        }).catch(() => {
            statusElement.textContent = 'Titik dipindahkan pada peta, tetapi simpan gagal.';
        });
    }

    assessmentCluster.on('animationend', syncTaksiranDragging);
    assessmentCluster.on('spiderfied', (event) => {
        if (!pointEditMode) return;
        (event.markers || []).forEach((marker) => {
            marker.options.draggable = true;
            marker.dragging?.enable();
            if (marker._icon) marker._icon.style.cursor = 'grab';
        });
    });

    map.on('click', (event) => {
        if (!pointEditMode || !selectedEditMarker) return;
        if (ignoreNextMapClick) {
            ignoreNextMapClick = false;
            return;
        }
        selectedEditMarker.setLatLng(event.latlng);
        commitTaksiranPointMove(selectedEditMarker);
    });

    pointEditButton?.addEventListener('click', (event) => {
        event.stopPropagation();
        setPointEditMode(!pointEditMode);
    });

    const smartBasemapPanel = document.getElementById('smartBasemapPanel');
    const smartBasemapButton = document.querySelector('[data-tool="layers"]');
    const smartSearchPanel = document.getElementById('smartSearchPanel');
    const smartSearchButton = document.querySelector('[data-tool="search"]');
    const smartGisSearchInput = document.getElementById('smartGisSearchInput');
    const smartGisSearchSubmit = document.getElementById('smartGisSearchButton');
    const smartGisSearchResults = document.getElementById('smartGisSearchResults');
    const smartGisSearchHint = document.getElementById('smartGisSearchHint');
    let searchRequestId = 0;
    let searchDebounceTimer = null;

    function setSmartBaseMap(type) {
        if (!baseMaps[type] || type === activeBaseMap) return;
        map.removeLayer(baseMaps[activeBaseMap]);
        activeBaseMap = type;
        baseMaps[activeBaseMap].addTo(map).bringToBack();
    }

    function positionFloatingPanel(panel, anchorButton) {
        if (!panel || !anchorButton) return;
        panel.style.top = `${anchorButton.offsetTop}px`;
        panel.style.left = `${anchorButton.offsetLeft + anchorButton.offsetWidth + 8}px`;
    }

    function closeSmartSearchPanel() {
        if (!smartSearchPanel) return;
        smartSearchPanel.hidden = true;
    }

    function openSmartSearchPanel() {
        if (!smartSearchPanel || !smartSearchButton) return;
        smartBasemapPanel?.classList.remove('show');
        positionFloatingPanel(smartSearchPanel, smartSearchButton);
        smartSearchPanel.hidden = false;
        smartGisSearchInput?.focus();
        enrichPemilikInView().catch(() => null);
    }

    smartBasemapButton.addEventListener('click', function (event) {
        event.stopPropagation();
        closeSmartSearchPanel();
        positionFloatingPanel(smartBasemapPanel, this);
        smartBasemapPanel.classList.toggle('show');
    });

    smartSearchButton?.addEventListener('click', function (event) {
        event.stopPropagation();
        if (smartSearchPanel?.hidden === false) {
            closeSmartSearchPanel();
            return;
        }
        openSmartSearchPanel();
        lucide.createIcons();
    });

    smartSearchPanel?.addEventListener('click', (event) => event.stopPropagation());
    smartBasemapPanel?.addEventListener('click', (event) => event.stopPropagation());

    document.addEventListener('click', () => {
        closeSmartSearchPanel();
        smartBasemapPanel?.classList.remove('show');
    });

    document.querySelectorAll('input[name="smartBasemap"]').forEach((input) => {
        input.addEventListener('change', function () {
            setSmartBaseMap(this.value);
        });
    });

    function buildSearchText(item) {
        return [
            item.no_akaun,
            item.nama_pemilik,
            item.alamat
        ].filter(Boolean).join(' ').toLowerCase();
    }

    function upsertSearchableAssessment(entry) {
        const keys = akaunLookupKeys(entry.no_akaun);
        if (!keys.length) return;

        const existing = keys.map((key) => searchableByAkaun.get(key)).find(Boolean);
        if (existing) {
            Object.assign(existing, entry, {
                record_id: entry.record_id || existing.record_id || null,
                nama_pemilik: entry.nama_pemilik || existing.nama_pemilik || '',
                alamat: entry.alamat || existing.alamat || '',
                almt_hrt: entry.almt_hrt || existing.almt_hrt || '',
                jln_hrt: entry.jln_hrt || existing.jln_hrt || '',
                kwsn_hrt: entry.kwsn_hrt || existing.kwsn_hrt || '',
                kate_tak: entry.kate_tak || entry.kategori || existing.kate_tak || '',
                no_lot: entry.no_lot || existing.no_lot || '',
                no_hkmlk: entry.no_hkmlk || existing.no_hkmlk || '',
                marker: entry.marker || existing.marker || null
            });
            existing.text = buildSearchText(existing);
            keys.forEach((key) => searchableByAkaun.set(key, existing));
            return existing;
        }

        const row = {
            record_id: entry.record_id || entry.id || null,
            no_akaun: entry.no_akaun || '',
            nama_pemilik: entry.nama_pemilik || '',
            alamat: entry.alamat || '',
            almt_hrt: entry.almt_hrt || '',
            jln_hrt: entry.jln_hrt || '',
            kwsn_hrt: entry.kwsn_hrt || '',
            kate_tak: entry.kate_tak || entry.kategori || '',
            no_lot: entry.no_lot || '',
            no_hkmlk: entry.no_hkmlk || '',
            lat: entry.lat,
            lng: entry.lng,
            marker: entry.marker || null,
            text: ''
        };
        row.text = buildSearchText(row);
        searchableAssessments.push(row);
        keys.forEach((key) => searchableByAkaun.set(key, row));
        return row;
    }

    function isBlankPemilik(value) {
        const text = String(value || '').trim();
        return text === '' || ['-', 'null', 'n/a', 'none'].includes(text.toLowerCase());
    }

    // Same lookup Maklumat Tambahan / popup use.
    async function fetchPemilikFromEpbt(noAkaun) {
        const row = await fetchEpbtRow(noAkaun);
        const nama = String(row?.nama_pemilik || '').trim();
        if (!nama || isBlankPemilik(nama)) return null;

        return {
            nama_pemilik: nama,
            alamat_harta: String(row?.alamat_harta || '').trim()
        };
    }

    function applyPemilikToItem(item, detail) {
        if (!item || !detail?.nama_pemilik || isBlankPemilik(detail.nama_pemilik)) return false;

        item.nama_pemilik = detail.nama_pemilik;
        if (detail.alamat_harta && (!item.alamat || item.alamat === '-' || isBlankPemilik(item.alamat))) {
            item.alamat = detail.alamat_harta;
        }
        item.text = buildSearchText(item);

        if (item.marker?.setPopupContent) {
            item.marker.setPopupContent(popupContent({
                properties: {
                    no_akaun: item.no_akaun,
                    nama_pemilik: item.nama_pemilik,
                    kategori: item.kate_tak || item.kategori || '-',
                    alamat: item.alamat,
                    gambar_1: item.gambar_1 || null
                }
            }));
        }

        return true;
    }

    function paintPemilikTableRow(rowIndex, item) {
        const tbody = document.getElementById('assessmentPremisTableBody');
        if (!tbody) return;
        const tr = tbody.querySelectorAll('tr[data-akaun]')[rowIndex];
        if (!tr) return;
        const namaCell = tr.querySelector('.assessment-nama-pemilik');
        const alamatCell = tr.querySelector('.assessment-alamat');
        if (namaCell) {
            namaCell.textContent = !isBlankPemilik(item.nama_pemilik) ? item.nama_pemilik : '-';
        }
        if (alamatCell && item.alamat) {
            alamatCell.textContent = item.alamat;
        }
    }

    // Exact same ePBT call as popup, one request per visible table row.
    async function enrichPemilikRows(rows) {
        const pending = [];
        (rows || []).forEach((item, index) => {
            if (item && isBlankPemilik(item.nama_pemilik)) {
                pending.push({ item, index });
            }
        });
        if (!pending.length) return false;

        let changed = false;
        await Promise.all(pending.map(async ({ item, index }) => {
            const detail = await fetchPemilikFromEpbt(item.no_akaun);
            if (!detail) {
                paintPemilikTableRow(index, item);
                return;
            }
            if (applyPemilikToItem(item, detail)) {
                changed = true;
            }
            paintPemilikTableRow(index, item);
        }));

        return changed;
    }

    async function enrichPemilikInView(limit = 60) {
        if (!searchableAssessments.length) return;

        const bounds = map.getBounds();
        const pending = searchableAssessments.filter((item) => {
            if (!isBlankPemilik(item.nama_pemilik)) return false;
            if (!Number.isFinite(item.lat) || !Number.isFinite(item.lng)) return false;
            return bounds.contains([item.lat, item.lng]);
        }).slice(0, limit);

        const changed = await enrichPemilikRows(pending);
        if (changed) {
            renderAssessmentTable({ skipEnrich: true });
        }
    }

    function filterLocalAssessments(query) {
        const needle = String(query || '').trim().toLowerCase();
        if (!needle) return [];

        const compactNeedle = needle.replace(/\s+/g, '');
        return searchableAssessments.filter((item) => {
            if (item.text.includes(needle)) return true;
            const akaun = normalizeAkaunKey(item.no_akaun).toLowerCase();
            return akaun.includes(compactNeedle);
        }).slice(0, 25);
    }

    async function fetchRemoteAssessments(query) {
        const response = await fetch(`${assessmentSearchUrl}?q=${encodeURIComponent(query)}`, {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        });

        if (!response.ok) {
            return [];
        }

        const payload = await response.json();
        return Array.isArray(payload.items) ? payload.items : [];
    }

    function mergeSearchResults(localRows, remoteRows) {
        const merged = new Map();

        localRows.forEach((item) => {
            const key = normalizeAkaunKey(item.no_akaun) || `${item.lat},${item.lng}`;
            merged.set(key, {
                no_akaun: item.no_akaun,
                nama_pemilik: item.nama_pemilik || '',
                alamat: item.alamat || '',
                lat: item.lat,
                lng: item.lng,
                marker: item.marker || null
            });
        });

        remoteRows.forEach((item) => {
            const key = normalizeAkaunKey(item.no_akaun) || `${item.lat},${item.lng}`;
            const existing = merged.get(key);
            if (existing) {
                existing.nama_pemilik = existing.nama_pemilik || item.nama_pemilik || '';
                existing.alamat = existing.alamat || item.alamat || '';
                if (!Number.isFinite(existing.lat)) existing.lat = parseFloat(item.lat);
                if (!Number.isFinite(existing.lng)) existing.lng = parseFloat(item.lng);
                return;
            }

            merged.set(key, {
                no_akaun: item.no_akaun || '',
                nama_pemilik: item.nama_pemilik || '',
                alamat: item.alamat || '',
                lat: parseFloat(item.lat),
                lng: parseFloat(item.lng),
                marker: searchableByAkaun.get(key)?.marker || null
            });
        });

        return Array.from(merged.values()).slice(0, 25);
    }

    function renderSearchResults(rows, query) {
        if (!smartGisSearchResults) return;

        if (!rows.length) {
            smartGisSearchResults.hidden = false;
            smartGisSearchResults.innerHTML = `<div class="smart-search-empty">Tiada padanan untuk "${escapeHtml(query)}".</div>`;
            smartGisSearchHint.textContent = 'Cuba no. akaun, sebahagian alamat, atau nama pemilik dalam kawasan paparan.';
            return;
        }

        smartGisSearchResults.hidden = false;
        smartGisSearchResults.innerHTML = rows.map((item, index) => `
            <button type="button" class="smart-search-result" data-search-index="${index}">
                <strong>${escapeHtml(item.no_akaun || '-')}</strong>
                <span>${escapeHtml(item.nama_pemilik || 'Nama pemilik tidak dimuatkan')}</span>
                <span>${escapeHtml(item.alamat || '-')}</span>
            </button>
        `).join('');

        smartGisSearchResults.querySelectorAll('[data-search-index]').forEach((button) => {
            button.addEventListener('click', () => {
                const item = rows[Number(button.getAttribute('data-search-index'))];
                if (item) {
                    focusSearchResult(item);
                }
            });
        });

        smartGisSearchHint.textContent = `${rows.length} keputusan dijumpai.`;
    }

    function goToPointAndPopup(latlng, marker = null, zoom = 18) {
        const target = L.latLng(latlng);
        if (!target || !Number.isFinite(target.lat) || !Number.isFinite(target.lng)) {
            return;
        }

        map.setView(target, zoom, { animate: false });
        if (marker) {
            marker.openPopup();
        }
    }

    function focusSearchResult(item) {
        const lat = parseFloat(item.lat);
        const lng = parseFloat(item.lng);
        if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
            window.alert('Koordinat premis tidak dijumpai.');
            return;
        }

        if (!map.hasLayer(assessmentCluster)) {
            map.addLayer(assessmentCluster);
            if (assessmentCheckbox) assessmentCheckbox.checked = true;
        }

        const openMarkerPopup = (marker) => {
            if (!marker) {
                goToPointAndPopup([lat, lng]);
                return;
            }

            const reveal = () => goToPointAndPopup(marker.getLatLng(), marker);

            if (typeof assessmentCluster.zoomToShowLayer === 'function') {
                assessmentCluster.zoomToShowLayer(marker, reveal);
            } else {
                reveal();
            }
        };

        const key = normalizeAkaunKey(item.no_akaun);
        const cached = key ? searchableByAkaun.get(key) : null;
        if (cached?.marker) {
            openMarkerPopup(cached.marker);
            closeSmartSearchPanel();
            return;
        }

        goToPointAndPopup([lat, lng]);
        closeSmartSearchPanel();
    }

    async function runAssessmentSearch(rawQuery) {
        const query = String(rawQuery || '').trim();
        const requestId = ++searchRequestId;

        if (!query) {
            if (smartGisSearchResults) {
                smartGisSearchResults.hidden = true;
                smartGisSearchResults.innerHTML = '';
            }
            smartGisSearchHint.textContent = 'Cari no. akaun, nama pemilik atau alamat harta.';
            return;
        }

        smartGisSearchHint.textContent = 'Mencari...';
        await enrichPemilikInView(query.replace(/\d/g, '').trim().length >= 3 ? 80 : 20);

        if (requestId !== searchRequestId) return;

        let localRows = filterLocalAssessments(query);
        let remoteRows = [];

        try {
            remoteRows = await fetchRemoteAssessments(query);
        } catch (error) {
            remoteRows = [];
        }

        if (requestId !== searchRequestId) return;

        // Name-like queries: also match pemilik enriched from EPBT after remote merge.
        const merged = mergeSearchResults(localRows, remoteRows).filter((item) => {
            const haystack = [
                item.no_akaun,
                item.nama_pemilik,
                item.alamat
            ].join(' ').toLowerCase();
            return haystack.includes(query.toLowerCase())
                || normalizeAkaunKey(item.no_akaun).toLowerCase().includes(query.replace(/\s+/g, '').toLowerCase());
        });

        renderSearchResults(merged, query);
    }

    smartGisSearchSubmit?.addEventListener('click', (event) => {
        event.preventDefault();
        event.stopPropagation();
        runAssessmentSearch(smartGisSearchInput?.value || '');
    });

    smartGisSearchInput?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            runAssessmentSearch(smartGisSearchInput.value);
        }

        if (event.key === 'Escape') {
            closeSmartSearchPanel();
        }
    });

    smartGisSearchInput?.addEventListener('input', () => {
        window.clearTimeout(searchDebounceTimer);
        searchDebounceTimer = window.setTimeout(() => {
            const value = smartGisSearchInput.value.trim();
            if (value.length >= 3) {
                runAssessmentSearch(value);
            }
        }, 350);
    });

    map.on('mousemove', (event) => {
        document.getElementById('coordinateBox').innerHTML =
            `Longitud: ${event.latlng.lng.toFixed(6)}<br>Latitud: ${event.latlng.lat.toFixed(6)}`;
    });

    document.querySelectorAll('[data-epbt-close]').forEach((el) => {
        el.addEventListener('click', closePenilaianEpbtModal);
    });

    window.get_penilaian_epbt = getPenilaianEpbt;

    map.on('moveend', () => {
        if (!gisStatusItems.length) return;
        hydrateTunggakanFromEpbt(gisStatusItems).catch(() => null);
    });

    // Event delegation — survives popup HTML refresh after nama pemilik loads.
    document.addEventListener('click', (event) => {
        const button = event.target?.closest?.('.assessment-more-info-btn');
        if (!button) return;
        event.preventDefault();
        event.stopPropagation();
        getPenilaianEpbt(button.getAttribute('data-no-akaun') || button.dataset.noAkaun || '');
    });

    function escapeHtml(value) {
        return String(value ?? '-')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function escapeAttr(value) {
        return escapeHtml(value).replaceAll('`', '');
    }

    function parsePenilaianAkaun(noAkaun) {
        const raw = String(noAkaun || '').trim();
        if (!raw) return '';
        const head = raw.split('-')[0] || raw;
        const parts = head.split('T');
        return (parts[1] || head).replace(/\D/g, '') || raw;
    }

    function normalizeAkaunKey(value) {
        return String(value || '')
            .trim()
            .toUpperCase()
            .replace(/\s+/g, '');
    }

    function akaunLookupKeys(noAkaun) {
        const raw = normalizeAkaunKey(noAkaun);
        if (!raw) return [];
        const head = raw.split('-')[0] || raw;
        const digits = normalizeAkaunKey(parsePenilaianAkaun(raw));
        const digitsShort = digits.replace(/^0+/, '') || digits;
        return Array.from(new Set([raw, head, digits, digitsShort].filter((key) => key && key !== '-')));
    }

    function registerAssessmentCoordinates(features) {
        assessmentCoordByAkaun.clear();

        features.forEach((feature) => {
            const akaunRaw = feature.properties?.no_akaun || '';
            // Prefer full akaun key so suffix variants keep their own pin.
            const full = normalizeAkaunKey(akaunRaw);
            if (full) {
                assessmentCoordByAkaun.set(full, {
                    lat: feature.lat,
                    lng: feature.lng
                });
            }
            akaunLookupKeys(akaunRaw).forEach((key) => {
                if (!key || assessmentCoordByAkaun.has(key)) return;
                assessmentCoordByAkaun.set(key, {
                    lat: feature.lat,
                    lng: feature.lng
                });
            });
        });
    }

    function resolveStatusLatLng(item) {
        const akaunRaw = item.no_akaun || item.noakaun || '';
        for (const key of akaunLookupKeys(akaunRaw)) {
            const matched = assessmentCoordByAkaun.get(key);
            if (matched) {
                return {
                    lat: matched.lat,
                    lng: matched.lng,
                    aligned: true
                };
            }
        }

        const lat = Number(item.lat ?? item.latitude);
        const lng = Number(item.lng ?? item.longitude ?? item.long);
        if (Number.isFinite(lat) && Number.isFinite(lng)) {
            return {
                lat,
                lng,
                aligned: false
            };
        }

        return null;
    }

    function resolveTaksiranLatLngForAkaun(noAkaun) {
        for (const key of akaunLookupKeys(noAkaun)) {
            const searchable = searchableByAkaun.get(key);
            if (searchable?.marker?.getLatLng) {
                return searchable.marker.getLatLng();
            }
            const matched = assessmentCoordByAkaun.get(key);
            if (matched) {
                return L.latLng(matched.lat, matched.lng);
            }
        }
        return null;
    }

    function syncStatusMarkersToTaksiran() {
        ['B', 'R', 'T', 'J'].forEach((code) => {
            statusItemsByCode[code].forEach((item) => {
                const latlng = resolveTaksiranLatLngForAkaun(item.no_akaun);
                if (!latlng) return;

                item.lat = latlng.lat;
                item.lng = latlng.lng;
                item.latitude = latlng.lat;
                item.longitude = latlng.lng;

                akaunLookupKeys(item.no_akaun).forEach((key) => {
                    const marker = statusMarkersByAkaun[code].get(key);
                    if (marker?.setLatLng) {
                        marker.setLatLng(latlng);
                    }
                });
            });

            if (typeof statusGroups[code].refreshClusters === 'function') {
                statusGroups[code].refreshClusters();
            }
        });
    }

    function popupContent(feature) {
        const properties = feature.properties || {};
        const photo = properties.gambar_1
            ? `<a href="${escapeAttr(imageURL + '/sma/penilaian' + properties.gambar_1)}" target="_blank" rel="noopener">
                    <img src="${escapeAttr(imageURL + '/sma/penilaian' + properties.gambar_1)}" alt="" class="assessment-popup-photo">
               </a>`
            : '';

        return `
            <div class="assessment-popup-rich">
                <div class="assessment-popup-grid">
                    <div>
                        <strong>Maklumat Premis Taksiran</strong>
                        <p><b>Nama Pemilik:</b> <span class="popup-nama-pemilik">${escapeHtml(properties.nama_pemilik || '-')}</span></p>
                        <p><b>No. Akaun:</b> ${escapeHtml(properties.no_akaun || '-')}</p>
                        <p><b>Kategori:</b> ${escapeHtml(properties.kategori || '-')}</p>
                        <p><b>Alamat:</b> ${escapeHtml(properties.alamat || '-')}</p>
                    </div>
                    <div>
                        ${photo}
                        <button type="button" class="assessment-more-info-btn" data-no-akaun="${escapeAttr(properties.no_akaun || '')}">
                            <u>Maklumat Tambahan</u>
                        </button>
                    </div>
                </div>
            </div>
        `;
    }

    function normalizeAssessmentFeature(feature) {
        if (feature.lat && feature.lng && feature.properties) {
            return feature;
        }

        const properties = feature.properties || {};
        const coordinates = feature.geometry?.coordinates || [];
        const lng = Number(coordinates[0] ?? properties.long);
        const lat = Number(coordinates[1] ?? properties.lat);

        if (!lat || !lng) {
            return null;
        }

        return {
            lat,
            lng,
            properties: {
                id: properties.id || properties.gid || properties.bil || '-',
                record_id: properties.id || properties.record_id || null,
                no_akaun: properties.no_akaun || '-',
                no_lot: properties.no_lot || '',
                no_hkmlk: properties.no_hkmlk || '',
                almt_hrt: properties.almt_hrt || '',
                jln_hrt: properties.jln_hrt || '',
                kwsn_hrt: properties.kwsn_hrt || '',
                alamat: [
                    properties.almt_hrt,
                    properties.jln_hrt,
                    properties.kwsn_hrt,
                    properties.dae_hrt,
                    properties.pskd_hrt,
                    properties.neg_hrt
                ].filter(Boolean).join(', '),
                kategori: properties.kate_tak || properties.kategori || '-',
                status_cbk: String(properties.status_cbk || properties.Status_CBK || properties.stat_cbk || '').trim().toUpperCase(),
                gambar_1: properties.gambar_1 || null,
                nama_pemilik: (!isBlankPemilik(properties.nama_pemilik) && properties.nama_pemilik)
                    || (!isBlankPemilik(properties.nam_pmlk) && properties.nam_pmlk)
                    || ''
            }
        };
    }

    function renderAssessmentFeatures(features) {
        const inOperasi = features
            .map(normalizeAssessmentFeature)
            .filter(Boolean)
            .filter((feature) => window.MdbgKawasanOperasi.isWithin(feature.lat, feature.lng));
        const displayFeatures = window.MdbgLotSnap.snapAccounts(inOperasi);
        const bounds = [];

        assessmentCluster.clearLayers();
        searchableAssessments.length = 0;
        searchableByAkaun.clear();
        registerAssessmentCoordinates(displayFeatures);

        displayFeatures.forEach((feature) => {
            const isCbk = String(feature.properties.status_cbk || '').toUpperCase() === 'Y';
            const marker = L.marker([feature.lat, feature.lng], {
                icon: createAssessmentIcon(isCbk),
                draggable: pointEditMode
            }).bindPopup(popupContent(feature), { maxWidth: 420 });

            marker._isCbk = isCbk;
            marker._assessmentAkaun = feature.properties.no_akaun || '';
            marker.on('click', (event) => {
                if (pointEditMode) {
                    L.DomEvent.stopPropagation(event);
                    suppressMapClick();
                    marker.closePopup();
                    selectedEditMarker = marker;
                    statusElement.textContent = 'Pin dipilih. Seret pin, atau klik peta untuk letak di lokasi baharu.';
                    return;
                }

                // Straight jump to the point; Leaflet opens the popup on click.
                map.setView(marker.getLatLng(), Math.max(map.getZoom(), 18), { animate: false });
            });
            marker.on('dragstart', () => {
                selectedEditMarker = marker;
                marker.closePopup();
            });
            marker.on('dragend', () => {
                suppressMapClick();
                commitTaksiranPointMove(marker);
            });

            marker._recordId = feature.properties.record_id || feature.properties.id || null;

            upsertSearchableAssessment({
                record_id: feature.properties.record_id || feature.properties.id || null,
                no_akaun: feature.properties.no_akaun,
                nama_pemilik: feature.properties.nama_pemilik || '',
                alamat: feature.properties.alamat || '',
                almt_hrt: feature.properties.almt_hrt || '',
                jln_hrt: feature.properties.jln_hrt || '',
                kwsn_hrt: feature.properties.kwsn_hrt || '',
                kate_tak: feature.properties.kategori || feature.properties.kate_tak || '',
                no_lot: feature.properties.no_lot || '',
                no_hkmlk: feature.properties.no_hkmlk || '',
                lat: feature.lat,
                lng: feature.lng,
                marker
            });

            marker.on('popupopen', async () => {
                if (pointEditMode) {
                    marker.closePopup();
                    return;
                }

                // Same ePBT fetch used for the list table.
                const detail = await fetchPemilikFromEpbt(feature.properties.no_akaun);
                if (!detail) return;

                const el = marker.getPopup()?.getElement()?.querySelector('.popup-nama-pemilik');
                if (el) {
                    el.textContent = detail.nama_pemilik;
                }

                const updated = upsertSearchableAssessment({
                    no_akaun: feature.properties.no_akaun,
                    nama_pemilik: detail.nama_pemilik,
                    alamat: detail.alamat_harta || feature.properties.alamat || '',
                    lat: feature.lat,
                    lng: feature.lng,
                    marker
                });
                applyPemilikToItem(updated, detail);
                renderAssessmentTable({ skipEnrich: true });
            });

            assessmentCluster.addLayer(marker);
            bounds.push([feature.lat, feature.lng]);
        });

        statusElement.textContent = pointEditMode ? pointEditHint : '';
        if (pointEditMode) syncTaksiranDragging();
        taksiranCountElement.textContent =
            `(${Number(displayFeatures.length).toLocaleString('en-US')})`;

        if (assessmentCheckbox?.checked && !map.hasLayer(assessmentCluster)) {
            assessmentCluster.addTo(map);
        }

        // Avoid fitBounds on full layer loads (tens of thousands of points) — freezes the map.
        if (assessmentCheckbox?.checked && bounds.length > 0 && bounds.length <= 500) {
            map.fitBounds(bounds, { padding: [24, 24], maxZoom: 12 });
        }

        // Only nudge existing status circles onto pins — never rebuild 37k status markers here
        // or the taksiran layer look like it "disappeared" while the tab freezes.
        try {
            syncStatusMarkersToTaksiran();
        } catch (error) {
            console.warn('status sync skipped', error);
        }

        renderAssessmentTable();

        return displayFeatures.length > 0;
    }

    function directGeoServerUrl(outputFormat = 'application/json') {
        const params = new URLSearchParams({
            service: 'WFS',
            version: '1.1.0',
            request: 'GetFeature',
            typeName: 'MDBG:Penilaian',
            outputFormat,
            srsName: 'EPSG:4326',
            maxFeatures: '40000',
            propertyName: 'geom,gid,bil,no_akaun,kwsn_hrt,jln_hrt,almt_hrt,dae_hrt,pskd_hrt,neg_hrt,nam_pmlk,kate_tak,gambar_1,lat,long'
        });

        return `${assessmentDirectWfsUrl}?${params.toString()}`;
    }

    function yieldToUi(ms = 16) {
        return new Promise((resolve) => setTimeout(resolve, ms));
    }

    async function ensureStatusLayerBuilt(code, options = {}) {
        const force = Boolean(options.force);

        if (statusBuilt[code] && !force) {
            return;
        }

        // Wait for any in-flight build; force rebuilds must not reuse the old markers.
        if (statusBuildPromises[code]) {
            if (!force) {
                return statusBuildPromises[code];
            }
            await statusBuildPromises[code];
        }

        if (statusBuilt[code] && !force) {
            return;
        }

        statusBuildPromises[code] = (async () => {
            const items = statusItemsByCode[code];
            const group = statusGroups[code];
            const icon = statusBadgeIcons[code];
            const wasOnMap = map.hasLayer(group);

            group.clearLayers();
            statusMarkersByAkaun[code].clear();

            const chunkSize = 500;
            let alignedCount = 0;

            for (let i = 0; i < items.length; i += chunkSize) {
                const markers = [];
                const end = Math.min(i + chunkSize, items.length);

                for (let j = i; j < end; j++) {
                    const item = items[j];
                    // Never draw a status circle without its taksiran pin.
                    const pinned = resolveTaksiranLatLngForAkaun(item.no_akaun);
                    if (!pinned) {
                        continue;
                    }

                    alignedCount += 1;
                    const marker = L.marker([pinned.lat, pinned.lng], {
                        icon,
                        pane: 'statusPane',
                        keyboard: false,
                        interactive: false
                    });
                    akaunLookupKeys(item.no_akaun).forEach((akaunKey) => {
                        statusMarkersByAkaun[code].set(akaunKey, marker);
                    });
                    markers.push(marker);
                }

                group.addLayers(markers);
                await yieldToUi(18);
            }

            if (wasOnMap && !map.hasLayer(group)) {
                group.addTo(map);
            }

            statusBuilt[code] = true;
            statusReady[code] = true;

            if (!force) {
                const alignedLabel = assessmentCoordByAkaun.size
                    ? ` (${alignedCount.toLocaleString('en-US')} dipadankan dengan taksiran)`
                    : '';
                showStatusToast(code, items.length, alignedLabel);
            }
        })().finally(() => {
            statusBuildPromises[code] = null;
        });

        return statusBuildPromises[code];
    }

    async function realignBuiltStatusLayers() {
        try {
            syncStatusMarkersToTaksiran();
        } catch (error) {
            console.warn('status realign skipped', error);
        }

        if (map.hasLayer(assessmentCluster) && typeof assessmentCluster.bringToFront === 'function') {
            assessmentCluster.bringToFront();
        }
    }

    async function preloadAllStatusLayersInBackground() {
        for (const code of ['B', 'R', 'T', 'J']) {
            if (!statusItemsByCode[code].length) {
                statusReady[code] = true;
                statusBuilt[code] = true;
                continue;
            }

            await ensureStatusLayerBuilt(code);
            await yieldToUi(40);
        }

        try {
            syncStatusMarkersToTaksiran();
        } catch (error) {
            console.warn('status sync skipped', error);
        }
    }

    function resetStatusLayers() {
        Object.keys(statusGroups).forEach((code) => {
            const group = statusGroups[code];
            if (map.hasLayer(group)) {
                map.removeLayer(group);
            }
            group.clearLayers();
            statusItemsByCode[code] = [];
            statusMarkersByAkaun[code].clear();
            statusBuilt[code] = false;
            statusBuildPromises[code] = null;
            statusReady[code] = false;
        });

        statusItemByAkaun.clear();

        document.querySelectorAll('[data-layer^="status_"]').forEach((checkbox) => {
            checkbox.checked = false;
            checkbox.disabled = false;
        });
    }

    function showStatusToast(code, count, extra = '') {
        const stack = document.getElementById('statusToastStack');
        if (!stack) return;

        const toast = document.createElement('div');
        toast.className = 'status-toast';
        toast.style.setProperty('--toast-accent', statusColors[code]);
        toast.innerHTML = `
            <div class="status-toast-dot" style="background:${statusColors[code]}"></div>
            <div class="status-toast-body">
                <strong>Status ${statusLabels[code]}</strong>
                <p>Data Status ${statusLabels[code]} telah selesai dimuatkan (${Number(count).toLocaleString('en-US')} rekod)${extra}.</p>
            </div>
            <button type="button" class="status-toast-close" aria-label="Tutup">&times;</button>
        `;

        const removeToast = () => {
            toast.classList.add('is-leaving');
            setTimeout(() => toast.remove(), 220);
        };

        toast.querySelector('.status-toast-close')?.addEventListener('click', removeToast);
        stack.appendChild(toast);
        requestAnimationFrame(() => toast.classList.add('is-visible'));
        setTimeout(removeToast, 5200);
    }

    function parseTunggakanAmount(value) {
        if (value == null) return null;
        const text = String(value).trim();
        if (text === '' || text === '-' || ['null', 'n/a', 'none'].includes(text.toLowerCase())) {
            return null;
        }

        const numeric = Number(text.replace(/[RM\s,]/gi, ''));
        return Number.isFinite(numeric) ? numeric : null;
    }

    // One status per point.
    // Tertunggak = Jumlah Tunggakan (RM) > 1.
    // Resit = Jumlah Tunggakan (RM) < 0.
    // Otherwise Status Bayaran (B/R/J/T) — including small positive tunggakan.
    function codesForAssessmentGisStatus(item) {
        const amount = parseTunggakanAmount(
            item.jumlah_tunggakan ?? item.jumlah_tunggakn ?? item.tunggakan
        );

        if (amount != null && amount > 1) {
            return ['T'];
        }

        if (amount != null && amount < 0) {
            return ['R'];
        }

        const status = String(item.status_bayaran || item.status || '').trim().toUpperCase();

        if (statusColors[status]) {
            return [status];
        }

        if (Array.isArray(item.status_layers) && item.status_layers.length) {
            const code = String(item.status_layers[0] || '').trim().toUpperCase();
            return statusColors[code] ? [code] : [];
        }

        return [];
    }

    function classifyAssessmentGisStatus(item) {
        return codesForAssessmentGisStatus(item)[0] || '';
    }

    function pushStatusItem(item, status) {
        if (!statusColors[status]) return;

        const lat = parseFloat(item.latitude ?? item.lat);
        const lng = parseFloat(item.longitude ?? item.long ?? item.lng);
        if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;

        const record = {
            lat,
            lng,
            no_akaun: item.no_akaun || item.noakaun || '',
            jumlah_tunggakan: item.jumlah_tunggakan,
            status_bayaran: item.status_bayaran || item.status || ''
        };

        statusItemsByCode[status].push(record);
        const keys = akaunLookupKeys(record.no_akaun);
        if (keys.length) {
            const current = keys.map((key) => statusItemByAkaun.get(key)).find(Boolean)
                || { ...record, codes: [] };
            if (!current.codes.includes(status)) {
                current.codes.push(status);
            }
            current.lat = record.lat;
            current.lng = record.lng;
            current.jumlah_tunggakan = record.jumlah_tunggakan;
            current.status_bayaran = record.status_bayaran;
            current.no_akaun = record.no_akaun;
            keys.forEach((key) => statusItemByAkaun.set(key, current));
        }
    }

    function removeStatusMarker(code, akaunKey) {
        const marker = statusMarkersByAkaun[code].get(akaunKey);
        if (!marker) return;
        statusGroups[code].removeLayer(marker);
        statusMarkersByAkaun[code].delete(akaunKey);
    }

    function addLiveStatusMarker(code, item) {
        if (!statusBuilt[code] && !map.hasLayer(statusGroups[code])) {
            return;
        }

        const keys = akaunLookupKeys(item.no_akaun);
        if (keys.some((key) => statusMarkersByAkaun[code].has(key))) {
            return;
        }

        const pinned = resolveTaksiranLatLngForAkaun(item.no_akaun);
        if (!pinned) return;

        const marker = L.marker([pinned.lat, pinned.lng], {
            icon: statusBadgeIcons[code],
            pane: 'statusPane',
            keyboard: false,
            interactive: false
        });
        statusGroups[code].addLayer(marker);
        keys.forEach((key) => statusMarkersByAkaun[code].set(key, marker));
    }

    function reclassifyStatusItem(item) {
        const akaunKey = normalizeAkaunKey(item.no_akaun);
        if (!akaunKey) return;

        const nextCodes = codesForAssessmentGisStatus(item);
        const current = statusItemByAkaun.get(akaunKey);
        const prevCodes = current?.codes || [];
        const same = prevCodes.length === nextCodes.length
            && prevCodes.every((code) => nextCodes.includes(code));
        if (same) return;

        ['B', 'R', 'T', 'J'].forEach((code) => {
            statusItemsByCode[code] = statusItemsByCode[code].filter(
                (row) => normalizeAkaunKey(row.no_akaun) !== akaunKey
            );
            removeStatusMarker(code, akaunKey);
        });

        if (!nextCodes.length) {
            statusItemByAkaun.delete(akaunKey);
            return;
        }

        nextCodes.forEach((code) => pushStatusItem(item, code));
        const stored = statusItemByAkaun.get(akaunKey);
        nextCodes.forEach((code) => addLiveStatusMarker(code, stored || item));
    }

    async function hydrateTunggakanFromEpbt(items) {
        gisStatusItems = items;
        if (hydrateTunggakanBusy) return;

        const bounds = map.getBounds();
        const pending = items.filter((item) => {
            if (parseTunggakanAmount(item.jumlah_tunggakan) != null) return false;
            const lat = parseFloat(item.latitude ?? item.lat);
            const lng = parseFloat(item.longitude ?? item.lng ?? item.long);
            return Number.isFinite(lat) && Number.isFinite(lng) && bounds.contains([lat, lng]);
        }).slice(0, 80);
        if (!pending.length) return;

        hydrateTunggakanBusy = true;
        const chunkSize = 6;

        try {
            for (let i = 0; i < pending.length; i += chunkSize) {
                const chunk = pending.slice(i, i + chunkSize);
                await Promise.all(chunk.map(async (item) => {
                    const akaun = parsePenilaianAkaun(item.no_akaun || item.noakaun);
                    if (!akaun) return;

                    try {
                        const response = await fetch(`${penilaianEpbtUrl}?noakaun=${encodeURIComponent(akaun)}`, {
                            credentials: 'same-origin',
                            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        if (!response.ok) return;
                        const data = await response.json();
                        const row = Array.isArray(data) ? data[0] : null;
                        if (!row) return;

                        item.jumlah_tunggakan = row.jumlah_tunggakan;
                        if (row.status_bayaran) {
                            item.status_bayaran = row.status_bayaran;
                        }

                        reclassifyStatusItem(item);
                    } catch (error) {
                        // Viewport fallback until the tunggakan index file is filled on the server.
                    }
                }));
                await yieldToUi(20);
            }
        } finally {
            hydrateTunggakanBusy = false;
        }
    }

    function loadStatusBayaranMarkers() {
        resetStatusLayers();

        return fetch(`${statusBayaranGisUrl}?ts=${Date.now()}`, {
            cache: 'no-store',
            headers: { Accept: 'application/json' }
        })
            .then((response) => response.ok ? response.json() : Promise.reject(response))
            .then((payload) => {
                // Do not fan/spread status here — circles must sit on the taksiran pin.
                const items = (Array.isArray(payload.items) ? payload.items : (Array.isArray(payload) ? payload : []))
                    .map((item) => {
                        const lat = parseFloat(item.latitude ?? item.lat);
                        const lng = parseFloat(item.longitude ?? item.long ?? item.lng);
                        const row = {
                            ...item,
                            lat,
                            lng,
                            latitude: lat,
                            longitude: lng,
                            no_akaun: item.no_akaun || item.noakaun || ''
                        };
                        return window.MdbgLotSnap.applyFeature(row);
                    })
                    .filter((item) => {
                        // Same rule as map UX: status circle only when a taksiran pin exists.
                        const pinned = resolveStatusLatLng(item);
                        if (!pinned?.aligned) {
                            return false;
                        }
                        item.lat = pinned.lat;
                        item.lng = pinned.lng;
                        item.latitude = pinned.lat;
                        item.longitude = pinned.lng;
                        return true;
                    });
                const meta = payload && payload.meta ? payload.meta : {};
                window.__assessmentGisTunggakanMeta = meta;

                items.forEach((item) => {
                    codesForAssessmentGisStatus(item).forEach((status) => pushStatusItem(item, status));
                });

                preloadAllStatusLayersInBackground().then(() => {
                    syncStatusMarkersToTaksiran();
                });
                hydrateTunggakanFromEpbt(items).catch(() => null);
            })
            .catch(() => null);
    }

    function penilaianAkaunCandidates(noAkaunRaw) {
        const raw = String(noAkaunRaw || '').trim();
        if (!raw) return [];
        const parsed = parsePenilaianAkaun(raw);
        const noLeadingZero = String(parsed || '').replace(/^0+/, '') || parsed;
        const head = raw.split('-')[0] || raw;
        return Array.from(new Set([raw, head, parsed, noLeadingZero].filter((value) => value && value !== '-')));
    }

    function isValidEpbtRow(row) {
        if (!row || typeof row !== 'object') return false;
        const message = String(row.MESSAGE || row.message || '').toLowerCase();
        if (message.includes('tiada rekod')) return false;
        return Boolean(
            row.no_akaun
            || row.nama_pemilik
            || row.jumlah_tunggakan
            || row.alamat_harta
            || row.cukai_taksiran1
        );
    }

    async function fetchEpbtRow(noAkaunRaw) {
        const candidates = penilaianAkaunCandidates(noAkaunRaw);
        for (const candidate of candidates) {
            try {
                const response = await fetch(`${penilaianEpbtUrl}?noakaun=${encodeURIComponent(candidate)}`, {
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!response.ok) continue;
                const data = await response.json();
                const row = Array.isArray(data) ? data[0] : data;
                if (isValidEpbtRow(row)) {
                    return row;
                }
            } catch (error) {
                // try next candidate
            }
        }

        // Last resort: same direct ePBT URL used by the dashboard map.
        for (const candidate of candidates) {
            try {
                const response = await fetch(`${epbtURL}/get_penilaian_epbt.php?noakaun=${encodeURIComponent(candidate)}`, {
                    headers: { Accept: 'application/json' }
                });
                if (!response.ok) continue;
                const data = await response.json();
                const row = Array.isArray(data) ? data[0] : data;
                if (isValidEpbtRow(row)) {
                    return row;
                }
            } catch (error) {
                // try next candidate
            }
        }

        return null;
    }

    function getPenilaianEpbt(noAkaunRaw) {
        const modal = document.getElementById('penilaianEpbtModal');
        const loader = document.getElementById('assessmentEpbtLoader');
        const gotData = document.getElementById('assessmentEpbtData');
        const noData = document.getElementById('assessmentEpbtNoData');

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        loader.classList.remove('hidden');
        gotData.classList.remove('hidden');
        noData.classList.add('hidden');

        [
            'epbt_no_akaun', 'epbt_rujukan_fail', 'epbt_alamat_harta', 'epbt_nama_pemilik',
            'epbt_alamat_surat', 'epbt_no_tel1', 'epbt_no_hakmilik', 'epbt_no_pt_lot',
            'epbt_kadar', 'epbt_cukai_taksiran1', 'epbt_jumlah_tunggakan',
            'epbt_status_bayaran', 'epbt_status_cbk', 'epbt_nilai_tahunan'
        ].forEach((id) => {
            document.getElementById(id).textContent = '-';
        });

        fetchEpbtRow(noAkaunRaw)
            .then((row) => {
                loader.classList.add('hidden');
                if (!row) {
                    gotData.classList.add('hidden');
                    noData.classList.remove('hidden');
                    return;
                }

                gotData.classList.remove('hidden');
                noData.classList.add('hidden');
                document.getElementById('epbt_no_akaun').textContent = row.no_akaun ?? '-';
                document.getElementById('epbt_rujukan_fail').textContent = row.rujukan_fail ?? '-';
                document.getElementById('epbt_alamat_harta').textContent = row.alamat_harta ?? '-';
                document.getElementById('epbt_nama_pemilik').textContent = row.nama_pemilik ?? '-';
                document.getElementById('epbt_alamat_surat').textContent = row.alamat_surat ?? '-';
                document.getElementById('epbt_no_tel1').textContent = row.no_tel1 ?? '-';
                document.getElementById('epbt_no_hakmilik').textContent = row.no_hakmilik ?? '-';
                document.getElementById('epbt_no_pt_lot').textContent = [row.no_pt, row.no_lot].filter(Boolean).join(' / ') || '-';
                document.getElementById('epbt_kadar').textContent = row.kadar ?? '-';
                document.getElementById('epbt_cukai_taksiran1').textContent = row.cukai_taksiran1 ?? '-';
                document.getElementById('epbt_jumlah_tunggakan').textContent = row.jumlah_tunggakan ?? '-';
                document.getElementById('epbt_status_bayaran').textContent = row.status_bayaran ?? '-';
                document.getElementById('epbt_status_cbk').textContent = row.status_cbk ?? '-';
                document.getElementById('epbt_nilai_tahunan').textContent = row.nilai_tahunan ?? '-';
            })
            .catch(() => {
                loader.classList.add('hidden');
                gotData.classList.add('hidden');
                noData.classList.remove('hidden');
            });
    }

    function closePenilaianEpbtModal() {
        const modal = document.getElementById('penilaianEpbtModal');
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    }

    function setReloadingState(isReloading) {
        reloadButton.disabled = isReloading;
        reloadButton.classList.toggle('is-loading', isReloading);
    }

    function reloadAssessmentData() {
        assessmentCluster.clearLayers();
        setReloadingState(true);
        statusElement.textContent = '';

        const loadFromProxy = () => fetch(`${assessmentLayerUrl}?limit=40000&ts=${Date.now()}`, {
            cache: 'no-store',
            headers: { Accept: 'application/json' }
        }).then((response) => {
            if (!response.ok) throw new Error('proxy');
            return response.json();
        }).then((data) => {
            if (!renderAssessmentFeatures(data.features || [])) {
                throw new Error('empty');
            }
        });

        // Prefer the Laravel proxy so lot-snap can force one pin at each NDCDB centroid.
        return loadFromProxy()
            .catch(() => fetch(directGeoServerUrl('application/json'), { cache: 'no-store' })
                .then((response) => {
                    if (!response.ok) throw new Error('wfs');
                    return response.json();
                })
                .then((geoJson) => {
                    if (!geoJson || !Array.isArray(geoJson.features)) {
                        throw new Error('invalid');
                    }
                    if (!renderAssessmentFeatures(geoJson.features)) {
                        throw new Error('empty');
                    }
                }))
            .catch(() => {
                statusElement.textContent = 'Data taksiran tidak dapat dimuatkan.';
            })
            .finally(() => {
                setReloadingState(false);
            });
    }

    function loadAssessmentMapLayers() {
        return Promise.all([
            window.MdbgKawasanOperasi.load(kawasanOperasiUrl),
            window.MdbgLotSnap.load(lotSnapUrl)
        ]).then(async () => {
            // Load all taksiran pins first (GeoServer/PostGIS ~37k), then status
            // so Bil/Resit/etc. only attach to real penilaian points.
            await reloadAssessmentData();
            await loadStatusBayaranMarkers();
        });
    }

    let tableFilteredRows = [];
    let tablePage = 1;
    let tablePerPage = 5;

    function csrfHeaders() {
        return {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken
        };
    }

    function tableSearchQuery() {
        return (document.getElementById('assessmentPremisSearch')?.value || '').toLowerCase().trim();
    }

    function rowSearchText(row) {
        return [
            row.no_akaun,
            row.nama_pemilik,
            row.alamat,
            row.kate_tak,
            row.kwsn_hrt,
            row.no_lot
        ].filter(Boolean).join(' ').toLowerCase();
    }

    function applyAssessmentTableSearch() {
        const query = tableSearchQuery();
        tableFilteredRows = !query
            ? searchableAssessments.slice()
            : searchableAssessments.filter((row) => rowSearchText(row).includes(query));
        tablePage = 1;
        renderAssessmentTable();
        renderAssessmentSuggestions();
    }

    function renderAssessmentSuggestions() {
        const box = document.getElementById('assessmentSearchSuggest');
        const query = tableSearchQuery();
        if (!box) return;
        if (query.length < 2) {
            box.hidden = true;
            box.innerHTML = '';
            return;
        }

        const matches = searchableAssessments.filter((row) => rowSearchText(row).includes(query)).slice(0, 12);
        if (!matches.length) {
            box.hidden = true;
            box.innerHTML = '';
            return;
        }

        box.hidden = false;
        box.innerHTML = matches.map((row) => `
            <button type="button" data-akaun="${escapeAttr(row.no_akaun || '')}">
                <strong>${escapeHtml(row.no_akaun || '-')}</strong>
                <span>${escapeHtml(row.nama_pemilik || row.kwsn_hrt || row.alamat || '')}</span>
            </button>
        `).join('');

        box.querySelectorAll('button').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById('assessmentPremisSearch');
                if (input) input.value = button.dataset.akaun || '';
                box.hidden = true;
                applyAssessmentTableSearch();
                const row = searchableAssessments.find((item) => String(item.no_akaun) === button.dataset.akaun);
                if (row?.marker) {
                    focusAssessmentRow(row);
                }
            });
        });
    }

    let tableEnrichToken = 0;

    function renderAssessmentTable(options = {}) {
        const tbody = document.getElementById('assessmentPremisTableBody');
        const result = document.getElementById('assessmentResultText');
        const prev = document.getElementById('assessmentPrevPage');
        const next = document.getElementById('assessmentNextPage');
        if (!tbody) return;

        const query = tableSearchQuery();
        tableFilteredRows = !query
            ? searchableAssessments.slice()
            : searchableAssessments.filter((row) => rowSearchText(row).includes(query));

        const total = tableFilteredRows.length;
        const maxPage = Math.max(1, Math.ceil(total / tablePerPage));
        tablePage = Math.min(tablePage, maxPage);
        const start = total === 0 ? 0 : ((tablePage - 1) * tablePerPage) + 1;
        const end = Math.min(total, tablePage * tablePerPage);
        const rows = tableFilteredRows.slice(Math.max(0, start - 1), end);

        tbody.innerHTML = rows.length ? rows.map((row) => `
            <tr data-akaun="${escapeAttr(row.no_akaun || '')}">
                <td>${escapeHtml(row.no_akaun || '-')}</td>
                <td class="assessment-nama-pemilik">${escapeHtml(
                    !isBlankPemilik(row.nama_pemilik)
                        ? row.nama_pemilik
                        : (!options.skipEnrich ? 'Memuatkan...' : '-')
                )}</td>
                <td class="assessment-alamat">${escapeHtml(row.alamat || '-')}</td>
                <td>${escapeHtml(row.kate_tak || '-')}</td>
                <td>${escapeHtml(row.kwsn_hrt || '-')}</td>
                <td>
                    <div class="assessment-row-actions">
                        <button type="button" data-assess-action="zoom" data-akaun="${escapeAttr(row.no_akaun || '')}" title="Fokus peta">
                            <i data-lucide="map-pin"></i>
                        </button>
                        <button type="button" data-assess-action="edit" data-akaun="${escapeAttr(row.no_akaun || '')}" title="Edit">
                            <i data-lucide="pencil"></i>
                        </button>
                        <button type="button" data-assess-action="delete" data-akaun="${escapeAttr(row.no_akaun || '')}" title="Padam">
                            <i data-lucide="trash-2"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('') : `<tr><td colspan="6">Tiada rekod dijumpai.</td></tr>`;

        if (result) result.textContent = `${start} - ${end} daripada ${total}`;
        if (prev) prev.disabled = tablePage <= 1;
        if (next) next.disabled = tablePage >= maxPage;

        tbody.querySelectorAll('[data-assess-action]').forEach((button) => {
            button.addEventListener('click', () => {
                const row = findAssessmentRow(button.dataset.akaun);
                if (!row) return;
                if (button.dataset.assessAction === 'zoom') focusAssessmentRow(row);
                if (button.dataset.assessAction === 'edit') openAssessmentEditModal(row);
                if (button.dataset.assessAction === 'delete') deleteAssessmentRow(row);
            });
        });

        lucide.createIcons();

        if (!options.skipEnrich && rows.length) {
            const token = ++tableEnrichToken;
            const needsEnrich = rows.some((row) => isBlankPemilik(row.nama_pemilik));
            if (!needsEnrich) return;

            enrichPemilikRows(rows).then((changed) => {
                rows.forEach((row, index) => paintPemilikTableRow(index, row));
                if (changed && token === tableEnrichToken) {
                    renderAssessmentSuggestions();
                }
            }).catch(() => {
                tbody.querySelectorAll('.assessment-nama-pemilik').forEach((cell) => {
                    if (cell.textContent === 'Memuatkan...') cell.textContent = '-';
                });
            });
        }
    }

    function findAssessmentRow(akaun) {
        const keys = akaunLookupKeys(akaun);
        return keys.map((key) => searchableByAkaun.get(key)).find(Boolean)
            || searchableAssessments.find((row) => String(row.no_akaun) === String(akaun));
    }

    function focusAssessmentRow(row) {
        if (!row) return;
        if (row.marker) {
            assessmentCluster.zoomToShowLayer(row.marker, () => {
                goToPointAndPopup(row.marker.getLatLng(), row.marker);
            });
            return;
        }
        if (Number.isFinite(row.lat) && Number.isFinite(row.lng)) {
            goToPointAndPopup([row.lat, row.lng]);
        }
    }

    function openAssessmentEditModal(row) {
        const modal = document.getElementById('assessmentEditModal');
        document.getElementById('edit_record_id').value = row.record_id || '';
        document.getElementById('edit_no_akaun').value = row.no_akaun || '';
        document.getElementById('edit_nam_pmlk').value = row.nama_pemilik || '';
        document.getElementById('edit_almt_hrt').value = row.almt_hrt || '';
        document.getElementById('edit_jln_hrt').value = row.jln_hrt || '';
        document.getElementById('edit_kwsn_hrt').value = row.kwsn_hrt || '';
        document.getElementById('edit_kate_tak').value = row.kate_tak || '';
        document.getElementById('edit_no_lot').value = row.no_lot || '';
        document.getElementById('edit_no_hkmlk').value = row.no_hkmlk || '';
        document.getElementById('edit_lat').value = Number.isFinite(row.lat) ? row.lat : '';
        document.getElementById('edit_lng').value = Number.isFinite(row.lng) ? row.lng : '';
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeAssessmentEditModal() {
        const modal = document.getElementById('assessmentEditModal');
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    }

    async function deleteAssessmentRow(row) {
        const recordId = Number(row.record_id);
        if (!recordId) {
            statusElement.textContent = 'Rekod ini tidak boleh dipadam (tiada ID).';
            return;
        }
        if (!confirm(`Padam premis taksiran ${row.no_akaun || recordId}? Tindakan ini tidak boleh dibatalkan.`)) {
            return;
        }

        try {
            const response = await fetch(`${assessmentPremisUpdateUrl}/${recordId}`, {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: csrfHeaders()
            });
            const payload = await response.json().catch(() => ({}));
            if (!response.ok) {
                throw new Error(payload.message || 'Gagal memadam rekod.');
            }
            if (row.marker) {
                assessmentCluster.removeLayer(row.marker);
            }
            const index = searchableAssessments.indexOf(row);
            if (index >= 0) searchableAssessments.splice(index, 1);
            akaunLookupKeys(row.no_akaun).forEach((key) => searchableByAkaun.delete(key));
            renderAssessmentTable();
            taksiranCountElement.textContent = `(${Number(searchableAssessments.length).toLocaleString('en-US')})`;
            statusElement.textContent = `Rekod ${row.no_akaun || recordId} dipadam.`;
        } catch (error) {
            statusElement.textContent = error.message || 'Gagal memadam rekod.';
        }
    }

    document.getElementById('assessmentPremisSearch')?.addEventListener('input', applyAssessmentTableSearch);
    document.getElementById('assessmentPremisSearch')?.addEventListener('focus', renderAssessmentSuggestions);
    document.getElementById('assessmentClearSearch')?.addEventListener('click', () => {
        const input = document.getElementById('assessmentPremisSearch');
        if (input) input.value = '';
        document.getElementById('assessmentSearchSuggest').hidden = true;
        applyAssessmentTableSearch();
    });
    document.getElementById('assessmentRowsPerPage')?.addEventListener('change', function () {
        tablePerPage = parseInt(this.value, 10) || 5;
        tablePage = 1;
        renderAssessmentTable();
    });
    document.getElementById('assessmentPrevPage')?.addEventListener('click', () => {
        if (tablePage > 1) {
            tablePage -= 1;
            renderAssessmentTable();
        }
    });
    document.getElementById('assessmentNextPage')?.addEventListener('click', () => {
        tablePage += 1;
        renderAssessmentTable();
    });
    document.addEventListener('click', (event) => {
        const box = document.getElementById('assessmentSearchSuggest');
        const search = document.querySelector('.assessment-gis-search');
        if (box && search && !search.contains(event.target)) {
            box.hidden = true;
        }
    });
    document.querySelectorAll('[data-edit-close]').forEach((el) => {
        el.addEventListener('click', closeAssessmentEditModal);
    });
    document.getElementById('assessmentEditForm')?.addEventListener('submit', async (event) => {
        event.preventDefault();
        const recordId = Number(document.getElementById('edit_record_id').value);
        if (!recordId) {
            statusElement.textContent = 'Rekod ini tidak boleh dikemaskini (tiada ID).';
            return;
        }

        const body = {
            no_akaun: document.getElementById('edit_no_akaun').value,
            nam_pmlk: document.getElementById('edit_nam_pmlk').value,
            almt_hrt: document.getElementById('edit_almt_hrt').value,
            jln_hrt: document.getElementById('edit_jln_hrt').value,
            kwsn_hrt: document.getElementById('edit_kwsn_hrt').value,
            kate_tak: document.getElementById('edit_kate_tak').value,
            no_lot: document.getElementById('edit_no_lot').value,
            no_hkmlk: document.getElementById('edit_no_hkmlk').value,
            lat: document.getElementById('edit_lat').value,
            lng: document.getElementById('edit_lng').value
        };

        try {
            const response = await fetch(`${assessmentPremisUpdateUrl}/${recordId}`, {
                method: 'PUT',
                credentials: 'same-origin',
                headers: csrfHeaders(),
                body: JSON.stringify(body)
            });
            const payload = await response.json().catch(() => ({}));
            if (!response.ok) {
                throw new Error(payload.message || 'Gagal menyimpan rekod.');
            }

            const item = payload.item || body;
            const row = searchableAssessments.find((entry) => Number(entry.record_id) === recordId);
            if (row) {
                Object.assign(row, {
                    no_akaun: item.no_akaun,
                    nama_pemilik: item.nama_pemilik || item.nam_pmlk || '',
                    alamat: item.alamat || row.alamat,
                    almt_hrt: item.almt_hrt || '',
                    jln_hrt: item.jln_hrt || '',
                    kwsn_hrt: item.kwsn_hrt || '',
                    kate_tak: item.kate_tak || item.kategori || '',
                    no_lot: item.no_lot || '',
                    no_hkmlk: item.no_hkmlk || '',
                    lat: item.lat != null ? Number(item.lat) : row.lat,
                    lng: item.lng != null ? Number(item.lng) : row.lng,
                    text: ''
                });
                row.text = buildSearchText(row);
                if (row.marker && Number.isFinite(row.lat) && Number.isFinite(row.lng)) {
                    row.marker.setLatLng([row.lat, row.lng]);
                    row.marker.setPopupContent(popupContent({
                        properties: {
                            no_akaun: row.no_akaun,
                            nama_pemilik: row.nama_pemilik,
                            kategori: row.kate_tak,
                            alamat: row.alamat,
                            gambar_1: row.gambar_1
                        }
                    }));
                }
            }

            closeAssessmentEditModal();
            renderAssessmentTable();
            statusElement.textContent = 'Rekod taksiran dikemaskini.';
        } catch (error) {
            statusElement.textContent = error.message || 'Gagal menyimpan rekod.';
        }
    });

    reloadButton.addEventListener('click', () => {
        loadAssessmentMapLayers();
    });

    loadAssessmentMapLayers();
</script>

</body>
</html>
