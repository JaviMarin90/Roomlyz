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
     * El plan a renderizar viene del campo plan_activo del hotel.
     * Si está en demo o sin plan, renderiza el plan 'basic' por defecto
     * (la versión más simple — captación).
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

        // El plan a renderizar:
        //   - Si el hotel tiene plan contratado (basic/premium) → ese
        //   - Si está en demo o sin plan → 'basic' por defecto (captación con menos features)
        $plan = in_array($hotel->plan_activo, ['basic', 'premium'], true)
            ? $hotel->plan_activo
            : 'basic';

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
