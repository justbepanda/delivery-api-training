<?php

namespace App\Services;

use App\Events\OrderCreated;
use App\Models\Order;
use App\Models\User;

class OrderService
{
    /**
     * Логика создания заказа
     */
    public function createOrder(User $user, array $data): Order
    {
        $order = $user->orders()->create($data);

        event(new OrderCreated($order));

        return $order;
    }
}
