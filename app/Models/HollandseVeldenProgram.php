<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\KeukenKampioenProgram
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
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HollandseVeldenProgram newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HollandseVeldenProgram newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HollandseVeldenProgram query()
 * @mixin \Eloquent
 */
class HollandseVeldenProgram extends Model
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

    public function isWeekDay(): bool
    {
        // Weekend is from friday until monday
        return $this->date->isDayOfWeek(CarbonInterface::TUESDAY)
            || $this->date->isDayOfWeek(CarbonInterface::WEDNESDAY)
            || $this->date->isDayOfWeek(CarbonInterface::THURSDAY);
    }
}
