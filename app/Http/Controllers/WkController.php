<?php

namespace App\Http\Controllers;

use App\API\SportMonks;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

class WkController extends Controller
{
    public function today(SportMonks $sportMonks): View
    {
        return view('world-cup.time', [
            'matches' => $sportMonks->fixuresByDate(Date::today()->format('Y-m-d')),
            'title' => 'Programma vandaag',
        ]);
    }

    public function tomorrow(SportMonks $sportMonks): View
    {
        return view('world-cup.time', [
            'matches' => $sportMonks->fixuresByDate(Date::tomorrow()->format('Y-m-d')),
            'title' => 'Programma morgen',
        ]);
    }

    public function group(SportMonks $sportMonks, string $group): View
    {
        $groups = $sportMonks->get('standings/season/18017', [
            'include' => 'standings.team',
        ]);

        $selectedGroup = Collection::make($groups['data'])
            ->where('name', 'Group ' . strtoupper($group))
            ->firstOrFail();

        $stages = $sportMonks->get('stages/season/18017', [
            'include' => 'fixtures.localTeam,fixtures.visitorTeam',
        ]);

        // Group A: 246691

        // 5 = Group stage
        $matches = Collection::make($stages['data'][5]['fixtures']['data'])
            ->where('group_id', $selectedGroup['id']);

        return view('world-cup.group', [
            'group' => $group,
            'standings' => $selectedGroup['standings']['data'],
            'matches' => $matches,
        ]);
    }

    public function groupProgram(SportMonks $sportMonks, string $group): View
    {
        $groups = $sportMonks->get('standings/season/18017', [
            'include' => 'standings.team',
        ]);

        $selectedGroup = Collection::make($groups['data'])
            ->where('name', 'Group ' . strtoupper($group))
            ->firstOrFail();

        $stages = $sportMonks->get('stages/season/18017', [
            'include' => 'fixtures.localTeam,fixtures.visitorTeam',
        ]);

        $matches = Collection::make($stages['data'][5]['fixtures']['data'])
            ->where('group_id', $selectedGroup['id']);

        return view('world-cup.group-program', [
            'group' => $group,
            'matches' => $matches,
        ]);
    }


    public function groupLeaguetable(SportMonks $sportMonks, string $group): View
    {
        $groups = $sportMonks->get('standings/season/18017', [
            'include' => 'standings.team',
        ]);

        $selectedGroup = Collection::make($groups['data'])
            ->where('name', 'Group ' . strtoupper($group))
            ->firstOrFail();

        return view('world-cup.group-leaguetable', [
            'group' => $group,
            'standings' => $selectedGroup['standings']['data'],
        ]);
    }

    public function eightFinale(SportMonks $sportMonks): View
    {
        $stages = $sportMonks->get('stages/season/18017', [
            'include' => 'fixtures.localTeam,fixtures.visitorTeam',
        ]);

        return view('world-cup.program', [
            'matches' => $stages['data'][4]['fixtures']['data'],
            'title' => '8ste finale',
        ]);
    }

    public function quarterFinale(SportMonks $sportMonks): View
    {
        $stages = $sportMonks->get('stages/season/18017', [
            'include' => 'fixtures.localTeam,fixtures.visitorTeam',
        ]);

        return view('world-cup.program', [
            'matches' => $stages['data'][3]['fixtures']['data'],
            'title' => 'Kwartfinale',
        ]);
    }

    public function halfFinale(SportMonks $sportMonks): View
    {
        $stages = $sportMonks->get('stages/season/18017', [
            'include' => 'fixtures.localTeam,fixtures.visitorTeam',
        ]);

        return view('world-cup.program', [
            'matches' => $stages['data'][2]['fixtures']['data'],
            'title' => 'Halve finale',
        ]);
    }

    public function finale(SportMonks $sportMonks): View
    {
        $stages = $sportMonks->get('stages/season/18017', [
            'include' => 'fixtures.localTeam,fixtures.visitorTeam',
        ]);

        return view('world-cup.program', [
            'matches' => $stages['data'][0]['fixtures']['data'],
            'title' => 'Finale',
        ]);
    }

    public function thirdPlace(SportMonks $sportMonks): View
    {
        $stages = $sportMonks->get('stages/season/18017', [
            'include' => 'fixtures.localTeam,fixtures.visitorTeam',
        ]);

        return view('world-cup.program', [
            'matches' => $stages['data'][1]['fixtures']['data'],
            'title' => '3de plek',
        ]);
    }
}
