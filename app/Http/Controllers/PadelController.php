<?php

namespace App\Http\Controllers;

use App\API\Padel;
use Illuminate\Contracts\View\View;

class PadelController extends Controller
{
    public function __invoke(Padel $padel): View
    {
        $standings = $padel->standings([
            'sort_by' => 'ranking',
            'category' => 'men',
        ]);
        
        return view('1920x1080.padel.standings', [
            'standings' => $standings->take(10),
        ]);
    }
}
