<?php

namespace App\Actions;

use App\Contracts\NotifierInterface;
use App\Models\Order;

/**
 * Использование
 * $action = new CreateOrderAction($emailNotifier);
 * $order = $action->execute([
 * 'user_contact' => 'user@example.com',
 * 'product_id' => 1,
 * 'quantity' => 2
 * ]);
 */

class CreateOrderAction
{
    public function __construct(private NotifierInterface $notifier)
    {
    }

    public function execute(array $data)
    {
        $order = Order::create($data);

        $this->notifier->send(
            $data['user_contact'],
            "Ваш заказ #{$order->id} успешно создан!"
        );

        return $order;
    }
}
