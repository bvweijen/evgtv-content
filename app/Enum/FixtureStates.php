<?php

namespace App\Enum;

class FixtureStates
{
    const NOT_STARTED = 1;
    const FIRST_HALF = 2;
    const HALF_TIME = 3;
    const REGULAR_TIME_FINISHED = 4;
    const FULL_TIME = 5;
    const EXTRA_TIME = 6;
    const FINISHED_AFTER_EXTRA_TIME = 7;
    const FINISHED_AFTER_PEN = 8;
    const PEN_SHOOTOUT = 9;
    const POSTPONED = 10;
    const SUSPENDED = 11;
    const CANCELLED = 12;
    const TO_BE_ANNOUNCED = 13;
    const WALK_OVER = 14;
    const ABANDONED = 15;
    const DELAYED = 16;
    const AWARDED = 17;
    const INTERUPTED = 18;
    const AWAITING_UPDATES = 19;
    const DELETED = 20;
    const EXTRA_TIME_BREAK = 21;
    const INPLAY_2ND_HALF = 22;
    const PEN_BREAK = 21;
    const PENDING = 21;

    public static function liveStates(): array
    {
        return [
            self::FIRST_HALF,
            self::HALF_TIME,
            self::EXTRA_TIME,
            self::PEN_SHOOTOUT,
            self::INTERUPTED,
            self::EXTRA_TIME_BREAK,
            self::PEN_BREAK,
        ];
    }

    public static function scheduledStates(): array
    {
        return [
            self::NOT_STARTED,
            self::POSTPONED,
            self::SUSPENDED,
            self::CANCELLED,
            self::TO_BE_ANNOUNCED,
            self::DELAYED,
            self::DELETED,
            self::PENDING,
        ];
    }
}
