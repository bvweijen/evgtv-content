<?php

namespace App\API;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class Cuescore
{
    public function client(): PendingRequest
    {
        return Http::baseUrl('https://api.cuescore.com/')
            ->connectTimeout(5)
            ->timeout(5);
    }

    /**
     * Issue a GET request to the given URL.
     *
     * @param string $url
     * @param array|null $query
     * @return \Illuminate\Support\Collection|null
     */
    public function get(string $url, ?array $query = []): ?Collection
    {
        $cacheKey = sprintf('cuescore:v1:%s:%s', $url, http_build_query($query));
        $cacheItem = Cache::get($cacheKey);

        if ($cacheItem !== null) {
            return $cacheItem;
        }

        $response = $this->client()->get($url, array_merge($query))->collect();

        if ($response !== null) {
            // Cache the response for 10 minutes
            Cache::put($cacheKey, $response, 60 * 10);
        }

        return $response;
    }
}
