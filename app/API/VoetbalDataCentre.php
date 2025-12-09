<?php

namespace App\API;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class VoetbalDataCentre
{
    public function get(string $url, ?array $query = []): ?array
    {
        return $this->authorizedClient()
            ->timeout(5)
            ->get($url, $query)
            ->json();
    }

    public function leageuTable(string $competitionId): array
    {
        $cacheKey = "voetbaldatacentre:leaguetable:{$competitionId}";
        $cacheItem = Cache::get($cacheKey);

        if ($cacheItem !== null) {
            return $cacheItem;
        }

        $response = $this->authorizedClient()
            ->get("av/api/rankings/{$competitionId}/S")
            ->json();

        if (is_array($response) && count($response) > 0) {
            Cache::set($cacheKey, $response, 300);
        }

        return $response;
    }

    public function program(string $competitionId, int $weekNumber): array
    {
        $cacheKey = "voetbaldatacentre:program:{$competitionId}:{$weekNumber}";
        $cacheItem = Cache::get($cacheKey);

        if ($cacheItem !== null) {
            return $cacheItem;
        }

        $response = $this->authorizedClient()
            ->get("av/api/matches/competition/{$competitionId}/{$weekNumber}")
            ->json();

        if ($response !== null) {
            Cache::set($cacheKey, $response, 300);
        }

        return $response;
    }

    private function client(): PendingRequest
    {
        return Http::baseUrl(config('services.voetbal_data_centre.base_uri'));
    }

    private function authorizedClient(): PendingRequest
    {
        return $this->client()->withToken($this->getToken());
    }

    private function getToken(): string
    {
        $cacheKey = 'voetbaldatacentre:token';
        $cacheItem = Cache::get($cacheKey);

        if ($cacheItem !== null) {
            return $cacheItem;
        }

        $response = $this
            ->client()
            ->post('api/login', [
                'username' => config('services.voetbal_data_centre.username'),
                'password' => config('services.voetbal_data_centre.password'),
            ])
            ->json('token');

        if ($response !== null) {
            Cache::set($cacheKey, $response, 300);
        }

        return $response;
    }
}
