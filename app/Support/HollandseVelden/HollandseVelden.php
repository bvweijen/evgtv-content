<?php

namespace App\Support\HollandseVelden;

use App\Models\HollandseVeldenLeaguetable;
use App\Models\HollandseVeldenProgram;
use App\Models\HollandseVeldenResult;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class HollandseVelden
{
    /**
     * The request for api calls
     *
     * @var \Illuminate\Http\Client\PendingRequest
     */
    private PendingRequest $request;

    public function __construct()
    {
        $this->request = Http::baseUrl(config('services.hollandse_velden.base_uri'))->withHeaders([
            'X-API-Key' => config('services.hollandse_velden.api_key'),
        ]);
    }

    public function get(string $endpoint): array
    {
        if (app()->environment('production')) {
            return $this->request->get($endpoint)->json();
        }

        return json_decode(file_get_contents(resource_path($endpoint)), true, 512, JSON_THROW_ON_ERROR);
    }

    public function fetch(string $league): bool
    {
        $data = $this->get(app()->environment('production')
            ? config("hollandse-velden.{$league}.endpoint")
            : 'data.json'
        );

        if (!isset($data['competition'])) {
            return false;
        }

        $competition = $data['competition'];
        $shirts = Collection::make($competition['leaguetable'])->pluck('shirt', 'name');

        // Truncate all data
        HollandseVeldenLeaguetable::query()
            ->where('league', $league)
            ->delete();

        HollandseVeldenResult::query()
            ->where('league', $league)
            ->delete();

        HollandseVeldenProgram::query()
            ->where('league', $league)
            ->delete();

        // Insert all data
        HollandseVeldenLeaguetable::query()
            ->where('league', $league)
            ->insert(LeaguetableNew::fromArray($league, $competition['leaguetable']));

        HollandseVeldenResult::query()
            ->where('league', $league)
            ->insert(ProgramOrResultNew::fromArray(
                $league,
                $competition['results'],
                $shirts,
            ));

        HollandseVeldenProgram::query()
            ->where('league', $league)
            ->insert(ProgramOrResultNew::fromArray(
                $league,
                $competition['program'],
                $shirts,
            ));

        return true;
    }

}
