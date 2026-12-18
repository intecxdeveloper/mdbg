<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laporan Fasiliti</title>

    @vite([
        'resources/css/app.css',
        'resources/css/dashboard.css',
        'resources/css/facility.css'
    ])

    <link rel="preconnect" href="https://fonts.googleapis.com">
<script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="facility-gis-page min-h-screen bg-slate-50 pt-24">
    @include('facility.partials.navbar')

    <main class="facility-report-shell max-w-7xl mx-auto px-6 py-8">
        <section class="facility-report-content">
            <div class="gis-page-heading facility-report-heading">
                <div>
                    <p class="facility-eyebrow">Modul Laporan</p>
                    <h1>Laporan Fasiliti</h1>
                    <p>Jana, tapis dan eksport laporan aset fasiliti mengikut kategori data semasa.</p>
                </div>

                <a href="{{ route('facility.gis') }}" class="facility-report-secondary-action">
                    <i data-lucide="map"></i>
                    <span>Buka GIS</span>
                </a>
            </div>

            <div class="facility-report-tabs" role="tablist" aria-label="Paparan laporan fasiliti">
                <button type="button" class="active" data-facility-report-tab="laporan">
                    <i data-lucide="file-text"></i>
                    <span>Laporan</span>
                </button>

                <button type="button" data-facility-report-tab="statistik">
                    <i data-lucide="bar-chart-3"></i>
                    <span>Statistik</span>
                </button>
            </div>

            <section id="facilityReportPanel" class="facility-report-card" data-facility-report-panel="laporan">
                <div class="facility-report-toolbar">
                    <div class="facility-report-filter">
                        <label for="reportType">Carian Maklumat Data</label>

                        <div class="facility-report-select" data-report-select>
                            <button id="reportTypeButton" type="button" aria-haspopup="listbox" aria-expanded="false">
                                <span data-selected-label>Pilih jenis laporan</span>
                                <i data-lucide="chevron-down"></i>
                            </button>

                            <input id="reportType" type="hidden" value="">

                            <div class="facility-report-select-menu" role="listbox">
                                <button type="button" role="option" data-value="harta">Harta</button>
                                <button type="button" role="option" data-value="sewaan">Sewaan</button>
                                <button type="button" role="option" data-value="padang">Padang</button>
                                <button type="button" role="option" data-value="tanah_lapang">Tanah Lapang</button>
                                <button type="button" role="option" data-value="lampu_jalan">Lampu Jalan</button>
                                <button type="button" role="option" data-value="parking">Parking</button>
                                <button type="button" role="option" data-value="pptnda_arh">Papan Tanda Arah</button>
                                <button type="button" role="option" data-value="pptnda_tmn">Papan Tanda Taman</button>
                                <button type="button" role="option" data-value="pptnda_amran">Papan Tanda Amaran</button>
                                <button type="button" role="option" data-value="pptnda_jln">Papan Tanda Jalan</button>
                            </div>
                        </div>
                    </div>

                    <div id="reportPrimaryFilter" class="facility-report-filter hidden">
                        <label id="reportPrimaryLabel" for="reportPrimarySelect">Mukim</label>
                        <select id="reportPrimarySelect" class="facility-report-native-select">
                            <option value="Semua">Semua</option>
                        </select>
                    </div>

                    <div id="reportSecondaryFilter" class="facility-report-filter hidden">
                        <label id="reportSecondaryLabel" for="reportSecondarySelect">Jenis Harta</label>
                        <select id="reportSecondarySelect" class="facility-report-native-select" disabled>
                            <option value="Semua">Semua</option>
                        </select>
                    </div>

                    <div class="facility-report-actions">
                        <button id="generateReportBtn" type="button" class="facility-report-primary-button">
                            <i data-lucide="play-circle"></i>
                            <span>Jana Laporan</span>
                        </button>

                        <button id="exportReportPdf" type="button" class="facility-report-export pdf" disabled>
                            <i data-lucide="file-type-2"></i>
                            <span>PDF</span>
                        </button>

                        <button id="exportReportExcel" type="button" class="facility-report-export excel" disabled>
                            <i data-lucide="file-spreadsheet"></i>
                            <span>Excel</span>
                        </button>
                    </div>

                    <div class="facility-report-search">
                        <input id="reportSearch" type="search" placeholder="Carian Data">
                        <button id="clearReportSearch" type="button" aria-label="Kosongkan carian">
                            <i data-lucide="x"></i>
                        </button>
                    </div>
                </div>

                <div class="facility-report-table-wrap">
                    <div id="reportSelectionSummary" class="facility-report-selection-summary hidden"></div>

                    <table class="facility-report-table">
                        <thead id="reportTableHead"></thead>

                        <tbody id="reportTableBody"></tbody>
                    </table>

                    <div id="reportEmptyState" class="facility-report-empty">
                        <div class="facility-report-empty-icon">
                            <i data-lucide="folder-search"></i>
                        </div>

                        <h2>Tiada Maklumat</h2>
                        <p>Pilih jenis laporan dan jana laporan untuk memaparkan rekod fasiliti di sini.</p>
                    </div>
                </div>

                <div class="facility-report-pagination">
                    <label>
                        Item sehalaman:
                        <select id="reportPerPage">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </label>

                    <span id="reportResultText">0 daripada 0</span>

                    <button id="reportPreviousPage" type="button" disabled aria-label="Halaman sebelumnya">
                        <i data-lucide="chevron-left"></i>
                    </button>

                    <button id="reportNextPage" type="button" disabled aria-label="Halaman seterusnya">
                        <i data-lucide="chevron-right"></i>
                    </button>
                </div>
            </section>

            <section id="facilityStatisticPanel" class="facility-report-stat-panel hidden" data-facility-report-panel="statistik">
                @include('facility.partials.charts', ['chartHeading' => 'Laporan Statistik'])
            </section>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            lucide.createIcons();

            const search = document.getElementById('reportSearch');
            const clear = document.getElementById('clearReportSearch');
            const generate = document.getElementById('generateReportBtn');
            const exportPdf = document.getElementById('exportReportPdf');
            const exportExcel = document.getElementById('exportReportExcel');
            const reportSelect = document.querySelector('[data-report-select]');
            const reportSelectButton = document.getElementById('reportTypeButton');
            const reportType = document.getElementById('reportType');
            const selectedLabel = document.querySelector('[data-selected-label]');
            const primaryFilter = document.getElementById('reportPrimaryFilter');
            const secondaryFilter = document.getElementById('reportSecondaryFilter');
            const primaryLabel = document.getElementById('reportPrimaryLabel');
            const secondaryLabel = document.getElementById('reportSecondaryLabel');
            const primarySelect = document.getElementById('reportPrimarySelect');
            const secondarySelect = document.getElementById('reportSecondarySelect');
            const tableHead = document.getElementById('reportTableHead');
            const tableBody = document.getElementById('reportTableBody');
            const emptyState = document.getElementById('reportEmptyState');
            const selectionSummary = document.getElementById('reportSelectionSummary');
            const resultText = document.getElementById('reportResultText');
            const perPage = document.getElementById('reportPerPage');
            const previousPage = document.getElementById('reportPreviousPage');
            const nextPage = document.getElementById('reportNextPage');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const reportOptionsUrl = @json(route('facility.report.options'));
            const reportDataUrl = @json(route('facility.report.data'));
            const exportPdfUrl = @json(route('facility.report.export', ['format' => 'pdf']));
            const exportExcelUrl = @json(route('facility.report.export', ['format' => 'excel']));
            const reportFilterConfig = {
                harta: {
                    primaryLabel: 'Mukim',
                    primaryPayloadKey: 'mukim',
                    secondaryLabel: 'Jenis Harta',
                    responseKey: 'jenis_hrt',
                    responseItemKey: 'jenis_hrt',
                    payloadKey: 'jenisHarta',
                    primaryOptions: @json(collect($mukimHarta)->map(fn ($item) => ['label' => $item['mukim_hrt'] ?? null, 'value' => $item['mukim_hrt'] ?? null])->filter(fn ($item) => filled($item['value']))->values())
                },
                sewaan: {
                    primaryLabel: 'Mukim',
                    primaryPayloadKey: 'mukim',
                    secondaryLabel: 'Kategori Sewaan',
                    responseKey: 'kategoriSewaan',
                    responseItemKey: 'kate_sewa',
                    payloadKey: 'kategoriSewa',
                    primaryOptions: @json(collect($mukimSewaan)->map(fn ($item) => ['label' => $item['mukim'] ?? null, 'value' => $item['kod_muk'] ?? $item['mukim'] ?? null])->filter(fn ($item) => filled($item['value']))->values())
                },
                tanah_lapang: {
                    primaryLabel: 'Mukim',
                    primaryPayloadKey: 'mukim',
                    secondaryLabel: 'Status Warta',
                    responseKey: 'status_warta',
                    responseItemKey: 'sts_warta',
                    payloadKey: 'status',
                    primaryOptions: @json(collect($mukimTanahLapang)->map(fn ($item) => ['label' => $item['mukim'] ?? null, 'value' => $item['kod_muk'] ?? null])->filter(fn ($item) => filled($item['value']))->values())
                },
                lampu_jalan: {
                    primaryLabel: 'Taman',
                    primaryPayloadKey: 'tmn',
                    secondaryLabel: 'Jenis Lampu',
                    responseKey: 'jns_lampu',
                    responseItemKey: 'jns_lampu',
                    payloadKey: 'jenisLampu',
                    // list_taman kod_tmn is often empty — use nama like Angular name matching.
                    primaryOptions: @json(collect($tamanList)->map(fn ($item) => ['label' => $item['nama_tmn'] ?? null, 'value' => $item['kod_tmn'] ?: ($item['nama_tmn'] ?? null)])->filter(fn ($item) => filled($item['value']))->values())
                },
                pptnda_arh: {
                    primaryLabel: 'Taman',
                    primaryPayloadKey: 'tmn',
                    secondaryLabel: 'Kandungan',
                    responseKey: 'kandungan',
                    responseItemKey: 'kandungan',
                    payloadKey: 'kandungan',
                    primaryOptions: @json(collect($tamanList)->map(fn ($item) => ['label' => $item['nama_tmn'] ?? null, 'value' => $item['kod_tmn'] ?? $item['nama_tmn'] ?? null])->filter(fn ($item) => filled($item['value']))->values())
                },
                pptnda_amran: {
                    primaryLabel: 'Taman',
                    primaryPayloadKey: 'tmn',
                    secondaryLabel: 'Kandungan',
                    responseKey: 'kandungan',
                    responseItemKey: 'kandungan',
                    payloadKey: 'kandungan',
                    primaryOptions: @json(collect($tamanList)->map(fn ($item) => ['label' => $item['nama_tmn'] ?? null, 'value' => $item['kod_tmn'] ?? $item['nama_tmn'] ?? null])->filter(fn ($item) => filled($item['value']))->values())
                },
                padang: {
                    primaryLabel: 'Taman',
                    primaryPayloadKey: 'tmn',
                    primaryOptions: @json(collect($tamanList)->map(fn ($item) => ['label' => $item['nama_tmn'] ?? null, 'value' => $item['kod_tmn'] ?? $item['nama_tmn'] ?? null])->filter(fn ($item) => filled($item['value']))->values())
                },
                parking: {
                    primaryLabel: 'Taman',
                    primaryPayloadKey: 'tmn',
                    primaryOptions: @json(collect($tamanList)->map(fn ($item) => ['label' => $item['nama_tmn'] ?? null, 'value' => $item['kod_tmn'] ?? $item['nama_tmn'] ?? null])->filter(fn ($item) => filled($item['value']))->values())
                },
                pptnda_tmn: {
                    primaryLabel: 'Taman',
                    primaryPayloadKey: 'tmn',
                    primaryOptions: @json(collect($tamanList)->map(fn ($item) => ['label' => $item['nama_tmn'] ?? null, 'value' => $item['kod_tmn'] ?? $item['nama_tmn'] ?? null])->filter(fn ($item) => filled($item['value']))->values())
                },
                pptnda_jln: {
                    primaryLabel: 'Taman',
                    primaryPayloadKey: 'tmn',
                    primaryOptions: @json(collect($tamanList)->map(fn ($item) => ['label' => $item['nama_tmn'] ?? null, 'value' => $item['kod_tmn'] ?? $item['nama_tmn'] ?? null])->filter(fn ($item) => filled($item['value']))->values())
                }
            };
            const hartaHeaders = {
                jenis_hrt: 'Jenis Harta',
                nilai_sms: 'Nilai Semasa (RM)',
                luas: 'Luas',
                dae_hrt: 'Daerah',
                daerah: 'Daerah',
                mukim_hrt: 'Mukim',
                total: 'Jumlah'
            };
            const reportHeaderLabels = {
                harta: ['Jenis Harta', 'Nilai Semasa (RM)', 'Luas', 'Daerah', 'Mukim', 'Jumlah'],
                sewaan: ['No. Akaun', 'Jenis Sewaan', 'Kategori Sewaan', 'Lokasi', 'Mukim', 'Jumlah'],
                tanah_lapang: ['Status Warta', 'Aktiviti', 'Aktiviti 2', 'No. Lot', 'Nama Taman', 'Luas Hektar (Ha)', 'Jumlah'],
                padang: ['Nama Taman', 'Luas (KM)', 'Luas (H)', 'Luas (Ekar)', 'Aktiviti', 'Aktiviti 2', 'Jumlah'],
                parking: ['Nama Taman', 'Latitud', 'Longitud', 'No. Petak', 'Jumlah'],
                lampu_jalan: ['Jenis Lampu', 'Bil. Lampu', 'Nama Jalan', 'Nama Taman', 'Poskod', 'Latitud', 'Longitud', 'Jumlah'],
                pptnda_arh: ['Jenis Papan Tanda', 'Kandungan', 'Nama Jalan', 'Nama Taman', 'Poskod', 'Daerah', 'Latitud', 'Longitud', 'Jumlah'],
                pptnda_tmn: ['Nama Taman', 'Poskod', 'Daerah', 'Latitud', 'Longitud', 'Jumlah'],
                pptnda_amran: ['Jenis Papan Tanda', 'Kandungan', 'Nama Jalan', 'Nama Taman', 'Poskod', 'Daerah', 'Latitud', 'Longitud', 'Jumlah'],
                pptnda_jln: ['Nama Jalan', 'Nama Taman', 'Poskod', 'Daerah', 'Jumlah']
            };
            let reportRows = [];
            let filteredRows = [];
            let currentPage = 1;
            let reportChartsRendered = false;

            clear.addEventListener('click', function () {
                search.value = '';
                applySearch();
                search.focus();
            });

            generate.addEventListener('click', async function () {
                const config = reportFilterConfig[reportType.value];
                if (!config) {
                    focusEmptyState('Kategori ini menggunakan penapis Taman dan akan disambungkan berasingan.');
                    return;
                }

                setLoading(true);

                try {
                    const payload = {
                        type: reportType.value
                    };
                    payload[config.primaryPayloadKey] = primarySelect.value || 'Semua';
                    if (config.payloadKey) {
                        payload[config.payloadKey] = secondarySelect.value || 'Semua';
                    }
                    const response = await postJson(reportDataUrl, payload);

                    reportRows = Array.isArray(response.result)
                        ? response.result.map(normalizeReportRow)
                        : [];
                    currentPage = 1;
                    renderSelectionSummary(config);
                    applySearch();
                    updateExportButtons();
                } catch (error) {
                    reportRows = [];
                    updateExportButtons();
                    selectionSummary.classList.add('hidden');
                    renderTable([]);
                    focusEmptyState('Data laporan tidak dapat dimuatkan. Sila cuba lagi.');
                } finally {
                    setLoading(false);
                }
            });

            reportSelectButton.addEventListener('click', function () {
                const isOpen = reportSelect.classList.toggle('is-open');

                reportSelectButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            reportSelect.querySelectorAll('[role="option"]').forEach(function (option) {
                option.addEventListener('click', function () {
                    reportType.value = option.dataset.value;
                    selectedLabel.textContent = option.textContent;

                    reportSelect.querySelectorAll('[role="option"]').forEach(function (item) {
                        item.classList.toggle('is-selected', item === option);
                    });

                    reportSelect.classList.remove('is-open');
                    reportSelectButton.setAttribute('aria-expanded', 'false');

                    const config = reportFilterConfig[option.dataset.value];
                    primaryFilter.classList.toggle('hidden', !config);
                    secondaryFilter.classList.toggle('hidden', !config || !config.secondaryLabel);
                    reportRows = [];
                    updateExportButtons();
                    renderTable([]);

                    if (config) {
                        configureReportFilters(option.dataset.value, config);
                    }
                });
            });

            primarySelect.addEventListener('change', function () {
                reportRows = [];
                updateExportButtons();
                selectionSummary.classList.add('hidden');
                renderTable([]);
                loadSecondaryOptions(reportType.value, primarySelect.value);
            });

            secondarySelect.addEventListener('change', function () {
                reportRows = [];
                updateExportButtons();
                selectionSummary.classList.add('hidden');
                renderTable([]);
            });

            search.addEventListener('input', applySearch);
            perPage.addEventListener('change', function () {
                currentPage = 1;
                renderTable(filteredRows);
            });

            previousPage.addEventListener('click', function () {
                if (currentPage > 1) {
                    currentPage -= 1;
                    renderTable(filteredRows);
                }
            });

            nextPage.addEventListener('click', function () {
                const totalPages = Math.ceil(filteredRows.length / Number(perPage.value || 10));
                if (currentPage < totalPages) {
                    currentPage += 1;
                    renderTable(filteredRows);
                }
            });

            exportPdf.addEventListener('click', function () {
                downloadReport('pdf');
            });

            exportExcel.addEventListener('click', function () {
                downloadReport('excel');
            });

            function configureReportFilters(type, config) {
                primaryLabel.textContent = config.primaryLabel;
                secondaryLabel.textContent = config.secondaryLabel || '';
                primarySelect.innerHTML = optionMarkup([{ label: 'Semua', value: 'Semua' }].concat(config.primaryOptions || []));
                primarySelect.value = 'Semua';
                if (config.secondaryLabel) {
                    loadSecondaryOptions(type, 'Semua');
                } else {
                    secondarySelect.innerHTML = '<option value="Semua">Semua</option>';
                    secondarySelect.disabled = false;
                }
            }

            async function loadSecondaryOptions(type, mukim) {
                const config = reportFilterConfig[type];
                if (!config) return;

                secondarySelect.disabled = true;
                secondarySelect.innerHTML = '<option value="Semua">Memuatkan...</option>';

                try {
                    const requestPayload = { type: type };
                    requestPayload[config.primaryPayloadKey] = mukim || 'Semua';
                    const response = await postJson(reportOptionsUrl, requestPayload);
                    const items = Array.isArray(response[config.responseKey]) ? response[config.responseKey] : [];
                    const values = ['Semua'];

                    items.forEach(function (item) {
                        const value = typeof item === 'string' ? item : item[config.responseItemKey];
                        if (value && !values.includes(value)) values.push(value);
                    });

                    secondarySelect.innerHTML = values.map(function (value) {
                        return '<option value="' + escapeHtml(value) + '">' + escapeHtml(value) + '</option>';
                    }).join('');
                } catch (error) {
                    secondarySelect.innerHTML = '<option value="Semua">Semua</option>';
                } finally {
                    secondarySelect.disabled = false;
                }
            }

            function optionMarkup(items) {
                const seen = new Set();
                return items.filter(function (item) {
                    if (!item.value || seen.has(item.value)) return false;
                    seen.add(item.value);
                    return true;
                }).map(function (item) {
                    return '<option value="' + escapeHtml(item.value) + '">' + escapeHtml(item.label || item.value) + '</option>';
                }).join('');
            }

            async function postJson(url, payload) {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(payload)
                });

                if (!response.ok) throw new Error('Request failed');
                return response.json();
            }

            async function downloadReport(format) {
                if (!reportRows.length) {
                    focusEmptyState('Jana laporan yang mempunyai data sebelum membuat eksport.');
                    return;
                }

                const button = format === 'pdf' ? exportPdf : exportExcel;
                const url = format === 'pdf' ? exportPdfUrl : exportExcelUrl;
                const originalText = button.querySelector('span').textContent;
                const keys = getVisibleKeys(reportRows);
                const labels = getHeaderLabels(keys);
                const total = calculateTotal(reportRows);

                button.disabled = true;
                button.querySelector('span').textContent = 'Menjana...';

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Accept': format === 'pdf' ? 'application/pdf' : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            reportType: reportType.value,
                            reportLabel: selectedLabel.textContent.trim(),
                            rows: reportRows,
                            headers: labels,
                            total: total
                        })
                    });

                    if (!response.ok) {
                        const message = await response.text();
                        throw new Error(message || 'Export failed');
                    }

                    const blob = await response.blob();
                    if (!blob.size) throw new Error('Fail eksport kosong');
                    const objectUrl = URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = objectUrl;
                    link.download = 'Laporan-' + slugify(selectedLabel.textContent) + (format === 'pdf' ? '.pdf' : '.xlsx');
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                    setTimeout(function () {
                        URL.revokeObjectURL(objectUrl);
                    }, 1500);
                } catch (error) {
                    focusEmptyState('Fail ' + format.toUpperCase() + ' tidak dapat dijana. Sila cuba lagi.');
                } finally {
                    button.querySelector('span').textContent = originalText;
                    updateExportButtons();
                }
            }

            function applySearch() {
                const term = search.value.trim().toLowerCase();
                filteredRows = !term ? reportRows : reportRows.filter(function (row) {
                    return Object.values(row).some(function (value) {
                        return String(value ?? '').toLowerCase().includes(term);
                    });
                });
                currentPage = 1;
                renderTable(filteredRows);
            }

            function renderSelectionSummary(config) {
                const typeLabel = selectedLabel.textContent.trim();
                const primaryText = primarySelect.options[primarySelect.selectedIndex]?.text || 'Semua';
                const secondaryText = secondarySelect.options[secondarySelect.selectedIndex]?.text || 'Semua';
                let details = '<span><strong>Carian maklumat data:</strong> ' + escapeHtml(typeLabel) + '</span>';
                details += '<span><strong>' + escapeHtml(config.primaryLabel) + ':</strong> ' + escapeHtml(primaryText) + '</span>';
                if (config.secondaryLabel) {
                    details += '<span><strong>' + escapeHtml(config.secondaryLabel) + ':</strong> ' + escapeHtml(secondaryText) + '</span>';
                }
                selectionSummary.innerHTML = details;
                selectionSummary.classList.remove('hidden');
            }

            function renderTable(rows) {
                if (!rows.length) {
                    const emptyLabels = reportHeaderLabels[reportType.value] || [];
                    tableHead.innerHTML = emptyLabels.length
                        ? '<tr>' + emptyLabels.map(function (label) {
                            return '<th>' + escapeHtml(label) + '</th>';
                        }).join('') + '</tr>'
                        : '';
                    tableBody.innerHTML = '';
                    emptyState.querySelector('h2').textContent = 'Tiada Maklumat';
                    const emptyDescription = emptyState.querySelector('p');
                    emptyDescription.textContent = reportType.value
                        ? ''
                        : 'Pilih jenis laporan dan jana laporan untuk memaparkan rekod fasiliti.';
                    emptyDescription.hidden = Boolean(reportType.value);
                    emptyState.classList.remove('hidden');
                    resultText.textContent = '0 daripada 0';
                    previousPage.disabled = true;
                    nextPage.disabled = true;
                    return;
                }

                const keys = getVisibleKeys(rows);
                const labels = getHeaderLabels(keys);
                const pageSize = Number(perPage.value || 10);
                const totalPages = Math.max(1, Math.ceil(rows.length / pageSize));
                currentPage = Math.min(currentPage, totalPages);
                const start = (currentPage - 1) * pageSize;
                const visibleRows = rows.slice(start, start + pageSize);

                tableHead.innerHTML = '<tr>' + keys.map(function (key, index) {
                    return '<th>' + escapeHtml(labels[index]) + '</th>';
                }).join('') + '</tr>';

                tableBody.innerHTML = visibleRows.map(function (row) {
                    return '<tr>' + keys.map(function (key) {
                        return '<td>' + escapeHtml(row[key] ?? 'N/A') + '</td>';
                    }).join('') + '</tr>';
                }).join('') + renderTotalRow(rows, keys);

                emptyState.classList.add('hidden');
                resultText.textContent = (start + 1) + ' – ' + Math.min(start + pageSize, rows.length) + ' daripada ' + rows.length;
                previousPage.disabled = currentPage <= 1;
                nextPage.disabled = currentPage >= totalPages;
            }

            function renderTotalRow(rows, keys) {
                const totalKey = keys.includes('total') ? 'total' : null;
                if (!totalKey || keys.length < 2) return '';
                const total = calculateTotal(rows);
                return '<tr class="facility-report-total-row"><td colspan="' + (keys.length - 1) + '">Jumlah Keseluruhan</td><td>' + escapeHtml(total) + '</td></tr>';
            }

            function getVisibleKeys(rows) {
                if (!rows.length) return [];
                return Object.keys(rows[0]).filter(function (key) {
                    return !['selected', 'sum'].includes(key);
                });
            }

            function normalizeReportRow(row) {
                return Object.fromEntries(Object.entries(row).map(function (entry) {
                    const key = entry[0];
                    const value = entry[1];
                    const normalized = value === null || value === undefined ||
                        (typeof value === 'string' && value.trim() === '')
                        ? 'N/A'
                        : value;
                    return [key, normalized];
                }));
            }

            function getHeaderLabels(keys) {
                const configured = reportHeaderLabels[reportType.value] || [];
                return keys.map(function (key, index) {
                    return configured[index] || hartaHeaders[key] || formatHeader(key);
                });
            }

            function calculateTotal(rows) {
                return rows.reduce(function (sum, row) {
                    const value = Number(row.total);
                    return sum + (Number.isFinite(value) ? value : 0);
                }, 0);
            }

            function updateExportButtons() {
                const disabled = reportRows.length === 0;
                exportPdf.disabled = disabled;
                exportExcel.disabled = disabled;
            }

            function slugify(value) {
                return String(value).trim().toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-|-$/g, '') || 'fasiliti';
            }

            function formatHeader(value) {
                return value.replace(/_/g, ' ').replace(/\b\w/g, function (letter) {
                    return letter.toUpperCase();
                });
            }

            function escapeHtml(value) {
                const node = document.createElement('div');
                node.textContent = String(value);
                return node.innerHTML;
            }

            function setLoading(isLoading) {
                generate.disabled = isLoading;
                generate.querySelector('span').textContent = isLoading ? 'Memuatkan...' : 'Jana Laporan';
            }

            function focusEmptyState(message) {
                const paragraph = emptyState.querySelector('p');
                if (message) paragraph.textContent = message;
                emptyState.classList.remove('hidden');
                emptyState.classList.add('is-focused');
                setTimeout(function () { emptyState.classList.remove('is-focused'); }, 450);
            }

            document.addEventListener('click', function (event) {
                if (!reportSelect.contains(event.target)) {
                    reportSelect.classList.remove('is-open');
                    reportSelectButton.setAttribute('aria-expanded', 'false');
                }
            });

            document.querySelectorAll('[data-facility-report-tab]').forEach(function (tab) {
                tab.addEventListener('click', function () {
                    const target = tab.dataset.facilityReportTab;

                    document.querySelectorAll('[data-facility-report-tab]').forEach(function (item) {
                        item.classList.toggle('active', item === tab);
                    });

                    document.querySelectorAll('[data-facility-report-panel]').forEach(function (panel) {
                        panel.classList.toggle('hidden', panel.dataset.facilityReportPanel !== target);
                    });

                    if (target === 'statistik' && !reportChartsRendered) {
                        renderFacilityReportCharts();
                        reportChartsRendered = true;
                    }
                });
            });

            function renderFacilityReportCharts() {
                ['lampuPieChart', 'tanahPieChart', 'papanPieChart', 'parkingPieChart'].forEach(function (canvasId) {
                    const canvas = document.getElementById(canvasId);
                    const chartItems = window.facilityAnalyticsPieCharts?.[canvasId] ?? [];

                    if (!canvas || !chartItems.length) {
                        return;
                    }

                    const labels = chartItems.map(function (item) {
                        return item.label;
                    });
                    const values = chartItems.map(function (item) {
                        return Number(item.total);
                    });
                    const colors = chartItems.map(function (item) {
                        return item.color;
                    });
                    const total = values.reduce(function (sum, value) {
                        return sum + value;
                    }, 0) || 1;

                    new Chart(canvas, {
                        type: 'doughnut',
                        data: {
                            labels: labels,
                            datasets: [{
                                data: values,
                                backgroundColor: colors,
                                borderColor: '#ffffff',
                                borderWidth: 3,
                                hoverOffset: 8
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '58%',
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    backgroundColor: '#0f172a',
                                    titleColor: '#ffffff',
                                    bodyColor: '#e2e8f0',
                                    padding: 12,
                                    callbacks: {
                                        title: function () {
                                            return '';
                                        },
                                        label: function (context) {
                                            const value = Number(context.raw ?? 0);
                                            const percent = ((value / total) * 100).toFixed(1);

                                            return `${context.label} ${percent}% (${value.toLocaleString()})`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                });

                const hartaCanvas = document.getElementById('hartaChart');
                const hartaChart = window.facilityHartaChart ?? { labels: [], data: [] };

                if (hartaCanvas && hartaChart.labels.length > 0) {
                    new Chart(hartaCanvas, {
                        type: 'line',
                        data: {
                            labels: hartaChart.labels,
                            datasets: [{
                                label: 'Jumlah Harta',
                                data: hartaChart.data,
                                borderColor: '#0F4C81',
                                backgroundColor: 'rgba(15,76,129,.14)',
                                fill: true,
                                tension: .35,
                                pointRadius: 4,
                                pointHoverRadius: 6,
                                pointBackgroundColor: '#0F4C81',
                                borderWidth: 3
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: {
                                y: { beginAtZero: true }
                            }
                        }
                    });
                } else if (hartaCanvas) {
                    hartaCanvas.parentElement.innerHTML = `
                        <div class="h-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 flex items-center justify-center text-sm font-medium text-slate-500">
                            Tiada data harta daripada API
                        </div>
                    `;
                }
            }
        });
    </script>
</body>

</html>
