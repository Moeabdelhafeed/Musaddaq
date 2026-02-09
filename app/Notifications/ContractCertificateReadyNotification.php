<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;
use App\Channels\CustomDatabaseChannel;

class ContractCertificateReadyNotification extends Notification
{
    use Queueable;

    public $certificate;

    public function __construct($certificate)
    {
        $this->certificate = $certificate;
    }

    public function via($notifiable)
    {
        return [FcmChannel::class, CustomDatabaseChannel::class];
    }

    public function toFcm($notifiable): FcmMessage
    {
        return (new FcmMessage(notification: new FcmNotification(
            title: __('api.notifications.contract_certificate_ready.title'),
            body: __('api.notifications.contract_certificate_ready.body'),
        )))->data(['contract_certificate_id' => (string) $this->certificate->id, 'type' => 'contract_certificate_ready']);
    }

    public function toArray($notifiable)
    {
        return [
            'title' => __('api.notifications.contract_certificate_ready.title'),
            'body' => __('api.notifications.contract_certificate_ready.body'),
            'contract_certificate_id' => $this->certificate->id,
            'type' => 'contract_certificate_ready',
        ];
    }
}
