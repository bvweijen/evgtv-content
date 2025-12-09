<?php

namespace App\Http\Controllers\V2\SportMonks;

use App\API\SportMonks;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class SportMonksTopScoreController extends Controller
{
    public function __invoke(string $league, SportMonks $sportMonks): View
    {
        if (!config()->has("leagues.{$league}")) {
            abort(404);
        }

        if (!config("leagues.{$league}.league_id") && config("leagues.{$league}.season_id")) {
            $seasonId = config("leagues.{$league}.season_id");
        } else {
            $seasonId = $sportMonks->getCurrentSeasonId(config("leagues.{$league}.league_id"));
        }

        $topscorers = $sportMonks->get("topscorers/seasons/{$seasonId}", [
            'include' => 'player.nationality;player.position;participant;type;season.league',
            'filters' => 'seasontopscorerTypes:208',
        ]);

        return view('1920x1080.sport-monks.topscorers', [
            'topscorers' => Collection::make($topscorers['data'] ?? []),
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
