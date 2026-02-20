<?php

namespace App\Services;

use GuzzleHttp\Client;
use Carbon\Carbon;

class WeatherService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://api.openweathermap.org/data/3.0/',
        ]);
    }

    /**
     * Fetch current weather data based on coordinates.
     *
     * @param float $lat Latitude
     * @param float $lon Longitude
     * @param string $units Units ('metric' or 'imperial')
     * @return array
     */
    public function getCurrentWeather(float $lat, float $lon, string $units = 'metric'): array
    {
        $response = $this->client->get('onecall', [
            'query' => [
                'lat' => $lat,
                'lon' => $lon,
                'exclude' => 'minutely,hourly,daily,alerts',
                'units' => $units,
                'appid' => env('OPENWEATHER_API_KEY'),
            ],
        ]);

        $data = json_decode($response->getBody(), true);

        return [
            'temperature' => $data['current']['temp'],
            'description' => $data['current']['weather'][0]['description'],
        ];
    }

    /**
     * Fetch weather forecast for a specific date in the future.
     *
     * @param float $lat Latitude
     * @param float $lon Longitude
     * @param string $date Date (YYYY-MM-DD)
     * @param string $units Units ('metric' or 'imperial')
     * @return array|null
     */
    public function getFutureWeather(float $lat, float $lon, string $date, string $units = 'metric'): ?array
    {
        $response = $this->client->get('onecall', [
            'query' => [
                'lat' => $lat,
                'lon' => $lon,
                'exclude' => 'current,minutely,hourly,alerts',
                'units' => $units,
                'appid' => env('OPENWEATHER_API_KEY'),
            ],
        ]);

        $data = json_decode($response->getBody(), true);

        foreach ($data['daily'] as $daily) {
            $forecastDate = Carbon::createFromTimestamp($daily['dt'])->format('Y-m-d');

            if ($forecastDate === $date) {
                return [
                    'temperature' => $daily['temp']['day'],
                    'description' => $daily['weather'][0]['description'],
                ];
            }
        }

        return null;
    }


    public function getWeatherBasedOnDuration(float $lat, float $lon, string $duration, string $units = 'metric'): ?array
    {
        // Parse the duration to get total minutes
        preg_match('/(\d+) hours (\d+) mins/', $duration, $matches);
        $hours = $matches[1];
        $minutes = $matches[2];
        $totalMinutes = ($hours * 60) + $minutes;

        // Calculate the forecast time
        $forecastTime = Carbon::now()->addMinutes($totalMinutes);

        $response = $this->client->get('onecall', [
            'query' => [
                'lat' => $lat,
                'lon' => $lon,
                'exclude' => 'current,minutely,daily,alerts',
                'units' => $units,
                'appid' => env('OPENWEATHER_API_KEY'),
            ],
        ]);

        $data = json_decode($response->getBody(), true);

        $closestForecast = null;
        $closestTimeDiff = PHP_INT_MAX;

        foreach ($data['hourly'] as $hourly) {
            $hourlyTime = Carbon::createFromTimestamp($hourly['dt']);
            $timeDiff = abs($forecastTime->diffInMinutes($hourlyTime));

            if ($timeDiff < $closestTimeDiff) {
                $closestTimeDiff = $timeDiff;
                $closestForecast = [
                    'temperature' => $hourly['temp'],
                    'description' => $hourly['weather'][0]['description'],
                ];
            }
        }

        return $closestForecast;
    }
}
