<!doctype html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>eMARRIS Statistik</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')

    @vite([
        'resources/css/emarris.css',
        'resources/css/emarris-laporan.css'
    ])

    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

@include('emarris-module.partials.navbarmarris')

<main class="laporan-layout">
    @include('emarris-module.partials.laporan-sidebar')

    <section class="laporan-content statistik-content">
        <div class="statistik-heading">
            <div>
                <h2 class="laporan-page-title">Laporan Statistik</h2>
                <p id="statistikStatus"></p>
            </div>

            <span id="statistikUpdated"></span>
        </div>

        <div class="statistik-grid">
            <article class="laporan-card statistik-card" data-chart-card="papanTandaChart">
                <div class="laporan-card-header">
                    <h3>Jumlah Papan Tanda Mengikut Jenis</h3>
                    <div class="export-buttons">
                        <button type="button" data-export-image="papanTandaChart" title="Muat turun PNG">
                            <i data-lucide="image"></i>
                        </button>
                        <button type="button" class="data-download" data-export-csv="papanTandaChart" title="Muat turun data CSV">
                            <i data-lucide="file-down"></i>
                        </button>
                    </div>
                </div>
                <div class="statistik-chart">
                    <canvas id="papanTandaChart"></canvas>
                </div>
            </article>

            <article class="laporan-card statistik-card" data-chart-card="lampuChart">
                <div class="laporan-card-header">
                    <h3>Jumlah Tiang Lampu Mengikut Jenis</h3>
                    <div class="export-buttons">
                        <button type="button" data-export-image="lampuChart" title="Muat turun PNG">
                            <i data-lucide="image"></i>
                        </button>
                        <button type="button" class="data-download" data-export-csv="lampuChart" title="Muat turun data CSV">
                            <i data-lucide="file-down"></i>
                        </button>
                    </div>
                </div>
                <div class="statistik-chart">
                    <canvas id="lampuChart"></canvas>
                </div>
            </article>

            <article class="laporan-card statistik-card" data-chart-card="bonggolChart">
                <div class="laporan-card-header">
                    <h3>Jumlah Bonggol</h3>
                    <div class="export-buttons">
                        <button type="button" data-export-image="bonggolChart" title="Muat turun PNG">
                            <i data-lucide="image"></i>
                        </button>
                        <button type="button" class="data-download" data-export-csv="bonggolChart" title="Muat turun data CSV">
                            <i data-lucide="file-down"></i>
                        </button>
                    </div>
                </div>
                <div class="statistik-chart">
                    <canvas id="bonggolChart"></canvas>
                </div>
            </article>

            <article class="laporan-card statistik-card" data-chart-card="jalanChart">
                <div class="laporan-card-header">
                    <h3>Jumlah Jalan MARRIS Mengikut Kategori</h3>
                    <div class="export-buttons">
                        <button type="button" data-export-image="jalanChart" title="Muat turun PNG">
                            <i data-lucide="image"></i>
                        </button>
                        <button type="button" class="data-download" data-export-csv="jalanChart" title="Muat turun data CSV">
                            <i data-lucide="file-down"></i>
                        </button>
                    </div>
                </div>
                <div class="statistik-chart">
                    <canvas id="jalanChart"></canvas>
                </div>
            </article>
        </div>
    </section>
</main>

<script>
    lucide.createIcons();

    const statistikUrl = @json(route('emarris.data.dashboard'));
    const chartInstances = {};

    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.color = '#64748b';

    const chartValuePlugin = {
        id: 'statistikValuePlugin',
        afterDatasetsDraw(chart, args, options) {
            if (!options.enabled) return;

            const context = chart.ctx;
            const dataset = chart.data.datasets[0];

            context.save();
            context.fillStyle = '#0f172a';
            context.font = "700 11px 'DM Sans', sans-serif";
            context.textAlign = 'center';
            context.textBaseline = 'middle';

            chart.getDatasetMeta(0).data.forEach((element, index) => {
                const value = Number(dataset.data[index] || 0);
                const position = element.getCenterPoint();
                context.fillText(value.toLocaleString('en-MY'), position.x, position.y);
            });

            context.restore();
        }
    };

    Chart.register(chartValuePlugin);

    function barChart(id, labels, values, colors, suggestedMax) {
        chartInstances[id] = new Chart(document.getElementById(id), {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors,
                    borderWidth: 0,
                    borderRadius: 2,
                    barPercentage: .72,
                    categoryPercentage: .82
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 450 },
                plugins: {
                    legend: { display: false },
                    statistikValuePlugin: { enabled: true },
                    tooltip: {
                        callbacks: {
                            label(context) {
                                return `${context.label}: ${Number(context.raw).toLocaleString('en-MY')}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(148, 163, 184, .18)' },
                        border: { color: '#cbd5e1' }
                    },
                    y: {
                        beginAtZero: true,
                        suggestedMax,
                        grid: { color: 'rgba(148, 163, 184, .22)' },
                        border: { color: '#cbd5e1' },
                        ticks: {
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

    function doughnutChart(id, labels, values, colors, cutout = '54%') {
        chartInstances[id] = new Chart(document.getElementById(id), {
            type: 'doughnut',
            data: {
                labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                radius: '72%',
                cutout,
                animation: { duration: 450 },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 22,
                            padding: 12,
                            font: { size: 10 }
                        }
                    },
                    statistikValuePlugin: { enabled: true },
                    tooltip: {
                        callbacks: {
                            label(context) {
                                const value = Number(context.raw || 0);
                                const total = context.dataset.data.reduce(
                                    (sum, item) => sum + Number(item || 0),
                                    0
                                );
                                const percentage = total
                                    ? ((value / total) * 100).toFixed(1)
                                    : '0.0';

                                return `${context.label}: ${value.toLocaleString('en-MY')} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    function renderCharts(data) {
        const papanEntries = Object.entries(data.papan_tanda);
        const lampuEntries = Object.entries(data.lampu_jenis);
        const bonggolEntries = Object.entries(data.bonggol_jenis);

        barChart(
            'papanTandaChart',
            papanEntries.map(([label]) => label),
            papanEntries.map(([, value]) => value),
            ['#22c55e', '#7dd3fc', '#fde047', '#334eaa'],
            1800
        );

        doughnutChart(
            'lampuChart',
            lampuEntries.map(([label]) => label),
            lampuEntries.map(([, value]) => value),
            ['#be4a91', '#ff6464', '#6651a3', '#f59e0b', '#22c55e']
        );

        doughnutChart(
            'bonggolChart',
            bonggolEntries.map(([label]) => label),
            bonggolEntries.map(([, value]) => value),
            ['#f59e0b', '#0F4C81', '#22c55e', '#ef4444'],
            '55%'
        );

        barChart(
            'jalanChart',
            Object.keys(data.point_mula),
            Object.values(data.point_mula),
            ['#2eae3b', '#22e83f'],
            2200
        );
    }

    async function loadStatistics() {
        const status = document.getElementById('statistikStatus');

        try {
            const response = await fetch(statistikUrl, {
                headers: { Accept: 'application/json' }
            });

            if (!response.ok) throw new Error('Statistik gagal dimuatkan');

            const data = await response.json();
            renderCharts(data);

            status.textContent = '';
            status.classList.add('is-ready');
            document.getElementById('statistikUpdated').textContent =
                `Dikemas kini: ${new Date(data.updated_at).toLocaleString('ms-MY')}`;
        } catch (error) {
            status.textContent = '';
            status.classList.add('has-error');
        }
    }

    document.querySelectorAll('[data-export-image]').forEach(button => {
        button.addEventListener('click', function () {
            const chart = chartInstances[this.dataset.exportImage];
            if (!chart) return;

            const link = document.createElement('a');
            link.download = `${this.dataset.exportImage}.png`;
            link.href = chart.toBase64Image('image/png', 1);
            link.click();
        });
    });

    function csvCell(value) {
        return `"${String(value).replaceAll('"', '""')}"`;
    }

    document.querySelectorAll('[data-export-csv]').forEach(button => {
        button.addEventListener('click', function () {
            const chartId = this.dataset.exportCsv;
            const chart = chartInstances[chartId];
            if (!chart) return;

            const rows = [
                ['Kategori', 'Jumlah'],
                ...chart.data.labels.map((label, index) => [
                    label,
                    chart.data.datasets[0].data[index]
                ])
            ];

            const csv = '\uFEFF' + rows
                .map(row => row.map(csvCell).join(','))
                .join('\r\n');

            const blob = new Blob([csv], {
                type: 'text/csv;charset=utf-8;'
            });
            const link = document.createElement('a');

            link.href = URL.createObjectURL(blob);
            link.download = `${chartId}.csv`;
            link.click();

            URL.revokeObjectURL(link.href);
        });
    });

    loadStatistics();
</script>

</body>
</html>
