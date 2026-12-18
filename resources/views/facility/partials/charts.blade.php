@php

$lampuData = collect($data['jenis_lampu'] ?? [])
                ->sortByDesc('total')
                ->values();

$maxLampu = max(
    $lampuData->max('total') ?? 1,
    1
);

$parkingData = collect($data['parking'] ?? [])
                ->values();

$maxParking = max(
    $parkingData->max('total') ?? 1,
    1
);

$tanahSummary = collect($data['jenis_tanah'] ?? [])
    ->map(function ($item) {
        return [
            // Kekalkan kategori dan ejaan asal API seperti paparan Angular.
            'label' => $item['sts_warta'] ?? 'null',
            'total' => (int) ($item['total'] ?? 0),
        ];
    })
    ->values();

$maxTanah = max(
    collect($tanahSummary)->max('total') ?? 1,
    1
);

$papanList = collect($papanTanda['papan_tanda_list'] ?? []);

$papanData = [
    [
        'label' => 'Jalan',
        'total' => (int) ($marris['jln_amount'] ?? $papanList->filter(function ($item) {
            return str_contains(strtolower($item['jenis_papan_tanda'] ?? $item['jenis'] ?? ''), 'jalan');
        })->count())
    ],
    [
        'label' => 'Amaran',
        'total' => (int) ($marris['amaran_amount'] ?? $papanList->filter(function ($item) {
            return str_contains(strtolower($item['jenis_papan_tanda'] ?? $item['jenis'] ?? ''), 'amaran');
        })->count())
    ],
    [
        'label' => 'Arah',
        'total' => (int) ($marris['arah_amount'] ?? $papanList->filter(function ($item) {
            return str_contains(strtolower($item['jenis_papan_tanda'] ?? $item['jenis'] ?? ''), 'arah');
        })->count())
    ],
    [
        'label' => 'Taman',
        'total' => (int) ($marris['taman_amount'] ?? $papanList->filter(function ($item) {
            return str_contains(strtolower($item['jenis_papan_tanda'] ?? $item['jenis'] ?? ''), 'taman');
        })->count())
    ],
];

$hartaItems = collect($harta['Harta'] ?? $data['Harta'] ?? []);

$hartaByLocation = $hartaItems
    ->map(function ($item) {
        return [
            'label' => $item['NAM_MUKIM']
                ?? $item['nam_mukim']
                ?? $item['field_2']
                ?? $item['NAM_TMN']
                ?? $item['nam_tmn']
                ?? $item['mukim']
                ?? $item['lokasi']
                ?? 'Tidak Diketahui',
            'total' => (int) ($item['total'] ?? $item['jumlah'] ?? $item['count'] ?? 1),
        ];
    })
    ->groupBy('label')
    ->map(function ($items, $label) {
        return [
            'label' => $label,
            'total' => $items->sum('total'),
        ];
    })
    ->sortByDesc('total')
    ->take(6)
    ->values();

$buildPie = function ($items, $labelKey, $colors) {
    $items = collect($items)->values();
    $total = max($items->sum('total'), 1);

    return $items->map(function ($item, $index) use ($labelKey, $colors, $total) {
        $value = (float) ($item['total'] ?? 0);

        return [
            'label' => $item[$labelKey] ?? $item['label'] ?? 'Lain-Lain',
            'total' => $value,
            'percent' => ($value / $total) * 100,
            'color' => $colors[$index % count($colors)],
        ];
    })->values();
};

$lampuPie = $buildPie(
    $lampuData,
    'jns_lampu',
    ['#0F4C81', '#1769AA', '#3B82B8', '#79A9D1', '#B8D3EA']
);

$tanahPie = $buildPie(
    $tanahSummary,
    'label',
    ['#0F766E', '#14B8A6', '#5EEAD4', '#0F4C81', '#3B82B8', '#7DD3FC', '#94A3B8', '#CBD5E1']
);

$papanPie = $buildPie(
    $papanData,
    'label',
    ['#D97706', '#F59E0B', '#FBBF24', '#FDE68A']
);

$parkingPie = $buildPie(
    $parkingData,
    'nam_tmn',
    ['#5B21B6', '#6D28D9', '#7C3AED', '#8B5CF6', '#A78BFA', '#C4B5FD', '#DDD6FE', '#4C1D95', '#9333EA', '#D8B4FE']
);

$hartaChartPayload = [
    'labels' => $hartaByLocation->pluck('label')->values(),
    'data' => $hartaByLocation->pluck('total')->values(),
];

@endphp

<div class="mt-8 facility-analytics-grid">

    <h2 class="text-2xl font-bold text-slate-800 mb-6">
        {{ $chartHeading ?? 'Analitik Fasiliti' }}
    </h2>

    <!-- ROW 1 -->

    <div class="facility-analytics-row">

        <!-- Lampu -->

        <div class="facility-card facility-pie-card facility-chart-lampu">

            <h3 class="analytics-title">
                Lampu Mengikut Jenis
            </h3>

            <div class="facility-pie-layout">

                <div class="facility-pie-chart-wrap">
                    <canvas id="lampuPieChart"></canvas>
                </div>

                <div class="facility-pie-legend">

                    @foreach($lampuPie as $lampu)

                    <div class="facility-pie-legend-row">
                        <span class="facility-pie-swatch" style="background:{{ $lampu['color'] }}"></span>
                        <strong>{{ number_format($lampu['percent'], 0) }}%</strong>
                        <span>{{ $lampu['label'] }}</span>
                        <b>{{ number_format($lampu['total']) }}</b>
                    </div>

                    @endforeach

                </div>

            </div>

        </div>

        <!-- Tanah -->

        <div class="facility-card facility-pie-card facility-chart-tanah">

            <h3 class="analytics-title">
                Tanah Lapang Mengikut Status
            </h3>

            <div class="facility-pie-layout">

                <div class="facility-pie-chart-wrap">
                    <canvas id="tanahPieChart"></canvas>
                </div>

                <div class="facility-pie-legend">

                    @foreach($tanahPie as $tanah)

                    <div class="facility-pie-legend-row">
                        <span class="facility-pie-swatch" style="background:{{ $tanah['color'] }}"></span>
                        <strong>{{ number_format($tanah['percent'], 0) }}%</strong>
                        <span title="{{ $tanah['label'] }}">{{ $tanah['label'] }}</span>
                        <b>{{ number_format($tanah['total']) }}</b>
                    </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

    <!-- ROW 2 -->

    <div class="facility-analytics-row">

        <!-- Papan Tanda -->

        <div class="facility-card facility-pie-card facility-chart-papan">

            <h3 class="analytics-title">
                Papan Tanda Mengikut Jenis
            </h3>

            <div class="facility-pie-layout">

                <div class="facility-pie-chart-wrap">
                    <canvas id="papanPieChart"></canvas>
                </div>

                <div class="facility-pie-legend">

                    @foreach($papanPie as $papan)

                    <div class="facility-pie-legend-row">
                        <span class="facility-pie-swatch" style="background:{{ $papan['color'] }}"></span>
                        <strong>{{ number_format($papan['percent'], 0) }}%</strong>
                        <span>{{ $papan['label'] }}</span>
                        <b>{{ number_format($papan['total']) }}</b>
                    </div>

                    @endforeach

                </div>

            </div>

        </div>

        <!-- Parking -->

        <div class="facility-card facility-pie-card facility-chart-parking">

            <h3 class="analytics-title">
                Parking Mengikut Taman
            </h3>

            <div class="facility-pie-layout">

                <div class="facility-pie-chart-wrap">
                    <canvas id="parkingPieChart"></canvas>
                </div>

                <div class="facility-pie-legend">

                    @foreach($parkingPie as $parking)

                    <div class="facility-pie-legend-row">
                        <span class="facility-pie-swatch" style="background:{{ $parking['color'] }}"></span>
                        <strong>{{ number_format($parking['percent'], 0) }}%</strong>
                        <span title="{{ $parking['label'] }}">{{ $parking['label'] }}</span>
                        <b>{{ number_format($parking['total']) }}</b>
                    </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

    <!-- Harta -->

    <div class="facility-card facility-chart-harta">

        <h3 class="analytics-title mb-6">
            Harta Mengikut Lokasi
        </h3>

        <div class="h-[320px]">

            <canvas id="hartaChart"></canvas>

        </div>

    </div>

</div>

<script>
    window.facilityAnalyticsPieCharts = {
        lampuPieChart: @json($lampuPie),
        tanahPieChart: @json($tanahPie),
        papanPieChart: @json($papanPie),
        parkingPieChart: @json($parkingPie),
    };

    window.facilityHartaChart = @json($hartaChartPayload);
</script>
