<?php

return [
    'telegram_url' => env('SOFT_GRUNGE_TELEGRAM_URL', 'https://t.me/SoftGrunge_bot'),
    'instagram_url' => env('SOFT_GRUNGE_INSTAGRAM_URL', 'https://www.instagram.com/softgrunge.kz/'),
    'tiktok_url' => env('SOFT_GRUNGE_TIKTOK_URL', ''),
    'moysklad' => [
        'token' => env('MOYSKLAD_TOKEN', ''),
        'mock' => filter_var(env('MOCK_MOYSKLAD', true), FILTER_VALIDATE_BOOLEAN),
        'base_url' => env('MOYSKLAD_BASE_URL', 'https://api.moysklad.ru/api/remap/1.2'),
        'organization_id' => env('MOYSKLAD_ORGANIZATION_ID', ''),
        'store_id' => env('MOYSKLAD_STORE_ID', ''),
        'price_type_id' => env('MOYSKLAD_PRICE_TYPE_ID', ''),
        'old_price_type_id' => env('MOYSKLAD_OLD_PRICE_TYPE_ID', ''),
        'reserve_ttl_minutes' => (int) env('MOYSKLAD_RESERVE_TTL_MINUTES', 1440),
    ],
    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN', ''),
        'bot_username' => env('TELEGRAM_LOGIN_BOT_USERNAME', 'SoftGrunge_bot'),
        'chat_id' => env('TELEGRAM_CHAT_ID', ''),
    ],
    'otp_console' => filter_var(env('STOREFRONT_OTP_CONSOLE', true), FILTER_VALIDATE_BOOLEAN),
];
