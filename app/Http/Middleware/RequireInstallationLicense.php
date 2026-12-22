<?php

namespace App\Http\Middleware;

use App\Services\InstallationLicense;
use Closure;
use Illuminate\Http\Request;

class RequireInstallationLicense
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('install/license') || app(InstallationLicense::class)->active()) return $next($request);
        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json(['error' => true, 'message' => 'This installation requires license activation.'], 403);
        }
        return redirect()->to(url('/install/license'));
    }
}
