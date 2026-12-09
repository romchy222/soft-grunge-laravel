<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\TelegramService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class NotifyOrderTelegramJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $orderId)
    {
    }

    public function handle(TelegramService $telegram): void
    {
        $order = Order::find($this->orderId);
        if ($order) {
            $telegram->notifyOrder($order);
        }
    }
}
