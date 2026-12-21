<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Middleware\DemoMode;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Symfony\Component\HttpFoundation\Response;

$middleware = new DemoMode();
$next = fn () => new Response('allowed', 200);
$cases = [
    [false, 'POST', '/admin/editSystemFlag', null, 200],
    [true, 'POST', '/admin/editSystemFlag', null, 403],
    [true, 'GET', '/admin/CallChatDelete', null, 403],
    [true, 'GET', '/deleteAccount', 'front.deleteAccount', 403],
    [true, 'GET', '/sendnotificationjob', null, 403],
    [true, 'POST', '/api/user/delete', null, 403],
    [true, 'POST', '/api/getSystemFlag', null, 403],
    [true, 'GET', '/', 'front.home', 200],
    [true, 'GET', '/admin/dashboard', 'dashboard', 200],
    [true, 'POST', '/admin/loginApi', 'loginApi', 200],
    [true, 'POST', '/verifyOTL', 'front.verifyOTL', 200],
    [true, 'POST', '/api/chatRequest/getIntakeForm', 'api.getUserIntakForm', 200],
];
foreach ($cases as [$enabled, $method, $uri, $name, $expected]) {
    config(['app.demo_mode' => $enabled]);
    $request = Request::create($uri, $method);
    if ($name !== null) {
        $route = new Route($method, ltrim($uri, '/'), ['as' => $name, 'uses' => fn () => null]);
        $request->setRouteResolver(fn () => $route);
    }
    $actual = $middleware->handle($request, $next)->getStatusCode();
    if ($actual !== $expected) {
        fwrite(STDERR, "Failed: {$method} {$uri}, expected {$expected}, got {$actual}\n");
        exit(1);
    }
}
foreach ([['GET', '/'], ['POST', '/admin/loginApi'], ['POST', '/api/chatRequest/getIntakeForm']] as [$method, $uri]) {
    $route = $app['router']->getRoutes()->match(Request::create($uri, $method));
    if (!in_array('demo', $route->gatherMiddleware(), true)) {
        fwrite(STDERR, "Demo guard missing from {$method} {$uri}\n");
        exit(1);
    }
}
echo count($cases) . " demo-mode checks and 3 route registrations passed.\n";