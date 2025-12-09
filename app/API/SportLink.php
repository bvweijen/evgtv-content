<?php

namespace App\API;

use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SportLink
{
    public function get(string $url, ?array $query = []): Collection
    {
        return Http::baseUrl(config('services.sportlink.base_uri'))
            ->timeout(5)
            ->get($url, $query)
            ->collect();
    }

    public function program(string $clientId): Collection
    {
        $daysUntilWednesday = Carbon::today()->isWednesday()
            ? 0
            : Carbon::today()->diffInDays(Carbon::today()->next('wednesday'));

        try {
            return $this->get('programma', [
                'clientId' => $clientId,
                'aantaldagen' => $daysUntilWednesday,
            ]);
        } catch (Exception $exception) {
            return Collection::empty();
        }
    }

    public function results(string $clientId): Collection
    {
        try {
            return $this->get('uitslagen', [
                'clientId' => $clientId,
                'sorteervolgorde' => 'datum-omgekeerd',
            ]);
        } catch (Exception $exception) {
            return Collection::empty();
        }
    }

    public function poule(string $clientId, string $pouleId): Collection
    {
        $cacheKey = "sportlink:poule:{$clientId}:{$pouleId}";
        $cacheItem = Cache::get($cacheKey);

        if ($cacheItem !== null) {
            // return $cacheItem;
        }

        try {
            $response = $this->get('poulestand', [
                'clientId' => $clientId,
                'poulecode' => $pouleId,
            ]);

            Cache::put($cacheKey, $response, 60 * 60); // Cache empty result for 1 hour

            return $response;
        } catch (Exception) {
            return Collection::empty();
        }
    }

    public function pouleList(string $clientId): Collection
    {
        $cacheKey = "sportlink:poules:{$clientId}";
        $cacheItem = Cache::get($cacheKey);

        if ($cacheItem !== null) {
            return $cacheItem;
        }

        try {
            $response = $this->get('poulelijst', ['clientId' => $clientId]);

            Cache::put($cacheKey, $response, 60 * 60 * 24); // Cache empty result for 24 hours

            return $response;
        } catch (Exception) {
            return Collection::empty();
        }
    }
}
