<?php

namespace App\Http\Controllers;

use Illuminate\Cache\Repository;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Http;

class OvController extends Controller
{
    public function __invoke(string $location, Repository $cache): View
    {
        $locationKey = strtolower($location);

        $id = match ($locationKey) {
            'vlissingen' => 1614,
            'breskens' => 1615,
            default => abort(404),
        };

        try {
            $stops = $cache->remember('ov-' . $locationKey, 60, function () use ($id) {
                return Http::get('https://vertrektijden-api.9292.nl/JSON', ['s' => $id])
                    ->collect('stops')
                    ->pluck('departureMaps')
                    ->flatten(1)
                    ->sortBy('vertrek');
            });
        } catch (ConnectionException) {
            $stops = Collection::empty();
        }

        return view('ov', [
            'title' => ucfirst($location),
            'stops' => $stops->slice(0, 6),
            'date' => Date::now(),
        ]);
    }
}
