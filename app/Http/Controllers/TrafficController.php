<?php

namespace App\Http\Controllers;

use App\API\TomTom;
use Illuminate\Contracts\View\View;

class TrafficController extends Controller
{
    public function __construct(
        private TomTom $tomTom,
    ) {
    }

    public function __invoke(): View
    {
        $trafficIncidents = $this->tomTom->getTrafficIncidents();

        return view('1920x1080.traffic', [
            'trafficIncidents' => $trafficIncidents,
        ]);
    }
}
