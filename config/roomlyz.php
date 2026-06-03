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
    // Precios CON IVA incluido (Stripe Tax calcula el IVA contenido en el importe
    // según el país del cliente; el cliente siempre paga el precio mostrado).
    // Fuente de verdad: Stripe Prices (ver config/services.php).
    // Estos valores son FALLBACK numérico si la API de Stripe no responde.
    'plans' => [
        'basic' => [
            'name' => 'Basic',
            'price' => (int) env('ROOMLYZ_PLAN_BASIC_PRICE', 29),
            'currency' => 'EUR',
            'features' => [
                'custom_domain',
                'one_page',
                'two_languages',
                'gallery_5',
                'booking_button_simple',
                'contact_info',
                'seo_basic',
                'mobile_responsive',
                'roomlyz_banner',
            ],
            'limits' => [
                'images' => 5,
                'languages' => 2,
            ],
        ],
        'premium' => [
            'name' => 'Premium',
            'price' => (int) env('ROOMLYZ_PLAN_PREMIUM_PRICE', 29),
            'currency' => 'EUR',
            'features' => [
                'custom_domain',
                'multi_page_premium',
                'seven_languages_auto',
                'gallery_100',
                'detailed_rooms',
                'environment_section',
                'dining_section',
                'real_reviews',
                'booking_button_modal',
                'analytics_realtime',
                'seo_advanced',
                'schema_markup',
                'map',
                'contact_form',
                'social_links',
                'support_priority',
                'no_roomlyz_banner',
            ],
            'limits' => [
                'images' => 100,
                'languages' => 7,
            ],
        ],
    ],

    // Plan especial "Recuperar dominio" — pago único, NO público en pricing.
    // Solo visible para hoteles a los que Javier les ha registrado el dominio
    // (flag recovery_offer_enabled en el modelo Hotel).
    'recovery_plan' => [
        'price' => (int) env('ROOMLYZ_RECOVERY_PRICE', 149),
        'currency' => 'EUR',
    ],

    // Días de prueba gratis al crear un hotel desde admin.
    // Durante este periodo el hotel ve un contador en su panel y puede activar la suscripción.
    'trial_days' => (int) env('ROOMLYZ_TRIAL_DAYS', 14),

    // GeoIP (sistema de analytics propio)
    'geoip' => [
        // Path al archivo MaxMind GeoLite2-City.mmdb (descarga gratuita en maxmind.com tras registro)
        'mmdb_path' => env('ROOMLYZ_GEOIP_MMDB', storage_path('app/geoip/GeoLite2-City.mmdb')),
    ],

    // Configuración fiscal
    'tax' => [
        'company_country' => env('ROOMLYZ_COMPANY_COUNTRY', 'ES'),
        'company_vat' => env('ROOMLYZ_COMPANY_VAT'),
        'company_name' => env('ROOMLYZ_COMPANY_NAME', 'Roomlyz'),
        'company_address' => env('ROOMLYZ_COMPANY_ADDRESS'),
        'es_iva_rate' => 21, // %
        'invoice_prefix' => env('ROOMLYZ_INVOICE_PREFIX', 'RYZ'),
    ],

    // Idiomas soportados para las webs de hoteles.
    // El primero es el default. 'en' es fallback universal.
    'locales' => [
        'es' => ['name' => 'Español',     'native' => 'Español',    'iso' => 'es-ES'],
        'it' => ['name' => 'Italiano',    'native' => 'Italiano',   'iso' => 'it-IT'],
        'fr' => ['name' => 'Francés',     'native' => 'Français',   'iso' => 'fr-FR'],
        'de' => ['name' => 'Alemán',      'native' => 'Deutsch',    'iso' => 'de-DE'],
        'en' => ['name' => 'Inglés',      'native' => 'English',    'iso' => 'en-GB'],
        'nl' => ['name' => 'Neerlandés',  'native' => 'Nederlands', 'iso' => 'nl-NL'],
        'pt' => ['name' => 'Portugués',   'native' => 'Português',  'iso' => 'pt-PT'],
    ],

    'default_locale' => 'es',

    // Dominio del hotel demo de la Fase 1
    'demo_hotel_domain' => env('ROOMLYZ_DEMO_HOTEL_DOMAIN', 'acquazzurraholidays.com'),

];
