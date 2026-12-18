<?php

namespace App\Http\Controllers;

use App\Services\AdminApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class AdminController extends Controller
{
    public function __construct(private readonly AdminApiService $service)
    {
    }

    public function index(): View
    {
        $apiError = null;

        try {
            $auditRecords = collect($this->service->auditTrail())
                ->sortByDesc(fn ($row) => ($row['access_date'] ?? '').' '.($row['access_time'] ?? ''))
                ->values();
            $auditLoginCount = $auditRecords->count();
            $auditTodayCount = $auditRecords
                ->where('access_date', now()->toDateString())
                ->count();
            $auditPeriodStats = $this->buildAuditPeriodStats($auditRecords);
            $users = collect($this->service->users())->map(function ($user) {
                return [
                    'user_id' => $user['user_id'] ?? null,
                    'username' => $user['username'] ?? 'N/A',
                    'name' => $user['first_name'] ?? $user['last_name'] ?? 'N/A',
                    'email' => $user['email'] ?? 'N/A',
                    'phone' => $user['mobile_phone'] ?? $user['contact_no'] ?? 'N/A',
                    'category' => $user['category'] ?? 'authority',
                    'department_id' => $user['department_id'] ?? null,
                    'department' => data_get($user, 'staff_dept.0.department_name', 'N/A'),
                    'access' => [
                        (bool) ($user['assessment'] ?? false),
                        (bool) ($user['facility'] ?? false),
                        (bool) ($user['drone'] ?? false),
                        (bool) ($user['license'] ?? false),
                        (bool) ($user['marris'] ?? false),
                        (bool) ($user['eis'] ?? false),
                    ],
                ];
            })->values();
            $departments = collect($this->service->departments())->where('active', true)->values();
        } catch (Throwable $exception) {
            report($exception);
            $auditRecords = collect();
            $auditLoginCount = 0;
            $auditTodayCount = 0;
            $auditPeriodStats = $this->buildAuditPeriodStats(collect());
            $users = collect();
            $departments = collect();
            $apiError = 'Data pentadbir tidak dapat dimuatkan daripada API buat masa ini.';
        }

        return view('admin.dashboard', compact(
            'auditRecords',
            'auditLoginCount',
            'auditTodayCount',
            'auditPeriodStats',
            'users',
            'departments',
            'apiError'
        ));
    }

    public function updateAccess(Request $request, int $user): JsonResponse
    {
        $validated = $request->validate([
            'assessment' => ['required', 'boolean'],
            'facility' => ['required', 'boolean'],
            'drone' => ['required', 'boolean'],
            'license' => ['required', 'boolean'],
            'marris' => ['required', 'boolean'],
            'eis' => ['required', 'boolean'],
        ]);

        return response()->json($this->service->updateAccess([
            'user_id' => $user,
            ...$validated,
        ]));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'department_id' => ['nullable'],
            'category' => ['required', 'string', 'max:50'],
            'assessment' => ['required', 'boolean'],
            'facility' => ['required', 'boolean'],
            'drone' => ['required', 'boolean'],
            'license' => ['required', 'boolean'],
            'marris' => ['required', 'boolean'],
            'eis' => ['required', 'boolean'],
        ]);

        $nameParts = preg_split('/\s+/', trim($validated['name']), 2) ?: [trim($validated['name'])];
        $category = $this->normalizeCategory($validated['category']);

        try {
            return response()->json($this->service->createAccount([
                'username' => $validated['username'],
                'password' => $validated['password'],
                'first_name' => $nameParts[0] ?: $validated['username'],
                'last_name' => $nameParts[1] ?? '',
                'email' => $validated['email'],
                'mobile_phone' => $validated['phone'] ?? '',
                'department_id' => $validated['department_id'] ?: null,
                'category' => $category,
                'assessment' => $validated['assessment'] ? 1 : 0,
                'facility' => $validated['facility'] ? 1 : 0,
                'drone' => $validated['drone'] ? 1 : 0,
                'license' => $validated['license'] ? 1 : 0,
                'marris' => $validated['marris'] ? 1 : 0,
                'eis' => $validated['eis'] ? 1 : 0,
            ]));
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => $exception->getMessage() ?: 'Gagal menambah pengguna.',
            ], 422);
        }
    }

    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'user_id' => ['nullable'],
            'username' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            return response()->json($this->service->deleteAccount($validated));
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => $exception->getMessage() ?: 'Gagal memadam pengguna.',
            ], 422);
        }
    }

    private function normalizeCategory(string $role): string
    {
        $role = strtolower(trim($role));

        return match ($role) {
            'jabatan admin penguatkuasa', 'admin jabatan', 'admin_department' => 'admin_department',
            'pengguna modul', 'pengguna', 'authority' => 'authority',
            'pelawat', 'visitor' => 'visitor',
            'admin', 'suadmin' => $role,
            default => 'authority',
        };
    }

    /**
     * Build login stats + chart series for dashboard period filters.
     *
     * @param  \Illuminate\Support\Collection<int, array<string, mixed>>  $auditRecords
     * @return array<string, mixed>
     */
    private function buildAuditPeriodStats($auditRecords): array
    {
        $today = now()->startOfDay();
        $dates = $auditRecords
            ->map(fn ($row) => trim((string) ($row['access_date'] ?? '')))
            ->filter(fn ($date) => $date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date))
            ->values();

        $byDay = $dates->countBy()->all();

        $countBetween = function (string $from, string $to) use ($byDay): int {
            $total = 0;
            foreach ($byDay as $date => $count) {
                if ($date >= $from && $date <= $to) {
                    $total += (int) $count;
                }
            }

            return $total;
        };

        $seriesBetween = function (string $from, string $to, string $format = 'd/m') use ($byDay): array {
            $points = [];
            $cursor = \Carbon\Carbon::createFromFormat('Y-m-d', $from)->startOfDay();
            $end = \Carbon\Carbon::createFromFormat('Y-m-d', $to)->startOfDay();

            while ($cursor->lte($end)) {
                $key = $cursor->toDateString();
                $points[] = [
                    'label' => $cursor->format($format),
                    'value' => (int) ($byDay[$key] ?? 0),
                ];
                $cursor->addDay();
            }

            return $points;
        };

        $todayKey = $today->toDateString();
        $sevenFrom = $today->copy()->subDays(6)->toDateString();
        $monthFrom = $today->copy()->startOfMonth()->toDateString();
        $monthTo = $today->toDateString();

        $byMonth = [];
        foreach ($byDay as $date => $count) {
            $monthKey = substr($date, 0, 7);
            $byMonth[$monthKey] = ($byMonth[$monthKey] ?? 0) + (int) $count;
        }
        ksort($byMonth);

        $allSeries = [];
        foreach ($byMonth as $monthKey => $value) {
            $allSeries[] = [
                'label' => \Carbon\Carbon::createFromFormat('Y-m', $monthKey)->format('M Y'),
                'value' => $value,
            ];
        }

        // Keep chart readable for all-time — last 12 months if longer history exists.
        if (count($allSeries) > 12) {
            $allSeries = array_slice($allSeries, -12);
        }

        return [
            'today' => [
                'label' => 'Hari Ini',
                'logins' => (int) ($byDay[$todayKey] ?? 0),
                'series' => [
                    ['label' => $today->format('d/m'), 'value' => (int) ($byDay[$todayKey] ?? 0)],
                ],
            ],
            '7days' => [
                'label' => '7 Hari',
                'logins' => $countBetween($sevenFrom, $todayKey),
                'series' => $seriesBetween($sevenFrom, $todayKey, 'd/m'),
            ],
            'month' => [
                'label' => 'Bulan Ini',
                'logins' => $countBetween($monthFrom, $monthTo),
                'series' => $seriesBetween($monthFrom, $monthTo, 'd'),
            ],
            'all' => [
                'label' => 'Semua',
                'logins' => $dates->count(),
                'series' => $allSeries !== [] ? $allSeries : [
                    ['label' => 'Tiada data', 'value' => 0],
                ],
            ],
        ];
    }
}
