<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelContent;
use App\Services\GooglePlacesService;
use App\Support\BookingUrl;
use Illuminate\Http\Request;

/**
 * Sirve las webs públicas de los hoteles (tenant) en su idioma + plan correcto.
 *
 * URLs:
 *   /                     → premium en idioma default del hotel
 *   /basico               → basic en idioma default
 *   /{locale}             → premium en {locale} (en/it/fr/de/nl/pt)
 *   /{locale}/basico      → basic en {locale}
 *
 * El locale del path se valida contra hotel.languages_enabled (404 si no existe).
 */
class PublicSiteController extends Controller
{
    // Default → premium
    public function index(Request $request)
    {
        $hotel = $request->attributes->get('hotel');
        $locale = $this->resolveLocale($hotel, null, 'premium');
        return $this->renderPlan($request, 'premium', $locale);
    }

    public function previewBasic(Request $request)
    {
        $hotel = $request->attributes->get('hotel');
        $locale = $this->resolveLocale($hotel, null, 'basic');
        return $this->renderPlan($request, 'basic', $locale);
    }

    // Con prefijo de idioma en la URL
    public function indexLocale(Request $request, string $locale)
    {
        $hotel = $request->attributes->get('hotel');
        $resolved = $this->resolveLocale($hotel, $locale, 'premium');
        return $this->renderPlan($request, 'premium', $resolved);
    }

    public function basicLocale(Request $request, string $locale)
    {
        $hotel = $request->attributes->get('hotel');
        $resolved = $this->resolveLocale($hotel, $locale, 'basic');
        return $this->renderPlan($request, 'basic', $resolved);
    }

    /**
     * Resuelve el locale efectivo. Si viene en URL, valida contra los idiomas
     * permitidos del plan (básica = los elegidos por el cliente; premium = los 7);
     * si no, usa el default del hotel.
     */
    private function resolveLocale(Hotel $hotel, ?string $urlLocale, string $plan): string
    {
        if ($urlLocale) {
            if (! in_array($urlLocale, $this->allowedLocales($hotel, $plan), true)) {
                abort(404);
            }
            app()->setLocale($urlLocale);
            return $urlLocale;
        }

        $default = $hotel->idioma_default ?? 'es';
        app()->setLocale($default);
        return $default;
    }

    /**
     * Idiomas que la web pública muestra/permite para un plan:
     *   - premium: todos los idiomas con contenido publicado (sin el límite de 2).
     *   - basic:   los idiomas habilitados del hotel (los que el cliente eligió).
     */
    private function allowedLocales(Hotel $hotel, string $plan): array
    {
        $configured = array_keys(config('roomlyz.locales'));
        $published = HotelContent::query()
            ->where('hotel_id', $hotel->id)
            ->where('plan', $plan)
            ->where('publicado', true)
            ->pluck('idioma')
            ->toArray();

        if ($plan === 'premium') {
            return array_values(array_intersect($configured, $published));
        }

        $enabled = is_array($hotel->languages_enabled) && ! empty($hotel->languages_enabled)
            ? $hotel->languages_enabled
            : [$hotel->idioma_default ?? 'es'];

        return array_values(array_intersect($configured, $enabled, $published));
    }

    private function renderPlan(Request $request, string $plan, string $locale)
    {
        /** @var Hotel $hotel */
        $hotel = $request->attributes->get('hotel');

        // Buscar contenido en el idioma resuelto; fallback al default del hotel; luego inglés
        $content = $hotel->content($plan, $locale)
            ?? $hotel->content($plan, $hotel->idioma_default ?? 'es')
            ?? $hotel->content($plan, 'en');

        if (! $content || ! $content->publicado) {
            return $this->placeholderResponse($hotel, $plan);
        }

        // Si la plantilla del plan aún no existe (p. ej. premium en reconstrucción),
        // mostramos el placeholder en vez de reventar con un error 500.
        if (! view()->exists("public.{$plan}.index")) {
            return $this->placeholderResponse($hotel, $plan);
        }

        if ($plan === 'premium') {
            $hotel->load([
                'rooms' => fn ($q) => $q->where('publicado', true)->orderBy('orden'),
                'rooms.translations',
                'amenities' => fn ($q) => $q->orderBy('hotel_amenity.orden'),
                'amenities.translations',
            ]);
        }

        $reserve = BookingUrl::resolve($hotel);
        if (! $reserve['url'] && $content->booking_url) {
            $reserve = [
                'url' => BookingUrl::withAid($content->booking_url, $hotel),
                'text' => $hotel->reservation_button_text ?: 'Reservar en Booking',
                'platform' => 'booking',
            ];
        }

        // El texto del botón se traduce por idioma: si el contenido del idioma
        // actual lo define, tiene prioridad sobre el texto global del hotel.
        if (! empty($content->reservation_button_text)) {
            $reserve['text'] = $content->reservation_button_text;
        }

        $googleReviews = null;
        if ($plan === 'premium' && $hotel->google_place_id) {
            $googleReviews = app(GooglePlacesService::class)->reviewsForPlace($hotel->google_place_id, 5);
        }

        $availableLocales = $this->availableLocalesForHotel($hotel, $plan);

        return view("public.{$plan}.index", [
            'hotel' => $hotel,
            'content' => $content,
            'plan' => $plan,
            'currentLocale' => $locale,
            'defaultLocale' => $hotel->idioma_default ?? 'es',
            'availableLocales' => $availableLocales,
            'bookingUrl' => $reserve['url'],
            'reserve' => $reserve,
            'googleReviews' => $googleReviews,
        ]);
    }

    private function availableLocalesForHotel(Hotel $hotel, string $plan): array
    {
        // Mismos idiomas que se permiten por URL para el plan (premium = los 7
        // publicados; básica = los habilitados por el cliente).
        return $this->allowedLocales($hotel, $plan);
    }

    private function placeholderResponse(Hotel $hotel, string $plan)
    {
        return response()->view('public.placeholder', [
            'hotel' => $hotel,
            'plan' => $plan,
        ], 200);
    }
}
