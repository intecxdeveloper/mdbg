<?php

namespace App\Services;

use GuzzleHttp\Psr7\Response as PsrResponse;
use Illuminate\Http\Client\Response as HttpClientResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Throwable;

class DirectMdbgService
{
    public function get(string $path, array $query = []): array
    {
        $path = $this->normalize($path);

        try {
            return match (true) {
                $path === 'mukim' => ['Mukim' => $this->rows(DB::table('mukim_mdbg_shp')->select('mukim', 'luas_ha', 'kod_muk')->get())],
                $path === 'kwsan_operasi' => ['kawasan_operasi' => $this->rows(DB::table('kaw_oper_shp')->select('nama_pbt', 'luas_pbt', 'luas_ha', 'luas_ac', 'luas_km2')->get())],
                $path === 'list_taman' => ['List_taman' => $this->rows(DB::table('taman_mdbg_shp')->select('nama_tmn', 'no_fail', 'luas_km2', 'luas_ha', 'luas_ac', 'lat_y', 'long_x', 'kod_tmn')->orderBy('nama_tmn')->get())],
                $path === 'list_harta' => ['Harta' => $this->rows(DB::table('facility.harta_shp')->select('field_2', DB::raw('count(*) as total'))->groupBy('field_2')->get())],
                $path === 'get_mukim_list_harta' => ['Mukim' => $this->rows(DB::table('facility.harta_shp')->select('mukim_hrt')->groupBy('mukim_hrt')->get())],
                $path === 'get_mukim_list_sewaan' => $this->mukimSewaan(),
                $path === 'list_sewaan' => $this->optionalTable('assessment.sewaan_shp', 'Sewaan'),
                $path === 'list_papan_tanda' => ['papan_tanda_list' => $this->rows(DB::table('marris.papan_tanda')->get())],
                $path === 'list_bonggol' => ['bonggol_list' => $this->rows(DB::table('marris.bonggol')->get())],
                $path === 'jln_marris' => $this->jlnMarris(),
                $path === 'marris_dashboard' => $this->marrisDashboard(),
                $path === 'marris/getmarrisdata' => $this->marrisData(),
                $path === 'marris/getstreetlamp', $path === 'facility/getstreetlamp' => ['street_Lamp' => $this->streetLamps()],
                $path === 'facility/facilitydashboard' => $this->facilityDashboard(),
                $path === 'facility/getpub_location' => $this->pubLocation(),
                $path === 'eis/eisamount' => $this->eisAmount(),
                $path === 'assessment/penilaian_lokasi' => $this->penilaianLokasi(),
                $path === 'assessment/penilaian_data' => ['penilaian_data' => $this->rows(DB::table('assessment.penilaian_shp')->get())],
                $path === 'assessment/sewaan_data' => $this->optionalTable('assessment.sewaan_shp', 'sewaan_data'),
                $path === 'assessment/kategori_premis' => ['kategori_premis' => $this->safeRows('assessment.dashboard_kategori_premis_taksiran')],
                $path === 'assessment/kategori_cbk' => ['kategori_cbk' => $this->safeRows('assessment.kategori_cbk')],
                $path === 'list_taman_assessment' => ['List_taman' => $this->rows(DB::table('assessment.penilaian_shp')->select('kwsn_hrt', 'no_akaun', 'no_lot', 'no_hkmlk')->get())],
                $path === 'license/pelesenan_data' => $this->pelesenanData(),
                $path === 'license/list_taman_rmhkedai' => ['rmhKedai_listTaman' => $this->rows(DB::table('lesen.pelesenan_shp')->where('kate_lsn', 'RUMAH KEDAI')->select('lok_syrkt')->groupBy('lok_syrkt')->get())],
                $path === 'license/list_mukim_kilang' => ['Kilang_listMukim' => $this->rows(DB::table('mukim_mdbg_shp')->join('lesen.pelesenan_shp', 'mukim_mdbg_shp.kod_muk', '=', 'lesen.pelesenan_shp.kod_mukim')->select('mukim', 'kod_muk')->groupBy('mukim', 'kod_muk')->get())],
                $path === 'getdronefile' => ['File_details' => $this->safeRows('drone.drone_file_forms')],
                $path === 'getcountfile' => ['count_file' => $this->safeRowsGroup('drone.drone_file_forms', 'status')],
                $path === 'list_user' => ['users' => $this->users()],
                $path === 'list_department' => ['deparment' => $this->rows(DB::table('departments')->get())],
                $path === 'audit_trail' => ['audit_record' => $this->rows(DB::table('administrator.audit_trails')->orderByDesc('audit_id')->get())],
                str_starts_with($path, 'userdetails/') => $this->userDetails(urldecode(substr($path, strlen('userdetails/')))),
                default => [],
            };
        } catch (Throwable $exception) {
            report($exception);

            return [];
        }
    }

    public function post(string $path, array $payload = []): array
    {
        $path = $this->normalize($path);

        try {
            return match (true) {
                $path === 'loginuser' => $this->login($payload),
                $path === 'logoutuser' => ['success' => true, 'message' => 'success logout'],
                $path === 'user_activity' => $this->recordActivity($payload),
                $path === 'forget_password' => ['success' => false, 'message' => 'Set semula kata laluan terus DB belum diaktifkan. Hubungi pentadbir.'],
                $path === 'changepassword' => $this->changePassword($payload),
                $path === 'updateprofile' => $this->updateProfile($payload),
                $path === 'updateuseraccess' => $this->updateUserAccess($payload),
                $path === 'createuser' => $this->createAdmin($payload),
                $path === 'createauthority' => $this->createStaff($payload),
                $path === 'deleteuser' => $this->deleteUser($payload),
                $path === 'facility/facility_report' => ['result' => $this->facilityReport($payload)],
                $path === 'facility/jenis_harta' => ['jenis_hrt' => $this->distinctHarta($payload)],
                $path === 'facility/status_warta' => ['status_warta' => $this->statusWarta($payload)],
                $path === 'facility/kategori_sewaan' => ['kategoriSewaan' => $this->kategoriSewaan($payload)],
                $path === 'facility/jenis_lampu' => ['jns_lampu' => $this->jenisLampu($payload)],
                $path === 'facility/kandungan_pt' => ['kandungan' => $this->kandunganPt($payload)],
                $path === 'report_marris' => $this->marrisReport($payload),
                $path === 'assessment/assessment_report' => ['penilaian' => $this->assessmentReport($payload)],
                $path === 'license/license_report' => ['pelesenan' => $this->licenseReport($payload)],
                $path === 'eis/reporteisrecord' => ['result' => $this->eisReport($payload)],
                default => [],
            };
        } catch (Throwable $exception) {
            report($exception);

            return ['Error Message' => $exception->getMessage()];
        }
    }

    public function httpJson(array $data, int $status = 200): HttpClientResponse
    {
        return new HttpClientResponse(new PsrResponse(
            $status,
            ['Content-Type' => 'application/json'],
            json_encode($data)
        ));
    }

    protected function normalize(string $path): string
    {
        $path = strtolower(trim(parse_url($path, PHP_URL_PATH) ?: $path, '/'));

        foreach (['web-servicemdbg/public/api/', 'api/'] as $prefix) {
            if (str_starts_with($path, $prefix)) {
                $path = substr($path, strlen($prefix));
            }
        }

        return $path;
    }

    protected function rows(mixed $rows): array
    {
        return collect($rows)->map(fn ($row) => (array) $row)->values()->all();
    }

    protected function safeRows(string $table): array
    {
        try {
            return $this->rows(DB::table($table)->get());
        } catch (Throwable $exception) {
            return [];
        }
    }

    protected function safeRowsGroup(string $table, string $column): array
    {
        try {
            return $this->rows(DB::table($table)->select($column, DB::raw('count(*) as total'))->groupBy($column)->get());
        } catch (Throwable $exception) {
            return [];
        }
    }

    protected function optionalTable(string $table, string $key): array
    {
        return [$key => $this->safeRows($table)];
    }

    protected function facilityDashboard(): array
    {
        $padang = (int) DB::table('facility.tanah_lapang_shp')
            ->where(function ($query) {
                $query->whereRaw("aktiviti ILIKE '%padang%'")
                    ->orWhereRaw("aktiviti2 ILIKE '%padang%'");
            })
            ->count();

        return [
            'Harta' => $this->rows(DB::table('facility.harta_shp')->select('field_2', DB::raw('count(*) as total'))->groupBy('field_2')->get()),
            'parking' => $this->rows(DB::table('facility.letak_kenderaan_shp')->select('nam_tmn', DB::raw('count(*) as total'))->groupBy('nam_tmn')->get()),
            'parking_count' => (int) DB::table('facility.letak_kenderaan_shp')->count(),
            'tanah_lapang' => (int) DB::table('facility.tanah_lapang_shp')->count(),
            'lampu_jalan' => (int) DB::table('facility.lampu_jalan_shp')->count(),
            'jenis_lampu' => $this->rows(DB::table('facility.lampu_jalan_shp')->select('jns_lampu', DB::raw('count(*) as total'))->groupBy('jns_lampu')->get()),
            'padang' => $padang,
            'jenis_tanah' => $this->rows(DB::table('facility.tanah_lapang_shp')->select('sts_warta', DB::raw('count(*) as total'))->groupBy('sts_warta')->get()),
            'marrisMerge' => array_merge(
                $this->safeRows('marris.pt_amaran_lat_long'),
                $this->safeRows('marris.pt_arah_lat_long'),
                $this->safeRows('marris.pt_nm_jln_lat_long'),
                $this->safeRows('marris.pt_nm_tmn_lat_long'),
            ),
            'facilityMerge' => array_merge(
                $this->safeRows('facility.lampu_lat_long'),
                $this->safeRows('facility.parking_lat_long'),
            ),
        ];
    }

    protected function pubLocation(): array
    {
        $parking = $this->rows(DB::table('facility.tambah_letak_kenderaan')->get());
        foreach ($parking as &$item) {
            $item['category'] = 'Parking';
        }

        $list = $this->rows(DB::table('facility.public_location')
            ->join('facility.location_types', 'public_location.type_id', '=', 'location_types.type_id')
            ->get());
        foreach ($list as &$item) {
            $item['category'] = 'Kemudahan Asas';
        }

        return ['awam' => $list, 'parking' => $parking];
    }

    protected function streetLamps(): array
    {
        $rows = $this->rows(DB::table('public.penambahan_lampu')->get());
        foreach ($rows as &$item) {
            $item['category'] = 'Lampu Jalan';
        }

        return $rows;
    }

    protected function marrisDashboard(): array
    {
        $taman = (int) DB::table('marris.pt_nm_tmn_shp')->count();
        $arah = (int) DB::table('marris.pt_arah_shp')->count();
        $amaran = (int) DB::table('marris.pt_amaran_shp')->count();
        $jln = (int) DB::table('marris.pt_nm_jln_shp')->count();
        $mulaJrb = (int) DB::table('marris.pt_mula_jrb_shp')->count();
        $mulaPlb = (int) DB::table('marris.pt_mula_plb_shp')->count();
        $akhirJrb = (int) DB::table('marris.pt_akhir_jrb_shp')->count();
        $akhirPlb = (int) DB::table('marris.pt_akhir_plb_shp')->count();

        return [
            'taman_amount' => $taman,
            'arah_amount' => $arah,
            'amaran_amount' => $amaran,
            'jln_amount' => $jln,
            'Total_jln' => array_merge(
                $this->rows(DB::table('marris.plb_shp')->select('nam_tmn', DB::raw('count(*) as total'))->groupBy('nam_tmn')->get()),
                $this->rows(DB::table('marris.jrb_shp')->select('nam_tmn', DB::raw('count(*) as total'))->groupBy('nam_tmn')->get()),
            ),
            'total_papan' => $taman + $arah + $amaran + $jln,
            'JRB' => $mulaJrb + $akhirJrb,
            'PLB' => $mulaPlb + $akhirPlb,
            'jenis_lampu' => $this->rows(DB::table('facility.lampu_jalan_shp')->select('jns_lampu', DB::raw('count(*) as total'))->groupBy('jns_lampu')->get()),
            'bonggol' => $this->rows(DB::table('marris.bonggol_shp')->select('jns_bong', DB::raw('count(*) as total'))->groupBy('jns_bong')->get()),
            'point_mula' => [
                ['type' => 'JRB', 'details_amount' => $mulaJrb],
                ['type' => 'PLB', 'details_amount' => $mulaPlb],
            ],
            'point_akhir' => [
                ['type' => 'JRB', 'details_amount' => $akhirJrb],
                ['type' => 'PLB', 'details_amount' => $akhirPlb],
            ],
        ];
    }

    protected function marrisData(): array
    {
        $bonggol = $this->rows(DB::table('marris.bonggol')->get());
        $papan = $this->rows(DB::table('marris.papan_tanda')->get());
        $lampu = $this->streetLamps();

        foreach ($bonggol as &$item) {
            $item['category'] = 'Bonggol';
        }
        foreach ($papan as &$item) {
            $item['category'] = 'Papan Tanda';
        }

        return [
            'bonggol_list' => $bonggol,
            'street_Lamp' => $lampu,
            'papan_tanda_list' => $papan,
        ];
    }

    protected function jlnMarris(): array
    {
        return [
            'JRB' => (int) DB::table('marris.pt_akhir_jrb_shp')->count() + (int) DB::table('marris.pt_mula_jrb_shp')->count(),
            'PLB' => (int) DB::table('marris.pt_akhir_plb_shp')->count() + (int) DB::table('marris.pt_mula_plb_shp')->count(),
        ];
    }

    protected function eisAmount(): array
    {
        $parking = (int) DB::table('facility.letak_kenderaan_shp')->count();
        $tanah = (int) DB::table('facility.tanah_lapang_shp')->count();
        $lampu = (int) DB::table('facility.lampu_jalan_shp')->count();
        $padang = (int) DB::table('facility.tanah_lapang_shp')
            ->where(function ($query) {
                $query->whereRaw("aktiviti ILIKE '%padang%'")
                    ->orWhereRaw("aktiviti2 ILIKE '%padang%'");
            })
            ->count();
        $ppn = (int) DB::table('marris.pt_nm_tmn_shp')->count()
            + (int) DB::table('marris.pt_arah_shp')->count()
            + (int) DB::table('marris.pt_amaran_shp')->count()
            + (int) DB::table('marris.pt_nm_jln_shp')->count();

        $zoning = $this->rows(DB::table('gunatanah_zoning_shp')->select('zoning', 'jum_ha', 'jumkz_ha')->distinct('zoning')->get());
        foreach ($zoning as &$row) {
            $row['percentage'] = (! empty($row['jumkz_ha']) && ! empty($row['jum_ha']))
                ? round(((float) $row['jum_ha'] / (float) $row['jumkz_ha']) * 100, 2)
                : null;
        }

        $semasa = $this->rows(DB::table('gunatanah_semasa_shp')->select('semasa', 'jum_ha', 'jumgs_ha')->distinct('semasa')->get());
        foreach ($semasa as &$row) {
            $row['percentage'] = (! empty($row['jumgs_ha']) && ! empty($row['jum_ha']))
                ? round(((float) $row['jum_ha'] / (float) $row['jumgs_ha']) * 100, 2)
                : null;
        }

        return [
            'facility_amount' => $parking + $tanah + $lampu + $padang + $ppn,
            'total_km_marris' => $this->safeRows('marris.total_jln_marris'),
            'drone_amount' => count($this->safeRows('drone.drone_file_forms')),
            'gunatanah_zoning' => $zoning,
            'gunatanah_semasa' => $semasa,
            'premis_pelesenan' => (int) DB::table('lesen.pelesenan_shp')->count(),
            'premis_taksiran' => (int) DB::table('assessment.penilaian_shp')->count(),
        ];
    }

    protected function penilaianLokasi(): array
    {
        // LEFT JOIN: null kod_mukim (~82 rows) must stay in charts/markers.
        return [
            'penilaian_lokasi' => $this->rows(
                DB::table('assessment.penilaian_shp')
                    ->leftJoin('public.mukim_mdbg_shp', 'assessment.penilaian_shp.kod_mukim', '=', 'public.mukim_mdbg_shp.kod_muk')
                    ->select('assessment.penilaian_shp.*', 'public.mukim_mdbg_shp.mukim')
                    ->get()
            ),
        ];
    }

    protected function pelesenanData(): array
    {
        // LEFT JOIN: kod_mukim is null on ~1.4k rows — INNER JOIN dropped those
        // GIS pins while status circles could still appear for matching akaun.
        return [
            'pelesenan_data' => $this->rows(
                DB::table('lesen.pelesenan_shp')
                    ->leftJoin('public.mukim_mdbg_shp', 'lesen.pelesenan_shp.kod_mukim', '=', 'public.mukim_mdbg_shp.kod_muk')
                    ->select('lesen.pelesenan_shp.*', 'public.mukim_mdbg_shp.mukim')
                    ->get()
            ),
        ];
    }

    protected function mukimSewaan(): array
    {
        try {
            return [
                'MukimSewaan' => $this->rows(
                    DB::table('public.mukim_mdbg_shp')
                        ->join('assessment.sewaan_shp', 'mukim_mdbg_shp.kod_muk', '=', 'assessment.sewaan_shp.kod_mukim')
                        ->select('mukim', 'kod_muk')
                        ->distinct()
                        ->get()
                ),
            ];
        } catch (Throwable $exception) {
            return ['MukimSewaan' => []];
        }
    }

    protected function facilityReport(array $payload): array
    {
        $type = $payload['type'] ?? '';
        $mukim = $payload['mukim'] ?? 'Semua';
        $status = $payload['status'] ?? 'Semua';
        $jenisHarta = $payload['jenisHarta'] ?? 'Semua';
        $kategoriSewa = $payload['kategoriSewa'] ?? 'Semua';

        // taman_mdbg_shp.kod_tmn is empty locally — read nam_tmn from source tables.
        return match ($type) {
            'parking' => $this->rows(DB::table('facility.letak_kenderaan_shp')
                ->select(
                    DB::raw('nam_tmn as nama_tmn'),
                    'lat',
                    'long',
                    'no_petak',
                    DB::raw('count(*) as total')
                )
                ->groupBy('nam_tmn', 'lat', 'long', 'no_petak')
                ->get()),
            'lampu_jalan' => $this->rows(DB::table('facility.lampu_jalan_shp')
                ->select(
                    DB::raw('"NAM_TMN" as nama_tmn'),
                    'jns_lampu',
                    'bil_lampu',
                    DB::raw('count(*) as total')
                )
                ->groupBy(DB::raw('"NAM_TMN"'), 'jns_lampu', 'bil_lampu')
                ->get()),
            'tanah_lapang' => $this->tanahLapangReport($mukim, $status),
            'harta' => $this->hartaReport($mukim, $jenisHarta),
            'sewaan' => $this->sewaanReport($mukim, $kategoriSewa),
            'pptnda_arh' => $this->rows(DB::table('marris.pt_arah_shp')
                ->select(
                    DB::raw('nam_tmn as nama_tmn'),
                    'kandungan',
                    'lat',
                    'long',
                    DB::raw('count(*) as total')
                )
                ->groupBy('nam_tmn', 'kandungan', 'lat', 'long')
                ->get()),
            'pptnda_tmn' => $this->rows(DB::table('marris.pt_nm_tmn_shp')
                ->select(
                    DB::raw('nam_tmn as nama_tmn'),
                    DB::raw('count(*) as total')
                )
                ->groupBy('nam_tmn')
                ->get()),
            'pptnda_jln' => $this->rows(DB::table('marris.pt_nm_jln_shp')
                ->select(
                    DB::raw('nam_tmn as nama_tmn'),
                    'nam_jln',
                    DB::raw('count(*) as total')
                )
                ->groupBy('nam_tmn', 'nam_jln')
                ->get()),
            'pptnda_amran' => $this->rows(DB::table('marris.pt_amaran_shp')
                ->select(
                    DB::raw('nam_tmn as nama_tmn'),
                    'nam_jln',
                    'jns_pt',
                    'kandungan',
                    DB::raw('count(*) as total')
                )
                ->groupBy('nam_tmn', 'nam_jln', 'jns_pt', 'kandungan')
                ->get()),
            default => [],
        };
    }

    protected function tanahLapangReport(string $mukim, string $status): array
    {
        $query = DB::table('mukim_mdbg_shp')
            ->join('facility.tanah_lapang_shp', 'mukim_mdbg_shp.kod_muk', '=', 'facility.tanah_lapang_shp.kod_mukim')
            ->select('sts_warta', 'aktiviti', 'aktiviti2', 'no_lot', 'n_lokasi', 'luashek', DB::raw('count(*) as total'))
            ->groupBy('sts_warta', 'aktiviti', 'aktiviti2', 'no_lot', 'n_lokasi', 'luashek');

        if ($mukim !== 'Semua') {
            $query->where('mukim_mdbg_shp.kod_muk', $mukim);
        }
        if ($status !== 'Semua') {
            $query->where('tanah_lapang_shp.sts_warta', $status);
        }

        return $this->rows($query->get());
    }

    protected function hartaReport(string $mukim, string $jenis): array
    {
        // Local harta_shp has no luas/dae_hrt columns (GeoServer-era fields).
        $query = DB::table('facility.harta_shp')
            ->select('jenis_hrt', 'nilai_sms', 'mukim_hrt', 'field_2', DB::raw('count(*) as total'))
            ->groupBy('jenis_hrt', 'nilai_sms', 'mukim_hrt', 'field_2');

        if ($mukim !== 'Semua') {
            $query->where(function ($q) use ($mukim) {
                $q->where('harta_shp.mukim_hrt', $mukim)
                    ->orWhere('harta_shp.field_2', $mukim);
            });
        }
        if ($jenis !== 'Semua') {
            $query->where('harta_shp.jenis_hrt', $jenis);
        }

        return $this->rows($query->get());
    }

    protected function sewaanReport(string $mukim, string $kategori): array
    {
        try {
            $query = DB::table('mukim_mdbg_shp')
                ->join('assessment.sewaan_shp', 'mukim_mdbg_shp.kod_muk', '=', 'assessment.sewaan_shp.kod_mukim')
                ->select('no_akaun', 'jns_sewaan', 'kate_sewa', 'lok_sewa', 'mukim', DB::raw('count(*) as total'))
                ->groupBy('no_akaun', 'jns_sewaan', 'kate_sewa', 'lok_sewa', 'mukim');

            if ($mukim !== 'Semua') {
                $query->where('sewaan_shp.kod_mukim', $mukim);
            }
            if ($kategori !== 'Semua') {
                $query->where('sewaan_shp.kate_sewa', $kategori);
            }

            return $this->rows($query->get());
        } catch (Throwable $exception) {
            return [];
        }
    }

    protected function distinctHarta(array $payload): array
    {
        $query = DB::table('facility.harta_shp')->select('jenis_hrt')->distinct();
        if (($payload['mukim'] ?? 'Semua') !== 'Semua') {
            $query->where('harta_shp.mukim_hrt', $payload['mukim']);
        }

        return $this->rows($query->get());
    }

    protected function statusWarta(array $payload): array
    {
        $query = DB::table('mukim_mdbg_shp')
            ->join('facility.tanah_lapang_shp', 'mukim_mdbg_shp.kod_muk', '=', 'facility.tanah_lapang_shp.kod_mukim')
            ->select('sts_warta');
        if (($payload['mukim'] ?? 'Semua') !== 'Semua') {
            $query->where('mukim_mdbg_shp.kod_muk', $payload['mukim']);
        }

        return $this->rows($query->get());
    }

    protected function kategoriSewaan(array $payload): array
    {
        try {
            $query = DB::table('mukim_mdbg_shp')
                ->join('assessment.sewaan_shp', 'mukim_mdbg_shp.kod_muk', '=', 'assessment.sewaan_shp.kod_mukim')
                ->select('kate_sewa')
                ->distinct();
            if (($payload['mukim'] ?? 'Semua') !== 'Semua') {
                $query->where('mukim_mdbg_shp.kod_muk', $payload['mukim']);
            }

            return $this->rows($query->get());
        } catch (Throwable $exception) {
            return [];
        }
    }

    protected function jenisLampu(array $payload): array
    {
        $query = DB::table('facility.lampu_jalan_shp')->select('jns_lampu')->distinct();
        if (($payload['tmn'] ?? 'Semua') !== 'Semua') {
            $query->where('lampu_jalan_shp.kod_taman', $payload['tmn']);
        }

        return $this->rows($query->get());
    }

    protected function kandunganPt(array $payload): array
    {
        $table = ($payload['type'] ?? '') === 'pptnda_amran' ? 'marris.pt_amaran_shp' : 'marris.pt_arah_shp';
        $query = DB::table($table)->select('kandungan')->distinct();
        if (($payload['tmn'] ?? 'Semua') !== 'Semua') {
            $query->where('kod_taman', $payload['tmn']);
        }

        return $this->rows($query->get());
    }

    protected function marrisReport(array $payload): array
    {
        $type = $payload['type'] ?? '';
        $result = match ($type) {
            'pptnda_arh' => $this->rows(DB::table('marris.pt_arah_shp')->select('jns_pt', 'kandungan', 'nam_jln', 'nam_tmn', 'kod_taman', 'poskod', 'daerah', 'lat', 'long', DB::raw('count(*) as total'))->groupBy('jns_pt', 'kandungan', 'nam_jln', 'nam_tmn', 'kod_taman', 'poskod', 'daerah', 'lat', 'long')->get()),
            'pptnda_tmn' => $this->rows(DB::table('marris.pt_nm_tmn_shp')->select('nam_tmn', 'kod_taman', 'poskod', 'daerah', 'lat', 'long', DB::raw('count(*) as total'))->groupBy('nam_tmn', 'kod_taman', 'poskod', 'daerah', 'lat', 'long')->get()),
            'pptnda_jln' => $this->rows(DB::table('marris.pt_nm_jln_shp')->select('nam_jln', 'nam_tmn', 'kod_taman', 'poskod', 'daerah', DB::raw('count(*) as total'))->groupBy('nam_jln', 'nam_tmn', 'kod_taman', 'poskod', 'daerah')->get()),
            'pptnda_amran' => $this->rows(DB::table('marris.pt_amaran_shp')->select('jns_pt', 'kandungan', 'nam_jln', 'nam_tmn', 'kod_taman', 'poskod', 'daerah', 'lat', 'long', DB::raw('count(*) as total'))->groupBy('jns_pt', 'kandungan', 'nam_jln', 'nam_tmn', 'kod_taman', 'poskod', 'daerah', 'lat', 'long')->get()),
            'lampu_jalan' => $this->rows(DB::table('facility.lampu_jalan_shp')->select('jns_lampu', 'bil_lampu', 'nam_jln', 'nam_tmn', 'kod_taman', 'poskod', 'lat', 'long', DB::raw('count(*) as total'))->groupBy('jns_lampu', 'bil_lampu', 'nam_jln', 'nam_tmn', 'kod_taman', 'poskod', 'lat', 'long')->get()),
            'bonggol' => $this->rows(DB::table('marris.bonggol_shp')->select('jns_bong', 'nam_tmn', 'kod_taman', 'nam_jln', 'poskod', DB::raw('count(*) as total'))->groupBy('jns_bong', 'nam_tmn', 'kod_taman', 'nam_jln', 'poskod')->get()),
            default => [],
        };

        return ['result' => $result];
    }

    protected function assessmentReport(array $payload): array
    {
        $type = $payload['type'] ?? 'taksiran';
        if ($type === 'taksiran') {
            // taman_mdbg_shp.kod_tmn is null locally — filter by kwsn_hrt name instead of join.
            $query = DB::table('assessment.penilaian_shp')
                ->select(
                    'no_akaun',
                    'kate_tak',
                    'no_lot',
                    'no_hkmlk',
                    'kwsn_hrt',
                    'almt_hrt',
                    'jln_hrt',
                    DB::raw('1 as total')
                );

            $taman = $payload['tmn'] ?? $payload['taman'] ?? $payload['taman_name'] ?? 'Semua';
            if ($taman !== 'Semua' && trim((string) $taman) !== '') {
                $query->whereRaw('LOWER(COALESCE(kwsn_hrt, \'\')) = ?', [mb_strtolower(trim((string) $taman))]);
            }

            $kategori = $payload['data'] ?? $payload['kategori_taksiran'] ?? 'Semua';
            if ($kategori !== 'Semua' && trim((string) $kategori) !== '') {
                $query->whereRaw('LOWER(COALESCE(kate_tak, \'\')) = ?', [mb_strtolower(trim((string) $kategori))]);
            }

            return $this->rows($query->get());
        }

        try {
            $query = DB::table('assessment.cbk_shp')
                ->select('kate_cbk', 'skate_cbk', 'peg_akaun', 'nam_kwsn', 'peg_adpg1', DB::raw('count(*) as total'))
                ->groupBy('kate_cbk', 'skate_cbk', 'peg_akaun', 'nam_kwsn', 'peg_adpg1');
            if (($payload['kategori'] ?? 'Semua') !== 'Semua') {
                $query->where('assessment.cbk_shp.kate_cbk', $payload['kategori']);
            }

            return $this->rows($query->get());
        } catch (Throwable $exception) {
            return [];
        }
    }

    protected function licenseReport(array $payload): array
    {
        $type = $payload['type'] ?? '';
        $query = DB::table('lesen.pelesenan_shp')
            ->select('kate_lsn', 'skate_lsn', 'no_akaun', 'nam_syrkt', 'kete_lesen', 'lok_syrkt', DB::raw('count(*) as total'))
            ->groupBy('no_akaun', 'nam_syrkt', 'kete_lesen', 'lok_syrkt', 'kate_lsn', 'skate_lsn');

        $map = [
            'tanah_lot' => 'TANAH LOT KOSONG',
            'gerai' => 'GERAI',
            'bengkel' => 'BENGKEL',
            'rumah_sesebuah' => 'RUMAH SESEBUAH',
            'stesen_minyak' => 'STESEN MINYAK',
            'lainlain' => 'LAIN-LAIN',
            'rmh_kedai' => 'RUMAH KEDAI',
            'kiosk' => 'KIOSK',
            'kilang' => 'KILANG',
        ];

        if (isset($map[$type])) {
            $query->where('pelesenan_shp.kate_lsn', $map[$type]);
        }

        return $this->rows($query->get());
    }

    protected function eisReport(array $payload): array
    {
        $guna = $payload['gunaTanahType'] ?? '';
        if ($guna === 'Zoning') {
            $rows = $this->rows(DB::table('gunatanah_zoning_shp')->select('zoning', 'jum_km2', 'jum_ha', 'jum_ac', 'jumkz_ha')->distinct('zoning')->get());
            foreach ($rows as &$row) {
                $row['percentage'] = (! empty($row['jumkz_ha']) && ! empty($row['jum_ha']))
                    ? round(((float) $row['jum_ha'] / (float) $row['jumkz_ha']) * 100, 2)
                    : null;
            }

            return $rows;
        }

        $rows = $this->rows(DB::table('gunatanah_semasa_shp')->select('semasa', 'jum_km2', 'jum_ha', 'jum_ac', 'jumgs_ha')->distinct('semasa')->get());
        foreach ($rows as &$row) {
            $row['percentage'] = (! empty($row['jumgs_ha']) && ! empty($row['jum_ha']))
                ? round(((float) $row['jum_ha'] / (float) $row['jumgs_ha']) * 100, 2)
                : null;
        }

        return $rows;
    }

    protected function login(array $payload): array
    {
        $email = $payload['email'] ?? '';
        $password = $payload['password'] ?? '';

        $admin = DB::table('administrator.admin_user')->where('email', $email)->first();
        if ($admin && Hash::check($password, $admin->password)) {
            $user = (array) $admin;
            $user['admin'] = true;
            $user['SuAdmin'] = true;
            unset($user['password']);

            return ['status' => true, 'user_details' => $user, 'token' => 'direct-'.Str::random(40)];
        }

        $staff = DB::table('staff.authority_user')
            ->leftJoin('departments', 'authority_user.department_id', '=', 'departments.department_id')
            ->leftJoin('staff.module', 'authority_user.module_id', '=', 'staff.module.module_id')
            ->select(
                'authority_user.user_id', 'username', 'password', 'first_name', 'last_name',
                'mobile_phone', 'authority_user.email', 'category', 'departments.department_name',
                'staff.module.eis', 'staff.module.facility', 'staff.module.license',
                'staff.module.marris', 'staff.module.assessment', 'staff.module.drone'
            )
            ->where('authority_user.email', $email)
            ->first();

        if ($staff && Hash::check($password, $staff->password)) {
            $user = (array) $staff;
            $user['admin'] = ($staff->category ?? '') === 'admin_department';
            $user['eis'] = (bool) ($staff->eis ?? false);
            $user['facility'] = (bool) ($staff->facility ?? false);
            $user['license'] = (bool) ($staff->license ?? false);
            $user['marris'] = (bool) ($staff->marris ?? false);
            $user['assessment'] = (bool) ($staff->assessment ?? false);
            $user['drone'] = (bool) ($staff->drone ?? false);
            unset($user['password']);

            return ['status' => true, 'user_details' => $user, 'token' => 'direct-'.Str::random(40)];
        }

        return ['message' => 'Unauthorized'];
    }

    protected function users(): array
    {
        $staff = $this->rows(
            DB::table('staff.authority_user')
                ->leftJoin('departments', 'authority_user.department_id', '=', 'departments.department_id')
                ->leftJoin('staff.module', 'authority_user.module_id', '=', 'staff.module.module_id')
                ->select(
                    'authority_user.*',
                    'departments.department_name',
                    'staff.module.eis', 'staff.module.facility', 'staff.module.license',
                    'staff.module.marris', 'staff.module.assessment', 'staff.module.drone'
                )
                ->get()
        );

        foreach ($staff as &$user) {
            unset($user['password']);
            foreach (['eis', 'facility', 'license', 'marris', 'assessment', 'drone'] as $flag) {
                $user[$flag] = (bool) ($user[$flag] ?? false);
            }
        }

        return $staff;
    }

    protected function userDetails(string $email): array
    {
        $users = $this->users();
        $match = collect($users)->first(fn ($row) => strcasecmp((string) ($row['email'] ?? ''), $email) === 0);

        return is_array($match) ? $match : [];
    }

    protected function recordActivity(array $payload): array
    {
        $details = $payload['user_details'] ?? $payload;
        DB::table('administrator.audit_trails')->insert([
            'username' => $details['username'] ?? ($payload['username'] ?? ''),
            'email' => $details['email'] ?? ($payload['email'] ?? ''),
            'access_date' => now('Asia/Kuala_Lumpur')->toDateString(),
            'access_time' => now('Asia/Kuala_Lumpur')->format('H:i:s'),
            'activity' => $payload['activity'] ?? '',
            'pbt' => 'Majlis Daerah Batu Gajah',
        ]);

        return ['Message' => 'Activity Recorded'];
    }

    protected function changePassword(array $payload): array
    {
        $email = $payload['email'] ?? '';
        $new = $payload['new_password'] ?? ($payload['password'] ?? '');
        if ($email === '' || $new === '') {
            return ['message' => 'Invalid payload'];
        }

        $hash = Hash::make($new);
        $updated = DB::table('administrator.admin_user')->where('email', $email)->update(['password' => $hash]);
        if (! $updated) {
            $updated = DB::table('staff.authority_user')->where('email', $email)->update(['password' => $hash]);
        }

        return ['message' => $updated ? 'Success' : 'User not found'];
    }

    protected function updateProfile(array $payload): array
    {
        $email = $payload['email'] ?? '';
        $fields = array_filter([
            'first_name' => $payload['first_name'] ?? null,
            'last_name' => $payload['last_name'] ?? null,
            'mobile_phone' => $payload['mobile_phone'] ?? null,
            'username' => $payload['username'] ?? null,
        ], fn ($value) => $value !== null);

        if ($email === '' || $fields === []) {
            return ['message' => 'Invalid payload'];
        }

        $updated = DB::table('administrator.admin_user')->where('email', $email)->update($fields);
        if (! $updated) {
            $updated = DB::table('staff.authority_user')->where('email', $email)->update($fields);
        }

        return ['message' => $updated ? 'Success' : 'User not found'];
    }

    protected function updateUserAccess(array $payload): array
    {
        $staff = DB::table('staff.authority_user')->where('user_id', $payload['user_id'] ?? 0)->first();
        if (! $staff) {
            return ['message' => 'User not found'];
        }

        $flags = [
            'eis' => filter_var($payload['eis'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'facility' => filter_var($payload['facility'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'license' => filter_var($payload['license'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'marris' => filter_var($payload['marris'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'assessment' => filter_var($payload['assessment'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'drone' => filter_var($payload['drone'] ?? false, FILTER_VALIDATE_BOOLEAN),
        ];

        if ($staff->module_id) {
            DB::table('staff.module')->where('module_id', $staff->module_id)->update($flags);
        } else {
            $id = DB::table('staff.module')->insertGetId($flags, 'module_id');
            DB::table('staff.authority_user')->where('user_id', $staff->user_id)->update(['module_id' => $id]);
        }

        return ['message' => 'Success Update'];
    }

    protected function createAdmin(array $payload): array
    {
        DB::table('administrator.admin_user')->insert([
            'username' => $payload['username'] ?? '',
            'password' => Hash::make($payload['password'] ?? Str::random(12)),
            'first_name' => $payload['first_name'] ?? '',
            'last_name' => $payload['last_name'] ?? '',
            'email' => $payload['email'] ?? '',
            'department_id' => $payload['department_id'] ?? null,
            'category' => $payload['category'] ?? 'admin',
        ]);

        return ['message' => 'success created'];
    }

    protected function createStaff(array $payload): array
    {
        $moduleId = DB::table('staff.module')->insertGetId([
            'eis' => filter_var($payload['eis'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'facility' => filter_var($payload['facility'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'license' => filter_var($payload['license'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'marris' => filter_var($payload['marris'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'assessment' => filter_var($payload['assessment'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'drone' => filter_var($payload['drone'] ?? false, FILTER_VALIDATE_BOOLEAN),
        ], 'module_id');

        DB::table('staff.authority_user')->insert([
            'username' => $payload['username'] ?? '',
            'password' => Hash::make($payload['password'] ?? Str::random(12)),
            'first_name' => $payload['first_name'] ?? '',
            'last_name' => $payload['last_name'] ?? '',
            'email' => $payload['email'] ?? '',
            'department_id' => $payload['department_id'] ?? null,
            'category' => $payload['category'] ?? 'authority',
            'mobile_phone' => $payload['mobile_phone'] ?? null,
            'module_id' => $moduleId,
        ]);

        return ['message' => 'success created'];
    }

    protected function deleteUser(array $payload): array
    {
        $email = $payload['email'] ?? '';
        $userId = $payload['user_id'] ?? null;
        $deleted = 0;
        if ($email) {
            $deleted += DB::table('administrator.admin_user')->where('email', $email)->delete();
            $deleted += DB::table('staff.authority_user')->where('email', $email)->delete();
        }
        if ($userId) {
            $deleted += DB::table('staff.authority_user')->where('user_id', $userId)->delete();
        }

        return ['message' => $deleted ? 'deleted' : 'User not found'];
    }
}
