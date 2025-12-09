<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\HollandseVeldenLeaguetable
 *
 * @property int $id
 * @property string $league
 * @property int $position
 * @property string $name
 * @property string $shirt
 * @property int $matches
 * @property int $wins
 * @property int $ties
 * @property int $losses
 * @property int $points
 * @property int $goals_for
 * @property int $goals_against
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HollandseVeldenLeaguetable newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HollandseVeldenLeaguetable newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HollandseVeldenLeaguetable query()
 * @mixin \Eloquent
 */
class HollandseVeldenLeaguetable extends Model
{
    protected $fillable = [
        'position',
        'name',
        'shirt',
        'matches',
        'wins',
        'ties',
        'losses',
        'points',
        'goals_for',
        'goals_against',
    ];
}
