<?php

namespace App\Http\Controllers;

use App\Models\HollandseVeldenLeaguetable;
use App\Models\HollandseVeldenProgram;
use App\Models\HollandseVeldenResult;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

class HollandseVeldenController extends Controller
{
    public function leaguetable(string $league): View
    {
        $this->validateLeague($league);

        $teams = HollandseVeldenLeaguetable::query()
            ->where('league', $league)
            ->orderBy('position')
            ->get();

        return view('hollandse-velden.leaguetable', [
            'title' => config()->get("hollandse-velden.{$league}.title"),
            'logo' => config()->get("hollandse-velden.{$league}.logo"),
            'teams' => $teams,
        ]);
    }

    public function leaguetableOne(string $league): View
    {
        $this->validateLeague($league);

        $teams = HollandseVeldenLeaguetable::query()
            ->where('league', $league)
            ->orderBy('position')
            ->get()
            ->split(2)[0];

        return view('hollandse-velden.leaguetable', [
            'title' => config()->get("hollandse-velden.{$league}.title"),
            'logo' => config()->get("hollandse-velden.{$league}.logo"),
            'teams' => $teams,
        ]);
    }

    public function leaguetableTwo(string $league): View
    {
        $this->validateLeague($league);

        $teams = HollandseVeldenLeaguetable::query()
            ->where('league', $league)
            ->orderBy('position')
            ->get()
            ->split(2)[1];

        return view('hollandse-velden.leaguetable', [
            'title' => config()->get("hollandse-velden.{$league}.title"),
            'logo' => config()->get("hollandse-velden.{$league}.logo"),
            'teams' => $teams,
        ]);
    }

    public function programOne(string $league, int $offset): View
    {
        $this->validateLeague($league);

        $matchesForDay = HollandseVeldenProgram::query()
            ->where('league', $league)
            ->where('date', '>=', Date::today())
            ->orderBy('date')
            ->get()
            ->groupBy('date')
            ->slice($offset - 1, 1);

        return view('hollandse-velden.program-one', [
            'title' => config()->get("hollandse-velden.{$league}.title"),
            'logo' => config()->get("hollandse-velden.{$league}.logo"),
            'matches' => $matchesForDay->first() ?? new Collection(),
            'date' => $matchesForDay->keys()->first(),
        ]);
    }

    public function resultsOne(string $league, int $offset): View
    {
        $this->validateLeague($league);

        $matchesForDay = HollandseVeldenResult::query()
            ->where('league', $league)
            ->where('date', '<=', Date::today())
            ->orderByDesc('date')
            ->get()
            ->groupBy('date')
            ->slice($offset - 1, 1);

        return view('hollandse-velden.results-one', [
            'title' => config()->get("hollandse-velden.{$league}.title"),
            'logo' => config()->get("hollandse-velden.{$league}.logo"),
            'matches' => $matchesForDay->first() ?? new Collection(),
            'date' => $matchesForDay->keys()->first(),
        ]);
    }

    private function validateLeague(string $league): void
    {
        if (!config()->has("hollandse-velden.{$league}")) {
            abort(404);
        }
    }
}
