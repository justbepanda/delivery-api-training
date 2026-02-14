<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Order;
use Illuminate\Database\Seeder;

/**
 * Сидер для заказов
 */
class OrderSeeder extends Seeder
{
    /**
     * Запуск сидера
     */
    public function run(): void
    {
        Order::factory()
            ->count(20)
            ->create()
            ->each(function (Order $order) {
                Comment::factory()
                    ->count(rand(1, 3))
                    ->create([
                        'commentable_id' => $order->id,
                        'commentable_type' => Order::class,
                    ]);
            });
    }
}
