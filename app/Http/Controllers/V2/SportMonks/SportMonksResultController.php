<?php

namespace App\Http\Controllers\V2\SportMonks;

use App\API\SportMonks;
use App\Enum\FixtureStates;
use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

class SportMonksResultController extends Controller
{
    public function __invoke(
        SportMonks $sportMonks,
        string $league,
        int $offset,
    ) {
        if (!config()->has("leagues.{$league}")) {
            abort(404);
        }

        $startDate = Date::now()->subWeeks(6)->format('Y-m-d');
        $endDate = Date::now()->format('Y-m-d');

        $fixturesStatuses = implode(',', [
            FixtureStates::FIRST_HALF,
            FixtureStates::HALF_TIME,
            FixtureStates::REGULAR_TIME_FINISHED,
            FixtureStates::FULL_TIME,
            FixtureStates::EXTRA_TIME,
            FixtureStates::EXTRA_TIME_BREAK,
            FixtureStates::PEN_BREAK,
            FixtureStates::PEN_SHOOTOUT,
            FixtureStates::FINISHED_AFTER_EXTRA_TIME,
            FixtureStates::FINISHED_AFTER_PEN,
        ]);

        $fixtures = $sportMonks->get("fixtures/between/{$startDate}/{$endDate}", [
            'include' => 'scores;participants:name,image_path',
            'filters' => "fixtureStates:{$fixturesStatuses};fixtureLeagues:" . config("leagues.{$league}.league_id"),
            'order' => 'desc',
        ]);

        $collection = Collection::make($fixtures['data'] ?? [])
            ->groupBy(fn (array $match) => Date::parse($match['starting_at'])->format('Y-m-d'));

        $matches = $collection
            ->slice($offset - 1, 1)
            ->first() ?? Collection::empty();

        $matches = $this->formatMatches($matches);

        return view('1920x1080.sport-monks.results-one', [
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
        return $matches->map(function (array $match) {
            $scores = Collection::make($match['scores'])
                ->where('description', 'CURRENT')
                ->pluck('score');

            $home = $match['participants'][0]['meta']['location'] === 'home'
                ? $match['participants'][0]
                : $match['participants'][1];
            $home['score'] = $scores->where('participant', 'home')->first()['goals'];

            $away = $match['participants'][0]['meta']['location'] === 'away'
                ? $match['participants'][0]
                : $match['participants'][1];
            $away['score'] = $scores->where('participant', 'away')->first()['goals'];

            return [
                'starting_at' => $match['starting_at'],
                'status_id' => $match['state_id'],
                'name' => $match['name'],
                'home' => $home,
                'away' => $away,
            ];
        });
    }
}
