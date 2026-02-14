<?php

namespace Database\Factories;

use App\Models\Driver;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Фабрика для модели Order
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    /**
     * Определение дефолтного состояния заказа
     */
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first() ?? User::factory()->create(),
            'driver_id' => Driver::inRandomOrder()->first() ?? Driver::factory()->create(),
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(),
            'status' => $this->faker->randomElement([
                'pending',
                'in_transit',
                'delivered',
                'cancelled',
            ]),
        ];
    }
}
