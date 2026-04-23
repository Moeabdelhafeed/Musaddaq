<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;
use App\Channels\CustomDatabaseChannel;

class DelegateContractCreatedNotification extends Notification
{
    use Queueable;

    public $contract;
    public $delegation;

    public function __construct($contract, $delegation)
    {
        $this->contract = $contract;
        $this->delegation = $delegation;
    }

    public function via($notifiable)
    {
        return [FcmChannel::class, CustomDatabaseChannel::class];
    }

    public function toFcm($notifiable): FcmMessage
    {
        return (new FcmMessage(notification: new FcmNotification(
            title: __('api.notifications.delegate_contract_created.title'),
            body: __('api.notifications.delegate_contract_created.body'),
        )))->data([
            'contract_id' => (string) $this->contract->id,
            'delegation_id' => (string) $this->delegation->id,
            'type' => 'delegate_contract_created',
        ]);
    }

    public function toArray($notifiable)
    {
        return [
            'title' => __('api.notifications.delegate_contract_created.title'),
            'body' => __('api.notifications.delegate_contract_created.body'),
            'contract_id' => $this->contract->id,
            'delegation_id' => $this->delegation->id,
            'type' => 'delegate_contract_created',
        ];
    }
}
