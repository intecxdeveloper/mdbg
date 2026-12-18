<?php

namespace App\Http\Controllers;

use App\Services\EisDashboardService;
use App\Services\FacilityDashboardService;
use App\Support\FacilityReportExporter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EisController extends Controller
{
    public function __construct(
        protected EisDashboardService $eisService,
        protected FacilityDashboardService $facilityService
    ) {
    }

    public function index(): View
    {
        $chartData = [
            'eisDashboard' => $this->eisService->getEisDashboard(),
            'assessment' => $this->eisService->getAssessmentData(),
            'license' => $this->eisService->getLicenseData(),
            'statusTaksiran' => $this->eisService->getStatusBayaranTaksiran(),
            'epbtJumlah' => $this->eisService->getJumlahDataEpbt(),
            'epbtBangsa' => $this->eisService->getBangsaEpbt(),
            'epbtKategori' => $this->eisService->getKategoriPelesenEpbt(),
            'epbtPrestasi' => $this->eisService->getPrestasiKutipanLesen(),
            'epbtTaksiran' => $this->eisService->getKutipanTaksiran(),
            'epbtSewaan' => $this->eisService->getKutipanSewaan(),
            'facilityDashboard' => $this->eisService->getFacilityDashboard(),
            'marrisDashboard' => $this->eisService->getMarrisDashboard(),
            'publicLocation' => $this->eisService->getPublicLocation(),
            'papanTanda' => $this->eisService->getPapanTanda(),
            'harta' => $this->eisService->getHarta(),
            'sewaan' => $this->eisService->getSewaan(),
            'gisConfig' => $this->eisService->getGisConfig(),
        ];

        return view('eis.dashboard', compact('chartData'));
    }

    public function report(): View
    {
        $mukimHarta = $this->facilityService->getMukimHarta()['Mukim'] ?? [];
        $mukimSewaan = $this->facilityService->getMukimSewaan()['MukimSewaan'] ?? [];
        $mukim = collect($this->facilityService->getMukim()['Mukim'] ?? [])
            ->reject(fn ($item) => strtoupper((string) ($item['mukim'] ?? '')) === 'KAMPAR')
            ->values()->all();
        $tamanResponse = $this->facilityService->getTaman();
        $taman = $tamanResponse['List_taman'] ?? $tamanResponse['Taman'] ?? $tamanResponse['taman'] ?? $tamanResponse;
        $taman = is_array($taman) ? $taman : [];

        return view('eis.report', compact('mukimHarta', 'mukimSewaan', 'mukim', 'taman'));
    }

    public function reportOptions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'max:60'],
            'primary' => ['nullable', 'string', 'max:255'],
        ]);

        $type = $validated['type'];
        $primary = $validated['primary'] ?? 'Semua';

        if (str_starts_with($type, 'primary_')) {
            return response()->json(['options' => $this->reportTamanOptions(substr($type, 8))]);
        }

        $items = match ($type) {
            'harta' => $this->optionValues($this->facilityService->getJenisHarta($primary), ['jenis_hrt']),
            'sewaan' => $this->optionValues($this->facilityService->getKategoriSewaan($primary), ['kate_sewa']),
            'tanah_lapang' => $this->optionValues($this->facilityService->getStatusWarta($primary), ['sts_warta']),
            'lampu_jalan' => $this->optionValues($this->facilityService->getJenisLampu($primary), ['jns_lampu']),
            'pptnda_arh', 'pptnda_amran' => $this->optionValues($this->facilityService->getKandunganPapanTanda($type, $primary), ['kandungan']),
            'taksiran' => $this->optionValues(
                $this->eisService->postMdbgOptions('/assessment/more_filter_report', ['type' => 'taksiran', 'data' => $primary]),
                ['kate_tak']
            ),
            'cbk' => $this->optionValues(
                $this->eisService->postMdbgOptions('/assessment/more_filter_report', ['type' => 'cbk', 'data' => $primary]),
                ['skate_cbk']
            ),
            'rmh_kedai' => $primary === '__primary__'
                ? $this->optionValues($this->eisService->getMdbgOptions('/license/list_taman_rmhKedai'), ['lok_syrkt'])
                : $this->optionValues($this->eisService->postMdbgOptions('/license/more_filter_laporan_lesen', ['type' => 'rmh_kedai', 'data' => $primary]), ['skate_lsn']),
            'kilang' => $primary === '__primary__'
                ? $this->optionValues($this->eisService->getMdbgOptions('/license/list_mukim_kilang'), ['mukim'], ['kod_muk'])
                : $this->optionValues($this->eisService->postMdbgOptions('/license/more_filter_laporan_lesen', ['type' => 'kilang', 'data' => $primary]), ['lok_syrkt']),
            'kategori_cbk' => $this->optionValues($this->eisService->getMdbgOptions('/assessment/kategori_cbk_data'), ['kate_cbk']),
            'taman_taksiran' => $this->optionValues($this->eisService->getMdbgOptions('/assessment/filtered_tamanPenilaian'), ['nama_tmn'], ['kod_tmn']),
            default => [],
        };

        return response()->json(['options' => $items]);
    }

    public function reportData(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'max:60'],
            'primary' => ['nullable', 'string', 'max:255'],
            'secondary' => ['nullable', 'string', 'max:255'],
        ]);

        $type = $validated['type'];
        $primary = $validated['primary'] ?? 'Semua';
        $secondary = $validated['secondary'] ?? 'Semua';
        $facilityTypes = ['harta', 'sewaan', 'tanah_lapang', 'padang', 'parking', 'lampu_jalan', 'pptnda_arh', 'pptnda_tmn', 'pptnda_amran', 'pptnda_jln'];

        if (in_array($type, $facilityTypes, true)) {
            $payload = ['type' => $type];
            if (in_array($type, ['harta', 'sewaan', 'tanah_lapang'], true)) {
                $payload['mukim'] = $primary;
            } else {
                $payload['tmn'] = $primary;
            }
            $payload[match ($type) {
                'harta' => 'jenisHarta',
                'sewaan' => 'kategoriSewa',
                'tanah_lapang' => 'status',
                'lampu_jalan' => 'jenisLampu',
                'pptnda_arh', 'pptnda_amran' => 'kandungan',
                default => 'filter',
            }] = $secondary;

            $proxy = Request::create('/facility/report/data', 'POST', $payload);
            $proxy->setUserResolver(fn () => $request->user());
            $response = app(FacilityController::class)->reportData($proxy);
            return response()->json($response->getData(true));
        }

        $response = match ($type) {
            'bonggol', 'jalan_marris', 'tmn' => $this->facilityService->getMarrisReport(['type' => $type, 'tmn' => $primary === 'Semua' ? '00' : $primary]),
            'gunatnh' => $this->eisService->getEisReport(['type' => $type, 'gunaTanahType' => $primary, 'zoningType' => $primary]),
            'taksiran' => $this->eisService->getAssessmentReport(['type' => $type, 'tmn' => $primary, 'data' => $secondary]),
            'cbk' => $this->eisService->getAssessmentReport(['type' => $type, 'kategori' => $primary, 'data' => $secondary]),
            'rmh_kedai' => $this->eisService->getLicenseReport(['type' => $type, 'reportType' => $type, 'location' => $primary, 'subkategori' => $secondary]),
            'kilang' => $this->eisService->getLicenseReport(['type' => $type, 'reportType' => $type, 'mukim' => $primary, 'lokasiKilang' => $secondary]),
            'tanah_lot', 'gerai', 'bengkel', 'rumah_sesebuah', 'stesen_minyak', 'lainlain', 'kiosk'
                => $this->eisService->getLicenseReport(['type' => $type, 'reportType' => $type]),
            default => [],
        };

        $rows = $response['result'] ?? $response['Report'] ?? $response['pelesenan'] ?? $response;
        $rows = is_array($rows) && array_is_list($rows) ? $rows : [];
        $rows = collect($rows)->map(fn ($row) => collect($row)->map(
            fn ($value) => $value === null || $value === '' ? 'N/A' : $value
        )->all())->values()->all();

        return response()->json(['result' => $rows]);
    }

    public function reportExport(Request $request, string $format)
    {
        abort_unless(in_array($format, ['pdf', 'excel'], true), 404);

        $validated = $request->validate([
            'reportLabel' => ['required', 'string', 'max:150'],
            'rows' => ['required', 'array', 'max:12000'],
            'headers' => ['required', 'array'],
            'headers.*' => ['string', 'max:150'],
            'total' => ['required', 'numeric'],
        ]);
        $filename = 'Laporan-EIS-' . str($validated['reportLabel'])->slug() . ($format === 'pdf' ? '.pdf' : '.xlsx');
        $binary = $format === 'pdf'
            ? FacilityReportExporter::pdf($validated['reportLabel'], $validated['headers'], $validated['rows'], $validated['total'])
            : FacilityReportExporter::xlsx($validated['reportLabel'], $validated['headers'], $validated['rows'], $validated['total']);

        return response($binary, 200, [
            'Content-Type' => $format === 'pdf' ? 'application/pdf' : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    private function optionValues(array $response, array $labelKeys, ?array $valueKeys = null): array
    {
        $lists = collect($response)->filter(fn ($value) => is_array($value))->values();
        $rows = array_is_list($response) ? $response : ($lists->first() ?? []);
        if (! is_array($rows)) {
            return [];
        }

        return collect($rows)->map(function ($item) use ($labelKeys, $valueKeys) {
            if (! is_array($item)) {
                return filled($item) ? ['label' => (string) $item, 'value' => (string) $item] : null;
            }
            $label = collect($labelKeys)->map(fn ($key) => $item[$key] ?? null)->first(fn ($value) => filled($value));
            $value = collect($valueKeys ?? $labelKeys)->map(fn ($key) => $item[$key] ?? null)->first(fn ($entry) => filled($entry));
            return filled($value) ? ['label' => (string) ($label ?? $value), 'value' => (string) $value] : null;
        })->filter()->unique('value')->values()->all();
    }

    private function reportTamanOptions(string $type): array
    {
        $facilityTypes = ['padang', 'parking'];
        $response = in_array($type, $facilityTypes, true)
            ? $this->facilityService->getFacilityReport(['type' => $type, 'tmn' => '00'])
            : $this->facilityService->getMarrisReport(['type' => $type, 'tmn' => '00']);
        $rows = $response['result'] ?? $response;
        $rows = is_array($rows) ? $rows : [];
        $codes = collect($rows)->map(fn ($item) => $type === 'tmn'
            ? ($item['kod_tmn'] ?? $item['kod_taman'] ?? null)
            : ($item['kod_taman'] ?? $item['kod_tmn'] ?? null)
        )->filter()->map(fn ($value) => (string) $value)->unique();
        $names = collect($rows)->map(fn ($item) => $item['nama_tmn'] ?? $item['nam_tmn'] ?? null)->filter()->map(fn ($value) => strtoupper((string) $value))->unique();
        $tamanResponse = $this->facilityService->getTaman();
        $taman = $tamanResponse['List_taman'] ?? $tamanResponse['Taman'] ?? $tamanResponse['taman'] ?? $tamanResponse;

        return collect(is_array($taman) ? $taman : [])->filter(function ($item) use ($codes, $names) {
            return $codes->contains((string) ($item['kod_taman'] ?? $item['kod_tmn'] ?? ''))
                || $names->contains(strtoupper((string) ($item['name_taman'] ?? $item['nama_tmn'] ?? '')));
        })->map(fn ($item) => [
            'label' => (string) ($item['name_taman'] ?? $item['nama_tmn'] ?? 'N/A'),
            'value' => (string) ($item['kod_taman'] ?? $item['kod_tmn'] ?? $item['name_taman'] ?? $item['nama_tmn'] ?? ''),
        ])->filter(fn ($item) => filled($item['value']))->unique('value')->values()->all();
    }
}
