<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')
    <title>Smart License Dashboard</title>

    @vite([
        'resources/css/app.css',
        'resources/css/dashboard.css',
        'resources/css/facility.css',
        'resources/css/license.css'
    ])

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
</head>

<body class="min-h-screen bg-slate-50 pt-24">
@include('license.partials.navbar')

@php
    $jumlah = $licenseData['jumlah'] ?? [];
    $kategori = collect($licenseData['kategori'] ?? []);
    $prestasi = collect($licenseData['prestasi'] ?? []);
    $jumlahLesenAktif = (int) ($jumlah['jumlah_lesen_aktif'] ?? 6045);
    $jumlahLesenTamat = (int) ($jumlah['jumlah_lesen_tamat'] ?? 2536);
    $jumlahLesen = $jumlahLesenAktif + $jumlahLesenTamat;
    $kutipanLesen = $prestasi->sum(fn ($item) => (float) ($item['kutipan'] ?? 0));
    $billingLesen = $prestasi->sum(fn ($item) => (float) ($item['billing'] ?? 0));
@endphp

<main class="max-w-7xl mx-auto px-6 py-10">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Smart License Dashboard</h1>
            <p class="text-slate-500 mt-2">Licensing and permit services overview</p>
        </div>

    </div>

    <section class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div class="license-kpi">
            <span>Jumlah Lesen</span>
            <strong>{{ number_format($jumlahLesen) }}</strong>
        </div>

        <div class="license-kpi">
            <span>Lesen Aktif</span>
            <strong>{{ number_format($jumlahLesenAktif) }}</strong>
        </div>

        <div class="license-kpi">
            <span>Lesen Tamat</span>
            <strong>{{ number_format($jumlahLesenTamat) }}</strong>
        </div>

        <div class="license-kpi">
            <span>Kutipan Tahun Semasa</span>
            <strong>RM {{ number_format($kutipanLesen, 0) }}</strong>
        </div>
    </section>

    <section class="grid grid-cols-1 xl:grid-cols-10 gap-6 mt-6">
        <div class="xl:col-span-7 flex">
            <div class="license-card license-map-card p-6 w-full">
                <div class="flex items-center justify-between gap-4 mb-5">
                    <div>
                        <h2 class="license-section-title">Taburan Premis Perniagaan</h2>
                        <p class="license-muted text-sm mt-1">Paparan GIS kawasan pentadbiran MDBG</p>
                    </div>
                    <span class="hidden sm:inline-flex text-xs font-bold text-[#0F4C81] bg-[#0F4C81]/10 px-3 py-2 rounded-full">
                        Live GIS
                    </span>
                </div>

                <div class="relative">
                    <div class="license-map-legend">
                        <h4>Petunjuk</h4>
                        <div>
                            <img src="{{ asset('images/map/pelesenan.png') }}" class="w-7 h-7" alt="">
                            Perniagaan
                        </div>
                        <div>
                            <span class="legend-outline border-orange-500" style="display:inline-block;width:18px;height:14px;border:2px solid #f97316;border-radius:2px;"></span>
                            Kawasan Operasi
                        </div>
                        <div>
                            <span style="display:inline-block;width:18px;height:14px;background:#03c7a9;border-radius:2px;"></span>
                            Mukim
                        </div>
                    </div>
                    <div id="licenseMap"></div>
                </div>
            </div>
        </div>

        <div class="xl:col-span-3 flex">
            <div class="license-card p-6 h-full">
                <h2 class="license-section-title mb-5">Maklumat Ringkas MDBG</h2>

                <table class="license-summary-table">
                    <thead>
                        <tr>
                            <th>Daerah</th>
                            <th>Saiz (Ha)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Kinta</td>
                            <td>112,805 Ha</td>
                        </tr>
                        <tr>
                            <td>Kawasan Pentadbiran MDBG</td>
                            <td>66,119 Ha</td>
                        </tr>
                    </tbody>
                </table>

                <table class="license-summary-table mt-5">
                    <thead>
                        <tr>
                            <th>Mukim</th>
                            <th>Saiz (Ha)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Sungai Raia</td><td>31,618.7 Ha</td></tr>
                        <tr><td>Sungai Terap</td><td>10,067 Ha</td></tr>
                        <tr><td>Ulu Kinta</td><td>63,656.7 Ha</td></tr>
                        <tr><td>Teja</td><td>25,160.9 Ha</td></tr>
                        <tr><td>Tanjung Tualang</td><td>14,262 Ha</td></tr>
                        <tr><td>Belanja</td><td>11,269.2 Ha</td></tr>
                    </tbody>
                </table>

                <div class="mt-6 flex items-center justify-between border-t border-slate-200 pt-5">
                    <span class="font-bold text-slate-900">Jumlah Penduduk</span>
                    <strong class="text-[#0F4C81] text-xl">144,988</strong>
                </div>

                <p class="text-xs italic text-slate-500 mt-5">Sumber: Unjuran RT MDBG 2025</p>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-6">
        <div class="license-card p-6 xl:col-span-2">
            <h2 class="license-section-title">Jumlah Peratusan Bayaran Lesen Mengikut Status</h2>
            <div class="license-chart-box tall">
                <canvas id="licensePaymentChart"></canvas>
            </div>
        </div>

        <div class="license-card p-6">
            <h2 class="license-section-title">Jumlah Premis Perniagaan Mengikut Kategori</h2>
            <div class="license-chart-box">
                <canvas id="licenseCategoryChart"></canvas>
            </div>
        </div>

        <div class="license-card p-6">
            <h2 class="license-section-title">Jumlah Premis Perniagaan Mengikut Mukim</h2>
            <div class="license-chart-box">
                <canvas id="licenseMukimChart"></canvas>
            </div>
        </div>

        <div class="license-card p-6 xl:col-span-2">
            <h2 class="license-section-title">Prestasi Kutipan Lesen Bulanan</h2>
            <div class="license-chart-box tall">
                <canvas id="licenseCollectionChart"></canvas>
            </div>
        </div>
    </section>
</main>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@include('partials.leaflet-wms-helpers')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
lucide.createIcons();

const licenseData = @json($licenseData);
const licenseJumlah = licenseData.jumlah || {};
const licenseKategoriApi = Array.isArray(licenseData.kategori) ? licenseData.kategori : [];
const licensePrestasiApi = Array.isArray(licenseData.prestasi) ? licenseData.prestasi : [];
const licenseMukimApi = Array.isArray(licenseData.mukim) ? licenseData.mukim : [];
const geoserverURL = licenseData.gisConfig?.geoserverURL || 'http://175.139.242.50:8090/geoserver/MDBG/wms';
const transparentTile = 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=';
const wmsOptions = {
    format: 'image/png',
    transparent: true,
    version: '1.1.1',
    tiled: true,
    uppercase: true,
    errorTileUrl: transparentTile,
    updateWhenIdle: true,
    updateWhenZooming: false,
    keepBuffer: 1
};

const numberValue = (value) => Number(value ?? 0) || 0;
const compactValue = (value) => {
    const number = Number(value ?? 0);

    if (Math.abs(number) >= 1000000) {
        return `${(number / 1000000).toFixed(number % 1000000 === 0 ? 0 : 1)}M`;
    }

    if (Math.abs(number) >= 1000) {
        return `${(number / 1000).toFixed(number % 1000 === 0 ? 0 : 1)}K`;
    }

    return number.toLocaleString();
};
const wrapLabel = (value, maxLength = 18, maxLines = 2) => {
    const words = String(value || 'Tidak Diketahui').split(/\s+/);
    const lines = [];
    let line = '';

    words.forEach((word) => {
        const next = line ? `${line} ${word}` : word;

        if (next.length > maxLength && line) {
            lines.push(line);
            line = word;
        } else {
            line = next;
        }
    });

    if (line) {
        lines.push(line);
    }

    if (lines.length > maxLines) {
        const clipped = lines.slice(0, maxLines);
        clipped[maxLines - 1] = `${clipped[maxLines - 1]}...`;
        return clipped;
    }

    return lines;
};
const barScale = (labelLength = 18) => ({
    y: {
        beginAtZero: true,
        ticks: {
            color: '#64748b',
            callback: compactValue
        },
        grid: {
            color: 'rgba(148,163,184,.18)'
        }
    },
    x: {
        ticks: {
            color: '#64748b',
            autoSkip: false,
            maxRotation: 0,
            minRotation: 0,
            callback: function (value) {
                return wrapLabel(this.getLabelForValue(value), labelLength, 2);
            }
        },
        grid: {
            display: false
        }
    }
});

const kategoriItems = (licenseKategoriApi.length ? licenseKategoriApi : [
    { kategori: 'UUK Penjaja (MDKB) 1981', jumlah: 1589 },
    { kategori: 'Pelesenan Tred Perniagaan', jumlah: 1531 },
    { kategori: 'Pelesenan Anjing', jumlah: 871 },
    { kategori: 'Tred Perniagaan dan Perindustrian', jumlah: 755 },
    { kategori: 'Penjaja dan Gerai', jumlah: 329 },
]).map(item => ({
    label: item.kategori || 'Tidak Diketahui',
    value: numberValue(item.jumlah)
})).sort((a, b) => b.value - a.value).slice(0, 10);

const prestasiItems = (licensePrestasiApi.length ? licensePrestasiApi : [
    { bulan: 'JAN', tahun: '2025', kutipan: 490525.8, billing: 466681, jurnal: 360 },
    { bulan: 'FEB', tahun: '2025', kutipan: 310895.1, billing: 304210.8, jurnal: -1730 },
    { bulan: 'MAC', tahun: '2025', kutipan: 236427.95, billing: 211246.94, jurnal: 0 },
    { bulan: 'APR', tahun: '2025', kutipan: 131635.2, billing: 131368.7, jurnal: -2040 },
]).map(item => ({
    label: `${item.bulan || ''} ${item.tahun || ''}`.trim(),
    kutipan: numberValue(item.kutipan),
    billing: numberValue(item.billing),
    jurnal: numberValue(item.jurnal),
}));

const mukimItems = (licenseMukimApi.length ? licenseMukimApi.map(item => ({
    label: item.mukim || item.nama_mukim || item.NAM_MUKIM || item.label || 'Tidak Diketahui',
    value: numberValue(item.jumlah || item.total || item.count || item.value),
})) : [
    { label: 'Sungai Terap', value: 990 },
    { label: 'Belanja', value: 235 },
    { label: 'Sungai Raia', value: 233 },
    { label: 'Tanjung Tualang', value: 83 },
]).filter(item => item.value > 0).sort((a, b) => b.value - a.value);

const activeLicense = numberValue(licenseJumlah.jumlah_lesen_aktif) || 6045;
const expiredLicense = numberValue(licenseJumlah.jumlah_lesen_tamat) || 2536;
const totalBilling = prestasiItems.reduce((sum, item) => sum + item.billing, 0);
const totalCollection = prestasiItems.reduce((sum, item) => sum + item.kutipan, 0);
const totalJournal = prestasiItems.reduce((sum, item) => sum + Math.abs(item.jurnal), 0);
const outstanding = Math.max(totalBilling - totalCollection, 0);

const licenseMap = L.map('licenseMap', {
    zoomControl: false
}).setView([4.5975, 101.0901], 10);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors',
    errorTileUrl: transparentTile,
    updateWhenIdle: true,
    updateWhenZooming: false,
    keepBuffer: 1
}).addTo(licenseMap);

L.control.zoom({ position: 'bottomleft' }).addTo(licenseMap);

const mukimBoundaryLayer = L.tileLayer.wms(geoserverURL, {
    ...wmsOptions,
    layers: 'MDBG:Mukim_MDBG'
});

const operationBoundaryLayer = L.tileLayer.wms(geoserverURL, {
    ...wmsOptions,
    layers: 'MDBG:kaw_oper_shp'
});

// Same as Angular dashboard: MDBG:pelesenan + Pelesenan_Icon
const perniagaanLayer = L.tileLayer.wms(geoserverURL, {
    ...wmsOptions,
    layers: 'MDBG:pelesenan',
    styles: 'Pelesenan_Icon'
});

mukimBoundaryLayer.addTo(licenseMap);
operationBoundaryLayer.addTo(licenseMap);
perniagaanLayer.addTo(licenseMap);

L.control.layers(null, {
    'Mukim': mukimBoundaryLayer,
    'Kawasan Operasi': operationBoundaryLayer,
    'Perniagaan': perniagaanLayer
}, {
    collapsed: true
}).addTo(licenseMap);

setTimeout(() => licenseMap.invalidateSize(), 250);

const paymentStatusLabels = ['Bil', 'Jurnal', 'Resit', 'Tertunggak'];
const paymentStatusValues = [totalBilling, totalJournal, totalCollection, outstanding];
const paymentStatusColors = ['#0F4C81', '#38D9E6', '#2ECC71', '#EF4444'];
const paymentStatusTotal = paymentStatusValues.reduce((sum, value) => sum + numberValue(value), 0);

new Chart(document.getElementById('licensePaymentChart'), {
    type: 'doughnut',
    data: {
        labels: paymentStatusLabels,
        datasets: [{
            label: 'Jumlah',
            data: paymentStatusValues,
            backgroundColor: paymentStatusColors,
            borderColor: '#ffffff',
            borderWidth: 4,
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '62%',
        layout: {
            padding: 12
        },
        plugins: {
            legend: {
                position: 'right',
                labels: {
                    boxWidth: 14,
                    boxHeight: 14,
                    borderRadius: 999,
                    color: '#0f172a',
                    padding: 18,
                    font: {
                        family: "'Inter', sans-serif",
                        size: 13,
                        weight: 700
                    },
                    generateLabels(chart) {
                        const dataset = chart.data.datasets[0];

                        return chart.data.labels.map((label, index) => {
                            const value = numberValue(dataset.data[index]);
                            const percentage = paymentStatusTotal
                                ? ((value / paymentStatusTotal) * 100).toFixed(value === 0 ? 0 : 1)
                                : 0;

                            return {
                                text: `${label} ${percentage}%`,
                                fillStyle: dataset.backgroundColor[index],
                                strokeStyle: dataset.backgroundColor[index],
                                lineWidth: 0,
                                hidden: false,
                                index
                            };
                        });
                    }
                }
            },
            tooltip: {
                callbacks: {
                    label: (context) => {
                        const value = numberValue(context.raw);
                        const percentage = paymentStatusTotal
                            ? ((value / paymentStatusTotal) * 100).toFixed(value === 0 ? 0 : 1)
                            : 0;

                        return `${context.label}: ${percentage}% (RM ${value.toLocaleString()})`;
                    }
                }
            }
        }
    }
});

new Chart(document.getElementById('licenseCategoryChart'), {
    type: 'bar',
    data: {
        labels: kategoriItems.map(item => item.label),
        datasets: [{
            label: 'Jumlah Premis',
            data: kategoriItems.map(item => item.value),
            backgroundColor: '#0F4C81',
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: barScale(16)
    }
});

new Chart(document.getElementById('licenseMukimChart'), {
    type: 'bar',
    data: {
        labels: mukimItems.map(item => item.label),
        datasets: [{
            label: 'Jumlah Premis',
            data: mukimItems.map(item => item.value),
            backgroundColor: ['#A8C0C8', '#D8FF94', '#C778A4', '#C75353'],
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: barScale(16)
    }
});

new Chart(document.getElementById('licenseCollectionChart'), {
    type: 'line',
    data: {
        labels: prestasiItems.map(item => item.label),
        datasets: [
            {
                label: 'Kutipan',
                data: prestasiItems.map(item => item.kutipan),
                borderColor: '#0F4C81',
                backgroundColor: 'rgba(15,76,129,.14)',
                fill: true,
                tension: .35,
                borderWidth: 3,
                pointRadius: 4
            },
            {
                label: 'Billing',
                data: prestasiItems.map(item => item.billing),
                borderColor: '#4F9CF9',
                backgroundColor: 'rgba(79,156,249,.12)',
                fill: true,
                tension: .35,
                borderWidth: 3,
                pointRadius: 4
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: compactValue,
                    color: '#64748b'
                },
                grid: {
                    color: 'rgba(148,163,184,.18)'
                }
            },
            x: {
                ticks: {
                    color: '#64748b'
                },
                grid: {
                    display: false
                }
            }
        }
    }
});
</script>
</body>
</html>
