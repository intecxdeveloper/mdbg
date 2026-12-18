<?php

namespace App\Services;

use App\Support\MapAssets;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class SmartAssessmentService
{
    private string $apiUrl;

    private string $epbtUrl;

    private string $geoserverWmsUrl;

    private string $geoserverWfsUrl;

    private string $imageUrl;

    private string $iconUrl;

    public function __construct()
    {
        $this->apiUrl = rtrim((string) config('services.mdbg.api_url', 'http://175.139.242.50/web-serviceMDBG/public/api'), '/');
        $this->epbtUrl = rtrim((string) config('services.mdbg.epbt_url', 'http://175.139.242.50/epbtMDBG'), '/');
        $this->geoserverWmsUrl = (string) config('services.mdbg.geoserver_wms_url', 'http://175.139.242.50/geoserver/MDBG/wms');
        $this->geoserverWfsUrl = (string) config('services.mdbg.geoserver_wfs_url', 'http://175.139.242.50/geoserver/MDBG/ows');
        $this->imageUrl = rtrim((string) config('services.mdbg.image_url', 'http://175.139.242.50/smartx_mdbg_img'), '/');
        $this->iconUrl = rtrim((string) config('services.mdbg.local_image_url', 'http://175.139.242.50/mdbg_icon'), '/');
    }

    public function config(): array
    {
        return array_merge([
            'apiUrl' => $this->apiUrl,
            'epbtURL' => $this->epbtUrl,
            'geoserverURL' => $this->geoserverWmsUrl,
            'geoserverWfsURL' => $this->geoserverWfsUrl,
            'imageURL' => $this->imageUrl,
            'iconURL' => $this->iconUrl,
        ], MapAssets::config());
    }

    /** Angular: GET epbt/get_status_bayaran_taksiran.php → {status:B|R|J|T, amount} */
    public function getStatusBayaranTaksiran(): array
    {
        return $this->getEpbtJson('/get_status_bayaran_taksiran.php');
    }

    /** Angular GIS markers: get_status_bayaran_taksiran_gis.json */
    public function getStatusBayaranTaksiranGis(): array
    {
        $items = $this->rawStatusBayaranTaksiranGis();
        $index = $this->tunggakanIndex();

        return array_values(array_map(function ($item) use ($index) {
            if (! is_array($item)) {
                return $item;
            }

            $akaun = trim((string) ($item['no_akaun'] ?? $item['noakaun'] ?? ''));
            $cached = $akaun !== '' ? $this->tunggakanLookup($index, $akaun) : null;

            if (is_array($cached) && ($cached['ok'] ?? false) === true) {
                if (! array_key_exists('jumlah_tunggakan', $item) || $item['jumlah_tunggakan'] === '' || $item['jumlah_tunggakan'] === null) {
                    $item['jumlah_tunggakan'] = $cached['jumlah_tunggakan'] ?? null;
                }
                if (empty($item['status_bayaran']) && ! empty($cached['status_bayaran'])) {
                    $item['status_bayaran'] = $cached['status_bayaran'];
                }
            }

            if (empty($item['status_bayaran']) && isset($item['status'])) {
                $item['status_bayaran'] = $item['status'];
            }

            $item['status_layers'] = $this->assessmentGisStatusCodes($item);

            return $item;
        }, $items));
    }

    /**
     * One GIS status per point.
     * Tertunggak: Jumlah Tunggakan (RM) > 1.
     * Resit: Jumlah Tunggakan (RM) < 0.
     * Otherwise Status Bayaran (B/R/J/T) so every akaun with a known status still gets a circle
     * (including small positive tunggakan that used to hide Resit).
     *
     * @return list<string>
     */
    public function assessmentGisStatusCodes(array $item): array
    {
        $amount = $this->parseTunggakanAmount(
            $item['jumlah_tunggakan'] ?? $item['jumlah_tunggakn'] ?? $item['tunggakan'] ?? null
        );

        if ($amount !== null && $amount > 1) {
            return ['T'];
        }

        if ($amount !== null && $amount < 0) {
            return ['R'];
        }

        $status = strtoupper(trim((string) (
            $item['status_bayaran'] ?? $item['status'] ?? ''
        )));

        return in_array($status, ['B', 'R', 'J', 'T'], true) ? [$status] : [];
    }

    public function classifyAssessmentGisStatus(array $item): ?string
    {
        $codes = $this->assessmentGisStatusCodes($item);

        return $codes[0] ?? null;
    }

    public function parseTunggakanAmount(mixed $value): ?float
    {
        if ($value === null) {
            return null;
        }

        $text = trim((string) $value);
        if ($text === '' || $text === '-' || strcasecmp($text, 'null') === 0 || strcasecmp($text, 'n/a') === 0) {
            return null;
        }

        $numeric = preg_replace('/[^0-9.\-]/', '', str_replace(',', '', $text));
        if ($numeric === '' || $numeric === '-' || $numeric === '.') {
            return null;
        }

        if (! is_numeric($numeric)) {
            return null;
        }

        return (float) $numeric;
    }

    /**
     * Fetch ePBT penilaian details for GIS akaun that are not yet in the tunggakan index.
     * Failed HTTP lookups are NOT stored, so they can be retried.
     * Stub rows from the old 24h cache (ok missing / jumlah empty) are retried.
     *
     * @return array{indexed: int, remaining: int, total: int, path: string, gis: int}
     */
    public function indexTunggakanChunk(int $limit = 250, bool $force = false): array
    {
        $items = $this->rawStatusBayaranTaksiranGis();
        $index = $this->tunggakanIndex();
        $pending = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $akaun = trim((string) ($item['no_akaun'] ?? $item['noakaun'] ?? ''));
            if ($akaun === '') {
                continue;
            }

            if (! $force && $this->hasResolvedTunggakan($index, $akaun)) {
                continue;
            }

            $pending[] = $akaun;
            if (count($pending) >= $limit) {
                break;
            }
        }

        $path = Storage::disk('local')->path($this->tunggakanIndexPath());

        if ($items === []) {
            return [
                'indexed' => $this->resolvedTunggakanCount($index),
                'remaining' => -1,
                'total' => 0,
                'path' => $path,
                'gis' => 0,
            ];
        }

        if ($pending === []) {
            return [
                'indexed' => $this->resolvedTunggakanCount($index),
                'remaining' => 0,
                'total' => count($items),
                'path' => $path,
                'gis' => count($items),
            ];
        }

        $fetched = [];

        foreach (array_chunk($pending, 20) as $chunk) {
            $responses = Http::pool(function ($pool) use ($chunk) {
                foreach ($chunk as $akaun) {
                    $pool->as($akaun)
                        ->connectTimeout(8)
                        ->timeout(20)
                        ->acceptJson()
                        ->get($this->epbtUrl.'/get_penilaian_epbt.php', [
                            'noakaun' => $akaun,
                        ]);
                }
            });

            foreach ($chunk as $akaun) {
                $response = $responses[$akaun] ?? null;
                if (! $response instanceof \Illuminate\Http\Client\Response || ! $response->successful()) {
                    continue;
                }

                $payload = $response->json() ?? [];
                $detail = is_array($payload) ? ($payload[0] ?? null) : null;
                if (! is_array($detail)) {
                    continue;
                }

                $fetched[$akaun] = [
                    'akaun' => $akaun,
                    'jumlah_tunggakan' => $detail['jumlah_tunggakan'] ?? null,
                    'status_bayaran' => $detail['status_bayaran'] ?? null,
                    'ok' => true,
                ];
            }
        }

        $index = $this->mutateTunggakanIndex(function (array $current) use ($fetched) {
            foreach ($fetched as $akaun => $row) {
                foreach ($this->akaunIndexKeys((string) $akaun) as $key) {
                    $current[$key] = $row;
                }
            }

            return $current;
        });

        return [
            'indexed' => $this->resolvedTunggakanCount($index),
            'remaining' => $this->unresolvedTunggakanCount($items, $index),
            'total' => count($items),
            'path' => $path,
            'gis' => count($items),
        ];
    }

    /**
     * @return array{path: string, indexed: int, tunggakan_gt1: int, exists: bool}
     */
    public function tunggakanIndexFileStats(): array
    {
        $index = $this->tunggakanIndex();
        $gt1 = 0;
        $seen = [];

        foreach ($index as $key => $row) {
            if (! is_array($row) || ($row['ok'] ?? false) !== true) {
                continue;
            }

            $id = (string) ($row['akaun'] ?? $key);
            if (isset($seen[$id])) {
                continue;
            }
            $seen[$id] = true;

            $amount = $this->parseTunggakanAmount($row['jumlah_tunggakan'] ?? null);
            if ($amount !== null && $amount > 1) {
                $gt1++;
            }
        }

        $path = Storage::disk('local')->path($this->tunggakanIndexPath());

        return [
            'path' => $path,
            'exists' => is_file($path),
            'indexed' => $this->resolvedTunggakanCount($index),
            'tunggakan_gt1' => $gt1,
        ];
    }

    /**
     * @return array{path: string, indexed: int, total: int, tunggakan_gt1: int, exists: bool}
     */
    public function tunggakanIndexStats(): array
    {
        $stats = $this->tunggakanIndexFileStats();
        $stats['total'] = count($this->rawStatusBayaranTaksiranGis());

        return $stats;
    }

    /**
     * @return array<string, array{jumlah_tunggakan: mixed, status_bayaran: mixed}>
     */
    public function tunggakanIndex(): array
    {
        $path = $this->tunggakanIndexPath();

        if (Storage::disk('local')->exists($path)) {
            $decoded = json_decode(Storage::disk('local')->get($path) ?: '', true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        $legacy = Cache::get($this->tunggakanCacheKey(), []);
        if (is_array($legacy) && $legacy !== []) {
            $this->writeTunggakanIndex($legacy);

            return $legacy;
        }

        return [];
    }

    public function fetchPenilaianEpbt(string $akaun): ?array
    {
        $cacheKey = 'smartassessment.epbt.detail.'.md5(strtoupper(preg_replace('/\s+/', '', $akaun) ?? $akaun));
        $cached = Cache::get($cacheKey);
        if (is_array($cached) && $cached !== []) {
            return $cached;
        }

        foreach ($this->penilaianAkaunCandidates($akaun) as $candidate) {
            $detail = $this->requestPenilaianEpbt($candidate);
            if (! is_array($detail) || ! $this->isValidPenilaianDetail($detail)) {
                continue;
            }

            $nama = trim((string) ($detail['nama_pemilik'] ?? ''));
            if ($nama !== '' && ! in_array(mb_strtolower($nama), ['null', '-', 'n/a', 'none'], true)) {
                try {
                    $this->rememberPemilikName((string) ($detail['no_akaun'] ?? $akaun), $nama);
                    $this->rememberPemilikName($akaun, $nama);
                } catch (\Throwable $exception) {
                    // Cache write must never hide a successful ePBT record.
                }
            }

            try {
                Cache::put($cacheKey, $detail, now()->addMinutes(30));
            } catch (\Throwable $exception) {
                // ignore
            }

            return $detail;
        }

        return null;
    }

    /**
     * Batch ePBT pemilik lookup for assessment list rows.
     *
     * @param  list<string>  $akaunList
     * @return array<string, array{nama_pemilik:string,alamat_harta:string}>
     */
    public function fetchPenilaianEpbtMany(array $akaunList, int $limit = 20): array
    {
        $results = [];
        $seen = [];

        foreach ($akaunList as $akaun) {
            if (count($results) >= $limit) {
                break;
            }

            $akaun = trim((string) $akaun);
            if ($akaun === '') {
                continue;
            }

            $key = strtoupper(preg_replace('/\s+/', '', $akaun) ?? $akaun);
            if ($key === '' || isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;

            $cached = $this->lookupPemilikName($akaun);
            if ($cached !== '') {
                $results[$akaun] = [
                    'nama_pemilik' => $cached,
                    'alamat_harta' => '',
                ];

                continue;
            }

            $detail = $this->fetchPenilaianEpbt($akaun);
            $nama = trim((string) ($detail['nama_pemilik'] ?? ''));
            if ($nama === '' || in_array(mb_strtolower($nama), ['null', '-', 'n/a', 'none'], true)) {
                continue;
            }

            $results[$akaun] = [
                'nama_pemilik' => $nama,
                'alamat_harta' => trim((string) ($detail['alamat_harta'] ?? '')),
            ];
        }

        return $results;
    }

    public function lookupPemilikName(string $akaun): string
    {
        $index = Cache::get('smartassessment.pemilik_index.v1', []);
        if (! is_array($index) || $index === []) {
            return '';
        }

        foreach ($this->akaunIndexKeys($akaun) as $key) {
            $nama = trim((string) ($index[$key] ?? ''));
            if ($nama !== '' && ! in_array(mb_strtolower($nama), ['null', '-', 'n/a', 'none'], true)) {
                return $nama;
            }
        }

        return '';
    }

    /**
     * @return array<string, string>
     */
    public function pemilikIndex(): array
    {
        $index = Cache::get('smartassessment.pemilik_index.v1', []);

        return is_array($index) ? $index : [];
    }

    /**
     * @return list<string>
     */
    private function penilaianAkaunCandidates(string $akaun): array
    {
        $akaun = trim($akaun);
        if ($akaun === '') {
            return [];
        }

        $parsed = $this->parsePenilaianAkaun($akaun);
        $noLeadingZero = ltrim($parsed, '0');
        if ($noLeadingZero === '') {
            $noLeadingZero = $parsed;
        }

        $head = explode('-', $akaun)[0] ?: $akaun;

        return array_values(array_unique(array_filter([
            $akaun,
            $head,
            $parsed,
            $noLeadingZero,
        ], fn ($value) => $value !== '')));
    }

    /**
     * Live ePBT lookup only. Do not write the tunggakan index here — a large
     * prod index plus flock() was hiding successful records behind "Tiada Rekod".
     */
    private function requestPenilaianEpbt(string $akaun): ?array
    {
        try {
            $response = Http::connectTimeout(10)
                ->timeout(25)
                ->acceptJson()
                ->get($this->epbtUrl.'/get_penilaian_epbt.php', [
                    'noakaun' => $akaun,
                ]);

            if (! $response->successful()) {
                return null;
            }

            return $this->extractPenilaianDetail($this->decodeEpbtPayload($response));
        } catch (\Throwable $exception) {
            return null;
        }
    }

    /**
     * @return array<string, mixed>|list<mixed>
     */
    private function decodeEpbtPayload(\Illuminate\Http\Client\Response $response): array
    {
        $json = $response->json();
        if (is_array($json)) {
            return $json;
        }

        $body = preg_replace('/^\xEF\xBB\xBF/', '', trim($response->body())) ?? '';
        $decoded = json_decode($body, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param  mixed  $payload
     * @return array<string, mixed>|null
     */
    private function extractPenilaianDetail(mixed $payload): ?array
    {
        if (! is_array($payload) || $payload === []) {
            return null;
        }

        if (array_is_list($payload)) {
            foreach ($payload as $row) {
                if (is_array($row) && $this->isValidPenilaianDetail($row)) {
                    return $row;
                }
            }

            return null;
        }

        foreach (['data', 'items', 'result'] as $key) {
            if (isset($payload[$key])) {
                $nested = $this->extractPenilaianDetail($payload[$key]);
                if (is_array($nested)) {
                    return $nested;
                }
            }
        }

        return $this->isValidPenilaianDetail($payload) ? $payload : null;
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private function isValidPenilaianDetail(array $row): bool
    {
        $message = strtolower(trim((string) ($row['MESSAGE'] ?? $row['message'] ?? '')));
        if ($message !== '' && str_contains($message, 'tiada rekod')) {
            return false;
        }

        $status = strtoupper(trim((string) ($row['STATUS'] ?? $row['status'] ?? '')));
        if (in_array($status, ['0', 'N', 'NO', 'FALSE'], true)) {
            // Some ePBT "not found" payloads only set STATUS/MESSAGE.
            if (! isset($row['no_akaun']) && ! isset($row['nama_pemilik']) && ! isset($row['jumlah_tunggakan'])) {
                return false;
            }
        }

        return isset($row['no_akaun'])
            || isset($row['nama_pemilik'])
            || isset($row['jumlah_tunggakan'])
            || isset($row['alamat_harta'])
            || isset($row['cukai_taksiran1']);
    }

    /**
     * @param  array<string, mixed>  $index
     */
    private function tunggakanLookup(array $index, string $akaun): ?array
    {
        foreach ($this->akaunIndexKeys($akaun) as $key) {
            if (isset($index[$key]) && is_array($index[$key])) {
                return $index[$key];
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    private function akaunIndexKeys(string $akaun): array
    {
        $akaun = trim($akaun);
        $keys = [$akaun];
        $upper = strtoupper($akaun);
        if ($upper !== $akaun) {
            $keys[] = $upper;
        }

        $digits = preg_replace('/\D+/', '', $akaun) ?? '';
        if ($digits !== '' && $digits !== $akaun && $digits !== $upper) {
            $keys[] = $digits;
        }

        return array_values(array_unique($keys));
    }

    /**
     * @param  array<string, mixed>  $index
     */
    private function hasResolvedTunggakan(array $index, string $akaun): bool
    {
        $row = $this->tunggakanLookup($index, $akaun);
        if (! is_array($row)) {
            return false;
        }

        // Legacy stubs ({jumlah:null} without ok) must be retried.
        return ($row['ok'] ?? false) === true;
    }

    /**
     * @param  array<string, mixed>  $index
     */
    private function resolvedTunggakanCount(array $index): int
    {
        $seen = [];
        foreach ($index as $key => $row) {
            if (! is_array($row) || ($row['ok'] ?? false) !== true) {
                continue;
            }

            $seen[(string) ($row['akaun'] ?? $key)] = true;
        }

        return count($seen);
    }

    /**
     * @param  list<mixed>  $items
     * @param  array<string, mixed>  $index
     */
    private function unresolvedTunggakanCount(array $items, array $index): int
    {
        $count = 0;
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $akaun = trim((string) ($item['no_akaun'] ?? $item['noakaun'] ?? ''));
            if ($akaun === '' || $this->hasResolvedTunggakan($index, $akaun)) {
                continue;
            }

            $count++;
        }

        return $count;
    }

    /**
     * @param  callable(array<string, mixed>): array<string, mixed>  $callback
     * @return array<string, mixed>
     */
    private function mutateTunggakanIndex(callable $callback): array
    {
        $disk = Storage::disk('local');
        $relative = $this->tunggakanIndexPath();
        $directory = dirname($relative);

        if (! $disk->exists($directory)) {
            $disk->makeDirectory($directory);
        }

        $fullPath = $disk->path($relative);
        $handle = fopen($fullPath, 'c+');
        if ($handle === false) {
            return [];
        }

        try {
            flock($handle, LOCK_EX);
            clearstatcache(true, $fullPath);
            $size = filesize($fullPath) ?: 0;
            $raw = $size > 0 ? fread($handle, $size) : '';
            $index = json_decode(is_string($raw) ? $raw : '', true);
            if (! is_array($index)) {
                $index = [];
            }

            $index = $callback($index);
            if (! is_array($index)) {
                $index = [];
            }

            $encoded = json_encode($index, JSON_UNESCAPED_UNICODE);
            rewind($handle);
            ftruncate($handle, 0);
            fwrite($handle, is_string($encoded) ? $encoded : '{}');
            fflush($handle);

            return $index;
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
            @chmod($fullPath, 0664);
        }
    }

    /**
     * @param  array<string, mixed>  $index
     */
    private function writeTunggakanIndex(array $index): void
    {
        $this->mutateTunggakanIndex(fn () => $index);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function rawStatusBayaranTaksiranGis(): array
    {
        $snapshot = 'smartassessment/status-gis.json';
        $json = $this->getEpbtJson('/get_status_bayaran_taksiran_gis.json', 90);
        $items = $this->normalizeGisList($json);

        if ($items === []) {
            $php = $this->getEpbtJson('/get_status_bayaran_taksiran_gis.php', 90);
            $items = $this->normalizeGisList($php);
        }

        if ($items !== []) {
            Storage::disk('local')->put($snapshot, json_encode($items, JSON_UNESCAPED_UNICODE));

            return $items;
        }

        if (Storage::disk('local')->exists($snapshot)) {
            $cached = json_decode(Storage::disk('local')->get($snapshot) ?: '', true);
            $items = $this->normalizeGisList(is_array($cached) ? $cached : []);
            if ($items !== []) {
                return $items;
            }
        }

        return [];
    }

    /**
     * @param  mixed  $payload
     * @return list<array<string, mixed>>
     */
    private function normalizeGisList(mixed $payload): array
    {
        if (! is_array($payload) || $payload === []) {
            return [];
        }

        $list = array_is_list($payload)
            ? $payload
            : ($payload['data'] ?? $payload['items'] ?? []);

        return is_array($list) ? array_values($list) : [];
    }

    private function tunggakanCacheKey(): string
    {
        return 'smartassessment.tunggakan_index.v1';
    }

    private function tunggakanIndexPath(): string
    {
        return 'smartassessment/tunggakan-index.json';
    }

    /** Angular: GET /assessment/penilaian_data */
    public function getPenilaianData(): array
    {
        $payload = $this->getApiJson('/assessment/penilaian_data');

        return $payload['penilaian_data'] ?? (is_array($payload) && array_is_list($payload) ? $payload : []);
    }

    /**
     * Map search for Smart Assessment GIS.
     * Matches no. akaun, alamat harta, and nam_pmlk via PostGIS (primary), with API/local fallbacks.
     *
     * @return list<array{no_akaun:string,nama_pemilik:string,alamat:string,lat:float|null,lng:float|null}>
     */
    public function searchPenilaian(string $query, int $limit = 25): array
    {
        $query = trim($query);
        if ($query === '') {
            return [];
        }

        $merged = [];

        foreach ($this->searchPenilaianViaPostgis($query, $limit) as $row) {
            $this->pushSearchResult($merged, $row);
        }

        foreach ($this->searchPenilaianViaSearchPoint($query) as $row) {
            $this->pushSearchResult($merged, $row);
        }

        // Full penilaian_data scan is expensive — only as fallback when primary sources miss.
        if (count($merged) < 5) {
            foreach ($this->searchPenilaianViaLocalData($query, $limit) as $row) {
                $this->pushSearchResult($merged, $row);
            }
        }

        // Nama pemilik index built from prior ePBT enrichments / searches.
        foreach ($this->searchPenilaianViaPemilikIndex($query, $limit) as $row) {
            $this->pushSearchResult($merged, $row);
        }

        // Enrich pemilik names from ePBT for the top matches (enables nama pemilik filtering).
        $rows = array_values($merged);
        $rows = array_slice($rows, 0, $limit);
        $rows = $this->enrichSearchResultsWithEpbtPemilik($rows);

        $needle = mb_strtolower($query);
        $compact = preg_replace('/\s+/', '', $needle) ?? $needle;

        $filtered = array_values(array_filter($rows, function (array $row) use ($needle, $compact) {
            $haystack = mb_strtolower(trim(implode(' ', [
                $row['no_akaun'] ?? '',
                $row['nama_pemilik'] ?? '',
                $row['alamat'] ?? '',
            ])));

            if ($haystack !== '' && str_contains($haystack, $needle)) {
                return true;
            }

            $akaun = preg_replace('/\s+/', '', mb_strtolower((string) ($row['no_akaun'] ?? ''))) ?? '';

            return $akaun !== '' && str_contains($akaun, $compact);
        }));

        // If name filter removed everything but we had akaun/alamat hits, keep original hits.
        if ($filtered === [] && $rows !== []) {
            return $rows;
        }

        return $filtered;
    }

    private function searchPenilaianViaSearchPoint(string $query): array
    {
        try {
            $response = Http::connectTimeout(5)
                ->timeout(30)
                ->acceptJson()
                ->post($this->apiUrl.'/searchPoint', [
                    'type' => 'Penilaian',
                    'code' => $query,
                ]);

            if (! $response->successful()) {
                return [];
            }

            $payload = $response->json() ?? [];
            $rows = $payload['filter_results'] ?? [];
            if (! is_array($rows)) {
                return [];
            }

            return array_values(array_filter(array_map(function ($row) {
                if (! is_array($row)) {
                    return null;
                }

                return $this->formatSearchResult($row);
            }, $rows)));
        } catch (\Throwable $exception) {
            return [];
        }
    }

    private function searchPenilaianViaPostgis(string $query, int $limit = 25): array
    {
        $needle = trim($query);
        if ($needle === '') {
            return [];
        }

        $like = '%'.mb_strtolower($needle).'%';
        $compact = '%'.preg_replace('/\s+/', '', mb_strtolower($needle)).'%';
        $limit = max(1, min($limit, 40));

        try {
            $rows = \Illuminate\Support\Facades\DB::table('assessment.penilaian_shp')
                ->select([
                    'no_akaun',
                    'nam_pmlk',
                    'almt_hrt',
                    'jln_hrt',
                    'kwsn_hrt',
                    'dae_hrt',
                    'pskd_hrt',
                    'neg_hrt',
                    'lat',
                    'long',
                ])
                ->where(function ($q) use ($like, $compact) {
                    $q->whereRaw('LOWER(COALESCE(no_akaun, \'\')) LIKE ?', [$like])
                        ->orWhereRaw("LOWER(REPLACE(COALESCE(no_akaun, ''), ' ', '')) LIKE ?", [$compact])
                        ->orWhereRaw('LOWER(COALESCE(almt_hrt, \'\')) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(jln_hrt, \'\')) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(kwsn_hrt, \'\')) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(dae_hrt, \'\')) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(nam_pmlk, \'\')) LIKE ?', [$like]);
                })
                ->limit($limit)
                ->get();

            $results = [];
            foreach ($rows as $row) {
                $formatted = $this->formatSearchResult((array) $row);
                if ($formatted !== null) {
                    $results[] = $formatted;
                }
            }

            return $results;
        } catch (\Throwable $exception) {
            return [];
        }
    }

    private function searchPenilaianViaLocalData(string $query, int $limit = 25): array
    {
        $needle = mb_strtolower($query);
        $compact = preg_replace('/\s+/', '', $needle) ?? $needle;
        $rows = Cache::remember('smartassessment.penilaian_data.search.v1', now()->addMinutes(30), function () {
            return $this->getPenilaianData();
        });
        $results = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $akaun = mb_strtolower((string) ($row['no_akaun'] ?? ''));
            $nama = mb_strtolower((string) ($row['nam_pmlk'] ?? $row['nama_pemilik'] ?? ''));
            $alamat = mb_strtolower(trim(implode(' ', array_filter([
                $row['almt_hrt'] ?? null,
                $row['jln_hrt'] ?? null,
                $row['kwsn_hrt'] ?? null,
                $row['dae_hrt'] ?? null,
                $row['pskd_hrt'] ?? null,
                $row['neg_hrt'] ?? null,
            ], fn ($value) => $value !== null && trim((string) $value) !== ''))));

            $akaunCompact = preg_replace('/\s+/', '', $akaun) ?? $akaun;
            $matched = str_contains($akaun, $needle)
                || str_contains($akaunCompact, $compact)
                || ($nama !== '' && ! in_array($nama, ['null', '-', 'n/a'], true) && str_contains($nama, $needle))
                || ($alamat !== '' && str_contains($alamat, $needle));

            if (! $matched) {
                continue;
            }

            $formatted = $this->formatSearchResult($row);
            if ($formatted === null) {
                continue;
            }

            $results[] = $formatted;
            if (count($results) >= $limit) {
                break;
            }
        }

        return $results;
    }

    private function enrichSearchResultsWithEpbtPemilik(array $rows): array
    {
        foreach ($rows as &$row) {
            $current = trim((string) ($row['nama_pemilik'] ?? ''));
            if ($current !== '' && ! in_array(mb_strtolower($current), ['null', '-', 'n/a', 'none'], true)) {
                continue;
            }

            $akaun = $this->parsePenilaianAkaun((string) ($row['no_akaun'] ?? ''));
            if ($akaun === '') {
                continue;
            }

            try {
                $response = Http::connectTimeout(3)
                    ->timeout(12)
                    ->acceptJson()
                    ->get($this->epbtUrl.'/get_penilaian_epbt.php', [
                        'noakaun' => $akaun,
                    ]);

                if (! $response->successful()) {
                    continue;
                }

                $payload = $response->json() ?? [];
                $detail = is_array($payload) ? ($payload[0] ?? null) : null;
                if (! is_array($detail)) {
                    continue;
                }

                $nama = trim((string) ($detail['nama_pemilik'] ?? ''));
                if ($nama !== '' && mb_strtolower($nama) !== 'null') {
                    $row['nama_pemilik'] = $nama;
                    $this->rememberPemilikName((string) ($row['no_akaun'] ?? ''), $nama);
                }

                $alamat = trim((string) ($detail['alamat_harta'] ?? ''));
                if ($alamat !== '' && ($row['alamat'] ?? '') === '') {
                    $row['alamat'] = $alamat;
                }
            } catch (\Throwable $exception) {
                continue;
            }
        }
        unset($row);

        return $rows;
    }

    private function searchPenilaianViaPemilikIndex(string $query, int $limit = 25): array
    {
        $needle = mb_strtolower(trim($query));
        if ($needle === '' || preg_match('/^\d+$/', $needle)) {
            return [];
        }

        $index = Cache::get('smartassessment.pemilik_index.v1', []);
        if (! is_array($index) || $index === []) {
            return [];
        }

        $matchedAkaun = [];
        foreach ($index as $akaun => $nama) {
            if (! is_string($nama)) {
                continue;
            }

            if (str_contains(mb_strtolower($nama), $needle)) {
                $matchedAkaun[] = (string) $akaun;
            }

            if (count($matchedAkaun) >= $limit) {
                break;
            }
        }

        if ($matchedAkaun === []) {
            return [];
        }

        $results = [];
        foreach ($matchedAkaun as $akaun) {
            foreach ($this->searchPenilaianViaSearchPoint($akaun) as $row) {
                $row['nama_pemilik'] = $index[$akaun] ?? ($row['nama_pemilik'] ?? '');
                $results[] = $row;
            }

            if ($results === []) {
                foreach ($this->searchPenilaianViaPostgis($akaun, 3) as $row) {
                    $row['nama_pemilik'] = $index[$akaun] ?? ($row['nama_pemilik'] ?? '');
                    $results[] = $row;
                }
            }
        }

        return $results;
    }

    private function rememberPemilikName(string $noAkaun, string $nama): void
    {
        $key = strtoupper(preg_replace('/\s+/', '', $noAkaun) ?? $noAkaun);
        $nama = trim($nama);
        if ($key === '' || $nama === '') {
            return;
        }

        $index = Cache::get('smartassessment.pemilik_index.v1', []);
        if (! is_array($index)) {
            $index = [];
        }

        $index[$key] = $nama;
        Cache::put('smartassessment.pemilik_index.v1', $index, now()->addDays(2));
    }

    private function formatSearchResult(array $row): ?array
    {
        $noAkaun = trim((string) ($row['no_akaun'] ?? ''));
        $lat = isset($row['lat']) ? (float) $row['lat'] : null;
        $lng = isset($row['long']) ? (float) $row['long'] : (isset($row['lng']) ? (float) $row['lng'] : null);

        if ($noAkaun === '' && ($lat === null || $lng === null)) {
            return null;
        }

        $nama = trim((string) ($row['nama_pemilik'] ?? $row['nam_pmlk'] ?? ''));
        if (in_array(mb_strtolower($nama), ['null', '-', 'n/a', 'none'], true)) {
            $nama = '';
        }

        $alamat = trim(implode(', ', array_filter([
            $row['almt_hrt'] ?? null,
            $row['jln_hrt'] ?? null,
            $row['kwsn_hrt'] ?? null,
            $row['dae_hrt'] ?? null,
            $row['pskd_hrt'] ?? null,
            $row['neg_hrt'] ?? null,
            $row['alamat'] ?? null,
            $row['alamat_harta'] ?? null,
        ], fn ($value) => $value !== null && trim((string) $value) !== '' && mb_strtolower(trim((string) $value)) !== 'null')));

        return [
            'no_akaun' => $noAkaun,
            'nama_pemilik' => $nama,
            'alamat' => $alamat,
            'lat' => $lat,
            'lng' => $lng,
        ];
    }

    private function pushSearchResult(array &$merged, ?array $row): void
    {
        if ($row === null) {
            return;
        }

        $key = strtoupper(preg_replace('/\s+/', '', (string) ($row['no_akaun'] ?? '')) ?: '');
        if ($key === '') {
            $key = ($row['lat'] ?? '').','.($row['lng'] ?? '').'|'.($row['alamat'] ?? '');
        }

        if (isset($merged[$key])) {
            if (($merged[$key]['nama_pemilik'] ?? '') === '' && ($row['nama_pemilik'] ?? '') !== '') {
                $merged[$key]['nama_pemilik'] = $row['nama_pemilik'];
            }
            if (($merged[$key]['alamat'] ?? '') === '' && ($row['alamat'] ?? '') !== '') {
                $merged[$key]['alamat'] = $row['alamat'];
            }

            return;
        }

        $merged[$key] = $row;
    }

    private function parsePenilaianAkaun(string $noAkaun): string
    {
        $raw = trim($noAkaun);
        if ($raw === '') {
            return '';
        }

        $head = explode('-', $raw)[0] ?: $raw;
        $parts = explode('T', $head);
        $digits = preg_replace('/\D+/', '', $parts[1] ?? $head) ?? '';

        return $digits !== '' ? $digits : $raw;
    }

    /** Angular: GET /assessment/penilaian_lokasi */
    public function getPenilaianLokasi(): array
    {
        $payload = $this->getApiJson('/assessment/penilaian_lokasi');
        if (isset($payload['penilaian_lokasi']) && is_array($payload['penilaian_lokasi'])) {
            return $payload['penilaian_lokasi'];
        }

        return is_array($payload) ? $payload : [];
    }

    /** Angular: GET /assessment/kategori_cbk */
    public function getKategoriCbk(): array
    {
        $payload = $this->getApiJson('/assessment/kategori_cbk');

        return $payload['kategori_cbk'] ?? (is_array($payload) ? $payload : []);
    }

    /** Angular: GET /assessment/kategori_cbk_data */
    public function getKategoriCbkData(): array
    {
        return $this->getApiJson('/assessment/kategori_cbk_data');
    }

    /** Angular: GET /assessment/filtered_tamanPenilaian */
    public function getFilteredTaman(): array
    {
        return $this->getApiJson('/assessment/filtered_tamanPenilaian');
    }

    /** Angular: POST /assessment/more_filter_report */
    public function moreFilterReport(array $payload): array
    {
        return $this->postApiJson('/assessment/more_filter_report', $payload);
    }

    /** Angular: POST /assessment/assessment_report */
    public function assessmentReport(array $payload): array
    {
        return $this->postApiJson('/assessment/assessment_report', $payload);
    }

    /** Angular statistik: epbtKategoriPremisTaksiran_print.php */
    public function getKategoriPremisTaksiranPrint(): array
    {
        return $this->getEpbtJson('/epbtKategoriPremisTaksiran_print.php');
    }

    public function dashboardPayload(): array
    {
        $status = $this->getStatusBayaranTaksiran();
        $lokasi = $this->getPenilaianLokasi();
        $penilaian = $this->getPenilaianData();

        $statusCards = collect($status)
            ->map(function ($row) {
                $code = strtoupper(trim((string) ($row['status'] ?? '')));
                $label = match ($code) {
                    'B' => 'Bil',
                    'R' => 'Resit',
                    'J' => 'Jurnal',
                    'T' => 'Tertunggak',
                    default => null,
                };

                if (! $label) {
                    return null;
                }

                return [
                    'code' => $code,
                    'name' => $label,
                    'amount' => (float) ($row['amount'] ?? $row['total'] ?? 0),
                ];
            })
            ->filter()
            ->values()
            ->all();

        $byMukim = collect($lokasi)->map(function ($row) {
            if (! is_array($row)) {
                return null;
            }
            if (isset($row['mukim'], $row['total'])) {
                return ['label' => $this->mukimChartLabel($row['mukim']), 'value' => (int) $row['total']];
            }
            if (isset($row['mukim'], $row['jumlah'])) {
                return ['label' => $this->mukimChartLabel($row['mukim']), 'value' => (int) $row['jumlah']];
            }

            return null;
        })->filter()->values();

        // Raw lokasi rows (no pre-aggregated total) — group by mukim.
        if ($byMukim->isEmpty() && collect($lokasi)->contains(fn ($row) => is_array($row) && array_key_exists('mukim', $row))) {
            $byMukim = collect($lokasi)
                ->filter(fn ($row) => is_array($row))
                ->groupBy(fn ($item) => $this->mukimChartLabel($item['mukim'] ?? null))
                ->map(fn ($rows, $label) => ['label' => $label, 'value' => $rows->count()])
                ->sortByDesc('value')
                ->values();
        }

        if ($byMukim->isEmpty()) {
            $byMukim = collect($penilaian)
                ->groupBy(fn ($item) => $this->mukimChartLabel($item['mukim'] ?? null))
                ->map(fn ($rows, $label) => ['label' => $label, 'value' => $rows->count()])
                ->sortByDesc('value')
                ->values();
        }

        $byKategori = collect($penilaian)
            ->groupBy(fn ($item) => trim((string) ($item['kate_tak'] ?? 'Tidak Diketahui')) ?: 'Tidak Diketahui')
            ->map(fn ($rows, $label) => ['label' => $label, 'value' => $rows->count()])
            ->sortByDesc('value')
            ->values();

        return [
            'statusBayaran' => $statusCards,
            'mukim' => $byMukim->all(),
            'kategori' => $byKategori->take(20)->values()->all(),
            'summary' => [
                'premis' => count($penilaian),
                'kategori_premis' => $byKategori->count(),
                'mukim' => $byMukim->count(),
            ],
            'config' => $this->config(),
        ];
    }

    private function mukimChartLabel(mixed $mukim): string
    {
        $label = trim((string) ($mukim ?? ''));

        if ($label === '' || strcasecmp($label, 'Tidak Diketahui') === 0) {
            return 'Jumlah Pegangan';
        }

        return $label;
    }

    private function getApiJson(string $endpoint): array
    {
        $json = app(DirectMdbgService::class)->get($endpoint);

        return is_array($json) ? $json : [];
    }

    private function postApiJson(string $endpoint, array $payload): array
    {
        $json = app(DirectMdbgService::class)->post($endpoint, $payload);
        if (is_array($json) && isset($json['Error Message'])) {
            return [];
        }

        return is_array($json) ? $json : [];
    }

    private function getEpbtJson(string $endpoint, int $timeout = 30): array
    {
        try {
            $response = Http::connectTimeout(5)->timeout($timeout)->acceptJson()->get($this->epbtUrl.$endpoint);
            $json = $response->successful() ? ($response->json() ?? []) : [];

            return is_array($json) ? $json : [];
        } catch (\Throwable $exception) {
            return [];
        }
    }
}
