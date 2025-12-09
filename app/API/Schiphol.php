<?php

namespace App\API;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class Schiphol
{
    public function client(): PendingRequest
    {
        return Http::withOptions(['base_uri' => 'https://api.schiphol.nl/public-flights/'])
            ->acceptJson()
            ->withHeaders([
                'App_id' => config('services.schiphol.app_id'),
                'App_key' => config('services.schiphol.app_key'),
                'ResourceVersion' => 'v4',
            ]);
    }

    public function arrivals(): Collection
    {
        return Cache::remember('schiphol:arrivals', 300, function () {
            $allDepartures = collect();

            for ($page = 0; $page < 10; $page++) {
                $destinations = $this->client()
                    ->get('flights', [
                        'includedelays' => 'false',
                        'page' => $page,
                        'sort' => '+scheduleTime',
                        'flightDirection' => 'A',
                        'fromDateTime' => now()->format('Y-m-d\TH:i:s'),
                        'scheduleDate' => now()->format('Y-m-d'),
                        'searchDateTimeField' => 'scheduleDateTime',
                    ])
                    ->throw()
                    ->collect('flights');

                $allDepartures->push($destinations);

                if ($allDepartures->flatten(1)
                        ->groupBy('mainFlight')
                        ->count() >= 10) {
                    break;
                }
            }

            return $allDepartures->flatten(1)
                ->groupBy('mainFlight')
                ->slice(0, 10)
                ->map(fn (Collection $flightsWithSameNumber, string $flightNumber) => array_merge(
                    $flightsWithSameNumber->first(),
                    [
                        'other_flight_numbers' => $flightsWithSameNumber
                            ->where('flightName', '!=', $flightNumber)
                            ->implode('flightName', ', '),
                    ]
                ));
        });
    }

    public function departures(): Collection
    {
        return Cache::remember('schiphol:departures', 300, function () {
            $allDepartures = collect();

            for ($page = 0; $page < 10; $page++) {
                $destinations = $this->client()
                    ->get('flights', [
                        'includedelays' => 'false',
                        'page' => $page,
                        'sort' => '+scheduleTime',
                        'flightDirection' => 'D',
                        'fromDateTime' => now()->format('Y-m-d\TH:i:s'),
                        'scheduleDate' => now()->format('Y-m-d'),
                        'searchDateTimeField' => 'scheduleDateTime',
                    ])
                    ->throw()
                    ->collect('flights');

                $allDepartures->push($destinations);

                if ($allDepartures->flatten(1)
                        ->groupBy('mainFlight')
                        ->count() >= 10) {
                    break;
                }
            }

            return $allDepartures->flatten(1)
                ->groupBy('mainFlight')
                ->slice(0, 10)
                ->map(fn (Collection $flightsWithSameNumber, string $flightNumber) => array_merge(
                    $flightsWithSameNumber->first(),
                    [
                        'other_flight_numbers' => $flightsWithSameNumber
                            ->where('flightName', '!=', $flightNumber)
                            ->implode('flightName', ', '),
                    ]
                ));
        });
    }

    public function destination(string $iata): ?string
    {
        return Cache::rememberForever("schiphol:destination:{$iata}", function () use ($iata) {
            return $this->client()
                ->get("destinations/{$iata}")
                ->json('publicName.dutch');
        });
    }

    public function airline(?string $iata): ?string
    {
        if ($iata === null) {
            return null;
        }

        return Cache::rememberForever("schiphol:airline:{$iata}", function () use ($iata) {
            return $this->client()
                ->get("airlines/{$iata}")
                ->json('publicName');
        });
    }
}
