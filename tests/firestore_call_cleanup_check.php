<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Support\FirestoreChatCleanup;
use App\Http\Controllers\API\User\CallRequestController;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

function verifyCall($condition, $message) {
    if (!$condition) { throw new RuntimeException($message); }
}

$requests = [];
$stack = HandlerStack::create(new MockHandler([new Response(200), new Response(404), new Response(403)]));
$stack->push(Middleware::history($requests));
$cleanup = new FirestoreChatCleanup(new Client(['handler' => $stack]), fn () => 'test-token');
$cleanup->deleteCall('test-project', '79');
$cleanup->deleteCall('test-project', '79');
verifyCall($requests[0]['request']->getMethod() === 'DELETE', 'Expected DELETE');
verifyCall($requests[0]['request']->getHeaderLine('Authorization') === 'Bearer test-token', 'Expected bearer token');
verifyCall((string) $requests[0]['request']->getUri() === 'https://firestore.googleapis.com/v1/projects/test-project/databases/(default)/documents/updatecall/79', 'Wrong Firestore URL');
try {
    $cleanup->deleteCall('test-project', '79');
    throw new RuntimeException('403 should fail');
} catch (RuntimeException $e) {
    verifyCall(str_contains($e->getMessage(), '403'), '403 should be reported');
}
try {
    $cleanup->deleteCall('test-project', '../79');
    throw new RuntimeException('Invalid ID should fail');
} catch (InvalidArgumentException $e) {}

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
config(['database.default' => 'call_test', 'database.connections.call_test' => [
    'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true,
]]);
DB::purge('call_test');
Schema::create('callrequest', function (Blueprint $t) {
    $t->integer('id')->primary(); $t->integer('userId'); $t->integer('astrologerId');
    $t->string('callStatus'); $t->decimal('deduction', 8, 2)->default(0);
    $t->integer('call_duration')->default(120); $t->integer('call_type')->default(10);
    $t->boolean('isFreeSession')->default(1); $t->boolean('is_emergency')->default(0);
    $t->integer('totalMin')->nullable(); $t->decimal('callRate')->nullable();
    $t->decimal('deductionFromAstrologer')->nullable(); $t->string('sId')->nullable(); $t->string('sId1')->nullable();
    $t->decimal('inr_usd_conversion_rate')->nullable(); $t->timestamps();
});
Schema::create('astrologers', function (Blueprint $t) {
    $t->integer('id')->primary(); $t->integer('userId'); $t->string('name'); $t->string('countryCode');
    $t->decimal('charge')->default(1); $t->boolean('isDiscountedPrice')->default(0);
    $t->string('callStatus')->nullable(); $t->string('chatStatus')->nullable();
    $t->integer('callWaitTime')->nullable(); $t->integer('chatWaitTime')->nullable();
});
Schema::create('users', function (Blueprint $t) {
    $t->integer('id')->primary(); $t->string('name'); $t->string('countryCode'); $t->softDeletes();
});
Schema::create('systemflag', function (Blueprint $t) { $t->string('name'); $t->string('value')->nullable(); });
DB::table('callrequest')->insert(['id' => 79, 'userId' => 7, 'astrologerId' => 3, 'callStatus' => 'Accepted', 'created_at' => now(), 'updated_at' => now()]);
DB::table('astrologers')->insert(['id' => 3, 'userId' => 8, 'name' => 'Astrologer', 'countryCode' => '+91']);
DB::table('users')->insert(['id' => 7, 'name' => 'Customer', 'countryCode' => '+91']);
DB::table('systemflag')->insert(['name' => 'UsdtoInr', 'value' => '1']);
$guard = new class {
    public $id = 7;
    public function user() { return $this->id === null ? null : (object) ['id' => $this->id, 'countryCode' => '+91']; }
};
Auth::swap(new class($guard) {
    private $guard;
    public function __construct($guard) { $this->guard = $guard; }
    public function guard($name) { return $this->guard; }
});
Log::swap(new class { public function error($message, $context = []) {} });
$controller = (new ReflectionClass(CallRequestController::class))->newInstanceWithoutConstructor();
$request = Request::create('/', 'POST', ['callId' => 79]);
$response = $controller->endCall($request);
$body = $response->getData(true);
verifyCall($response->getStatusCode() === 200, 'Active call ending failed: ' . json_encode($body));
verifyCall(isset($body['warning']), 'Cleanup failure should be reported as warning');
verifyCall(DB::table('callrequest')->where('id', 79)->value('callStatus') === 'Completed', 'Call should be completed');
verifyCall(DB::table('astrologers')->where('id', 3)->value('callStatus') === 'Online', 'Astrologer should be online');
$response = $controller->endCall($request);
verifyCall($response->getStatusCode() === 200, 'Repeated end should succeed');
verifyCall((float) $response->getData(true)['recordList'] === 0.0, 'Repeated end changed deduction');
$guard->id = 9;
verifyCall($controller->endCall($request)->getStatusCode() === 403, 'Non-participant must be forbidden');
$guard->id = null;
verifyCall($controller->endCall($request)->getStatusCode() === 401, 'Anonymous user must be unauthorized');
verifyCall(DB::transactionLevel() === 0, 'Transaction left open');

echo "Firestore cleanup and call-ending checks passed.\n";