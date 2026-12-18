<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class AssessmentLotSnapService
{
    public const DATA_PATH = 'database/data/smartassessment/lot-snap-overrides.json';

    private const STATE_PATH = 'smartassessment/lot-snap-state.json';

    private const EDITS_PATH = 'smartassessment/taksiran-point-edits.json';

    /** @var array<string, mixed>|null */
    private ?array $payload = null;

    /**
     * Reported kawasan names → actual Penilaian kwsn_hrt / jln_hrt values.
     *
     * @var array<string, list<string>>
     */
    public const AREA_ALIASES = [
        'TAMAN PINJI PERDANA' => ['TAMAN PINJI PERDANA'],
        'TAMAN KINTA PERMAI' => ['TAMAN KINTA PERMAI'],
        'TAMAN METRO PENGKALAN' => ['METRO PENGKALAN'],
        'TAMAN METRO MAYA' => ['TAMAN METRO MAYA'],
        'TAMAN RAIA INDAH' => ['TAMAN RAIA INDAH'],
        'TAMAN RAIA HARMONI' => ['TAMAN RAIA HARMONI'],
        'TAMAN RAIA GEMILANG' => ['TAMAN RAIA GEMILANG'],
        'TAMAN RAIA DAMAI' => ['TAMAN RAIA DAMAI'],
        'BANDAR TASIK IDAMAN' => ['BANDAR TASIK IDAMAN'],
        'TAMAN YOKE KIM' => ['TAMAN YOKE KIM'],
        'TAMAN KAM SENG' => ['TAMAN KAM SENG'],
        'TAMAN PUSING UTUSAN' => ['TAMAN PUSING UTUSAN'],
        'DATARAN BEMBAN JAYA' => ['DATARAN BEMBAN JAYA'],
        'ANJUNG BEMBAN MAJU' => ['ANJUNG BEMBAN MAJU'],
        'TAMAN BEMBAN SETIA' => ['TAMAN BEMBAN SETIA'],
        'KAMPUNG CHANGKAT, SIPUTEH' => ['KAMPUNG CHANGKAT'],
        'TAMAN SIPUTEH PERMAI' => ['TAMAN SIPUTEH PERMAI'],
        'DESA TRONOH JAYA' => ['DESA TRONOH JAYA'],
        'TAMAN TRONOH BARU' => ['TAMAN TRONOH BARU'],
        'DESA TRONOH' => ['DESA TRONOH'],
        'MEDAN BALI EMAS' => ['MEDAN BALI EMAS'],
        'TAMAN TRONOH AKASIA' => ['TAMAN TRONOH AKASIA'],
        'TAMAN TRONOH PUTRA' => ['TAMAN TRONOH PUTRA'],
        'TAMAN TASEK PUTRA' => ['TAMAN TASEK PUTRA'],
        'TAMAN TRONOH UNIVERSITI' => ['TAMAN TRONOH UNIVERSITI'],
        'TAMAN TRONOH ISKANDAR' => ['TAMAN TRONOH ISKANDAR'],
        'RANCANGAN PERUMAHAN AWAM SIPUTEH II' => ['RANCANGAN PERUMAHAN AWAM SIPUTEH II'],
        'KAMPUNG CHANGKAT' => ['KAMPUNG CHANGKAT'],
        'TAMAN GUNUNG HIJAU, PUSING' => ['TAMAN GUNUNG HIJAU'],
        'TAMAN PUSING UTAMA, PUSING' => ['TAMAN PUSING UTAMA'],
        'TAMAN PUSING DELIMA, PUSING' => ['TAMAN PUSING DELIMA'],
        'TAMAN PUSPA INDAH, PUSING' => ['TAMAN PUSPA INDAH'],
        'BANDAR BARU PUSPA' => ['BANDAR BARU PUSPA'],
        'KAMPUNG BARU PAPAN' => ['KAMPUNG BARU PAPAN'],
        'JALAN BESAR PAPAN, PUSING' => ['jln:JALAN BESAR PAPAN'],
        'TAMAN PUSING PERDANA' => ['TAMAN PUSING PERDANA'],
        'TAMAN BATU GAJAH PERDANA' => ['TAMAN BATU GAJAH PERDANA'],
        'BANDAR SRI PENGKALAN' => ['BANDAR SRI PENGKALAN'],
        'MEDAN LAHAT BARU' => ['MEDAN LAHAT BARU'],
        'TAMAN KINTA PERDANA' => ['TAMAN KINTA PERDANA'],
        'BANDAR PULAI JAYA' => ['BANDAR PULAI JAYA'],
        'TAMAN PULAI JAYA' => ['TAMAN PULAI JAYA'],
        'PUSAT PERNIAGAAN PULAI, KAMPUNG KEPAYANG' => ['PUSAT PERNIAGAAN PULAI'],
        'TAMAN SERI RAIA' => ['TAMAN SERI RAIA'],
    ];

    public function isEnabled(): bool
    {
        $state = $this->state();
        if (array_key_exists('enabled', $state)) {
            return (bool) $state['enabled'];
        }

        return (bool) ($this->payload()['enabled'] ?? false);
    }

    /**
     * @return array{enabled: bool, generated_at?: string, points: array<string, array<string, mixed>>, lots: array<string, mixed>}
     */
    public function payload(): array
    {
        if ($this->payload !== null) {
            return $this->payload;
        }

        foreach ($this->candidatePaths() as $path) {
            if (! is_file($path)) {
                continue;
            }

            $decoded = json_decode((string) file_get_contents($path), true);
            if (is_array($decoded) && isset($decoded['points']) && is_array($decoded['points'])) {
                $this->payload = $decoded;
                $this->payload['enabled'] = $this->isEnabledFromState($decoded);

                return $this->payload;
            }
        }

        $this->payload = ['enabled' => false, 'points' => [], 'lots' => []];

        return $this->payload;
    }

    /**
     * @return array{lat: float, lng: float, lot: string, primary: bool}|null
     */
    public function overrideForAkaun(string $akaun): ?array
    {
        if (! $this->isEnabled()) {
            return null;
        }

        $points = $this->payload()['points'] ?? [];
        foreach ($this->akaunKeys($akaun) as $key) {
            if (isset($points[$key]) && is_array($points[$key])) {
                $row = $points[$key];

                return [
                    'lat' => (float) $row['lat'],
                    'lng' => (float) $row['lng'],
                    'lot' => (string) ($row['lot'] ?? ''),
                    'upi' => (string) ($row['upi'] ?? ''),
                    'primary' => ($row['primary'] ?? true) !== false,
                ];
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    public function applyToItem(array $item): array
    {
        $akaun = trim((string) ($item['no_akaun'] ?? $item['noakaun'] ?? $item['properties']['no_akaun'] ?? ''));
        $override = $this->overrideForAkaun($akaun);
        if ($override !== null) {
            $item['lat'] = $override['lat'];
            $item['lng'] = $override['lng'];
            $item['latitude'] = $override['lat'];
            $item['longitude'] = $override['lng'];
            $item['lot_snap'] = $override;

            if (isset($item['properties']) && is_array($item['properties'])) {
                $item['properties']['lot_snap'] = $override['lot'];
            }
        }

        $manual = $this->manualEditForAkaun($akaun);
        if ($manual !== null) {
            $item['lat'] = $manual['lat'];
            $item['lng'] = $manual['lng'];
            $item['latitude'] = $manual['lat'];
            $item['longitude'] = $manual['lng'];
            unset($item['lot_snap']);
            if (isset($item['properties']) && is_array($item['properties'])) {
                unset($item['properties']['lot_snap']);
            }
        }

        return $item;
    }

    /**
     * @return array<string, array{lat: float, lng: float, updated_at?: string}>
     */
    public function manualEdits(): array
    {
        if (! Storage::disk('local')->exists(self::EDITS_PATH)) {
            return [];
        }

        $decoded = json_decode(Storage::disk('local')->get(self::EDITS_PATH) ?: '', true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @return array{lat: float, lng: float}|null
     */
    public function manualEditForAkaun(string $akaun): ?array
    {
        $edits = $this->manualEdits();
        foreach ($this->akaunKeys($akaun) as $key) {
            if (! isset($edits[$key]) || ! is_array($edits[$key])) {
                continue;
            }

            return [
                'lat' => (float) $edits[$key]['lat'],
                'lng' => (float) $edits[$key]['lng'],
            ];
        }

        return null;
    }

    public function saveManualEdit(string $akaun, float $lat, float $lng): void
    {
        $edits = $this->manualEdits();
        $record = [
            'lat' => $lat,
            'lng' => $lng,
            'updated_at' => now()->toIso8601String(),
        ];

        foreach ($this->akaunKeys($akaun) as $key) {
            $edits[$key] = $record;
        }

        $disk = Storage::disk('local');
        if (! $disk->exists('smartassessment')) {
            $disk->makeDirectory('smartassessment');
        }
        $disk->put(self::EDITS_PATH, json_encode($edits, JSON_UNESCAPED_UNICODE) ?: '{}');
    }

    /**
     * Snap onto NDCDB lot centroids. Keep every akaun; nudge overlaps slightly.
     *
     * @param  list<array<string, mixed>>  $items
     * @return list<array<string, mixed>>
     */
    public function applyAndDedupe(array $items): array
    {
        $kept = [];
        $seenAkaun = [];
        $coordBuckets = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $item = $this->applyToItem($item);
            $akaun = strtoupper(trim((string) ($item['no_akaun'] ?? $item['noakaun'] ?? $item['properties']['no_akaun'] ?? '')));
            $key = $akaun !== ''
                ? 'akaun:'.$akaun
                : sprintf(
                    'xy:%.5f,%.5f',
                    (float) ($item['lat'] ?? $item['latitude'] ?? 0),
                    (float) ($item['lng'] ?? $item['longitude'] ?? $item['long'] ?? 0)
                );

            if (isset($seenAkaun[$key])) {
                continue;
            }
            $seenAkaun[$key] = true;

            $lat = (float) ($item['lat'] ?? $item['latitude'] ?? 0);
            $lng = (float) ($item['lng'] ?? $item['longitude'] ?? $item['long'] ?? 0);
            $bucket = sprintf('%.5f,%.5f', $lat, $lng);
            $index = $coordBuckets[$bucket] ?? 0;
            $coordBuckets[$bucket] = $index + 1;

            if ($index > 0) {
                $offset = $this->overlapOffset($lat, $lng, $index);
                $item['lat'] = $offset['lat'];
                $item['lng'] = $offset['lng'];
                $item['latitude'] = $offset['lat'];
                $item['longitude'] = $offset['lng'];
            }

            $kept[] = $item;
        }

        return array_values($kept);
    }

    /**
     * @return array{lat: float, lng: float}
     */
    private function overlapOffset(float $lat, float $lng, int $index): array
    {
        $angle = (($index - 1) % 8) * (M_PI / 4);
        $ring = (int) floor(($index - 1) / 8);
        $radius = 0.000028 + ($ring * 0.000018);

        return [
            'lat' => $lat + ($radius * sin($angle)),
            'lng' => $lng + ($radius * cos($angle)),
        ];
    }

    public function revert(): void
    {
        $this->writeState(['enabled' => false, 'reverted_at' => now()->toIso8601String()]);
        $this->payload = null;
        Cache::forget('smartassessment.lot_snap.payload');
    }

    public function enable(): void
    {
        $this->writeState(['enabled' => true, 'enabled_at' => now()->toIso8601String()]);
        $this->payload = null;
        Cache::forget('smartassessment.lot_snap.payload');
    }

    /**
     * @return array{points: int, lots: int, moved: int, path: string}
     */
    public function generate(): array
    {
        $wfs = rtrim((string) config('services.mdbg.geoserver_wfs_url'), '/');
        $kwsn = [];
        $streets = [];

        foreach (self::AREA_ALIASES as $aliases) {
            foreach ($aliases as $alias) {
                if (str_starts_with($alias, 'jln:')) {
                    $streets[] = substr($alias, 4);
                    continue;
                }
                $kwsn[] = strtoupper($alias);
            }
        }

        $features = $this->fetchPenilaianInAreas($wfs, array_values(array_unique($kwsn)), $streets);

        $points = [];
        $lots = [];
        $moved = 0;
        $cell = 0.012;
        $buckets = [];

        foreach ($features as $feature) {
            $col = (int) floor(((float) $feature['lng']) / $cell);
            $row = (int) floor(((float) $feature['lat']) / $cell);
            $buckets[$col.':'.$row][] = $feature;
        }

        foreach ($buckets as $areaRows) {
            $ndcdb = $this->collapseDuplicateLots(
                $this->fetchNdcdbInBbox($wfs, $this->bboxOf($areaRows, 0.0015))
            );

            $grouped = [];
            foreach ($areaRows as $row) {
                $center = $this->assignToNdcdbLot(
                    $ndcdb,
                    (float) $row['lat'],
                    (float) $row['lng'],
                    (string) $row['no_lot']
                );
                if ($center === null) {
                    continue;
                }
                $lotKey = (string) ($center['upi'] !== '' ? $center['upi'] : $center['lot']);
                $grouped[$lotKey][] = ['row' => $row, 'center' => $center];
            }

            foreach ($grouped as $entries) {
                usort($entries, function (array $left, array $right) {
                    return strcmp((string) $left['row']['no_akaun'], (string) $right['row']['no_akaun']);
                });

                foreach ($entries as $index => $entry) {
                    $target = $entry['center'];
                    $lat = (float) $target['lat'];
                    $lng = (float) $target['lng'];
                    if ($index > 0) {
                        $offset = $this->overlapOffset($lat, $lng, $index);
                        $lat = $offset['lat'];
                        $lng = $offset['lng'];
                    }

                    $targetKey = (string) ($target['upi'] !== '' ? $target['upi'] : $target['lot']);
                    $lots[$targetKey] = [
                        'lat' => $target['lat'],
                        'lng' => $target['lng'],
                        'lot' => $target['lot'],
                        'upi' => $target['upi'],
                    ];

                    $originalLat = (float) $entry['row']['lat'];
                    $originalLng = (float) $entry['row']['lng'];
                    if (abs($originalLat - $lat) > 0.0000001 || abs($originalLng - $lng) > 0.0000001) {
                        $moved++;
                    }

                    $record = [
                        'lat' => $lat,
                        'lng' => $lng,
                        'original_lat' => $originalLat,
                        'original_lng' => $originalLng,
                        'lot' => $target['lot'],
                        'upi' => $target['upi'],
                        'kwsn_hrt' => $entry['row']['kwsn_hrt'],
                        'primary' => $index === 0,
                    ];

                    foreach ($this->akaunKeys($entry['row']['no_akaun']) as $key) {
                        $points[$key] = $record;
                    }
                }
            }
        }

        $payload = [
            'enabled' => true,
            'generated_at' => now()->toIso8601String(),
            'areas' => array_keys(self::AREA_ALIASES),
            'lots' => $lots,
            'points' => $points,
        ];

        if ($points === []) {
            throw new \RuntimeException('Lot snap generate returned 0 points. Existing override file was left unchanged.');
        }

        $this->writePayload($payload);
        $this->writeState(['enabled' => true, 'generated_at' => $payload['generated_at']]);
        $this->payload = $payload;
        Cache::forget('smartassessment.lot_snap.payload');

        return [
            'points' => count($points),
            'lots' => count($lots),
            'moved' => $moved,
            'path' => $this->committedPath(),
        ];
    }

    /**
     * @return list<string>
     */
    public function candidatePaths(): array
    {
        return array_values(array_filter([
            Storage::disk('local')->path('smartassessment/lot-snap-overrides.json'),
            $this->committedPath(),
        ]));
    }

    public function committedPath(): string
    {
        return base_path(self::DATA_PATH);
    }

    /**
     * @return list<string>
     */
    private function akaunKeys(string $akaun): array
    {
        $akaun = trim($akaun);
        if ($akaun === '') {
            return [];
        }

        $keys = [$akaun, strtoupper($akaun), strtoupper(str_replace(' ', '', $akaun))];
        $head = explode('-', $akaun)[0] ?: $akaun;
        $parts = explode('T', $head);
        $digits = preg_replace('/\D+/', '', $parts[1] ?? $head) ?? '';
        if ($digits !== '') {
            $keys[] = $digits;
        }

        return array_values(array_unique($keys));
    }

    /**
     * @return list<array{no_akaun: string, no_lot: string, lat: float, lng: float, kwsn_hrt: string, jln_hrt: string}>
     */
    private function fetchAllPenilaian(string $wfs): array
    {
        $response = Http::timeout(180)
            ->get($wfs, [
                'service' => 'WFS',
                'version' => '1.1.0',
                'request' => 'GetFeature',
                'typeName' => 'MDBG:Penilaian',
                'outputFormat' => 'application/json',
                'srsName' => 'EPSG:4326',
                'maxFeatures' => 40000,
                'propertyName' => 'no_akaun,no_lot,kwsn_hrt,jln_hrt,lat,long',
            ])
            ->throw()
            ->json();

        return $this->mapPenilaianFeatures((array) ($response['features'] ?? []));
    }

    /**
     * @param  list<string>  $kwsn
     * @param  list<string>  $streets
     * @return list<array{no_akaun: string, no_lot: string, lat: float, lng: float, kwsn_hrt: string}>
     */
    private function fetchPenilaianInAreas(string $wfs, array $kwsn, array $streets): array
    {
        $quoted = array_map(fn ($name) => "'".str_replace("'", "''", $name)."'", $kwsn);
        $filters = [];
        if ($quoted !== []) {
            $filters[] = 'strToUpperCase(kwsn_hrt) IN ('.implode(',', $quoted).')';
        }
        foreach ($streets as $street) {
            $filters[] = "strToUpperCase(jln_hrt) = '".str_replace("'", "''", strtoupper($street))."'";
        }

        $response = Http::timeout(120)
            ->get($wfs, [
                'service' => 'WFS',
                'version' => '1.1.0',
                'request' => 'GetFeature',
                'typeName' => 'MDBG:Penilaian',
                'outputFormat' => 'application/json',
                'srsName' => 'EPSG:4326',
                'maxFeatures' => 40000,
                'propertyName' => 'no_akaun,no_lot,kwsn_hrt,jln_hrt,lat,long',
                'CQL_FILTER' => implode(' OR ', $filters),
            ])
            ->throw()
            ->json();

        return $this->mapPenilaianFeatures((array) ($response['features'] ?? []));
    }

    /**
     * @param  list<mixed>  $features
     * @return list<array{no_akaun: string, no_lot: string, lat: float, lng: float, kwsn_hrt: string, jln_hrt: string}>
     */
    private function mapPenilaianFeatures(array $features): array
    {
        $rows = [];
        foreach ($features as $feature) {
            if (! is_array($feature)) {
                continue;
            }
            $properties = $feature['properties'] ?? [];
            $akaun = trim((string) ($properties['no_akaun'] ?? ''));
            $lat = (float) ($properties['lat'] ?? 0);
            $lng = (float) ($properties['long'] ?? 0);
            if ($akaun === '' || $lat === 0.0 || $lng === 0.0) {
                $coords = $feature['geometry']['coordinates'] ?? null;
                if (is_array($coords)) {
                    $lng = (float) ($coords[0] ?? $lng);
                    $lat = (float) ($coords[1] ?? $lat);
                }
            }
            if ($akaun === '' || $lat === 0.0 || $lng === 0.0) {
                continue;
            }

            $rows[] = [
                'no_akaun' => $akaun,
                'no_lot' => (string) ($properties['no_lot'] ?? ''),
                'lat' => $lat,
                'lng' => $lng,
                'kwsn_hrt' => (string) ($properties['kwsn_hrt'] ?? ''),
                'jln_hrt' => (string) ($properties['jln_hrt'] ?? ''),
            ];
        }

        return $rows;
    }

    /**
     * @param  list<array{lat: float, lng: float}>  $rows
     * @return array{minLng: float, minLat: float, maxLng: float, maxLat: float}|null
     */
    private function bboxOf(array $rows, float $pad): ?array
    {
        if ($rows === []) {
            return null;
        }

        $minLng = $minLat = 180.0;
        $maxLng = $maxLat = -180.0;
        foreach ($rows as $row) {
            $minLng = min($minLng, (float) $row['lng']);
            $maxLng = max($maxLng, (float) $row['lng']);
            $minLat = min($minLat, (float) $row['lat']);
            $maxLat = max($maxLat, (float) $row['lat']);
        }

        return [
            'minLng' => $minLng - $pad,
            'minLat' => $minLat - $pad,
            'maxLng' => $maxLng + $pad,
            'maxLat' => $maxLat + $pad,
        ];
    }

    /**
     * @param  array{minLng: float, minLat: float, maxLng: float, maxLat: float}|null  $bbox
     * @return list<array{lat: float, lng: float, lot: string, upi: string, minLng: float, minLat: float, maxLng: float, maxLat: float, geometry: array<string, mixed>}>
     */
    private function fetchNdcdbInBbox(string $wfs, ?array $bbox): array
    {
        if ($bbox === null) {
            return [];
        }

        $cql = sprintf(
            "BBOX(geom,%F,%F,%F,%F,'EPSG:4326')",
            $bbox['minLng'],
            $bbox['minLat'],
            $bbox['maxLng'],
            $bbox['maxLat']
        );

        $lots = [];
        $startIndex = 0;
        $pageSize = 5000;

        do {
            $response = Http::timeout(180)
                ->get($wfs, [
                    'service' => 'WFS',
                    'version' => '1.1.0',
                    'request' => 'GetFeature',
                    'typeName' => 'MDBG:LOT_NDCDB_MDBG',
                    'outputFormat' => 'application/json',
                    'srsName' => 'EPSG:4326',
                    'maxFeatures' => $pageSize,
                    'startIndex' => $startIndex,
                    'CQL_FILTER' => $cql,
                ])
                ->throw()
                ->json();

            $page = 0;
            foreach ((array) ($response['features'] ?? []) as $feature) {
                if (! is_array($feature) || ! is_array($feature['geometry'] ?? null)) {
                    continue;
                }
                $center = $this->pointOnSurface($feature['geometry']);
                $extent = $this->geometryExtent($feature['geometry']);
                if ($center === null || $extent === null) {
                    continue;
                }
                $page++;
                $lots[] = [
                    'lat' => $center['lat'],
                    'lng' => $center['lng'],
                    'lot' => $this->normalizeLot((string) ($feature['properties']['LOT'] ?? '')),
                    'upi' => (string) ($feature['properties']['UPI'] ?? ''),
                    'area' => $this->geometryArea($feature['geometry']),
                    'minLng' => $extent['minLng'],
                    'minLat' => $extent['minLat'],
                    'maxLng' => $extent['maxLng'],
                    'maxLat' => $extent['maxLat'],
                    'geometry' => $feature['geometry'],
                ];
            }

            $startIndex += $page;
            $returned = count((array) ($response['features'] ?? []));
        } while ($returned >= $pageSize && $startIndex < 40000);

        return $lots;
    }

    /**
     * @param  list<array{lat: float, lng: float, lot: string, upi: string, minLng: float, minLat: float, maxLng: float, maxLat: float, geometry: array<string, mixed>}>  $lots
     * @return array{lat: float, lng: float, lot: string, upi: string}|null
     */
    private function assignToNdcdbLot(array $lots, float $lat, float $lng, string $noLot): ?array
    {
        $containing = [];
        foreach ($lots as $lot) {
            if ($lng < $lot['minLng'] || $lng > $lot['maxLng'] || $lat < $lot['minLat'] || $lat > $lot['maxLat']) {
                continue;
            }
            if ($this->pointInGeometry($lng, $lat, $lot['geometry'])) {
                $containing[] = $lot;
            }
        }

        if ($containing !== []) {
            usort($containing, function (array $left, array $right) {
                $areaLeft = (float) ($left['area'] ?? 1);
                $areaRight = (float) ($right['area'] ?? 1);
                if ($areaLeft === $areaRight) {
                    return strcmp((string) ($left['upi'] ?? ''), (string) ($right['upi'] ?? ''));
                }

                return $areaLeft <=> $areaRight;
            });

            return $containing[0];
        }

        $wantedLot = $this->normalizeLot($noLot);
        $best = null;
        $bestDistance = 1e9;
        foreach ($lots as $lot) {
            $distance = $this->distanceToGeometry($lng, $lat, $lot['geometry']);
            if ($wantedLot !== '' && $lot['lot'] === $wantedLot) {
                $distance *= 0.5;
            }
            if ($distance < $bestDistance) {
                $best = $lot;
                $bestDistance = $distance;
            }
        }

        // ~30m — only pull a point that sits just outside the polygon, not the next house.
        return ($best !== null && $bestDistance <= 0.00028) ? $best : null;
    }

    /**
     * Drop stacked NDCDB records that occupy the same visual parcel.
     *
     * @param  list<array<string, mixed>>  $lots
     * @return list<array<string, mixed>>
     */
    private function collapseDuplicateLots(array $lots): array
    {
        $count = count($lots);
        if ($count < 2) {
            return $lots;
        }

        $skip = [];
        for ($index = 0; $index < $count; $index++) {
            if (isset($skip[$index])) {
                continue;
            }
            for ($other = $index + 1; $other < $count; $other++) {
                if (isset($skip[$other])) {
                    continue;
                }
                $left = $lots[$index];
                $right = $lots[$other];
                if ($right['maxLng'] < $left['minLng'] || $right['minLng'] > $left['maxLng']
                    || $right['maxLat'] < $left['minLat'] || $right['minLat'] > $left['maxLat']) {
                    continue;
                }

                $leftInRight = $this->pointInGeometry($left['lng'], $left['lat'], $right['geometry']);
                $rightInLeft = $this->pointInGeometry($right['lng'], $right['lat'], $left['geometry']);
                if (! $leftInRight || ! $rightInLeft) {
                    continue;
                }

                $leftArea = (float) ($left['area'] ?? 1);
                $rightArea = (float) ($right['area'] ?? 1);
                if ($leftArea <= $rightArea) {
                    $skip[$other] = true;
                } else {
                    $skip[$index] = true;
                    break;
                }
            }
        }

        $kept = [];
        foreach ($lots as $index => $lot) {
            if (! isset($skip[$index])) {
                $kept[] = $lot;
            }
        }

        return $kept;
    }

    /**
     * @param  array<string, mixed>  $geometry
     * @return array{minLng: float, minLat: float, maxLng: float, maxLat: float}|null
     */
    private function geometryExtent(array $geometry): ?array
    {
        $coords = [];
        $type = (string) ($geometry['type'] ?? '');
        if ($type === 'Polygon') {
            $coords = (array) (($geometry['coordinates'][0] ?? []));
        } elseif ($type === 'MultiPolygon') {
            foreach ((array) ($geometry['coordinates'] ?? []) as $polygon) {
                foreach ((array) ($polygon[0] ?? []) as $point) {
                    $coords[] = $point;
                }
            }
        }

        if ($coords === []) {
            return null;
        }

        $minLng = $minLat = 180.0;
        $maxLng = $maxLat = -180.0;
        foreach ($coords as $point) {
            if (! is_array($point) || ! isset($point[0], $point[1])) {
                continue;
            }
            $minLng = min($minLng, (float) $point[0]);
            $maxLng = max($maxLng, (float) $point[0]);
            $minLat = min($minLat, (float) $point[1]);
            $maxLat = max($maxLat, (float) $point[1]);
        }

        return [
            'minLng' => $minLng,
            'minLat' => $minLat,
            'maxLng' => $maxLng,
            'maxLat' => $maxLat,
        ];
    }

    /**
     * @param  list<string>  $lots
     * @return array<string, list<array{lat: float, lng: float, upi: string, geometry: array<string, mixed>}>>
     */
    private function fetchLotCandidates(string $wfs, array $lots): array
    {
        $candidates = [];

        foreach (array_chunk($lots, 40) as $chunk) {
            $quoted = array_map(fn ($lot) => "'".str_replace("'", "''", $lot)."'", $chunk);
            $response = Http::timeout(90)
                ->get($wfs, [
                    'service' => 'WFS',
                    'version' => '1.1.0',
                    'request' => 'GetFeature',
                    'typeName' => 'MDBG:LOT_NDCDB_MDBG',
                    'outputFormat' => 'application/json',
                    'srsName' => 'EPSG:4326',
                    'maxFeatures' => 400,
                    'CQL_FILTER' => 'LOT IN ('.implode(',', $quoted).')',
                ])
                ->throw()
                ->json();

            foreach ((array) ($response['features'] ?? []) as $feature) {
                if (! is_array($feature)) {
                    continue;
                }
                $lot = $this->normalizeLot((string) (($feature['properties']['LOT'] ?? '')));
                $center = $this->geometryCentroid($feature['geometry'] ?? null);
                if ($lot === '' || $center === null || ! is_array($feature['geometry'] ?? null)) {
                    continue;
                }
                $candidates[$lot][] = [
                    'lat' => $center['lat'],
                    'lng' => $center['lng'],
                    'upi' => (string) ($feature['properties']['UPI'] ?? ''),
                    'geometry' => $feature['geometry'],
                ];
            }
        }

        return $candidates;
    }

    /**
     * Prefer the NDCDB polygon that contains the original point; otherwise the nearest
     * same-LOT polygon within ~800m. LOT numbers repeat across mukim.
     *
     * @param  list<array{lat: float, lng: float, upi: string, geometry: array<string, mixed>}>  $candidates
     * @return array{lat: float, lng: float, upi: string}|null
     */
    private function pickNearestLot(array $candidates, float $lat, float $lng): ?array
    {
        if ($candidates === []) {
            return null;
        }

        foreach ($candidates as $candidate) {
            if ($this->pointInGeometry($lng, $lat, $candidate['geometry'])) {
                return $candidate;
            }
        }

        $best = null;
        $bestDistance = 1e9;
        foreach ($candidates as $candidate) {
            $distance = hypot($candidate['lat'] - $lat, $candidate['lng'] - $lng);
            if ($distance < $bestDistance) {
                $best = $candidate;
                $bestDistance = $distance;
            }
        }

        // ~800m — do not jump to a same-number lot in another mukim.
        if ($best === null || $bestDistance > 0.008) {
            return null;
        }

        return $best;
    }

    /**
     * @param  array<string, mixed>  $geometry
     */
    private function pointInGeometry(float $lng, float $lat, array $geometry): bool
    {
        $type = (string) ($geometry['type'] ?? '');

        if ($type === 'Polygon') {
            return $this->pointInPolygonCoordinates($lng, $lat, (array) ($geometry['coordinates'] ?? []));
        }

        if ($type === 'MultiPolygon') {
            foreach ((array) ($geometry['coordinates'] ?? []) as $polygon) {
                if ($this->pointInPolygonCoordinates($lng, $lat, (array) $polygon)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @param  list<mixed>  $rings
     */
    private function pointInPolygonCoordinates(float $lng, float $lat, array $rings): bool
    {
        if ($rings === [] || ! $this->pointInRing($lng, $lat, (array) $rings[0])) {
            return false;
        }

        for ($index = 1, $count = count($rings); $index < $count; $index++) {
            if ($this->pointInRing($lng, $lat, (array) $rings[$index])) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param  list<mixed>  $ring
     */
    private function pointInRing(float $lng, float $lat, array $ring): bool
    {
        $inside = false;
        $count = count($ring);
        if ($count < 3) {
            return false;
        }

        for ($index = 0, $previous = $count - 1; $index < $count; $previous = $index++) {
            $xi = (float) ($ring[$index][0] ?? 0);
            $yi = (float) ($ring[$index][1] ?? 0);
            $xj = (float) ($ring[$previous][0] ?? 0);
            $yj = (float) ($ring[$previous][1] ?? 0);
            $intersects = (($yi > $lat) !== ($yj > $lat))
                && ($lng < (($xj - $xi) * ($lat - $yi) / (($yj - $yi) ?: 1e-12)) + $xi);

            if ($intersects) {
                $inside = ! $inside;
            }
        }

        return $inside;
    }

    /**
     * @param  mixed  $geometry
     * @return array{lat: float, lng: float}|null
     */
    private function geometryCentroid(mixed $geometry): ?array
    {
        return $this->pointOnSurface($geometry);
    }

    /**
     * Lot-center that stays inside the NDCDB polygon (centroid, or an interior fallback).
     *
     * @param  mixed  $geometry
     * @return array{lat: float, lng: float}|null
     */
    private function pointOnSurface(mixed $geometry): ?array
    {
        if (! is_array($geometry)) {
            return null;
        }

        $extent = $this->geometryExtent($geometry);
        if ($extent !== null) {
            $bboxCenter = [
                'lng' => ($extent['minLng'] + $extent['maxLng']) / 2,
                'lat' => ($extent['minLat'] + $extent['maxLat']) / 2,
            ];
            if ($this->pointInGeometry($bboxCenter['lng'], $bboxCenter['lat'], $geometry)) {
                return $bboxCenter;
            }
        }

        $rings = $this->outerRings($geometry);
        $best = null;
        $bestCount = 0;
        foreach ($rings as $ring) {
            $center = $this->ringCentroid($ring);
            if ($center === null) {
                continue;
            }
            if (count($ring) >= $bestCount) {
                $best = $center;
                $bestCount = count($ring);
            }
        }

        if ($best !== null && $this->pointInGeometry($best['lng'], $best['lat'], $geometry)) {
            return $best;
        }

        foreach ($rings as $ring) {
            $interior = $this->interiorPointFromRing($ring);
            if ($interior !== null && $this->pointInGeometry($interior['lng'], $interior['lat'], $geometry)) {
                return $interior;
            }
        }

        return $best;
    }

    /**
     * @param  array<string, mixed>  $geometry
     * @return list<list<mixed>>
     */
    private function outerRings(array $geometry): array
    {
        $type = (string) ($geometry['type'] ?? '');
        if ($type === 'Polygon') {
            return [(array) (($geometry['coordinates'][0] ?? []))];
        }

        $rings = [];
        if ($type === 'MultiPolygon') {
            foreach ((array) ($geometry['coordinates'] ?? []) as $polygon) {
                $rings[] = (array) ($polygon[0] ?? []);
            }
        }

        return $rings;
    }

    /**
     * @param  array<string, mixed>  $geometry
     */
    private function geometryArea(array $geometry): float
    {
        $best = 0.0;
        foreach ($this->outerRings($geometry) as $ring) {
            $best = max($best, abs($this->ringSignedArea($ring)));
        }

        return $best;
    }

    /**
     * @param  list<mixed>  $ring
     */
    private function ringSignedArea(array $ring): float
    {
        $points = [];
        foreach ($ring as $point) {
            if (is_array($point) && isset($point[0], $point[1])) {
                $points[] = [(float) $point[0], (float) $point[1]];
            }
        }

        $count = count($points);
        if ($count < 3) {
            return 0.0;
        }

        $area = 0.0;
        for ($index = 0, $previous = $count - 1; $index < $count; $previous = $index++) {
            $area += ($points[$previous][0] * $points[$index][1]) - ($points[$index][0] * $points[$previous][1]);
        }

        return $area / 2;
    }

    /**
     * @param  array<string, mixed>  $geometry
     */
    private function distanceToGeometry(float $lng, float $lat, array $geometry): float
    {
        if ($this->pointInGeometry($lng, $lat, $geometry)) {
            return 0.0;
        }

        $min = 1e9;
        foreach ($this->outerRings($geometry) as $ring) {
            $points = [];
            foreach ($ring as $point) {
                if (is_array($point) && isset($point[0], $point[1])) {
                    $points[] = [(float) $point[0], (float) $point[1]];
                }
            }
            $count = count($points);
            if ($count < 2) {
                continue;
            }
            for ($index = 0; $index < $count; $index++) {
                $next = ($index + 1) % $count;
                $min = min($min, $this->pointToSegmentDistance($lng, $lat, $points[$index], $points[$next]));
            }
        }

        return $min;
    }

    /**
     * @param  array{0: float, 1: float}  $start
     * @param  array{0: float, 1: float}  $end
     */
    private function pointToSegmentDistance(float $lng, float $lat, array $start, array $end): float
    {
        $dx = $end[0] - $start[0];
        $dy = $end[1] - $start[1];
        $length = ($dx * $dx) + ($dy * $dy);
        if ($length <= 1e-18) {
            return hypot($lng - $start[0], $lat - $start[1]);
        }

        $t = (($lng - $start[0]) * $dx + ($lat - $start[1]) * $dy) / $length;
        $t = max(0.0, min(1.0, $t));

        return hypot($lng - ($start[0] + $t * $dx), $lat - ($start[1] + $t * $dy));
    }

    /**
     * @param  list<mixed>  $ring
     * @return array{lat: float, lng: float}|null
     */
    private function interiorPointFromRing(array $ring): ?array
    {
        $points = [];
        foreach ($ring as $point) {
            if (! is_array($point) || ! isset($point[0], $point[1])) {
                continue;
            }
            $points[] = [(float) $point[0], (float) $point[1]];
        }

        $count = count($points);
        if ($count < 3) {
            return null;
        }

        $sx = 0.0;
        $sy = 0.0;
        foreach ($points as $point) {
            $sx += $point[0];
            $sy += $point[1];
        }
        $avg = ['lng' => $sx / $count, 'lat' => $sy / $count];

        $midpoints = [];
        for ($index = 0; $index < $count; $index++) {
            $next = ($index + 1) % $count;
            $midpoints[] = [
                ($points[$index][0] + $points[$next][0]) / 2,
                ($points[$index][1] + $points[$next][1]) / 2,
            ];
        }

        foreach ([$avg, $this->ringCentroid($ring)] as $candidate) {
            if ($candidate === null) {
                continue;
            }
            foreach ($midpoints as $edge) {
                $probe = [
                    'lng' => ($candidate['lng'] + $edge[0]) / 2,
                    'lat' => ($candidate['lat'] + $edge[1]) / 2,
                ];
                if ($this->pointInRing($probe['lng'], $probe['lat'], $points)) {
                    return $probe;
                }
            }
        }

        return $avg;
    }

    /**
     * @param  list<mixed>  $ring
     * @return array{lat: float, lng: float}|null
     */
    private function ringCentroid(array $ring): ?array
    {
        $points = [];
        foreach ($ring as $point) {
            if (! is_array($point) || ! isset($point[0], $point[1])) {
                continue;
            }
            $points[] = [(float) $point[0], (float) $point[1]];
        }

        $count = count($points);
        if ($count < 3) {
            return null;
        }

        $area = 0.0;
        $cx = 0.0;
        $cy = 0.0;
        for ($index = 0, $previous = $count - 1; $index < $count; $previous = $index++) {
            $x0 = $points[$previous][0];
            $y0 = $points[$previous][1];
            $x1 = $points[$index][0];
            $y1 = $points[$index][1];
            $cross = ($x0 * $y1) - ($x1 * $y0);
            $area += $cross;
            $cx += ($x0 + $x1) * $cross;
            $cy += ($y0 + $y1) * $cross;
        }

        $area *= 0.5;
        if (abs($area) < 1e-12) {
            $sx = 0.0;
            $sy = 0.0;
            foreach ($points as $point) {
                $sx += $point[0];
                $sy += $point[1];
            }

            return ['lng' => $sx / $count, 'lat' => $sy / $count];
        }

        return [
            'lng' => $cx / (6 * $area),
            'lat' => $cy / (6 * $area),
        ];
    }

    private function normalizeLot(string $lot): string
    {
        $lot = strtoupper(trim($lot));
        if ($lot === '' || in_array($lot, ['-', 'NULL', 'N/A', 'NONE'], true)) {
            return '';
        }

        $digits = preg_replace('/\D+/', '', $lot) ?? '';

        return $digits !== '' ? $digits : $lot;
    }

    /**
     * @return array<string, mixed>
     */
    private function state(): array
    {
        if (! Storage::disk('local')->exists(self::STATE_PATH)) {
            return [];
        }

        $decoded = json_decode(Storage::disk('local')->get(self::STATE_PATH) ?: '', true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param  array<string, mixed>  $decoded
     */
    private function isEnabledFromState(array $decoded): bool
    {
        $state = $this->state();
        if (array_key_exists('enabled', $state)) {
            return (bool) $state['enabled'];
        }

        return (bool) ($decoded['enabled'] ?? true);
    }

    /**
     * @param  array<string, mixed>  $state
     */
    private function writeState(array $state): void
    {
        $disk = Storage::disk('local');
        if (! $disk->exists('smartassessment')) {
            $disk->makeDirectory('smartassessment');
        }
        $disk->put(self::STATE_PATH, json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function writePayload(array $payload): void
    {
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE);
        $disk = Storage::disk('local');
        if (! $disk->exists('smartassessment')) {
            $disk->makeDirectory('smartassessment');
        }
        $disk->put('smartassessment/lot-snap-overrides.json', $json ?: '{}');

        $committedDir = dirname($this->committedPath());
        if (! is_dir($committedDir)) {
            mkdir($committedDir, 0775, true);
        }
        file_put_contents($this->committedPath(), $json ?: '{}');
    }
}
