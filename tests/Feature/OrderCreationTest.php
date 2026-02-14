<?php

namespace Tests\Feature;

use App\Models\User;
use App\Events\OrderCreated;
use App\Listeners\SendNotification;
use Illuminate\Events\CallQueuedListener;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class OrderCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_create_order_and_trigger_event()
    {
        Event::fake();

        $user = User::factory()->create(['role' => 'manager']);
        $orderData = [
            'title' => 'Тестовый заказ',
            'description' => 'Описание заказа'
        ];

        $response = $this->actingAs($user)
        ->postJson('/api/orders', $orderData);

        $response->assertStatus(201);

        $this->assertDatabaseHas('orders', [
            'title' => 'Тестовый заказ',
            'user_id' => $user->id
        ]);

        // Проверяем, что событие было отправлено
        Event::assertDispatched(OrderCreated::class);

        // Проверяем, что к событию привязан нужный листенер
        Event::assertListening(
            OrderCreated::class,
            SendNotification::class
        );
    }

    public function test_order_is_pushed_to_redis_queue()
    {
        // Заменяем фейк событий на фейк очереди
        Queue::fake();

        $user = User::factory()->create(['role' => 'manager']);

        $this->actingAs($user)->postJson('/api/orders', [
            'title' => 'Redis Test'
        ]);

        // Проверяем, что задача попала в очередь
        Queue::assertPushed(CallQueuedListener::class, function ($job) {
            return $job->class === SendNotification::class;
        });
    }
}
