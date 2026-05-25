<?php

namespace App\Http\Controllers;

use App\Services\Analytics\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;

/**
 * Endpoint público que recibe eventos de clic enviados desde el JS del
 * tenant (navigator.sendBeacon) o desde la propia roomlyz.com.
 *
 * Validación + rate limiting: 60 eventos/min por IP.
 * Sin CSRF (es API JSON pública), pero requiere Content-Type JSON
 * y filtra cualquier cosa que no sea un eventType conocido.
 */
class TrackController extends Controller
{
    public function __construct(private AnalyticsService $analytics)
    {
    }

    public function __invoke(Request $request): Response
    {
        // Rate limiting: máx 60 eventos/min por IP (suficiente para uso real)
        $key = 'track:'.sha1($request->ip().'|'.$request->userAgent());
        if (RateLimiter::tooManyAttempts($key, 60)) {
            return response('', 429);
        }
        RateLimiter::hit($key, 60);

        $data = $request->validate([
            'event' => ['required', Rule::in(['booking_click', 'phone_click', 'email_click', 'whatsapp_click'])],
            'path' => ['nullable', 'string', 'max:190'],
            'locale' => ['nullable', 'string', 'size:2'],
        ]);

        // El hotel viene del tenant middleware (si ya pasó)
        $hotel = $request->attributes->get('hotel');

        $this->analytics->trackClick($request, $hotel, $data['event'], [
            'path' => $data['path'] ?? $request->path(),
            'locale' => $data['locale'] ?? null,
            'plan' => $request->attributes->get('plan'),
        ]);

        // 204 No Content — el cliente no necesita respuesta, ya hizo el clic
        return response('', 204);
    }
}
