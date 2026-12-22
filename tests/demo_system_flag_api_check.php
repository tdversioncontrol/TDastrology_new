<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\API\User\SystemFlagController;
use App\Http\Middleware\DemoMode;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'session.driver' => 'array', 'app.demo_mode' => true]);
DB::purge('sqlite');
Schema::create('systemflag', function (Blueprint $table) {
    $table->increments('id');
    $table->string('name');
    $table->string('value')->nullable();
});
DB::table('systemflag')->insert([
    ['name' => 'AppName', 'value' => 'Demo App'],
    ['name' => 'AdminLogo', 'value' => 'logo.png'],
    ['name' => 'AgoraAppId', 'value' => 'demo-public-app-id'],
    ['name' => 'AgoraAppCertificate', 'value' => 'sensitive-certificate'],
    ['name' => 'AstrologyApiKey', 'value' => 'sensitive-test-value'],
    ['name' => 'UnknownFutureSecret', 'value' => 'another-sensitive-value'],
]);
$request = Request::create('/api/getSystemFlag', 'POST', ['token' => '']);
$route = $app['router']->getRoutes()->match($request);
$request->setRouteResolver(fn () => $route);
$response = (new DemoMode())->handle($request, fn ($req) => (new SystemFlagController())->getSystemFlag($req));
if ($response->getStatusCode() !== 200) throw new RuntimeException('Settings API was blocked.');
$data = $response->getData(true);
$names = array_column($data['recordList'], 'name');
sort($names);
if ($names !== ['AdminLogo', 'AgoraAppId', 'AppName']) throw new RuntimeException('Demo settings contained unexpected fields.');
if (str_contains($response->getContent(), 'sensitive-test-value') || str_contains($response->getContent(), 'another-sensitive-value') || str_contains($response->getContent(), 'sensitive-certificate')) throw new RuntimeException('Secret leaked.');
$write = Request::create('/api/user/delete', 'POST');
if ((new DemoMode())->handle($write, fn () => response('allowed'))->getStatusCode() !== 403) throw new RuntimeException('Write API was allowed.');
echo "Demo settings API returns public fields; secrets and write API remain blocked.\n";
