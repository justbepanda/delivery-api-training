<?php

namespace App\Services\Notifications;

use App\Contracts\NotifierInterface;
use Illuminate\Support\Facades\Mail;

class EmailNotifier implements NotifierInterface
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
        Mail::raw($message, function ($mail) use ($recipient) {
            $mail->to($recipient)
                ->subject('Уведомление');
        });
    }
}

