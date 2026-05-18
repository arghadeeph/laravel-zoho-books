<?php

namespace App\Services;

use App\Models\ZohoToken;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ZohoBooksService
{
    private string $accountsBaseUrl = 'https://accounts.zoho.in';
    private string $apiBaseUrl = 'https://www.zohoapis.in/books/v3';

    public function connectUrl(): string
    {
        $params = http_build_query([
            'scope' => 'ZohoBooks.fullaccess.all',
            'client_id' => config('services.zoho.client_id', env('ZOHO_CLIENT_ID')),
            'response_type' => 'code',
            'access_type' => 'offline',
            'redirect_uri' => config('services.zoho.redirect_uri', env('ZOHO_REDIRECT_URI')),
            'prompt' => 'consent',
        ]);

        return "{$this->accountsBaseUrl}/oauth/v2/auth?{$params}";
    }

    public function storeTokensFromAuthorizationCode(string $code): ZohoToken
    {
        $response = Http::asForm()->post("{$this->accountsBaseUrl}/oauth/v2/token", [
            'grant_type' => 'authorization_code',
            'client_id' => config('services.zoho.client_id', env('ZOHO_CLIENT_ID')),
            'client_secret' => config('services.zoho.client_secret', env('ZOHO_CLIENT_SECRET')),
            'redirect_uri' => config('services.zoho.redirect_uri', env('ZOHO_REDIRECT_URI')),
            'code' => $code,
        ]);

        $data = $response->json();

        if (! $response->successful() || empty($data['access_token']) || empty($data['refresh_token'])) {
            throw new RuntimeException($data['error'] ?? 'Unable to retrieve Zoho tokens.');
        }

        return ZohoToken::updateOrCreate(
            ['id' => 1],
            [
                'access_token' => $data['access_token'],
                'refresh_token' => $data['refresh_token'],
                'expires_at' => isset($data['expires_in']) ? Carbon::now()->addSeconds((int) $data['expires_in']) : null,
                'organization_id' => config('services.zoho.organization_id', env('ZOHO_ORGANIZATION_ID')),
            ]
        );
    }

    public function getValidAccessToken(): string
    {
        $token = ZohoToken::find(1);

        if (! $token) {
            throw new RuntimeException('Zoho is not connected yet. Please connect Zoho first.');
        }

        if ($token->expires_at && $token->expires_at->isPast()) {
            $token = $this->refreshAccessToken($token);
        }

        return $token->access_token;
    }

    public function refreshAccessToken(ZohoToken $token): ZohoToken
    {
        $response = Http::asForm()->post("{$this->accountsBaseUrl}/oauth/v2/token", [
            'grant_type' => 'refresh_token',
            'client_id' => config('services.zoho.client_id', env('ZOHO_CLIENT_ID')),
            'client_secret' => config('services.zoho.client_secret', env('ZOHO_CLIENT_SECRET')),
            'refresh_token' => $token->refresh_token,
        ]);

        $data = $response->json();

        if (! $response->successful() || empty($data['access_token'])) {
            throw new RuntimeException($data['error'] ?? 'Unable to refresh Zoho access token.');
        }

        $token->update([
            'access_token' => $data['access_token'],
            'expires_at' => isset($data['expires_in']) ? Carbon::now()->addSeconds((int) $data['expires_in']) : null,
        ]);

        return $token->fresh();
    }

    public function request(string $method, string $endpoint, array $query = [], array $payload = []): array
    {
        $response = $this->sendRequest($method, $endpoint, $query, $payload);

        if ($response->status() === 401) {
            $token = ZohoToken::find(1);

            if ($token) {
                $this->refreshAccessToken($token);
            }

            $response = $this->sendRequest($method, $endpoint, $query, $payload);
        }

        if (! $response->successful()) {
            throw new RuntimeException('Zoho API request failed.');
        }

        return $response->json();
    }

    private function sendRequest(string $method, string $endpoint, array $query = [], array $payload = [])
    {
        return Http::withHeaders([
                'Authorization' => 'Zoho-oauthtoken ' . $this->getValidAccessToken(),
            ])
            ->acceptJson()
            ->timeout(30)
            ->retry(1, 100)
            ->send($method, "{$this->apiBaseUrl}/{$endpoint}", [
                'query' => array_filter([
                    'organization_id' => $this->organizationId(),
                ] + $query),
                'json' => $payload,
            ]);
    }

    public function getInvoices(array $query = []): array
    {
        return $this->request('GET', 'invoices', $query);
    }

    public function getBills(array $query = []): array
    {
        return $this->request('GET', 'bills', $query);
    }

    public function downloadAttachment(string $type, string $recordId)
    {
        switch ($type) {
            case 'invoices':
                $endpoint = "invoices/{$recordId}/attachment";
                break;
            case 'bills':
                $endpoint = "bills/{$recordId}/attachment";
                break;
            default:
                throw new RuntimeException('Unsupported attachment type.');
        }

        return Http::withHeaders([
                'Authorization' => 'Zoho-oauthtoken ' . $this->getValidAccessToken(),
            ])
            ->timeout(30)
            ->withOptions(['stream' => true])
            ->get("{$this->apiBaseUrl}/{$endpoint}", [
                'organization_id' => $this->organizationId(),
            ]);
    }

    public function getProfitLoss(array $query = []): array
    {
        return $this->request('GET', 'reports/profitandloss', $query);
    }

    public function getTransactionsByType(string $type, array $query = []): array
    {
        switch ($type) {
            case 'invoices':
                return $this->getInvoices($query);
            case 'bills':
                return $this->getBills($query);
            default:
                throw new RuntimeException('Unsupported transaction type.');
        }
    }

    public function filterRecordsByMonth(array $records, int $year, int $month): array
    {
        return array_values(array_filter($records, function (array $record) use ($year, $month) {
            $date = $record['date'] ?? $record['transaction_date'] ?? $record['invoice_date'] ?? $record['bill_date'] ?? null;

            if (! $date) {
                return true;
            }

            try {
                $recordDate = Carbon::parse($date);
            } catch (\Throwable $e) {
                return true;
            }

            return (int) $recordDate->format('Y') === $year && (int) $recordDate->format('n') === $month;
        }));
    }

    public function extractRecords(array $response, string $type): array
    {
        if (isset($response[$type]) && is_array($response[$type])) {
            return $response[$type];
        }

        if (isset($response['transactions']) && is_array($response['transactions'])) {
            return $response['transactions'];
        }

        if (isset($response['data']) && is_array($response['data'])) {
            return $response['data'];
        }

        return [];
    }

    public function organizationId(): string
    {
        $organizationId = ZohoToken::query()->value('organization_id')
            ?: config('services.zoho.organization_id', env('ZOHO_ORGANIZATION_ID'));

        if (! $organizationId) {
            throw new RuntimeException('Zoho organization id is missing.');
        }

        return (string) $organizationId;
    }
}
