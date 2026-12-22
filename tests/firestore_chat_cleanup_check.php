<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Support\FirestoreChatCleanup;
use App\Http\Controllers\API\User\ChatRequestController;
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

function verify($condition, $message) {
    if (!$condition) { throw new RuntimeException($message); }
}

$requests = [];
$stack = HandlerStack::create(new MockHandler([new Response(200), new Response(404), new Response(403)]));
$stack->push(Middleware::history($requests));
$cleanup = new FirestoreChatCleanup(new Client(['handler' => $stack]), function () { return 'test-token'; });
$cleanup->delete('test-project', '42');
$cleanup->delete('test-project', '42');
verify($requests[0]['request']->getMethod() === 'DELETE', 'Expected DELETE');
verify($requests[0]['request']->getHeaderLine('Authorization') === 'Bearer test-token', 'Expected bearer token');
verify((string) $requests[0]['request']->getUri() === 'https://firestore.googleapis.com/v1/projects/test-project/databases/(default)/documents/updatechat/42', 'Wrong Firestore URL');
try {
    $cleanup->delete('test-project', '42');
    throw new RuntimeException('403 should fail');
} catch (RuntimeException $e) {
    verify(str_contains($e->getMessage(), '403'), '403 was not reported safely');
}
try {
    $cleanup->delete('test-project', '../42');
    throw new RuntimeException('Invalid ID should fail');
} catch (InvalidArgumentException $e) {}

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
config(['database.default' => 'chat_test', 'database.connections.chat_test' => [
    'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true,
]]);
DB::purge('chat_test');
Schema::create('chatrequest', function (Blueprint $table) {
    $table->integer('id')->primary(); $table->integer('userId'); $table->integer('astrologerId');
    $table->string('chatStatus'); $table->decimal('deduction', 8, 2);
});
Schema::create('astrologers', function (Blueprint $table) {
    $table->integer('id')->primary(); $table->integer('userId');
});
Schema::create('systemflag', function (Blueprint $table) {
    $table->string('name'); $table->string('value')->nullable();
});
DB::table('chatrequest')->insert(['id' => 42, 'userId' => 7, 'astrologerId' => 3, 'chatStatus' => 'Completed', 'deduction' => 15]);
DB::table('astrologers')->insert(['id' => 3, 'userId' => 8]);
$guard = new class {
    public function user() { return (object) ['id' => 7]; }
};
Auth::swap(new class($guard) {
    private $guard;
    public function __construct($guard) { $this->guard = $guard; }
    public function guard($name) { return $this->guard; }
});
Log::swap(new class {
    public function error($message, $context = []) {}
});
$controller = new ChatRequestController();
$response = $controller->endChatRequest(Request::create('/', 'POST', ['chatId' => 42]));
$body = $response->getData(true);
verify($response->getStatusCode() === 200 && (float) $body['recordList'] === 15.0, 'Completed chat should return original deduction');
verify(isset($body['warning']), 'Cleanup failure should be reported as a warning');
verify(DB::table('chatrequest')->where('id', 42)->value('chatStatus') === 'Completed', 'Completed chat changed');
verify(DB::transactionLevel() === 0, 'Transaction left open');

DB::table('chatrequest')->where('id', 42)->update(['userId' => 9]);
$response = $controller->endChatRequest(Request::create('/', 'POST', ['chatId' => 42]));
verify($response->getStatusCode() === 403, 'Non-participant must be forbidden');
verify(DB::transactionLevel() === 0, 'Forbidden request left transaction open');

echo "Firestore cleanup and completed-chat checks passed.\n";