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

        // Demo expirada
        if ($hotel->isDemo() && $hotel->demoIsExpired()) {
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
