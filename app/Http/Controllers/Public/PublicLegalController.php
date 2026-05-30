<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelContent;
use App\Support\TenantUrl;
use Illuminate\Http\Request;

/**
 * Páginas legales públicas del tenant: /aviso-legal · /privacidad · /cookies
 *
 * Usan el MISMO header y footer que el resto de la web del hotel (premium
 * o basic según el plan contratado) — el cliente las debe percibir como
 * páginas más de su web, no como algo separado. El contenido legal vive
 * en lang/{locale}/legal.php y se sustituyen placeholders del hotel.
 */
class PublicLegalController extends Controller
{
    private const DOCS = [
        'aviso-legal' => 'aviso_legal',
        'privacidad'  => 'privacy',
        'cookies'     => 'cookies',
    ];

    public function show(Request $request, string $doc)
    {
        $hotel = $request->attributes->get('hotel');
        return $this->render($request, $doc, $hotel->idioma_default ?? 'es');
    }

    public function showLocale(Request $request, string $locale, string $doc)
    {
        $hotel = $request->attributes->get('hotel');

        // El idioma por defecto va sin prefijo: /{default}/aviso-legal → 301 a /aviso-legal
        if ($locale === ($hotel->idioma_default ?? 'es')) {
            abort_unless(array_key_exists($doc, self::DOCS), 404);
            return redirect(TenantUrl::legal($hotel, $locale, $doc), 301);
        }

        // El idioma debe estar disponible para este hotel:
        //   - Premium → los 7 configurados (incluye los que NO publica en su web,
        //     porque las legales son contenido nuestro y siempre estan traducidas)
        //   - Basic   → solo los idiomas que el hotel ha activado para su web
        $available = $this->availableLocales($hotel);
        abort_unless(in_array($locale, $available, true), 404);

        app()->setLocale($locale);
        return $this->render($request, $doc, $locale);
    }

    private function render(Request $request, string $doc, string $locale)
    {
        abort_unless(array_key_exists($doc, self::DOCS), 404);
        $key = self::DOCS[$doc];

        /** @var Hotel $hotel */
        $hotel = $request->attributes->get('hotel');
        $plan = $hotel->plan_activo === 'basic' ? 'basic' : 'premium';

        // Cargamos el HotelContent del plan + idioma (con fallback al default)
        // — el header/footer real lo necesita para colores, logo, hero, etc.
        $content = $hotel->content($plan, $locale)
            ?? $hotel->content($plan, $hotel->idioma_default ?? 'es')
            ?? $hotel->content('premium', $locale)
            ?? $hotel->content('premium', $hotel->idioma_default ?? 'es')
            ?? new HotelContent(['plan' => $plan, 'idioma' => $locale]);

        $reserve = $hotel->reservationData($locale, $content, $plan);
        $availableLocales = $this->availableLocales($hotel);

        // URLs de la propia pagina legal en los demas idiomas — para el lang switcher
        $localeUrls = [];
        foreach ($availableLocales as $loc) {
            $localeUrls[$loc] = TenantUrl::legal($hotel, $loc, $doc);
        }

        // Placeholders del contenido legal
        $placeholders = $this->resolvePlaceholders($hotel, $locale);
        $T = (array) trans('legal', [], $locale);
        $docTexts = $T[$key] ?? [];

        $h1 = $this->replacePlaceholders((string) ($docTexts['h1'] ?? ''), $placeholders);
        $intro = $this->replacePlaceholders((string) ($docTexts['intro'] ?? ''), $placeholders);
        $sections = [];
        foreach (($docTexts['sections'] ?? []) as $s) {
            $sections[] = [
                'h' => $this->replacePlaceholders((string) ($s['h'] ?? ''), $placeholders),
                'body' => $this->replacePlaceholders((string) ($s['body'] ?? ''), $placeholders),
            ];
        }

        return view('public.legal.show', [
            'hotel' => $hotel,
            'content' => $content,
            'plan' => $plan,
            'doc' => $doc,
            'docKey' => $key,
            'currentLocale' => $locale,
            'defaultLocale' => $hotel->idioma_default ?? 'es',
            'availableLocales' => $availableLocales,
            'reserve' => $reserve,
            'bookingUrl' => $reserve['url'] ?? null,
            'localeUrls' => $localeUrls,
            // URL canónica para meta tags y page metadata
            'pageUrl' => TenantUrl::legal($hotel, $locale, $doc),
            'pageTitle' => $h1.' · '.$hotel->nombre,
            'pageDescription' => mb_substr(strip_tags($intro), 0, 160),

            // Contenido legal renderizado
            'h1' => $h1,
            'intro' => $intro,
            'sections' => $sections,
            'lastUpdated' => trans('legal.last_updated', ['date' => $this->lastUpdated()], $locale),
            'backLabel' => trans('legal.back_to_home', [], $locale),
            'idxAviso' => trans('legal.index_aviso', [], $locale),
            'idxPrivacy' => trans('legal.index_privacy', [], $locale),
            'idxCookies' => trans('legal.index_cookies', [], $locale),
        ]);
    }

    private function resolvePlaceholders(Hotel $hotel, string $locale): array
    {
        $placeholder = match ($locale) {
            'en' => '[information not available]',
            'it' => '[informazione non disponibile]',
            'fr' => '[information non disponible]',
            'de' => '[Information nicht verfügbar]',
            'nl' => '[informatie niet beschikbaar]',
            'pt' => '[informação não disponível]',
            default => '[información no disponible]',
        };

        $domain = $hotel->dominio_custom ?: $hotel->dominio_demo;
        $name = $hotel->billing_name ?: $hotel->nombre;
        $vat = $hotel->billing_vat ?: $placeholder;
        $email = $hotel->email_contacto ?: $placeholder;
        $address = trim(implode(', ', array_filter([
            $hotel->billing_address,
            trim(($hotel->billing_postal_code ?? '').' '.($hotel->billing_city ?? '')),
            $hotel->billing_country ?: $hotel->pais,
        ])));
        $address = $address !== '' ? $address : $placeholder;

        return [
            ':hotel' => $name,
            ':domain' => $domain ?: $placeholder,
            ':email' => $email,
            ':vat' => $vat,
            ':address' => $address,
            ':country' => $hotel->billing_country ?: ($hotel->pais ?: $placeholder),
            ':year' => date('Y'),
            ':privacy_url' => TenantUrl::legal($hotel, $locale, 'privacidad'),
            ':cookies_url' => TenantUrl::legal($hotel, $locale, 'cookies'),
        ];
    }

    private function replacePlaceholders(string $text, array $map): string
    {
        return strtr($text, $map);
    }

    private function lastUpdated(): string
    {
        return '30/05/2026';
    }

    /**
     * Idiomas en los que se muestran las legales (selector + URLs):
     *   - Premium: los 7 idiomas configurados (Roomlyz traduce automaticamente
     *     toda la web premium, asi que ofrecemos las legales tambien en los 7).
     *   - Basic:   solo los idiomas que el hotel ha activado en su web (1 o 2).
     *     Las legales no son utiles en idiomas en los que el cliente ni siquiera
     *     ha publicado contenido.
     */
    private function availableLocales(Hotel $hotel): array
    {
        $configured = array_keys(config('roomlyz.locales', []));

        if (($hotel->plan_activo ?? 'none') === 'basic') {
            $enabled = is_array($hotel->languages_enabled) && ! empty($hotel->languages_enabled)
                ? $hotel->languages_enabled
                : [$hotel->idioma_default ?? 'es'];
            return array_values(array_intersect($configured, $enabled));
        }

        // premium o demo (none) → todos los configurados
        return $configured;
    }
}
