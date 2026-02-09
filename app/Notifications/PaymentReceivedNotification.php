<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;
use App\Channels\CustomDatabaseChannel;

class PaymentReceivedNotification extends Notification
{
    use Queueable;

    public $payment;

    public function __construct($payment)
    {
        $this->payment = $payment;
    }

    public function via($notifiable)
    {
        return [FcmChannel::class, CustomDatabaseChannel::class];
    }

    public function toFcm($notifiable): FcmMessage
    {
        return (new FcmMessage(notification: new FcmNotification(
            title: __('api.notifications.payment_received_tenant.title'),
            body: __('api.notifications.payment_received_tenant.body'),
        )))->data(['payment_id' => (string) $this->payment->id, 'type' => 'payment_received_tenant']);
    }

    public function toArray($notifiable)
    {
        return [
            'title' => __('api.notifications.payment_received_tenant.title'),
            'body' => __('api.notifications.payment_received_tenant.body'),
            'payment_id' => $this->payment->id,
            'type' => 'payment_received_tenant',
        ];
    }
}
