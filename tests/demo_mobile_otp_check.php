<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\API\Astrologer\AstrologerController;
use App\Http\Middleware\DemoMode;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

config(['app.demo_mode' => true, 'database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
DB::purge('sqlite');
Schema::create('users', function (Blueprint $t) { $t->increments('id'); $t->string('contactNo'); $t->string('email')->nullable(); $t->boolean('isDelete')->default(false); });
Schema::create('user_roles', function (Blueprint $t) { $t->integer('userId'); $t->integer('roleId'); });
Schema::create('astrologers', function (Blueprint $t) { $t->increments('id'); $t->string('contactNo'); $t->string('email')->nullable(); $t->boolean('isDelete')->default(false); $t->boolean('isVerified')->default(false); });
DB::table('users')->insert(['id'=>1, 'contactNo'=>'9595959595', 'email'=>'customer@example.test', 'isDelete'=>false]);
DB::table('user_roles')->insert(['userId'=>1, 'roleId'=>3]);
DB::table('astrologers')->insert(['contactNo'=>'9494949494', 'email'=>'astro@example.test', 'isDelete'=>false, 'isVerified'=>true]);
$cases = [
    [['fromApp'=>'user','type'=>'login','contactNo'=>'9595959595'], 200],
    [['fromApp'=>'astrologer','type'=>'login','contactNo'=>'9494949494'], 200],
    [['fromApp'=>'user','type'=>'login','contactNo'=>'1234567890'], 403],
    [['fromApp'=>'user','type'=>'register','contactNo'=>'9595959595'], 403],
    [['fromApp'=>'astrologer','type'=>'register','contactNo'=>'9494949494'], 403],
];
foreach ($cases as [$data, $expected]) {
    $request = Request::create('/api/checkContactNoExistForUser', 'POST', $data);
    $route = $app['router']->getRoutes()->match($request);
    $request->setRouteResolver(fn () => $route);
    $response = (new DemoMode())->handle($request, fn ($req) => (new AstrologerController())->checkContactNoExistForUser($req));
    if ($response->getStatusCode() !== $expected) throw new RuntimeException('Unexpected OTP response: '.$response->getStatusCode());
}
echo count($cases)." demo mobile OTP checks passed; no SMS was sent.\n";
