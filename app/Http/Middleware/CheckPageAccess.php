<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Closure;

class CheckPageAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $routeName = optional($request->route())->getName();

        // If route has no name, we cannot check it against adminpages usually
        if (!$routeName) {
            return $next($request);
        }

        // Cache admin pages lookup for 1 hour to avoid repeated queries
        $cacheKey = 'adminpage_route_' . $routeName;
        $page = cache()->remember($cacheKey, 3600, function () use ($routeName) {
            return DB::table('adminpages')->where('route', $routeName)->first();
        });

        // If the route is not in adminpages, we assume it's not subject to this specific sidebar permission logic
        if (!$page) {
            return $next($request);
        }

        $user = Auth::guard('web')->user();
        if (!$user) {
            // Should be handled by 'auth' middleware usually, but if not:
            return redirect()->route('login.index');
        }

        // Read the assigned role on each request so role edits and revocations
        // apply immediately, including to users with an existing session.
        $teamMember = DB::table('teammember')->where('userId', $user->id)->first();
        if ($teamMember) {
            $allowed = DB::table('rolepages')
                ->where('teamRoleId', $teamMember->teamRoleId)
                ->where('adminPageId', $page->id)
                ->exists();
            if (!$allowed) {
                return redirect()->route('no.permission');
            }
        }
        // If NOT a team member (e.g. Super Admin), they have full access

        return $next($request);
    }
}
