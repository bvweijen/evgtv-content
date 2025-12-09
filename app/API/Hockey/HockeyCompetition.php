<?php

namespace App\API\Hockey;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class HockeyCompetition extends Hockey
{
    /**
     * @param string $competitionId
     * @return \Illuminate\Support\Collection
     * @see https://publicaties.hockeyweerelt.nl/mc/competitions/N1/
     */
    public function competition(string $competitionId): Collection
    {
        $cacheKey = sprintf('hockey:v1:competitions:%s:info', $competitionId);
        $cacheResult = Cache::get($cacheKey);

        if ($cacheResult !== null) {
            return $cacheResult;
        }

        $data = $this->client
            ->get("competitions/{$competitionId}")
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
     * @see https://publicaties.hockeyweerelt.nl/mc/competitions/N1/standing
     */
    public function competitionStandings(string $competitionId): Collection
    {
        $cacheKey = sprintf('hockey:v1:competitions:%s:standings', $competitionId);
        $cacheResult = Cache::get($cacheKey);

        if ($cacheResult !== null) {
            return $cacheResult;
        }

        $data = $this->client
            ->get("competitions/{$competitionId}/standing")
            ->collect('data.0.standings');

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
