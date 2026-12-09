<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'moysklad_id',
        'article',
        'moysklad_group',
        'original_name',
        'display_name',
        'search_synonyms',
        'description',
        'materials',
        'category',
        'sub_category',
        'price',
        'old_price',
        'is_new',
        'images',
        'transparent_image',
        'sizes',
        'total_stock',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'old_price' => 'integer',
            'total_stock' => 'integer',
            'is_new' => 'boolean',
            'images' => 'array',
            'sizes' => 'array',
        ];
    }

    public function title(): string
    {
        return trim((string) $this->display_name) !== ''
            ? trim((string) $this->display_name)
            : (trim((string) $this->original_name) ?: 'Товар');
    }

    public function primaryPhoto(): ?string
    {
        $photos = $this->images ?? [];
        if (empty($photos)) {
            return null;
        }
        $first = $photos[0];
        return is_array($first) ? ($first['card'] ?? $first['url'] ?? null) : (string) $first;
    }

    public function discountPercent(): int
    {
        if ($this->price === null || !$this->old_price || $this->old_price <= $this->price) {
            return 0;
        }
        return (int) round((1 - $this->price / $this->old_price) * 100);
    }

    public function badge(): ?string
    {
        if ($this->total_stock <= 0) {
            return 'Нет в наличии';
        }
        $discount = $this->discountPercent();
        if ($discount > 0) {
            return '-' . $discount . '%';
        }
        return $this->is_new ? 'NEW' : null;
    }

    public function availableSizeLabels(): array
    {
        $labels = [];
        foreach ($this->sizes ?? [] as $row) {
            if (($row['stock'] ?? 0) > 0 && !empty($row['sizeName'])) {
                $labels[] = (string) $row['sizeName'];
            }
        }
        return array_values(array_unique($labels));
    }

    public function formattedPrice(): string
    {
        if ($this->price === null) {
            return 'Цена по запросу';
        }
        return number_format($this->price, 0, ',', ' ') . ' ₸';
    }

    public function formattedOldPrice(): ?string
    {
        if ($this->old_price === null || $this->price === null || $this->old_price <= $this->price) {
            return null;
        }
        return number_format($this->old_price, 0, ',', ' ') . ' ₸';
    }
}
