<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;
use App\Channels\CustomDatabaseChannel;

class PaymentDueReminderNotification extends Notification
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
            title: __('api.notifications.payment_due_reminder.title'),
            body: __('api.notifications.payment_due_reminder.body'),
        )))->data(['payment_id' => (string) $this->payment->id, 'type' => 'payment_due_reminder']);
    }

    public function toArray($notifiable)
    {
        return [
            'title' => __('api.notifications.payment_due_reminder.title'),
            'body' => __('api.notifications.payment_due_reminder.body'),
            'payment_id' => $this->payment->id,
            'type' => 'payment_due_reminder',
        ];
    }
}
