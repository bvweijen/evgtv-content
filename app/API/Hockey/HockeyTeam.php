<?php

namespace App\API\Hockey;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class HockeyTeam extends Hockey
{
    /**
     * @param string $clubId
     * @return \Illuminate\Support\Collection
     * @see https://publicaties.hockeyweerelt.nl/mc/clubs/N30/teams
     */
    public function teams(string $clubId): Collection
    {
        $cacheKey = sprintf('hockey:v1:teams:%s', $clubId);
        $cacheResult = Cache::get($cacheKey);

        if ($cacheResult !== null) {
            return $cacheResult;
        }

        $data = $this->client
            ->get("clubs/{$clubId}/teams")
            ->collect('data');

        if ($data->isNotEmpty() !== null) {
            // Cache the response for 1 day
            Cache::put($cacheKey, $data, 60 * 60 * 24);
        }

        return $data;
    }

    /**
     * @param string $teamId
     * @return \Illuminate\Support\Collection
     * @see https://publicaties.hockeyweerelt.nl/mc/teams/N18843/
     */
    public function team(string $teamId): Collection
    {
        $cacheKey = sprintf('hockey:v1:team:%s:info', $teamId);
        $cacheResult = Cache::get($cacheKey);

        if ($cacheResult !== null) {
            return $cacheResult;
        }

        $data = $this->client
            ->get("teams/{$teamId}")
            ->collect('data');

        if ($data->isNotEmpty() !== null) {
            // Cache the response for 1 day
            Cache::put($cacheKey, $data, 60 * 60 * 24);
        }

        return $data;
    }

    /**
     * @param string $teamId
     * @return \Illuminate\Support\Collection
     * @see https://publicaties.hockeyweerelt.nl/mc/teams/N18843/matches/upcoming
     */
    public function teamMatches(string $teamId): Collection
    {
        $cacheKey = sprintf('hockey:v1:team:%s:matches', $teamId);
        $cacheResult = Cache::get($cacheKey);

        if ($cacheResult !== null) {
            return $cacheResult;
        }

        $data = $this->client
            ->get("teams/{$teamId}/matches/upcoming")
            ->collect('data');

        if ($data->isNotEmpty() !== null) {
            // Cache the response for 1 day
            Cache::put($cacheKey, $data, 60 * 60 * 24);
        }

        return $data;
    }

    /**
     * @param string $teamId
     * @return \Illuminate\Support\Collection
     * @see https://publicaties.hockeyweerelt.nl/mc/teams/N18843/
     */
    public function teamStandings(string $teamId): Collection
    {
        $cacheKey = sprintf('hockey:v1:team:%s:standings', $teamId);
        $cacheResult = Cache::get($cacheKey);

        if ($cacheResult !== null) {
            return $cacheResult;
        }

        $data = $this->client
            ->get("teams/{$teamId}/standing")
            ->collect('data');

        if ($data->isNotEmpty() !== null) {
            // Cache the response for 1 day
            Cache::put($cacheKey, $data, 60 * 60 * 24);
        }

        return $data;
    }
}
