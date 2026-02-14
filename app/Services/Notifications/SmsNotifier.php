<?php

namespace App\Services\Notifications;

use App\Contracts\NotifierInterface;

class SmsNotifier implements NotifierInterface
{
    /**
     * Отправляет уведомление пользователю.
     *
     * @param string $recipient
     * @param string $message
     * @return void
     */
    public function send(string $recipient, string $message): void
    {
        // Send an SMS message
        logger("Отправка SMS на {$recipient}: {$message}");
    }
}
