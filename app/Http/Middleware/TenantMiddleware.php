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
     * Detecta el plan + el hotel a partir del host:
     *   basic.acquazzurraholidays.com      → plan basic, dominio acquazzurraholidays.com
     *   standard.acquazzurraholidays.com   → plan standard, dominio acquazzurraholidays.com
     *   premium.acquazzurraholidays.com    → plan premium, dominio acquazzurraholidays.com
     *
     * También acepta inyección por fastcgi_param desde Nginx:
     *   fastcgi_param HOTEL_PLAN $hotel_plan;
     *   fastcgi_param HOTEL_DOMAIN $hotel_domain;
     *
     * Siempre es 1 solo nivel de subdominio: el primer label (basic|standard|premium)
     * indica el plan, y el resto del host es el dominio del hotel.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = strtolower($request->getHost());

        // 1. Si Nginx ya inyectó plan + dominio, usarlo
        $plan = $request->server('HOTEL_PLAN') ?: $this->extractPlanFromHost($host);
        $hotelDomain = $request->server('HOTEL_DOMAIN') ?: $this->extractHotelDomainFromHost($host);

        if (! $plan || ! in_array($plan, ['basic', 'standard', 'premium'], true)) {
            abort(404, 'Plan no válido');
        }

        if (! $hotelDomain) {
            abort(404, 'Hotel no encontrado');
        }

        $hotel = $this->resolveHotel($hotelDomain);

        if (! $hotel) {
            abort(404, 'Hotel no encontrado');
        }

        // Demo expirada
        if ($hotel->isDemo() && $hotel->demoIsExpired()) {
            abort(410);
        }

        $request->attributes->set('hotel', $hotel);
        $request->attributes->set('plan', $plan);

        return $next($request);
    }

    private function extractPlanFromHost(string $host): ?string
    {
        $first = strstr($host, '.', true);

        return in_array($first, ['basic', 'standard', 'premium'], true) ? $first : null;
    }

    /**
     * El dominio del hotel es todo lo que viene después del primer label.
     *   basic.acquazzurraholidays.com  →  acquazzurraholidays.com
     *   premium.hotel-de-roma.it       →  hotel-de-roma.it
     */
    private function extractHotelDomainFromHost(string $host): ?string
    {
        $pos = strpos($host, '.');
        if ($pos === false) {
            return null;
        }

        $domain = substr($host, $pos + 1);

        // Excluir host de la propia roomlyz (por si alguien intenta basic.roomlyz.com)
        if ($domain === config('roomlyz.base_domain') || str_ends_with($domain, '.'.config('roomlyz.base_domain'))) {
            return null;
        }

        return $domain;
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
