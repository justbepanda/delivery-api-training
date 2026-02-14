<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Фабрика для комментариев
 */
class CommentFactory extends Factory
{
    protected $model = Comment::class;

    /**
     * Определение дефолтного состояния комментария
     */
    public function definition(): array
    {
        return [
            'body' => $this->faker->sentence(),
            'user_id' => User::factory(),
        ];
    }
}
