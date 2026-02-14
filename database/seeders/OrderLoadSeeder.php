<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Создаёт большое количество заказов для тестирования поиска.
 */
class OrderLoadSeeder extends Seeder
{
    /**
     * Запуск сидера.
     */
    public function run(): void
    {
        //$users = User::factory()->count(5)->create();
        //$drivers = Driver::factory()->count(5)->create();

        $now = now();

        foreach (range(1, 1000) as $i) {
            $orders = Order::factory()
                ->count(100)
                ->make()
                ->map(function ($order) use ($now) {
                    return array_merge(
                        $order->toArray(),
                        [
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]
                    );
                })
                ->toArray();

            Order::insert($orders);
        }
    }
}
