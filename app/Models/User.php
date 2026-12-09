<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'first_name',
        'last_name',
        'phone',
        'nickname',
        'moysklad_counterparty_id',
        'bonus_balance',
        'rating_total_spent',
        'rating_month',
        'rating_month_spent',
        'body_params',
        'telegram_id',
        'telegram_username',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'bonus_balance' => 'integer',
            'rating_total_spent' => 'integer',
            'rating_month_spent' => 'integer',
            'body_params' => 'array',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isContentManager(): bool
    {
        return $this->role === 'content_manager';
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'content_manager'], true);
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function fullName(): string
    {
        $parts = array_filter([trim((string) $this->first_name), trim((string) $this->last_name)]);
        return $parts ? implode(' ', $parts) : (trim((string) $this->name) ?: 'Покупатель');
    }

    public function publicRankingName(): string
    {
        $first = trim((string) $this->first_name);
        $first = $first !== '' ? explode(' ', preg_replace('/\s+/', ' ', $first))[0] : 'Покупатель';
        $last = trim((string) $this->last_name);
        if ($last === '') {
            return $first;
        }
        return $first . ' ' . mb_strtoupper(mb_substr($last, 0, 1)) . '.';
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function outfits(): HasMany
    {
        return $this->hasMany(Outfit::class);
    }
}
