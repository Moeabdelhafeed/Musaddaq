<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;
use App\Channels\CustomDatabaseChannel;

class DelegationTerminatedTenantNotification extends Notification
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
            title: __('api.notifications.delegation_terminated_tenant.title'),
            body: __('api.notifications.delegation_terminated_tenant.body'),
        )))->data(['contract_id' => (string) $this->contract->id, 'type' => 'delegation_terminated_tenant']);
    }

    public function toArray($notifiable)
    {
        return [
            'title' => __('api.notifications.delegation_terminated_tenant.title'),
            'body' => __('api.notifications.delegation_terminated_tenant.body'),
            'contract_id' => $this->contract->id,
            'type' => 'delegation_terminated_tenant',
        ];
    }
}
