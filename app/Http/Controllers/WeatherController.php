<?php

namespace App\Http\Controllers;

use App\Actions\Forecast;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WeatherController extends Controller
{
    public function __invoke(Request $request, Forecast $forecast): View
    {
        $validation = Validator::make($request->all() ,[
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180'
        ]);

        if ($validation->fails()) {
            abort(404);
        }

        // $response = Http::get('https://data.buienradar.nl/2.0/feed/json')->json();

        try {
            $forecast = $forecast($request->float('lat'), $request->float('lng'));
        } catch (Exception $exception) {
            report($exception);
            abort(404);
        }

        return view('weather', [
         //   'actual' => $response['actual'],
            'forecast' => $forecast,
            'latitude' => $request->float('lat'),
            'longitude' => $request->float('lng'),
        ]);
    }
}
