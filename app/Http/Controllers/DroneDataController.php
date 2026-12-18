<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as LaravelResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class DroneDataController extends Controller
{
    private const WMS_LAYERS = [
        'jalan_mdbg' => 'MDBG:Jalan_MDBG',
        'sungai' => 'MDBG:Sungai_MDBG',
        'daerah' => 'MDBG:Daerah_MDBG',
        'mukim' => 'MDBG:Mukim_MDBG',
        'kawasan_operasi' => 'MDBG:kaw_oper_shp',
        'taman' => 'MDBG:Taman_MDBG',
        'guna_semasa' => 'MDBG:Gunatanah_Semasa',
        'guna_zoning' => 'MDBG:gunatanah_zoning_shp',
        'lot_ndcdb' => 'MDBG:LOT_NDCDB_MDBG',
    ];

    public function page()
    {
        return view('dronedata-module.dashboard', [
            'initialDroneData' => $this->fallbackDashboardData(),
            'googleMapsApiKey' => (string) config('services.google.maps_api_key', ''),
        ]);
    }

    public function dashboard(): JsonResponse
    {
        try {
            $administration = Cache::remember(
                'dronedata.dashboard.administration.v1',
                now()->addMinutes(15),
                function () {
                    $response = Http::timeout(30)
                        ->get((string) config('services.mdbg.geoserver_wfs_url'), [
                            'service' => 'WFS',
                            'version' => '1.1.0',
                            'request' => 'GetFeature',
                            'typeName' => 'MDBG:Mukim_MDBG',
                            'outputFormat' => 'application/json',
                            'srsName' => 'EPSG:4326',
                            'propertyName' => 'MUKIM,LUAS_HA',
                        ])
                        ->throw();

                    return [
                        'district' => [
                            'name' => 'Kinta',
                            'area_ha' => 112805,
                        ],
                        'mdbg' => [
                            'name' => 'Kawasan Pentadbiran MDBG',
                            'area_ha' => 66119,
                        ],
                        'mukim' => $this->administrationMukim($response->json('features', [])),
                        'population' => 144988,
                        'source' => 'Unjuran RT MDBG 2025',
                    ];
                }
            );

            return response()->json([
                'administration' => $administration,
                'updated_at' => now()->toIso8601String(),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'administration' => $this->fallbackDashboardData()['administration'],
                'offline' => true,
                'updated_at' => now()->toIso8601String(),
            ]);
        }
    }

    /**
     * Google Aerial View API proxy.
     * Docs: https://developers.google.com/maps/documentation/aerial-view
     */
    public function aerialView(Request $request): JsonResponse
    {
        $lat = (float) $request->query('lat');
        $lng = (float) $request->query('lng');
        $apiKey = trim((string) config('services.google.maps_api_key', ''));

        abort_unless($apiKey !== '', 503, 'Google Maps API key is not configured.');
        abort_unless(
            $lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180,
            422,
            'Invalid coordinates.'
        );

        abort_unless(
            $this->isWithinKawasanOperasi($lat, $lng),
            422,
            'Lokasi di luar sempadan Kawasan Operasi MDBG.'
        );

        try {
            $geocode = $this->reverseGeocode($lat, $lng, $apiKey);
            $address = (string) ($geocode['address'] ?? '');
            $mukimHint = $geocode['mukim'] ?? null;

            if ($address === '') {
                $address = sprintf('%.6f, %.6f', $lat, $lng);
            }

            $lookup = $this->lookupAerialVideo($apiKey, $address);
            $state = strtoupper((string) ($lookup['state'] ?? ''));
            $videoId = (string) data_get($lookup, 'metadata.videoId', data_get($lookup, 'videoId', ''));

            // Request generation when Google has no video yet (hours). Skip when no 3D imagery.
            if (($lookup['not_found'] ?? false) === true && ($lookup['no_imagery'] ?? false) !== true) {
                $render = $this->renderAerialVideo($apiKey, $address);
                $state = strtoupper((string) ($render['state'] ?? 'PROCESSING'));
                $videoId = (string) data_get($render, 'metadata.videoId', data_get($render, 'videoId', $videoId));

                if (strtoupper((string) ($render['error'] ?? '')) !== '' && ($render['state'] ?? '') === 'UNAVAILABLE') {
                    $state = 'UNSUPPORTED';
                }

                $lookup = array_merge($lookup, $render, [
                    'requested_render' => ($state !== 'UNSUPPORTED'),
                ]);
            }

            if (($lookup['no_imagery'] ?? false) === true) {
                $state = 'NO_IMAGERY';
            }

            $landscapeUri = (string) (
                data_get($lookup, 'uris.MP4_MEDIUM.landscapeUri')
                ?: data_get($lookup, 'uris.MP4_HIGH.landscapeUri')
                ?: data_get($lookup, 'uris.MP4_LOW.landscapeUri')
                ?: ''
            );
            $portraitUri = (string) (
                data_get($lookup, 'uris.MP4_MEDIUM.portraitUri')
                ?: data_get($lookup, 'uris.MP4_HIGH.portraitUri')
                ?: data_get($lookup, 'uris.MP4_LOW.portraitUri')
                ?: ''
            );
            $thumbnailUri = (string) (
                data_get($lookup, 'uris.IMAGE.landscapeUri')
                ?: data_get($lookup, 'uris.IMAGE.portraitUri')
                ?: ''
            );

            return response()->json([
                'lat' => $lat,
                'lng' => $lng,
                'address' => $address,
                'mukim' => $mukimHint,
                'state' => $state !== '' ? $state : (($landscapeUri !== '') ? 'ACTIVE' : 'UNAVAILABLE'),
                'videoId' => $videoId !== '' ? $videoId : null,
                'video' => [
                    'landscape' => $landscapeUri !== '' ? $landscapeUri : null,
                    'portrait' => $portraitUri !== '' ? $portraitUri : null,
                    'thumbnail' => $thumbnailUri !== '' ? $thumbnailUri : null,
                ],
                'message' => $this->aerialStatusMessage(
                    $state,
                    $landscapeUri !== '',
                    (bool) ($lookup['requested_render'] ?? false)
                ),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'lat' => $lat,
                'lng' => $lng,
                'address' => sprintf('%.6f, %.6f', $lat, $lng),
                'state' => 'ERROR',
                'video' => ['landscape' => null, 'portrait' => null, 'thumbnail' => null],
                'message' => 'Aerial View tidak dapat dimuatkan buat masa ini. Paparan satelit interaktif masih tersedia.',
            ], 200);
        }
    }

    public function kawasanOperasiBoundary(): JsonResponse
    {
        try {
            $geojson = Cache::remember(
                'dronedata.kawasan_operasi.boundary.v1',
                now()->addHours(6),
                function () {
                    $response = Http::timeout(45)
                        ->get((string) config('services.mdbg.geoserver_wfs_url'), [
                            'service' => 'WFS',
                            'version' => '1.1.0',
                            'request' => 'GetFeature',
                            'typeName' => 'MDBG:kaw_oper_shp',
                            'outputFormat' => 'application/json',
                            'srsName' => 'EPSG:4326',
                        ])
                        ->throw();

                    return $response->json();
                }
            );

            return response()->json($geojson ?? ['type' => 'FeatureCollection', 'features' => []]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(['type' => 'FeatureCollection', 'features' => []], 502);
        }
    }

    private function isWithinKawasanOperasi(float $lat, float $lng): bool
    {
        try {
            $geojson = Cache::remember(
                'dronedata.kawasan_operasi.boundary.v1',
                now()->addHours(6),
                function () {
                    $response = Http::timeout(45)
                        ->get((string) config('services.mdbg.geoserver_wfs_url'), [
                            'service' => 'WFS',
                            'version' => '1.1.0',
                            'request' => 'GetFeature',
                            'typeName' => 'MDBG:kaw_oper_shp',
                            'outputFormat' => 'application/json',
                            'srsName' => 'EPSG:4326',
                        ])
                        ->throw();

                    return $response->json();
                }
            );

            foreach ((array) data_get($geojson, 'features', []) as $feature) {
                $geometry = $feature['geometry'] ?? null;
                if (is_array($geometry) && $this->pointInGeometry($lng, $lat, $geometry)) {
                    return true;
                }
            }
        } catch (Throwable $exception) {
            report($exception);
        }

        return false;
    }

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

    private function pointInPolygonCoordinates(float $lng, float $lat, array $rings): bool
    {
        if ($rings === []) {
            return false;
        }

        if (! $this->pointInRing($lng, $lat, (array) $rings[0])) {
            return false;
        }

        for ($index = 1, $count = count($rings); $index < $count; $index++) {
            if ($this->pointInRing($lng, $lat, (array) $rings[$index])) {
                return false;
            }
        }

        return true;
    }

    private function pointInRing(float $lng, float $lat, array $ring): bool
    {
        $inside = false;
        $count = count($ring);

        if ($count < 3) {
            return false;
        }

        for ($index = 0, $previous = $count - 1; $index < $count; $previous = $index++) {
            $xi = (float) $ring[$index][0];
            $yi = (float) $ring[$index][1];
            $xj = (float) $ring[$previous][0];
            $yj = (float) $ring[$previous][1];

            $intersects = (($yi > $lat) !== ($yj > $lat))
                && ($lng < (($xj - $xi) * ($lat - $yi) / (($yj - $yi) ?: 1e-12)) + $xi);

            if ($intersects) {
                $inside = ! $inside;
            }
        }

        return $inside;
    }

    private function reverseGeocode(float $lat, float $lng, string $apiKey): array
    {
        try {
            $google = Http::timeout(20)
                ->get('https://maps.googleapis.com/maps/api/geocode/json', [
                    'latlng' => $lat.','.$lng,
                    'key' => $apiKey,
                    'language' => 'ms',
                ]);

            if ($google->successful() && ($google->json('status') === 'OK')) {
                return [
                    'address' => (string) data_get($google->json(), 'results.0.formatted_address', ''),
                    'mukim' => $this->extractMukimHint((array) data_get($google->json(), 'results.0.address_components', [])),
                    'provider' => 'google',
                ];
            }
        } catch (Throwable $exception) {
            report($exception);
        }

        try {
            $osm = Http::timeout(20)
                ->withHeaders([
                    'User-Agent' => 'MDBGIS-Pro/1.0 (drone-aerial-view)',
                    'Accept-Language' => 'ms,en',
                ])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $lat,
                    'lon' => $lng,
                    'zoom' => 16,
                    'addressdetails' => 1,
                ]);

            if ($osm->successful()) {
                $payload = $osm->json();
                $parts = (array) ($payload['address'] ?? []);
                $mukim = $parts['suburb']
                    ?? $parts['village']
                    ?? $parts['town']
                    ?? $parts['city_district']
                    ?? $parts['county']
                    ?? null;

                return [
                    'address' => (string) ($payload['display_name'] ?? ''),
                    'mukim' => $mukim ? (string) $mukim : null,
                    'provider' => 'nominatim',
                ];
            }
        } catch (Throwable $exception) {
            report($exception);
        }

        return [
            'address' => sprintf('%.6f, %.6f', $lat, $lng),
            'mukim' => null,
            'provider' => 'coordinates',
        ];
    }

    private function lookupAerialVideo(string $apiKey, string $address): array
    {
        $response = Http::timeout(30)->get('https://aerialview.googleapis.com/v1/videos:lookupVideo', [
            'key' => $apiKey,
            'address' => $address,
        ]);

        if ($response->status() === 404) {
            $error = (string) ($response->json('error.message') ?? 'Video not found.');
            $noImagery = str_contains(strtolower($error), 'no 3d imagery');

            return [
                'not_found' => ! $noImagery,
                'no_imagery' => $noImagery,
                'state' => $noImagery ? 'NO_IMAGERY' : 'NOT_FOUND',
                'error' => $error,
            ];
        }

        if (! $response->successful()) {
            return [
                'not_found' => false,
                'state' => 'ERROR',
                'error' => $response->json('error.message') ?? 'Aerial View lookup failed.',
            ];
        }

        return array_merge($response->json() ?? [], ['not_found' => false]);
    }

    private function renderAerialVideo(string $apiKey, string $address): array
    {
        $response = Http::timeout(30)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post('https://aerialview.googleapis.com/v1/videos:renderVideo?key='.urlencode($apiKey), [
                'address' => $address,
            ]);

        if (! $response->successful()) {
            return [
                'state' => 'UNAVAILABLE',
                'error' => $response->json('error.message') ?? 'Unable to request aerial render.',
            ];
        }

        return $response->json() ?? ['state' => 'PROCESSING'];
    }

    private function aerialStatusMessage(string $state, bool $hasVideo, bool $requestedRender): string
    {
        if ($hasVideo || $state === 'ACTIVE') {
            return 'Aerial View Google tersedia untuk lokasi ini.';
        }

        if ($state === 'NO_IMAGERY' || $state === 'UNSUPPORTED') {
            return 'Tiada imej 3D / Aerial View Google untuk lokasi ini. Gunakan paparan satelit interaktif untuk zum dan pan.';
        }

        if ($state === 'PROCESSING' || $requestedRender) {
            return 'Video Aerial View sedang dijana oleh Google (boleh mengambil masa). Paparan satelit interaktif tersedia sekarang.';
        }

        return 'Tiada video Aerial View untuk lokasi ini buat masa ini. Gunakan paparan satelit interaktif untuk zum dan pan.';
    }

    private function extractMukimHint(array $components): ?string
    {
        foreach ($components as $component) {
            $types = $component['types'] ?? [];
            if (in_array('administrative_area_level_3', $types, true)
                || in_array('sublocality', $types, true)
                || in_array('neighborhood', $types, true)) {
                return (string) ($component['long_name'] ?? null);
            }
        }

        return null;
    }

    private function fallbackDashboardData(): array
    {
        return [
            'administration' => [
                'district' => ['name' => 'Kinta', 'area_ha' => 112805],
                'mdbg' => ['name' => 'Kawasan Pentadbiran MDBG', 'area_ha' => 66119],
                'mukim' => [
                    ['name' => 'SUNGAI RAIA', 'area_ha' => 31618.7],
                    ['name' => 'SUNGAI TERAP', 'area_ha' => 10067],
                    ['name' => 'ULU KINTA', 'area_ha' => 63656.7],
                    ['name' => 'TEJA', 'area_ha' => 25160.9],
                    ['name' => 'TANJUNG TUALANG', 'area_ha' => 14262],
                    ['name' => 'BELANJA', 'area_ha' => 11269.2],
                ],
                'population' => 144988,
                'source' => 'Unjuran RT MDBG 2025',
            ],
        ];
    }

    public function wms(Request $request): LaravelResponse
    {
        $aliases = array_values(array_filter(explode(',', (string) $request->query('layers'))));
        abort_if($aliases === [], 400);

        $layers = [];

        foreach ($aliases as $alias) {
            abort_unless(array_key_exists($alias, self::WMS_LAYERS), 404);
            $layers[] = self::WMS_LAYERS[$alias];
        }

        $query = $request->query();
        $query['service'] = 'WMS';
        $query['layers'] = implode(',', $layers);

        if (($query['render'] ?? null) === 'outline' && count($aliases) === 1) {
            $query['sld_body'] = $this->outlineSld($layers[0], $aliases[0]);
        }

        unset($query['render']);

        try {
            $response = Http::timeout(45)
                ->get((string) config('services.mdbg.geoserver_wms_url'), $query)
                ->throw();

            return response($response->body(), 200, [
                'Content-Type' => $response->header('Content-Type') ?: 'image/png',
                'Cache-Control' => 'public, max-age=900',
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response('', 502, ['Content-Type' => 'image/png']);
        }
    }

    private function outlineSld(string $layer, string $alias): string
    {
        $color = match ($alias) {
            'daerah' => '#ef4444',
            'mukim' => '#7c3aed',
            'kawasan_operasi' => '#dc2626',
            'taman' => '#16a34a',
            'lot_ndcdb' => '#64748b',
            default => '#334155',
        };

        $width = $alias === 'kawasan_operasi' ? '2.6' : '1.8';

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<sld:StyledLayerDescriptor version="1.0.0"
    xmlns:sld="http://www.opengis.net/sld"
    xmlns:ogc="http://www.opengis.net/ogc">
    <sld:NamedLayer>
        <sld:Name>{$layer}</sld:Name>
        <sld:UserStyle>
            <sld:FeatureTypeStyle>
                <sld:Rule>
                    <sld:PolygonSymbolizer>
                        <sld:Fill>
                            <sld:CssParameter name="fill">#ffffff</sld:CssParameter>
                            <sld:CssParameter name="fill-opacity">0</sld:CssParameter>
                        </sld:Fill>
                        <sld:Stroke>
                            <sld:CssParameter name="stroke">{$color}</sld:CssParameter>
                            <sld:CssParameter name="stroke-width">{$width}</sld:CssParameter>
                            <sld:CssParameter name="stroke-opacity">0.95</sld:CssParameter>
                        </sld:Stroke>
                    </sld:PolygonSymbolizer>
                </sld:Rule>
            </sld:FeatureTypeStyle>
        </sld:UserStyle>
    </sld:NamedLayer>
</sld:StyledLayerDescriptor>
XML;
    }

    private function administrationMukim(array $features): array
    {
        $displayedMukim = [
            'SUNGAI RAIA',
            'SUNGAI TERAP',
            'ULU KINTA',
            'TEJA',
            'TANJUNG TUALANG',
            'BELANJA',
        ];
        $areas = [];

        foreach ($features as $feature) {
            $properties = $feature['properties'] ?? [];
            $name = strtoupper(trim((string) ($properties['MUKIM'] ?? '')));

            if (in_array($name, $displayedMukim, true)) {
                $areas[$name] = (float) ($properties['LUAS_HA'] ?? 0);
            }
        }

        return array_map(
            fn (string $name) => [
                'name' => $name,
                'area_ha' => $areas[$name] ?? 0,
            ],
            $displayedMukim
        );
    }
}
