<?php

namespace App\Http\Middleware;

use App\Services\Analytics\AnalyticsService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Registra cada visita a una web de hotel (tras TenantMiddleware) o a la
 * web de marketing roomlyz.com. Lo hace DESPUÉS del response handler para no
 * añadir latencia perceptible y solo si el status final es 2xx/3xx (no 404/500).
 */
class TrackPageView
{
    public function __construct(private AnalyticsService $analytics)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Solo trackeamos respuestas exitosas (200-399) y métodos seguros
        if (! $request->isMethod('GET')) {
            return $response;
        }

        $status = $response->getStatusCode();
        if ($status < 200 || $status >= 400) {
            return $response;
        }

        // Solo HTML (no assets, no JSON)
        $contentType = (string) $response->headers->get('content-type', '');
        if ($contentType !== '' && ! str_contains(strtolower($contentType), 'text/html')) {
            return $response;
        }

        $hotel = $request->attributes->get('hotel'); // puede ser null si es marketing site
        $plan = $request->attributes->get('plan');

        $this->analytics->trackPageview($request, $hotel, [
            'plan' => $plan,
        ]);

        return $response;
    }
}
