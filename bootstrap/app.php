<?php

use App\Http\Middleware\AdminLocaleMiddleware;
use App\Http\Middleware\HotelAuthMiddleware;
use App\Http\Middleware\HotelLocaleMiddleware;
use App\Http\Middleware\LocaleMiddleware;
use App\Http\Middleware\PremiumPreviewMiddleware;
use App\Http\Middleware\SecurityHeadersMiddleware;
use App\Http\Middleware\SuperAdminMiddleware;
use App\Http\Middleware\TenantMiddleware;
use App\Http\Middleware\TrackPageView;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // IMPORTANTE: admin.php y panel.php ANTES que tenant.php — tenant captura
            // cualquier dominio con Route::get('/') y se comería las URLs del subdominio admin/panel.

            // Panel superadmin (app.roomlyz.com)
            Route::middleware('web')
                ->group(base_path('routes/admin.php'));

            // Portal cliente (panel.roomlyz.com)
            Route::middleware('web')
                ->group(base_path('routes/panel.php'));

            // Webs públicas de hoteles (dominios externos)
            Route::middleware('web')
                ->group(base_path('routes/tenant.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Headers de seguridad globales en TODAS las respuestas
        $middleware->append(SecurityHeadersMiddleware::class);
        $middleware->append(LocaleMiddleware::class);

        // Alias de middlewares para rutas
        $middleware->alias([
            'tenant' => TenantMiddleware::class,
            'superadmin' => SuperAdminMiddleware::class,
            'hotel.auth' => HotelAuthMiddleware::class,
            'track.pageview' => TrackPageView::class,
            'admin.locale' => AdminLocaleMiddleware::class,
            'hotel.locale' => HotelLocaleMiddleware::class,
            // Preview de la web Premium para hoteles con plan_activo='basic'.
            // Solo aplica en rutas /premium/* del tenant. Aborta 404 si no es basic.
            'premium.preview' => PremiumPreviewMiddleware::class,
        ]);

        // Redirección por defecto cuando un guest entra en una ruta protegida.
        // El middleware `auth` de Laravel usa esto en lugar de route('login') (que no existe en este proyecto).
        $middleware->redirectGuestsTo(function (Request $request) {
            $host = $request->getHost();
            $scheme = $request->getScheme();

            if (str_starts_with($host, 'app.')) {
                return $scheme.'://'.$host.'/login';
            }
            if (str_starts_with($host, 'panel.')) {
                return $scheme.'://'.$host.'/login';
            }

            return '/';
        });

        // Rate limiting básico
        $middleware->throttleApi();

        // Cookies cifradas y firmadas
        $middleware->encryptCookies(except: []);

        // Excepciones de CSRF: el webhook de Stripe se valida por firma HMAC, no por CSRF token.
        // Track endpoint: es una API JSON pública (sendBeacon no manda CSRF), validada por rate limit + filtro estricto.
        $middleware->validateCsrfTokens(except: [
            'webhooks/stripe',
            'rlz-c',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->dontReport([
            //
        ]);
    })
    ->create();
