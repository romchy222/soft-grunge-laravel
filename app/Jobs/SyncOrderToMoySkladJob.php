<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\MoySkladService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SyncOrderToMoySkladJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 4;

    public function __construct(public int $orderId)
    {
    }

    public function backoff(): array
    {
        return [60, 300, 900];
    }

    public function handle(MoySkladService $moysklad): void
    {
        $order = Order::with('user')->find($this->orderId);
        if (!$order || $order->sync_status === 'synced') {
            return;
        }

        $order->increment('sync_attempts');
        $msOrderId = $moysklad->createOrder($order);

        if ($msOrderId) {
            $order->update([
                'sync_status' => 'synced',
                'moysklad_order_id' => $msOrderId,
            ]);
            return;
        }

        if ($order->sync_attempts >= $this->tries) {
            $order->update(['sync_status' => 'failed']);
        } else {
            throw new \RuntimeException('MoySklad order sync failed, retrying.');
        }
    }
}
