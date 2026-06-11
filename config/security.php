<?php

return [

    // Headers de seguridad (los aplica SecurityHeadersMiddleware)
    'headers' => [
        'x_frame_options' => 'SAMEORIGIN',
        'x_content_type_options' => 'nosniff',
        'referrer_policy' => 'strict-origin-when-cross-origin',
        'permissions_policy' => 'geolocation=(), microphone=(), camera=(), payment=(self "https://js.stripe.com")',
        'hsts' => 'max-age=31536000; includeSubDomains; preload',
        'csp' => "default-src 'self'; "
            ."script-src 'self' 'nonce-{nonce}' https://js.stripe.com https://challenges.cloudflare.com https://cdn.jsdelivr.net; "
            ."style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net; "
            ."font-src 'self' data: https://fonts.gstatic.com; "
            ."img-src 'self' data: https: blob:; "
            ."frame-src https://js.stripe.com https://hooks.stripe.com https://www.google.com https://maps.google.com; "
            ."connect-src 'self' https: https://api.stripe.com; "
            ."base-uri 'self'; "
            ."form-action 'self' https://checkout.stripe.com https://billing.stripe.com; "
            ."object-src 'none'; "
            ."frame-ancestors 'self'; "
            ."upgrade-insecure-requests",
    ],

    // Rate limits (Redis throttle)
    'rate_limits' => [
        'login' => [
            'max_attempts' => 5,
            'decay_minutes' => 15,
        ],
        'register' => [
            'max_attempts' => 3,
            'decay_minutes' => 60,
        ],
        'webhook_stripe' => [
            'max_attempts' => 100,
            'decay_minutes' => 1,
        ],
    ],

    // 2FA TOTP
    'two_factor' => [
        'admin_required' => true,
        'hotel_optional' => true,
        'issuer' => 'Roomlyz',
        'window' => 1,
        'digits' => 6,
    ],

    // Bcrypt cost
    'bcrypt_cost' => [
        'hotel_user' => 12,
        'admin' => 14,
    ],

    // Audit log retention en días
    'audit_log_retention_days' => 365,

    // Validación de uploads de imagen
    'image_upload' => [
        'allowed_mimes' => ['image/jpeg', 'image/png', 'image/webp'],
        'max_size_kb' => 5120,
        'convert_to' => 'webp',
        'max_dimensions' => [
            'width' => 2400,
            'height' => 1600,
        ],
    ],

];
