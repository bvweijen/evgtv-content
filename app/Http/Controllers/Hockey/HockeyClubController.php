<?php

namespace App\Http\Controllers\Hockey;

use App\API\Hockey\Hockey;
use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;

class HockeyClubController extends Controller
{
    public function clubs(Hockey $hockey): Collection
    {
        return $hockey->clubs();
    }

    public function club(string $clubId, Hockey $hockey): array
    {
        return $hockey
            ->clubs()
            ->where('id', $clubId)
            ->first();
    }

    public function teams(string $clubId, Hockey $hockey): Collection
    {
        return $hockey->teams($clubId);
    }
}
