<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;
use App\Channels\CustomDatabaseChannel;

class DelegationTerminationRequestNotification extends Notification
{
    use Queueable;

    public $delegation;

    public function __construct($delegation)
    {
        $this->delegation = $delegation;
    }

    public function via($notifiable)
    {
        return [FcmChannel::class, CustomDatabaseChannel::class];
    }

    public function toFcm($notifiable): FcmMessage
    {
        return (new FcmMessage(notification: new FcmNotification(
            title: __('api.notifications.delegation_termination_request.title'),
            body: __('api.notifications.delegation_termination_request.body'),
        )))->data(['delegation_id' => (string) $this->delegation->id, 'type' => 'delegation_termination_request']);
    }

    public function toArray($notifiable)
    {
        return [
            'title' => __('api.notifications.delegation_termination_request.title'),
            'body' => __('api.notifications.delegation_termination_request.body'),
            'delegation_id' => $this->delegation->id,
            'type' => 'delegation_termination_request',
        ];
    }
}
