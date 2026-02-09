<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;
use App\Channels\CustomDatabaseChannel;

class ContractAcceptedNotification extends Notification
{
    use Queueable;

    public $contract;

    public function __construct($contract)
    {
        $this->contract = $contract;
    }

    public function via($notifiable)
    {
        return [FcmChannel::class, CustomDatabaseChannel::class];
    }

    public function toFcm($notifiable): FcmMessage
    {
        return (new FcmMessage(notification: new FcmNotification(
            title: __('api.notifications.contract_accepted.title'),
            body: __('api.notifications.contract_accepted.body'),
        )))->data(['contract_id' => (string) $this->contract->id, 'type' => 'contract_accepted']);
    }

    public function toArray($notifiable)
    {
        return [
            'title' => __('api.notifications.contract_accepted.title'),
            'body' => __('api.notifications.contract_accepted.body'),
            'contract_id' => $this->contract->id,
            'type' => 'contract_accepted',
        ];
    }
}
