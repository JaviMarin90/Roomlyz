<?php

use App\Http\Middleware\HotelAuthMiddleware;
use App\Http\Middleware\LocaleMiddleware;
use App\Http\Middleware\SecurityHeadersMiddleware;
use App\Http\Middleware\SuperAdminMiddleware;
use App\Http\Middleware\TenantMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        // Las rutas públicas multi-tenant se cargan condicionalmente
        // dependiendo del subdominio en SubdomainServiceProvider
        then: function () {
            Route::middleware('web')
                ->group(base_path('routes/tenant.php'));

            // Panel superadmin (app.roomlyz.com)
            Route::middleware('web')
                ->group(base_path('routes/admin.php'));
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
        ]);

        // Rate limiting estricto en login (5 intentos / 15 min)
        $middleware->throttleApi();

        // Cookies cifradas y firmadas
        $middleware->encryptCookies(except: []);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // No filtrar información sensible en producción
        $exceptions->dontReport([
            //
        ]);
    })
    ->create();
