<?php

namespace App\Services;

class MdbgSummaryService
{
    public function __construct(
        protected SmartCityApiClient $api,
        protected GeoServerService $geoServer,
    ) {}

    public function get(): array
    {
        $mukimResponse = $this->api->getPublic('mukim') ?? [];
        $excludeCodes = config('smartcity.mdbg_summary.exclude_mukim_codes', ['03']);
        $allMukims = collect($mukimResponse['Mukim'] ?? []);

        $mdbgMukims = $allMukims
            ->reject(fn (array $row) => in_array($row['kod_muk'] ?? '', $excludeCodes, true))
            ->sortBy('mukim')
            ->values();

        $kwsan = $this->api->getPublic('kwsan_operasi');
        $daerahMdbg = $this->geoServer->getDaerahMdbg();
        $mdbgMukimArea = $mdbgMukims->sum(fn (array $row) => (float) ($row['luas_ha'] ?? 0));
        $kintaArea = $allMukims->sum(fn (array $row) => (float) ($row['luas_ha'] ?? 0));
        $summaryConfig = config('smartcity.mdbg_summary');

        return [
            'daerah' => [
                [
                    'name' => 'Kinta',
                    'luas_ha' => (float) (
                        data_get($kwsan, 'daerah_kinta_ha')
                        ?? data_get($kwsan, 'luas_kinta')
                        ?? $summaryConfig['kinta_daerah_ha']
                        ?? $kintaArea
                    ),
                ],
                [
                    'name' => 'Kawasan Pentadbiran MDBG',
                    'luas_ha' => (float) (
                        data_get($kwsan, 'luas_mdbg')
                        ?? data_get($kwsan, 'luas_pbt')
                        ?? $summaryConfig['mdbg_kawasan_ha']
                        ?? $mdbgMukimArea
                        ?? data_get($daerahMdbg, 'luas_ha')
                    ),
                ],
            ],
            'mukims' => $mdbgMukims->map(fn (array $row) => [
                'name' => $row['mukim'],
                'luas_ha' => (float) ($row['luas_ha'] ?? 0),
            ])->all(),
            'jumlah_penduduk' => (int) (
                data_get($kwsan, 'jumlah_penduduk')
                ?? data_get($kwsan, 'penduduk')
                ?? $summaryConfig['population']
                ?? 0
            ),
            'penduduk_source' => data_get($kwsan, 'sumber_penduduk')
                ?? $summaryConfig['population_source']
                ?? '',
        ];
    }
}
