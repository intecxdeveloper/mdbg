<?php

namespace App\Auth;

use Illuminate\Auth\GuardHelpers;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Http\Request;

class SmartCityGuard implements Guard
{
    use GuardHelpers;

    public function __construct(
        UserProvider $provider,
        protected Request $request,
    ) {
        $this->provider = $provider;
    }

    public function user(): ?SmartCityUser
    {
        if ($this->user !== null) {
            return $this->user;
        }

        $token = $this->request->session()->get('smartcity.token');
        $userData = $this->request->session()->get('smartcity.user');

        if (! $token || ! $userData) {
            return null;
        }

        return $this->user = new SmartCityUser($userData, $token);
    }

    public function validate(array $credentials = []): bool
    {
        return false;
    }

    public function login(SmartCityUser $user, bool $remember = false): void
    {
        $this->request->session()->put('smartcity.token', $user->getToken());
        $this->request->session()->put('smartcity.user', $user->getAttributes());
        $this->request->session()->migrate(true);
        $this->user = $user;
    }

    public function logout(): void
    {
        $this->user = null;
        $this->request->session()->forget(['smartcity.token', 'smartcity.user']);
    }
}
