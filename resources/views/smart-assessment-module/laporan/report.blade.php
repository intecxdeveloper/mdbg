<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')
    <title>Smart Assessment Laporan</title>

    @vite([
        'resources/css/smartassessment.css',
        'resources/css/smartassessment-laporan.css'
    ])

    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen">

@include('smart-assessment-module.partials.navbarsmart')

<div class="smart-report-layout">
    @include('smart-assessment-module.partials.laporan-sidebar')

    <main class="smart-report-main">
        <h2 class="laporan-page-title">Laporan Pentaksiran</h2>

        <section class="report-filter-card">
            <div class="filter-field">
                <label>Carian Maklumat Data</label>
                <select id="reportTypeFilter">
                    <option value="taksiran">Taksiran</option>
                    <option value="cbk">CBK</option>
                </select>
            </div>

            <div class="filter-field taksiran-filter">
                <label>Taman</label>
                <select id="tamanFilter">
                    <option value="all">Semua Taman</option>
                </select>
            </div>

            <div class="filter-field taksiran-filter">
                <label>Kategori</label>
                <select id="assessmentCategoryFilter">
                    <option value="all">Semua</option>
                </select>
            </div>

            <div class="filter-field cbk-filter hidden">
                <label>Kategori CBK</label>
                <select id="cbkCategoryFilter">
                    <option value="all">Semua Kategori</option>
                </select>
            </div>

            <div class="filter-field cbk-filter hidden">
                <label>Subkategori CBK</label>
                <select id="cbkSubcategoryFilter">
                    <option value="all">Semua</option>
                </select>
            </div>

            <button id="generateReport" class="primary-report-btn" type="button">Jana Laporan</button>
            <button id="exportPdf" class="icon-report-btn red" type="button" title="Muat turun PDF"><i data-lucide="file-text"></i></button>
            <button id="exportExcel" class="icon-report-btn green" type="button" title="Muat turun Excel"><i data-lucide="table-2"></i></button>
        </section>

        <section class="report-data-card">
            <div class="report-data-head">
                <h3>Senarai Data</h3>

                <label class="report-search">
                    <i data-lucide="search"></i>
                    <input id="tableSearch" type="search" placeholder="Carian Data...">
                </label>
            </div>

            <div class="report-table-wrap">
                <table>
                    <thead>
                    <tr id="reportTableHead">
                        <th>No.</th>
                        <th>No. Akaun</th>
                        <th>Kategori</th>
                        <th>No. Lot</th>
                        <th>No. Hakmilik</th>
                        <th>Taman</th>
                    </tr>
                    </thead>
                    <tbody id="reportTableBody"></tbody>
                </table>

                <div id="emptyState" class="empty-state hidden">
                    <i data-lucide="inbox"></i>
                    <p>Tiada data untuk dipaparkan.</p>
                </div>
            </div>

            <div class="report-pagination">
                <span id="paginationInfo">Item setiap halaman: 10 · 0 daripada 0</span>
                <div id="paginationControls" class="report-pagination-controls">
                    <button id="pagePrev" type="button">Sebelum</button>
                    <div id="pageNumbers" class="report-page-numbers"></div>
                    <button id="pageNext" type="button">Seterusnya</button>
                </div>
            </div>
        </section>
    </main>
</div>

<script>
    lucide.createIcons();

    const reportUrl = @json(route('smartassessment.data.report'));
    const reportOptionsUrl = @json(route('smartassessment.data.report-options'));
    const reportFilterOptionsUrl = @json(route('smartassessment.data.report-filter-options'));
    const assessmentDirectWfsUrl = @json(config('services.mdbg.geoserver_wfs_url'));
    const reportTypeFilter = document.getElementById('reportTypeFilter');
    const tamanFilter = document.getElementById('tamanFilter');
    const assessmentCategoryFilter = document.getElementById('assessmentCategoryFilter');
    const cbkCategoryFilter = document.getElementById('cbkCategoryFilter');
    const cbkSubcategoryFilter = document.getElementById('cbkSubcategoryFilter');
    const tableSearch = document.getElementById('tableSearch');
    const tableHead = document.getElementById('reportTableHead');
    const tableBody = document.getElementById('reportTableBody');
    const emptyState = document.getElementById('emptyState');
    const paginationInfo = document.getElementById('paginationInfo');
    const generateButton = document.getElementById('generateReport');
    const exportPdfButton = document.getElementById('exportPdf');
    const exportExcelButton = document.getElementById('exportExcel');
    const pagePrevButton = document.getElementById('pagePrev');
    const pageNextButton = document.getElementById('pageNext');
    const pageNumbers = document.getElementById('pageNumbers');
    let currentRows = [];
    let filteredRows = [];
    let visibleRows = [];
    let currentPage = 1;
    const pageSize = 10;
    const directReportRows = {
        taksiran: [],
        cbk: []
    };

    function fillSelect(select, values, placeholder) {
        select.innerHTML = `<option value="all">${placeholder}</option>`;

        values.forEach((value) => {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = value;
            select.appendChild(option);
        });
    }

    function uniqueValues(rows, key) {
        return [...new Set(rows
            .map((row) => row[key])
            .filter((value) => value && value !== '-'))]
            .sort((a, b) => a.localeCompare(b, undefined, { numeric: true, sensitivity: 'base' }));
    }

    function updateTableHeaders() {
        if (reportTypeFilter.value === 'cbk') {
            tableHead.innerHTML = `
                <th>No.</th>
                <th>Kategori CBK</th>
                <th>Subkategori CBK</th>
                <th>No. Akaun</th>
                <th>Kawasan</th>
                <th>Catatan</th>
            `;
            return;
        }

        tableHead.innerHTML = `
            <th>No.</th>
            <th>No. Akaun</th>
            <th>Kategori</th>
            <th>No. Lot</th>
            <th>No. Hakmilik</th>
            <th>Taman</th>
        `;
    }

    function directReportGeoServerUrl(type, callbackName) {
        const isCbk = type === 'cbk';
        const params = new URLSearchParams({
            service: 'WFS',
            version: '1.1.0',
            request: 'GetFeature',
            typeName: isCbk ? 'MDBG:CBK' : 'MDBG:Penilaian',
            outputFormat: 'text/javascript',
            srsName: 'EPSG:4326',
            maxFeatures: '40000',
            propertyName: isCbk
                ? 'gid,bil,peg_akaun,kate_cbk,skate_cbk,nam_kwsn,peg_adpg1'
                : 'gid,bil,no_akaun,kwsn_hrt,jln_hrt,almt_hrt,kate_tak,no_lot,no_hkmlk',
            format_options: `callback:${callbackName}`
        });

        return `${assessmentDirectWfsUrl}?${params.toString()}`;
    }

    function mapDirectReportFeature(feature, type) {
        const properties = feature.properties || {};
        const id = properties.gid || properties.bil || '-';

        if (type === 'cbk') {
            const kategori = String(properties.kate_cbk || '').trim();
            const subkategori = String(properties.skate_cbk || '').trim();
            const taman = String(properties.nam_kwsn || '').trim();
            const alamat = String(properties.peg_adpg1 || '').trim();

            return {
                id,
                maklumat: String(properties.peg_akaun || '').trim() || `CBK ${id}`,
                alamat: alamat || '-',
                taman: taman || '-',
                status: kategori || '-',
                kategori: kategori || '-',
                subkategori: subkategori || '-',
                tarikh: '-'
            };
        }

        const kategori = String(properties.kate_tak || '').trim();
        const taman = String(properties.kwsn_hrt || '').trim();
        const alamat = [properties.almt_hrt, properties.jln_hrt, taman]
            .map((value) => String(value || '').trim())
            .filter(Boolean)
            .join(', ');

        return {
            id,
            maklumat: String(properties.no_akaun || '').trim() || `Taksiran ${id}`,
            alamat,
            taman: taman || '-',
            status: kategori || '-',
            kategori: kategori || '-',
            no_lot: String(properties.no_lot || '').trim() || '-',
            no_hakmilik: String(properties.no_hkmlk || '').trim() || '-',
            tarikh: '-'
        };
    }

    function loadDirectReportRows(type) {
        if (directReportRows[type].length) {
            return Promise.resolve(directReportRows[type]);
        }

        return new Promise((resolve, reject) => {
            const callbackName = `smartReport_${type}_${Date.now()}_${Math.round(Math.random() * 100000)}`;
            const script = document.createElement('script');
            const timeout = window.setTimeout(() => {
                cleanup();
                reject(new Error('GeoServer timeout'));
            }, 45000);

            function cleanup() {
                window.clearTimeout(timeout);
                script.remove();
                delete window[callbackName];
            }

            window[callbackName] = (geoJson) => {
                cleanup();
                directReportRows[type] = (geoJson.features || [])
                    .map((feature) => mapDirectReportFeature(feature, type))
                    .filter(Boolean);
                resolve(directReportRows[type]);
            };

            script.onerror = () => {
                cleanup();
                reject(new Error('GeoServer JSONP failed'));
            };

            script.src = directReportGeoServerUrl(type, callbackName);
            document.body.appendChild(script);
        });
    }

    function renderRows(rows) {
        filteredRows = Array.isArray(rows) ? rows : [];
        const totalPages = Math.max(1, Math.ceil(filteredRows.length / pageSize) || 1);

        if (currentPage > totalPages) {
            currentPage = totalPages;
        }

        if (currentPage < 1) {
            currentPage = 1;
        }

        const start = filteredRows.length ? (currentPage - 1) * pageSize : 0;
        const pageRows = filteredRows.slice(start, start + pageSize);
        visibleRows = pageRows;
        updateTableHeaders();

        if (reportTypeFilter.value === 'cbk') {
            tableBody.innerHTML = pageRows.map((row, index) => `
                <tr>
                    <td>${start + index + 1}</td>
                    <td>${row.kategori || '-'}</td>
                    <td>${row.subkategori || '-'}</td>
                    <td>${row.maklumat || '-'}</td>
                    <td>${row.taman || '-'}</td>
                    <td>${row.alamat || '-'}</td>
                </tr>
            `).join('');
        } else {
            tableBody.innerHTML = pageRows.map((row, index) => `
                <tr>
                    <td>${start + index + 1}</td>
                    <td>${row.maklumat || '-'}</td>
                    <td>${row.kategori || row.status || '-'}</td>
                    <td>${row.no_lot || '-'}</td>
                    <td>${row.no_hakmilik || '-'}</td>
                    <td>${row.taman || '-'}</td>
                </tr>
            `).join('');
        }

        emptyState.classList.toggle('hidden', filteredRows.length > 0);
        paginationInfo.textContent = filteredRows.length
            ? `Item setiap halaman: ${pageSize} · ${start + 1}-${start + pageRows.length} daripada ${filteredRows.length}`
            : `Item setiap halaman: ${pageSize} · 0 daripada 0`;

        renderPaginationControls(totalPages);
        lucide.createIcons();
    }

    function renderPaginationControls(totalPages) {
        const pages = [];
        const windowSize = 5;
        let from = Math.max(1, currentPage - Math.floor(windowSize / 2));
        let to = Math.min(totalPages, from + windowSize - 1);
        from = Math.max(1, to - windowSize + 1);

        for (let page = from; page <= to; page++) {
            pages.push(page);
        }

        pageNumbers.innerHTML = pages.map((page) => `
            <button type="button" class="page-number-btn${page === currentPage ? ' active' : ''}" data-page="${page}">${page}</button>
        `).join('');

        pagePrevButton.disabled = currentPage <= 1 || filteredRows.length === 0;
        pageNextButton.disabled = currentPage >= totalPages || filteredRows.length === 0;
    }

    function goToPage(page) {
        const totalPages = Math.max(1, Math.ceil(filteredRows.length / pageSize) || 1);
        currentPage = Math.min(Math.max(1, page), totalPages);
        renderRows(filteredRows);
    }

    function reportTypeLabel() {
        return reportTypeFilter.value === 'cbk' ? 'CBK' : 'Taksiran';
    }

    function reportFilename(extension) {
        const date = new Date().toISOString().slice(0, 10);
        return `laporan-smart-assessment-${reportTypeFilter.value}-${date}.${extension}`;
    }

    function reportRowsForExport() {
        if (!filteredRows.length) {
            window.alert('Tiada data untuk dieksport. Sila jana laporan dahulu.');
            return [];
        }

        return filteredRows;
    }

    function escapeHtml(value) {
        return String(value ?? '-')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function downloadBlob(content, filename, type) {
        const blob = new Blob([content], { type });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        link.remove();
        URL.revokeObjectURL(url);
    }

    function buildExportTable(rows) {
        if (reportTypeFilter.value === 'cbk') {
            return `
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kategori CBK</th>
                            <th>Subkategori CBK</th>
                            <th>No. Akaun</th>
                            <th>Kawasan</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${rows.map((row, index) => `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${escapeHtml(row.kategori)}</td>
                                <td>${escapeHtml(row.subkategori)}</td>
                                <td>${escapeHtml(row.maklumat)}</td>
                                <td>${escapeHtml(row.taman)}</td>
                                <td>${escapeHtml(row.alamat)}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            `;
        }

        return `
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Akaun</th>
                        <th>Kategori</th>
                        <th>No. Lot</th>
                        <th>No. Hakmilik</th>
                        <th>Taman</th>
                    </tr>
                </thead>
                <tbody>
                    ${rows.map((row, index) => `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${escapeHtml(row.maklumat)}</td>
                            <td>${escapeHtml(row.kategori || row.status)}</td>
                            <td>${escapeHtml(row.no_lot)}</td>
                            <td>${escapeHtml(row.no_hakmilik)}</td>
                            <td>${escapeHtml(row.taman)}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;
    }

    function exportExcel() {
        const rows = reportRowsForExport();
        if (!rows.length) return;

        const html = `
            <html>
            <head>
                <meta charset="UTF-8">
                <style>
                    table { border-collapse: collapse; width: 100%; }
                    th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
                    th { background: #eaf2fb; font-weight: 700; }
                </style>
            </head>
            <body>
                <h2>Laporan Smart Assessment - ${escapeHtml(reportTypeLabel())}</h2>
                ${buildExportTable(rows)}
            </body>
            </html>
        `;

        downloadBlob(html, reportFilename('xls'), 'application/vnd.ms-excel;charset=utf-8');
    }

    function exportPdf() {
        const rows = reportRowsForExport();
        if (!rows.length) return;

        const printWindow = window.open('', '_blank');
        if (!printWindow) {
            window.alert('Popup disekat. Sila benarkan popup untuk jana PDF.');
            return;
        }

        printWindow.document.write(`
            <!doctype html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>${escapeHtml(reportFilename('pdf'))}</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        color: #0f172a;
                        padding: 24px;
                    }

                    h1 {
                        margin: 0 0 6px;
                        font-size: 22px;
                    }

                    p {
                        margin: 0 0 18px;
                        color: #475569;
                    }

                    table {
                        width: 100%;
                        border-collapse: collapse;
                        font-size: 11px;
                    }

                    th,
                    td {
                        border: 1px solid #cbd5e1;
                        padding: 7px;
                        text-align: left;
                        vertical-align: top;
                    }

                    th {
                        background: #eaf2fb;
                    }

                    @media print {
                        body { padding: 0; }
                    }
                </style>
            </head>
            <body>
                <h1>Laporan Smart Assessment - ${escapeHtml(reportTypeLabel())}</h1>
                <p>Jumlah rekod: ${rows.length}</p>
                ${buildExportTable(rows)}
            </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    }

    function toggleFilterMode() {
        const isCbk = reportTypeFilter.value === 'cbk';

        document.querySelectorAll('.taksiran-filter').forEach((element) => {
            element.classList.toggle('hidden', isCbk);
        });

        document.querySelectorAll('.cbk-filter').forEach((element) => {
            element.classList.toggle('hidden', !isCbk);
        });

        updateTableHeaders();
    }

    async function loadCbkSubcategories() {
        const kategori = selectedValue(cbkCategoryFilter);
        fillSelect(cbkSubcategoryFilter, [], 'Semua');

        if (!kategori) {
            return;
        }

        try {
            const response = await fetch(`${reportFilterOptionsUrl}?type=cbk&data=${encodeURIComponent(kategori)}`, {
                headers: { Accept: 'application/json' },
            });
            const data = await response.json();
            fillSelect(cbkSubcategoryFilter, data.subkategori || [], 'Semua');
        } catch (error) {
            fillSelect(cbkSubcategoryFilter, [], 'Semua');
        }
    }

    function selectedValue(select) {
        return select.value === 'all' ? '' : select.value;
    }

    function matchesTaman(row, selectedTaman) {
        if (!selectedTaman) {
            return true;
        }

        const needle = selectedTaman.trim().toLowerCase();
        const candidates = [row.taman, row.kod_taman, row.nama_tmn]
            .map((value) => String(value || '').trim().toLowerCase())
            .filter(Boolean);

        return candidates.includes(needle);
    }

    function applySearch() {
        const keyword = tableSearch.value.trim().toLowerCase();
        currentPage = 1;

        if (!keyword) {
            renderRows(currentRows);
            return;
        }

        renderRows(currentRows.filter((row) =>
            Object.values(row).join(' ').toLowerCase().includes(keyword)
        ));
    }

    async function loadReportOptions() {
        let data = {
            taksiran: { taman: [], kategori: [] },
            cbk: { kategori: [], subkategori: [] },
        };

        try {
            const response = await fetch(reportOptionsUrl, {
                headers: { Accept: 'application/json' },
            });
            data = await response.json();
        } catch (error) {
            data = {
                taksiran: { taman: [], kategori: [] },
                cbk: { kategori: [], subkategori: [] },
            };
        }

        if (!(data.taksiran?.taman || []).length || !(data.taksiran?.kategori || []).length) {
            try {
                const taksiranRows = await loadDirectReportRows('taksiran');
                data.taksiran = {
                    taman: uniqueValues(taksiranRows, 'taman'),
                    kategori: uniqueValues(taksiranRows, 'kategori'),
                };
            } catch (error) {
                data.taksiran = data.taksiran || { taman: [], kategori: [] };
            }
        }

        if (!(data.cbk?.kategori || []).length) {
            try {
                const cbkRows = await loadDirectReportRows('cbk');
                data.cbk = {
                    kategori: uniqueValues(cbkRows, 'kategori'),
                    subkategori: uniqueValues(cbkRows, 'subkategori'),
                };
            } catch (error) {
                data.cbk = data.cbk || { kategori: [], subkategori: [] };
            }
        }

        fillSelect(tamanFilter, data.taksiran?.taman || [], 'Semua Taman');
        fillSelect(assessmentCategoryFilter, data.taksiran?.kategori || [], 'Semua');
        fillSelect(cbkCategoryFilter, data.cbk?.kategori || [], 'Semua Kategori');
        fillSelect(cbkSubcategoryFilter, data.cbk?.subkategori || [], 'Semua');
    }

    async function loadReport() {
        generateButton.disabled = true;
        generateButton.textContent = 'Memuatkan...';
        currentPage = 1;

        const params = new URLSearchParams({
            type: reportTypeFilter.value,
            q: tableSearch.value.trim(),
        });

        const selectedTaman = selectedValue(tamanFilter);
        const selectedKategori = selectedValue(assessmentCategoryFilter);

        if (reportTypeFilter.value === 'taksiran') {
            params.set('taman', selectedTaman);
            params.set('kategori', selectedKategori);
        } else {
            params.set('kategori', selectedValue(cbkCategoryFilter));
            params.set('subkategori', selectedValue(cbkSubcategoryFilter));
        }

        try {
            const response = await fetch(`${reportUrl}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            const data = await response.json();

            currentRows = data.items || [];

            if (!currentRows.length) {
                currentRows = await loadDirectReportRows(reportTypeFilter.value);
                currentRows = currentRows.filter((row) => {
                    if (reportTypeFilter.value === 'taksiran') {
                        return matchesTaman(row, selectedTaman)
                            && (!selectedKategori || String(row.kategori || '').trim().toLowerCase() === selectedKategori.toLowerCase());
                    }

                    return (!selectedValue(cbkCategoryFilter) || row.kategori === selectedValue(cbkCategoryFilter))
                        && (!selectedValue(cbkSubcategoryFilter) || row.subkategori === selectedValue(cbkSubcategoryFilter));
                });

                const keyword = tableSearch.value.trim().toLowerCase();
                if (keyword) {
                    currentRows = currentRows.filter((row) =>
                        Object.values(row).join(' ').toLowerCase().includes(keyword)
                    );
                }
            } else if (reportTypeFilter.value === 'taksiran' && selectedTaman) {
                // Extra client guard if API returns mixed taman rows.
                currentRows = currentRows.filter((row) => matchesTaman(row, selectedTaman));
            }

            renderRows(currentRows);
        } catch (error) {
            currentRows = [];
            renderRows([]);
        } finally {
            generateButton.disabled = false;
            generateButton.textContent = 'Jana Laporan';
        }
    }

    reportTypeFilter.addEventListener('change', () => {
        toggleFilterMode();
        currentRows = [];
        filteredRows = [];
        currentPage = 1;
        tableSearch.value = '';
        renderRows([]);
    });

    cbkCategoryFilter.addEventListener('change', () => {
        loadCbkSubcategories().catch(() => null);
    });

    generateButton.addEventListener('click', loadReport);
    tableSearch.addEventListener('input', applySearch);
    exportPdfButton.addEventListener('click', exportPdf);
    exportExcelButton.addEventListener('click', exportExcel);

    pagePrevButton.addEventListener('click', () => goToPage(currentPage - 1));
    pageNextButton.addEventListener('click', () => goToPage(currentPage + 1));
    pageNumbers.addEventListener('click', (event) => {
        const button = event.target.closest('[data-page]');
        if (!button) return;
        goToPage(Number(button.dataset.page));
    });

    toggleFilterMode();
    renderRows([]);
    loadReportOptions().catch(() => null);
</script>

</body>
</html>
