<?php

namespace App\Contracts;

interface NotifierInterface
{
    /**
     * Отправляет уведомление пользователю.
     *
     * @param string $recipient
     * @param string $message
     * @return void
     */
    public function send(string $recipient, string $message): void;
}
