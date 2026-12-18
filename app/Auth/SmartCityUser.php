<?php

namespace App\Auth;

use Illuminate\Contracts\Auth\Authenticatable;

class SmartCityUser implements Authenticatable
{
    public function __construct(
        protected array $attributes,
        protected ?string $token = null,
    ) {}

    public function getAuthIdentifierName(): string
    {
        return 'email';
    }

    public function getAuthIdentifier(): mixed
    {
        return $this->attributes['email']
            ?? $this->attributes['user_email']
            ?? null;
    }

    public function getAuthPassword(): string
    {
        return '';
    }

    public function getRememberToken(): ?string
    {
        return null;
    }

    public function setRememberToken($value): void {}

    public function getRememberTokenName(): ?string
    {
        return null;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function getAttributes(): array
    {
        return $this->attributes;
    }

    public function hasModuleAccess(string $module): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->isTruthyFlag($this->attributes[$module] ?? false);
    }

    public function isSuperAdmin(): bool
    {
        if ($this->isTruthyFlag($this->attributes['SuAdmin'] ?? false)) {
            return true;
        }

        // API often omits SuAdmin and uses category instead (Angular create-user options).
        $category = strtolower(trim((string) ($this->attributes['category'] ?? '')));

        return in_array($category, [
            'suadmin',
            'admin',
            'admin_department',
        ], true);
    }

    public function allowedModules(): array
    {
        $modules = ['eis', 'facility', 'license', 'marris', 'assessment', 'drone'];

        return array_values(array_filter($modules, fn (string $module) => $this->hasModuleAccess($module)));
    }

    public function __get(string $key): mixed
    {
        if ($key === 'name') {
            return $this->displayName();
        }

        if ($key === 'email') {
            return $this->attributes['email']
                ?? $this->attributes['user_email']
                ?? null;
        }

        return $this->attributes[$key] ?? null;
    }

    public function displayName(): string
    {
        $first = trim((string) ($this->attributes['first_name'] ?? ''));
        $last = trim((string) ($this->attributes['last_name'] ?? ''));

        if ($first !== '' && $last !== '' && strcasecmp($first, $last) === 0) {
            return $first;
        }

        $combined = trim($first.' '.$last);

        if ($combined !== '') {
            return $combined;
        }

        $fallback = $this->attributes['name']
            ?? $this->attributes['user_name']
            ?? $this->attributes['nama']
            ?? $this->attributes['staff_name']
            ?? $this->attributes['username']
            ?? null;

        $fallback = is_string($fallback) ? trim($fallback) : '';

        return $fallback !== '' ? $fallback : 'Pengguna';
    }

    public function displayRole(): string
    {
        if ($this->isTruthyFlag($this->attributes['SuAdmin'] ?? false)) {
            return 'Super Admin';
        }

        $category = strtolower(trim((string) ($this->attributes['category'] ?? '')));

        return match ($category) {
            'suadmin', 'admin' => 'Admin',
            'admin_department' => 'Admin Jabatan',
            'authority' => 'Pengguna',
            default => $category !== '' ? ucwords(str_replace('_', ' ', $category)) : 'Pengguna',
        };
    }

    private function isTruthyFlag(mixed $value): bool
    {
        if ($value === true || $value === 1) {
            return true;
        }

        if (is_string($value)) {
            $normalized = strtolower(trim($value));

            return $normalized === '1' || $normalized === 'true' || $normalized === 'yes';
        }

        return false;
    }
}
