<!doctype html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>eMARRIS Laporan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')

    @vite([
        'resources/css/emarris.css',
        'resources/css/emarris-laporan.css'
    ])

    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

@include('emarris-module.partials.navbarmarris')

<main class="laporan-layout">
    @include('emarris-module.partials.laporan-sidebar')

    <section class="laporan-content report-page">
        <h2 class="laporan-page-title">Laporan eMARRIS</h2>

        <div class="report-filter-card">
            <label class="report-field">
                <span>Carian Maklumat Data</span>
                <select id="reportType">
                    <option value="">Semua</option>
                </select>
            </label>

            <label class="report-field">
                <span>Taman</span>
                <select id="reportTaman">
                    <option value="">Semua</option>
                </select>
            </label>

            <button type="button" id="generateReport" class="generate-report-btn">
                Jana Laporan
            </button>

            <button type="button" id="downloadPdf" class="report-download-btn pdf" title="Cetak / Simpan PDF">
                <i data-lucide="file-text"></i>
            </button>

            <button type="button" id="downloadCsv" class="report-download-btn excel" title="Muat turun CSV">
                <i data-lucide="table-2"></i>
            </button>
        </div>

        <div class="report-data-card">
            <div class="report-data-heading">
                <h3>Senarai Data</h3>

                <label class="report-search-box">
                    <i data-lucide="search"></i>
                    <input id="reportSearch" type="search" placeholder="Carian Data..." autocomplete="off">
                </label>
            </div>

            <div id="reportAppliedFilters" class="report-applied-filters is-hidden"></div>

            <div class="report-table-wrap">
                <table class="report-table">
                    <thead id="reportTableHead"></thead>
                    <tbody id="reportTableBody"></tbody>
                    <tfoot id="reportTableFoot"></tfoot>
                </table>

                <div id="reportEmpty" class="report-empty-state">
                    <span class="report-empty-icon"><i data-lucide="inbox"></i></span>
                    <p>Tiada data untuk dipaparkan.</p>
                </div>
            </div>

            <div class="report-table-footer">
                <div>
                    Item setiap halaman:
                    <select id="reportPerPage">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                    <span>·</span>
                    <span id="reportRange">0 daripada 0</span>
                </div>

                <div class="report-pagination-buttons">
                    <button type="button" id="reportPrev">Prev</button>
                    <span id="reportPageNumber">1</span>
                    <button type="button" id="reportNext">Next</button>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
    lucide.createIcons();

    const reportUrl = @json(route('emarris.data.report'));
    const optionsUrl = @json(route('emarris.data.report-options'));
    const state = {
        page: 1,
        perPage: 10,
        total: 0,
        lastPage: 1,
        rows: []
    };
    let searchTimer = null;

    const elements = {
        type: document.getElementById('reportType'),
        taman: document.getElementById('reportTaman'),
        search: document.getElementById('reportSearch'),
        perPage: document.getElementById('reportPerPage'),
        head: document.getElementById('reportTableHead'),
        body: document.getElementById('reportTableBody'),
        foot: document.getElementById('reportTableFoot'),
        appliedFilters: document.getElementById('reportAppliedFilters'),
        empty: document.getElementById('reportEmpty'),
        range: document.getElementById('reportRange'),
        page: document.getElementById('reportPageNumber'),
        prev: document.getElementById('reportPrev'),
        next: document.getElementById('reportNext')
    };


    const escapeHtml = value => String(value ?? '-')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');

    async function loadOptions() {
        const response = await fetch(optionsUrl, {
            cache: 'no-store',
            headers: { Accept: 'application/json' }
        });
        const data = await response.json();

        elements.type.innerHTML = '<option value="">Semua</option>';
        (data.types || []).forEach(item => {
            const option = document.createElement('option');
            option.value = item.value;
            option.textContent = item.label;
            elements.type.appendChild(option);
        });

        elements.taman.innerHTML = '<option value="">Semua</option>';
        (data.taman || []).forEach(name => {
            const option = document.createElement('option');
            option.value = name;
            option.textContent = name;
            elements.taman.appendChild(option);
        });
    }

    function selectedOptionText(select) {
        return select.options[select.selectedIndex]?.textContent || 'Semua';
    }

    function renderAppliedFilters() {
        const typeLabel = elements.type.value ? selectedOptionText(elements.type) : 'Semua';
        const tamanLabel = elements.taman.value ? selectedOptionText(elements.taman) : 'Semua';

        elements.appliedFilters.innerHTML = `
            <p><strong>Carian maklumat data:</strong> ${escapeHtml(typeLabel)}</p>
            <p><strong>Taman:</strong> ${escapeHtml(tamanLabel)}</p>
        `;
        elements.appliedFilters.classList.remove('is-hidden');
    }

    function renderGenericRows() {
        elements.head.innerHTML = `
            <tr>
                <th>No.</th>
                <th>Maklumat</th>
                <th>Taman</th>
                <th>Status</th>
                <th>Tarikh</th>
            </tr>
        `;
        elements.body.innerHTML = state.rows.map((row, index) => `
                <tr>
                    <td>${((state.page - 1) * state.perPage) + index + 1}</td>
                    <td>
                        <strong>${escapeHtml(row.maklumat)}</strong>
                        <small>${escapeHtml(row.id)}</small>
                    </td>
                    <td>${escapeHtml(row.taman)}</td>
                    <td><span class="report-status">${escapeHtml(row.status)}</span></td>
                    <td>${escapeHtml(row.tarikh)}</td>
                </tr>
            `).join('');
        elements.foot.innerHTML = '';
    }

    function renderPapanTamanRows() {
        elements.head.innerHTML = `
            <tr>
                <th>Nama Taman</th>
                <th>Kod Taman</th>
                <th>Poskod</th>
                <th>Daerah</th>
                <th>Latitud</th>
                <th>Longitud</th>
                <th>Jumlah</th>
            </tr>
        `;
        elements.body.innerHTML = state.rows.map(row => `
            <tr>
                <td>${escapeHtml(row.nama_taman || row.taman)}</td>
                <td>${escapeHtml(row.kod_taman)}</td>
                <td>${escapeHtml(row.poskod)}</td>
                <td>${escapeHtml(row.daerah)}</td>
                <td>${escapeHtml(row.latitud)}</td>
                <td>${escapeHtml(row.longitud)}</td>
                <td>${escapeHtml(row.jumlah || 1)}</td>
            </tr>
        `).join('');
        elements.foot.innerHTML = `
            <tr class="report-total-row">
                <td colspan="5">JUMLAH</td>
                <td colspan="2">${state.total.toLocaleString('en-MY')}</td>
            </tr>
        `;
    }

    function renderRows() {
        renderAppliedFilters();

        if (elements.type.value === 'papan_taman') {
            renderPapanTamanRows();
        } else {
            renderGenericRows();
        }

        elements.empty.classList.toggle('is-hidden', state.rows.length > 0);

        const start = state.total ? ((state.page - 1) * state.perPage) + 1 : 0;
        const end = Math.min(state.page * state.perPage, state.total);
        elements.range.textContent = `${start}-${end} daripada ${state.total}`;
        elements.page.textContent = state.page;
        elements.prev.disabled = state.page <= 1;
        elements.next.disabled = state.page >= state.lastPage;
    }

    async function loadReport() {
        const params = new URLSearchParams({
            type: elements.type.value,
            taman: elements.taman.value,
            search: elements.search.value,
            page: state.page,
            per_page: state.perPage
        });

        document.querySelector('.report-data-card').classList.add('is-loading');

        try {
            const response = await fetch(`${reportUrl}?${params}`, {
                headers: { Accept: 'application/json' }
            });
            if (!response.ok) throw new Error('Laporan gagal dimuatkan');

            const result = await response.json();
            state.rows = result.data;
            state.total = result.meta.total;
            state.lastPage = result.meta.last_page;
            renderRows();
        } catch (error) {
            state.rows = [];
            state.total = 0;
            state.lastPage = 1;
            renderRows();
            elements.empty.querySelector('p').textContent = '';
        } finally {
            document.querySelector('.report-data-card').classList.remove('is-loading');
        }
    }

    document.getElementById('generateReport').addEventListener('click', function () {
        state.page = 1;
        loadReport();
    });

    elements.search.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            state.page = 1;
            loadReport();
        }, 350);
    });

    elements.perPage.addEventListener('change', function () {
        state.perPage = Number(this.value);
        state.page = 1;
        loadReport();
    });

    elements.prev.addEventListener('click', function () {
        if (state.page <= 1) return;
        state.page--;
        loadReport();
    });

    elements.next.addEventListener('click', function () {
        if (state.page >= state.lastPage) return;
        state.page++;
        loadReport();
    });

    document.getElementById('downloadCsv').addEventListener('click', function () {
        if (!state.rows.length) return;

        const rows = [
            ['No.', 'Maklumat', 'Taman', 'Status', 'Tarikh'],
            ...state.rows.map((row, index) => [
                ((state.page - 1) * state.perPage) + index + 1,
                row.maklumat,
                row.taman,
                row.status,
                row.tarikh
            ])
        ];
        const csv = '\uFEFF' + rows.map(row =>
            row.map(value => `"${String(value).replaceAll('"', '""')}"`).join(',')
        ).join('\r\n');
        const link = document.createElement('a');
        link.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
        link.download = 'laporan-emarris.csv';
        link.click();
        URL.revokeObjectURL(link.href);
    });

    document.getElementById('downloadPdf').addEventListener('click', function () {
        window.print();
    });

    loadOptions();
    loadReport();
</script>

</body>
</html>
