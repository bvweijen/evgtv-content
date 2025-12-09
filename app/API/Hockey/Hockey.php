<?php

namespace App\API\Hockey;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class Hockey
{
    protected PendingRequest $client;

    public function __construct()
    {
        $this->client = Http::baseUrl(config('services.hockey.base_uri'))
            ->timeout(3)
            ->connectTimeout(3);
    }

    public function clubs(): Collection
    {
        $cacheKey = sprintf('hockey:v1:clubs');
        $cacheResult = Cache::get($cacheKey);

        if ($cacheResult !== null) {
            return $cacheResult;
        }

        $data = $this->client
            ->get('clubs')
            ->collect('data');

        if ($data->isNotEmpty() !== null) {
            // Cache the response for 30 days
            Cache::put($cacheKey, $data, 60 * 60 * 24 * 30);
        }

        return $data;
    }
}
