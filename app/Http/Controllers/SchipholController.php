<?php

namespace App\Http\Controllers;

use App\API\Schiphol;
use Exception;

class SchipholController extends Controller
{
    public function departures(Schiphol $schiphol)
    {
        try {
            $flights = $schiphol->departures()->map(function ($arrival) use ($schiphol) {
                $arrival['destination'] = $schiphol->destination($arrival['route']['destinations'][0]);
                $arrival['airplane'] = $schiphol->airline($arrival['prefixIATA']);

                return $arrival;
            });

            return view('schiphol.departures', [
                'flights' => $flights,
            ]);
        } catch (Exception $exception) {
            report($exception);

            return view('schiphol.empty', [
                'arrival' => false,
            ]);
        }
    }

    public function arrivals(Schiphol $schiphol)
    {
        try {
            $flights = $schiphol->arrivals()->map(function ($arrival) use ($schiphol) {
                $arrival['destination'] = $schiphol->destination($arrival['route']['destinations'][0]);
                $arrival['airplane'] = $schiphol->airline($arrival['prefixIATA']);

                return $arrival;
            });

            return view('schiphol.arrivals', [
                'flights' => $flights,
            ]);
        } catch (Exception $exception) {
            report($exception);

            return view('schiphol.empty', [
                'arrival' => true,
            ]);
        }
    }
}
