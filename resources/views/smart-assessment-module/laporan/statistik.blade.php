<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')
    <title>Smart Assessment Statistik</title>

    @vite([
        'resources/css/smartassessment.css',
        'resources/css/smartassessment-laporan.css'
    ])

    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
@include('smart-assessment-module.partials.navbarsmart')

<div class="smart-report-layout">
    @include('smart-assessment-module.partials.laporan-sidebar')

    <main class="smart-report-main smart-statistics-page">
        <div class="smart-statistics-heading">
            <div>
                <h2 class="laporan-page-title">Laporan Statistik</h2>
                <p id="statisticsStatus"></p>
            </div>
            <span id="statisticsUpdated"></span>
        </div>

        <section class="statistik-grid">
            <article class="statistik-card">
                <div class="statistik-card-head">
                    <h3>Jumlah Bayaran Cukai Taksiran Mengikut Status</h3>
                    <div class="statistik-actions">
                        <button type="button" class="pdf" data-pdf-download="paymentStat"><i data-lucide="file-text"></i>PDF</button>
                        <button type="button" class="csv" data-csv-download="paymentStat"><i data-lucide="file-spreadsheet"></i>CSV</button>
                    </div>
                </div>
                <div class="payment-chart-layout">
                    <div class="statistic-chart-wrap payment-chart">
                        <canvas id="paymentStat"></canvas>
                    </div>
                    <div class="payment-legend">
                        <div><span style="--legend:#2438ff"></span>Bil</div>
                        <div><span style="--legend:#45dce5"></span>Jurnal</div>
                        <div><span style="--legend:#39d94a"></span>Resit</div>
                        <div><span style="--legend:#ef2020"></span>Tertunggak</div>
                        <div class="payment-total"><strong>Jumlah</strong><b id="paymentTotal">0</b></div>
                    </div>
                </div>
            </article>

            <article class="statistik-card">
                <div class="statistik-card-head">
                    <h3>Jumlah CBK Mengikut Kategori</h3>
                    <div class="statistik-actions">
                        <button type="button" class="pdf" data-pdf-download="cbkStat"><i data-lucide="file-text"></i>PDF</button>
                        <button type="button" class="csv" data-csv-download="cbkStat"><i data-lucide="file-spreadsheet"></i>CSV</button>
                    </div>
                </div>
                <div class="statistic-chart-wrap"><canvas id="cbkStat"></canvas></div>
            </article>

            <article class="statistik-card statistik-card-premis wide">
                <div class="statistik-card-head">
                    <h3>Jumlah Premis Taksiran Mengikut Kategori</h3>
                    <div class="statistik-actions">
                        <button type="button" class="pdf" data-pdf-download="premisBilStat"><i data-lucide="file-text"></i>PDF</button>
                        <button type="button" class="csv" data-csv-download="premisTable"><i data-lucide="file-spreadsheet"></i>CSV</button>
                    </div>
                </div>

                <div class="premis-status-charts">
                    <div class="statistic-chart-wrap premis-status-chart">
                        <canvas id="premisBilStat"></canvas>
                    </div>
                    <div class="statistic-chart-wrap premis-status-chart">
                        <canvas id="premisResitStat"></canvas>
                    </div>
                    <div class="statistic-chart-wrap premis-status-chart">
                        <canvas id="premisTertunggakStat"></canvas>
                    </div>
                    <div class="statistic-chart-wrap premis-status-chart">
                        <canvas id="premisJurnalStat"></canvas>
                    </div>
                </div>

                <div class="premis-status-table-wrap">
                    <table class="premis-status-table" id="premisStatusTable">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kategori</th>
                                <th>Jumlah Bil</th>
                                <th>Jumlah Resit</th>
                                <th>Jumlah Tertunggak</th>
                                <th>Jumlah Jurnal</th>
                            </tr>
                        </thead>
                        <tbody id="premisStatusTableBody"></tbody>
                        <tfoot>
                            <tr>
                                <th></th>
                                <th>JUMLAH</th>
                                <th id="premisTotalBil">0</th>
                                <th id="premisTotalResit">0</th>
                                <th id="premisTotalTertunggak">0</th>
                                <th id="premisTotalJurnal">0</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </article>
        </section>
    </main>
</div>

<script>
    lucide.createIcons();

    const statisticsUrl = @json(route('smartassessment.data.statistics'));
    const charts = {};
    const palette = ['#0f4c81', '#27a8e0', '#16a34a', '#f59e0b', '#dc2626', '#7c3aed', '#0d9488', '#db2777', '#64748b', '#84cc16'];
    let premisTableRows = [];

    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.color = '#64748b';

    const valueLabelPlugin = {
        id: 'smartValueLabels',
        afterDatasetsDraw(chart) {
            if (chart.config.type === 'doughnut' || chart.config.type === 'pie') return;
            const { ctx } = chart;
            ctx.save();
            ctx.fillStyle = '#172033';
            ctx.font = "700 10px 'DM Sans'";
            ctx.textAlign = 'center';

            chart.getDatasetMeta(0).data.forEach((bar, index) => {
                const value = Number(chart.data.datasets[0].data[index] || 0);
                if (!value) return;

                if (chart.options.indexAxis === 'y') {
                    ctx.textAlign = 'left';
                    ctx.fillText(value.toLocaleString('en-MY'), Math.min(bar.x + 6, chart.chartArea.right - 54), bar.y + 3);
                } else {
                    ctx.textAlign = 'center';
                    ctx.fillText(value.toLocaleString('en-MY'), bar.x, Math.max(bar.y - 8, 12));
                }
            });
            ctx.restore();
        }
    };

    function topEntries(values, limit = 10) {
        const entries = Object.entries(values || {});
        if (entries.length <= limit) return entries;

        const visible = entries.slice(0, limit);
        const other = entries.slice(limit).reduce((total, [, value]) => total + Number(value || 0), 0);
        visible.push(['Lain-lain', other]);
        return visible;
    }

    function createBarChart(id, entries, horizontal = false) {
        charts[id] = new Chart(document.getElementById(id), {
            type: 'bar',
            data: {
                labels: entries.map(([label]) => label),
                datasets: [{
                    data: entries.map(([, value]) => Number(value || 0)),
                    backgroundColor: entries.map((_, index) => palette[index % palette.length]),
                    borderRadius: 5,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: horizontal ? 'y' : 'x',
                layout: { padding: { top: 22 } },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label(context) {
                                return Number(context.raw || 0).toLocaleString('en-MY');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: 'rgba(148,163,184,.18)' },
                        ticks: {
                            autoSkip: !horizontal,
                            maxRotation: horizontal ? 0 : 35,
                            minRotation: horizontal ? 0 : 35
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(148,163,184,.18)' },
                        ticks: { precision: 0 }
                    }
                }
            },
            plugins: [valueLabelPlugin]
        });
    }

    function createPremisStatusChart(id, label, color, labels, values) {
        charts[id] = new Chart(document.getElementById(id), {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label,
                    data: values,
                    backgroundColor: color,
                    borderWidth: 0,
                    borderRadius: 4,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { top: 18 } },
                plugins: {
                    legend: { display: true, position: 'top' },
                    tooltip: {
                        callbacks: {
                            label(context) {
                                return `${context.dataset.label}: ${Number(context.raw || 0).toLocaleString('en-MY')}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(148,163,184,.14)' },
                        ticks: { maxRotation: 45, minRotation: 35, autoSkip: true }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(148,163,184,.18)' },
                        ticks: { precision: 0 }
                    }
                }
            },
            plugins: [valueLabelPlugin]
        });
    }

    function renderPremisKategori(rows = [], totals = {}) {
        const labels = rows.map((row) => row.kategori);
        premisTableRows = rows;

        createPremisStatusChart('premisBilStat', 'Bil', '#1C2CFF', labels, rows.map((row) => Number(row.bil || 0)));
        createPremisStatusChart('premisResitStat', 'Resit', '#46DB49', labels, rows.map((row) => Number(row.resit || 0)));
        createPremisStatusChart('premisTertunggakStat', 'Tertunggak', '#E91C17', labels, rows.map((row) => Number(row.tertunggak || 0)));
        createPremisStatusChart('premisJurnalStat', 'Jurnal', '#4BEDF2', labels, rows.map((row) => Number(row.jurnal || 0)));

        const body = document.getElementById('premisStatusTableBody');
        body.innerHTML = rows.map((row, index) => `
            <tr>
                <td>${index + 1}</td>
                <td>${row.kategori}</td>
                <td>${Number(row.bil || 0).toLocaleString('en-MY')}</td>
                <td>${Number(row.resit || 0).toLocaleString('en-MY')}</td>
                <td>${Number(row.tertunggak || 0).toLocaleString('en-MY')}</td>
                <td>${Number(row.jurnal || 0).toLocaleString('en-MY')}</td>
            </tr>
        `).join('');

        document.getElementById('premisTotalBil').textContent = Number(totals.bil || 0).toLocaleString('en-MY');
        document.getElementById('premisTotalResit').textContent = Number(totals.resit || 0).toLocaleString('en-MY');
        document.getElementById('premisTotalTertunggak').textContent = Number(totals.tertunggak || 0).toLocaleString('en-MY');
        document.getElementById('premisTotalJurnal').textContent = Number(totals.jurnal || 0).toLocaleString('en-MY');
    }

    function createPaymentChart(statusBayaran = {}) {
        const labels = ['Bil', 'Jurnal', 'Resit', 'Tertunggak'];
        const values = labels.map((label) => Number(statusBayaran[label] || 0));
        const total = values.reduce((sum, value) => sum + value, 0);
        document.getElementById('paymentTotal').textContent = total.toLocaleString('en-MY');

        const noDataPlugin = {
            id: 'paymentNoData',
            afterDraw(chart) {
                const chartTotal = chart.data.datasets[0].data.reduce((sum, value) => sum + Number(value || 0), 0);
                if (chartTotal) return;

                const { ctx, chartArea } = chart;
                ctx.save();
                ctx.fillStyle = '#64748b';
                ctx.font = "700 13px 'DM Sans'";
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText('Data bayaran tidak tersedia', (chartArea.left + chartArea.right) / 2, (chartArea.top + chartArea.bottom) / 2);
                ctx.restore();
            }
        };

        charts.paymentStat = new Chart(document.getElementById('paymentStat'), {
            type: 'pie',
            data: {
                labels,
                datasets: [{
                    data: values,
                    backgroundColor: ['#2438ff', '#45dce5', '#39d94a', '#ef2020'],
                    borderColor: '#fff',
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label(context) {
                                return `${context.label}: ${Number(context.raw || 0).toLocaleString('en-MY')}`;
                            }
                        }
                    }
                }
            },
            plugins: [noDataPlugin]
        });
    }

    function downloadPdf(id) {
        const chart = charts[id];
        if (!chart) return;
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
        const title = chart.canvas.closest('.statistik-card').querySelector('h3').textContent.trim();
        const series = chart.data.datasets[0]?.label ? ` — ${chart.data.datasets[0].label}` : '';

        pdf.setFont('helvetica', 'bold');
        pdf.setFontSize(15);
        pdf.text(`${title}${series}`, 14, 16);
        pdf.addImage(chart.toBase64Image('image/png', 1), 'PNG', 14, 24, 269, 154);
        pdf.save(`${id}.pdf`);
    }

    function downloadCsv(id) {
        if (id === 'premisTable') {
            const rows = [['No.', 'Kategori', 'Jumlah Bil', 'Jumlah Resit', 'Jumlah Tertunggak', 'Jumlah Jurnal']];
            premisTableRows.forEach((row, index) => {
                rows.push([
                    index + 1,
                    row.kategori,
                    Number(row.bil || 0),
                    Number(row.resit || 0),
                    Number(row.tertunggak || 0),
                    Number(row.jurnal || 0)
                ]);
            });
            const csv = rows.map(row => row.map(value => `"${String(value).replaceAll('"', '""')}"`).join(',')).join('\r\n');
            const link = document.createElement('a');
            link.href = URL.createObjectURL(new Blob(['\ufeff', csv], { type: 'text/csv;charset=utf-8' }));
            link.download = 'premis-kategori.csv';
            link.click();
            URL.revokeObjectURL(link.href);
            return;
        }

        const chart = charts[id];
        if (!chart) return;
        const rows = [['Kategori', chart.data.datasets[0]?.label || 'Jumlah']];
        chart.data.labels.forEach((label, index) => rows.push([label, chart.data.datasets[0].data[index]]));
        const csv = rows.map(row => row.map(value => `"${String(value).replaceAll('"', '""')}"`).join(',')).join('\r\n');
        const link = document.createElement('a');
        link.href = URL.createObjectURL(new Blob(['\ufeff', csv], { type: 'text/csv;charset=utf-8' }));
        link.download = `${id}.csv`;
        link.click();
        URL.revokeObjectURL(link.href);
    }

    fetch(statisticsUrl, { headers: { Accept: 'application/json' } })
        .then(response => response.ok ? response.json() : Promise.reject(response))
        .then(data => {
            document.getElementById('statisticsStatus').textContent = '';
            document.getElementById('statisticsStatus').className = 'ready';
            document.getElementById('statisticsUpdated').textContent = `Dikemas kini: ${new Date(data.updated_at).toLocaleString('ms-MY')}`;

            createPaymentChart(data.status_bayaran || {});
            createBarChart('cbkStat', topEntries(data.cbk_kategori, 10));
            renderPremisKategori(data.premis_kategori_rows || [], data.premis_kategori_totals || {});
        })
        .catch(() => {
            document.getElementById('statisticsStatus').textContent = '';
            document.getElementById('statisticsStatus').className = 'error';
        });

    document.querySelectorAll('[data-pdf-download]').forEach(button => {
        button.addEventListener('click', () => charts[button.dataset.pdfDownload] && downloadPdf(button.dataset.pdfDownload));
    });
    document.querySelectorAll('[data-csv-download]').forEach(button => {
        button.addEventListener('click', () => downloadCsv(button.dataset.csvDownload));
    });
</script>
</body>
</html>
