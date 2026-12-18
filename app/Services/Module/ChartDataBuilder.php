<?php

namespace App\Services\Module;

class ChartDataBuilder
{
    public static function lampuFromFacility(array $facilityDashboard): array
    {
        $items = collect($facilityDashboard['jenis_lampu'] ?? [])
            ->map(fn (array $row) => [
                'label' => $row['jns_lampu'] === null ? 'null' : (string) $row['jns_lampu'],
                'total' => (int) ($row['total'] ?? 0),
            ])
            ->filter(fn (array $row) => $row['total'] > 0)
            ->values()
            ->all();

        return [
            'labels' => array_column($items, 'label'),
            'values' => array_column($items, 'total'),
        ];
    }

    public static function parkingFromFacility(array $facilityDashboard): array
    {
        $grouped = collect($facilityDashboard['parking'] ?? [])
            ->mapWithKeys(fn (array $row) => [
                $row['nam_tmn'] ?? 'Tidak Dinyatakan' => (int) ($row['total'] ?? 0),
            ])
            ->sortDesc()
            ->take(10);

        return [
            'labels' => $grouped->keys()->values()->all(),
            'values' => $grouped->values()->all(),
        ];
    }

    public static function papanTandaPie(array $marrisDashboard): array
    {
        $items = collect([
            ['label' => 'Jalan', 'total' => (int) ($marrisDashboard['jln_amount'] ?? 0)],
            ['label' => 'Amaran', 'total' => (int) ($marrisDashboard['amaran_amount'] ?? 0)],
            ['label' => 'Arah', 'total' => (int) ($marrisDashboard['arah_amount'] ?? 0)],
            ['label' => 'Taman', 'total' => (int) ($marrisDashboard['taman_amount'] ?? 0)],
        ])
            ->filter(fn (array $row) => $row['total'] > 0)
            ->sortByDesc('total')
            ->values()
            ->all();

        return [
            'labels' => array_column($items, 'label'),
            'values' => array_column($items, 'total'),
        ];
    }

    public static function papanTandaFromMarris(array $marrisDashboard): array
    {
        return [
            ['label' => 'Amaran', 'total' => (int) ($marrisDashboard['amaran_amount'] ?? 0)],
            ['label' => 'Arah', 'total' => (int) ($marrisDashboard['arah_amount'] ?? 0)],
            ['label' => 'Jalan', 'total' => (int) ($marrisDashboard['jln_amount'] ?? 0)],
            ['label' => 'Taman', 'total' => (int) ($marrisDashboard['taman_amount'] ?? 0)],
        ];
    }

    public static function marrisRoads(array $marrisRoads): array
    {
        return [
            'labels' => ['JRB', 'PLB'],
            'values' => [
                (int) ($marrisRoads['JRB'] ?? 0),
                (int) ($marrisRoads['PLB'] ?? 0),
            ],
        ];
    }

    public static function tanahLapang(array $facilityDashboard): array
    {
        $items = collect($facilityDashboard['jenis_tanah'] ?? [])
            ->map(fn (array $row) => [
                'label' => $row['sts_warta'] === null ? 'null' : (string) $row['sts_warta'],
                'total' => (int) ($row['total'] ?? 0),
            ])
            ->filter(fn (array $row) => $row['total'] > 0)
            ->values()
            ->all();

        if ($items === []) {
            return [
                'labels' => ['Tanah Lapang'],
                'values' => [(int) ($facilityDashboard['tanah_lapang'] ?? 0)],
            ];
        }

        return [
            'labels' => array_column($items, 'label'),
            'values' => array_column($items, 'total'),
        ];
    }

    public static function hartaByLokasi(array $facilityDashboard): array
    {
        $items = collect($facilityDashboard['Harta'] ?? [])
            ->map(fn (array $row) => [
                'label' => $row['mukim']
                    ?? $row['nam_tmn']
                    ?? $row['lokasi']
                    ?? $row['jenis_harta']
                    ?? $row['kategori']
                    ?? 'Tidak Dinyatakan',
                'total' => (int) ($row['total'] ?? $row['jumlah'] ?? 0),
            ])
            ->filter(fn (array $row) => $row['total'] > 0)
            ->sortByDesc('total')
            ->take(10)
            ->values()
            ->all();

        return [
            'labels' => array_column($items, 'label'),
            'values' => array_column($items, 'total'),
        ];
    }

    public static function tanahAlih(array $facilityDashboard): array
    {
        $items = collect($facilityDashboard['Harta'] ?? [])
            ->map(fn (array $row) => [
                'label' => $row['jenis_harta'] ?? $row['kategori'] ?? 'Harta',
                'total' => (int) ($row['total'] ?? $row['jumlah'] ?? 0),
            ])
            ->filter(fn (array $row) => $row['total'] > 0)
            ->take(10)
            ->values()
            ->all();

        return [
            'labels' => array_column($items, 'label'),
            'values' => array_column($items, 'total'),
        ];
    }

    public static function categoryChart(array $payload, string $key, string $field): array
    {
        $grouped = collect($payload[$key] ?? [])
            ->groupBy(fn (array $row) => $row[$field] ?? 'Tidak Dinyatakan')
            ->map->count()
            ->sortDesc()
            ->take(10);

        return [
            'labels' => $grouped->keys()->values()->all(),
            'values' => $grouped->values()->all(),
        ];
    }

    public static function mukimChart(array $payload, string $key, string $field): array
    {
        $grouped = collect($payload[$key] ?? [])
            ->groupBy(fn (array $row) => $row[$field] ?? $row['dae_hrt'] ?? $row['dae_syrkt'] ?? 'Tidak Dinyatakan')
            ->map->count()
            ->sortDesc()
            ->take(10);

        return [
            'labels' => $grouped->keys()->values()->all(),
            'values' => $grouped->values()->all(),
        ];
    }

    public static function statusChart(array $rows): array
    {
        $labels = [
            'B' => 'Bil',
            'R' => 'Resit',
            'J' => 'Jurnal',
            'T' => 'Tertunggak',
        ];

        $mapped = collect($rows)->mapWithKeys(fn (array $row) => [
            $row['status'] ?? '' => (int) ($row['total'] ?? 0),
        ]);

        return [
            'labels' => array_values($labels),
            'values' => collect($labels)->map(fn ($label, $key) => (int) ($mapped[$key] ?? 0))->values()->all(),
        ];
    }

    public static function simpleList(array $items, string $labelKey, string $valueKey): array
    {
        return [
            'labels' => collect($items)->pluck($labelKey)->all(),
            'values' => collect($items)->map(fn ($row) => (float) ($row[$valueKey] ?? 0))->all(),
        ];
    }

    public static function extractMarkers(
        array $payload,
        string $key,
        int $limit,
        string $latKey = 'lat',
        string $lngKey = 'long',
    ): array {
        return self::extractMarkersFromRows($payload[$key] ?? [], $limit, $latKey, $lngKey);
    }

    public static function extractMarkersFromRows(
        array $rows,
        int $limit,
        string $latKey = 'lat',
        string $lngKey = 'long',
    ): array {
        return collect($rows)
            ->map(function (array $row) use ($latKey, $lngKey) {
                $lat = $row[$latKey] ?? $row['latitude'] ?? $row['lat'] ?? null;
                $lng = $row[$lngKey] ?? $row['longitude'] ?? $row['long'] ?? null;

                if (empty($lat) || empty($lng)) {
                    return null;
                }

                return ['lat' => (float) $lat, 'lng' => (float) $lng];
            })
            ->filter()
            ->take($limit)
            ->values()
            ->all();
    }
}
