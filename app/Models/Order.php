<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'idempotency_key',
        'type',
        'customer_name',
        'customer_phone',
        'comment',
        'user_id',
        'items',
        'total_amount',
        'status',
        'sync_status',
        'moysklad_order_id',
        'sync_attempts',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'total_amount' => 'integer',
            'sync_attempts' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'new' => 'Новый',
            'confirmed' => 'Подтверждён',
            'paid' => 'Оплачен',
            'shipped' => 'Отправлен',
            'completed' => 'Выполнен',
            'cancelled' => 'Отменён',
            default => $this->status,
        };
    }

    public function formattedTotal(): string
    {
        return number_format($this->total_amount, 0, ',', ' ') . ' ₸';
    }
}
