<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Mail\ContactFormMail;
use App\Models\Hotel;
use App\Models\HotelContent;
use App\Services\GooglePlacesService;
use App\Support\BookingUrl;
use App\Support\TenantUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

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
    // Default: el plan REAL del hotel decide qué se renderiza en la raíz.
    //   - basic  → web básica
    //   - premium → web premium
    //   - none/demo → premium (efecto ancla para que decida pagar)
    // Si entra por el prefix /premium/ (preview_premium activo) forzamos premium.
    public function index(Request $request)
    {
        $hotel = $request->attributes->get('hotel');
        $plan = $this->planForRoot($request, $hotel);
        $locale = $this->resolveLocale($hotel, null, $plan);
        return $this->renderPlan($request, $plan, $locale);
    }

    public function previewBasic(Request $request)
    {
        $hotel = $request->attributes->get('hotel');
        // /basic solo es accesible en modo demo (preview de la basica).
        // Si el hotel ya tiene la basica como web real (basic o booking) o es premium,
        // /basic NO EXISTE -> 404 (la canonica es la raiz).
        if (in_array($hotel->plan_activo ?? 'none', ['basic', 'premium', 'booking'], true)) {
            abort(404);
        }
        $locale = $this->resolveLocale($hotel, null, 'basic');
        return $this->renderPlan($request, 'basic', $locale);
    }

    // Con prefijo de idioma en la URL
    public function indexLocale(Request $request, string $locale)
    {
        $hotel = $request->attributes->get('hotel');
        $plan = $this->planForRoot($request, $hotel);
        // Si el prefijo es el idioma por defecto, la URL canónica es sin prefijo (301 a /).
        if ($locale === ($hotel->idioma_default ?? 'es')) {
            $canonical = $plan === 'basic'
                ? TenantUrl::base($hotel)
                : TenantUrl::premium($hotel, $locale);
            return redirect($canonical, 301);
        }
        $resolved = $this->resolveLocale($hotel, $locale, $plan);
        return $this->renderPlan($request, $plan, $resolved);
    }

    public function basicLocale(Request $request, string $locale)
    {
        $hotel = $request->attributes->get('hotel');
        // /basic solo es accesible en modo demo (preview de la basica).
        if (in_array($hotel->plan_activo ?? 'none', ['basic', 'premium', 'booking'], true)) {
            abort(404);
        }
        if ($locale === ($hotel->idioma_default ?? 'es')) {
            return redirect(TenantUrl::basic($hotel, $locale), 301);
        }
        $resolved = $this->resolveLocale($hotel, $locale, 'basic');
        return $this->renderPlan($request, 'basic', $resolved);
    }

    /**
     * Plan que se renderiza en /:
     *   - preview activo (rutas /premium/*) → premium siempre
     *   - hotel basic   → basic (su web real)
     *   - hotel premium → premium
     *   - hotel none/demo → premium (ancla)
     */
    private function planForRoot(Request $request, Hotel $hotel): string
    {
        if ($request->attributes->get('preview_premium')) {
            return 'premium';
        }
        // 'basic' y 'booking' (Solo Booking) usan la plantilla básica.
        return in_array($hotel->plan_activo, ['basic', 'booking'], true) ? 'basic' : 'premium';
    }

    // ---- Página de contacto (premium) ----
    public function contact(Request $request, string $contact)
    {
        $hotel = $request->attributes->get('hotel');
        $locale = $this->resolveLocale($hotel, null, 'premium');
        return $this->renderContact($hotel, $locale);
    }

    public function contactLocale(Request $request, string $locale, string $contact)
    {
        $hotel = $request->attributes->get('hotel');
        if ($locale === ($hotel->idioma_default ?? 'es')) {
            return redirect(TenantUrl::contact($hotel, $locale), 301);
        }
        $resolved = $this->resolveLocale($hotel, $locale, 'premium');
        return $this->renderContact($hotel, $resolved);
    }

    public function contactSubmit(Request $request, string $contact)
    {
        $hotel = $request->attributes->get('hotel');
        $locale = $this->resolveLocale($hotel, null, 'premium');
        return $this->handleContactSubmit($request, $hotel, $locale);
    }

    public function contactSubmitLocale(Request $request, string $locale, string $contact)
    {
        $hotel = $request->attributes->get('hotel');
        $resolved = $this->resolveLocale($hotel, $locale, 'premium');
        return $this->handleContactSubmit($request, $hotel, $resolved);
    }

    // ---- Página "La casa" (premium): descripción + habitaciones (resumen) + galería ----
    public function laCasaPage(Request $request, string $lacasa)
    {
        $hotel = $request->attributes->get('hotel');
        $locale = $this->resolveLocale($hotel, null, 'premium');
        return $this->renderLaCasa($hotel, $locale);
    }

    public function laCasaPageLocale(Request $request, string $locale, string $lacasa)
    {
        $hotel = $request->attributes->get('hotel');
        if ($locale === ($hotel->idioma_default ?? 'es')) {
            return redirect(TenantUrl::laCasa($hotel, $locale), 301);
        }
        $resolved = $this->resolveLocale($hotel, $locale, 'premium');
        return $this->renderLaCasa($hotel, $resolved);
    }

    // ---- Página "Restauración" (premium): solo si está activa ----
    public function restauracionPage(Request $request, string $rest)
    {
        $hotel = $request->attributes->get('hotel');
        $locale = $this->resolveLocale($hotel, null, 'premium');
        return $this->renderRestauracion($hotel, $locale);
    }

    public function restauracionPageLocale(Request $request, string $locale, string $rest)
    {
        $hotel = $request->attributes->get('hotel');
        if ($locale === ($hotel->idioma_default ?? 'es')) {
            return redirect(TenantUrl::restauracion($hotel, $locale), 301);
        }
        $resolved = $this->resolveLocale($hotel, $locale, 'premium');
        return $this->renderRestauracion($hotel, $resolved);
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

        $reserve = $hotel->reservationData($locale, $content, $plan);

        $googleReviews = null;
        if ($plan === 'premium' && $hotel->google_place_id) {
            // Cacheado 1h: evita una llamada sincrona a Google Places en cada visita
            // (mejora el TTFB y aisla la web de caidas/lentitud de Google).
            $googleReviews = \Illuminate\Support\Facades\Cache::remember(
                'hotel:'.$hotel->id.':google_reviews:'.md5((string) $hotel->google_place_id),
                3600,
                function () use ($hotel) {
                    try {
                        return app(GooglePlacesService::class)->reviewsForPlace($hotel->google_place_id, 5);
                    } catch (\Throwable $e) {
                        return null;
                    }
                }
            );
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

    private function renderContact(Hotel $hotel, string $locale)
    {
        $content = $hotel->content('premium', $locale)
            ?? $hotel->content('premium', $hotel->idioma_default ?? 'es')
            ?? $hotel->content('premium', 'en');

        if (! $content || ! $content->publicado || ! view()->exists('public.premium.contact')) {
            return $this->placeholderResponse($hotel, 'premium');
        }

        $reserve = $hotel->reservationData($locale, $content, 'premium');

        return view('public.premium.contact', [
            'hotel' => $hotel,
            'content' => $content,
            'plan' => 'premium',
            'currentLocale' => $locale,
            'defaultLocale' => $hotel->idioma_default ?? 'es',
            'availableLocales' => $this->availableLocalesForHotel($hotel, 'premium'),
            'reserve' => $reserve,
            'bookingUrl' => $reserve['url'],
        ]);
    }

    private function renderLaCasa(Hotel $hotel, string $locale)
    {
        $content = $hotel->content('premium', $locale)
            ?? $hotel->content('premium', $hotel->idioma_default ?? 'es')
            ?? $hotel->content('premium', 'en');

        if (! $content || ! $content->publicado || ! view()->exists('public.premium.la-casa')) {
            return $this->placeholderResponse($hotel, 'premium');
        }

        $rooms = $hotel->rooms()->where('publicado', true)->orderBy('orden')->with('translations')->get();
        $reserve = $hotel->reservationData($locale, $content, 'premium');

        return view('public.premium.la-casa', [
            'hotel' => $hotel,
            'content' => $content,
            'plan' => 'premium',
            'currentLocale' => $locale,
            'defaultLocale' => $hotel->idioma_default ?? 'es',
            'availableLocales' => $this->availableLocalesForHotel($hotel, 'premium'),
            'reserve' => $reserve,
            'bookingUrl' => $reserve['url'] ?? null,
            'rooms' => $rooms,
        ]);
    }

    private function renderRestauracion(Hotel $hotel, string $locale)
    {
        // La página solo existe si el hotel ha activado la restauración.
        if (($hotel->restauracion_type ?? 'none') === 'none') {
            abort(404);
        }

        $content = $hotel->content('premium', $locale)
            ?? $hotel->content('premium', $hotel->idioma_default ?? 'es')
            ?? $hotel->content('premium', 'en');

        if (! $content || ! $content->publicado || ! view()->exists('public.premium.restauracion')) {
            return $this->placeholderResponse($hotel, 'premium');
        }

        $reserve = $hotel->reservationData($locale, $content, 'premium');

        return view('public.premium.restauracion', [
            'hotel' => $hotel,
            'content' => $content,
            'plan' => 'premium',
            'currentLocale' => $locale,
            'defaultLocale' => $hotel->idioma_default ?? 'es',
            'availableLocales' => $this->availableLocalesForHotel($hotel, 'premium'),
            'reserve' => $reserve,
            'bookingUrl' => $reserve['url'] ?? null,
        ]);
    }

    /**
     * Valida el formulario, descarta bots (honeypot) y envía el email al hotel.
     * Remitente = SMTP de Roomlyz; Responder-a = visitante; Para = email del hotel.
     */
    private function handleContactSubmit(Request $request, Hotel $hotel, string $locale)
    {
        // Honeypot: si el campo oculto viene relleno, es un bot → fingimos éxito.
        if (filled($request->input('website'))) {
            return redirect(TenantUrl::contact($hotel, $locale))->with('contact_sent', true);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:4000'],
            'privacy' => ['accepted'],
        ], [], [
            'name' => 'nombre',
            'email' => 'email',
            'subject' => 'asunto',
            'message' => 'mensaje',
            'privacy' => 'política de privacidad',
        ]);

        if ($hotel->email_contacto) {
            try {
                Mail::to($hotel->email_contacto)->send(new ContactFormMail($hotel, [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'subject' => $data['subject'],
                    'message' => $data['message'],
                ], $locale));
            } catch (\Throwable $e) {
                report($e);
                return back()->withInput()->with('contact_error', true);
            }
        }

        return redirect(TenantUrl::contact($hotel, $locale))->with('contact_sent', true);
    }

    /**
     * Resuelve el botón de reserva (Booking u otra plataforma) para el hotel/contenido.
     */
    private function resolveReserve(Hotel $hotel, HotelContent $content): array
    {
        $reserve = BookingUrl::resolve($hotel);
        if (! $reserve['url'] && $content->booking_url) {
            $reserve = [
                'url' => BookingUrl::withAid($content->booking_url, $hotel),
                'text' => $hotel->reservation_button_text ?: 'Reservar en Booking',
                'platform' => 'booking',
            ];
        }
        if (! empty($content->reservation_button_text)) {
            $reserve['text'] = $content->reservation_button_text;
        }
        return $reserve;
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
