<?php

namespace App\Http\Controllers;

use App\Services\SmartLicenseService;
use App\Support\FacilityReportExporter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SmartLicenseController extends Controller
{
    public function __construct(
        protected SmartLicenseService $service
    ) {
    }

    public function index(): View
    {
        return view('license.dashboard', [
            'licenseData' => $this->service->getDashboardData(),
        ]);
    }

    public function gis(): View
    {
        return view('license.gis', [
            'licenseData' => $this->service->getGisData(),
        ]);
    }

    public function report(): View
    {
        return view('license.report', [
            'licenseData' => $this->service->getDashboardData(),
        ]);
    }

    public function reportOptions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:kilang,rmh_kedai'],
            'primary' => ['nullable', 'string', 'max:255'],
        ]);
        $primary = $validated['primary'] ?? '__primary__';

        $response = match ($validated['type']) {
            'kilang' => $primary === '__primary__'
                ? $this->service->getMdbgOptions('/license/list_mukim_kilang')
                : $this->service->postMdbgOptions('/license/more_filter_laporan_lesen', ['type' => 'kilang', 'data' => $primary]),
            'rmh_kedai' => $primary === '__primary__'
                ? $this->service->getMdbgOptions('/license/list_taman_rmhKedai')
                : $this->service->postMdbgOptions('/license/more_filter_laporan_lesen', ['type' => 'rmh_kedai', 'data' => $primary]),
        };
        $rows = collect($response)->first(fn ($value) => is_array($value)) ?? [];
        $options = collect($rows)->map(function ($item) use ($validated, $primary) {
            if ($validated['type'] === 'kilang' && $primary === '__primary__') {
                return ['label' => $item['mukim'] ?? null, 'value' => $item['kod_muk'] ?? null];
            }
            $key = $validated['type'] === 'rmh_kedai' && $primary !== '__primary__' ? 'skate_lsn' : 'lok_syrkt';
            $value = isset($item[$key]) ? trim((string) $item[$key]) : null;
            return filled($value) ? ['label' => $value, 'value' => $value] : null;
        })->filter()->unique('value')->values()->all();

        return response()->json(['options' => $options]);
    }

    public function reportData(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:tanah_lot,gerai,bengkel,rumah_sesebuah,stesen_minyak,kilang,lainlain,rmh_kedai,kiosk'],
            'primary' => ['nullable', 'string', 'max:255'],
            'secondary' => ['nullable', 'string', 'max:255'],
        ]);
        $payload = [
            'type' => $validated['type'],
            'reportType' => $this->reportTypeLabel($validated['type']),
        ];
        if ($validated['type'] === 'kilang') {
            $payload += ['mukim' => $validated['primary'] ?? 'Semua', 'lokasiKilang' => $validated['secondary'] ?? 'Semua'];
        } elseif ($validated['type'] === 'rmh_kedai') {
            $payload += ['location' => $validated['primary'] ?? 'Semua', 'subkategori' => $validated['secondary'] ?? 'Semua'];
        }
        $response = $this->service->getLicenseReport($payload);
        $rows = $response['pelesenan'] ?? [];

        return response()->json(['result' => collect($rows)->map(fn ($row) => [
            'kategori_lesen' => $this->reportValue($row['kate_lsn'] ?? null),
            'subkategori_lesen' => $this->reportValue($row['skate_lsn'] ?? null),
            'no_akaun' => $this->reportValue($row['no_akaun'] ?? null),
            'nama_syarikat' => $this->reportValue($row['nam_syrkt'] ?? null),
            'keterangan_lesen' => $this->reportValue($row['kete_lesen'] ?? null),
            'lokasi_syarikat' => $this->reportValue($row['lok_syrkt'] ?? null),
            'total' => is_numeric($row['total'] ?? null) ? (int) $row['total'] : 1,
        ])->values()->all()]);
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
        $binary = $format === 'pdf'
            ? FacilityReportExporter::pdf($validated['reportLabel'], $validated['headers'], $validated['rows'], $validated['total'])
            : FacilityReportExporter::xlsx($validated['reportLabel'], $validated['headers'], $validated['rows'], $validated['total']);
        $extension = $format === 'pdf' ? 'pdf' : 'xlsx';

        return response($binary, 200, [
            'Content-Type' => $format === 'pdf' ? 'application/pdf' : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="Laporan-Smart-License.'.$extension.'"',
        ]);
    }

    private function reportValue(mixed $value): mixed
    {
        return $value === null || trim((string) $value) === '' ? 'N/A' : $value;
    }

    private function reportTypeLabel(string $type): string
    {
        return match ($type) {
            'tanah_lot' => 'Tanah Lot Kosong',
            'gerai' => 'Gerai',
            'bengkel' => 'Bengkel',
            'rumah_sesebuah' => 'Rumah Sesebuah',
            'stesen_minyak' => 'Stesen Minyak',
            'kilang' => 'Kilang',
            'lainlain' => 'Lain-lain',
            'rmh_kedai' => 'Rumah Kedai',
            'kiosk' => 'Kiosk',
        };
    }
}
