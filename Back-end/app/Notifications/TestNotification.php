<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;

class TestNotification extends Notification
{
    use Queueable;

    public function via($notifiable)
    {
        return [FcmChannel::class];
    }

    public function toFcm($notifiable)
    {
        return FcmMessage::create()
            ->setNotification(
                FcmNotification::create()
                    ->title('🚀 Laravel FCM Test')   // بدل setTitle
                    ->body('الإشعار وصل من السيرفر!') // بدل setBody
            )
            ->setData([
                'type' => 'test',
                'custom_key' => 'custom_value',
            ]);
    }
}
