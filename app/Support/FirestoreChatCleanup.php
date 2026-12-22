<?php
namespace App\Support;

use Google\Auth\ApplicationDefaultCredentials;
use Google\Auth\Credentials\ServiceAccountCredentials;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;

class FirestoreChatCleanup
{
    private $client;
    private $tokenProvider;

    public function __construct(?ClientInterface $client = null, ?callable $tokenProvider = null)
    {
        $this->client = $client ?: new Client(['timeout' => 10, 'connect_timeout' => 5]);
        $this->tokenProvider = $tokenProvider;
    }

    public function delete(string $projectId, string $chatId): void
    {
        $this->deleteDocument($projectId, 'updatechat', $chatId);
    }

    public function deleteCall(string $projectId, string $callId): void
    {
        $this->deleteDocument($projectId, 'updatecall', $callId);
    }

    private function deleteDocument(string $projectId, string $collection, string $documentId): void
    {
        if ($projectId === '' || !ctype_digit($documentId)) {
            throw new \InvalidArgumentException('Invalid Firestore project or session ID.');
        }

        $token = $this->tokenProvider ? call_user_func($this->tokenProvider) : $this->accessToken();
        if (!$token) {
            throw new \RuntimeException('Unable to obtain a Firestore access token.');
        }

        $url = 'https://firestore.googleapis.com/v1/projects/' . rawurlencode($projectId)
            . '/databases/(default)/documents/' . $collection . '/' . rawurlencode($documentId);
        $response = $this->client->request('DELETE', $url, [
            'headers' => ['Authorization' => 'Bearer ' . $token],
            'http_errors' => false,
        ]);
        $status = $response->getStatusCode();
        if (($status < 200 || $status >= 300) && $status !== 404) {
            throw new \RuntimeException('Firestore session cleanup failed with HTTP status ' . $status . '.');
        }
    }

    private function accessToken(): string
    {
        $scope = 'https://www.googleapis.com/auth/datastore';
        $account = config('fcm.service_account', []);
        if (!empty($account['client_email']) && !empty($account['private_key'])) {
            $account['private_key'] = str_replace('\\n', "\n", $account['private_key']);
            $credentials = new ServiceAccountCredentials($scope, $account);
        } else {
            $credentials = ApplicationDefaultCredentials::getCredentials($scope);
        }
        $token = $credentials->fetchAuthToken();
        return $token['access_token'] ?? '';
    }
}