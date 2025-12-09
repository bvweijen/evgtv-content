<?php

namespace App\API;

use App\Value\TrafficIncident;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class TomTom
{
    private PendingRequest $client;

    public function __construct()
    {
        $this->client = Http::baseUrl(config('services.tom_tom.base_uri'))
            ->timeout(3)
            ->connectTimeout(3);
    }

    public function getTrafficIncidents(): array
    {
        $latMin = 50.75;
        $latMax = 53.55;
        $lonMin = 3.35;
        $lonMax = 7.22;
        $step = 0.5; // kan eventueel kleiner voor fijnere grid

        $allIncidents = [];

        for ($lat = $latMin; $lat < $latMax; $lat += $step) {
            for ($lon = $lonMin; $lon < $lonMax; $lon += $step) {
                $bbox = sprintf(
                    '%f,%f,%f,%f',
                    $lon,
                    $lat,
                    min($lon + $step, $lonMax),
                    min($lat + $step, $latMax),
                );

                $data = $this->client
                    ->get('incidentDetails', [
                        'key' => 'wmJQcKhHtLLJvGpVQe0fohDD2GD2NRbh',
                        'bbox' => $bbox,
                        'fields' => '{incidents{type,geometry{type,coordinates},properties{id,iconCategory,magnitudeOfDelay,events{description,code,iconCategory},startTime,endTime,from,to,length,delay,roadNumbers,timeValidity,probabilityOfOccurrence,numberOfReports,lastReportTime,tmc{countryCode,tableNumber,tableVersion,direction,points{location,offset}}}}}',
                    ])
                    ->throw()
                    ->json();

                $allIncidents = array_merge($allIncidents, $data['incidents'] ?? []);
            }
        }

        /** @var \Illuminate\Support\Collection<int, \App\Value\TrafficIncident> $filtered */
        $filtered = Collection::make($allIncidents)
            ->filter(function (array $incident) {
                $props = $incident['properties'] ?? [];
                $delayOk = ($props['delay'] ?? 0) > (5 * 60); // >5 minuten vertraging

                // Alleen snelwegen (A-wegen)
                $hasAroad = collect($props['roadNumbers'])
                    ->contains(function ($road) {
                        return str_starts_with($road, 'A');
                    });

                return $delayOk && $hasAroad;
            })
            ->map(fn ($incident) => TrafficIncident::fromApi($incident['properties']))
            ->groupBy('highWay')
            ->sortKeys();

        dd($filtered);

        $filtered = collect($allIncidents)
            ->filter(function ($incident) {
                $props = $incident['properties'] ?? [];
                $delayOk = ($props['delay'] ?? 0) > (5 * 60); // >5 minuten vertraging
                $roadNumbers = $props['roadNumbers'] ?? [];

                // Alleen snelwegen (A-wegen)
                $hasAroad = collect($roadNumbers)
                    ->contains(function ($road) {
                        return str_starts_with($road, 'A');
                    });

                return $delayOk && $hasAroad;
            })
            ->sortBy(function ($incident) {
                // Sorteer op eerste A-weg nummer (bijv. A1)
                $roads = $incident['properties']['roadNumbers'] ?? [];
                $aRoads = array_filter($roads, fn ($r) => str_starts_with($r, 'A'));
                return Arr::first($aRoads);
            })
            ->values();

        // Groeperen per eerste roadNumber
        $grouped = [];
        foreach ($filtered as $incident) {
            $roads = $incident['properties']['roadNumbers'] ?? [];
            $aRoads = array_filter($roads, fn ($r) => str_starts_with($r, 'A'));
            foreach ($aRoads as $road) {
                $grouped[$road][] = $incident;
            }
        }

        ksort($grouped); // Sorteer A-wegen
        return $grouped;
    }
}
