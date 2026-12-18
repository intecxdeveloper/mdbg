<?php

namespace App\Http\Controllers;

use App\Auth\SmartCityUser;
use App\Services\SmartCityAuthService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected SmartCityAuthService $authService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user instanceof SmartCityUser) {
            $user = $this->authService->syncModuleAccess($user);
            // Keep Auth guard user in sync for this request.
            $request->session()->put('smartcity.user', $user->getAttributes());
        }

        $this->authService->recordActivity('Access Module Picker');

        $moduleCatalog = [
            [
                'key' => 'eis',
                'route' => 'eis',
                'title' => 'EIS MDBG',
                'description' => 'Executive Information System',
                'card' => 'module-card-eis',
                'icon' => 'images/modules/eis.svg',
            ],
            [
                'key' => 'facility',
                'route' => 'facility',
                'title' => 'Smart Facility',
                'description' => 'Facility & Asset Management',
                'card' => 'module-card-facility',
                'icon' => 'images/modules/facility.svg',
            ],
            [
                'key' => 'license',
                'route' => 'license',
                'title' => 'Smart License',
                'description' => 'Licensing & Permit Services',
                'card' => 'module-card-license',
                'icon' => 'images/modules/license.svg',
            ],
            [
                'key' => 'marris',
                'route' => 'emarris',
                'title' => 'eMARRIS',
                'description' => 'Road & Infrastructure Monitoring',
                'card' => 'module-card-marris',
                'icon' => 'images/modules/marris.svg',
            ],
            [
                'key' => 'assessment',
                'route' => 'smartassessment',
                'title' => 'Smart Assessment',
                'description' => 'Property Assessment & Valuation',
                'card' => 'module-card-assessment',
                'icon' => 'images/modules/assessment.svg',
            ],
            [
                'key' => 'drone',
                'route' => 'dronedata',
                'title' => 'Drone Data',
                'description' => 'Aerial Survey & Mapping',
                'card' => 'module-card-drone',
                'icon' => 'images/modules/drone.svg',
            ],
        ];

        $isSuperAdmin = $user instanceof SmartCityUser && $user->isSuperAdmin();

        $modules = collect($moduleCatalog)
            ->filter(function (array $module) use ($user, $isSuperAdmin) {
                if ($isSuperAdmin) {
                    return true;
                }

                return $user instanceof SmartCityUser && $user->hasModuleAccess($module['key']);
            })
            ->values()
            ->all();

        return view('dashboard', [
            'modules' => $modules,
            'isSuperAdmin' => $isSuperAdmin,
            'userName' => $user instanceof SmartCityUser ? $user->displayName() : ($user->name ?? 'Pengguna'),
        ]);
    }
}
