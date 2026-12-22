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
    [true, 'GET', '/admin/tickets', 'tickets', 200],
    [true, 'GET', '/admin/course', 'CourseList-list', 200],
    [true, 'GET', '/admin/puja-categories', 'puja-categories-list', 200],
    [true, 'GET', '/admin/training-videos', 'getTrainingVideo', 200],
    [true, 'GET', '/admin/admin/tds-gst/status/1/approve', 'tds-gst.status', 403],
    [true, 'POST', '/admin/add-course', 'addCourse', 403],
    [true, 'POST', '/admin/update-referral-settings', 'update-referral-settings', 403],
    [true, 'GET', '/admin/customers/edit/8', 'edit-customer', 200],
    [true, 'GET', '/admin/customers/add', 'add-customer', 200],
    [true, 'POST', '/admin/customers', 'customers', 200],
    [true, 'GET', '/admin/products/edit/1', 'edit-product', 200],
    [true, 'POST', '/admin/editUserApi', 'editUserApi', 403],
    [true, 'DELETE', '/admin/deleteUser', 'deleteUser', 403],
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
foreach ([['GET', '/admin/astrologers'], ['POST', '/admin/astrologers'], ['GET', '/admin/withdrawalRequests'], ['POST', '/admin/withdrawalRequests'], ['GET', '/admin/teamRole'], ['POST', '/admin/teamRole'], ['GET', '/admin/orders'], ['POST', '/admin/orders'], ['GET', '/admin/setting'], ['GET', '/admin/products'], ['POST', '/admin/products'], ['GET', '/admin/dailyHoroscope'], ['POST', '/admin/dailyHoroscope'], ['GET', '/admin/horoscopeFeedback'], ['POST', '/admin/horoscopeFeedback'], ['GET', '/admin/customers/edit/8'], ['GET', '/admin/customers/add'], ['POST', '/admin/customers'], ['POST', '/admin/editUserApi']] as [$method, $uri]) {
    $request = Request::create($uri, $method);
    $route = $app['router']->getRoutes()->match($request);
    $request->setRouteResolver(fn () => $route);
    $expected = $uri === '/admin/editUserApi' ? 403 : 200;
    if ($middleware->handle($request, $next)->getStatusCode() !== $expected) {
        throw new RuntimeException("Unexpected demo guard response for {$method} {$uri}");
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