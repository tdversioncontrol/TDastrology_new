<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Support\DemoSessionAccess;
use App\Http\Controllers\API\User\ChatRequestController;
use App\Http\Controllers\API\User\CallRequestController;
use Illuminate\Auth\GenericUser;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

config(['app.demo_mode'=>true,'database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:']);
DB::purge('sqlite');
Schema::create('astrologers', function (Blueprint $t) { $t->increments('id'); $t->integer('userId'); });
foreach (['chatrequest','callrequest'] as $table) Schema::create($table, function (Blueprint $t) { $t->increments('id'); $t->integer('userId'); $t->integer('astrologerId'); });
DB::table('astrologers')->insert(['id'=>3,'userId'=>30]);
foreach (['chatrequest','callrequest'] as $table) DB::table($table)->insert(['id'=>5,'userId'=>10,'astrologerId'=>3]);
$guard=Auth::guard('api');
if (DemoSessionAccess::allows('chatrequest',5)) throw new RuntimeException('Anonymous account was allowed');
$guard->setUser(new GenericUser(['id'=>10]));
if (!DemoSessionAccess::allows('chatrequest',5) || DemoSessionAccess::allows('chatrequest',5,true)) throw new RuntimeException('Customer access incorrect');
$guard->setUser(new GenericUser(['id'=>30]));
if (!DemoSessionAccess::allows('chatrequest',5,true) || !DemoSessionAccess::allows('callrequest',5)) throw new RuntimeException('Astrologer access incorrect');
$guard->setUser(new GenericUser(['id'=>99]));
if (DemoSessionAccess::allows('chatrequest',5) || DemoSessionAccess::allows('callrequest',5)) throw new RuntimeException('Unrelated account was allowed');
$chat=(new ChatRequestController())->acceptChatRequest(Request::create('/api/chatRequest/accept','POST',['chatId'=>5]));
$call=(new ReflectionClass(CallRequestController::class))->newInstanceWithoutConstructor()->endCall(Request::create('/api/callRequest/end','POST',['callId'=>5]));
if ($chat->getStatusCode()!==403 || $call->getStatusCode()!==403) throw new RuntimeException('Unrelated account reached a session handler');
echo "Demo session checks distinguish customer, astrologer, unrelated and anonymous accounts.\n";
