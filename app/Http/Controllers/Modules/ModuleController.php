<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Services\MdbgSummaryService;
use App\Services\SmartCityAuthService;
use Illuminate\View\View;

abstract class ModuleController extends Controller
{
    public function __construct(
        protected SmartCityAuthService $authService,
        protected MdbgSummaryService $summary,
    ) {}

    abstract protected function moduleKey(): string;

    protected function meta(): array
    {
        return config('modules.'.$this->moduleKey(), []);
    }

    protected function render(string $view, string $tab, array $data = []): View
    {
        $this->authService->recordActivity('Access '.$this->meta()['title'].' — '.ucfirst($tab));

        return view($view, array_merge([
            'moduleMeta' => $this->meta(),
            'activeTab' => $tab,
            'mdbgSummary' => $this->summary->get(),
        ], $data));
    }
}
