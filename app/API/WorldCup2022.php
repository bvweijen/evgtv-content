<?php

namespace App\API;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use LogicException;

class WorldCup2022
{
    private PendingRequest $client;

    public function __construct()
    {
        $this->client = Http::baseUrl(config('services.world_cup.base_uri'));
    }

    public function client(): PendingRequest
    {
        $token = Cache::remember('world_cup_token', 1800, function () {
            return $this->login();
        });

        return $this->client->withToken($token);
    }

    public function login(): string
    {
        $response = $this->client
            ->post('/user/login', [
                'email' => config('services.world_cup.email'),
                'password' => config('services.world_cup.password'),
            ]);

        if (!isset($response['data']['token'])) {
            Cache::forget('world_cup_token');
            throw new LogicException('Token unavailable');
        }

        return $response['data']['token'];
    }

    public function get(string $url, ?array $query = []): ?array
    {
        return $this->client()
            ->get($url, $query)
            ->json();
    }

    public function post(string $url, ?array $query = [], ?string $raw = null, ?string $rawContentType = null): ?array
    {
        return $this->client()
            ->withBody($raw, $rawContentType)
            ->post($url, $query)
            ->json();
    }
}
