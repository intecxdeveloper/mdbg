<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>EIS Report</title>

    @vite([
        'resources/css/app.css',
        'resources/css/dashboard.css',
        'resources/css/eis.css'
    ])

    <link rel="preconnect" href="https://fonts.googleapis.com">
<script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
</head>

<body class="min-h-screen bg-slate-50 pt-24">
    @include('eis.partials.navbar')

    <main class="eis-report-shell max-w-7xl mx-auto px-6 py-8">
        <section class="eis-report-heading">
            <div>
                <p class="eis-eyebrow">Reporting Module</p>
                <h1>Laporan EIS</h1>
                <p>Jana, tapis dan eksport laporan eksekutif berdasarkan data dashboard semasa.</p>
            </div>
        </section>

        <section class="eis-report-card">
            <div class="eis-report-toolbar">
                <div class="eis-report-filter">
                    <label for="eisReportType">Carian Maklumat Data</label>

                    <div class="eis-report-select" data-eis-report-select>
                        <button id="eisReportTypeButton" type="button" aria-haspopup="listbox" aria-expanded="false">
                            <span data-eis-selected-label>Pilih jenis laporan</span>
                            <i data-lucide="chevron-down"></i>
                        </button>

                        <input id="eisReportType" type="hidden" value="">

                        <div class="eis-report-select-menu" role="listbox">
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
                            <button type="button" role="option" data-value="bonggol">Bonggol</button>
                            <button type="button" role="option" data-value="jalan_marris">Jalan Marris</button>
                            <button type="button" role="option" data-value="tmn">Taman</button>
                            <button type="button" role="option" data-value="gunatnh">Guna Tanah</button>
                            <button type="button" role="option" data-value="taksiran">Taksiran</button>
                            <button type="button" role="option" data-value="cbk">CBK</button>
                            <button type="button" role="option" data-value="perniagaan">Lesen Perniagaan</button>
                        </div>
                    </div>
                </div>

                <div id="eisPrimaryFilter" class="eis-report-filter hidden">
                    <label id="eisPrimaryLabel" for="eisPrimarySelect"></label>
                    <select id="eisPrimarySelect" class="eis-report-native-select"></select>
                </div>

                <div id="eisSecondaryFilter" class="eis-report-filter hidden">
                    <label id="eisSecondaryLabel" for="eisSecondarySelect"></label>
                    <select id="eisSecondarySelect" class="eis-report-native-select"></select>
                </div>

                <div id="eisTertiaryFilter" class="eis-report-filter hidden">
                    <label id="eisTertiaryLabel" for="eisTertiarySelect"></label>
                    <select id="eisTertiarySelect" class="eis-report-native-select"></select>
                </div>

                <div class="eis-report-actions">
                    <button id="eisGenerateReportBtn" type="button" class="eis-report-primary-button">
                        <i data-lucide="play-circle"></i>
                        <span>Jana Laporan</span>
                    </button>

                    <button id="eisExportPdf" type="button" class="eis-report-export pdf" disabled>
                        <i data-lucide="file-type-2"></i>
                        <span>PDF</span>
                    </button>

                    <button id="eisExportExcel" type="button" class="eis-report-export excel" disabled>
                        <i data-lucide="file-spreadsheet"></i>
                        <span>Excel</span>
                    </button>
                </div>

                <div class="eis-report-search">
                    <input id="eisReportSearch" type="search" placeholder="Carian Data">
                    <button id="eisClearReportSearch" type="button" aria-label="Kosongkan carian">
                        <i data-lucide="x"></i>
                    </button>
                </div>
            </div>

            <div class="eis-report-table-wrap">
                <div id="eisReportSelectionSummary" class="facility-report-selection-summary hidden"></div>
                <table class="eis-report-table">
                    <thead id="eisReportTableHead"></thead>

                    <tbody id="eisReportTableBody"></tbody>
                </table>

                <div id="eisReportEmptyState" class="eis-report-empty">
                    <div class="eis-report-empty-icon">
                        <i data-lucide="file-search"></i>
                    </div>

                    <h2>Tiada Maklumat</h2>
                    <p>Pilih jenis laporan dan klik jana laporan untuk memaparkan rekod EIS di sini.</p>
                </div>
            </div>

            <div class="eis-report-pagination">
                <label>
                    Item setiap halaman:
                    <select id="eisReportPerPage">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </label>

                <span id="eisReportResultText">0 daripada 0</span>

                <button id="eisPreviousPage" type="button" disabled aria-label="Halaman sebelumnya">
                    <i data-lucide="chevron-left"></i>
                </button>

                <button id="eisNextPage" type="button" disabled aria-label="Halaman seterusnya">
                    <i data-lucide="chevron-right"></i>
                </button>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            lucide.createIcons();

            const byId = id => document.getElementById(id);
            const search = byId('eisReportSearch');
            const clear = byId('eisClearReportSearch');
            const generate = byId('eisGenerateReportBtn');
            const exportPdf = byId('eisExportPdf');
            const exportExcel = byId('eisExportExcel');
            const reportSelect = document.querySelector('[data-eis-report-select]');
            const reportSelectButton = byId('eisReportTypeButton');
            const reportType = byId('eisReportType');
            const selectedLabel = document.querySelector('[data-eis-selected-label]');
            const primaryFilter = byId('eisPrimaryFilter');
            const secondaryFilter = byId('eisSecondaryFilter');
            const primaryLabel = byId('eisPrimaryLabel');
            const secondaryLabel = byId('eisSecondaryLabel');
            const primarySelect = byId('eisPrimarySelect');
            const secondarySelect = byId('eisSecondarySelect');
            const tertiaryFilter = byId('eisTertiaryFilter');
            const tertiaryLabel = byId('eisTertiaryLabel');
            const tertiarySelect = byId('eisTertiarySelect');
            const tableHead = byId('eisReportTableHead');
            const tableBody = byId('eisReportTableBody');
            const emptyState = byId('eisReportEmptyState');
            const summary = byId('eisReportSelectionSummary');
            const resultText = byId('eisReportResultText');
            const perPage = byId('eisReportPerPage');
            const previous = byId('eisPreviousPage');
            const next = byId('eisNextPage');
            const csrf = document.querySelector('meta[name="csrf-token"]').content;
            const urls = {
                options: @json(route('eis.report.options')),
                data: @json(route('eis.report.data')),
                pdf: @json(route('eis.report.export', ['format' => 'pdf'])),
                excel: @json(route('eis.report.export', ['format' => 'excel']))
            };
            const taman = @json(collect($taman)->map(fn ($item) => ['label' => $item['nama_tmn'] ?? null, 'value' => $item['kod_tmn'] ?? $item['nama_tmn'] ?? null])->filter(fn ($item) => filled($item['value']))->values());
            const configs = {
                harta: filter('Mukim', @json(collect($mukimHarta)->map(fn ($item) => ['label' => $item['mukim_hrt'] ?? null, 'value' => $item['mukim_hrt'] ?? null])->filter(fn ($item) => filled($item['value']))->values()), 'Jenis Harta', 'jenis_hrt'),
                sewaan: filter('Mukim', @json(collect($mukimSewaan)->map(fn ($item) => ['label' => $item['mukim'] ?? null, 'value' => $item['kod_muk'] ?? $item['mukim'] ?? null])->filter(fn ($item) => filled($item['value']))->values()), 'Kategori Sewaan', 'kate_sewa'),
                tanah_lapang: filter('Mukim', @json(collect($mukim)->map(fn ($item) => ['label' => $item['mukim'] ?? null, 'value' => $item['kod_muk'] ?? null])->filter(fn ($item) => filled($item['value']))->values()), 'Status Warta', 'sts_warta'),
                lampu_jalan: Object.assign(filter('Taman', [], 'Jenis Lampu', 'jns_lampu'), {primarySource:'primary_lampu_jalan'}),
                pptnda_arh: Object.assign(filter('Taman', [], 'Kandungan', 'kandungan'), {primarySource:'primary_pptnda_arh'}),
                pptnda_amran: Object.assign(filter('Taman', [], 'Kandungan', 'kandungan'), {primarySource:'primary_pptnda_amran'}),
                padang: Object.assign(filter('Taman', []), {primarySource:'primary_padang'}),
                parking: Object.assign(filter('Taman', []), {primarySource:'primary_parking'}),
                pptnda_tmn: Object.assign(filter('Taman', []), {primarySource:'primary_pptnda_tmn'}),
                pptnda_jln: Object.assign(filter('Taman', []), {primarySource:'primary_pptnda_jln'}),
                bonggol: Object.assign(filter('Taman', []), {primarySource:'primary_bonggol'}),
                jalan_marris: Object.assign(filter('Taman', []), {primarySource:'primary_jalan_marris'}),
                tmn: Object.assign(filter('Taman', []), {primarySource:'primary_tmn'}),
                taksiran: Object.assign(filter('Taman', [], 'Kategori', 'kate_tak', ['Semua']), {primarySource:'taman_taksiran'}),
                gunatnh: Object.assign(filter('Jenis', [{label:'Semasa',value:'Semasa'},{label:'Zoning',value:'Zoning'}]), {includeAll:false}),
                cbk: Object.assign(filter('Kategori CBK', [], 'Subkategori CBK', 'skate_cbk', ['Semua']), {primarySource:'kategori_cbk'}),
                perniagaan: Object.assign(filter('Kategori Premis', [
                    ['Tanah Lot Kosong','tanah_lot'],['Gerai','gerai'],['Bengkel','bengkel'],['Rumah Sesebuah','rumah_sesebuah'],
                    ['Stesen Minyak','stesen_minyak'],['Kilang','kilang'],['Lain-lain','lainlain'],['Rumah Kedai','rmh_kedai'],['Kiosk','kiosk']
                ].map(item => ({label:item[0],value:item[1]}))), {includeAll:false})
            };
            const headers = {
                harta:['Jenis Harta','Nilai Semasa (RM)','Luas','Daerah','Mukim','Jumlah'],
                sewaan:['No. Akaun','Jenis Sewaan','Kategori Sewaan','Lokasi','Mukim','Jumlah'],
                tanah_lapang:['Status Warta','Aktiviti','Aktiviti 2','No. Lot','Nama Taman','Luas (Ha)','Jumlah'],
                padang:['Nama Taman','Luas (KM)','Luas (Ha)','Luas (Ekar)','Aktiviti','Aktiviti 2','Jumlah'],
                parking:['Nama Taman','Latitud','Longitud','No. Petak','Jumlah'],
                lampu_jalan:['Jenis Lampu','Bil. Lampu','Nama Jalan','Nama Taman','Poskod','Latitud','Longitud','Jumlah'],
                pptnda_arh:['Jenis Papan Tanda','Kandungan','Nama Jalan','Nama Taman','Poskod','Daerah','Latitud','Longitud','Jumlah'],
                pptnda_tmn:['Nama Taman','Poskod','Daerah','Latitud','Longitud','Jumlah'],
                pptnda_amran:['Jenis Papan Tanda','Kandungan','Nama Jalan','Nama Taman','Poskod','Daerah','Latitud','Longitud','Jumlah'],
                pptnda_jln:['Nama Jalan','Nama Taman','Poskod','Daerah','Jumlah'],
                bonggol:['Jenis Bonggol','Nama Taman','Nama Jalan','Poskod','Jumlah'],
                tmn:['Nama Taman','Luas (KM)','Luas (Ha)','Latitud','Longitud'],
                taksiran:['No. Akaun','Kategori','No. Lot','No. Hak Milik','Taman','Jumlah'],
                cbk:['Kategori CBK','Subkategori CBK','No. Akaun','Kawasan','Catatan','Jumlah'],
                perniagaan:['Kategori Lesen','Subkategori Lesen','No. Akaun','Nama Syarikat','Keterangan Lesen','Lokasi Syarikat','Jumlah']
            };
            let rows = [], filtered = [], page = 1;

            function filter(primary, options, secondary = null, responseKey = null, secondaryOptions = null) {
                return { primary, options, secondary, responseKey, secondaryOptions };
            }
            function optionHtml(items, includeAll = true) {
                const all = (includeAll ? [{label:'Semua',value:'Semua'}] : []).concat(items || []), seen = new Set();
                return all.filter(item => item.value && !seen.has(item.value) && seen.add(item.value))
                    .map(item => `<option value="${escapeHtml(item.value)}">${escapeHtml(item.label || item.value)}</option>`).join('');
            }
            async function configure(type) {
                const config = configs[type];
                primaryFilter.classList.toggle('hidden', !config);
                secondaryFilter.classList.toggle('hidden', !config?.secondary);
                tertiaryFilter.classList.add('hidden');
                if (!config) return;
                primaryLabel.textContent = config.primary;
                let primaryOptions = config.options;
                if (config.primarySource) {
                    try { primaryOptions = (await post(urls.options, {type:config.primarySource,primary:'__primary__'})).options || []; }
                    catch (_) { primaryOptions = []; }
                }
                primarySelect.innerHTML = optionHtml(primaryOptions, config.includeAll !== false);
                if (config.secondary) {
                    secondaryLabel.textContent = config.secondary;
                    secondarySelect.innerHTML = optionHtml((config.secondaryOptions || []).map(value => ({label:value,value})));
                    if (config.responseKey && type !== 'perniagaan') loadSecondary(type);
                }
                if (type === 'perniagaan') await configureLicenseFilters(primarySelect.value);
            }
            async function loadSecondary(type) {
                const config = configs[type];
                secondarySelect.disabled = true;
                try {
                    const response = await post(urls.options, {type, primary:primarySelect.value || 'Semua'});
                    secondarySelect.innerHTML = optionHtml(response.options || []);
                } catch (_) {
                    secondarySelect.innerHTML = '<option value="Semua">Semua</option>';
                } finally { secondarySelect.disabled = false; }
            }
            async function post(url, payload) {
                const response = await fetch(url, {method:'POST',headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':csrf},body:JSON.stringify(payload)});
                if (!response.ok) throw new Error('Request failed');
                return response.json();
            }
            generate.addEventListener('click', async () => {
                if (!reportType.value) return focusEmpty('Sila pilih carian maklumat data terlebih dahulu.');
                generate.disabled = true; generate.querySelector('span').textContent = 'Memuatkan...';
                try {
                    const isLicense = reportType.value === 'perniagaan';
                    const type = isLicense ? primarySelect.value : reportType.value;
                    const specialLicense = isLicense && ['rmh_kedai','kilang'].includes(type);
                    const response = await post(urls.data, {
                        type,
                        primary:specialLicense ? (secondarySelect.value || 'Semua') : (primarySelect.value || 'Semua'),
                        secondary:specialLicense ? (tertiarySelect.value || 'Semua') : (secondarySelect.value || 'Semua')
                    });
                    rows = Array.isArray(response.result) ? response.result.map(normalize) : [];
                    page = 1; renderSummary(); applySearch(); toggleExport();
                } catch (_) { rows=[]; applySearch(); focusEmpty('Data laporan tidak dapat dimuatkan. Sila cuba lagi.'); }
                finally { generate.disabled=false; generate.querySelector('span').textContent='Jana Laporan'; }
            });
            reportSelectButton.addEventListener('click', () => {
                const open = reportSelect.classList.toggle('is-open'); reportSelectButton.setAttribute('aria-expanded', open);
            });
            reportSelect.querySelectorAll('[role="option"]').forEach(option => option.addEventListener('click', () => {
                reportType.value=option.dataset.value; selectedLabel.textContent=option.textContent.trim();
                reportSelect.querySelectorAll('[role="option"]').forEach(item => item.classList.toggle('is-selected',item===option));
                reportSelect.classList.remove('is-open'); configure(reportType.value); rows=[]; summary.classList.add('hidden'); applySearch(); toggleExport();
            }));
            primarySelect.addEventListener('change', async () => {
                rows=[]; applySearch();
                if (reportType.value === 'perniagaan') {
                    await configureLicenseFilters(primarySelect.value);
                } else if (configs[reportType.value]?.responseKey) {
                    loadSecondary(reportType.value);
                }
            });
            secondarySelect.addEventListener('change', () => {
                rows=[]; applySearch();
                if (reportType.value === 'perniagaan' && ['rmh_kedai','kilang'].includes(primarySelect.value)) loadTertiary(primarySelect.value);
            });
            tertiarySelect.addEventListener('change', () => { rows=[]; applySearch(); });
            search.addEventListener('input', applySearch);
            clear.addEventListener('click', () => { search.value=''; applySearch(); search.focus(); });
            perPage.addEventListener('change', () => { page=1; render(); });
            previous.addEventListener('click', () => { if(page>1){page--;render();} });
            next.addEventListener('click', () => { if(page<Math.ceil(filtered.length/+perPage.value)){page++;render();} });
            exportPdf.addEventListener('click', () => download('pdf'));
            exportExcel.addEventListener('click', () => download('excel'));

            function applySearch(){ const term=search.value.toLowerCase().trim(); filtered=!term?rows:rows.filter(row=>JSON.stringify(row).toLowerCase().includes(term)); page=1; render(); }
            function render(){
                if(!filtered.length){ tableHead.innerHTML=(headers[reportType.value]||[]).map(label=>`<th>${label}</th>`).join(''); if(tableHead.innerHTML)tableHead.innerHTML='<tr>'+tableHead.innerHTML+'</tr>'; tableBody.innerHTML=''; emptyState.classList.remove('hidden'); resultText.textContent='0 daripada 0'; previous.disabled=next.disabled=true; return; }
                const keys=getVisibleKeys(filtered[0]); const labels=headers[reportType.value]||keys.map(formatHeader); const size=+perPage.value; const start=(page-1)*size; const visible=filtered.slice(start,start+size);
                tableHead.innerHTML='<tr>'+keys.map((key,i)=>`<th>${escapeHtml(labels[i]||formatHeader(key))}</th>`).join('')+'</tr>';
                tableBody.innerHTML=visible.map(row=>'<tr>'+keys.map(key=>`<td>${escapeHtml(row[key]??'N/A')}</td>`).join('')+'</tr>').join('')+renderTotalRow(filtered,keys);
                emptyState.classList.add('hidden'); resultText.textContent=`${start+1} – ${Math.min(start+size,filtered.length)} daripada ${filtered.length}`; previous.disabled=page<=1; next.disabled=start+size>=filtered.length;
            }
            function renderTotalRow(data,keys){
                if(!data.length||keys.length<2)return '';
                const totalKey=keys.find(key=>['total','jumlah'].includes(String(key).toLowerCase()));
                if(!totalKey)return '';
                const total=data.reduce((sum,row)=>{const value=Number(row[totalKey]);return sum+(Number.isFinite(value)?value:0);},0);
                return `<tr class="eis-report-total-row"><td colspan="${keys.length-1}">Jumlah Keseluruhan</td><td>${escapeHtml(total)}</td></tr>`;
            }
            async function configureLicenseFilters(category) {
                secondaryFilter.classList.toggle('hidden', !['rmh_kedai','kilang'].includes(category));
                tertiaryFilter.classList.toggle('hidden', !['rmh_kedai','kilang'].includes(category));
                if (!['rmh_kedai','kilang'].includes(category)) return;
                secondaryLabel.textContent = category === 'rmh_kedai' ? 'Taman' : 'Mukim';
                tertiaryLabel.textContent = category === 'rmh_kedai' ? 'Subkategori' : 'Lokasi Kilang';
                try { secondarySelect.innerHTML = optionHtml((await post(urls.options,{type:category,primary:'__primary__'})).options || []); }
                catch (_) { secondarySelect.innerHTML = '<option value="Semua">Semua</option>'; }
                await loadTertiary(category);
            }
            async function loadTertiary(category) {
                tertiarySelect.disabled = true;
                try { tertiarySelect.innerHTML = optionHtml((await post(urls.options,{type:category,primary:secondarySelect.value||'Semua'})).options || []); }
                catch (_) { tertiarySelect.innerHTML = '<option value="Semua">Semua</option>'; }
                finally { tertiarySelect.disabled = false; }
            }
            function renderSummary(){ const config=configs[reportType.value]; let html=`<span><strong>Carian maklumat data:</strong> ${escapeHtml(selectedLabel.textContent.trim())}</span>`; if(config){html+=`<span><strong>${config.primary}:</strong> ${escapeHtml(primarySelect.options[primarySelect.selectedIndex]?.text||'Semua')}</span>`;} if(!secondaryFilter.classList.contains('hidden')){html+=`<span><strong>${escapeHtml(secondaryLabel.textContent)}:</strong> ${escapeHtml(secondarySelect.options[secondarySelect.selectedIndex]?.text||'Semua')}</span>`;} if(!tertiaryFilter.classList.contains('hidden')){html+=`<span><strong>${escapeHtml(tertiaryLabel.textContent)}:</strong> ${escapeHtml(tertiarySelect.options[tertiarySelect.selectedIndex]?.text||'Semua')}</span>`;} summary.innerHTML=html; summary.classList.remove('hidden'); }
            async function download(format){ if(!rows.length)return; const button=format==='pdf'?exportPdf:exportExcel; const keys=getVisibleKeys(rows[0]); const configured=headers[reportType.value]||[]; const labels=keys.map((key,index)=>configured[index]||formatHeader(key)); const exportRows=rows.map(row=>Object.fromEntries(keys.map(key=>[key,row[key]??'N/A']))); const total=rows.reduce((sum,row)=>sum+(Number(row.total)||0),0); button.disabled=true; try{const response=await fetch(urls[format],{method:'POST',headers:{'Accept':'application/octet-stream','Content-Type':'application/json','X-CSRF-TOKEN':csrf},body:JSON.stringify({reportLabel:selectedLabel.textContent.trim(),rows:exportRows,headers:labels,total})}); if(!response.ok)throw new Error(); const blob=await response.blob(); const link=document.createElement('a'); link.href=URL.createObjectURL(blob); link.download=`Laporan-EIS-${reportType.value}.${format==='pdf'?'pdf':'xlsx'}`; document.body.appendChild(link); link.click(); const objectUrl=link.href; link.remove(); setTimeout(()=>URL.revokeObjectURL(objectUrl),1000);}catch(_){focusEmpty('Fail eksport tidak dapat dijana.');}finally{toggleExport();} }
            function toggleExport(){const disabled=!rows.length;exportPdf.disabled=disabled;exportExcel.disabled=disabled;}
            function getVisibleKeys(row){return Object.keys(row||{}).filter(key=>!['selected','sum','kod_tmn','kod_taman'].includes(key));}
            function normalize(row){return Object.fromEntries(Object.entries(row).map(([key,value])=>[key,value===null||value===''?'N/A':value]));}
            function focusEmpty(message){emptyState.querySelector('p').textContent=message;emptyState.classList.remove('hidden');emptyState.classList.add('is-focused');setTimeout(()=>emptyState.classList.remove('is-focused'),450);}
            function formatHeader(value){return String(value).replace(/_/g,' ').replace(/\b\w/g,char=>char.toUpperCase());}
            function escapeHtml(value){const node=document.createElement('div');node.textContent=String(value);return node.innerHTML;}
            document.addEventListener('click', event=>{if(!reportSelect.contains(event.target))reportSelect.classList.remove('is-open');});
        });
    </script>
</body>

</html>
