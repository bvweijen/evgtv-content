<?php

namespace App\Http\Controllers\V2\SportMonks;

use App\API\SportMonks;
use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

class SportMonksProgramController extends Controller
{
    public function __invoke(
        SportMonks $sportMonks,
        string $league,
        int $offset,
    ) {
        if (!config()->has("leagues.{$league}")) {
            abort(404);
        }

        $startDate = Date::now()->startOfDay()->format('Y-m-d');
        $endDate = Date::now()->addWeeks(6)->endOfWeek()->format('Y-m-d');

        $fixtures = $sportMonks->get("fixtures/between/{$startDate}/{$endDate}", [
            'select' => 'starting_at,name',
            'include' => 'participants:name,image_path',
            'filters' => 'fixtureLeagues:' . config("leagues.{$league}.league_id"),
        ]);

        $collection = Collection::make($fixtures['data'] ?? [])
            ->groupBy(fn (array $fixture) => Date::parse($fixture['starting_at'])->format('Y-m-d'));

        $matches = $collection
            ->slice($offset - 1, 1)
            ->first() ?? Collection::empty();

        $matches = $this->formatMatches($matches);

        return view('1920x1080.sport-monks.program-one', [
            'date' => $matches->pluck('starting_at')->first(),
            'matches' => $matches,
            'title' => config("leagues.{$league}.title"),
            'logo' => config("leagues.{$league}.logo"),
        ]);
    }

    /**
     * @param \Illuminate\Support\Collection $matches
     * @return \Illuminate\Support\Collection<int, mixed>
     */
    private function formatMatches(Collection $matches): Collection
    {
        return $matches->map(fn (array $match) => [
            'starting_at' => $match['starting_at'],
            'name' => $match['name'],
            'home' => $match['participants'][0]['meta']['location'] === 'home'
                ? $match['participants'][0]
                : $match['participants'][1],
            'away' => $match['participants'][0]['meta']['location'] === 'away'
                ? $match['participants'][0]
                : $match['participants'][1],
        ]);
    }
}
