<?php

namespace App\Http\Middleware;

use App\Models\Hotel;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    /**
     * Resuelve el hotel a partir del host (dominio raíz, sin subdominios).
     *
     * Ejemplos:
     *   acquazzurraholidays.com       → hotel = Acquazzurra
     *   www.acquazzurraholidays.com   → hotel = Acquazzurra (normaliza www.)
     *   hotel-de-roma.it              → hotel = Hotel de Roma
     *
     * Plan por defecto a renderizar (cuando la ruta es la raíz `/`):
     *   - Si el hotel tiene plan contratado → ese plan.
     *   - Si está en trial / demo / sin plan → 'premium' (efecto ancla en outreach frío).
     *
     * Las rutas /basico y /premium fuerzan ese plan independientemente
     * del plan contratado, para que el hotel pueda comparar ambas vistas.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = strtolower($request->getHost());
        // Normaliza www.X → X para que ambos resuelvan al mismo hotel
        $domain = preg_replace('/^www\./', '', $host);

        // Por seguridad, nunca resolvemos hoteles para dominios de la propia roomlyz.com
        $baseDomain = (string) config('roomlyz.base_domain');
        if ($domain === $baseDomain || str_ends_with($domain, '.'.$baseDomain)) {
            abort(404);
        }

        $hotel = $this->resolveHotel($domain);

        if (! $hotel) {
            abort(404, 'Hotel no encontrado');
        }

        // ── DEMO EXPIRADA o HOTEL DESACTIVADO ──
        // Si el admin configuro una expired_redirect_url, hacemos 301 a esa URL
        // para TODA peticion al dominio (con o sin www, cualquier ruta).
        // Util para devolver al cliente a su listing original (Booking, Airbnb)
        // si no contrato plan al expirar la demo.
        //
        // EXCEPCION: si el admin ha forzado el estado del hotel manualmente
        // (estado_set_by_admin = true), respetamos su decision y NO aplicamos
        // ningun corte automatico. Util para sorteos de webs gratuitas de por
        // vida o casos especiales — el admin manda.
        $isExpired = ! $hotel->estado_set_by_admin && (
            ($hotel->isDemo() && $hotel->demoIsExpired())
            || in_array($hotel->estado, ['suspendido', 'inactivo'], true)
        );

        if ($isExpired) {
            if (! empty($hotel->expired_redirect_url)) {
                return redirect()->away($hotel->expired_redirect_url, 301);
            }
            abort(410);
        }

        // Plan por defecto en la raíz: el contratado, o 'premium' como ancla en trial
        $plan = in_array($hotel->plan_activo, ['basic', 'premium'], true)
            ? $hotel->plan_activo
            : 'premium';

        $request->attributes->set('hotel', $hotel);
        $request->attributes->set('plan', $plan);

        return $next($request);
    }

    private function resolveHotel(string $domain): ?Hotel
    {
        return Cache::remember(
            "tenant:hotel:domain:{$domain}",
            60,
            fn () => Hotel::where('dominio_demo', $domain)
                ->orWhere('dominio_custom', $domain)
                ->first()
        );
    }
}
