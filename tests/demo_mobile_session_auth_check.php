<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\API\Astrologer\AstrologerController;
use Illuminate\Http\Request;

config(['app.demo_mode' => true]);
foreach (['validateSession', 'validateSessionForAstrologer'] as $method) {
    $request = Request::create('/api/'.$method, 'POST');
    $app->instance('request', $request);
    $response = $app->make(AstrologerController::class)->$method($request);
    if ($response->getStatusCode() !== 400 || ($response->getData(true)['success'] ?? null) !== false) {
        throw new RuntimeException("$method accepted an unauthenticated request");
    }
}
echo "Both mobile session handlers reject unauthenticated requests.\n";
