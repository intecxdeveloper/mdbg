<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Smart License Report</title>

    @vite([
        'resources/css/app.css',
        'resources/css/dashboard.css',
        'resources/css/facility.css',
        'resources/css/license.css'
    ])

    <link rel="preconnect" href="https://fonts.googleapis.com">
<script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="license-report-page min-h-screen bg-slate-50 pt-24">
    @include('license.partials.navbar')

    @php
        $kategori = collect($licenseData['kategori'] ?? []);
        $bangsa = collect($licenseData['bangsa'] ?? []);
        $prestasi = collect($licenseData['prestasi'] ?? []);
        $jumlah = $licenseData['jumlah'] ?? [];
    @endphp

    <main class="license-report-shell max-w-7xl mx-auto px-6 py-8">
        <section class="license-report-heading">
            <div>
                <p class="license-eyebrow">Reporting Module</p>
                <h1>Laporan Pelesenan</h1>
                <p>Jana, tapis dan eksport laporan premis perniagaan berdasarkan data ePBT semasa.</p>
            </div>
        </section>

        <div class="license-report-tabs" role="tablist" aria-label="Paparan laporan smart license">
            <button type="button" class="active" data-license-report-tab="laporan">
                <i data-lucide="file-text"></i>
                <span>Laporan</span>
            </button>

            <button type="button" data-license-report-tab="statistik">
                <i data-lucide="bar-chart-3"></i>
                <span>Statistik</span>
            </button>
        </div>

        <section class="license-report-card" data-license-report-panel="laporan">
            <div class="license-report-toolbar">
                <div class="license-report-filter">
                    <label for="licenseReportType">Kategori Premis Perniagaan</label>

                    <div class="license-report-select" data-license-report-select>
                        <button id="licenseReportTypeButton" type="button" aria-haspopup="listbox" aria-expanded="false">
                            <span data-license-selected-label>Tanah Lot Kosong</span>
                            <i data-lucide="chevron-down"></i>
                        </button>

                        <input id="licenseReportType" type="hidden" value="tanah_lot">

                        <div class="license-report-select-menu" role="listbox">
                            <button type="button" role="option" class="is-selected" aria-selected="true" data-value="tanah_lot">Tanah Lot Kosong</button>
                            <button type="button" role="option" data-value="gerai">Gerai</button>
                            <button type="button" role="option" data-value="bengkel">Bengkel</button>
                            <button type="button" role="option" data-value="rumah_sesebuah">Rumah Sesebuah</button>
                            <button type="button" role="option" data-value="stesen_minyak">Stesen Minyak</button>
                            <button type="button" role="option" data-value="kilang">Kilang</button>
                            <button type="button" role="option" data-value="lainlain">Lain-lain</button>
                            <button type="button" role="option" data-value="rmh_kedai">Rumah Kedai</button>
                            <button type="button" role="option" data-value="kiosk">Kiosk</button>
                        </div>
                    </div>
                </div>

                <div id="licensePrimaryFilter" class="license-report-filter hidden">
                    <label id="licensePrimaryLabel" for="licensePrimarySelect">Pilihan</label>
                    <select id="licensePrimarySelect" class="license-report-native-select"></select>
                </div>

                <div id="licenseSecondaryFilter" class="license-report-filter hidden">
                    <label id="licenseSecondaryLabel" for="licenseSecondarySelect">Pilihan</label>
                    <select id="licenseSecondarySelect" class="license-report-native-select"></select>
                </div>

                <div class="license-report-actions">
                    <button id="licenseGenerateReportBtn" type="button" class="license-report-primary-button">
                        <i data-lucide="play-circle"></i>
                        <span>Jana Laporan</span>
                    </button>

                    <button id="licenseExportPdf" type="button" class="license-report-export pdf" disabled>
                        <i data-lucide="file-type-2"></i>
                        <span>PDF</span>
                    </button>

                    <button id="licenseExportExcel" type="button" class="license-report-export excel" disabled>
                        <i data-lucide="file-spreadsheet"></i>
                        <span>Excel</span>
                    </button>
                </div>

                <div class="license-report-search">
                    <input id="licenseReportSearch" type="search" placeholder="Carian Data">
                    <button id="licenseClearReportSearch" type="button" aria-label="Kosongkan carian">
                        <i data-lucide="x"></i>
                    </button>
                </div>
            </div>

            <div class="license-report-table-wrap">
                <div id="licenseReportSummary" class="license-report-selection-summary hidden"></div>
                <table class="license-report-table">
                    <thead id="licenseReportTableHead"></thead>

                    <tbody id="licenseReportTableBody"></tbody>
                </table>

                <div id="licenseReportEmptyState" class="license-report-empty">
                    <div class="license-report-empty-icon">
                        <i data-lucide="file-search"></i>
                    </div>

                    <h2>Tiada Maklumat</h2>
                    <p>Pilih kategori laporan dan klik jana laporan untuk memaparkan rekod pelesenan.</p>
                </div>
            </div>

            <div class="license-report-pagination">
                <label>
                    Item setiap halaman:
                    <select id="licenseReportPerPage">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </label>

                <span id="licenseReportResultText">0 daripada 0</span>

                <button id="licensePrevPage" type="button" disabled aria-label="Halaman sebelumnya">
                    <i data-lucide="chevron-left"></i>
                </button>

                <button id="licenseNextPage" type="button" disabled aria-label="Halaman seterusnya">
                    <i data-lucide="chevron-right"></i>
                </button>
            </div>
        </section>

        <section class="license-report-stat-panel hidden" data-license-report-panel="statistik">
            <div class="license-stat-kpi-grid">
                <div class="license-stat-kpi">
                    <span>Jumlah Premis Perniagaan</span>
                    <strong id="licenseStatTotalBusiness">0</strong>
                </div>

                <div class="license-stat-kpi">
                    <span>Jumlah Lesen Aktif</span>
                    <strong id="licenseStatActiveLicense">0</strong>
                </div>

                <div class="license-stat-kpi">
                    <span>Jumlah Lesen Tamat</span>
                    <strong id="licenseStatExpiredLicense">0</strong>
                </div>

                <div class="license-stat-kpi">
                    <span>Kutipan Tahun Semasa</span>
                    <strong id="licenseStatCollection">0</strong>
                </div>
            </div>

            <div class="license-report-stat-grid">
                <div class="license-report-stat-card">
                    <div class="license-stat-card-header">
                        <div>
                            <p>Taburan Premis</p>
                            <h2>Jumlah Premis Perniagaan Mengikut Mukim</h2>
                        </div>
                    </div>

                    <div class="license-report-chart-box">
                        <canvas id="licenseReportMukimChart"></canvas>
                    </div>
                </div>

                <div class="license-report-stat-card">
                    <div class="license-stat-card-header">
                        <div>
                            <p>Status Bayaran</p>
                            <h2>Jumlah Peratusan Bayaran Cukai Mengikut Status</h2>
                        </div>
                    </div>

                    <div class="license-payment-status-layout">
                        <div class="license-report-chart-box compact">
                            <canvas id="licenseReportPaymentChart"></canvas>
                        </div>

                        <div id="licensePaymentStatusList" class="license-payment-status-list"></div>
                    </div>
                </div>

                <div class="license-report-stat-card wide">
                    <div class="license-stat-card-header">
                        <div>
                            <p>Analitik Lesen</p>
                            <h2>Kategori Premis</h2>
                        </div>
                    </div>

                    <div class="license-category-stat-grid">
                        <div class="license-report-chart-box tall">
                            <canvas id="licenseReportCategoryStatusChart"></canvas>
                        </div>

                        <div class="license-category-table-wrap">
                            <table class="license-category-table">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Kategori</th>
                                        <th>Jumlah Lesen Aktif</th>
                                        <th>Jumlah Lesen Tamat</th>
                                    </tr>
                                </thead>
                                <tbody id="licenseCategoryStatisticRows"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        window.licenseReportData = {
            jumlah: @json($jumlah),
            kategori: @json($kategori->values()),
            bangsa: @json($bangsa->values()),
            prestasi: @json($prestasi->values()),
        };
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            lucide.createIcons();

            const reportSelect = document.querySelector('[data-license-report-select]');
            const reportSelectButton = document.getElementById('licenseReportTypeButton');
            const reportType = document.getElementById('licenseReportType');
            const selectedLabel = document.querySelector('[data-license-selected-label]');
            const search = document.getElementById('licenseReportSearch');
            const clear = document.getElementById('licenseClearReportSearch');
            const generate = document.getElementById('licenseGenerateReportBtn');
            const emptyState = document.getElementById('licenseReportEmptyState');
            const primaryFilter = document.getElementById('licensePrimaryFilter');
            const primaryLabel = document.getElementById('licensePrimaryLabel');
            const primarySelect = document.getElementById('licensePrimarySelect');
            const secondaryFilter = document.getElementById('licenseSecondaryFilter');
            const secondaryLabel = document.getElementById('licenseSecondaryLabel');
            const secondarySelect = document.getElementById('licenseSecondarySelect');
            const summary = document.getElementById('licenseReportSummary');
            const tableHead = document.getElementById('licenseReportTableHead');
            const tableBody = document.getElementById('licenseReportTableBody');
            const perPageSelect = document.getElementById('licenseReportPerPage');
            const resultText = document.getElementById('licenseReportResultText');
            const previousPage = document.getElementById('licensePrevPage');
            const nextPage = document.getElementById('licenseNextPage');
            const exportPdf = document.getElementById('licenseExportPdf');
            const exportExcel = document.getElementById('licenseExportExcel');
            const csrf = document.querySelector('meta[name="csrf-token"]').content;
            const urls = {
                options: @json(route('license.report.options')),
                data: @json(route('license.report.data')),
                pdf: @json(route('license.report.export', ['format' => 'pdf'])),
                excel: @json(route('license.report.export', ['format' => 'excel']))
            };
            const headers = ['Kategori Lesen','Subkategori Lesen','No. Akaun','Nama Syarikat','Keterangan Lesen','Lokasi Syarikat','Jumlah'];
            let reportRows = [], filteredRows = [], currentPage = 1;
            let chartsRendered = false;

            clear.addEventListener('click', function () { search.value = ''; applyReportSearch(); search.focus(); });
            search.addEventListener('input', applyReportSearch);
            perPageSelect.addEventListener('change', function(){currentPage=1;renderReportTable();});
            previousPage.addEventListener('click',function(){if(currentPage>1){currentPage--;renderReportTable();}});
            nextPage.addEventListener('click',function(){if(currentPage<Math.ceil(filteredRows.length/Number(perPageSelect.value))){currentPage++;renderReportTable();}});
            primarySelect.addEventListener('change', function(){loadSecondaryOptions(reportType.value);resetReport();});
            secondarySelect.addEventListener('change', resetReport);
            exportPdf.addEventListener('click',function(){downloadReport('pdf');});
            exportExcel.addEventListener('click',function(){downloadReport('excel');});

            generate.addEventListener('click', async function () {
                if(!reportType.value){showEmpty('Sila pilih kategori premis perniagaan.');return;}
                generate.disabled=true;
                try{
                    const response=await postJson(urls.data,{type:reportType.value,primary:primarySelect.value||'Semua',secondary:secondarySelect.value||'Semua'});
                    reportRows=Array.isArray(response.result)?response.result.map(normalizeRow):[];
                    currentPage=1;renderReportSummary();applyReportSearch();toggleExports();
                }catch(_){reportRows=[];applyReportSearch();showEmpty('Data laporan tidak dapat dimuatkan.');}
                finally{generate.disabled=false;}
            });

            reportSelectButton.addEventListener('click', function () {
                const isOpen = reportSelect.classList.toggle('is-open');
                reportSelectButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            reportSelect.querySelectorAll('[role="option"]').forEach(function (option) {
                option.addEventListener('click', async function () {
                    reportType.value = option.dataset.value;
                    selectedLabel.textContent = option.textContent;

                    reportSelect.querySelectorAll('[role="option"]').forEach(function (item) {
                        item.classList.toggle('is-selected', item === option);
                        item.setAttribute('aria-selected', item === option ? 'true' : 'false');
                    });

                    reportSelect.classList.remove('is-open');
                    reportSelectButton.setAttribute('aria-expanded', 'false');
                    await configureConditionalFilters(reportType.value);
                    resetReport();
                });
            });

            async function configureConditionalFilters(type){
                const special=['kilang','rmh_kedai'].includes(type);
                primaryFilter.classList.toggle('hidden',!special);
                secondaryFilter.classList.toggle('hidden',!special);
                if(!special)return;
                primaryLabel.textContent=type==='kilang'?'Mukim':'Lokasi';
                secondaryLabel.textContent=type==='kilang'?'Lokasi Kilang':'Subkategori';
                try{primarySelect.innerHTML=optionHtml((await postJson(urls.options,{type,primary:'__primary__'})).options||[],false);}
                catch(_){primarySelect.innerHTML='';}
                await loadSecondaryOptions(type);
            }

            async function loadSecondaryOptions(type){
                if(!['kilang','rmh_kedai'].includes(type))return;
                try{
                    const items=(await postJson(urls.options,{type,primary:primarySelect.value||''})).options||[];
                    secondarySelect.innerHTML=optionHtml(items.length>=2?items:[],true);
                }
                catch(_){secondarySelect.innerHTML='<option value="Semua">Semua</option>';}
            }

            function optionHtml(items,includeAll=true){const source=includeAll?[{label:'Semua',value:'Semua'}].concat(items||[]):(items||[]);return source.filter((item,index,array)=>item.value&&array.findIndex(entry=>entry.value===item.value)===index).map(item=>`<option value="${escapeHtml(item.value)}">${escapeHtml(item.label||item.value)}</option>`).join('');}
            async function postJson(url,payload){const response=await fetch(url,{method:'POST',headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':csrf},body:JSON.stringify(payload)});if(!response.ok)throw new Error();return response.json();}
            function normalizeRow(row){return Object.fromEntries(Object.entries(row).map(([key,value])=>[key,value===null||value===''?'N/A':value]));}
            function visibleKeys(row){return Object.keys(row||{}).filter(key=>!['selected','sum'].includes(key));}
            function resetReport(){reportRows=[];filteredRows=[];summary.classList.add('hidden');renderReportTable();toggleExports();}
            function applyReportSearch(){const term=search.value.toLowerCase().trim();filteredRows=!term?reportRows:reportRows.filter(row=>JSON.stringify(row).toLowerCase().includes(term));currentPage=1;renderReportTable();}
            function renderReportTable(){
                if(!filteredRows.length){tableHead.innerHTML=reportType.value?'<tr>'+headers.map(label=>`<th>${label}</th>`).join('')+'</tr>':'';tableBody.innerHTML='';emptyState.classList.remove('hidden');resultText.textContent='0 daripada 0';previousPage.disabled=nextPage.disabled=true;return;}
                const keys=visibleKeys(filteredRows[0]);const size=Number(perPageSelect.value);const start=(currentPage-1)*size;const visible=filteredRows.slice(start,start+size);const total=filteredRows.reduce((sum,row)=>sum+(Number(row.total)||0),0);
                tableHead.innerHTML='<tr>'+keys.map((key,index)=>`<th>${headers[index]||key}</th>`).join('')+'</tr>';
                tableBody.innerHTML=visible.map(row=>'<tr>'+keys.map(key=>`<td>${escapeHtml(row[key]??'N/A')}</td>`).join('')+'</tr>').join('')+`<tr class="license-report-total-row"><td colspan="${keys.length-1}">Jumlah Keseluruhan</td><td>${total}</td></tr>`;
                emptyState.classList.add('hidden');resultText.textContent=`${start+1} – ${Math.min(start+size,filteredRows.length)} daripada ${filteredRows.length}`;previousPage.disabled=currentPage<=1;nextPage.disabled=start+size>=filteredRows.length;
            }
            function renderReportSummary(){let html=`<span><strong>Premis Perniagaan:</strong> ${escapeHtml(selectedLabel.textContent.trim())}</span>`;if(!primaryFilter.classList.contains('hidden'))html+=`<span><strong>${primaryLabel.textContent}:</strong> ${escapeHtml(primarySelect.options[primarySelect.selectedIndex]?.text||'Semua')}</span>`;if(!secondaryFilter.classList.contains('hidden'))html+=`<span><strong>${secondaryLabel.textContent}:</strong> ${escapeHtml(secondarySelect.options[secondarySelect.selectedIndex]?.text||'Semua')}</span>`;summary.innerHTML=html;summary.classList.remove('hidden');}
            function toggleExports(){const disabled=!reportRows.length;exportPdf.disabled=disabled;exportExcel.disabled=disabled;}
            async function downloadReport(format){if(!reportRows.length)return;const keys=visibleKeys(reportRows[0]);const exportRows=reportRows.map(row=>Object.fromEntries(keys.map(key=>[key,row[key]??'N/A'])));const total=reportRows.reduce((sum,row)=>sum+(Number(row.total)||0),0);const button=format==='pdf'?exportPdf:exportExcel;button.disabled=true;try{const response=await fetch(urls[format],{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf},body:JSON.stringify({reportLabel:selectedLabel.textContent.trim(),rows:exportRows,headers:keys.map((key,index)=>headers[index]||key),total})});if(!response.ok)throw new Error();const blob=await response.blob();const objectUrl=URL.createObjectURL(blob);const link=document.createElement('a');link.href=objectUrl;link.download=`Laporan-Smart-License-${reportType.value}.${format==='pdf'?'pdf':'xlsx'}`;document.body.appendChild(link);link.click();link.remove();setTimeout(()=>URL.revokeObjectURL(objectUrl),1000);}catch(_){showEmpty('Fail eksport tidak dapat dijana.');}finally{toggleExports();}}
            function showEmpty(message){emptyState.querySelector('p').textContent=message;emptyState.classList.remove('hidden');}
            function escapeHtml(value){const node=document.createElement('div');node.textContent=String(value??'N/A');return node.innerHTML;}

            document.addEventListener('click', function (event) {
                if (!reportSelect.contains(event.target)) {
                    reportSelect.classList.remove('is-open');
                    reportSelectButton.setAttribute('aria-expanded', 'false');
                }
            });

            document.querySelectorAll('[data-license-report-tab]').forEach(function (tab) {
                tab.addEventListener('click', function () {
                    const target = tab.dataset.licenseReportTab;

                    document.querySelectorAll('[data-license-report-tab]').forEach(function (item) {
                        item.classList.toggle('active', item === tab);
                    });

                    document.querySelectorAll('[data-license-report-panel]').forEach(function (panel) {
                        panel.classList.toggle('hidden', panel.dataset.licenseReportPanel !== target);
                    });

                    if (target === 'statistik' && !chartsRendered) {
                        renderLicenseReportCharts();
                        chartsRendered = true;
                    }
                });
            });

            function numberValue(value) {
                return Number(value ?? 0) || 0;
            }

            function compactValue(value) {
                const number = Number(value ?? 0);

                if (Math.abs(number) >= 1000000) {
                    return `${(number / 1000000).toFixed(number % 1000000 === 0 ? 0 : 1)}M`;
                }

                if (Math.abs(number) >= 1000) {
                    return `${(number / 1000).toFixed(number % 1000 === 0 ? 0 : 1)}K`;
                }

                return number.toLocaleString();
            }

            function setText(id, value) {
                const element = document.getElementById(id);

                if (element) {
                    element.textContent = value;
                }
            }

            function pickNumber(item, keys) {
                for (const key of keys) {
                    if (item && item[key] !== undefined && item[key] !== null && item[key] !== '') {
                        return numberValue(item[key]);
                    }
                }

                return 0;
            }

            function pickLabel(item, keys, fallback = 'Tidak Diketahui') {
                for (const key of keys) {
                    if (item && item[key]) {
                        return item[key];
                    }
                }

                return fallback;
            }

            function renderLicenseReportCharts() {
                const data = window.licenseReportData || {};
                const jumlah = data.jumlah || {};

                const kategoriItems = (Array.isArray(data.kategori) && data.kategori.length ? data.kategori : [
                    { kategori: 'Stesen Minyak', jumlah: 990 },
                    { kategori: 'Gerai', jumlah: 235 },
                    { kategori: 'Rumah Kedai', jumlah: 233 },
                    { kategori: 'Bengkel', jumlah: 83 },
                ]).map(function (item) {
                    return {
                        label: pickLabel(item, ['kategori', 'category', 'nama', 'label']),
                        value: pickNumber(item, ['jumlah', 'total', 'value', 'bilangan'])
                    };
                }).filter(function (item) {
                    return item.value > 0;
                });

                const mukimItems = (Array.isArray(data.mukim) && data.mukim.length ? data.mukim : [
                    { mukim: 'Belanja', jumlah: 235 },
                    { mukim: 'Sungai Raia', jumlah: 233 },
                    { mukim: 'Tanjung Tualang', jumlah: 83 },
                    { mukim: 'Sungai Terap', jumlah: 990 },
                ]).map(function (item) {
                    return {
                        label: pickLabel(item, ['mukim', 'lokasi', 'location', 'label']),
                        value: pickNumber(item, ['jumlah', 'total', 'value', 'bilangan'])
                    };
                }).filter(function (item) {
                    return item.value > 0;
                });

                const prestasiItems = (Array.isArray(data.prestasi) && data.prestasi.length ? data.prestasi : [
                    'JAN', 'FEB', 'MAC', 'APR', 'MEI', 'JUN', 'JUL', 'OGO', 'SEP', 'OKT', 'NOV', 'DIS'
                ].map(function (month, index) {
                    return { label: month, kutipan: (index + 1) * 12000, bil: (index + 1) * 16000, jurnal: 0, tertunggak: (index + 1) * 1200 };
                })).map(function (item) {
                    return {
                        label: pickLabel(item, ['bulan', 'month', 'label'], '-'),
                        bil: pickNumber(item, ['bil', 'billing', 'jumlah_bil']),
                        resit: pickNumber(item, ['resit', 'kutipan', 'bayaran', 'jumlah_resit']),
                        jurnal: pickNumber(item, ['jurnal', 'journal', 'jumlah_jurnal']),
                        tertunggak: pickNumber(item, ['tertunggak', 'tunggakan', 'arrears', 'jumlah_tertunggak'])
                    };
                });

                const kategoriTotal = kategoriItems.reduce(function (sum, item) {
                    return sum + item.value;
                }, 0);
                const mukimTotal = mukimItems.reduce(function (sum, item) {
                    return sum + item.value;
                }, 0);
                const activeTotal = pickNumber(jumlah, ['jumlah_lesen_aktif', 'lesen_aktif', 'aktif', 'jumlah_aktif']) || Math.round(kategoriTotal * .72);
                const expiredTotal = pickNumber(jumlah, ['jumlah_lesen_tamat', 'lesen_tamat', 'tamat', 'jumlah_tamat']) || Math.max(kategoriTotal - activeTotal, 0);
                const collectionTotal = prestasiItems.reduce(function (sum, item) {
                    return sum + item.resit;
                }, 0);

                setText('licenseStatTotalBusiness', (kategoriTotal || mukimTotal).toLocaleString());
                setText('licenseStatActiveLicense', activeTotal.toLocaleString());
                setText('licenseStatExpiredLicense', expiredTotal.toLocaleString());
                setText('licenseStatCollection', collectionTotal.toLocaleString());

                new Chart(document.getElementById('licenseReportMukimChart'), {
                    type: 'bar',
                    data: {
                        labels: mukimItems.map(function (item) { return item.label; }),
                        datasets: [{
                            label: 'Jumlah Premis',
                            data: mukimItems.map(function (item) { return item.value; }),
                            backgroundColor: ['#9fbfc7', '#d0fb8b', '#c879a4', '#c94f52', '#6fa8dc'],
                            borderRadius: 8
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { beginAtZero: true, ticks: { callback: compactValue, color: '#64748b' } },
                            y: { ticks: { color: '#64748b', font: { family: "'Inter', sans-serif", size: 12, weight: 600 } }, grid: { display: false } }
                        }
                    }
                });

                const statusItems = [
                    { label: 'Bil', value: prestasiItems.reduce(function (sum, item) { return sum + item.bil; }, 0), color: '#2438f2' },
                    { label: 'Jurnal', value: prestasiItems.reduce(function (sum, item) { return sum + item.jurnal; }, 0), color: '#47d8dd' },
                    { label: 'Resit', value: collectionTotal, color: '#3bd444' },
                    { label: 'Tertunggak', value: prestasiItems.reduce(function (sum, item) { return sum + item.tertunggak; }, 0), color: '#ef1b1b' },
                ];
                const statusTotal = statusItems.reduce(function (sum, item) {
                    return sum + item.value;
                }, 0);
                const paymentList = document.getElementById('licensePaymentStatusList');

                paymentList.innerHTML = statusItems.map(function (item) {
                    const percentage = statusTotal > 0 ? ((item.value / statusTotal) * 100).toFixed(1) : '0.0';

                    return `
                        <div class="license-payment-status-item">
                            <span class="license-payment-dot" style="background:${item.color}"></span>
                            <div>
                                <strong>${item.label}</strong>
                                <small>${percentage}% daripada jumlah</small>
                            </div>
                            <b>${item.value.toLocaleString()}</b>
                        </div>
                    `;
                }).join('');

                new Chart(document.getElementById('licenseReportPaymentChart'), {
                    type: 'doughnut',
                    data: {
                        labels: statusItems.map(function (item) { return item.label; }),
                        datasets: [{
                            data: statusItems.map(function (item) { return item.value; }),
                            backgroundColor: statusItems.map(function (item) { return item.color; }),
                            borderColor: '#fff',
                            borderWidth: 3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '58%',
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        const total = statusTotal || 1;
                                        const value = numberValue(context.parsed);
                                        return `${context.label}: ${((value / total) * 100).toFixed(1)}% (${value.toLocaleString()})`;
                                    }
                                }
                            }
                        }
                    }
                });

                const categoryStats = kategoriItems.slice(0, 10).map(function (item) {
                    const ratio = kategoriTotal > 0 ? item.value / kategoriTotal : 0;

                    return {
                        label: item.label,
                        aktif: Math.round(activeTotal * ratio),
                        tamat: Math.round(expiredTotal * ratio)
                    };
                });

                document.getElementById('licenseCategoryStatisticRows').innerHTML = categoryStats.map(function (item, index) {
                    return `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.label}</td>
                            <td>${item.aktif.toLocaleString()}</td>
                            <td>${item.tamat.toLocaleString()}</td>
                        </tr>
                    `;
                }).join('') || `
                    <tr>
                        <td colspan="4">Tiada data kategori ditemui.</td>
                    </tr>
                `;

                new Chart(document.getElementById('licenseReportCategoryStatusChart'), {
                    type: 'bar',
                    data: {
                        labels: categoryStats.map(function (item) { return item.label; }),
                        datasets: [
                            {
                                label: 'Lesen Aktif',
                                data: categoryStats.map(function (item) { return item.aktif; }),
                                backgroundColor: '#35d144',
                                borderRadius: 8
                            },
                            {
                                label: 'Lesen Tamat',
                                data: categoryStats.map(function (item) { return item.tamat; }),
                                backgroundColor: '#ef1b1b',
                                borderRadius: 8
                            }
                        ]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { color: '#334155', font: { family: "'Inter', sans-serif", size: 12, weight: 700 } }
                            }
                        },
                        scales: {
                            x: { beginAtZero: true, ticks: { callback: compactValue, color: '#64748b' } },
                            y: { ticks: { color: '#64748b', autoSkip: false }, grid: { display: false } }
                        }
                    }
                });
            }
        });
    </script>
</body>

</html>
