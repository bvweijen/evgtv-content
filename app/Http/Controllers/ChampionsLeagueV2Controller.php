<?php

namespace App\Http\Controllers;

use App\API\SportMonks;
use App\Enum\StageNames;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

class ChampionsLeagueV2Controller extends Controller
{
    public function round(string $round, string $offset, SportMonks $sportMonks): View
    {
        $currentSeasonId = $sportMonks->getCurrentSeasonId(
            config("leagues.tournaments.champions-league.league_id"),
        );

        $stages = $this->getStagesBySeasonId($sportMonks, $currentSeasonId)
            ->where('name', StageNames::LEAGUE_STAGE)
            ->first();

        $selectedRound = Collection::make($stages['rounds'])
            ->where('name', $round)
            ->firstOrFail();

        $matches = Collection::make($stages['fixtures'])
            ->where('round_id', $selectedRound['id'])
            ->sortBy('starting_at')
            ->skip(($offset - 1) * 9)
            ->take(9);

        return view('champions-league-v2.round', [
            'round' => $round,
            'matches' => $this->formatMatches($matches),
            'title' => config("leagues.tournaments.champions-league.title"),
            'logo' => config("leagues.tournaments.champions-league.logo"),
        ]);
    }

    public function roundStandings(string $offset, SportMonks $sportMonks): View
    {
        $currentSeasonId = $sportMonks->getCurrentSeasonId(
            config("leagues.tournaments.champions-league.league_id"),
        );

        $standings = $sportMonks->get('standings/seasons/' . $currentSeasonId, [
            'include' => 'participant;details',
        ]);

        $teams = Collection::make($standings['data'])
            ->skip(($offset - 1) * 12)
            ->take(12);

        return view('champions-league-v2.round-standings', [
            'teams' => $this->formatStanding($teams),
            'title' => config("leagues.tournaments.champions-league.title"),
            'logo' => config("leagues.tournaments.champions-league.logo"),
        ]);
    }

    public function knockOut(string $round, SportMonks $sportMonks): View
    {
        $currentSeasonId = $sportMonks->getCurrentSeasonId(
            config("leagues.tournaments.champions-league.league_id"),
        );

        $stages = $this->getStagesBySeasonId($sportMonks, $currentSeasonId)
            ->where('name', StageNames::KNOCKOUT_ROUND_PLAY_OFFS)
            ->first();

        $matches = Collection::make($stages['fixtures'])
            ->sortBy('starting_at')
            ->skip(($round - 1) * 8)
            ->take(8);

        return view('champions-league-v2.simple', [
            'subtitle' => 'Knock-out',
            'matches' => $this->formatMatches($matches),
            'title' => config("leagues.tournaments.champions-league.title"),
            'logo' => config("leagues.tournaments.champions-league.logo"),
        ]);
    }

    public function roundOfSixteen(string $round, SportMonks $sportMonks): View
    {
        $currentSeasonId = $sportMonks->getCurrentSeasonId(
            config("leagues.tournaments.champions-league.league_id"),
        );

        $stages = $this->getStagesBySeasonId($sportMonks, $currentSeasonId)
            ->where('name', StageNames::ROUND_OF_16)
            ->first();

        $matches = Collection::make($stages['fixtures'])
            ->sortBy('starting_at')
            ->skip(($round - 1) * 8)
            ->take(8);

        return view('champions-league-v2.simple', [
            'subtitle' => 'Achtste finale',
            'matches' => $this->formatMatches($matches),
            'title' => config("leagues.tournaments.champions-league.title"),
            'logo' => config("leagues.tournaments.champions-league.logo"),
        ]);
    }

    public function quarterFinals(SportMonks $sportMonks): View
    {
        $currentSeasonId = $sportMonks->getCurrentSeasonId(
            config("leagues.tournaments.champions-league.league_id"),
        );

        $stages = $this->getStagesBySeasonId($sportMonks, $currentSeasonId)
            ->where('name', StageNames::QUARTER_FINALS)
            ->first();

        $matches = Collection::make($stages['fixtures'])->sortBy('starting_at');

        return view('champions-league-v2.simple', [
            'subtitle' => 'Kwartfinales',
            'matches' => $this->formatMatches($matches),
            'title' => config("leagues.tournaments.champions-league.title"),
            'logo' => config("leagues.tournaments.champions-league.logo"),
        ]);
    }

    public function semiFinals(SportMonks $sportMonks): View
    {
        $currentSeasonId = $sportMonks->getCurrentSeasonId(
            config("leagues.tournaments.champions-league.league_id"),
        );

        $stages = $this->getStagesBySeasonId($sportMonks, $currentSeasonId)
            ->where('name', StageNames::SEMI_FINALS)
            ->first();

        $matches = Collection::make($stages['fixtures'])->sortBy('starting_at');

        return view('champions-league-v2.simple', [
            'subtitle' => 'Halve finale',
            'matches' => $this->formatMatches($matches),
            'title' => config("leagues.tournaments.champions-league.title"),
            'logo' => config("leagues.tournaments.champions-league.logo"),
        ]);
    }

    public function finals(SportMonks $sportMonks): View
    {
        $currentSeasonId = $sportMonks->getCurrentSeasonId(
            config("leagues.tournaments.champions-league.league_id"),
        );

        $stages = $this->getStagesBySeasonId($sportMonks, $currentSeasonId)
            ->where('name', StageNames::FINAL_ROUND)
            ->first();

        $matches = Collection::make($stages['fixtures'])->sortBy('starting_at');

        return view('champions-league-v2.simple', [
            'subtitle' => 'Finale',
            'matches' => $this->formatMatches($matches),
            'title' => config("leagues.tournaments.champions-league.title"),
            'logo' => config("leagues.tournaments.champions-league.logo"),
        ]);
    }

    public function standings(int $round, SportMonks $sportMonks): View
    {
        $currentSeasonId = $sportMonks->getCurrentSeasonId(
            config("leagues.tournaments.champions-league.league_id"),
        );

        $standings = $sportMonks->get('standings/seasons/' . $currentSeasonId, [
            'include' => 'participant;details',
        ]);

        $teams = match ($round) {
            1 => Collection::make($standings['data'])->take(8),
            2 => Collection::make($standings['data'])->skip(8)->take(16),
            3 => Collection::make($standings['data'])->skip(24),
        };

        return view('champions-league-v2.standings', [
            'round' => $round,
            'teams' => $this->formatStanding($teams),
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
                'starting_at' => Date::parse($match['starting_at'], 'UTC')->timezone('Europe/Amsterdam'),
                'status_id' => $match['state_id'],
                'name' => $match['name'],
                'leg' => $match['leg'],
                'home' => $home,
                'away' => $away,
            ];
        });
    }

    /**
     * @param \Illuminate\Support\Collection|null $standings
     * @return \Illuminate\Support\Collection<int, mixed>
     */
    private function formatStanding(?Collection $standings): Collection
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
