<?php

return [
    'merchant' => [
        'bank' => env('DG_MERCHANT_BANK', 'ABA Bank (KHQR)'),
        'account_name' => env('DG_MERCHANT_ACCOUNT_NAME', 'OUK CHHUNNA'),
        'account_number' => env('DG_MERCHANT_ACCOUNT_NUMBER', '096 590 0986'),
        'khqr_url' => env('DG_MERCHANT_KHQR_URL', ''),
        'telegram' => env('DG_MERCHANT_TELEGRAM', 'https://t.me/+855965900986'),
    ],

    'social' => [
        'google_client_id' => env('GOOGLE_CLIENT_ID', ''),
        'telegram_bot_username' => env('TELEGRAM_BOT_USERNAME', ''),
        'telegram_bot_token' => env('TELEGRAM_BOT_TOKEN', ''),
    ],
];
