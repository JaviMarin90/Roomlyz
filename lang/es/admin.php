<?php

return [

    // Auth
    'login_title' => 'Roomlyz · Panel',
    'login_h1' => 'Accede al panel',
    'login_sub' => 'Solo para administradores. Se requiere 2FA en cada inicio de sesión.',
    'login_email' => 'Email',
    'login_password' => 'Contraseña',
    'login_submit' => 'Continuar',
    'login_error_credentials' => 'Email o contraseña incorrectos.',
    'login_error_disabled' => 'Tu cuenta está desactivada.',
    'login_error_throttle' => 'Demasiados intentos. Inténtalo en :minutes minutos.',

    // 2FA
    'tfa_setup_title' => 'Configura el 2FA',
    'tfa_setup_h1' => 'Activa la autenticación en dos pasos',
    'tfa_setup_sub' => 'Escanea el código QR con Google Authenticator, Authy o cualquier app TOTP. Después introduce el código de 6 dígitos que te muestra.',
    'tfa_setup_secret_label' => 'Si no puedes escanear, introduce este código manualmente en tu app:',
    'tfa_setup_code' => 'Código de 6 dígitos',
    'tfa_setup_submit' => 'Activar 2FA',
    'tfa_setup_error' => 'El código no es válido. Vuelve a generarlo en tu app y prueba otra vez.',
    'tfa_challenge_title' => 'Código 2FA',
    'tfa_challenge_h1' => 'Introduce el código de 2FA',
    'tfa_challenge_sub' => 'El código de 6 dígitos que te muestra tu app de autenticación.',
    'tfa_challenge_submit' => 'Verificar',
    'tfa_challenge_error' => 'El código no coincide o ya ha caducado.',

    // Layout / nav
    'nav_dashboard' => 'Dashboard',
    'nav_hotels' => 'Hoteles',
    'nav_subscriptions' => 'Suscripciones',
    'nav_audit' => 'Registro de actividad',
    'nav_logout' => 'Cerrar sesión',

    // Dashboard
    'dashboard_title' => 'Dashboard · Roomlyz',
    'dashboard_welcome' => 'Hola, :name',
    'dashboard_subtitle' => 'Estado actual del SaaS y métricas del último mes.',
    'kpi_hotels_total' => 'Hoteles totales',
    'kpi_hotels_active' => 'Hoteles activos',
    'kpi_hotels_demo' => 'En demo',
    'kpi_mrr' => 'MRR del mes',
    'kpi_demos_expiring' => 'Demos expirando',
    'recent_actions' => 'Últimas acciones',
    'recent_actions_empty' => 'Aún no hay actividad registrada.',
    'quick_actions' => 'Acciones rápidas',
    'quick_add_hotel' => 'Añadir hotel',
    'quick_view_hotels' => 'Ver hoteles',
    'quick_audit' => 'Ver registro',

    // Estados hotel
    'hotel_status_demo' => 'Demo',
    'hotel_status_activo' => 'Activo',
    'hotel_status_suspendido' => 'Suspendido',
    'hotel_status_inactivo' => 'Inactivo',

    // Generic
    'logout_confirm' => '¿Cerrar sesión?',
    'page_not_found' => 'Página no encontrada',
    'forbidden' => 'No tienes permisos para acceder a esta página.',

];
