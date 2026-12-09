<?php

namespace App\Http\Controllers;

use App\Jobs\NotifyOrderTelegramJob;
use App\Jobs\SyncOrderToMoySkladJob;
use App\Models\Order;
use App\Models\Product;
use App\Services\MoySkladService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartOrderController extends Controller
{
    public function cart()
    {
        return view('cart.index');
    }

    public function favorites()
    {
        return view('favorites.index');
    }

    public function productsJson(Request $request)
    {
        $ids = array_filter(array_map('intval', explode(',', (string) $request->query('ids', ''))));
        if (empty($ids)) {
            return response()->json([]);
        }
        $products = Product::whereIn('id', $ids)->get()->map(fn (Product $p) => [
            'id' => $p->id,
            'title' => $p->title(),
            'price' => $p->price,
            'oldPrice' => $p->old_price,
            'stock' => $p->total_stock,
            'photo' => $p->primaryPhoto(),
            'sizes' => $p->sizes ?? [],
        ]);
        return response()->json($products);
    }

    public function createOrder(Request $request, MoySkladService $moysklad)
    {
        $validated = $request->validate([
            'idempotencyKey' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:order,preorder'],
            'customerName' => ['required', 'string', 'max:120'],
            'customerPhone' => ['required', 'string', 'max:40'],
            'comment' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.productId' => ['required', 'integer'],
            'items.*.variant' => ['required', 'string'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $existing = Order::where('idempotency_key', $validated['idempotencyKey'])->first();
        if ($existing) {
            return response()->json([
                'ok' => true,
                'orderNumber' => $existing->order_number,
                'duplicate' => true,
            ]);
        }

        $orderItems = [];
        $totalAmount = 0;

        foreach ($validated['items'] as $line) {
            $product = Product::find($line['productId']);
            if (!$product) {
                return response()->json(['error' => 'Товар не найден.'], 404);
            }

            $variantRow = collect($product->sizes ?? [])->firstWhere('moyskladVariantId', $line['variant']);
            if (!$variantRow) {
                return response()->json(['error' => 'Выбранный размер не найден.'], 422);
            }

            if ($validated['type'] === 'order') {
                $liveStock = $moysklad->checkVariantStock($product->moysklad_id, (string) $line['variant']);
                if ($liveStock !== null && $liveStock < $line['quantity']) {
                    // Обновляем локальный остаток
                    $sizes = collect($product->sizes ?? [])->map(function ($s) use ($line, $liveStock) {
                        if (($s['moyskladVariantId'] ?? '') === $line['variant']) {
                            $s['stock'] = $liveStock;
                        }
                        return $s;
                    })->all();
                    $product->update([
                        'sizes' => $sizes,
                        'total_stock' => collect($sizes)->sum('stock'),
                    ]);

                    return response()->json([
                        'code' => 'OUT_OF_STOCK',
                        'error' => "Размер {$variantRow['sizeName']} товара «{$product->title()}» закончился. Измените корзину.",
                    ], 409);
                }
            }

            $price = (int) ($product->price ?? 0);
            $qty = (int) $line['quantity'];
            $totalAmount += $price * $qty;

            $orderItems[] = [
                'productId' => $product->id,
                'moyskladId' => $product->moysklad_id,
                'moyskladVariantId' => $line['variant'],
                'title' => $product->title(),
                'sizeName' => $variantRow['sizeName'] ?? '',
                'quantity' => $qty,
                'price' => $price,
            ];
        }

        $orderNumber = 'SG-' . strtoupper(Str::random(6));
        $order = Order::create([
            'order_number' => $orderNumber,
            'idempotency_key' => $validated['idempotencyKey'],
            'type' => $validated['type'],
            'customer_name' => $validated['customerName'],
            'customer_phone' => MoySkladService::normalizePhone($validated['customerPhone']) ?: $validated['customerPhone'],
            'comment' => $validated['comment'] ?? null,
            'user_id' => $request->user()?->id,
            'items' => $orderItems,
            'total_amount' => $totalAmount,
            'status' => 'new',
            'sync_status' => 'pending',
        ]);

        SyncOrderToMoySkladJob::dispatch($order->id);
        NotifyOrderTelegramJob::dispatch($order->id);

        return response()->json([
            'ok' => true,
            'orderNumber' => $order->order_number,
        ]);
    }

    public function orders(Request $request)
    {
        $orders = $request->user()
            ? $request->user()->orders()->latest()->get()
            : collect();

        return view('orders.index', compact('orders'));
    }
}
