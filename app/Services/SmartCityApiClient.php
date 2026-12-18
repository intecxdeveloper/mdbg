<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class SmartCityApiClient
{
    public function __construct(
        protected DirectMdbgService $mdbg,
    ) {}

    public function get(string $path, array $query = []): ?array
    {
        return $this->mdbg->get($path, $query);
    }

    public function post(string $path, array $data = [], ?int $timeout = null): Response
    {
        $payload = $this->mdbg->post($path, $data);
        $status = 200;

        $normalized = strtolower(trim($path, '/'));
        if ($normalized === 'loginuser' && empty($payload['token'])) {
            $status = 401;
        }

        if (isset($payload['Error Message'])) {
            $status = 400;
        }

        return $this->mdbg->httpJson($payload, $status);
    }

    public function put(string $path, array $data = []): Response
    {
        return $this->post($path, $data);
    }

    public function patch(string $path, array $data = []): Response
    {
        return $this->post($path, $data);
    }

    public function delete(string $path, array $data = []): Response
    {
        return $this->post($path, $data);
    }

    public function getPublic(string $path, array $query = []): ?array
    {
        return $this->mdbg->get($path, $query);
    }

    protected function request(?int $timeout = null): PendingRequest
    {
        $request = Http::timeout($timeout ?? config('smartcity.timeout'))->acceptJson();

        $user = Auth::user();

        $token = $user instanceof \App\Auth\SmartCityUser ? $user->getToken() : null;

        if ($token) {
            $request = $request->withToken($token);
        }

        return $request;
    }
}
