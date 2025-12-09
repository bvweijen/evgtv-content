<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\KeukenKampioenResult
 *
 * @property int $id
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $date
 * @property string $home
 * @property string|null $home_shirt
 * @property string $away
 * @property string|null $away_shirt
 * @property int $home_goals
 * @property int $away_goals
 * @property string $result
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HollandseVeldenResult newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HollandseVeldenResult newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HollandseVeldenResult query()
 * @mixin \Eloquent
 */
class HollandseVeldenResult extends Model
{
    protected $casts = [
        'date' => 'date',
    ];

    protected $fillable = [
        'status',
        'starts_at',
        'home',
        'away',
        'home_goals',
        'away_goals',
        'result',
    ];
}
