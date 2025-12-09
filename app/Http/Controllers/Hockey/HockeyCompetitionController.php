<?php

namespace App\Http\Controllers\Hockey;

use App\API\Hockey\HockeyCompetition;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

class HockeyCompetitionController extends Controller
{
    public function matches(string $competitionId, HockeyCompetition $hockey): View
    {
        $matches = $hockey->competitionMatches($competitionId)
            ->map(function (array $match) {
                $match['date'] = Date::parse($match['datetime'])->timezone('Europe/Amsterdam');

                return $match;
            })
            ->groupBy(fn (array $match) => $match['date']->format('Y-m-d'))
            ->take(2);

        return view('1920x1080.hockey.matches', [
            'background' => $this->getBackgroundImage($competitionId),
            'logo' => $this->getLogo($competitionId),
            'competition' => $hockey->competition($competitionId),
            'matches' => $matches,
        ]);
    }

    public function results(string $competitionId, HockeyCompetition $hockey): View
    {
        $results = $hockey->competitionResults($competitionId)
            ->map(function (array $match) {
                $match['date'] = Date::parse($match['datetime'])->timezone('Europe/Amsterdam');

                return $match;
            })
            ->groupBy(fn (array $match) => $match['date']->format('Y-m-d'))
            ->take(2)
            ->reverse();

        return view('1920x1080.hockey.results', [
            'background' => $this->getBackgroundImage($competitionId),
            'logo' => $this->getLogo($competitionId),
            'competition' => $hockey->competition($competitionId),
            'results' => $results,
        ]);
    }

    public function standings(string $competitionId, int $offset, HockeyCompetition $hockey): View
    {
        $standings = $hockey->competitionStandings($competitionId);
        $standings = $standings->split(2)[$offset - 1] ?? Collection::empty();

        return view('1920x1080.hockey.standings-6', [
            'background' => $this->getBackgroundImage($competitionId),
            'logo' => $this->getLogo($competitionId),
            'competition' => $hockey->competition($competitionId),
            'standings' => $standings,
        ]);
    }

    public function standingsAll(string $competitionId, HockeyCompetition $hockey): View
    {
        return view('1920x1080.hockey.standings', [
            'background' => $this->getBackgroundImage($competitionId),
            'logo' => $this->getLogo($competitionId),
            'competition' => $hockey->competition($competitionId),
            'standings' => $hockey->competitionStandings($competitionId),
        ]);
    }

    private function getBackgroundImage(string $competitionId): string
    {
        return match ($competitionId) {
            'N1' => 'images/hockey/hoofdklasse-heren.jpg',
            default => 'images/hockey/hoofdklasse-dames.jpg',
        };
    }

    private function getLogo(string $competitionId): string
    {
        return match ($competitionId) {
            'N1' => 'images/hockey/hoofdklasse-heren-logo.png',
            default => 'images/hockey/hoofdklasse-dames-logo.png',
        };
    }
}
