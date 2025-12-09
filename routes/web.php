<?php

use App\Http\Controllers\ChampionsLeagueDutchController;
use App\Http\Controllers\ChampionsLeagueV2Controller;
use App\Http\Controllers\CuescoreController;
use App\Http\Controllers\DartsController;
use App\Http\Controllers\EredivisieVrouwenController;
use App\Http\Controllers\F1Controller;
use App\Http\Controllers\Hockey\HockeyCompetitionController;
use App\Http\Controllers\HollandseVeldenController;
use App\Http\Controllers\NuNewsController;
use App\Http\Controllers\NuVideoController;
use App\Http\Controllers\OmroepZeelandController;
use App\Http\Controllers\OvController;
use App\Http\Controllers\PadelController;
use App\Http\Controllers\RssController;
use App\Http\Controllers\SchipholController;
use App\Http\Controllers\SportLinkController;
use App\Http\Controllers\SportMonks\SportMonksLeagueTableController;
use App\Http\Controllers\SportMonks\SportMonksProgramController;
use App\Http\Controllers\SportMonks\SportMonksResultController;
use App\Http\Controllers\SportMonks\SportMonksTournamentController;
use App\Http\Controllers\TrafficController;
use App\Http\Controllers\V2\SportMonks\SportMonksTopScoreController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\WkController;
use Illuminate\Support\Facades\Route;

Route::get('/nu/sport/{number}', [NuNewsController::class, 'sport']);
Route::get('/nu/achterklap/{number}', [NuNewsController::class, 'achterklap']);
Route::get('/nu/algemeen/{number}', [NuNewsController::class, 'algemeen']);
Route::get('/nu/videos/{number}', NuVideoController::class);
Route::get('/omroep-zeeland/{number}', OmroepZeelandController::class);
Route::get('/video/{number}', NuVideoController::class);
Route::get('/weer/', WeatherController::class);
Route::view('/ek-2024/', 'ek2024');

Route::get('/rss/{type}/{number}', RssController::class)->where('number', '[1-9]+');
Route::get('/ov/{location}', OvController::class);

Route::get('/eredivisie-vrouwen/stand', [EredivisieVrouwenController::class, 'leaguetable']);
Route::get('/eredivisie-vrouwen/stand/1', [EredivisieVrouwenController::class, 'leaguetableOne']);
Route::get('/eredivisie-vrouwen/stand/2', [EredivisieVrouwenController::class, 'leaguetableTwo']);
Route::get('/eredivisie-vrouwen/programma/{offset}', [EredivisieVrouwenController::class, 'programOne'])->where('offset', '[1-9]+');
Route::get('/eredivisie-vrouwen/uitslagen/{offset}', [EredivisieVrouwenController::class, 'resultsOne'])->where('offset', '[1-9]+');

Route::get('/cuescore/{tournamentId}/stand', [CuescoreController::class, 'leaguetable'])->where('tournamentId', '[0-9]+');
Route::get('/cuescore/{tournamentId}/programma/{offset}', [CuescoreController::class, 'program'])
    ->where('tournamentId', '[0-9]+')
    ->where('offset', '[0-9]+');

Route::get('/h/{league}/stand', [HollandseVeldenController::class, 'leaguetable']);
Route::get('/h/{league}/stand/1', [HollandseVeldenController::class, 'leaguetableOne']);
Route::get('/h/{league}/stand/2', [HollandseVeldenController::class, 'leaguetableTwo']);
Route::get('/h/{league}/programma', [HollandseVeldenController::class, 'program']);
Route::get('/h/{league}/programma/{offset}', [HollandseVeldenController::class, 'programOne'])->where('offset', '[1-9]+');
Route::get('/h/{league}/uitslagen', [HollandseVeldenController::class, 'results']);
Route::get('/h/{league}/uitslagen/{offset}', [HollandseVeldenController::class, 'resultsOne'])->where('offset', '[1-9]+');

// Route::get('/{league}/stand', [SportMonksLeagueTableController::class, 'leaguetable']); // Not supported anymore
Route::get('/{league}/stand/1', [SportMonksLeagueTableController::class, 'leaguetableOne']);
Route::get('/{league}/stand/2', [SportMonksLeagueTableController::class, 'leaguetableTwo']);
Route::get('/{league}/programma/{offset}', SportMonksProgramController::class)->where('offset', '[1-9]+');
Route::get('/{league}/uitslagen/{offset}', SportMonksResultController::class)->where('offset', '[1-9]+');
Route::get('/{league}/topscorers', SportMonksTopScoreController::class);

Route::get('/champions-league/round/{round}/{offset}', [ChampionsLeagueV2Controller::class, 'round'])
    ->where('round', '[12345678]')
    ->where('offset', '[12]');

Route::get('/champions-league/dutch/{offset}', [ChampionsLeagueDutchController::class, 'round'])
    ->where('offset', '[12]');

Route::get('/champions-league/round-standings/{offset}', [ChampionsLeagueV2Controller::class, 'roundStandings'])->where('offset', '[123]');
Route::get('/champions-league/standings/{round}', [ChampionsLeagueV2Controller::class, 'standings'])->where('round', '[123]');
Route::get('/champions-league/knock-out/{round}', [ChampionsLeagueV2Controller::class, 'knockOut'])->where('round', '[12]');
Route::get('/champions-league/round-of-16/{round}', [ChampionsLeagueV2Controller::class, 'roundOfSixteen'])->where('round', '[12]');
Route::get('/champions-league/quarter-finals/', [ChampionsLeagueV2Controller::class, 'quarterFinals']);
Route::get('/champions-league/semi-finals/', [ChampionsLeagueV2Controller::class, 'semiFinals']);
Route::get('/champions-league/final/', [ChampionsLeagueV2Controller::class, 'finals']);

Route::get('/wk/groep/{group}', [WkController::class, 'group']);
Route::get('/wk/groep/{group}/programma', [WkController::class, 'groupProgram']);
Route::get('/wk/groep/{group}/stand', [WkController::class, 'groupLeaguetable']);
Route::get('/wk/vandaag', [WkController::class, 'today']);
Route::get('/wk/morgen', [WkController::class, 'tomorrow']);
Route::get('/wk/8', [WkController::class, 'eightFinale']);
Route::get('/wk/4', [WkController::class, 'quarterFinale']);
Route::get('/wk/2', [WkController::class, 'halfFinale']);
Route::get('/wk/3', [WkController::class, 'thirdPlace']);
Route::get('/wk/1', [WkController::class, 'finale']);

Route::get('/schiphol/vertrek', [SchipholController::class, 'departures'])->name('schiphol.departures');
Route::get('/schiphol/aankomst', [SchipholController::class, 'arrivals'])->name('schiphol.arrivals');

// 1920x1080 routes
//Route::get('/v2/{league}/stand', [V2\SportMonks\SportMonksLeagueTableController::class, 'leaguetable']);
//Route::get('/v2/{league}/stand/1', [V2\SportMonks\SportMonksLeagueTableController::class, 'leaguetableOne']);
//Route::get('/v2/{league}/stand/2', [V2\SportMonks\SportMonksLeagueTableController::class, 'leaguetableTwo']);
//Route::get('/v2/{league}/programma/{offset}', V2\SportMonks\SportMonksProgramController::class)->where('offset', '[1-9]+');
//Route::get('/v2/{league}/uitslagen/{offset}', V2\SportMonks\SportMonksResultController::class)->where('offset', '[1-9]+');
//
//Route::get('/v2/h/{league}/stand', [V2\HollandseVeldenController::class, 'leaguetable']);
//Route::get('/v2/h/{league}/stand/1', [V2\HollandseVeldenController::class, 'leaguetableOne']);
//Route::get('/v2/h/{league}/stand/2', [V2\HollandseVeldenController::class, 'leaguetableTwo']);
//Route::get('/v2/h/{league}/programma/{offset}', [V2\HollandseVeldenController::class, 'programOne'])->where('offset', '[1-9]+');
//Route::get('/v2/h/{league}/uitslagen/{offset}', [V2\HollandseVeldenController::class, 'resultsOne'])->where('offset', '[1-9]+');

Route::get('/sport-link/{code}/{offset}', [SportLinkController::class, 'programAndResult'])->where('offset', '[1-9]+');
Route::get('/sport-link/{code}/poule/{pouleId}', [SportLinkController::class, 'poule'])->where('offset', '[1-9]+');
Route::get('/sport-link/{code}/poules/{pouleIds}', [SportLinkController::class, 'poules'])->where('offset', '[1-9]+');

Route::get('/t/{league}/groep/{group}/programma', [SportMonksTournamentController::class, 'groupProgram']);
Route::get('/t/{league}/groep/{group}/stand', [SportMonksTournamentController::class, 'groupLeaguetable']);
Route::get('/t/{league}/8/1', [SportMonksTournamentController::class, 'eightFinaleOne']);
Route::get('/t/{league}/8/2', [SportMonksTournamentController::class, 'eightFinaleTwo']);
Route::get('/t/{league}/4', [SportMonksTournamentController::class, 'quarterFinale']);
Route::get('/t/{league}/2', [SportMonksTournamentController::class, 'halfFinale']);
Route::get('/t/{league}/1', [SportMonksTournamentController::class, 'finale']);

Route::get('/traffic', TrafficController::class);
Route::get('/f1/{year}/standings', [F1Controller::class, 'standings']);

Route::get('/tennis/{competition}/standings', [F1Controller::class, 'standings']);
Route::get('/darts', DartsController::class);
Route::get('/padel', PadelController::class);

Route::get('/hockey/competition/{competitionId}/standings', [HockeyCompetitionController::class, 'standingsAll']);
Route::get('/hockey/competition/{competitionId}/standings/{offset}', [HockeyCompetitionController::class, 'standings'])->where('offset', '[1-2]+');
Route::get('/hockey/competition/{competitionId}/matches', [HockeyCompetitionController::class, 'matches']);
Route::get('/hockey/competition/{competitionId}/results', [HockeyCompetitionController::class, 'results']);

