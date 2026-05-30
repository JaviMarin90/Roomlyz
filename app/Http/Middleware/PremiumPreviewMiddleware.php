<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Solo accesible para hoteles cuyo plan_activo es 'basic'.
 *
 * Sirve para que un cliente con plan Basic pueda ver, en su propio dominio,
 * como se veria su web si pasara a Premium. Aplica a las rutas con prefix /premium.
 *
 * El attribute "preview_premium" en el request indica a las vistas que
 * deben pintar el banner de preview (cabecera "Vista previa Premium").
 */
class PremiumPreviewMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $hotel = $request->attributes->get('hotel');

        // Si TenantMiddleware no resolvio hotel, ya habria abortado antes.
        if (! $hotel) {
            abort(404);
        }

        // Solo Basic puede previsualizar Premium.
        // Demo (none) ya ve premium en /. Premium ya tiene premium en /.
        if ($hotel->plan_activo !== 'basic') {
            abort(404);
        }

        $request->attributes->set('preview_premium', true);

        return $next($request);
    }
}
