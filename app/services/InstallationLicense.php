<?php

namespace App\services;

use Illuminate\Support\Facades\Crypt;
use RuntimeException;
use Throwable;

class InstallationLicense
{
    public function active(): bool
    {
        if (!config('services.license_validator.required', false)) return true;
        try {
            $path = storage_path('app/license/activation');
            if (!is_file($path)) return false;
            $record = json_decode(Crypt::decryptString(file_get_contents($path)), true);
            return is_array($record)
                && ($record['item_id'] ?? null) === (string) config('services.license_validator.item_id')
                && ($record['url'] ?? null) === $this->url()
                && !empty($record['purchase_code']);
        } catch (Throwable $e) {
            return false;
        }
    }

    public function url(): string
    {
        $url = rtrim(trim((string) config('app.url')), '/');
        if (!filter_var($url, FILTER_VALIDATE_URL) || !in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true)) {
            throw new RuntimeException('Set APP_URL to the full installation URL before activating.');
        }
        return $url;
    }

    public function activate(string $code): array
    {
        $url = $this->url();
        $result = app(LicenseValidatorService::class)->verify($code, $url);
        if ($result['error']) return $result;
        $directory = storage_path('app/license');
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new RuntimeException('Cannot create the activation directory.');
        }
        $record = Crypt::encryptString(json_encode(['item_id' => (string) config('services.license_validator.item_id'), 'url' => $url, 'purchase_code' => $code], JSON_THROW_ON_ERROR));
        $temporary = tempnam($directory, 'activation-');
        if ($temporary === false) throw new RuntimeException('Cannot save activation.');
        try {
            if (file_put_contents($temporary, $record, LOCK_EX) === false || !rename($temporary, $directory.'/activation')) {
                throw new RuntimeException('Cannot save activation.');
            }
        } finally {
            if (is_file($temporary)) unlink($temporary);
        }
        return $result;
    }
}
