<?php

namespace App\API;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class XiboV4
{
    public function client(): PendingRequest
    {
        return Http::baseUrl(config('services.xibo_v4.base_uri'));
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

    public function clientWithToken(): PendingRequest
    {
        return $this->client()
            ->withToken($this->getToken());
    }

    private function getToken(): ?string
    {
        return Cache::remember("xibo:v4:token", 3000, function (): ?string {
            $response = $this
                ->client()
                ->post('authorize/access_token', [
                    'client_id' => config('services.xibo_v4.client_id'),
                    'client_secret' => config('services.xibo_v4.client_secret'),
                    'grant_type' => 'client_credentials',
                ])->json();

           return $response['access_token'] ?? null;
        });
    }
}
