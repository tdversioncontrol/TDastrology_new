<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\Admin\LoginController;
use App\Http\Middleware\DemoMode;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

config(['app.demo_mode' => true, 'app.demo_owner_user_id' => null, 'session.driver' => 'array', 'database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
DB::purge('sqlite');
Schema::create('users', function (Blueprint $table) {
    $table->increments('id'); $table->string('email'); $table->string('password'); $table->boolean('isDelete')->default(false);
});
Schema::create('teammember', function (Blueprint $table) {
    $table->increments('id'); $table->unsignedInteger('userId'); $table->unsignedInteger('teamRoleId');
});
DB::table('users')->insert(['id' => 1, 'email' => 'owner@example.test', 'password' => Hash::make('test-password'), 'isDelete' => false]);
session()->start();
$request = Request::create('/admin/loginApi', 'POST', ['email' => 'owner@example.test', 'password' => 'test-password']);
$route = $app['router']->getRoutes()->match($request);
$request->setRouteResolver(fn () => $route);
$response = (new DemoMode())->handle($request, fn ($req) => (new LoginController())->loginApi($req));
$data = $response->getData(true);
if (($data['success'] ?? null) !== 'Login Success' || Auth::guard('web')->id() !== 1) throw new RuntimeException('Demo admin login failed: '.json_encode($data));
echo "Admin login succeeds with demo mode enabled for an existing owner account.\n";
