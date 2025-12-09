<?php

namespace App\API;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class Padel
{
    protected PendingRequest $client;

    public function __construct()
    {
        $this->client = Http::baseUrl(config('services.padel.base_uri'))
            ->timeout(3)
            ->connectTimeout(3)
            ->withToken(config('services.padel.api_key'));
    }

    /**
     * @param array $sorting
     * @return \Illuminate\Support\Collection
     * @link https://padelapi.org/docs/api#/operations/listPlayers#Request
     */
    public function standings(array $sorting = []): Collection
    {
        $cacheKey = 'padel:v1:standings:' . serialize($sorting);
        $cacheResult = Cache::get($cacheKey);

        if ($cacheResult !== null) {
            return $cacheResult;
        }

        $data = $this->client
            ->get("players", $sorting)
            ->collect('data');

        if ($data->isNotEmpty() !== null) {
            // Cache the response for 6 hour
            Cache::put($cacheKey, $data, 60 * 60 * 6);
        }

        return $data;
    }
}
