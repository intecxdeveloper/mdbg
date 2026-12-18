<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')
    <title>eMARRIS</title>

    @vite(['resources/css/emarris.css'])

    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>

<body class="min-h-screen">

@include('emarris-module.partials.navbarmarris')

<main class="emarris-main pt-24 pb-10 px-5 mx-auto">

    <section class="emarris-kpi-grid" aria-label="Kategori">
        <article class="emarris-kpi category-blue">
            <span>Jalan Marris (km)</span>
            <strong data-kpi="jalan">0</strong>
        </article>

        <article class="emarris-kpi category-red">
            <span>Jumlah Papan Tanda</span>
            <strong data-kpi="papan">0</strong>
        </article>

        <article class="emarris-kpi category-orange">
            <span>Jumlah Bonggol</span>
            <strong data-kpi="bonggol">0</strong>
        </article>

        <article class="emarris-kpi category-yellow">
            <span>Jumlah Lampu Jalan</span>
            <strong data-kpi="lampu">0</strong>
        </article>
    </section>

    <section class="dashboard-grid mt-6">
        <div class="card p-5">
            <h3 class="card-title mb-4">Taburan Jalan MARRIS</h3>

            <div class="map-wrapper">
                <div id="map"></div>

                <button id="legendIcon" class="legend-icon-btn" type="button" aria-label="Papar petunjuk peta">
                    <i data-lucide="list"></i>
                </button>

                <div id="legendPanel" class="map-legend">
                    <p class="legend-help">Pilih data yang hendak dipaparkan</p>

                    <label class="legend-item is-hidden" for="filter-bonggol">
                        <input id="filter-bonggol" class="legend-filter" type="checkbox" data-layer="bonggol">
                        <img src="{{ asset('images/bonggol.png') }}" alt="Bonggol">
                        <span>Bonggol</span>
                    </label>

                    <label class="legend-item is-hidden" for="filter-lampu-lysaght">
                        <input id="filter-lampu-lysaght" class="legend-filter" type="checkbox" data-layer="lampu_lysaght">
                        <img src="{{ asset('images/lysaght.png') }}" alt="Lampu Lysaght">
                        <span>Lampu Lysaght</span>
                    </label>

                    <label class="legend-item is-hidden" for="filter-lampu-konkrit">
                        <input id="filter-lampu-konkrit" class="legend-filter" type="checkbox" data-layer="lampu_konkrit">
                        <img src="{{ asset('images/lampu_jalan.png') }}" alt="Lampu Konkrit">
                        <span>Lampu Konkrit</span>
                    </label>

                    <label class="legend-item is-hidden" for="filter-papan-amaran">
                        <input id="filter-papan-amaran" class="legend-filter" type="checkbox" data-layer="papan_amaran">
                        <img src="{{ asset('images/pt-amaran.png') }}" alt="Papan Tanda Amaran">
                        <span>Papan Tanda Amaran</span>
                    </label>

                    <label class="legend-item is-hidden" for="filter-papan-arah">
                        <input id="filter-papan-arah" class="legend-filter" type="checkbox" data-layer="papan_arah">
                        <img src="{{ asset('images/pt-arah.png') }}" alt="Papan Tanda Arah">
                        <span>Papan Tanda Arah</span>
                    </label>

                    <label class="legend-item is-hidden" for="filter-papan-jalan">
                        <input id="filter-papan-jalan" class="legend-filter" type="checkbox" data-layer="papan_jalan">
                        <img src="{{ asset('images/pt-jalan.png') }}" alt="Papan Tanda Jalan">
                        <span>Papan Tanda Jalan</span>
                    </label>

                    <label class="legend-item is-hidden" for="filter-papan-taman">
                        <input id="filter-papan-taman" class="legend-filter" type="checkbox" data-layer="papan_taman">
                        <img src="{{ asset('images/pt-taman.png') }}" alt="Papan Tanda Taman">
                        <span>Papan Tanda Taman</span>
                    </label>

                    <label class="legend-item is-hidden" for="filter-point-mula">
                        <input id="filter-point-mula" class="legend-filter" type="checkbox" data-layer="point_mula">
                        <img src="{{ asset('images/point_mula_jrb_plb.png') }}" alt="Point Mula">
                        <span>Point Mula</span>
                    </label>

                    <label class="legend-item is-hidden" for="filter-point-akhir">
                        <input id="filter-point-akhir" class="legend-filter" type="checkbox" data-layer="point_akhir">
                        <img src="{{ asset('images/point_akhir_jrb_plb.png') }}" alt="Point Akhir">
                        <span>Point Akhir</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="card p-5">
            <h3 class="card-title mb-4">Maklumat Ringkas MDBG</h3>

            <div id="summaryContent" class="summary-grid" aria-live="polite">
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        <div class="card p-5">
            <h3 class="card-title text-center mb-4">Jumlah Lampu Mengikut Jenis</h3>
            <div class="chart-box lampu-chart-box">
                <canvas id="lampuChart"></canvas>
            </div>
        </div>

        <div class="card p-5">
            <h3 class="card-title text-center mb-4">
                Jumlah Jalan MARRIS Mengikut Lokasi
            </h3>

            <div class="road-location-panel">
                <label class="road-location-search">
                    <i data-lucide="search"></i>
                    <input
                        id="jalanLokasiSearch"
                        type="search"
                        placeholder="Cari lokasi..."
                        autocomplete="off"
                    >
                </label>

                <div id="jalanLokasiList" class="road-location-list" aria-live="polite">
                </div>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 gap-6 mt-6">
        <div class="card p-5">
            <h3 class="card-title text-center mb-4">Jumlah Papan Tanda Mengikut Jenis</h3>
            <div class="chart-box lower-bar-chart lower-bar-chart-wide">
                <canvas id="papanTandaChart"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="card p-5">
                <h3 class="card-title text-center mb-4">Jumlah Point Mula Mengikut Kategori Jalan</h3>
                <div class="chart-box lower-bar-chart">
                    <canvas id="pointJrbChart"></canvas>
                </div>
            </div>

            <div class="card p-5">
                <h3 class="card-title text-center mb-4">Jumlah Point Akhir Mengikut Kategori PLB</h3>
                <div class="chart-box lower-bar-chart">
                    <canvas id="pointPlbChart"></canvas>
                </div>
            </div>
        </div>
    </section>

</main>

<footer class="border-t border-slate-100 py-6 text-center">
    <p class="text-xs text-slate-400">
        Majlis Daerah Batu Gajah © 2026 · eMARRIS Dashboard
    </p>
</footer>

<script>
    lucide.createIcons();

    const map = L.map('map').setView([4.4696, 101.0411], 11);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const dashboardDataUrl = @json(route('emarris.data.dashboard'));
    const dashboardWmsUrl = @json(config('services.mdbg.geoserver_wms_url'));
    const initialDashboardData = @json($initialDashboardData ?? null);
    const layerBaseUrl = @json(url('/emarris/data/layer'));
    const layerUrl = (layer, limit) => `${layerBaseUrl}/${layer}?limit=${limit}`;

    const legendIcon = document.getElementById('legendIcon');
    const legendPanel = document.getElementById('legendPanel');

    legendIcon.addEventListener('click', function () {
        legendPanel.classList.toggle('show');
    });

    const markerIcons = {
        bonggol: "{{ asset('images/bonggol.png') }}",
        lampu_lysaght: "{{ asset('images/lysaght.png') }}",
        lampu_konkrit: "{{ asset('images/lampu_jalan.png') }}",
        papan_amaran: "{{ asset('images/pt-amaran.png') }}",
        papan_arah: "{{ asset('images/pt-arah.png') }}",
        papan_jalan: "{{ asset('images/pt-jalan.png') }}",
        papan_taman: "{{ asset('images/pt-taman.png') }}",
        point_mula: "{{ asset('images/point_mula_jrb_plb.png') }}",
        point_akhir: "{{ asset('images/point_akhir_jrb_plb.png') }}"
    };

    const filterableLayers = Object.fromEntries(
        Object.keys(markerIcons).map(type => [type, L.layerGroup()])
    );

    const loadedFilterLayers = new Set();
    const loadingFilterLayers = new Map();
    const sourceRequests = new Map();

    const filterLayerConfig = {
        bonggol: [
            { source: 'bonggol', limit: 300 }
        ],
        lampu_lysaght: [
            {
                source: 'lampu',
                limit: 700,
                filter: feature => String(feature.properties?.JNS_LAMPU || '').toUpperCase() === 'LYSAGHT'
            }
        ],
        lampu_konkrit: [
            {
                source: 'lampu',
                limit: 700,
                filter: feature => String(feature.properties?.JNS_LAMPU || '').toUpperCase() === 'KONKRIT'
            }
        ],
        papan_amaran: [
            { source: 'papan_amaran', limit: 300 }
        ],
        papan_arah: [
            { source: 'papan_arah', limit: 150 }
        ],
        papan_jalan: [
            { source: 'papan_jalan', limit: 300 }
        ],
        papan_taman: [
            { source: 'papan_taman', limit: 100 }
        ],
        point_mula: [
            { source: 'mula_jrb', limit: 250 },
            { source: 'mula_plb', limit: 150 }
        ],
        point_akhir: [
            { source: 'akhir_jrb', limit: 250 },
            { source: 'akhir_plb', limit: 150 }
        ]
    };

    const escapeHtml = value => String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');

    const popupValue = (properties, keys) => {
        for (const key of keys) {
            if (properties[key] !== undefined && properties[key] !== null && properties[key] !== '') {
                return properties[key];
            }
        }

        return '-';
    };

    function createGeoJsonLayer(geoJson, options = {}) {
        return L.geoJSON(geoJson, {
            style: options.style,
            pointToLayer(feature, latlng) {
                const icon = L.icon({
                    iconUrl: markerIcons[options.type],
                    iconSize: [26, 26],
                    iconAnchor: [13, 26],
                    popupAnchor: [0, -24]
                });

                return L.marker(latlng, { icon });
            },
            onEachFeature(feature, layer) {
                const properties = feature.properties || {};
                const title = popupValue(properties, ['NAM_JLN', 'nama_jalan', 'NAM_TMN', 'NAM_KWSN', 'OBJ_ID']);
                const category = popupValue(properties, ['JNS_LAMPU', 'JNS_BONG', 'KANDUNGAN', 'JNS_JLN', 'JKPM']);
                const objectId = popupValue(properties, ['OBJ_ID', 'obj_id']);

                layer.bindPopup(`
                    <strong>${escapeHtml(title)}</strong><br>
                    Kategori: ${escapeHtml(category)}<br>
                    ID: ${escapeHtml(objectId)}
                `);
            }
        });
    }

    function addFilterableGeoJson(geoJson, filterType) {
        const layer = createGeoJsonLayer(geoJson, { type: filterType });
        filterableLayers[filterType].addLayer(layer);

        return layer;
    }

    function filterFeatures(geoJson, callback) {
        return {
            ...geoJson,
            features: (geoJson.features || []).filter(callback)
        };
    }

    function fetchLayerSource(source, limit) {
        const key = `${source}:${limit}`;

        if (!sourceRequests.has(key)) {
            sourceRequests.set(key, fetch(layerUrl(source, limit), {
                    headers: { Accept: 'application/json' }
                })
                .then(response => {
                    if (!response.ok) throw new Error(`Layer ${source} gagal dimuatkan`);

                    return response.json();
                })
                .catch(error => {
                    sourceRequests.delete(key);
                    throw error;
                }));
        }

        return sourceRequests.get(key);
    }

    async function loadFilterLayer(filterType) {
        if (loadedFilterLayers.has(filterType)) return;
        if (loadingFilterLayers.has(filterType)) return loadingFilterLayers.get(filterType);

        const input = document.querySelector(`.legend-filter[data-layer="${filterType}"]`);
        const legendItem = input?.closest('.legend-item');
        legendItem?.classList.remove('has-error');
        legendItem?.classList.add('is-loading');

        const request = Promise.all(
            filterLayerConfig[filterType].map(async config => {
                const geoJson = await fetchLayerSource(config.source, config.limit);
                const filteredGeoJson = config.filter
                    ? filterFeatures(geoJson, config.filter)
                    : geoJson;

                addFilterableGeoJson(filteredGeoJson, filterType);
            })
        )
            .then(() => loadedFilterLayers.add(filterType))
            .finally(() => {
                loadingFilterLayers.delete(filterType);
                legendItem?.classList.remove('is-loading');
            });

        loadingFilterLayers.set(filterType, request);

        return request;
    }

    document.querySelectorAll('.legend-filter').forEach(input => {
        input.addEventListener('change', async function () {
            const filterType = this.dataset.layer;
            const layer = filterableLayers[filterType];
            const legendItem = this.closest('.legend-item');

            if (!layer) return;

            if (this.checked) {
                try {
                    await loadFilterLayer(filterType);

                    if (this.checked && !map.hasLayer(layer)) {
                        layer.addTo(map);
                    }
                } catch (error) {
                    this.checked = false;
                    legendItem.classList.add('has-error');
                }
            } else {
                map.removeLayer(layer);
            }

            legendItem.classList.toggle('is-hidden', !this.checked);
        });
    });

    async function loadMapData() {
        const fallbackRoadLayer = L.tileLayer.wms(dashboardWmsUrl, {
            layers: 'MDBG:Jln_marris_JRB,MDBG:Jln_marris_PLB',
            format: 'image/png',
            transparent: true,
            version: '1.1.1',
            opacity: .92,
            updateWhenIdle: true,
            keepBuffer: 2
        }).addTo(map);

        const roads = [
            ['jalan_jrb', 2500, { color: '#16a34a', weight: 3 }],
            ['jalan_plb', 1000, { color: '#f97316', weight: 3 }]
        ];

        const results = await Promise.allSettled(
            roads.map(async ([source, limit, style]) => ({
                style,
                geoJson: await fetchLayerSource(source, limit)
            }))
        );

        const bounds = [];

        results.forEach(result => {
            if (result.status !== 'fulfilled') return;

            const layer = createGeoJsonLayer(result.value.geoJson, {
                style: result.value.style
            }).addTo(map);

            if (layer.getBounds().isValid()) {
                bounds.push(layer.getBounds());
            }
        });

        if (bounds.length) {
            map.removeLayer(fallbackRoadLayer);
            const combined = bounds.reduce((current, next) => current.extend(next));
            map.fitBounds(combined, { padding: [20, 20], maxZoom: 14 });
        }
    }

    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.color = '#64748b';

    const palette = ['#0F4C81', '#38bdf8', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6', '#14b8a6'];

    const barValuePlugin = {
        id: 'barValuePlugin',
        afterDatasetsDraw(chart, args, pluginOptions) {
            if (!pluginOptions.enabled) return;

            const context = chart.ctx;

            context.save();
            context.fillStyle = pluginOptions.color || '#0f172a';
            context.font = `700 ${pluginOptions.fontSize || 13}px 'DM Sans', sans-serif`;
            context.textAlign = 'center';
            context.textBaseline = 'middle';

            chart.getDatasetMeta(0).data.forEach((bar, index) => {
                const value = Number(chart.data.datasets[0].data[index] || 0);
                const position = bar.getCenterPoint();

                context.fillText(value.toLocaleString('en-MY'), position.x, position.y);
            });

            context.restore();
        }
    };

    Chart.register(barValuePlugin);
    function createChart(id, type, values, options = {}) {
        Chart.getChart(id)?.destroy();
        const labels = Object.keys(values);
        const data = Object.values(values);
        const isDoughnut = type === 'doughnut';

        return new Chart(document.getElementById(id), {
            type,
            data: {
                labels,
                datasets: [{
                    data,
                    backgroundColor: labels.map((_, index) => palette[index % palette.length]),
                    borderWidth: isDoughnut ? 0 : 1,
                    borderRadius: type === 'bar' ? 5 : 0,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: options.horizontal ? 'y' : 'x',
                radius: isDoughnut ? '76%' : undefined,
                cutout: isDoughnut ? '58%' : undefined,
                plugins: {
                    legend: {
                        display: isDoughnut,
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label(context) {
                                const value = Number(context.raw || 0);

                                if (!isDoughnut) {
                                    return `${context.label}: ${value.toLocaleString('en-MY')}`;
                                }

                                const total = context.dataset.data.reduce(
                                    (sum, item) => sum + Number(item || 0),
                                    0
                                );
                                const percentage = total > 0
                                    ? ((value / total) * 100).toFixed(1)
                                    : '0.0';

                                return `${context.label}: ${value.toLocaleString('en-MY')} (${percentage}%)`;
                            }
                        }
                    }
                },
                scales: isDoughnut ? {} : {
                    x: {
                        beginAtZero: true,
                        grid: {
                            display: Boolean(options.horizontal),
                            drawBorder: false
                        },
                        border: {
                            display: true
                        },
                        ticks: {
                            color: '#94a3b8',
                            padding: 8,
                            precision: 0
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            display: true,
                            color: 'rgba(148, 163, 184, .16)'
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: '#475569',
                            padding: 8
                        }
                    }
                }
            }
        });
    }

    function createLowerBarChart(id, values, colors) {
        Chart.getChart(id)?.destroy();
        const labels = Object.keys(values);
        const data = Object.values(values);
        const maximum = Math.max(...data, 0);
        const suggestedMax = Math.ceil((maximum * 1.1) / 200) * 200;

        return new Chart(document.getElementById(id), {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    data,
                    backgroundColor: colors,
                    borderWidth: 0,
                    borderRadius: 0,
                    barPercentage: labels.length === 2 ? .72 : .82,
                    categoryPercentage: labels.length === 2 ? .72 : .88
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label(context) {
                                return `${context.label}: ${Number(context.raw).toLocaleString('en-MY')}`;
                            }
                        }
                    },
                    barValuePlugin: {
                        enabled: true,
                        color: '#0f172a',
                        fontSize: 13
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: true,
                            color: 'rgba(148, 163, 184, .24)'
                        },
                        border: {
                            color: '#cbd5e1'
                        },
                        ticks: {
                            color: '#64748b',
                            font: {
                                size: 13
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        suggestedMax,
                        grid: {
                            color: 'rgba(148, 163, 184, .28)'
                        },
                        border: {
                            color: '#cbd5e1'
                        },
                        ticks: {
                            color: '#64748b',
                            precision: 0,
                            callback(value) {
                                return Number(value).toLocaleString('en-MY');
                            }
                        }
                    }
                }
            }
        });
    }

    function formatArea(value) {
        return Number(value).toLocaleString('en-MY', {
            maximumFractionDigits: 1
        });
    }

    function renderAdministration(administration) {
        document.getElementById('summaryContent').innerHTML = `
            <div class="administration-card">
                <h4>Kawasan Pentadbiran:</h4>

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

                <p class="administration-source">
                    Sumber: ${escapeHtml(administration.source)}
                </p>
            </div>
        `;
    }

    function formatSummaryNumber(value, decimals = 0) {
        const number = Number(value || 0);

        return number.toLocaleString('en-MY', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
        });
    }

    function renderCategorySummary(summary = {}) {
        const roadLength = Number(summary.panjang_jalan_km || 0);
        const roadLengthDecimals = roadLength > 0 && roadLength < 100 ? 2 : 0;

        const setKpi = (key, value) => {
            const el = document.querySelector(`[data-kpi="${key}"]`);
            if (el) el.textContent = value;
        };

        setKpi('jalan', formatSummaryNumber(roadLength, roadLengthDecimals));
        setKpi('papan', formatSummaryNumber(summary.papan_tanda));
        setKpi('bonggol', formatSummaryNumber(summary.bonggol));
        setKpi('lampu', formatSummaryNumber(summary.lampu));
    }

    let roadLocationEntries = [];

    function titleCaseLocation(value) {
        return String(value)
            .toLocaleLowerCase('ms-MY')
            .replace(/(^|[\s/@-])\p{L}/gu, letter => letter.toLocaleUpperCase('ms-MY'));
    }

    function renderRoadLocations(searchTerm = '') {
        const query = searchTerm.trim().toLocaleLowerCase('ms-MY');
        const filteredEntries = roadLocationEntries.filter(([location]) =>
            location.toLocaleLowerCase('ms-MY').includes(query)
        );
        const container = document.getElementById('jalanLokasiList');

        if (!filteredEntries.length) {
            container.innerHTML = `
                <div class="road-location-empty">
                    Tiada lokasi dijumpai.
                </div>
            `;
            return;
        }

        container.innerHTML = filteredEntries.map(([location, total]) => {
            const originalIndex = roadLocationEntries.findIndex(([name]) => name === location);

            return `
                <div class="road-location-row">
                    <span class="road-location-name">
                        ${originalIndex + 1}. ${escapeHtml(titleCaseLocation(location))}
                    </span>
                    <span class="road-location-count">
                        ${Number(total).toLocaleString('en-MY')}
                    </span>
                </div>
            `;
        }).join('');
    }

    document.getElementById('jalanLokasiSearch').addEventListener('input', function () {
        renderRoadLocations(this.value);
    });

    async function loadDashboardData() {
        const response = await fetch(dashboardDataUrl, {
            headers: { Accept: 'application/json' }
        });

        if (!response.ok) {
            throw new Error('Dashboard data request failed.');
        }

        const data = await response.json();

        renderDashboardData(data);
    }

    function renderDashboardData(data) {
        renderAdministration(data.administration);
        renderCategorySummary(data.summary);
        roadLocationEntries = Object.entries(data.jalan_lokasi);
        renderRoadLocations();
        createChart('lampuChart', 'doughnut', data.lampu);
        createLowerBarChart(
            'papanTandaChart',
            data.papan_tanda,
            ['#be185d', '#0ea5a4', '#315f9f', '#e8b4a8']
        );
        createLowerBarChart(
            'pointJrbChart',
            data.point_mula,
            ['#2eae3b', '#22e83f']
        );
        createLowerBarChart(
            'pointPlbChart',
            data.point_akhir,
            ['#e9160b', '#e72c42']
        );
    }

    if (initialDashboardData) {
        renderDashboardData(initialDashboardData);
    }

    Promise.allSettled([loadMapData(), loadDashboardData()])
        .then(results => {
            if (results[1].status === 'rejected' && !initialDashboardData) {
                document.getElementById('summaryContent').innerHTML = '';
            }
        });
</script>

</body>
</html>
