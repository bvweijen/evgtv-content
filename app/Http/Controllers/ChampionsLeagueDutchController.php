<?php

namespace App\Http\Controllers;

use App\API\SportMonks;
use App\Enum\StageNames;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

class ChampionsLeagueDutchController extends Controller
{
    public function round(string $offset, SportMonks $sportMonks): View
    {
        $currentSeasonId = $sportMonks->getCurrentSeasonId(
            config("leagues.tournaments.champions-league.league_id"),
        );

        $stages = $this->getStagesBySeasonId($sportMonks, $currentSeasonId)
            ->where('name', StageNames::LEAGUE_STAGE)
            ->first();


        $matches = Collection::make($stages['fixtures'])
            ->where(function (array $match) {
                return Collection::make($match['participants'])
                    ->where('country_id', 38)
                    ->isNotEmpty();
            })
            ->sortBy('starting_at')
            ->skip(($offset - 1) * 8)
            ->take(8);

        return view('champions-league-v2.dutch', [
            'offset' => $offset,
            'matches' => $this->formatMatches($matches),
            'title' => config("leagues.tournaments.champions-league.title"),
            'logo' => config("leagues.tournaments.champions-league.logo"),
        ]);
    }

    private function getStagesBySeasonId(SportMonks $sportMonks, int $seasonId): Collection
    {
        $results = $sportMonks->get('stages/seasons/' . $seasonId, [
            'include' => 'fixtures.participants;fixtures.scores;rounds',
        ]);

        return Collection::make($results['data']);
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
            $home['score'] = $scores->isNotEmpty()
                ? $scores->where('participant', 'home')->first()['goals']
                : null;

            $away = $match['participants'][0]['meta']['location'] === 'away'
                ? $match['participants'][0]
                : $match['participants'][1];
            $away['score'] = $scores->isNotEmpty()
                ? $scores->where('participant', 'away')->first()['goals']
                : null;

            return [
                'starting_at' => Date::parse($match['starting_at'])->timezone('Europe/Amsterdam'),
                'status_id' => $match['state_id'],
                'name' => $match['name'],
                'leg' => $match['leg'],
                'home' => $home,
                'away' => $away,
            ];
        });
    }
}
