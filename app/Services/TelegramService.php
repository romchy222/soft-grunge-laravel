<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    public function sendMessage(string|int $chatId, string $text): bool
    {
        $token = trim((string) config('softgrunge.telegram.bot_token'));
        if ($token === '' || trim((string) $chatId) === '') {
            Log::info('[Telegram mock] -> ' . $chatId . ': ' . $text);
            return false;
        }

        try {
            $res = Http::timeout(10)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ]);
            return $res->successful();
        } catch (\Throwable $e) {
            Log::warning('Telegram send failed: ' . $e->getMessage());
            return false;
        }
    }

    public function notifyOrder(Order $order): void
    {
        $title = $order->type === 'preorder'
            ? '📌 <b>ПРЕДЗАКАЗ / ЗАПРОС РАЗМЕРА</b>'
            : '🛍 <b>НОВЫЙ ЗАКАЗ</b>';

        $phoneDigits = preg_replace('/\D+/', '', $order->customer_phone);
        $tgLink = $phoneDigits !== '' ? 'https://t.me/+' . $phoneDigits : '';

        $lines = [
            $title . ' <code>' . e($order->order_number) . '</code>',
            '👤 Клиент: <b>' . e($order->customer_name) . '</b>',
            '📞 Телефон: ' . e($order->customer_phone) . ($tgLink ? " (<a href=\"{$tgLink}\">Написать в Telegram</a>)" : ''),
        ];

        if ($order->comment) {
            $lines[] = '💬 Комментарий: ' . e($order->comment);
        }

        $lines[] = '';
        foreach ($order->items ?? [] as $item) {
            $lines[] = '• ' . e($item['title'] ?? 'Товар')
                . ' (' . e($item['sizeName'] ?? '-') . ') × '
                . (int) ($item['quantity'] ?? 1)
                . ' — ' . number_format((int) ($item['price'] ?? 0), 0, ',', ' ') . ' ₸';
        }
        $lines[] = '';
        $lines[] = '💰 Итого: <b>' . $order->formattedTotal() . '</b>';

        $message = implode("\n", $lines);
        $chatId = trim((string) config('softgrunge.telegram.chat_id'));
        if ($chatId !== '') {
            $this->sendMessage($chatId, $message);
            return;
        }

        $admins = User::where('role', 'admin')->whereNotNull('telegram_id')->pluck('telegram_id');
        foreach ($admins as $adminChatId) {
            $this->sendMessage($adminChatId, $message);
        }
    }
}
