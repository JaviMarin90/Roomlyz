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
            // Plan único (clave interna 'premium'): 29 €/mes · 290 €/año.
            'premium' => [
                'monthly' => env('STRIPE_PRICE_PREMIUM_MONTHLY'),
                'yearly' => env('STRIPE_PRICE_PREMIUM_YEARLY'),
            ],
            'recovery' => env('STRIPE_PRICE_RECOVERY'),
        ],
    ],

    'openai' => [
        'key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
        // Modelo dedicado a las traducciones de las webs de los hoteles.
        // gpt-4o adapta mucho mejor el vocabulario de hospitality por idioma
        // que el mini; los textos son cortos, asi que el coste por hotel es minimo.
        'translate_model' => env('OPENAI_TRANSLATE_MODEL', 'gpt-4o'),
        // Modelo de razonamiento (Responses API) para los mensajes de outreach.
        // Si el slug cambia en tu cuenta, ajustalo aqui sin tocar codigo.
        'outreach_model' => env('OPENAI_OUTREACH_MODEL', 'gpt-5.5'),
    ],

    'brevo' => [
        'key' => env('BREVO_API_KEY'),
        'sender_email' => env('BREVO_SENDER_EMAIL', 'noreply@roomlyz.com'),
        'sender_name' => env('BREVO_SENDER_NAME', 'Roomlyz'),
    ],

    'google_places' => [
        'key' => env('GOOGLE_PLACES_API_KEY'),
    ],

];
