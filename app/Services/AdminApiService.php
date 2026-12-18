<?php

namespace App\Services;

use App\Auth\SmartCityUser;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class AdminApiService
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.mdbg.api_url'), '/');
    }

    public function auditTrail(bool $excludeHidden = true): array
    {
        $records = $this->get('/audit_trail')['audit_record'] ?? [];

        if (! is_array($records)) {
            return [];
        }

        if (! $excludeHidden) {
            return array_values($records);
        }

        $hiddenEmails = array_map(
            static fn (string $email): string => strtolower(trim($email)),
            config('smartcity.audit_hidden_emails', [])
        );

        if ($hiddenEmails === []) {
            return array_values($records);
        }

        return array_values(array_filter($records, static function ($row) use ($hiddenEmails) {
            if (! is_array($row)) {
                return false;
            }

            $email = strtolower(trim((string) ($row['email'] ?? '')));

            // Keep rows with no email; hide configured warm-cache / superadmin emails.
            return $email === '' || ! in_array($email, $hiddenEmails, true);
        }));
    }

    public function users(): array
    {
        return $this->get('/list_user')['users'] ?? [];
    }

    public function departments(): array
    {
        return $this->get('/list_department')['deparment'] ?? [];
    }

    public function updateAccess(array $payload): array
    {
        return app(DirectMdbgService::class)->post('updateUserAccess', $payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function createAccount(array $payload): array
    {
        $category = strtolower(trim((string) ($payload['category'] ?? 'authority')));
        $endpoint = in_array($category, ['admin', 'suadmin'], true)
            ? '/createUser'
            : '/createAuthority';

        $body = $endpoint === '/createUser'
            ? Arr::only($payload, ['username', 'password', 'first_name', 'last_name', 'email', 'department_id', 'category'])
            : Arr::only($payload, [
                'username', 'password', 'first_name', 'last_name', 'email', 'department_id', 'category',
                'license', 'facility', 'marris', 'drone', 'assessment', 'eis', 'mobile_phone',
            ]);

        $json = app(DirectMdbgService::class)->post($endpoint, $body);

        if (isset($json['Error Message'])) {
            throw new RuntimeException((string) $json['Error Message']);
        }

        return $json ?: ['ok' => true];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function deleteAccount(array $payload): array
    {
        $body = array_filter([
            'email' => $payload['email'] ?? null,
            'user_id' => $payload['user_id'] ?? null,
            'username' => $payload['username'] ?? null,
        ], fn ($value) => $value !== null && $value !== '');

        $json = app(DirectMdbgService::class)->post('deleteUser', $body);

        if (isset($json['Error Message'])) {
            throw new RuntimeException((string) $json['Error Message']);
        }

        return $json ?: ['ok' => true];
    }

    private function get(string $endpoint): array
    {
        return app(DirectMdbgService::class)->get($endpoint);
    }

    private function request()
    {
        $request = Http::acceptJson()->timeout(60);
        $user = Auth::user();

        if ($user instanceof SmartCityUser && $user->getToken()) {
            $request = $request->withToken($user->getToken());
        }

        return $request;
    }

    private function responseMessage($response, string $fallback): string
    {
        $payload = $response->json();
        if (is_string($payload['message'] ?? null) && trim($payload['message']) !== '') {
            return trim($payload['message']);
        }
        if (is_string($payload['error'] ?? null) && trim($payload['error']) !== '') {
            return trim($payload['error']);
        }

        return $fallback.' (HTTP '.$response->status().')';
    }
}
