<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class TennisController extends Controller
{
    public function standings(string $competition): View
    {
        //$standings = $f1->standings($year)->take(10);
        $standings = [
            [1],
            [2],
            [3],
            [4],
            [5],
        ];

        return view('1920x1080.tennis.standings', [
            'standings' => $standings,
        ]);
    }
}
