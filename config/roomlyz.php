<?php

return [

    // Dominio base del SaaS
    'base_domain' => env('ROOMLYZ_BASE_DOMAIN', 'roomlyz.com'),

    // Email del superadmin (Javier)
    'superadmin_email' => env('ROOMLYZ_SUPERADMIN_EMAIL', 'javier@roomlyz.com'),

    // WhatsApp de Javier en formato internacional sin "+" (ej: 34666555444)
    'whatsapp' => env('ROOMLYZ_WHATSAPP_NUMBER'),

    // Días de validez de una demo sin contratar plan
    'demo_expiry_days' => (int) env('ROOMLYZ_DEMO_EXPIRY_DAYS', 15),

    // Tamaño máximo de imágenes (MB)
    'max_upload_mb' => (int) env('ROOMLYZ_MAX_UPLOAD_MB', 5),

    // Planes disponibles
    'plans' => [
        'basic' => [
            'name' => 'Basic',
            'price' => (int) env('ROOMLYZ_PLAN_BASIC_PRICE', 39),
            'currency' => 'EUR',
            'features' => [
                'custom_domain',
                'one_page',
                'multilanguage',
                'gallery_basic',
                'booking_button',
                'contact_info',
            ],
            'limits' => [
                'images' => 10,
                'languages' => 5,
            ],
        ],
        'standard' => [
            'name' => 'Standard',
            'price' => (int) env('ROOMLYZ_PLAN_STANDARD_PRICE', 99),
            'currency' => 'EUR',
            'features' => [
                'custom_domain',
                'multi_page',
                'multilanguage',
                'gallery_full',
                'map',
                'contact_form',
                'booking_button',
                'seo_advanced',
            ],
            'limits' => [
                'images' => 50,
                'languages' => 5,
            ],
        ],
        'premium' => [
            'name' => 'Premium',
            'price' => (int) env('ROOMLYZ_PLAN_PREMIUM_PRICE', 199),
            'currency' => 'EUR',
            'features' => [
                'custom_domain',
                'multi_page',
                'multilanguage',
                'gallery_full',
                'booking_engine',
                'crm_calendar',
                'seo_advanced',
                'schema_markup',
            ],
            'limits' => [
                'images' => 200,
                'languages' => 5,
            ],
        ],
    ],

    // Idiomas soportados. El primero es el default. 'en' es fallback universal.
    'locales' => [
        'es' => ['name' => 'Español',   'native' => 'Español',   'iso' => 'es-ES'],
        'it' => ['name' => 'Italiano',  'native' => 'Italiano',  'iso' => 'it-IT'],
        'fr' => ['name' => 'Francés',   'native' => 'Français',  'iso' => 'fr-FR'],
        'de' => ['name' => 'Alemán',    'native' => 'Deutsch',   'iso' => 'de-DE'],
        'en' => ['name' => 'Inglés',    'native' => 'English',   'iso' => 'en-GB'],
    ],

    'default_locale' => 'es',

    // Dominio del hotel demo de la Fase 1
    'demo_hotel_domain' => env('ROOMLYZ_DEMO_HOTEL_DOMAIN', 'acquazzurraholidays.com'),

];
