<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendNotification implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderCreated $event): void
    {
        $order = $event->order;

        // Имитируем тяжелую работу (отправка письма или Telegram)
        logger("Отправляем уведомление о заказе №{$order->id}...");
        sleep(3); // Задержка 3 секунды
        logger("Уведомление отправлено!");
    }
}
