<?php

return [

    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook' => [
            'secret' => env('STRIPE_WEBHOOK_SECRET'),
            'tolerance' => 300,
        ],
        'prices' => [
            'basic' => env('STRIPE_PRICE_BASIC'),
            'premium' => env('STRIPE_PRICE_PREMIUM'),
            'recovery' => env('STRIPE_PRICE_RECOVERY'),
        ],
    ],

];
