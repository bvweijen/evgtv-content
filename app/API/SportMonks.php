<?php

namespace App\API;

use DomainException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SportMonks
{
    public function __construct(
        private string $baseUri,
        private string $token,
    ) {
        //
    }

    public function client(): PendingRequest
    {
        return Http::withOptions(['base_uri' => $this->baseUri])
            ->connectTimeout(5)
            ->timeout(5);
    }

    /**
     * Issue a GET request to the given URL.
     *
     * @param string $url
     * @param array|null $query
     * @return array|null
     */
    public function get(string $url, ?array $query = []): ?array
    {
        $cacheKey = sprintf('sportmonks:v3:get:%s:%s', $url, http_build_query($query));
        $cacheItem = Cache::get($cacheKey);

        if ($cacheItem !== null) {
            return $cacheItem;
        }

        $response = $this->client()->get($url, array_merge($query, [
            'api_token' => $this->token,
        ]))->json();

        if ($response !== null && !isset($response['error'])) {
            Cache::set($cacheKey, $response, 400);
        }

        return $response;
    }

    public function fixuresByDate(string $date, int $leagueId = 732): ?array
    {
        $cacheKey = sprintf('sportmonks:v3:fixturebydate:%s:%s', $date, $leagueId);
        $cacheItem = Cache::get($cacheKey);

        if ($cacheItem !== null) {
            return $cacheItem;
        }

        $response = $this->get('fixtures/date/' . $date, [
            'leagues' => $leagueId,
            'include' => 'localTeam,visitorTeam',
        ]);

        if (isset($response['data'])) {
            Cache::set($cacheKey, $response['data'], 400);
        }

        return $response['data'] ?? null;
    }

    public function getCurrentSeasonId(int $leagueId): int
    {
        return Cache::remember("sportmonks:v3:season-id:{$leagueId}", 60 * 60 * 24, function () use ($leagueId) {
            $response = $this->get('leagues/' . $leagueId, [
                'includes' => 'currentSeason;seasons',
            ]);

            return $response['data']['currentseason']['id']
                ?? throw new DomainException("Current season for league [{$leagueId}] not found.");
        });
    }
}
