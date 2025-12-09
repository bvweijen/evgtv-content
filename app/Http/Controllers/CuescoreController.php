<?php

namespace App\Http\Controllers;

use App\API\Cuescore;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class CuescoreController extends Controller
{
    public function leaguetable(int $tournamentId, Cuescore $cuescore): View
    {
        $result = $cuescore->get('tournament', [
            'id' => $tournamentId,
        ]);

        if ($result === null || $result->isEmpty()) {
            abort(404);
        }

        return view('cuescore.leaguetable', [
            'name' => $result['name'],
            'standings' => Arr::first($result['standings']),
        ]);
    }

    public function program(int $tournamentId, int $offset, Cuescore $cuescore): View
    {
        $result = $cuescore->get('tournament', [
            'id' => $tournamentId,
        ]);

        if ($result === null || $result->isEmpty()) {
            abort(404);
        }


        $roundsPerPage = 2;
        $startRound = ($offset - 1) * $roundsPerPage + 1;
        $endRound = $startRound + $roundsPerPage - 1;

        return view('cuescore.program', [
            'name' => $result['name'],
            'matches' => Collection::make($result['matches'])
                ->whereIn('round', range($startRound, $endRound)),
        ]);
    }
}
