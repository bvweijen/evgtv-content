<?php

namespace App\API;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class KnvbDatacentre
{
    public function __construct(
        private string $baseUri,
    ) {
        //
    }

    public function client(): PendingRequest
    {
        return Http::baseUrl($this->baseUri)
            ->withHeaders(['HTTP_X_APIKEY' => config('services.knvb_datacentre.token')]);
    }

    /**
     * Issue a GET request to the given URL.
     *
     * @param string $url
     * @param array|null $query
     * @return array|null
     * @throws \Illuminate\Http\Client\RequestException
     */
    public function get(string $url, ?array $query = []): ?array
    {
        return $this->client()
            ->get($url, $query)
            ->throw()
            ->json();
    }

    public function teams()
    {
        return $this->get('teams', [
            'PHPSESSID' => $this->getPhpSession(),
            'hash' => $this->getToken('teams'),
        ]);
    }

    public function leageuTable(string $teamId): array
    {
        $cacheKey = "eredivisie:vrouwen:leaguetable:{$teamId}";
        $cacheItem = Cache::get($cacheKey);

        if ($cacheItem !== null) {
            return $cacheItem;
        }

        $response = $this->get("teams/{$teamId}/ranking", [
            'PHPSESSID' => $this->getPhpSession(),
            'hash' => $this->getToken("teams/{$teamId}/ranking"),
        ]);

        $responseItems = $response['List'] ?? [];

        if ($responseItems !== []) {
            Cache::set($cacheKey, $responseItems, 300);
        }

        return $responseItems;
    }

    public function program(string $teamId, ?int $weekNumber = null): array
    {
        $cacheKey = "eredivisie:vrouwen:program:{$teamId}:{$weekNumber}";
        $cacheItem = Cache::get($cacheKey);

        if ($cacheItem !== null) {
            return $cacheItem;
        }

        $competition = $this->competities($teamId);

        $url = vsprintf('competities/%s/%s/%s/%s/%s', [
            $teamId,
            $competition['District'] ?? '',
            $competition['CompId'] ?? '',
            $competition['ClassId'] ?? '',
            $competition['PouleId'] ?? '',
        ]);

        $response = $this->get("{$url}/schedule", [
            'PHPSESSID' => $this->getPhpSession(),
            'hash' => $this->getToken("{$url}/schedule"),
            'weeknummer' => $weekNumber,
        ]);

        $responseItems = $response['List'] ?? [];

        if ($responseItems !== []) {
            Cache::set($cacheKey, $responseItems, 300);
        }

        return $responseItems;
    }

    public function competities(string $teamId): array
    {
        $cacheKey = "eredivisie:vrouwen:competities:{$teamId}";
        $cacheItem = Cache::get($cacheKey);

        if ($cacheItem !== null) {
            return $cacheItem;
        }

        $response = $this->get('competities', [
            'PHPSESSID' => $this->getPhpSession(),
            'hash' => $this->getToken('competities'),
        ]);

        if (!isset($response['List'])) {
            return [];
        }

        $collection = Collection::make($response['List'] ?? [])
            ->where('TeamId', $teamId)
            ->first();

        if ($collection === null) {
            return [];
        }

        Cache::set($cacheKey, $collection, 300);

        return $collection;
    }

    public function result(string $teamId, ?int $weekNumber = null): array
    {
        $cacheKey = "eredivisie:vrouwen:results:{$teamId}:{$weekNumber}";
        $cacheItem = Cache::get($cacheKey);

        if ($cacheItem !== null) {
            return $cacheItem;
        }

        $competition = $this->competities($teamId);

        $url = vsprintf('competities/%s/%s/%s/%s/%s', [
            $teamId,
            $competition['District'] ?? '',
            $competition['CompId'] ?? '',
            $competition['ClassId'] ?? '',
            $competition['PouleId'] ?? '',
        ]);

        $response = $this->get("{$url}/results", [
            'PHPSESSID' => $this->getPhpSession(),
            'hash' => $this->getToken("{$url}/results"),
            'weeknummer' => $weekNumber,
        ]);

        $responseItems = $response['List'] ?? [];

        if ($responseItems !== []) {
            Cache::set($cacheKey, $responseItems, 300);
        }

        return $responseItems;
    }

    public function getPhpSession(): string
    {
        return Cache::remember('eredivisie:vrouwen:phpsession', 3600, function (): string {
            $response = $this->get("initialisatie/excelsior");

            return $response['List'][0]['PHPSESSID'];
        });
    }

    public function getToken(string $path): string
    {
        return Cache::remember("eredivisie:vrouwen:token:{$path}", 100, function () use ($path): string {
            $md5String = md5(vsprintf('%s#/%s#%s', [
                config('services.knvb_datacentre.token'),
                $path,
                $this->getPhpSession(),
            ]));

           return $md5String;
        });
    }
}
