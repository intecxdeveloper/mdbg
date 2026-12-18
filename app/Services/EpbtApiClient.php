<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class EpbtApiClient
{
    public function get(string $script, array $query = []): mixed
    {
        $url = config('smartcity.epbt_url').'/'.ltrim($script, '/');

        $response = Http::timeout(config('smartcity.timeout'))
            ->acceptJson()
            ->get($url, $query);

        if (! $response->successful()) {
            return null;
        }

        return $response->json();
    }
}
