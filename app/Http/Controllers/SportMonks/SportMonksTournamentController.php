<?php

namespace App\Http\Controllers\SportMonks;

use App\API\SportMonks;
use App\Enum\StageNames;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

class SportMonksTournamentController extends Controller
{
    public function groupProgram(
        SportMonks $sportMonks,
        string $league,
        string $group,
    ): View {
        $groupStandings = $this->getGroup($sportMonks, $league, $group);

        $stages = $this->getStages($sportMonks, $league)
            ->where('name', StageNames::GROUP_STAGE)
            ->first();

        $matches = Collection::make($stages['fixtures'])
            ->where('group_id', $groupStandings->first()['group_id'])
            ->sortBy('starting_at');

        return view('1920x1080.sport-monks.tournaments.group-program', [
            'group' => $group,
            'matches' => $this->formatMatches($matches),
            'title' => config("leagues.tournaments.{$league}.title"),
            'logo' => config("leagues.tournaments.{$league}.logo"),
            'background' => config("leagues.tournaments.{$league}.background"),
        ]);
    }


    public function groupLeaguetable(
        SportMonks $sportMonks,
        string $league,
        string $group
    ): View {
        $groupStandings = $this
            ->getGroup($sportMonks, $league, $group)
            ->sortBy('position');

        return view('1920x1080.sport-monks.tournaments.group-leaguetable', [
            'group' => $group,
            'standings' => $this->formatStanding($groupStandings),
            'title' => config("leagues.tournaments.{$league}.title"),
            'logo' => config("leagues.tournaments.{$league}.logo"),
        ]);
    }

    public function eightFinaleOne(SportMonks $sportMonks, string $league): View
    {
        $stages = $this->getStages($sportMonks, $league)
            ->where('name', StageNames::ROUND_OF_16)
            ->first();

        $matches = Collection::make($stages['fixtures'])
            ->sortBy('starting_at')
            ->values();

        return view('1920x1080.sport-monks.tournaments.program', [
            'matches' => $this->formatMatches($matches->split(2)->get(0)),
            'title' => config("leagues.tournaments.{$league}.title"),
            'subTitle' => '8ste finale',
            'logo' => config("leagues.tournaments.{$league}.logo"),
        ]);
    }

    public function eightFinaleTwo(SportMonks $sportMonks, string $league): View
    {
        $stages = $this->getStages($sportMonks, $league)
            ->where('name', StageNames::ROUND_OF_16)
            ->first();

        $matches = Collection::make($stages['fixtures'])
            ->sortBy('starting_at')
            ->values();

        return view('1920x1080.sport-monks.tournaments.program', [
            'matches' => $this->formatMatches($matches->split(2)->get(1)),
            'title' => config("leagues.tournaments.{$league}.title"),
            'subTitle' => '8ste finale',
            'logo' => config("leagues.tournaments.{$league}.logo"),
        ]);
    }

    public function quarterFinale(SportMonks $sportMonks, string $league): View
    {
        $stages = $this->getStages($sportMonks, $league)
            ->where('name', StageNames::QUARTER_FINALS)
            ->first();

        $matches = Collection::make($stages['fixtures'])
            ->sortBy('starting_at')
            ->groupBy('aggregate_id')
            ->map(fn (Collection $matches) => $this->formatMatches($matches));

        return view('1920x1080.sport-monks.tournaments.program-quarter', [
            'matches' => $matches,
            'title' => config("leagues.tournaments.{$league}.title"),
            'subTitle' => 'Kwartfinale',
            'logo' => config("leagues.tournaments.{$league}.logo"),
        ]);
    }

    public function halfFinale(SportMonks $sportMonks, string $league): View
    {
        $stages = $this->getStages($sportMonks, $league)
            ->where('name', StageNames::SEMI_FINALS)
            ->first();

        $matches = Collection::make($stages['fixtures'])
            ->sortBy('starting_at')
            ->groupBy('leg')
            ->map(fn (Collection $matches) => $this->formatMatches($matches));

        // quarter because of whiteline between matches
        return view('1920x1080.sport-monks.tournaments.program-quarter', [
            'matches' => $matches,
            'title' => config("leagues.tournaments.{$league}.title"),
            'subTitle' => 'Halve finale',
            'logo' => config("leagues.tournaments.{$league}.logo"),
        ]);
    }

    public function finale(SportMonks $sportMonks, string $league): View
    {
        $stages = $this->getStages($sportMonks, $league)
            ->where('name', StageNames::FINAL_ROUND)
            ->first();

        $matches = Collection::make($stages['fixtures'])
            ->sortBy('starting_at')
            ->values();

        return view('1920x1080.sport-monks.tournaments.program', [
            'matches' => $this->formatMatches($matches),
            'title' => config("leagues.tournaments.{$league}.title"),
            'subTitle' => 'Finale',
            'logo' => config("leagues.tournaments.{$league}.logo"),
        ]);
    }

    private function getGroup(SportMonks $sportMonks, string $league, string $group): Collection
    {
        $groups = $sportMonks->get('standings/seasons/' . config("leagues.tournaments.{$league}.season_id"), [
            'include' => 'participant;group;details',
        ]);

        return Collection::make($groups['data'])
            ->where('group.name', 'Group ' . strtoupper($group))
            ->values();
    }

    private function getStages(SportMonks $sportMonks, string $league): Collection
    {
        $season = config("leagues.tournaments.{$league}.season_id");

        $results =  $sportMonks->get('stages/seasons/' . $season, [
            'include' => 'fixtures.participants;fixtures.scores',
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
                'starting_at' => Date::parse($match['starting_at'], 'UTC')->setTimezone('Europe/Amsterdam'),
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

    private function validateLeague(string $league): void
    {
        if (!config()->has("leagues.tournaments.{$league}")) {
            abort(404);
        }
    }
}
