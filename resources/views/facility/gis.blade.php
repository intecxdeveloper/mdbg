<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')

    <title>GIS Fasiliti</title>

    @include('partials.map-asset-config')

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css"/>
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
    @include('partials.leaflet-wms-helpers')

    @vite([
        'resources/css/app.css',
        'resources/css/dashboard.css',
        'resources/css/facility.css',
        'resources/js/facility/gis.js'
    ])

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

</head>

<body class="facility-gis-page min-h-screen bg-slate-50 pt-24">

    {{-- Navbar --}}
    @include('facility.partials.navbar')

    <main class="gis-page-container max-w-7xl mx-auto px-6 py-8">

        {{-- Header --}}
        @include('facility.partials.gis-header')

        {{-- Map --}}
        <section class="mt-6">

            @include('facility.partials.gis-map')

        </section>

        {{-- Table --}}
        <section class="mt-6">

            @include('facility.partials.gis-table')

        </section>

    </main>

    <div id="facilityEditModal" class="facility-edit-modal" aria-hidden="true">
        <div class="facility-edit-backdrop" data-edit-close></div>

        <section class="facility-edit-dialog" role="dialog" aria-modal="true" aria-labelledby="facilityEditTitle">
            <div class="facility-edit-header">
                <div>
                    <p class="facility-edit-eyebrow">Smart Facility</p>
                    <h2 id="facilityEditTitle">Kemaskini Aset</h2>
                </div>

                <button type="button" class="facility-edit-close" data-edit-close aria-label="Tutup popup">
                    <i data-lucide="x"></i>
                </button>
            </div>

            <form id="facilityEditForm" class="facility-edit-form">
                <input id="editAssetId" type="hidden">

                <div class="facility-edit-grid">
                    <label class="facility-edit-field">
                        <span>Jenis <b>*</b></span>
                        <select id="editAssetType" required>
                            <option value="Parking">Parking</option>
                            <option value="Lampu Jalan">Lampu Jalan</option>
                            <option value="Papan Tanda">Papan Tanda</option>
                            <option value="Harta">Harta</option>
                            <option value="Sewaan">Sewaan</option>
                            <option value="Tanah Lapang">Tanah Lapang</option>
                            <option value="Bonggol">Bonggol</option>
                        </select>
                    </label>

                    <label class="facility-edit-field">
                        <span>Nama <b>*</b></span>
                        <input id="editAssetName" type="text" required>
                    </label>

                    <label class="facility-edit-field facility-edit-field-wide">
                        <span>Alamat <b>*</b></span>
                        <textarea id="editAssetAddress" rows="3" required></textarea>
                    </label>

                    <label class="facility-edit-field">
                        <span>Taman</span>
                        <select id="editAssetTaman">
                            <option value="">Pilih taman</option>
                        </select>
                    </label>

                    <label class="facility-edit-field">
                        <span>Milik <b>*</b></span>
                        <input id="editAssetOwner" type="text" required>
                    </label>

                    <label class="facility-edit-field">
                        <span>Luas (m<sup>2</sup>) <b>*</b></span>
                        <input id="editAssetArea" type="number" min="0" step="0.01" required>
                    </label>

                    <div class="facility-edit-upload facility-edit-field-wide">
                        <label for="editAssetPhoto">Gambar Aset</label>
                        <input id="editAssetPhoto" type="file" accept="image/jpeg,image/png">
                        <small>Format gambar: JPEG atau PNG</small>
                    </div>

                    <label class="facility-edit-field">
                        <span>Nama Jalan</span>
                        <input id="editAssetRoad" type="text">
                    </label>

                    <label class="facility-edit-field">
                        <span>Jenis Lampu</span>
                        <select id="editAssetLampType">
                            <option value="">Tidak Berkaitan</option>
                            <option value="Konkrit">Konkrit</option>
                            <option value="Lysaght">Lysaght</option>
                            <option value="Dekoratif">Dekoratif</option>
                            <option value="Galvani">Galvani</option>
                        </select>
                    </label>

                    <label class="facility-edit-field">
                        <span>Latitud <b>*</b></span>
                        <input id="editAssetLat" type="number" step="0.0000001" required>
                    </label>

                    <label class="facility-edit-field">
                        <span>Longitud <b>*</b></span>
                        <input id="editAssetLng" type="number" step="0.0000001" required>
                    </label>
                </div>

                <div class="facility-edit-map-wrap">
                    <div id="facilityEditMap"></div>
                </div>

                <div class="facility-edit-footer">
                    <button type="button" class="facility-edit-secondary" data-edit-close>Batal</button>
                    <button type="submit" class="facility-edit-primary">
                        <i data-lucide="save"></i>
                        <span>Kemaskini</span>
                    </button>
                </div>
            </form>
        </section>
    </div>

    <div id="facilityDeleteModal" class="facility-delete-modal" aria-hidden="true">
        <div class="facility-delete-backdrop" data-delete-close></div>

        <section class="facility-delete-dialog" role="dialog" aria-modal="true" aria-labelledby="facilityDeleteTitle">
            <div class="facility-delete-icon">
                <i data-lucide="info"></i>
            </div>

            <h2 id="facilityDeleteTitle">Padam item ini?</h2>
            <p>Adakah anda pasti mahu memadam item ini? Tindakan ini tidak boleh dibatalkan.</p>

            <div class="facility-delete-actions">
                <button type="button" class="facility-delete-cancel" data-delete-close>Batal</button>
                <button type="button" id="confirmDeleteAssetBtn" class="facility-delete-confirm">Padam</button>
            </div>
        </section>
    </div>

    {{-- Data daripada Laravel --}}
    <script>
        window.sewaanStatusGisUrl = @json(route('facility.data.sewaan-status-gis'));
        window.sewaanIconUrl = @json(asset('images/map/sewaan.png'));
        // Prefer lightweight URL fetch; keep embedded copy as fallback only.
        window.sewaanStatusGis = @json($sewaanStatusGis ?? []);

        window.facilityData = @json($data ?? []);
        window.publicLocation = @json($publicLocation ?? []);
        window.marrisFacilityRecords = @json($marrisRecords ?? []);
        window.papanTanda = @json($papanTanda ?? []);
        window.lampu = @json($lampu ?? []);
        window.harta = @json($harta ?? []);
        window.sewaan = @json($sewaan ?? []);
        window.gisConfig = @json($gisConfig ?? []);

        window.apiUrl = window.gisConfig.apiUrl || 'http://175.139.242.50/web-serviceMDBG/public/api';
        window.geoserverBaseURL = window.gisConfig.geoserverBaseURL || 'http://175.139.242.50';
        window.geoserverURL = window.gisConfig.geoserverURL || 'http://175.139.242.50/geoserver/MDBG/wms';
        window.epbtURL = window.gisConfig.epbtURL || 'http://175.139.242.50/epbtMDBG';
        window.iconURL = window.gisConfig.iconURL || 'http://175.139.242.50/mdbg_icon';
        window.mapAssetBase = window.gisConfig.mapAssetBase || window.mapAssetBase;
        window.uiIconBase = window.gisConfig.uiIconBase || window.uiIconBase;
    </script>

</body>

</html>
