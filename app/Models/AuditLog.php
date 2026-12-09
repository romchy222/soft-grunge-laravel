<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'actor_id',
        'action',
        'collection',
        'document_id',
        'changes',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'changes' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public static function record(?int $actorId, string $action, string $collection, string|int $documentId, ?array $changes = null): void
    {
        static::create([
            'actor_id' => $actorId,
            'action' => $action,
            'collection' => $collection,
            'document_id' => (string) $documentId,
            'changes' => $changes,
            'created_at' => now(),
        ]);
    }
}
