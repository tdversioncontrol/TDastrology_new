<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\API\User\ChatRequestController;
use Illuminate\Auth\GenericUser;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

config(['app.demo_mode'=>true,'database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:']);
DB::purge('sqlite');
Schema::create('intakeform', function (Blueprint $t) {
    $t->increments('id');
    foreach (['name','phoneNumber','countryCode','gender','birthDate','birthTime','birthPlace','maritalStatus','occupation','topicOfConcern','partnerName','partnerBirthDate','partnerBirthTime','partnerBirthPlace','longitude','latitude','timezone'] as $field) $t->string($field)->nullable();
    $t->integer('userId')->nullable();
});
$guard=Auth::guard('api');
$controller=new ChatRequestController();
$request=Request::create('/api/chatRequest/addIntakeForm','POST',['name'=>'Demo','phoneNumber'=>'123','userId'=>2]);
$app->instance('request',$request);
$response=$controller->intakeForm($request);
if ($response->getStatusCode() !== 401 || DB::table('intakeform')->count() !== 0) throw new RuntimeException('Unauthenticated write was not denied');
$guard->setUser(new GenericUser(['id'=>1]));
$response=$controller->intakeForm($request);
if ($response->getStatusCode() !== 200 || (int)DB::table('intakeform')->value('userId') !== 1) throw new RuntimeException('Intake was not restricted to the signed-in account');
echo "Demo intake rejects anonymous writes and uses the authenticated user ID.\n";
