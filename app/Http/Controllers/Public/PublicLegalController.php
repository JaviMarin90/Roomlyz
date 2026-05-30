<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Support\TenantUrl;
use Illuminate\Http\Request;

/**
 * Páginas legales públicas del tenant:
 *   /aviso-legal/ · /privacidad/ · /cookies/  (en idioma default del hotel)
 *   /{locale}/aviso-legal/ · etc. (otros idiomas habilitados)
 *
 * El texto vive en lang/{locale}/legal.php con la misma estructura para los 7
 * idiomas. Los datos del hotel (nombre, dominio, NIF, dirección, email) se
 * sustituyen como placeholders ":hotel", ":domain", ":vat", ":address", ":email".
 *
 * El RESPONSABLE es el propio hotel; Roomlyz solo figura como desarrollador.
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

        $enabled = is_array($hotel->languages_enabled) && ! empty($hotel->languages_enabled)
            ? $hotel->languages_enabled
            : [$hotel->idioma_default ?? 'es'];
        abort_unless(in_array($locale, $enabled, true), 404);

        app()->setLocale($locale);
        return $this->render($request, $doc, $locale);
    }

    private function render(Request $request, string $doc, string $locale)
    {
        abort_unless(array_key_exists($doc, self::DOCS), 404);
        $key = self::DOCS[$doc]; // aviso_legal | privacy | cookies

        /** @var Hotel $hotel */
        $hotel = $request->attributes->get('hotel');

        // Plan efectivo (decide qué CSS/header/footer usar)
        $plan = $hotel->plan_activo === 'basic' ? 'basic' : 'premium';

        // Datos del hotel para sustituir en los textos
        $placeholders = $this->resolvePlaceholders($hotel, $locale);

        // Trae los textos del idioma y sustituye placeholders en intro + sections
        $T = (array) trans('legal', [], $locale);
        $docTexts = $T[$key] ?? [];

        $intro = $this->replacePlaceholders($docTexts['intro'] ?? '', $placeholders);
        $sections = [];
        foreach (($docTexts['sections'] ?? []) as $s) {
            $sections[] = [
                'h' => $this->replacePlaceholders((string) ($s['h'] ?? ''), $placeholders),
                'body' => $this->replacePlaceholders((string) ($s['body'] ?? ''), $placeholders),
            ];
        }

        // Idiomas disponibles del hotel (para el selector)
        $availableLocales = $this->availableLocales($hotel);

        return view('public.legal.show', [
            'hotel' => $hotel,
            'plan' => $plan,
            'doc' => $doc,
            'docKey' => $key,
            'currentLocale' => $locale,
            'defaultLocale' => $hotel->idioma_default ?? 'es',
            'availableLocales' => $availableLocales,
            'h1' => $this->replacePlaceholders((string) ($docTexts['h1'] ?? ''), $placeholders),
            'intro' => $intro,
            'sections' => $sections,
            'lastUpdated' => trans('legal.last_updated', ['date' => $this->lastUpdated()], $locale),
            'backLabel' => trans('legal.back_to_home', [], $locale),
            'idxAviso' => trans('legal.index_aviso', [], $locale),
            'idxPrivacy' => trans('legal.index_privacy', [], $locale),
            'idxCookies' => trans('legal.index_cookies', [], $locale),
        ]);
    }

    /**
     * Sustituye los placeholders :hotel, :domain, :email, :vat, :address por los
     * datos del hotel. Si no hay dato, "[información no disponible]".
     */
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
        // Última fecha en la que actualizamos las plantillas legales.
        // Cambiar manualmente cuando se modifiquen los textos legales.
        return '30/05/2026';
    }

    private function availableLocales(Hotel $hotel): array
    {
        $enabled = is_array($hotel->languages_enabled) && ! empty($hotel->languages_enabled)
            ? $hotel->languages_enabled
            : [$hotel->idioma_default ?? 'es'];
        $configured = array_keys(config('roomlyz.locales', []));
        return array_values(array_intersect($configured, $enabled));
    }
}
