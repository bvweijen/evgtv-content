<?php

namespace App\Support\HollandseVelden;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

class ProgramOrResultNew
{
    public static function fromArray(string $league, array $items, Collection $shirts): array
    {
        $now = Date::now();

        return array_map(function (array $item) use ($now, $shirts, $league) {
            return [
                'league' => $league,
                'status' => $item['status'] ?? '-',
                'date' => $item['date'],
                'home' => $item['home'],
                'home_shirt' => $shirts->get($item['home']),
                'away' => $item['away'],
                'away_shirt' => $shirts->get($item['away']),
                'home_goals' => $item['homeGoals'],
                'away_goals' => $item['awayGoals'],
                'result' => $item['result'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }, $items);
    }
}
