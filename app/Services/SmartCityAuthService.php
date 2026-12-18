<?php

namespace App\Services;

use App\Auth\SmartCityUser;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class SmartCityAuthService
{
    public function __construct(
        protected SmartCityApiClient $api,
    ) {}

    public function login(string $email, string $password): SmartCityUser
    {
        $response = $this->api->post('loginUser', [
            'email' => $email,
            'password' => $password,
        ]);

        if (! $response->successful()) {
            $message = $response->json('message') ?? 'Kelayakan tidak sah.';

            throw ValidationException::withMessages([
                'email' => $message,
            ]);
        }

        $user = $this->userFromResponse($response);

        if (! $user->getToken()) {
            throw ValidationException::withMessages([
                'email' => $response->json('message') ?? 'Kelayakan tidak sah.',
            ]);
        }

        return $user;
    }

    public function logout(?SmartCityUser $user = null): void
    {
        $user ??= Auth::user();

        if (! $user instanceof SmartCityUser) {
            return;
        }

        $this->api->post('logoutUser', [
            'token' => $user->getToken(),
            'user_details' => $user->getAttributes(),
        ]);
    }

    public function forgetPassword(string $email): array
    {
        $response = $this->api->post('forget_password', [
            'email' => $email,
        ]);

        return [
            'success' => $response->successful(),
            'message' => $response->json('message') ?? ($response->successful()
                ? 'Pautan set semula kata laluan telah dihantar.'
                : 'Gagal menghantar pautan set semula kata laluan.'),
        ];
    }

    public function userDetails(string $email): ?array
    {
        return $this->api->get('userDetails/'.urlencode($email));
    }

    public function updateProfile(array $payload): Response
    {
        return $this->api->post('updateProfile', $payload);
    }

    public function changePassword(array $payload): Response
    {
        return $this->api->post('changePassword', $payload);
    }

    public function recordActivity(string $activity, ?SmartCityUser $user = null): void
    {
        if (! config('smartcity.activity_logging', true)) {
            return;
        }

        $user ??= Auth::user();

        if (! $user instanceof SmartCityUser) {
            return;
        }

        $email = strtolower(trim((string) ($user->email ?? '')));
        $hiddenEmails = config('smartcity.audit_hidden_emails', []);

        // Skip warm-cache / monitoring / configured superadmin accounts.
        if ($email !== '' && in_array($email, $hiddenEmails, true)) {
            return;
        }

        try {
            $this->api->post('user_activity', [
                'activity' => $activity,
                'user_details' => $user->getAttributes(),
            ], config('smartcity.activity_timeout', 3));
        } catch (ConnectionException $e) {
            Log::warning('SmartCity user_activity unreachable', [
                'activity' => $activity,
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Ensure module access flags exist on the session user.
     * Matches Angular system-module behaviour, and refreshes flags from /list_user
     * so Kawalan Akses changes apply without requiring a full re-login.
     */
    public function syncModuleAccess(SmartCityUser $user): SmartCityUser
    {
        $attributes = $user->getAttributes();
        $moduleKeys = ['eis', 'facility', 'license', 'marris', 'assessment', 'drone', 'SuAdmin', 'category'];

        try {
            $users = app(AdminApiService::class)->users();
            $email = $user->email;
            $userId = $attributes['user_id'] ?? null;

            $match = collect($users)->first(function (array $row) use ($email, $userId) {
                return ($email && strcasecmp((string) ($row['email'] ?? ''), (string) $email) === 0)
                    || ($userId && ($row['user_id'] ?? null) == $userId);
            });

            if (! is_array($match)) {
                return $user;
            }

            foreach ($moduleKeys as $key) {
                // Do not overwrite existing SuAdmin with a missing/null list_user value.
                if (! array_key_exists($key, $match) || $match[$key] === null) {
                    continue;
                }

                $attributes[$key] = $match[$key];
            }

            session(['smartcity.user' => $attributes]);

            return new SmartCityUser($attributes, $user->getToken());
        } catch (\Throwable $exception) {
            Log::warning('Unable to sync module access flags', [
                'message' => $exception->getMessage(),
            ]);

            return $user;
        }
    }

    protected function userFromResponse(Response $response): SmartCityUser
    {
        $data = $response->json() ?? [];

        $token = $data['token']
            ?? $data['access_token']
            ?? data_get($data, 'data.token');

        $userDetails = $data['user_details']
            ?? $data['user']
            ?? data_get($data, 'data.user_details')
            ?? $data;

        if (is_array($userDetails) && isset($userDetails['token'])) {
            unset($userDetails['token']);
        }

        return new SmartCityUser($userDetails, $token);
    }
}
