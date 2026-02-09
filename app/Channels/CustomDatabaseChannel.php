<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use App\Models\Notification as NotificationModel;

class CustomDatabaseChannel
{
    public function send($notifiable, Notification $notification)
    {
        $data = $notification->toArray($notifiable);

        NotificationModel::create([
            'user_id' => $notifiable->id,
            'title' => $data['title'] ?? '',
            'body' => $data['body'] ?? '',
        ]);
    }
}
