<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MoySkladService
{
    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);
        if (strlen($digits) === 11 && str_starts_with($digits, '8')) {
            $digits = '7' . substr($digits, 1);
        } elseif (strlen($digits) === 10) {
            $digits = '7' . $digits;
        }
        return $digits !== '' ? '+' . $digits : '';
    }

    public function isConfigured(): bool
    {
        return !config('softgrunge.moysklad.mock') && trim((string) config('softgrunge.moysklad.token')) !== '';
    }

    protected function client()
    {
        return Http::baseUrl(rtrim((string) config('softgrunge.moysklad.base_url'), '/'))
            ->withToken((string) config('softgrunge.moysklad.token'))
            ->acceptJson()
            ->timeout(12);
    }

    public function checkVariantStock(string $productMoyskladId, string $variantId): ?int
    {
        if (!$this->isConfigured()) {
            $product = Product::where('moysklad_id', $productMoyskladId)->first();
            if (!$product) {
                return null;
            }
            foreach ($product->sizes ?? [] as $row) {
                if (($row['moyskladVariantId'] ?? '') === $variantId) {
                    return (int) ($row['stock'] ?? 0);
                }
            }
            return 0;
        }

        try {
            $res = $this->client()->get('/report/stock/all', [
                'filter' => 'variant=' . config('softgrunge.moysklad.base_url') . '/entity/variant/' . $variantId,
            ]);
            if (!$res->successful()) {
                return null;
            }
            $rows = $res->json('rows') ?? [];
            $stock = 0;
            foreach ($rows as $row) {
                $stock += (int) ($row['quantity'] ?? 0) - (int) ($row['reserve'] ?? 0);
            }
            return max(0, $stock);
        } catch (\Throwable $e) {
            Log::warning('MoySklad live stock check failed: ' . $e->getMessage());
            return null;
        }
    }

    public function findCounterpartyByPhone(string $phone): ?array
    {
        $normalized = self::normalizePhone($phone);
        if (!$this->isConfigured() || $normalized === '') {
            return null;
        }

        try {
            $res = $this->client()->get('/entity/counterparty', [
                'filter' => 'phone=' . $normalized,
                'limit' => 5,
            ]);
            $rows = $res->successful() ? ($res->json('rows') ?? []) : [];
            return $rows[0] ?? null;
        } catch (\Throwable $e) {
            Log::warning('MoySklad counterparty lookup failed: ' . $e->getMessage());
            return null;
        }
    }

    public function ensureOrderCounterparty(string $customerName, string $customerPhone, ?User $user = null): ?string
    {
        if (!$this->isConfigured()) {
            return $user?->moysklad_counterparty_id ?: ('demo-cp-' . preg_replace('/\D+/', '', $customerPhone));
        }

        $normalized = self::normalizePhone($customerPhone);
        $fullName = trim($customerName) ?: 'Покупатель ' . $normalized;

        if ($user?->moysklad_counterparty_id) {
            try {
                $this->client()->put('/entity/counterparty/' . $user->moysklad_counterparty_id, [
                    'name' => $fullName,
                    'phone' => $normalized,
                ]);
            } catch (\Throwable) {
            }
            return $user->moysklad_counterparty_id;
        }

        $existing = $this->findCounterpartyByPhone($normalized);
        if (!empty($existing['id'])) {
            if ($user) {
                $user->update(['moysklad_counterparty_id' => $existing['id']]);
            }
            return $existing['id'];
        }

        try {
            $res = $this->client()->post('/entity/counterparty', [
                'name' => $fullName,
                'phone' => $normalized,
                'companyType' => 'individual',
            ]);
            if ($res->successful() && $res->json('id')) {
                $id = (string) $res->json('id');
                if ($user) {
                    $user->update(['moysklad_counterparty_id' => $id]);
                }
                return $id;
            }
        } catch (\Throwable $e) {
            Log::warning('MoySklad counterparty create failed: ' . $e->getMessage());
        }

        return null;
    }

    public function createOrder(Order $order): ?string
    {
        if (!$this->isConfigured()) {
            return 'demo-ms-order-' . $order->order_number;
        }

        $orgId = (string) config('softgrunge.moysklad.organization_id');
        if ($orgId === '') {
            return null;
        }

        $counterpartyId = $this->ensureOrderCounterparty($order->customer_name, $order->customer_phone, $order->user);
        if (!$counterpartyId) {
            return null;
        }

        $baseUrl = rtrim((string) config('softgrunge.moysklad.base_url'), '/');
        $positions = [];
        foreach ($order->items ?? [] as $item) {
            $isPreorder = $order->type === 'preorder';
            $positions[] = [
                'quantity' => (int) ($item['quantity'] ?? 1),
                'price' => ((int) ($item['price'] ?? 0)) * 100,
                'reserve' => $isPreorder ? 0 : (int) ($item['quantity'] ?? 1),
                'assortment' => [
                    'meta' => [
                        'href' => $baseUrl . '/entity/variant/' . ($item['moyskladVariantId'] ?? ''),
                        'type' => 'variant',
                        'mediaType' => 'application/json',
                    ],
                ],
            ];
        }

        $payload = [
            'name' => $order->order_number,
            'description' => trim(($order->type === 'preorder' ? '[ПРЕДЗАКАЗ / ЗАПРОС РАЗМЕРА] ' : '') . ($order->comment ?? '')),
            'organization' => [
                'meta' => ['href' => $baseUrl . '/entity/organization/' . $orgId, 'type' => 'organization', 'mediaType' => 'application/json'],
            ],
            'agent' => [
                'meta' => ['href' => $baseUrl . '/entity/counterparty/' . $counterpartyId, 'type' => 'counterparty', 'mediaType' => 'application/json'],
            ],
            'positions' => $positions,
        ];

        $res = $this->client()->post('/entity/customerorder', $payload);
        return $res->successful() ? (string) $res->json('id') : null;
    }

    public function syncCatalog(): int
    {
        if (!$this->isConfigured()) {
            return Product::count();
        }

        $res = $this->client()->get('/entity/assortment', ['limit' => 100, 'expand' => 'productFolder']);
        if (!$res->successful()) {
            return 0;
        }

        $priceTypeId = (string) config('softgrunge.moysklad.price_type_id');
        $oldPriceTypeId = (string) config('softgrunge.moysklad.old_price_type_id');
        $grouped = [];

        foreach ($res->json('rows') ?? [] as $row) {
            $type = $row['meta']['type'] ?? '';
            $productId = $type === 'variant'
                ? basename((string) ($row['product']['meta']['href'] ?? ''))
                : (string) ($row['id'] ?? '');
            if ($productId === '') {
                continue;
            }
            $grouped[$productId] ??= [
                'moysklad_id' => $productId,
                'original_name' => (string) ($row['name'] ?? 'Товар'),
                'article' => $row['article'] ?? null,
                'moysklad_group' => $row['productFolder']['name'] ?? null,
                'price' => null,
                'old_price' => null,
                'sizes' => [],
                'total_stock' => 0,
            ];

            $salePrices = $row['salePrices'] ?? [];
            foreach ($salePrices as $sp) {
                $spId = basename((string) ($sp['priceType']['meta']['href'] ?? ''));
                $val = (int) round(((float) ($sp['value'] ?? 0)) / 100);
                if ($val <= 0) {
                    continue;
                }
                if ($priceTypeId !== '' && $spId === $priceTypeId) {
                    $grouped[$productId]['price'] = $val;
                } elseif ($oldPriceTypeId !== '' && $spId === $oldPriceTypeId) {
                    $grouped[$productId]['old_price'] = $val;
                } elseif ($grouped[$productId]['price'] === null) {
                    $grouped[$productId]['price'] = $val;
                }
            }

            if ($type === 'variant') {
                $stock = max(0, (int) ($row['stock'] ?? 0) - (int) ($row['reserve'] ?? 0));
                $sizeName = (string) ($row['characteristics'][0]['value'] ?? $row['name'] ?? 'One Size');
                $grouped[$productId]['sizes'][] = [
                    'sizeName' => $sizeName,
                    'stock' => $stock,
                    'moyskladVariantId' => (string) $row['id'],
                ];
                $grouped[$productId]['total_stock'] += $stock;
            }
        }

        $count = 0;
        foreach ($grouped as $item) {
            $existing = Product::where('moysklad_id', $item['moysklad_id'])->first();
            if ($existing) {
                // AGENTS.md: НЕ затираем displayName, searchSynonyms, description, materials и images!
                $existing->update([
                    'original_name' => $item['original_name'],
                    'article' => $existing->article ?: $item['article'],
                    'moysklad_group' => $item['moysklad_group'],
                    'price' => $item['price'],
                    'old_price' => $item['old_price'],
                    'sizes' => $item['sizes'],
                    'total_stock' => $item['total_stock'],
                ]);
            } else {
                Product::create($item);
            }
            $count++;
        }

        return $count;
    }
}
