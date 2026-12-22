<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Middleware\DemoMode;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

config(['app.demo_mode' => true]);
$cases = [
    ['POST', '/api/astrologerVerify/update/1'],
    ['GET', '/sendnotificationjob'],
];
foreach ($cases as [$method, $uri]) {
    $request = Request::create($uri, $method);
    $route = $app['router']->getRoutes()->match($request);
    $request->setRouteResolver(fn () => $route);
    if (!in_array('demo', $route->gatherMiddleware(), true)) throw new RuntimeException("Demo middleware missing: $uri");
    $invoked = false;
    $response = (new DemoMode())->handle($request, function () use (&$invoked) { $invoked = true; return new Response('allowed'); });
    if ($invoked || $response->getStatusCode() !== 403) throw new RuntimeException("Sensitive action was not blocked: $uri");
}
echo "Shared verification and queue actions remain blocked in demo mode.\n";
