<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;
use Illuminate\Support\Facades\Storage;

class TextToSpeechService
{
    protected $endpoint = 'https://texttospeech.googleapis.com/v1/text:synthesize';

    public function convertTextToAudio($text)
{
    $apiKey = env('GOOGLE_MAPS_API_KEY');

    try {
        $response = Http::post($this->endpoint . '?key=' . $apiKey, [
            'input' => [
                'text' => $text
            ],
            'voice' => [
                'name' => 'en-US-Polyglot-1',
//                'name' => 'en-US-Studio-M',
                //'name' => 'en-US-Neural2-J',
                'languageCode' => 'en-US',
                'ssmlGender' => 'MALE'
            ],
            'audioConfig' => [
                'audioEncoding' => 'MP3',
                'pitch' => -5,
            ]
        ]);

        if ($response->successful()) {
            $audioContent = $response->json('audioContent');

            // Save the audio to a file
            $filename = 'audio_' . time() . '.mp3';

            // Store the decoded audio content in the audio_narrations directory
            Storage::disk('local')->put('audio_narrations/' . $filename, base64_decode($audioContent));

            return $filename;
        } else {
            throw new Exception("Failed to convert text to speech. Response: " . $response->body());
        }
    } catch (Exception $e) {
        // You can log the exception message here if needed
        // \Log::error($e->getMessage());
        throw new Exception("Error during text to speech conversion: " . $e->getMessage());
    }
}

}
