<?php

namespace App\Services\Maps\OutputHandlers;

use App\Services\RouteDecodingService;
use Illuminate\Support\Facades\Log;

class GoogleMapsOutputHandler
{
    public function handleGetRoute($output)
    {
        // Process the output from Google Maps getRoute method
        Log::info('Handling output from Google Maps getRoute method');
        $routeData = $output['routes'][0];
        $routeDecodingService = new RouteDecodingService();

        // Extracting waypoints and filtering out duplicates
        $waypoints = $routeDecodingService->getWaypoints($routeData);
        $cities = [];
        foreach ($waypoints as $waypoint) {
            $nearbyCities = $routeDecodingService->getCitiesNearWaypoint($waypoint['lat'], $waypoint['lng']);
            foreach ($nearbyCities as $city) {
                $cities[$city->name] = [
                    'lat' => $city->latitude,
                    'lng' => $city->longitude
                ];  // Using associative array to filter out duplicates
            }
        }
        $uniqueCities = array_keys($cities);  // Extracting unique city names

        return [
            'startPoint' => $routeData['legs'][0]['start_address'],
            'endPoint' => $routeData['legs'][0]['end_address'],
            'modeOfTraveling' => $routeData['legs'][0]['steps'][0]['travel_mode'],
            'duration' => $routeData['legs'][0]['duration']['text'],
            'distance' => $routeData['legs'][0]['distance']['text'],
            'waypoints' => $waypoints,
            'cities' => $uniqueCities,
            'citiesWithCoordinates' => $cities,
            'rawData' => $output
        ];
    }

    public function handleAnotherMethod($output, $userId, $relatedData)
    {
        // Process the output from another Google Maps method
        // ...
    }
}
