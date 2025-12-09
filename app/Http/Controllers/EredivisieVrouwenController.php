<?php

namespace App\Http\Controllers;

use App\API\VoetbalDataCentre;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class EredivisieVrouwenController extends Controller
{
    public function leaguetable(VoetbalDataCentre $voetbalDataCentre)
    {
        $standingsData = $voetbalDataCentre->leageuTable('KNVB-DISTRICT-BETAALD-0100-01-726193');

        return view('eredivisie-vrouwen.leaguetable', [
            'teams' => $standingsData,
            'title' => 'Eredivisie vrouwen',
            'logo' => 'eredivisie-vrouwen-2023.png',
        ]);
    }

    public function leaguetableOne(VoetbalDataCentre $voetbalDataCentre)
    {
        $standingsData = $voetbalDataCentre->leageuTable('KNVB-DISTRICT-BETAALD-0100-01-726193');

        return view('eredivisie-vrouwen.leaguetable', [
            'teams' => array_slice($standingsData, 0, 6),
            'title' => 'Eredivisie vrouwen',
            'logo' => 'eredivisie-vrouwen-2023.png',
        ]);
    }

    public function leaguetableTwo(VoetbalDataCentre $voetbalDataCentre)
    {
        $standingsData = $voetbalDataCentre->leageuTable('KNVB-DISTRICT-BETAALD-0100-01-726193');

        return view('eredivisie-vrouwen.leaguetable', [
            'teams' => array_slice($standingsData, 6, 6),
            'title' => 'Eredivisie vrouwen',
            'logo' => 'eredivisie-vrouwen-2023.png',
        ]);
    }

    public function programOne(VoetbalDataCentre $voetbalDataCentre, int $offset)
    {
        $date = Carbon::today();
        $matches = Collection::empty();
        $maxWeeks = 0;

        while ($matches->count() < $offset && $maxWeeks < 7) {
            $response = $voetbalDataCentre->program(
                'KNVB-DISTRICT-BETAALD-0100-01-726193',
                $date->weekOfYear,
            );

            $maxWeeks++;
            $date->addWeek();

            if (!empty($response)) {
                $matches = Collection::make($response)
                    ->whereIn('matchStatus', ['PLANNED', 'SCHEDULED'])
                    ->groupBy('matchDate')
                    ->merge($matches);
            }
        }

        return view('eredivisie-vrouwen.program-one', [
            'matches' => $matches->sortKeys()->slice($offset - 1, 1),
            'title' => 'Eredivisie vrouwen',
            'logo' => 'eredivisie-vrouwen-2023.png',
        ]);
    }

    public function resultsOne(VoetbalDataCentre $voetbalDataCentre, int $offset)
    {
        $date = Carbon::today();
        $matches = Collection::empty();
        $maxWeeks = 0;

        while ($matches->count() < $offset && $maxWeeks < 7) {
            $response = $voetbalDataCentre->program(
                'KNVB-DISTRICT-BETAALD-0100-01-726193',
                $date->weekOfYear,
            );

            $maxWeeks++;
            $date->subWeek();

            if (!empty($response)) {
                $matches = Collection::make($response)
                    ->where('matchStatus', 'FINAL')
                    ->groupBy('matchDate')
                    ->merge($matches);
            }
        }

        return view('eredivisie-vrouwen.results-one', [
            'matches' => $matches->sortKeysDesc()->slice($offset - 1, 1),
            'title' => 'Eredivisie vrouwen',
            'logo' => 'eredivisie-vrouwen-2023.png',
        ]);
    }
}
