<?php

namespace App\Http\Middleware;

use App\services\InstallationLicense;
use Closure;
use Illuminate\Http\Request;

class RequireInstallationLicense
{
    public function handle(Request $request, Closure $next)
    {
        if (!config('services.license_validator.required', false) || $request->is('install/license')) return $next($request);
        if (app(InstallationLicense::class)->active()) return $next($request);
        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json(['error' => true, 'message' => 'This installation requires license activation.'], 403);
        }
        return redirect()->to(url('/install/license'));
    }
}
