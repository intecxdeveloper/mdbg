<?php

namespace App\Http\Middleware;

use App\Auth\SmartCityUser;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModuleAccess
{
    public function handle(Request $request, Closure $next, string $module): Response
    {
        $user = $request->user();

        if (! $user instanceof SmartCityUser || ! $user->hasModuleAccess($module)) {
            abort(403, 'Anda tidak mempunyai akses kepada modul ini.');
        }

        return $next($request);
    }
}
