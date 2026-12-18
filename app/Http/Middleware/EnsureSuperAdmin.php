<?php

namespace App\Http\Middleware;

use App\Auth\SmartCityUser;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof SmartCityUser || ! $user->isSuperAdmin()) {
            abort(403, 'Akses pentadbir diperlukan.');
        }

        return $next($request);
    }
}
