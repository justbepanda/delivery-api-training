<?php

namespace Database\Factories;

use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Фабрика для модели Driver
 */
class DriverFactory extends Factory
{
    protected $model = Driver::class;

    /**
     * Определение дефолтного состояния водителя
     */
    public function definition(): array
    {
        return [
            'full_name' => $this->faker->name(),
            'phone' => $this->faker->phoneNumber(),
            'license_number' => strtoupper($this->faker->bothify('??######')),
            'is_active' => $this->faker->boolean(80),
        ];
    }

    /**
     * Активный водитель
     */
    public function active(): static
    {
        return $this->state(fn () => [
            'is_active' => true,
        ]);
    }

    /**
     * Неактивный водитель
     */
    public function inactive(): static
    {
        return $this->state(fn () => [
            'is_active' => false,
        ]);
    }
}
