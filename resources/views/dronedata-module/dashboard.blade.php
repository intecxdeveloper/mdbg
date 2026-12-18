<!doctype html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')
    <title>Drone Data · Aerial View</title>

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

<main class="drone-main">
    <section class="drone-dashboard-grid">
        <article class="drone-card">
            <div class="drone-card-title-row">
                <h2>Peta Mukim · Aerial View</h2>
                <p class="drone-map-hint">Klik dua kali dalam sempadan Kawasan Operasi untuk buka Aerial View</p>
            </div>

            <div class="drone-map-wrapper">
                <div id="droneMap"></div>

                <div class="drone-dashboard-legend">
                    <div class="drone-dashboard-legend-head">
                        <h3>Lapisan Data</h3>
                        <button id="droneLegendToggle" type="button" aria-label="Tutup legenda">
                            <i data-lucide="chevron-down" id="droneLegendArrow"></i>
                        </button>
                    </div>
                    <div id="droneLegendBody" class="drone-dashboard-legend-body">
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
                            <label class="drone-layer-option">
                                <input type="checkbox" data-layer="daerah">
                                <span class="drone-outline daerah"></span>Daerah
                            </label>
                            <label class="drone-layer-option active">
                                <input type="checkbox" data-layer="mukim" checked>
                                Mukim
                            </label>
                            <div class="mukim-key"><span style="--key:#00E5D4"></span>Belanja</div>
                            <div class="mukim-key"><span style="--key:#F6B1FF"></span>Ulu Kinta</div>
                            <div class="mukim-key"><span style="--key:#D9B2FF"></span>Kampar</div>
                            <div class="mukim-key"><span style="--key:#FFC04D"></span>Sungai Raia</div>
                            <div class="mukim-key"><span style="--key:#C7E76A"></span>Sungai Terap</div>
                            <div class="mukim-key"><span style="--key:#8AA8FF"></span>Tanjung Tualang</div>
                            <label class="drone-layer-option active">
                                <input type="checkbox" data-layer="kawasan_operasi" checked>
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
                            <label class="drone-layer-option">
                                <input type="checkbox" data-layer="lot_ndcdb">
                                <span class="drone-outline lot"></span>Lot NDCDB
                            </label>
                        </div>
                    </div>
                </div>

                <div id="mapCoordinates" class="map-coordinates">
                    <span>Longitud: <strong>101.041100</strong></span>
                    <span>Latitud: <strong>4.469600</strong></span>
                </div>

                <div id="droneMapToast" class="drone-map-toast" aria-live="polite"></div>
            </div>
        </article>

        <article class="drone-card">
            <h2>Maklumat Ringkas MDBG</h2>
            <div id="administrationContent" class="administration-content"></div>
        </article>
    </section>
</main>

<div id="aerialModal" class="aerial-modal" aria-hidden="true">
    <div class="aerial-modal-backdrop" data-aerial-close></div>
    <section class="aerial-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="aerialModalTitle">
        <header class="aerial-modal-header">
            <div>
                <h2 id="aerialModalTitle">Aerial View</h2>
                <p id="aerialModalMeta" class="aerial-modal-meta"></p>
            </div>
            <button type="button" class="aerial-modal-close" data-aerial-close aria-label="Tutup">&times;</button>
        </header>

        <p id="aerialModalStatus" class="aerial-modal-status"></p>

        <div class="aerial-modal-tabs">
            <button type="button" class="aerial-tab active" data-aerial-tab="explore">Zum &amp; Pan</button>
            <button type="button" class="aerial-tab" data-aerial-tab="video">Video Aerial</button>
        </div>

        <div class="aerial-modal-body">
            <div id="aerialExplorePane" class="aerial-pane active">
                <div id="aerialExploreMap" class="aerial-explore-map"></div>
            </div>
            <div id="aerialVideoPane" class="aerial-pane">
                <div id="aerialVideoEmpty" class="aerial-video-empty">Memuatkan Aerial View…</div>
                <video id="aerialVideoPlayer" class="hidden" controls playsinline loop></video>
            </div>
        </div>
    </section>
</div>

<footer>
    Majlis Daerah Batu Gajah © {{ date('Y') }} · Drone Data · Google Aerial View
</footer>

<script>
    lucide.createIcons();

    const dashboardDataUrl = @json(route('dronedata.data.dashboard'));
    const aerialViewUrl = @json(route('dronedata.data.aerial-view'));
    const kawasanOperasiUrl = @json(route('dronedata.data.kawasan-operasi'));
    const droneWmsUrl = @json(route('dronedata.data.wms'));
    const initialDroneData = @json($initialDroneData ?? null);
    const googleMapsApiKey = @json($googleMapsApiKey ?? '');

    const mapMaxZoom = window.MdbgLeafletWms?.DEFAULT_MAX_ZOOM || 24;
    const map = L.map('droneMap', {
        zoomControl: true,
        doubleClickZoom: false,
        maxZoom: mapMaxZoom
    }).setView([4.4696, 101.0411], 11);
    window.MdbgLeafletWms?.applyMapMaxZoom(map);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: mapMaxZoom,
        maxNativeZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const outlineLayers = new Set(['daerah', 'kawasan_operasi', 'taman', 'lot_ndcdb']);
    const activeWms = {};

    function createWmsLayer(alias) {
        if (alias === 'lot_ndcdb' && window.MdbgLeafletWms) {
            return window.MdbgLeafletWms.createNdcdbLayer(map, droneWmsUrl, {
                layers: alias,
                opacity: 0.95,
                params: outlineLayers.has(alias) ? { render: 'outline' } : {}
            });
        }

        const base = window.MdbgLeafletWms
            ? window.MdbgLeafletWms.baseTileWmsOptions({
                layers: alias,
                attribution: 'GeoServer MDBG'
            })
            : {
                layers: alias,
                format: 'image/png',
                transparent: true,
                version: '1.1.1',
                maxZoom: mapMaxZoom,
                maxNativeZoom: mapMaxZoom,
                attribution: 'GeoServer MDBG'
            };

        if (outlineLayers.has(alias)) {
            base.render = 'outline';
        }

        return L.tileLayer.wms(droneWmsUrl, base);
    }

    function setLayer(alias, enabled) {
        if (enabled) {
            if (!activeWms[alias]) {
                activeWms[alias] = createWmsLayer(alias);
            }
            if (!map.hasLayer(activeWms[alias])) {
                activeWms[alias].addTo(map);
            }
            return;
        }

        if (activeWms[alias] && map.hasLayer(activeWms[alias])) {
            map.removeLayer(activeWms[alias]);
        }
    }

    document.querySelectorAll('#droneLegendBody input[data-layer]').forEach(input => {
        const alias = input.dataset.layer;
        setLayer(alias, input.checked);
        input.closest('.drone-layer-option')?.classList.toggle('active', input.checked);

        input.addEventListener('change', function () {
            setLayer(alias, this.checked);
            this.closest('.drone-layer-option')?.classList.toggle('active', this.checked);
        });
    });

    document.getElementById('droneLegendToggle')?.addEventListener('click', () => {
        document.getElementById('droneLegendBody')?.classList.toggle('collapsed');
        document.getElementById('droneLegendArrow')?.classList.toggle('rotate-180');
    });

    map.on('mousemove', event => {
        document.getElementById('mapCoordinates').innerHTML = `
            <span>Longitud: <strong>${event.latlng.lng.toFixed(6)}</strong></span>
            <span>Latitud: <strong>${event.latlng.lat.toFixed(6)}</strong></span>
        `;
    });

    let clickMarker = null;
    const aerialModal = document.getElementById('aerialModal');
    const aerialStatus = document.getElementById('aerialModalStatus');
    const aerialMeta = document.getElementById('aerialModalMeta');
    const aerialExploreMapEl = document.getElementById('aerialExploreMap');
    const aerialVideoPlayer = document.getElementById('aerialVideoPlayer');
    const aerialVideoEmpty = document.getElementById('aerialVideoEmpty');
    let aerialAbort = null;
    let aerialExploreMap = null;
    let aerialExploreMarker = null;
    let kawasanOperasiGeometries = [];
    let kawasanOperasiReady = false;
    let mapToastTimer = null;

    function pointInRing(lng, lat, ring) {
        let inside = false;

        for (let index = 0, previous = ring.length - 1; index < ring.length; previous = index++) {
            const xi = ring[index][0];
            const yi = ring[index][1];
            const xj = ring[previous][0];
            const yj = ring[previous][1];
            const intersects = ((yi > lat) !== (yj > lat))
                && (lng < ((xj - xi) * (lat - yi) / ((yj - yi) || 1e-12)) + xi);

            if (intersects) {
                inside = !inside;
            }
        }

        return inside;
    }

    function pointInPolygonCoordinates(lng, lat, rings) {
        if (!rings.length || !pointInRing(lng, lat, rings[0])) {
            return false;
        }

        for (let index = 1; index < rings.length; index++) {
            if (pointInRing(lng, lat, rings[index])) {
                return false;
            }
        }

        return true;
    }

    function pointInGeometry(lng, lat, geometry) {
        if (!geometry) {
            return false;
        }

        if (geometry.type === 'Polygon') {
            return pointInPolygonCoordinates(lng, lat, geometry.coordinates);
        }

        if (geometry.type === 'MultiPolygon') {
            return geometry.coordinates.some(polygon => pointInPolygonCoordinates(lng, lat, polygon));
        }

        return false;
    }

    function isWithinKawasanOperasi(lat, lng) {
        if (!kawasanOperasiReady) {
            return false;
        }

        return kawasanOperasiGeometries.some(geometry => pointInGeometry(lng, lat, geometry));
    }

    function showMapToast(message) {
        const toast = document.getElementById('droneMapToast');
        if (!toast) {
            return;
        }

        toast.textContent = message;
        toast.classList.add('show');

        if (mapToastTimer) {
            clearTimeout(mapToastTimer);
        }

        mapToastTimer = setTimeout(() => {
            toast.classList.remove('show');
        }, 2800);
    }

    async function loadKawasanOperasiBoundary() {
        try {
            const response = await fetch(kawasanOperasiUrl, {
                cache: 'no-store',
                headers: { Accept: 'application/json' }
            });

            if (!response.ok) {
                throw new Error('boundary fetch failed');
            }

            const geojson = await response.json();
            kawasanOperasiGeometries = (geojson.features || [])
                .map(feature => feature.geometry)
                .filter(Boolean);
            kawasanOperasiReady = kawasanOperasiGeometries.length > 0;
        } catch (error) {
            kawasanOperasiReady = false;
            showMapToast('Sempadan Kawasan Operasi tidak dapat dimuatkan.');
        }
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    function formatArea(value) {
        return Number(value || 0).toLocaleString('en-MY', {
            maximumFractionDigits: 1
        });
    }

    function ensureExploreMap(lat, lng) {
        if (!aerialExploreMap) {
            aerialExploreMap = L.map(aerialExploreMapEl, {
                zoomControl: true,
                attributionControl: true
            });

            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: 'Esri, Maxar, Earthstar Geographics'
            }).addTo(aerialExploreMap);

            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                opacity: 0.85,
                attribution: 'Esri'
            }).addTo(aerialExploreMap);
        }

        aerialExploreMap.setView([lat, lng], 18);

        if (aerialExploreMarker) {
            aerialExploreMap.removeLayer(aerialExploreMarker);
        }

        aerialExploreMarker = L.circleMarker([lat, lng], {
            radius: 7,
            color: '#fff',
            weight: 2,
            fillColor: '#ec00c7',
            fillOpacity: 0.95
        }).addTo(aerialExploreMap);

        setTimeout(() => aerialExploreMap.invalidateSize(), 80);
        setTimeout(() => aerialExploreMap.invalidateSize(), 280);
    }

    function openAerialModal() {
        aerialModal.classList.add('open');
        aerialModal.setAttribute('aria-hidden', 'false');
    }

    function closeAerialModal() {
        aerialModal.classList.remove('open');
        aerialModal.setAttribute('aria-hidden', 'true');
        aerialVideoPlayer.pause();
        aerialVideoPlayer.removeAttribute('src');
        aerialVideoPlayer.load();
        if (aerialAbort) {
            aerialAbort.abort();
            aerialAbort = null;
        }
    }

    function setAerialTab(tab) {
        document.querySelectorAll('.aerial-tab').forEach(button => {
            button.classList.toggle('active', button.dataset.aerialTab === tab);
        });
        document.getElementById('aerialExplorePane')?.classList.toggle('active', tab === 'explore');
        document.getElementById('aerialVideoPane')?.classList.toggle('active', tab === 'video');

        if (tab === 'explore' && aerialExploreMap) {
            setTimeout(() => aerialExploreMap.invalidateSize(), 60);
        }
    }

    document.querySelectorAll('[data-aerial-close]').forEach(el => {
        el.addEventListener('click', closeAerialModal);
    });

    document.querySelectorAll('.aerial-tab').forEach(button => {
        button.addEventListener('click', () => setAerialTab(button.dataset.aerialTab));
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && aerialModal.classList.contains('open')) {
            closeAerialModal();
        }
    });

    async function loadAerialView(lat, lng) {
        if (aerialAbort) {
            aerialAbort.abort();
        }
        aerialAbort = new AbortController();

        aerialStatus.textContent = 'Memuatkan Aerial View Google…';
        aerialMeta.textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        aerialVideoEmpty.textContent = 'Memuatkan video…';
        aerialVideoEmpty.classList.remove('hidden');
        aerialVideoPlayer.classList.add('hidden');
        aerialVideoPlayer.removeAttribute('src');
        setAerialTab('explore');
        openAerialModal();
        ensureExploreMap(lat, lng);

        if (!googleMapsApiKey) {
            aerialStatus.textContent = 'Kunci Google Maps belum dikonfigurasi. Paparan satelit interaktif masih tersedia.';
            aerialVideoEmpty.textContent = 'Video Aerial View memerlukan GOOGLE_MAPS_API_KEY.';
            return;
        }

        try {
            const response = await fetch(`${aerialViewUrl}?lat=${encodeURIComponent(lat)}&lng=${encodeURIComponent(lng)}`, {
                cache: 'no-store',
                headers: { Accept: 'application/json' },
                signal: aerialAbort.signal
            });
            const data = await response.json();

            const mukimLabel = data.mukim ? `Mukim: ${data.mukim}` : 'Lokasi dipilih';
            aerialMeta.textContent = `${mukimLabel} · ${data.address || `${lat.toFixed(6)}, ${lng.toFixed(6)}`}`;
            aerialStatus.textContent = data.message || '';

            const videoUrl = data.video?.landscape || data.video?.portrait || '';
            if (videoUrl) {
                aerialVideoPlayer.src = videoUrl;
                aerialVideoPlayer.classList.remove('hidden');
                aerialVideoEmpty.classList.add('hidden');
                setAerialTab('video');
                aerialVideoPlayer.play().catch(() => {});
            } else {
                aerialVideoEmpty.textContent = data.message
                    || 'Video Aerial View belum tersedia. Gunakan tab Zum & Pan.';
                aerialVideoEmpty.classList.remove('hidden');
                aerialVideoPlayer.classList.add('hidden');
            }
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            aerialStatus.textContent = 'Gagal memuatkan Aerial View. Paparan satelit interaktif masih tersedia.';
            aerialVideoEmpty.textContent = 'Video tidak tersedia buat masa ini.';
        }
    }

    map.on('dblclick', event => {
        const { lat, lng } = event.latlng;

        if (!kawasanOperasiReady) {
            showMapToast('Sempadan Kawasan Operasi sedang dimuatkan. Sila cuba semula.');
            return;
        }

        if (!isWithinKawasanOperasi(lat, lng)) {
            showMapToast('Klik dua kali hanya dibenarkan dalam sempadan Kawasan Operasi MDBG.');
            return;
        }

        if (clickMarker) {
            map.removeLayer(clickMarker);
        }

        clickMarker = L.circleMarker([lat, lng], {
            radius: 8,
            color: '#a00088',
            weight: 2,
            fillColor: '#ec00c7',
            fillOpacity: 0.85
        }).addTo(map);

        loadAerialView(lat, lng);
    });

    function renderAdministration(administration) {
        document.getElementById('administrationContent').innerHTML = `
            <div class="administration-card">
                <h3>Kawasan Pentadbiran:</h3>

                <div class="administration-row administration-heading">
                    <strong>Daerah</strong>
                    <strong>Saiz Daerah<br>(Ha)</strong>
                </div>
                <div class="administration-row">
                    <span>${escapeHtml(administration.district.name)}</span>
                    <span>${formatArea(administration.district.area_ha)} Ha</span>
                </div>
                <div class="administration-row">
                    <span>${escapeHtml(administration.mdbg.name)}</span>
                    <span>${formatArea(administration.mdbg.area_ha)} Ha</span>
                </div>

                <div class="administration-row administration-heading administration-mukim-heading">
                    <strong>Mukim</strong>
                    <strong>Saiz Mukim<br>(Ha)</strong>
                </div>
                ${administration.mukim.map(mukim => `
                    <div class="administration-row">
                        <span>${escapeHtml(mukim.name)}</span>
                        <span>${formatArea(mukim.area_ha)} Ha</span>
                    </div>
                `).join('')}

                <div class="administration-population">
                    <strong>Jumlah Penduduk:</strong>
                    <span>${Number(administration.population).toLocaleString('en-MY')}</span>
                </div>
                <p class="administration-source">Sumber: ${escapeHtml(administration.source)}</p>
            </div>
        `;
    }

    if (initialDroneData?.administration) {
        renderAdministration(initialDroneData.administration);
    }

    function loadDroneDashboardData() {
        return fetch(dashboardDataUrl, {
            cache: 'no-store',
            headers: { Accept: 'application/json' }
        })
            .then(response => response.ok ? response.json() : Promise.reject(response))
            .then(data => renderAdministration(data.administration))
            .catch(() => {
                if (!initialDroneData?.administration) {
                    document.getElementById('administrationContent').innerHTML = '';
                }
            });
    }

    loadDroneDashboardData();
    loadKawasanOperasiBoundary();
    setTimeout(() => map.invalidateSize(), 200);
</script>
</body>
</html>
