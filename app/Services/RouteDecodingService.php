<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class RouteDecodingService
{

    public function getWaypoints($route)
    {
        $segmentLength = 10000; // 10 km
        $waypoints = [];
        $distanceCovered = 0;

        // Add the starting point of the route to the waypoints array
//        $startingPoint = [
//            'lat' => $route['legs'][0]['start_location']['lat'],
//            'lng' => $route['legs'][0]['start_location']['lng']
//        ];
//        $waypoints[] = $startingPoint;

        // Iterate over all steps in the route
        foreach ($route['legs'][0]['steps'] as $step) {
            // Decode the polyline into a series of coordinates for each step
            $polyline = $step['polyline']['points'];
            $coordinates = $this->decodePolyline($polyline);

            for ($i = 0; $i < count($coordinates) - 1; $i++) {
                $start = $coordinates[$i];
                $end = $coordinates[$i + 1];

                // Calculate the distance between the start and end coordinates
                $segmentDistance = $this->calculateDistance($start, $end);

                while ($distanceCovered + $segmentLength < $segmentDistance) {
                    $distanceCovered += $segmentLength;

                    // Calculate the waypoint along the segment
                    $fraction = $distanceCovered / $segmentDistance;
                    $waypoint = $this->interpolate($start, $end, $fraction);

                    $waypoints[] = $waypoint;
                }

                $distanceCovered -= $segmentDistance;
            }
        }

        // Add the ending point of the route to the waypoints array
//        $endingPoint = [
//            'lat' => $route['legs'][0]['end_location']['lat'],
//            'lng' => $route['legs'][0]['end_location']['lng']
//        ];
//        $waypoints[] = $endingPoint;

        return $waypoints;
    }


    private function decodePolyline($encoded)
    {
        $len = strlen($encoded);
        $index = 0;
        $coordinates = [];
        $lat = 0;
        $lng = 0;

        while ($index < $len) {
            // Decode latitude
            $b = 0;
            $shift = 0;
            $result = 0;
            do {
                $b = ord(substr($encoded, $index++, 1)) - 63;
                $result |= ($b & 0x1f) << $shift;
                $shift += 5;
            } while ($b >= 0x20);
            $dlat = (($result & 1) ? ~($result >> 1) : ($result >> 1));
            $lat += $dlat;

            // Decode longitude
            $shift = 0;
            $result = 0;
            do {
                $b = ord(substr($encoded, $index++, 1)) - 63;
                $result |= ($b & 0x1f) << $shift;
                $shift += 5;
            } while ($b >= 0x20);
            $dlng = (($result & 1) ? ~($result >> 1) : ($result >> 1));
            $lng += $dlng;

            $coordinates[] = ['lat' => $lat * 1e-5, 'lng' => $lng * 1e-5];
        }

        return $coordinates;
    }

    private function interpolate($start, $end, $fraction)
    {
        $lat = $start['lat'] + ($end['lat'] - $start['lat']) * $fraction;
        $lng = $start['lng'] + ($end['lng'] - $start['lng']) * $fraction;

        return ['lat' => $lat, 'lng' => $lng];
    }

    private function calculateDistance($point1, $point2)
    {
        $earthRadius = 6371000; // Earth radius in meters

        $lat1 = deg2rad($point1['lat']);
        $lng1 = deg2rad($point1['lng']);
        $lat2 = deg2rad($point2['lat']);
        $lng2 = deg2rad($point2['lng']);

        $dLat = $lat2 - $lat1;
        $dLng = $lng2 - $lng1;

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos($lat1) * cos($lat2) *
            sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        $distance = $earthRadius * $c;

        return $distance;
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


}
