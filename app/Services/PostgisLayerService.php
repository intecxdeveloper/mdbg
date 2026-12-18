<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Throwable;

class PostgisLayerService
{
    /**
     * WMS/WFS layer aliases → qualified PostGIS table.
     *
     * @var array<string, string>
     */
    protected array $layers = [
        'padang' => 'facility.tanah_lapang_shp',
        'padang_shp' => 'facility.tanah_lapang_shp',
        'mukim_mdbg' => 'public.Mukim_MDBG',
        'mukim' => 'public.Mukim_MDBG',
        'daerah_mdbg' => 'public.Daerah_MDBG',
        'daerah' => 'public.Daerah_MDBG',
        'gunatanah_zoning_shp' => 'public.gunatanah_zoning_shp',
        'guna_zoning' => 'public.gunatanah_zoning_shp',
        'sungai_mdbg' => 'public.Sungai_MDBG',
        'sungai' => 'public.Sungai_MDBG',
        'gunatanah_semasa' => 'public.gunatanah_semasa_shp',
        'gunatanah_semasa_shp' => 'public.gunatanah_semasa_shp',
        'guna_semasa' => 'public.gunatanah_semasa_shp',
        'lot_ndcdb_mdbg' => 'public.LOT_NDCDB_MDBG',
        'lot_ndcdb' => 'public.LOT_NDCDB_MDBG',
        'lampu_jalan' => 'facility.lampu_jalan_shp',
        'lampu' => 'facility.lampu_jalan_shp',
        'parking' => 'facility.letak_kenderaan_shp',
        'jalan_mdbg' => 'public.Jalan_MDBG',
        'kaw_oper_shp' => 'public.kaw_oper_shp',
        'kawasan_operasi' => 'public.kaw_oper_shp',
        'taman_mdbg' => 'public.Taman_MDBG',
        'taman' => 'public.Taman_MDBG',
        'pt_mula_jrb' => 'marris.pt_mula_jrb_shp',
        'mula_jrb' => 'marris.pt_mula_jrb_shp',
        'pt_mula_plb' => 'marris.pt_mula_plb_shp',
        'mula_plb' => 'marris.pt_mula_plb_shp',
        'pt_akhir_jrb' => 'marris.pt_akhir_jrb_shp',
        'akhir_jrb' => 'marris.pt_akhir_jrb_shp',
        'pt_akhir_plb' => 'marris.pt_akhir_plb_shp',
        'akhir_plb' => 'marris.pt_akhir_plb_shp',
        'pt_arah' => 'marris.pt_arah_shp',
        'papan_arah' => 'marris.pt_arah_shp',
        'pt_nm_jln' => 'marris.pt_nm_jln_shp',
        'papan_jalan' => 'marris.pt_nm_jln_shp',
        'pt_nm_tmn' => 'marris.pt_nm_tmn_shp',
        'papan_taman' => 'marris.pt_nm_tmn_shp',
        'pt_amaran' => 'marris.pt_amaran_shp',
        'papan_amaran' => 'marris.pt_amaran_shp',
        'bonggol' => 'marris.bonggol_shp',
        'penilaian' => 'assessment.penilaian_shp',
        'pelesenan' => 'lesen.pelesenan_shp',
        'harta' => 'facility.harta_shp',
        'tanah_lapang' => 'facility.tanah_lapang_shp',
        'tanah_lapang_shp' => 'facility.tanah_lapang_shp',
        'tanahlapang_mdbg' => 'facility.tanah_lapang_shp',
        'jln_marris_jrb' => 'marris.jrb_shp',
        'jalan_jrb' => 'marris.jrb_shp',
        'jln_marris_plb' => 'marris.plb_shp',
        'jalan_plb' => 'marris.plb_shp',
    ];

    /**
     * @return array<string, mixed>
     */
    public function featureCollection(string $layer, ?string $bbox = null, ?string $cql = null, int $limit = 4000): array
    {
        $table = $this->resolveTable($layer);

        if ($table === null) {
            return ['type' => 'FeatureCollection', 'features' => []];
        }

        // Assessment penilaian alone has ~38k points; keep headroom for full GIS layers.
        $limit = min(max($limit, 1), 40000);
        $geomExpr = 'ST_Transform(t.geom, 4326)';
        $where = ['t.geom IS NOT NULL'];
        $bindings = [];

        if (is_string($bbox) && preg_match('/^-?\d+(\.\d+)?,-?\d+(\.\d+)?,-?\d+(\.\d+)?,-?\d+(\.\d+)?$/', $bbox)) {
            [$minX, $minY, $maxX, $maxY] = array_map('floatval', explode(',', $bbox));
            $where[] = "ST_Intersects({$geomExpr}, ST_MakeEnvelope(?, ?, ?, ?, 4326))";
            array_push($bindings, $minX, $minY, $maxX, $maxY);
        }

        $cqlSql = $this->cqlToSql($cql);
        if ($cqlSql !== null) {
            $where[] = $cqlSql;
        }

        $sql = sprintf(
            "SELECT jsonb_build_object(
                'type', 'FeatureCollection',
                'features', COALESCE(jsonb_agg(feature), '[]'::jsonb)
            ) AS fc
            FROM (
                SELECT jsonb_build_object(
                    'type', 'Feature',
                    'id', t.ctid::text,
                    'geometry', ST_AsGeoJSON(%s)::jsonb,
                    'properties', to_jsonb(t) - 'geom'
                ) AS feature
                FROM %s t
                WHERE %s
                LIMIT %d
            ) q",
            $geomExpr,
            $this->quoteTable($table),
            implode(' AND ', $where),
            $limit
        );

        try {
            $row = DB::selectOne($sql, $bindings);
            $fc = is_string($row->fc ?? null) ? json_decode($row->fc, true) : ($row->fc ?? null);

            return is_array($fc) ? $fc : ['type' => 'FeatureCollection', 'features' => []];
        } catch (Throwable $exception) {
            report($exception);

            return ['type' => 'FeatureCollection', 'features' => []];
        }
    }

    public function featureCount(string $layer): int
    {
        $table = $this->resolveTable($layer);

        if ($table === null) {
            return 0;
        }

        try {
            return (int) DB::selectOne('select count(*) as c from '.$this->quoteTable($table))->c;
        } catch (Throwable $exception) {
            return 0;
        }
    }

    protected function quoteTable(string $qualified): string
    {
        [$schema, $table] = array_pad(explode('.', $qualified, 2), 2, null);
        if ($table === null) {
            return '"'.str_replace('"', '', $schema).'"';
        }

        return $schema.'."'.str_replace('"', '', $table).'"';
    }

    public function resolveTable(string $layer): ?string
    {
        $key = strtolower(trim($layer));
        $key = preg_replace('/^mdbg:/', '', $key) ?? $key;
        $key = str_replace([' ', '-'], '_', $key);

        return $this->layers[$key] ?? null;
    }

    protected function cqlToSql(?string $cql): ?string
    {
        if ($cql === null || trim($cql) === '') {
            return null;
        }

        $cql = trim($cql);

        if (! preg_match('/^[A-Za-z0-9_\'% .\-]+$/u', str_replace(['ILIKE', 'LIKE', 'OR', 'AND', '=', '(', ')'], '', $cql))) {
            return null;
        }

        if (! preg_match('/^[A-Za-z0-9_\'% .\-ILKEORAND=()]+$/u', $cql)) {
            return null;
        }

        return preg_replace_callback('/\b([A-Za-z_][A-Za-z0-9_]*)\b/', function ($match) {
            $word = $match[1];
            if (in_array(strtoupper($word), ['ILIKE', 'LIKE', 'OR', 'AND', 'NOT', 'IS', 'NULL', 'IN'], true)) {
                return $word;
            }

            return 't.'.$word;
        }, $cql);
    }
}
