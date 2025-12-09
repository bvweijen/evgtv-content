<?php

namespace App\Support\HollandseVelden;

use Illuminate\Support\Facades\Date;

class LeaguetableNew
{
    public static function fromArray(string $league, array $leagueTable): array
    {
        $now = Date::now();

        return array_map(function (array $item) use ($now, $league) {
            return [
                'league' => $league,
                'position' => $item['position'],
                'name' => $item['name'],
                'shirt' => $item['shirt'],
                'matches' => $item['matches'],
                'wins' => $item['wins'],
                'ties' => $item['ties'],
                'losses' => $item['losses'],
                'points' => $item['points'],
                'goals_for' => $item['goalsFor'],
                'goals_against' => $item['goalsAgainst'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }, $leagueTable);
    }
}
