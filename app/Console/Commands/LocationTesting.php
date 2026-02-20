<?php

namespace App\Console\Commands;

use App\Services\RouteDecodingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class LocationTesting extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tt:waypoints';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch the waypoints for a route';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $jsonData = Storage::disk('local')->get('belgrade-tivat-route.json');

        // Decode the JSON data to an array or object
        $dataArray = json_decode($jsonData, true);  // true means the result will be an associative array

        $introduction = $this->formatTripIntroduction($dataArray['routes'][0]);
        $this->info($introduction);



        return Command::SUCCESS;
    }


    public function haversineFormula($latitude, $longitude, $radius = 5)
    {
        return sprintf(
            "(6371 * acos(cos(radians(%s)) * cos(radians(latitude)) * cos(radians(longitude) - radians(%s)) + sin(radians(%s)) * sin(radians(latitude)))) < %s",
            $latitude,
            $longitude,
            $latitude,
            $radius
        );
    }


    public function getCitiesNearWaypoint($latitude, $longitude, $radius = 5)
    {
        return DB::table('geonames')
            ->whereRaw($this->haversineFormula($latitude, $longitude, $radius))
            ->where('feature_class', 'P') // Assuming 'P' is the feature class for populated places/cities
            ->get();
    }

    public function formatTripIntroduction($routeData)
    {
        // Extracting relevant data from the route information
        $startPoint = $routeData['legs'][0]['start_address'];
        $endPoint = $routeData['legs'][0]['end_address'];
        $modeOfTraveling = $routeData['legs'][0]['steps'][0]['travel_mode'];
        $duration = $routeData['legs'][0]['duration']['text'];
        $distance = $routeData['legs'][0]['distance']['text'];

        $routeDecodingService = new RouteDecodingService();
        // Extracting waypoints and filtering out duplicates
        $waypoints = $routeDecodingService->getWaypoints($routeData);
        $cities = [];
        foreach ($waypoints as $waypoint) {
            $nearbyCities = $this->getCitiesNearWaypoint($waypoint['lat'], $waypoint['lng']);
            foreach ($nearbyCities as $city) {
                $cities[$city->name] = true;  // Using associative array to filter out duplicates
            }
        }
        $uniqueCities = array_keys($cities);  // Extracting unique city names

        // Formatting the information for ChatGPT
        $introduction = "Welcome travelers! We are embarking on a journey from {$startPoint} to {$endPoint}. ";
        $introduction .= "We will be traveling by {$modeOfTraveling}, covering a distance of {$distance} in approximately {$duration}. ";
        $introduction .= "Along our route, we will be passing through the following cities: " . implode(', ', $uniqueCities) . ". ";
        $introduction .= "Sit back, relax, and enjoy the journey as we explore these fascinating destinations.";

        return $introduction;
    }


}
