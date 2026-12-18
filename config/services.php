<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'paygate' => [
        'base_url' => env('PAYGATE_BASE_URL', 'https://api.paygate.to'),
        // Your own payout wallets (e.g. Trust Wallet). PayGate.to forwards every payment here.
        'wallets' => [
            'TRX' => env('PAYGATE_WALLET_TRX'),
            'USDT' => env('PAYGATE_WALLET_USDT_TRC20'),
            'BTC' => env('PAYGATE_WALLET_BTC'),
            'ETH' => env('PAYGATE_WALLET_ETH'),
            'SOL' => env('PAYGATE_WALLET_SOL'),
            'LTC' => env('PAYGATE_WALLET_LTC'),
        ],
        'underpay_tolerance' => (float) env('PAYGATE_UNDERPAY_TOLERANCE', 0.01),
        'expiry_minutes' => (int) env('PAYGATE_EXPIRY_MINUTES', 180),
    ],

];
