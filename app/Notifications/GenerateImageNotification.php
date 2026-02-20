<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Nwilging\LaravelDiscordBot\Contracts\Notifications\DiscordNotificationContract;

class GenerateImageNotification extends Notification implements DiscordNotificationContract
{
    use Queueable;

    protected $description;

    public function __construct($description)
    {
        $this->description = $description;
    }

    public function via($notifiable)
    {
        return ['discord'];
    }

    public function toDiscord($notifiable): array
    {
        return [
            'contentType' => 'plain',
            'channelId' => env('MJ_DISCORD_CHANNEL_ID'),
            'message' => $this->description,
        ];
    }
}
