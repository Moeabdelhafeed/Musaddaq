<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;
use Illuminate\Support\Facades\Log;

class TestNoti extends Notification
{
    public function via($notifiable)
    {
        Log::info('TestNoti via called', ['notifiable_id' => $notifiable->id ?? 'null']);
        return [FcmChannel::class];
    }

    public function toFcm($notifiable): FcmMessage
    {
        Log::info('TestNoti toFcm called', ['notifiable_id' => $notifiable->id ?? 'null']);
        return (new FcmMessage(notification: new FcmNotification(
            title: 'test notification',
            body: 'test notification',
            image: 'https://www.google.com/images/branding/googlelogo/1x/googlelogo_color_272x92dp.png'
        )))
            ->data(['data1' => 'value', 'data2' => 'value2'])
            ->custom([
                'android' => [
                    'notification' => [
                        'color' => '#0A0A0A',
                        'sound' => 'default',
                    ],
                    'fcm_options' => [
                        'analytics_label' => 'analytics',
                    ],
                ],
                'apns' => [
                    'payload' => [
                        'aps' => [
                            'sound' => 'default'
                        ],
                    ],
                    'fcm_options' => [
                        'analytics_label' => 'analytics',
                    ],
                ],
            ]);
    }
}
