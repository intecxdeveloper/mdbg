<?php

namespace App\Http\Controllers;

use App\Services\PostgisLayerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GisController extends Controller
{
    public function __construct(
        protected PostgisLayerService $layers,
    ) {}

    public function geojson(Request $request): JsonResponse
    {
        $layers = (string) $request->query('layers', $request->query('layer', ''));
        $bbox = $request->query('bbox');
        $cql = $request->query('cql', $request->query('cql_filter', $request->query('CQL_FILTER')));
        $limit = (int) $request->query('limit', 4000);

        $names = array_values(array_filter(array_map('trim', explode(',', $layers))));

        if ($names === []) {
            return response()->json(['type' => 'FeatureCollection', 'features' => []]);
        }

        if (count($names) === 1) {
            return response()->json($this->layers->featureCollection(
                $names[0],
                is_string($bbox) ? $bbox : null,
                is_string($cql) ? $cql : null,
                $limit
            ));
        }

        $features = [];
        foreach ($names as $name) {
            $collection = $this->layers->featureCollection(
                $name,
                is_string($bbox) ? $bbox : null,
                is_string($cql) ? $cql : null,
                $limit
            );
            foreach ($collection['features'] ?? [] as $feature) {
                $features[] = $feature;
            }
        }

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }

    public function wfs(Request $request): JsonResponse
    {
        $typeName = (string) $request->query('typeName', $request->query('typeNames', $request->query('layers', '')));
        $bbox = $request->query('bbox');
        $cql = $request->query('cql_filter', $request->query('CQL_FILTER'));
        $maxFeatures = (int) $request->query('maxFeatures', $request->query('count', 4000));

        $bboxValue = is_string($bbox) ? $this->normalizeBbox($bbox) : null;

        return response()->json($this->layers->featureCollection(
            $typeName,
            $bboxValue,
            is_string($cql) ? $cql : null,
            $maxFeatures
        ));
    }

    protected function normalizeBbox(string $bbox): ?string
    {
        $parts = array_values(array_filter(array_map('trim', explode(',', $bbox)), fn ($part) => $part !== ''));

        if (count($parts) < 4) {
            return null;
        }

        return implode(',', array_slice($parts, 0, 4));
    }
}
