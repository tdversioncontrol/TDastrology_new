<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Middleware\DemoMode;
use Illuminate\Auth\GenericUser;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

config(['app.demo_mode' => true, 'app.demo_owner_user_id' => 1, 'session.driver' => 'array']);
$guard = Auth::guard('web');
$middleware = new DemoMode();
$next = fn () => new Response('allowed');
$cases = [
    [null, 2, 'POST', '/admin/editUserApi', null, 403],
    [2, 2, 'GET', '/admin/customers', 'customers', 200],
    [2, 2, 'POST', '/admin/editUserApi', null, 403],
    [2, 3, 'POST', '/admin/editUserApi', null, 200],
    [2, 1, 'POST', '/admin/editUserApi', null, 200],
    [1, 1, 'POST', '/admin/editUserApi', null, 403],
    ['02', 3, 'POST', '/admin/editUserApi', null, 403],
    [2, null, 'POST', '/admin/loginApi', null, 200],
    [2, 2, 'POST', '/api/user/update/1', null, 403],
];
foreach ($cases as [$demoId, $userId, $method, $uri, $name, $expected]) {
    config(['app.demo_admin_user_id' => $demoId]);
    $guard->forgetUser();
    if ($userId !== null) $guard->setUser(new GenericUser(['id' => $userId]));
    $request = Request::create($uri, $method);
    if ($name !== null) {
        $route = new Route($method, ltrim($uri, '/'), ['as' => $name, 'uses' => fn () => null]);
        $request->setRouteResolver(fn () => $route);
    }
    $actual = $middleware->handle($request, $next)->getStatusCode();
    if ($actual !== $expected) throw new RuntimeException("$method $uri for user $userId: expected $expected, got $actual");
}
$guard->forgetUser();
echo count($cases)." designated demo-admin checks passed.\n";