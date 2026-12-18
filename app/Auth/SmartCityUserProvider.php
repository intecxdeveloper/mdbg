<?php

namespace App\Auth;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;

class SmartCityUserProvider implements UserProvider
{
    public function retrieveById($identifier): ?Authenticatable
    {
        $user = session('smartcity.user');
        $token = session('smartcity.token');

        if (! $user || ! $token) {
            return null;
        }

        $email = $user['email'] ?? $user['user_email'] ?? null;

        if ($email !== $identifier) {
            return null;
        }

        return new SmartCityUser($user, $token);
    }

    public function retrieveByToken($identifier, $token): ?Authenticatable
    {
        return null;
    }

    public function updateRememberToken(Authenticatable $user, $token): void {}

    public function retrieveByCredentials(array $credentials): ?Authenticatable
    {
        return null;
    }

    public function validateCredentials(Authenticatable $user, array $credentials): bool
    {
        return false;
    }
}
