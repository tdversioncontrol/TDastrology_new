<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Middleware\DemoMode;
use Illuminate\Auth\GenericUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

config(['app.demo_mode' => true, 'session.driver' => 'array']);
$guard = Auth::guard('web');
$middleware = new DemoMode();
$next = fn () => new Response('allowed');
$cases = [
    [null, null, 'POST', '/admin/editSystemFlag', 403],
    ['42', null, 'POST', '/admin/editSystemFlag?owner_id=42', 403],
    ['42', 41, 'POST', '/admin/editSystemFlag', 403],
    [null, 42, 'POST', '/admin/editSystemFlag', 403],
    ['0', 0, 'POST', '/admin/editSystemFlag', 403],
    ['042', 42, 'POST', '/admin/editSystemFlag', 403],
    ['42', 42, 'POST', '/admin/editSystemFlag', 200],
    ['42', 42, 'GET', '/admin/customers/9', 200],
    ['42', 42, 'POST', '/api/user/delete', 403],
    ['42', 42, 'GET', '/deleteAccount', 403],
];
foreach ($cases as [$configured, $userId, $method, $uri, $expected]) {
    config(['app.demo_owner_user_id' => $configured]);
    $guard->forgetUser();
    if ($userId !== null) $guard->setUser(new GenericUser(['id' => $userId]));
    $result = $middleware->handle(Request::create($uri, $method), $next)->getStatusCode();
    if ($result !== $expected) throw new RuntimeException("$method $uri: expected $expected, got $result");
}
$guard->forgetUser();
echo count($cases)." owner access checks passed.\n";
