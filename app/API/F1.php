<?php

namespace App\API;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class F1
{
    protected PendingRequest $client;

    public function __construct()
    {
        $this->client = Http::baseUrl(config('services.f1.base_uri'))
            ->timeout(3)
            ->connectTimeout(3);
    }

    /**
     * @param int $year
     * @return \Illuminate\Support\Collection
     * @see https://f1api.dev/docs/standings/drivers-championship
     */
    public function standings(int $year): Collection
    {
        $cacheKey = "f1:v1:standings:{$year}";
        $cacheResult = Cache::get($cacheKey);

        if ($cacheResult !== null) {
            return $cacheResult;
        }

        $data = $this->client
            ->get("{$year}/drivers-championship")
            ->collect('drivers_championship');

        if ($data->isNotEmpty() !== null) {
            // Cache the response for 1 hour
            Cache::put($cacheKey, $data, 60 * 60);
        }

        return $data;
    }

    /**
     * @param string $competitionId
     * @return \Illuminate\Support\Collection
     * @see https://publicaties.hockeyweerelt.nl/mc/competitions/N1/results
     */
    public function competitionResults(string $competitionId): Collection
    {
        $cacheKey = sprintf('hockey:v1:competitions:%s:results', $competitionId);
        $cacheResult = Cache::get($cacheKey);

        if ($cacheResult !== null) {
            //return $cacheResult;
        }

        $data = $this->client
            ->get("competitions/{$competitionId}/matches/official")
            ->collect('data');

        if ($data->isNotEmpty() !== null) {
            // Cache the response for 30 days
            Cache::put($cacheKey, $data, 60 * 60 * 24 * 30);
        }

        return $data;
    }

    /**
     * @param string $competitionId
     * @return \Illuminate\Support\Collection
     * @see https://publicaties.hockeyweerelt.nl/mc/competitions/N1/matches/upcoming
     */
    public function competitionMatches(string $competitionId): Collection
    {
        $cacheKey = sprintf('hockey:v1:competitions:%s:matches', $competitionId);
        $cacheResult = Cache::get($cacheKey);

        if ($cacheResult !== null) {
            return $cacheResult;
        }

        $data = $this->client
            ->get("competitions/{$competitionId}/matches/upcoming")
            ->collect('data');

        if ($data->isNotEmpty() !== null) {
            // Cache the response for 30 days
            Cache::put($cacheKey, $data, 60 * 60 * 24 * 30);
        }

        return $data;
    }
}
