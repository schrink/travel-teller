<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\GenerateImageNotification;
use GuzzleHttp\Client;
use Illuminate\Console\Command;

class TestMJImage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tt:mj-image-test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Testing Midjorney image generation';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $client = new Client();
        $channelId = env('MJ_DISCORD_CHANNEL_ID');
        $userToken = env('MJ_DISCORD_USER_TOKEN');
        $response = $client->post("https://discord.com/api/v10/channels/{$channelId}/messages", [
            'headers' => [
                'Authorization' => $userToken,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'content' => '/imagine Budapest, Hungary',
            ],
        ]);

    }
}
