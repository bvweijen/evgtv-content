<?php

namespace App\Http\Controllers;

use App\API\SportMonks;
use App\Http\Controllers\SportMonks\SportMonksTournamentController;
use Illuminate\Contracts\View\View;

class ChampionsLeagueController extends Controller
{
    private SportMonksTournamentController $controller;

    public function __construct(SportMonksTournamentController $controller)
    {
        $this->controller = $controller;
    }

    public function group(SportMonks $sportMonks, string $group): View
    {
        // TODO: Replace with SportMonksTournamentController
        return $this->controller->group($sportMonks, 'champions-league', $group);
    }

    public function groupProgram(SportMonks $sportMonks, string $group): View
    {
        // TODO: Replace with SportMonksTournamentController
        return $this->controller->groupProgram($sportMonks, 'champions-league', $group);
    }

    public function groupLeaguetable(SportMonks $sportMonks, string $group): View
    {
        // TODO: Replace with SportMonksTournamentController
        return $this->controller->groupLeaguetable($sportMonks, 'champions-league', $group);
    }

    public function eightFinaleOne(SportMonks $sportMonks): View
    {
        // TODO: Replace with SportMonksTournamentController
        return $this->controller->eightFinaleOne($sportMonks, 'champions-league');
    }

    public function eightFinaleTwo(SportMonks $sportMonks): View
    {
        // TODO: Replace with SportMonksTournamentController
        return $this->controller->eightFinaleTwo($sportMonks, 'champions-league');
    }

    public function quarterFinale(SportMonks $sportMonks): View
    {
        // TODO: Replace with SportMonksTournamentController
        return $this->controller->quarterFinale($sportMonks, 'champions-league');
    }

    public function halfFinale(SportMonks $sportMonks): View
    {
        // TODO: Replace with SportMonksTournamentController
        return $this->controller->halfFinale($sportMonks, 'champions-league');
    }

    public function finale(SportMonks $sportMonks): View
    {
        // TODO: Replace with SportMonksTournamentController
        return $this->controller->finale($sportMonks, 'champions-league');
    }
}
