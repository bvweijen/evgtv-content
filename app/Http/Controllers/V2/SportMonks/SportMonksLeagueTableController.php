<?php

namespace App\Http\Controllers\V2\SportMonks;

use App\API\SportMonks;
use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;

class SportMonksLeagueTableController extends Controller
{
    public function leaguetable(SportMonks $sportMonks, string $league)
    {
        $this->validateLeague($league);

        $seasonId = $sportMonks->getCurrentSeasonId(config("leagues.{$league}.league_id"));

        $standings = $sportMonks->get("standings/seasons/{$seasonId}", [
            'include' => 'participant;details;stage',
        ]);

        $teams = Collection::make($standings['data'] ?? [])
            ->where('stage.name', 'Regular Season');

        return view('1920x1080.sport-monks.leaguetable', [
            'teams' => $this->formatStanding($teams),
            'title' => config("leagues.{$league}.title"),
            'logo' => config("leagues.{$league}.logo"),
            'seasonEnded' => $standings['data'][0]['stage']['finished'] ?? false,
        ]);
    }

    public function leaguetableOne(SportMonks $sportMonks, string $league)
    {
        $this->validateLeague($league);

        $seasonId = $sportMonks->getCurrentSeasonId(config("leagues.{$league}.league_id"));

        $standings = $sportMonks->get("standings/seasons/{$seasonId}", [
            'include' => 'participant;details;stage',
        ]);

        $teamsSplitted = Collection::make($standings['data'] ?? [])
            ->where('stage.name', 'Regular Season')
            ->split(2);

        return view('1920x1080.sport-monks.leaguetable', [
            'teams' => $this->formatStanding($teamsSplitted->get(0)),
            'title' => config("leagues.{$league}.title"),
            'logo' => config("leagues.{$league}.logo"),
            'seasonEnded' => $standings['data'][0]['stage']['finished'] ?? false,
        ]);
    }

    public function leaguetableTwo(SportMonks $sportMonks, string $league)
    {
        $this->validateLeague($league);

        $seasonId = $sportMonks->getCurrentSeasonId(config("leagues.{$league}.league_id"));

        $standings = $sportMonks->get("standings/seasons/{$seasonId}", [
            'include' => 'participant;details;stage',
        ]);

        $teamsSplitted = Collection::make($standings['data'] ?? [])
            ->where('stage.name', 'Regular Season')
            ->split(2);

        return view('1920x1080.sport-monks.leaguetable', [
            'teams' => $this->formatStanding($teamsSplitted->get(1)),
            'title' => config("leagues.{$league}.title"),
            'logo' => config("leagues.{$league}.logo"),
            'seasonEnded' => $standings['data'][0]['stage']['finished'] ?? false,
        ]);
    }

    private function validateLeague(string $league): void
    {
        if (!config()->has("leagues.{$league}")) {
            abort(404);
        }
    }

    /**
     * @param \Illuminate\Support\Collection|null $standings
     * @return \Illuminate\Support\Collection<int, mixed>
     */
    private function formatStanding(Collection|null $standings): Collection
    {
        if ($standings === null) {
            return Collection::empty();
        }

        return $standings->map(function (array $item) {
            $types = Collection::make($item['details'])->mapWithKeys(fn (array $detail) => [
                $detail['type_id'] => $detail['value'],
            ]);

            return [
                'position' => $item['position'],
                'logo' => $item['participant']['image_path'],
                'team' => $item['participant']['name'],
                'points' => $item['points'],
                'games_played' => $types->get(129),
                'goals_scored' => $types->get(133),
                'goals_against' => $types->get(134),
            ];
        });
    }
}
