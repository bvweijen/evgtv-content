<?php

namespace App\Http\Controllers;

use App\Actions\SportLinkMatches;
use App\API\SportLink;
use Illuminate\Contracts\View\View;

class SportLinkController extends Controller
{
    public function programAndResult(
        string $clientId,
        int $offset,
        SportLinkMatches $sportLinkMatches,
    ): View {
        $matches = $sportLinkMatches->__invoke($clientId);

        return view('sport-link.program-and-results', [
            'matches' => $matches->slice(($offset - 1) * 20, 20),
            'title' => '',
            'background' => $this->getBackground($clientId),
        ]);
    }

    public function poule(string $clientId, string $pouleId, SportLink $sportLink): View
    {
        $pouleList = $sportLink->pouleList($clientId);
        $pouleStanding = $sportLink->poule($clientId, $pouleId);
        $selectedPouleInfo = $pouleList->firstWhere('poulecode', $pouleId);

        $pouleTitle = isset($selectedPouleInfo['teamnaam'])
            ? explode(' ', $selectedPouleInfo['teamnaam'])[0]
            : 'Poulestand';

        // 1920x1080
        return view('sport-link.standings', [
            'standings' => $pouleStanding,
            'title' => $pouleTitle,
            'background' => $this->getBackground($clientId),
        ]);
    }

    public function poules(string $clientId, string $pouleId, SportLink $sportLink): View
    {
        $pouleList = $sportLink->pouleList($clientId);

        $poules = explode(',', trim($pouleId));
        $pouleStandings = [];

        foreach ($poules as $poule) {
            $selectedPouleInfo = $pouleList->firstWhere('poulecode', $poule);
            $pouleTitle = isset($selectedPouleInfo['teamnaam'])
                ? explode(' ', $selectedPouleInfo['teamnaam'])[0]
                : 'Poulestand';

            $pouleStandings[$pouleTitle] = $sportLink->poule($clientId, $poule);
        }

        // 1920x1080
        return view('sport-link.standings-multiple', [
            'pouleStandings' => $pouleStandings,
            'title' => 'Poulestanden',
            'background' => $this->getBackground($clientId),
        ]);
    }

    private function getBackground(string $clientId): ?string
    {
        return match ($clientId) {
            'Km6uucCqYN' => 'dcv',
            'RjsQDfwpAe' => 'xerxes',
            default => null,
        };
    }
}
