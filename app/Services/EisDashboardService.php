<?php

namespace App\Services;

use App\Support\MapAssets;
use Illuminate\Support\Facades\Http;

class EisDashboardService
{
    private string $epbtUrl;

    private string $mdbgApiUrl;

    private string $geoserverBaseUrl;

    private string $geoserverWmsUrl;

    private string $geoserverWfsUrl;

    public function __construct()
    {
        $this->epbtUrl = rtrim((string) config('services.mdbg.epbt_url', 'http://175.139.242.50/epbtMDBG'), '/');

        $this->mdbgApiUrl = rtrim(config('services.mdbg.api_url', 'http://175.139.242.50/web-serviceMDBG/public/api'), '/');

        $this->geoserverBaseUrl = rtrim((string) config('services.mdbg.geoserver_base_url', 'http://175.139.242.50'), '/');

        $this->geoserverWmsUrl = (string) config('services.mdbg.geoserver_wms_url', 'http://175.139.242.50/geoserver/MDBG/wms');

        $this->geoserverWfsUrl = (string) config('services.mdbg.geoserver_wfs_url', 'http://175.139.242.50/geoserver/MDBG/ows');
    }

    public function getJumlahDataEpbt()
    {
        $primary = $this->getEpbtJson('/get_jumlahEPBT_lesen_taksiran_sewa.php');

        if ($this->hasJumlahEpbtFields($primary)) {
            return $primary;
        }

        return $this->buildJumlahDataEpbtFallback();
    }

    public function getEisDashboard(): array
    {
        return $this->getMdbgJson('/eis/eisAmount');
    }

    public function getAssessmentData(): array
    {
        return $this->getMdbgJson('/assessment/penilaian_data');
    }

    public function getLicenseData(): array
    {
        return $this->getMdbgJson('/license/pelesenan_data');
    }

    public function getStatusBayaranTaksiran(): array
    {
        return $this->getEpbtJson('/get_status_bayaran_taksiran.php');
    }

    public function getBangsaEpbt()
    {
        $primary = $this->unwrapList($this->getEpbtJson('/get_statistik_bangsa_epbt.php'));

        if ($primary !== []) {
            return $primary;
        }

        // Primary EPBT script currently 500s; no alternate bangsa feed exists.
        // Keep empty rather than inventing demographic numbers.
        return [];
    }

    public function getKategoriPelesenEpbt()
    {
        $primary = $this->unwrapList($this->getEpbtJson('/get_statistik_kategori_pelesenEPBT.php'));

        if ($this->hasKategoriRows($primary)) {
            return $this->normaliseKategoriRows($primary);
        }

        return $this->buildKategoriPelesenFallback();
    }

    public function getPrestasiKutipanLesen()
    {
        return $this->getEpbtJson('/get_statistik_prestasi_kutipanLesen_epbt.php');
    }

    public function getKutipanTaksiran()
    {
        return $this->getEpbtJson('/get_statistik_kutipanTaksiran_epbt.php');
    }

    public function getKutipanSewaan()
    {
        return $this->getEpbtJson('/get_statistik_kutipanSewaan_epbt.php');
    }

    public function getFacilityDashboard()
    {
        $data = $this->getMdbgJson('/facility/facilityDashboard');

        return app(\App\Services\FacilityDashboardService::class)
            ->enrichDashboardData(is_array($data) ? $data : []);
    }

    public function getMarrisDashboard(): array
    {
        return $this->getMdbgJson('/marris_dashboard');
    }

    public function getPublicLocation()
    {
        return $this->getMdbgJson('/facility/getPub_location');
    }

    public function getPapanTanda()
    {
        return $this->getMdbgJson('/list_papan_tanda');
    }

    public function getHarta()
    {
        return $this->getMdbgJson('/list_harta');
    }

    public function getSewaan()
    {
        return $this->getMdbgJson('/list_sewaan', 8);
    }

    public function getGisConfig(): array
    {
        return array_merge([
            'apiUrl' => $this->mdbgApiUrl,
            'geoserverBaseURL' => $this->geoserverBaseUrl,
            'geoserverURL' => url('/gis/geojson'),
            'geoserverWfsURL' => url('/gis/wfs'),
            'geojsonURL' => url('/gis/geojson'),
            'directGis' => true,
            'epbtURL' => $this->epbtUrl,
        ], MapAssets::config());
    }

    public function getEisReport(array $payload): array
    {
        return $this->postMdbgJson('/eis/reportEISRecord', $payload);
    }

    public function getAssessmentReport(array $payload): array
    {
        return $this->postMdbgJson('/assessment/assessment_report', $payload);
    }

    public function getLicenseReport(array $payload): array
    {
        return $this->postMdbgJson('/license/license_report', $payload);
    }

    public function getMdbgOptions(string $endpoint): array
    {
        return $this->getMdbgJson($endpoint);
    }

    public function postMdbgOptions(string $endpoint, array $payload): array
    {
        return $this->postMdbgJson($endpoint, $payload);
    }

    private function getEpbtJson(string $endpoint, int $timeout = 60): array
    {
        return $this->getJson($this->epbtUrl . $endpoint, $timeout);
    }

    private function getMdbgJson(string $endpoint, int $timeout = 60): array
    {
        return app(DirectMdbgService::class)->get($endpoint);
    }

    private function postMdbgJson(string $endpoint, array $payload, int $timeout = 60): array
    {
        $json = app(DirectMdbgService::class)->post($endpoint, $payload);

        return is_array($json) && ! isset($json['Error Message']) ? $json : [];
    }

    private function getJson(string $url, int $timeout = 60): array
    {
        try {
            $response = Http::connectTimeout(5)
                ->timeout($timeout)
                ->acceptJson()
                ->get($url);

            if (! $response->successful()) {
                return [];
            }

            $json = $response->json();

            return is_array($json) ? $json : [];
        } catch (\Throwable $exception) {
            return [];
        }
    }

    private function hasJumlahEpbtFields(array $payload): bool
    {
        foreach ([
            'jumlah_lesen_aktif',
            'jumlah_lesen_tamat',
            'jumlah_taksiran',
            'jumlah_sewaan',
            'jumlah_TelahDisewa',
            'jumlah_BelumDisewa',
        ] as $key) {
            if (array_key_exists($key, $payload) && is_numeric($payload[$key])) {
                return true;
            }
        }

        return false;
    }

    private function buildJumlahDataEpbtFallback(): array
    {
        $lesen = $this->countLesenStatus();
        $taksiran = $this->countAssessmentPremis();
        $sewaan = $this->countSewaanUnits();

        return [
            'jumlah_lesen_aktif' => $lesen['aktif'],
            'jumlah_lesen_tamat' => $lesen['tamat'],
            'jumlah_taksiran' => $taksiran,
            'jumlah_TelahDisewa' => $sewaan['disewa'],
            'jumlah_BelumDisewa' => $sewaan['belum'],
            'jumlah_sewaan' => $sewaan['jumlah'],
        ];
    }

    private function countLesenStatus(): array
    {
        $aktif = 0;
        $tamat = 0;

        $statusJson = $this->getEpbtJson('/epbtKategoriStatusLesenPelesenan.json');
        if ($statusJson !== []) {
            foreach ($statusJson as $group) {
                if (! is_array($group)) {
                    continue;
                }

                foreach ($group as $item) {
                    if (! is_array($item)) {
                        continue;
                    }

                    $aktif += (int) ($item['aktif'] ?? 0);
                    $tamat += (int) ($item['tamat'] ?? 0);
                }
            }

            if ($aktif > 0 || $tamat > 0) {
                return compact('aktif', 'tamat');
            }
        }

        $gis = $this->unwrapList($this->getEpbtJson('/get_status_lesen_gis.json'));
        foreach ($gis as $item) {
            if (! is_array($item)) {
                continue;
            }

            $status = strtolower(trim((string) ($item['status_lesen'] ?? $item['status'] ?? '')));
            if (in_array($status, ['aktif', 'active', 'sah'], true)) {
                $aktif++;
            } elseif (in_array($status, ['tamat', 'expired'], true)) {
                $tamat++;
            }
        }

        return compact('aktif', 'tamat');
    }

    private function countAssessmentPremis(): int
    {
        $payload = $this->getAssessmentData();
        $rows = $payload['penilaian_data'] ?? (array_is_list($payload) ? $payload : []);

        return is_array($rows) ? count($rows) : 0;
    }

    private function countSewaanUnits(): array
    {
        $jumlah = 0;
        $print = $this->getEpbtJson('/epbtKategoriPremisSewaan_print.php');
        foreach ($print as $group) {
            if (! is_array($group)) {
                continue;
            }

            foreach ($group as $item) {
                if (is_array($item)) {
                    $jumlah += (int) ($item['bil'] ?? 0);
                }
            }
        }

        $gis = $this->unwrapList($this->getEpbtJson('/get_status_bayaran_sewaan_gis.json'));
        $disewa = count($gis);

        if ($jumlah <= 0) {
            $jumlah = $disewa;
        }

        $belum = max(0, $jumlah - $disewa);
        if ($disewa > $jumlah) {
            $jumlah = $disewa;
            $belum = 0;
        }

        return [
            'jumlah' => $jumlah,
            'disewa' => $disewa,
            'belum' => $belum,
        ];
    }

    private function hasKategoriRows(array $rows): bool
    {
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $label = trim((string) ($row['kategori'] ?? $row['kate_lsn'] ?? $row['nama'] ?? ''));
            $value = $row['jumlah'] ?? $row['bil'] ?? $row['total'] ?? $row['aktif'] ?? null;
            if ($label !== '' && is_numeric($value)) {
                return true;
            }
        }

        return false;
    }

    private function normaliseKategoriRows(array $rows): array
    {
        $normalised = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $label = trim((string) ($row['kategori'] ?? $row['kate_lsn'] ?? $row['nama'] ?? ''));
            if ($label === '') {
                continue;
            }

            $jumlah = $row['jumlah'] ?? $row['bil'] ?? $row['total'] ?? null;
            if ($jumlah === null && isset($row['aktif'])) {
                $jumlah = (int) ($row['aktif'] ?? 0) + (int) ($row['tamat'] ?? 0);
            }

            if (! is_numeric($jumlah) || (int) $jumlah <= 0) {
                continue;
            }

            $normalised[] = [
                'kategori' => $label,
                'jumlah' => (int) $jumlah,
            ];
        }

        return $normalised;
    }

    private function buildKategoriPelesenFallback(): array
    {
        $statusJson = $this->getEpbtJson('/epbtKategoriStatusLesenPelesenan.json');
        $fromStatus = [];

        foreach ($statusJson as $group) {
            if (! is_array($group)) {
                continue;
            }

            foreach ($group as $item) {
                if (! is_array($item)) {
                    continue;
                }

                $label = trim((string) ($item['kategori'] ?? ''));
                if ($label === '') {
                    continue;
                }

                $jumlah = (int) ($item['aktif'] ?? 0) + (int) ($item['tamat'] ?? 0);
                if ($jumlah <= 0) {
                    continue;
                }

                $fromStatus[] = [
                    'kategori' => $label,
                    'jumlah' => $jumlah,
                ];
            }
        }

        if ($fromStatus !== []) {
            return $fromStatus;
        }

        $print = $this->getEpbtJson('/epbtKategoriPremisPelesenan_print.php');
        $fromPrint = [];
        foreach ($print as $group) {
            if (! is_array($group)) {
                continue;
            }

            foreach ($group as $item) {
                if (! is_array($item)) {
                    continue;
                }

                $label = trim((string) ($item['kategori'] ?? ''));
                $jumlah = (int) ($item['bil'] ?? 0);
                if ($label === '' || $jumlah <= 0) {
                    continue;
                }

                $fromPrint[] = [
                    'kategori' => $label,
                    'jumlah' => $jumlah,
                ];
            }
        }

        if ($fromPrint !== []) {
            return $fromPrint;
        }

        $license = $this->getLicenseData();
        $rows = $license['pelesenan_data'] ?? (array_is_list($license) ? $license : []);
        if (! is_array($rows)) {
            return [];
        }

        $grouped = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $label = trim((string) ($row['kate_lsn'] ?? $row['kategori'] ?? 'Lain-lain')) ?: 'Lain-lain';
            $grouped[$label] = ($grouped[$label] ?? 0) + 1;
        }

        $result = [];
        foreach ($grouped as $label => $jumlah) {
            $result[] = [
                'kategori' => $label,
                'jumlah' => $jumlah,
            ];
        }

        usort($result, fn ($a, $b) => $b['jumlah'] <=> $a['jumlah']);

        return $result;
    }

    private function unwrapList(array $payload): array
    {
        if ($payload === []) {
            return [];
        }

        if (array_is_list($payload)) {
            return $payload;
        }

        foreach (['data', 'items', 'result', 'rows'] as $key) {
            $nested = $payload[$key] ?? null;
            if (is_array($nested) && array_is_list($nested)) {
                return $nested;
            }
        }

        $values = array_values($payload);
        if ($values !== [] && array_is_list($values) && is_array($values[0] ?? null)) {
            // Object-keyed groups like {"01":[{...}],"02":[{...}]}
            $flat = [];
            foreach ($values as $group) {
                if (is_array($group) && array_is_list($group)) {
                    foreach ($group as $item) {
                        if (is_array($item)) {
                            $flat[] = $item;
                        }
                    }
                } elseif (is_array($group)) {
                    $flat[] = $group;
                }
            }

            return $flat;
        }

        return [];
    }
}
