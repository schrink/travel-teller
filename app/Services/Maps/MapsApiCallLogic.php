<?php

namespace App\Services\Maps;

use App\Models\POI;
use App\Models\PromptTemplate;
use App\Models\Route;
use App\Models\User;
use App\Services\AudioService;
use App\Services\NarrationService;
use App\Services\PromptService;
use App\Services\TextToSpeechService;
use App\Services\WeatherService;
use Illuminate\Support\Facades\Log;

class MapsApiCallLogic
{

    public function processMethod($method, $result, $contextData, $methodHandler)
    {
        $processedResult = $this->$methodHandler($result, $contextData);
        return $processedResult;
    }

    public function getRouteForTrip($result, $contextData)
    {
        $user = User::find($contextData['userId']);
        $trip = $user->trips()->where('id', $contextData['tripId'])->first();
        $trip->update(['trip_metadata' => $result]);

        $goSegment = $trip->segments()->where('type', 'go')->first();
        $returnSegment = $trip->segments()->where('type', 'return')->first();

        //make POIS
        $order = 1;
        foreach ($result['cities'] as $city) {
            $cityData = $result['citiesWithCoordinates'][$city];

            $poi = POI::where([
                'name' => $city,
                'type' => 'city',
                'location->lat' => $cityData['lat'],
                'location->lng' => $cityData['lng']
            ])->first();

            if (!$poi) {
                $poi = new POI([
                    'name' => $city,
                    'type' => 'city',
                    'location' => [
                        'lat' => $cityData['lat'],
                        'lng' => $cityData['lng']
                    ]
                ]);
                $poi->save();
            } else {
                $poi->update([
                    'location' => [
                        'lat' => $cityData['lat'],
                        'lng' => $cityData['lng']
                    ]
                ]);
            }

            //GO Segment

            Route::create([
                'routable_id' => $goSegment->id,
                'routable_type' => 'App\Models\Segment',
                'poi_id' => $poi->id,
                'order' => $order++,
            ]);

        }

        if($trip->type == 'two-way'){
            $this->createReturnRoute($goSegment->id, $returnSegment->id);
        }



        //weather
        $weatherService = new WeatherService();
        $originWeather = $weatherService->getCurrentWeather($result['rawData']['routes'][0]['legs'][0]['start_location']['lat'], $result['rawData']['routes'][0]['legs'][0]['start_location']['lng']);
        $destinationWeather = $weatherService->getCurrentWeather($result['rawData']['routes'][0]['legs'][0]['end_location']['lat'], $result['rawData']['routes'][0]['legs'][0]['end_location']['lng']);
        $destinationWeatherForecast = $weatherService->getWeatherBasedOnDuration($result['rawData']['routes'][0]['legs'][0]['end_location']['lat'], $result['rawData']['routes'][0]['legs'][0]['end_location']['lng'], $result['duration']);
        //make narration
        $promptService = new PromptService();
        $prompt = $promptService->getPrompt('introduction-to-two-way-trip', [
            'cities' => implode(', ', array_slice($result['cities'], 2)),
            'distance' => $result['distance'],
            'duration' => $result['duration'],
            'duration-of-stay' => 2,
            'destination' => $result['endPoint'],
            'current-weather-origin' => $originWeather['description'] . " " . (int) round($originWeather['temperature']) . "°C",
            'current-weather-destination' => $destinationWeather['description'] . " " . (int) round($destinationWeather['temperature']) . "°C",
            'forecast-weather-destination' => $destinationWeatherForecast['description'] . " " . (int) round($destinationWeatherForecast['temperature']) . "°C",
            'origin' => $result['startPoint'],
            'mode-of-travel' => $result['modeOfTraveling'],
        ]);

        $promptTemplate = PromptTemplate::where('slug', 'introduction-to-two-way-trip')->first();
        $narrationService = new NarrationService();
        $narrationText = $narrationService->generateNarrative($prompt, $promptTemplate->chatgpt_model);

        //generate audio
        $textToSpeechService = new TextToSpeechService();
        $filename = $textToSpeechService->convertTextToAudio(trim( $narrationText, '-'));

        //mix th music
        $audioService = new AudioService();
        $audioService->combineAudio($filename, 'bg1.mp3');
        $audioService->processWithStereoTool($filename);


        $goSegment->narrations()->create([
            'narratable_id' => $goSegment->id,
            'narratable_type' => 'App\Models\Segment',
            'narration' => $narrationText,
            'type' => 'intro',
            'narration_style_id' => 1,
            'audio_file_url' => $filename,
        ]);





    }

    public function createReturnRoute($goSegmentId, $returnSegmentId)
    {
        $goRoutes = Route::where('routable_id', $goSegmentId)
            ->where('routable_type', 'App\Models\Segment')
            ->orderBy('order', 'desc')
            ->get();

        $order = 1;
        foreach ($goRoutes as $route) {
            Route::create([
                'routable_id' => $returnSegmentId,
                'routable_type' => 'App\Models\Segment',
                'poi_id' => $route->poi_id,
                'order' => $order++,
            ]);
        }

    }


}
