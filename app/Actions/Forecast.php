<?php

namespace App\Actions;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class Forecast
{
    public function __invoke(float $latitude, float $longitude)
    {
        return Cache::remember("forecast:{$latitude}-{$longitude}", 3600, function () use ($latitude, $longitude) {
            return Http::get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'daily' => 'weathercode,temperature_2m_max,temperature_2m_min,windspeed_10m_max',
                'timezone' => 'Europe/Amsterdam',
                'current_weather' => true,
                'start_date' => Carbon::today()->format('Y-m-d'),
                'end_date' => Carbon::today()->addDays(3)->format('Y-m-d'),
            ])->json();
        });
    }
}
