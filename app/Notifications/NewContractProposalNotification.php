<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;
use App\Channels\CustomDatabaseChannel;

class NewContractProposalNotification extends Notification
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
            title: __('api.notifications.new_contract_proposal.title'),
            body: __('api.notifications.new_contract_proposal.body'),
        )))->data(['contract_id' => (string) $this->contract->id, 'type' => 'new_contract_proposal']);
    }

    public function toArray($notifiable)
    {
        return [
            'title' => __('api.notifications.new_contract_proposal.title'),
            'body' => __('api.notifications.new_contract_proposal.body'),
            'contract_id' => $this->contract->id,
            'type' => 'new_contract_proposal',
        ];
    }
}
