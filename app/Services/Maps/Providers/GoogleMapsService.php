<?php

namespace App\Services\Maps\Providers;

use App\Services\Maps\MapsInterface;
use GuzzleHttp\Client;

class GoogleMapsService implements MapsInterface
{

    protected $apiKey;
    protected $client;

    public function __construct()
    {
        $this->apiKey = env('GOOGLE_MAPS_API_KEY');
        $this->client = new Client(['base_uri' => 'https://maps.googleapis.com/maps/api/']);
    }

    public function getRoute($origin, $destination, $params = [])
    {
        $defaultParams = [
            'origin' => $origin,
            'destination' => $destination,
            'key' => $this->apiKey,
            'alternatives' => 'false',
        ];

        $queryParams = array_merge($defaultParams, $params);

        $response = $this->client->get('directions/json', [
            'query' => $queryParams,
        ]);

        $data = json_decode($response->getBody(), true);

        return $data;
    }


}
