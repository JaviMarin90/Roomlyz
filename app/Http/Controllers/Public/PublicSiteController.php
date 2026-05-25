<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelContent;
use App\Services\GooglePlacesService;
use App\Support\BookingUrl;
use Illuminate\Http\Request;

class PublicSiteController extends Controller
{
    public function index(Request $request)
    {
        return $this->renderPlan($request, $request->attributes->get('plan'));
    }

    public function previewBasic(Request $request)
    {
        return $this->renderPlan($request, 'basic');
    }

    public function previewPremium(Request $request)
    {
        return $this->renderPlan($request, 'premium');
    }

    private function renderPlan(Request $request, string $plan)
    {
        /** @var Hotel $hotel */
        $hotel = $request->attributes->get('hotel');
        $locale = app()->getLocale();

        // Buscar contenido en el idioma actual; si no existe, fallback al idioma default del hotel
        $content = $hotel->content($plan, $locale)
            ?? $hotel->content($plan, $hotel->idioma_default)
            ?? $hotel->content($plan, 'en');

        if (! $content || ! $content->publicado) {
            return $this->placeholderResponse($hotel, $plan);
        }

        // Premium: cargar rooms y amenities con sus traducciones (eager load — 1 sola query por relación)
        if ($plan === 'premium') {
            $hotel->load([
                'rooms' => fn ($q) => $q->where('publicado', true)->orderBy('orden'),
                'rooms.translations',
                'amenities' => fn ($q) => $q->orderBy('hotel_amenity.orden'),
                'amenities.translations',
            ]);
        }

        // Resolver botón Reservar: usa hotel.reservation_url si está, si no fallback a content.booking_url
        $reserve = BookingUrl::resolve($hotel);
        if (! $reserve['url'] && $content->booking_url) {
            $reserve = [
                'url' => BookingUrl::withAid($content->booking_url, $hotel),
                'text' => $hotel->reservation_button_text ?: 'Reservar en Booking',
                'platform' => 'booking',
            ];
        }

        // Reseñas Google (premium con place_id configurado)
        $googleReviews = null;
        if ($plan === 'premium' && $hotel->google_place_id) {
            $googleReviews = app(GooglePlacesService::class)->reviewsForPlace($hotel->google_place_id, 5);
        }

        return view("public.{$plan}.index", [
            'hotel' => $hotel,
            'content' => $content,
            'plan' => $plan,
            'currentLocale' => $locale,
            'availableLocales' => $this->availableLocalesForHotel($hotel, $plan),
            // Botón Reservar como string (para vista basic, compatibilidad con código antiguo)
            'bookingUrl' => $reserve['url'],
            // Botón Reservar resuelto completo (premium usa array: url + text + platform)
            'reserve' => $reserve,
            'googleReviews' => $googleReviews,
        ]);
    }

    private function availableLocalesForHotel(Hotel $hotel, string $plan): array
    {
        $configured = array_keys(config('roomlyz.locales'));

        $existing = HotelContent::query()
            ->where('hotel_id', $hotel->id)
            ->where('plan', $plan)
            ->where('publicado', true)
            ->pluck('idioma')
            ->toArray();

        return array_values(array_intersect($configured, $existing));
    }

    /**
     * Página por defecto cuando el contenido aún no está publicado.
     * Útil para hoteles recién creados sin contenido.
     */
    private function placeholderResponse(Hotel $hotel, string $plan)
    {
        return response()->view('public.placeholder', [
            'hotel' => $hotel,
            'plan' => $plan,
        ], 200);
    }
}
