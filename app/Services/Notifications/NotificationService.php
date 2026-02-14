<?php

namespace App\Services\Notifications;

use App\Contracts\NotifierInterface;

/**
 * Использование
 *
 * $emailNotifier = new NotificationService(new EmailNotifier());
 * $emailNotifier->notify('user@example.com', 'Ваш заказ создан!');
 *
 * $smsNotifier = new NotificationService(new SmsNotifier());
 * $smsNotifier->notify('+79991234567', 'Ваш заказ создан!');
 */

class NotificationService
{
    /**
     * @param NotifierInterface $notifier
     */
    public function __construct(private NotifierInterface $notifier)
    {
    }

    /**
     * @param string $recipient
     * @param string $message
     * @return void
     */
    public function notify(string $recipient, string $message): void
    {
        $this->notifier->send($recipient, $message);
    }
}
