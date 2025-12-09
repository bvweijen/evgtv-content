<?php

namespace App\API;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class Xibo
{
    public function client(): PendingRequest
    {
        // TODO: Remove withoutVerifying
        return Http::baseUrl(config('services.xibo.base_uri'))->withoutVerifying();
    }

    /**
     * Issue a GET request to the given URL.
     *
     * @param string $url
     * @param array|null $query
     * @return array|null
     */
    public function get(string $url, ?array $query = []): ?array
    {
        return $this->clientWithToken()
            ->get($url, $query)
            ->json();
    }

    /**
     * Issue a POST request to the given URL.
     *
     * @param string $url
     * @param array|null $params
     * @return array|null
     */
    public function post(string $url, ?array $params = []): ?array
    {
        return $this->clientWithToken()
            ->post($url, $params)
            ->json();
    }

    public function clientWithToken(): PendingRequest
    {
        return $this->client()
            ->withToken($this->getToken());
    }

    private function getToken(): ?string
    {
        return Cache::remember("xibo:token", 3000, function (): ?string {
            $response = $this
                ->client()
                ->post('authorize/access_token', [
                    'client_id' => config('services.xibo.client_id'),
                    'client_secret' => config('services.xibo.client_secret'),
                    'grant_type' => 'client_credentials',
                ])->json();

           return $response['access_token'] ?? null;
        });
    }
}
