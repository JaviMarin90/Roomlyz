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

        // Bloqueamos solo el dominio raiz y los subdominios reservados del SaaS
        // (app./panel. son los paneles). El resto de subdominios *.roomlyz.com SI
        // resuelven a un hotel: asi un hotel sin dominio propio puede tener su demo
        // publicada en nombrehotel.roomlyz.com (guardado en dominio_demo).
        $baseDomain = (string) config('roomlyz.base_domain');
        $reserved = ['app.'.$baseDomain, 'panel.'.$baseDomain, 'mail.'.$baseDomain];
        if ($domain === $baseDomain || in_array($domain, $reserved, true)) {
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
        // El plan 'booking' (Solo Booking, gratis) es permanente: nunca caduca por
        // demo. Solo se corta si el admin lo pone en suspendido/inactivo.
        $demoExpired = $hotel->plan_activo !== 'booking'
            && $hotel->isDemo() && $hotel->demoIsExpired();

        $isExpired = ! $hotel->estado_set_by_admin && (
            $demoExpired
            || in_array($hotel->estado, ['suspendido', 'inactivo'], true)
        );

        if ($isExpired) {
            if (! empty($hotel->expired_redirect_url)) {
                return redirect()->away($hotel->expired_redirect_url, 301);
            }
            abort(410);
        }

        // Plan por defecto en la raíz: el contratado, o 'premium' como ancla en trial.
        // 'booking' (Solo Booking) se sirve con la plantilla básica.
        $plan = match (true) {
            $hotel->plan_activo === 'booking' => 'basic',
            in_array($hotel->plan_activo, ['basic', 'premium'], true) => $hotel->plan_activo,
            default => 'premium',
        };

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
