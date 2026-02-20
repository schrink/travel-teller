<?php

namespace App\Services;

use GuzzleHttp\Client;

class NarrationService
{
    protected $client;
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = env('OPENAI_API_KEY');
        $this->client = new Client([
            'base_uri' => 'https://api.openai.com/v1/',
            'headers' => [
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $this->apiKey,
            ],
        ]);
    }

    public function generateNarrative($prompt, $model = 'gpt-3.5-turbo')
    {
        $conversation = [
            ["role" => "user", "content" => $prompt],
        ];

        $response = $this->client->post('chat/completions', [
            'json' => [
                'model' => $model,
                'messages' => $conversation,
                'temperature' => 0.6,
            ],
        ]);

        $data = json_decode($response->getBody(), true);

        return end($data['choices'])['message']['content'];
    }

}

