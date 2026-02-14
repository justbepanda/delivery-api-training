<?php

namespace App\Console\Commands;

use App\Jobs\CreateOrderJob;
use Illuminate\Console\Command;

/**
 * Команда для постановки задачи создания заказа в очередь
 */
class DispatchOrderCommand extends Command
{
    /**
     * Имя и сигнатура команды
     */
    protected $signature = 'orders:dispatch';

    /**
     * Описание команды
     */
    protected $description = 'Отправляет задачу создания заказа в очередь';

    /**
     * Выполнение команды
     */
    public function handle(): int
    {
        CreateOrderJob::dispatch();

        $this->info('Order creation job dispatched');

        return self::SUCCESS;
    }
}
