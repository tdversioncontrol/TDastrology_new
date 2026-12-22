<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\LicenseValidatorService;
use Illuminate\Support\Facades\Http;

config(['services.license_validator.url' => 'https://example.test/validator', 'services.license_validator.item_id' => 'astrology-test']);
$service = new LicenseValidatorService();
$responseItemId = 'astrology-test';
Http::fake(function () use (&$responseItemId) { return Http::response(['error' => false, 'purchase_code' => 'test-code', 'item_id' => $responseItemId, 'token' => 'test-token', 'username' => 'tester'], 200); });
$result = $service->verify('test-code', 'https://demo.example.test');
if ($result['error'] !== false) throw new RuntimeException('Valid response was rejected.');
$sent = Http::recorded()->first()[0];
if ($sent['purchase_code'] !== 'test-code' || $sent['item_id'] !== 'astrology-test' || $sent['domain_url'] !== 'https://demo.example.test') throw new RuntimeException('Wrong validator request.');
$responseItemId = 'wrong-product';
try {
    $service->verify('test-code', 'https://demo.example.test');
    throw new RuntimeException('Wrong product was accepted.');
} catch (RuntimeException $e) {
    if ($e->getMessage() === 'Wrong product was accepted.') throw $e;
}
config(['services.license_validator.item_id' => null]);
try {
    $service->verify('test-code', 'https://demo.example.test');
    throw new RuntimeException('Missing product ID was accepted.');
} catch (RuntimeException $e) {
    if ($e->getMessage() === 'Missing product ID was accepted.') throw $e;
}
echo "License validator checks passed.\n";
