<?php

namespace App\Http\Controllers\Hockey;

use App\API\Hockey\Hockey;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class HockeyTeamController extends Controller
{


    public function teamMatches(string $teamId, Hockey $hockey): View
    {
        return view('1920x1080.hockey.matches', [
            'team' => $hockey->team($teamId),
            'matches' => $hockey->teamMatches($teamId),
        ]);
    }
}
