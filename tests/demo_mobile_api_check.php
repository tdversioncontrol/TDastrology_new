<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Middleware\DemoMode;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

config(['app.demo_mode' => true]);
$middleware = new DemoMode();
$cases = [
    ['/api/loginAppUser', 200],
    ['/api/checkContactNoExistForUser', 200],
    ['/api/loginAppAstrologer', 200],
    ['/api/getSystemFlag', 200],
    ['/api/validateSession', 200],
    ['/api/validateSessionForAstrologer', 200],
    ['/api/getProfile', 200],
    ['/api/user/update/1', 403],
    ['/api/user/delete', 403],
];
foreach ($cases as [$uri, $expected]) {
    $request = Request::create($uri, 'POST');
    $route = $app['router']->getRoutes()->match($request);
    $request->setRouteResolver(fn () => $route);
    if (!in_array('demo', $route->gatherMiddleware(), true)) throw new RuntimeException("Demo middleware missing for $uri");
    $response = $middleware->handle($request, fn () => new Response('allowed'));
    if ($response->getStatusCode() !== $expected) throw new RuntimeException("Unexpected status for $uri");
}
echo count($cases)." mobile API route guard checks passed.\n";
