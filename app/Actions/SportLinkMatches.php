<?php

namespace App\Actions;

use App\API\SportLink;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;

class SportLinkMatches
{
    public function __construct(
        private SportLink $sportLink,
    ) {
        //
    }

    public function __invoke(string $clientId): Collection
    {
        $cacheKey = "sport-link:{$clientId}:program-and-results";
        $cacheRefreshKey = "sport-link-refresh:{$clientId}:program-and-results";

        $cache = Cache::get($cacheKey);
        $cacheRefresh = Cache::get($cacheRefreshKey);

        if ($cache !== null && $cacheRefresh !== null) {
            return $cache;
        }

        /** @var \Illuminate\Support\Collection<int, array{type: string, date: \Carbon\CarbonImmutable, home: string, home_code: int, home_kl: string|null, away: string, away_code: int, away_kl: string|null, location: string, result: string|null, status: string}> $results */
        $results = $this->sportLink
            ->results($clientId)
            ->map(function (array $result) {
                preg_match('/^(veld\s+[0-9]+)/', $result['accommodatie'] ?? null, $matches);

                return [
                    'type' => 'result',
                    'date' => Date::parse($result['wedstrijddatum']),
                    'home' => $result['thuisteam'],
                    'home_code' => $result['thuisteamclubrelatiecode'],
                    'home_kl' => '-',
                    'away' => $result['uitteam'],
                    'away_code' => $result['uitteamclubrelatiecode'],
                    'away_kl' => '-',
                    'location' => $matches[0] ?? '-',
                    'result' => $result['uitslag'],
                    'status' => $result['status'],
                ];
            });

        /** @var \Illuminate\Support\Collection<int, array{type: string, date: \Carbon\CarbonImmutable, home: string, home_code: int, home_kl: string|null, away: string, away_code: int, away_kl: string|null, location: string, result: string|null, status: string}> $program */
        $program = $this->sportLink
            ->program($clientId)
            ->map(function (array $result) {
                preg_match('/^(veld\s+[0-9]+)/', $result['veld'] ?? null, $matches);

                return [
                    'type' => 'program',
                    'date' => Date::parse($result['wedstrijddatum']),
                    'home' => $result['thuisteam'],
                    'home_code' => $result['thuisteamclubrelatiecode'],
                    'home_kl' => !empty($result['kleedkamerthuisteam'])
                        ? preg_replace("/[^0-9]/", '', $result['kleedkamerthuisteam'])
                        : '-',
                    'away' => $result['uitteam'],
                    'away_code' => $result['uitteamclubrelatiecode'],
                    'away_kl' => !empty($result['kleedkameruitteam'])
                        ? preg_replace("/[^0-9]/", '', $result['kleedkameruitteam'])
                        : '-',
                    'location' => $matches[0] ?? '-',
                    'result' => $result['uitslag'] ?? '-',
                    'status' => $result['status'],
                ];
            });

        $matches = $results->merge($program);

        if ($matches->isEmpty()) {
            return $cache ?? Collection::empty();
        }

        $startDate = Date::today()->isThursday() ? Date::today() : Date::today()->previous('thursday');
        $endDate = Date::today()->isWednesday() ? Date::today() : Date::today()->next('wednesday');

        $matches = $matches
            ->whereBetween('date', [$startDate, $endDate])
            ->values()
            ->sortBy(fn (array $match) => $match['date']->format('Y-m-d H:i:s'));

        Cache::put($cacheRefreshKey, $matches, Date::now()->addMinutes(5));
        Cache::put($cacheKey, $matches, Date::now()->addMinutes(10));

        return $matches;
    }
}
