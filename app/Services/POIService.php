<?php

namespace App\Services;

use App\Models\POI;
use GuzzleHttp\Client;

class POIService
{
    protected $googlePlacesClient;
    protected $tripAdvisorClient;

    public function __construct()
    {
        $this->googlePlacesClient = new Client([
            'base_uri' => 'https://maps.googleapis.com/maps/api/place/',
        ]);

        $this->tripAdvisorClient = new Client([
            'base_uri' => 'https://api.content.tripadvisor.com/api/v1/',
        ]);
    }

    public function fetchPOIs($location, $preferences, $radius = 5000)
    {
        // Fetch POIs from Google Places
        $googlePlaces = $this->fetchPOIsFromGooglePlaces($location, $preferences, $radius);

        // Fetch nearby locations from Tripadvisor
        $tripAdvisorLocations = $this->fetchNearbyLocations($location);

        // Combine and filter the results based on preferences
        $combinedPOIs = $this->combineAndFilterPOIs($googlePlaces, $tripAdvisorLocations, $preferences);

        return $combinedPOIs;
    }

    protected function fetchPOIsFromGooglePlaces($location, $preferences, $radius)
    {
        $response = $this->googlePlacesClient->get('nearbysearch/json', [
            'query' => [
                'location' => $location,
                'radius' => $radius,
                'type' => $preferences['type'],
                'key' => 'GOOGLE_PLACES_API_KEY',
            ],
        ]);

        return json_decode($response->getBody(), true)['results'];
    }

    protected function fetchNearbyLocations($latLong, $category = null)
    {
        $response = $this->tripAdvisorClient->get('location/nearby_search', [
            'query' => [
                'latLong' => $latLong,
                'key' => 'TRIPADVISOR_API_KEY',
                'category' => $category,
                'language' => 'en',
            ],
        ]);

        return json_decode($response->getBody(), true);
    }

    protected function combineAndFilterPOIs($googlePlaces, $tripAdvisorLocations, $preferences)
    {
        $combinedPOIs = [];

        // Combine Google Places and Tripadvisor locations
        foreach ($googlePlaces as $place) {
            $combinedPOIs[] = [
                'name' => $place['name'],
                'address' => $place['vicinity'],
                'rating' => $place['rating'] ?? null,
                'type' => 'google',
                'details' => $place,
            ];
        }

        foreach ($tripAdvisorLocations as $location) {
            $combinedPOIs[] = [
                'name' => $location['name'],
                'address' => $location['address'],
                'rating' => $location['rating'] ?? null,
                'type' => 'tripadvisor',
                'details' => $location,
            ];
        }

        // Apply filtering based on preferences
        if (isset($preferences['categories'])) {
            $combinedPOIs = array_filter($combinedPOIs, function ($poi) use ($preferences) {
                return in_array($poi['details']['type'], $preferences['categories']);
            });
        }

        if (isset($preferences['minRating'])) {
            $combinedPOIs = array_filter($combinedPOIs, function ($poi) use ($preferences) {
                return $poi['rating'] >= $preferences['minRating'];
            });
        }

        if (isset($preferences['maxDistance'])) {
            $combinedPOIs = array_filter($combinedPOIs, function ($poi) use ($preferences) {
                return $poi['details']['distance'] <= $preferences['maxDistance'];
            });
        }

        // Sort by rating or other criteria if needed
        usort($combinedPOIs, function ($a, $b) {
            return $b['rating'] <=> $a['rating'];
        });

        return $combinedPOIs;
    }


    public function getLocationDetails($locationId)
    {
        $response = $this->tripAdvisorClient->get("location/{$locationId}/details", [
            'query' => [
                'key' => 'TRIPADVISOR_API_KEY',
                'language' => 'en',
            ],
        ]);

        return json_decode($response->getBody(), true);
    }

    public function getLocationPhotos($locationId)
    {
        $response = $this->tripAdvisorClient->get("location/{$locationId}/photos", [
            'query' => [
                'key' => 'TRIPADVISOR_API_KEY',
                'language' => 'en',
            ],
        ]);

        return json_decode($response->getBody(), true);
    }

    public function getLocationReviews($locationId)
    {
        $response = $this->tripAdvisorClient->get("location/{$locationId}/reviews", [
            'query' => [
                'key' => 'TRIPADVISOR_API_KEY',
                'language' => 'en',
            ],
        ]);

        return json_decode($response->getBody(), true);
    }

    public function storePOI(array $data)
    {
        return POI::create($data);
    }

    public function getPOIsByUserLocation($location, $preferences)
    {
        // Code to fetch POIs from the database based on user's location and preferences
    }
}


