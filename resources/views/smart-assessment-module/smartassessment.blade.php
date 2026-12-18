<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')
    <title>Smart Assessment</title>

    @vite(['resources/css/smartassessment.css'])

    @include('partials.map-asset-config')

    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @include('partials.leaflet-wms-helpers')
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
</head>

<body class="min-h-screen">

@include('smart-assessment-module.partials.navbarsmart')

<main class="smart-main pt-24 pb-10 px-5 mx-auto">
    <section class="assessment-kpi-grid" aria-label="Status Bayaran">
        <article class="assessment-kpi bilBox">
            <span>Bil</span>
            <strong><small>RM</small> <b data-status-value="Bil">0</b></strong>
        </article>

        <article class="assessment-kpi resitBox">
            <span>Resit</span>
            <strong><small>RM</small> <b data-status-value="Resit">0</b></strong>
        </article>

        <article class="assessment-kpi jurnalBox">
            <span>Jurnal</span>
            <strong><small>RM</small> <b data-status-value="Jurnal">0</b></strong>
        </article>

        <article class="assessment-kpi tertunggakBox">
            <span>Tertunggak</span>
            <strong><small>RM</small> <b data-status-value="Tertunggak">0</b></strong>
        </article>
    </section>

    <section class="smart-dashboard-grid mt-6">
        <div class="card p-5">
            <h3 class="card-title mb-4">Taburan Premis Taksiran</h3>

            <div class="map-wrapper">
                <div id="assessmentMap"></div>

                <button id="legendIcon" class="legend-icon-btn" type="button">
                    <i data-lucide="list"></i>
                </button>

                <div id="legendPanel" class="map-legend show">
                    <div id="assessmentMapStatus" class="legend-status"></div>

                    <label class="legend-item">
                        <input type="checkbox" checked data-layer-toggle="taksiran">
                        <span class="legend-dot assessment"></span>
                        <span>Taksiran <small id="taksiranCount"></small></span>
                    </label>

                    <label class="legend-item">
                        <input type="checkbox" data-layer-toggle="cbk">
                        <span class="legend-dot cbk"></span>
                        <span>CBK</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="card p-5">
            <h3 class="card-title mb-4">Maklumat Ringkas MDBG</h3>

            <div class="assessment-info-card">
                <h4>Kawasan Pentadbiran:</h4>

                <div class="info-row info-head">
                    <strong>Daerah</strong>
                    <strong>Saiz Daerah<br>(Ha)</strong>
                </div>

                <div class="info-row">
                    <span>Kinta</span>
                    <span>112805 Ha</span>
                </div>

                <div class="info-row">
                    <span>Kawasan Pentadbiran MDBG</span>
                    <span>66119 Ha</span>
                </div>

                <div class="info-row info-head mt-4">
                    <strong>Mukim</strong>
                    <strong>Saiz Mukim<br>(Ha)</strong>
                </div>

                <div class="info-row"><span>SUNGAI RAIA</span><span>31618.7 Ha</span></div>
                <div class="info-row"><span>SUNGAI TERAP</span><span>10067 Ha</span></div>
                <div class="info-row"><span>ULU KINTA</span><span>63656.7 Ha</span></div>
                <div class="info-row"><span>TEJA</span><span>25160.9 Ha</span></div>
                <div class="info-row"><span>TANJUNG TUALANG</span><span>14262 Ha</span></div>
                <div class="info-row"><span>BELANJA</span><span>11269.2 Ha</span></div>

                <p class="population"><strong>Jumlah Penduduk:</strong> <span>144,988</span></p>
                <p class="source">Sumber: Unjuran RT MDBG 2025</p>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        <div class="card p-5">
            <h3 class="card-title text-center mb-4">Jumlah Bayaran Cukai Taksiran Mengikut Status</h3>
            <div class="chart-box">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <div class="card p-5">
            <h3 class="card-title text-center mb-4">Jumlah Premis Taksiran Mengikut Mukim</h3>
            <div class="chart-box">
                <canvas id="mukimChart"></canvas>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 gap-6 mt-6">
        <div class="card p-5">
            <h3 class="card-title text-center mb-4">Jumlah Premis Taksiran Mengikut Kategori</h3>
            <div class="chart-box chart-box-wide">
                <canvas id="kategoriChart"></canvas>
            </div>
        </div>
    </section>
</main>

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

<footer class="border-t border-slate-100 py-6 text-center">
    <p class="text-xs text-slate-400">
        Majlis Daerah Batu Gajah © 2026 · Smart Assessment Dashboard
    </p>
</footer>

@include('partials.kawasan-operasi-filter')
@include('partials.lot-snap-filter')

<script>
    lucide.createIcons();

    const assessmentLayerUrl = @json(route('smartassessment.data.layer', ['layer' => 'penilaian']));
    const assessmentDashboardUrl = @json(route('smartassessment.data.dashboard'));
    const kawasanOperasiUrl = @json(route('smartassessment.data.kawasan-operasi'));
    const lotSnapUrl = @json(route('smartassessment.data.lot-snap'));
    const assessmentDirectWfsUrl = @json(config('services.mdbg.geoserver_wfs_url'));
    const assessmentWmsUrl = @json(config('services.mdbg.geoserver_wms_url'));
    const epbtURL = @json(rtrim((string) config('services.mdbg.epbt_url', 'http://175.139.242.50/epbtMDBG'), '/'));
    const imageURL = @json(rtrim((string) config('services.mdbg.image_url', 'http://175.139.242.50/smartx_mdbg_img'), '/'));

    const map = L.map('assessmentMap').setView([4.4696, 101.0411], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const cbkWmsLayer = L.tileLayer.wms(assessmentWmsUrl, {
        layers: 'MDBG:CBK',
        styles: 'CBK_Icon',
        format: 'image/png',
        transparent: true,
        version: '1.1.1',
        attribution: 'GeoServer MDBG'
    });

    const boundaryWmsLayer = L.tileLayer.wms(assessmentWmsUrl, {
        layers: 'MDBG:kaw_oper_shp,MDBG:Daerah_MDBG',
        format: 'image/png',
        transparent: true,
        version: '1.1.1',
        attribution: 'GeoServer MDBG'
    }).addTo(map);

    const taksiranIcon = L.icon({
        iconUrl: window.mapAssetBase + '/penilaian.png',
        iconSize: [30, 38],
        iconAnchor: [15, 38],
        popupAnchor: [0, -36]
    });

    const cbkIcon = L.icon({
        iconUrl: window.mapAssetBase + '/cbk.png',
        iconSize: [30, 38],
        iconAnchor: [15, 38],
        popupAnchor: [0, -36]
    });

    const taksiranLayer = L.markerClusterGroup({
        chunkedLoading: true,
        chunkInterval: 180,
        chunkDelay: 35,
        maxClusterRadius: 36,
        iconCreateFunction(cluster) {
            return L.divIcon({
                html: `<span>${cluster.getChildCount()}</span>`,
                className: 'smart-assessment-cluster',
                iconSize: [42, 42]
            });
        }
    }).addTo(map);

    const layerMap = { taksiran: taksiranLayer, cbk: cbkWmsLayer };

    document.querySelectorAll('[data-layer-toggle]').forEach((input) => {
        input.addEventListener('change', () => {
            const layer = layerMap[input.dataset.layerToggle];
            if (!layer) return;
            input.checked ? layer.addTo(map) : map.removeLayer(layer);
        });
    });

    document.getElementById('legendIcon').addEventListener('click', () => {
        document.getElementById('legendPanel').classList.toggle('show');
    });

    document.querySelectorAll('[data-epbt-close]').forEach((el) => {
        el.addEventListener('click', closePenilaianEpbtModal);
    });

    window.get_penilaian_epbt = getPenilaianEpbt;

    map.on('popupopen', (event) => {
        const button = event.popup?.getElement()?.querySelector('[data-no-akaun]');
        if (!button || button.dataset.bound === '1') return;
        button.dataset.bound = '1';
        button.addEventListener('click', () => {
            getPenilaianEpbt(button.getAttribute('data-no-akaun') || '');
        });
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

        const statusCbk = String(properties.status_cbk || properties.Status_CBK || properties.stat_cbk || '').trim().toUpperCase();

        return {
            lat,
            lng,
            properties: {
                id: properties.gid || properties.bil || '-',
                no_akaun: properties.no_akaun || '-',
                alamat: [properties.almt_hrt, properties.jln_hrt, properties.kwsn_hrt, properties.pskd_hrt, properties.neg_hrt]
                    .filter(Boolean).join(', '),
                kategori: properties.kate_tak || properties.kategori || '-',
                status_cbk: statusCbk,
                gambar_1: properties.gambar_1 || null,
                nama_pemilik: properties.nama_pemilik || ''
            }
        };
    }

    function isCbkFeature(properties) {
        return String(properties.status_cbk || '').toUpperCase() === 'Y';
    }

    function renderAssessmentFeatures(features) {
        const normalizedFeatures = window.MdbgLotSnap.snapAccounts(
            features
                .map(normalizeAssessmentFeature)
                .filter(Boolean)
                .filter((feature) => window.MdbgKawasanOperasi.isWithin(feature.lat, feature.lng))
        );
        const bounds = [];

        taksiranLayer.clearLayers();

        normalizedFeatures.forEach((feature) => {
            const icon = isCbkFeature(feature.properties) ? cbkIcon : taksiranIcon;
            const marker = L.marker([feature.lat, feature.lng], { icon })
                .bindPopup(popupContent(feature), { maxWidth: 420 });

            marker.on('popupopen', () => {
                const akaun = parsePenilaianAkaun(feature.properties.no_akaun);
                if (!akaun) return;

                fetch(`${epbtURL}/get_penilaian_epbt.php?noakaun=${encodeURIComponent(akaun)}`, {
                    headers: { Accept: 'application/json' }
                })
                    .then((response) => response.ok ? response.json() : [])
                    .then((data) => {
                        const row = Array.isArray(data) ? data[0] : null;
                        const el = marker.getPopup()?.getElement()?.querySelector('.popup-nama-pemilik');
                        if (el && row?.nama_pemilik) {
                            el.textContent = row.nama_pemilik;
                        }
                    })
                    .catch(() => null);
            });

            taksiranLayer.addLayer(marker);
            bounds.push([feature.lat, feature.lng]);
        });

        document.getElementById('assessmentMapStatus').textContent = '';
        document.getElementById('taksiranCount').textContent =
            `(${Number(normalizedFeatures.length).toLocaleString('en-US')})`;

        if (bounds.length > 0 && bounds.length <= 500) {
            map.fitBounds(bounds, { padding: [24, 24], maxZoom: 12 });
        }

        return normalizedFeatures.length > 0;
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
            propertyName: 'geom,gid,bil,no_akaun,kwsn_hrt,jln_hrt,almt_hrt,pskd_hrt,neg_hrt,kate_tak,gambar_1,lat,long'
        });

        return `${assessmentDirectWfsUrl}?${params.toString()}`;
    }

    function getPenilaianEpbt(noAkaunRaw) {
        const noAkaun = parsePenilaianAkaun(noAkaunRaw);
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

        fetch(`${epbtURL}/get_penilaian_epbt.php?noakaun=${encodeURIComponent(noAkaun)}`, {
            headers: { Accept: 'application/json' }
        })
            .then((response) => response.json())
            .then((data) => {
                loader.classList.add('hidden');
                const row = Array.isArray(data) ? data[0] : null;
                if (!row) {
                    gotData.classList.add('hidden');
                    noData.classList.remove('hidden');
                    return;
                }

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

    Promise.all([
        window.MdbgKawasanOperasi.load(kawasanOperasiUrl),
        window.MdbgLotSnap.load(lotSnapUrl)
    ]).finally(() => {
        fetch(`${assessmentLayerUrl}?limit=40000&ts=${Date.now()}`, {
            cache: 'no-store',
            headers: { Accept: 'application/json' }
        }).then((response) => {
            if (!response.ok) throw new Error('proxy');
            return response.json();
        }).then((data) => {
            if (!renderAssessmentFeatures(data.features || [])) throw new Error('empty');
        }).catch(() => fetch(directGeoServerUrl('application/json'), { cache: 'no-store' })
            .then((response) => {
                if (!response.ok) throw new Error('wfs');
                return response.json();
            })
            .then((geoJson) => {
                if (!geoJson || !Array.isArray(geoJson.features)) throw new Error('invalid');
                if (!renderAssessmentFeatures(geoJson.features)) throw new Error('empty');
            }))
            .catch(() => {
                document.getElementById('assessmentMapStatus').textContent = '';
            });
    });

    const valueLabelPlugin = {
        id: 'valueLabelPlugin',
        afterDatasetsDraw(chart) {
            if (chart.config.type === 'doughnut') return;
            const { ctx } = chart;
            ctx.save();
            ctx.fillStyle = '#000';
            ctx.font = '700 11px DM Sans';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';

            chart.data.datasets.forEach((dataset, datasetIndex) => {
                const meta = chart.getDatasetMeta(datasetIndex);
                meta.data.forEach((bar, index) => {
                    const value = dataset.data[index];
                    if (!value) return;
                    const positionY = value > 60 ? bar.y + ((bar.base - bar.y) / 2) : bar.y - 8;
                    ctx.fillText(Number(value).toLocaleString('en-US'), bar.x, positionY);
                });
            });

            ctx.restore();
        }
    };

    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } }
    };

    const statusChart = new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Bil', 'Resit', 'Jurnal', 'Tertunggak'],
            datasets: [{
                data: [0, 0, 0, 0],
                backgroundColor: ['#2438ff', '#39d94a', '#45dce5', '#ef2020']
            }]
        },
        options: { ...chartOptions, plugins: { legend: { display: true, position: 'bottom' } } }
    });

    const mukimChart = new Chart(document.getElementById('mukimChart'), {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{ data: [], backgroundColor: ['#48e6a2', '#ffb15c', '#40ddd2', '#49b9e8', '#ea70dc'] }]
        },
        options: chartOptions,
        plugins: [valueLabelPlugin]
    });

    const kategoriChart = new Chart(document.getElementById('kategoriChart'), {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{ data: [], backgroundColor: '#48ddc7' }]
        },
        options: {
            ...chartOptions,
            scales: {
                x: { ticks: { maxRotation: 45, minRotation: 45, autoSkip: false } },
                y: { beginAtZero: true }
            }
        },
        plugins: [valueLabelPlugin]
    });

    function formatAssessmentNumber(value) {
        return Number(value || 0).toLocaleString('en-US');
    }

    function renderStatusBayaran(cards = []) {
        const order = ['Bil', 'Resit', 'Jurnal', 'Tertunggak'];
        const amounts = { Bil: 0, Resit: 0, Jurnal: 0, Tertunggak: 0 };

        cards.forEach((card) => {
            if (amounts[card.name] !== undefined) {
                amounts[card.name] = Number(card.amount || 0);
            }
        });

        order.forEach((name) => {
            const el = document.querySelector(`[data-status-value="${name}"]`);
            if (el) el.textContent = formatAssessmentNumber(amounts[name]);
        });

        statusChart.data.datasets[0].data = order.map((name) => amounts[name]);
        statusChart.update();
    }

    fetch(`${assessmentDashboardUrl}?ts=${Date.now()}`, {
        cache: 'no-store',
        headers: { Accept: 'application/json' }
    })
        .then((response) => response.ok ? response.json() : Promise.reject(response))
        .then((data) => {
            renderStatusBayaran(data.statusBayaran || []);

            const mukim = data.mukim || [];
            mukimChart.data.labels = mukim.map((row) => row.label);
            mukimChart.data.datasets[0].data = mukim.map((row) => row.value);
            mukimChart.update();

            const kategori = data.kategori || [];
            kategoriChart.data.labels = kategori.map((row) => row.label);
            kategoriChart.data.datasets[0].data = kategori.map((row) => row.value);
            kategoriChart.update();
        })
        .catch(() => {
            renderStatusBayaran([]);
        });
</script>

</body>
</html>
