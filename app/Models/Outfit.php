<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Outfit extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'items',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'is_public' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
