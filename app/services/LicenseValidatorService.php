<?php

namespace App\services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class LicenseValidatorService
{
    public function domain(): string
    {
        // Match the full application URL sent by the installer/reference project.
        return rtrim((string) url('/'), '/');
    }

    public function verify(string $purchaseCode, ?string $domain = null): array
    {
        $purchaseCode = mb_strtoupper(trim($purchaseCode));
        $url = trim((string) config('services.license_validator.url'));
        if ($url === '' || trim($purchaseCode) === '' || trim((string) config('services.license_validator.item_id')) === '') {
            throw new RuntimeException('License validation is not configured.');
        }

        $response = Http::acceptJson()
            ->connectTimeout((int) config('services.license_validator.connect_timeout', 5))
            ->timeout((int) config('services.license_validator.timeout', 30))
            ->get($url, [
                'purchase_code' => $purchaseCode,
                'domain_url' => $domain ?? $this->domain(),
                'item_id' => config('services.license_validator.item_id'),
            ]);

        $data = $response->json();
        if (! $response->successful() || ! is_array($data) || ! in_array($data['error'] ?? null, [true, false, 1, 0], true)) {
            throw new RuntimeException('The license validator returned an unexpected response.');
        }

        $data['error'] = (bool) $data['error'];

        // Successful replies must identify the code/product that was checked,
        // matching the reference validator contract. Error replies may omit them.
        if ($data['error'] === false && (
            ($data['purchase_code'] ?? null) !== $purchaseCode
            || (string) ($data['item_id'] ?? '') !== (string) config('services.license_validator.item_id')
            || ! isset($data['token']) || ! array_key_exists('username', $data)
        )) {
            throw new RuntimeException('The license validator returned an invalid verification response.');
        }

        if (isset($data['message']) && ! is_string($data['message'])) {
            throw new RuntimeException('The license validator returned an invalid message.');
        }
        $data['message'] ??= $data['error'] ? 'License validation failed.' : 'License validated.';

        return $data;
    }
}
