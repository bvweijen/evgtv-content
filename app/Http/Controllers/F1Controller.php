<?php

namespace App\Http\Controllers;

use App\API\F1;
use Illuminate\Contracts\View\View;

class F1Controller extends Controller
{
    public function standings(int $year, F1 $f1): View
    {
        $standings = $f1->standings($year)->take(10);

        return view('1920x1080.f1.standings', [
            'standings' => $standings,
        ]);
    }
}
