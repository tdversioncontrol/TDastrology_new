<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\API\User\UserController;
use App\Http\Middleware\DemoMode;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'app.demo_mode' => true]);
DB::purge('sqlite');
Schema::create('users', function (Blueprint $t) { $t->increments('id'); $t->string('name'); $t->string('countryCode'); $t->string('profile')->nullable(); $t->softDeletes(); });
Schema::create('user_wallets', function (Blueprint $t) { $t->increments('id'); $t->integer('userId'); $t->integer('amount'); });
Schema::create('systemflag', function (Blueprint $t) { $t->increments('id'); $t->string('name'); $t->string('value'); $t->string('valueType')->nullable(); });
DB::table('users')->insert(['id' => 1, 'name' => 'Demo User', 'countryCode' => '+91']);
DB::table('systemflag')->insert([
    ['name' => 'AppName', 'value' => 'Demo App'],
    ['name' => 'AstrologyApiKey', 'value' => 'sensitive-value'],
]);
$request = Request::create('/api/getProfile', 'POST');
$guard = Auth::guard('api');
$guard->setUser(new Illuminate\Auth\GenericUser(['id' => 1]));
$response = (new DemoMode())->handle($request, fn ($req) => (new UserController())->getProfile($req));
$data = $response->getData(true);
if ($response->getStatusCode() !== 200 || ($data['data']['name'] ?? null) !== 'Demo User') throw new RuntimeException('Authenticated profile did not load: '.$response->getContent());
if (array_column($data['data']['systemFlag'], 'name') !== ['AppName'] || str_contains($response->getContent(), 'sensitive-value')) throw new RuntimeException('Profile leaked secret settings.');
$guard->forgetUser();
$request = Request::create('/api/getProfile', 'POST');
$app->instance('request', $request);
$response = (new UserController())->getProfile($request);
if ($response->getStatusCode() !== 401) throw new RuntimeException('Profile allowed an unauthenticated request.');
echo "Demo profile filters secrets and requires authentication.\n";
