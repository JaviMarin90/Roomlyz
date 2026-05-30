<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelContent;
use App\Support\TenantUrl;
use Illuminate\Http\Request;

class PublicSeoController extends Controller
{
    /**
     * robots.txt dinamico para el tenant actual.
     * - Permite todo lo premium.
     * - Bloquea /basic (la basica es solo preview, no se indexa).
     * - Apunta al sitemap.xml propio del dominio.
     */
    public function robots(Request $request)
    {
        /** @var Hotel|null $hotel */
        $hotel = $request->attributes->get('hotel');
        if (! $hotel) {
            abort(404);
        }

        $base = TenantUrl::base($hotel);

        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /basic',
            'Disallow: /basic/',
            'Disallow: /premium',
            'Disallow: /premium/',
            '',
            'Sitemap: '.$base.'/sitemap.xml',
        ];

        return response(implode("\n", $lines), 200)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }

    /**
     * sitemap.xml dinamico con todas las URLs publicables del tenant.
     * Solo incluye URLs PREMIUM (las del plan basic estan noindex).
     * Cada <url> lleva sus <xhtml:link rel="alternate" hreflang="..."> para
     * que Google entienda las equivalencias multi-idioma.
     */
    public function sitemap(Request $request)
    {
        /** @var Hotel|null $hotel */
        $hotel = $request->attributes->get('hotel');
        if (! $hotel) {
            abort(404);
        }

        // Idiomas publicados con contenido premium.
        $locales = HotelContent::query()
            ->where('hotel_id', $hotel->id)
            ->where('plan', 'premium')
            ->where('publicado', true)
            ->pluck('idioma')
            ->all();

        if (empty($locales)) {
            $locales = [$hotel->idioma_default ?? 'es'];
        }

        $hasRestauracion = ($hotel->restauracion_type ?? 'none') !== 'none';
        $lastmod = now()->toAtomString();

        // Para cada "tipo de pagina" generamos N entradas (una por idioma).
        // Mantenemos las alternates por idioma para hreflang.
        $entries = [];
        foreach ($locales as $loc) {
            // Home
            $entries[] = $this->urlEntry(TenantUrl::premium($hotel, $loc), $lastmod, 'weekly', '1.0', $this->buildAlternates($hotel, $locales, 'home'));
            // La casa
            $entries[] = $this->urlEntry(TenantUrl::laCasa($hotel, $loc), $lastmod, 'monthly', '0.8', $this->buildAlternates($hotel, $locales, 'lacasa'));
            // Contacto
            $entries[] = $this->urlEntry(TenantUrl::contact($hotel, $loc), $lastmod, 'monthly', '0.6', $this->buildAlternates($hotel, $locales, 'contact'));
            if ($hasRestauracion) {
                $entries[] = $this->urlEntry(TenantUrl::restauracion($hotel, $loc), $lastmod, 'monthly', '0.7', $this->buildAlternates($hotel, $locales, 'restauracion'));
            }
            foreach (['aviso-legal', 'privacidad', 'cookies'] as $doc) {
                $entries[] = $this->urlEntry(TenantUrl::legal($hotel, $loc, $doc), $lastmod, 'yearly', '0.3', $this->buildAlternates($hotel, $locales, 'legal:'.$doc));
            }
        }

        return response()->view('public.seo.sitemap', [
            'entries' => $entries,
        ])->header('Content-Type', 'application/xml; charset=utf-8');
    }

    private function urlEntry(string $loc, string $lastmod, string $changefreq, string $priority, array $alternates): array
    {
        return compact('loc', 'lastmod', 'changefreq', 'priority', 'alternates');
    }

    private function buildAlternates(Hotel $hotel, array $locales, string $kind): array
    {
        $out = [];
        foreach ($locales as $l) {
            $out[$l] = match (true) {
                $kind === 'home' => TenantUrl::premium($hotel, $l),
                $kind === 'lacasa' => TenantUrl::laCasa($hotel, $l),
                $kind === 'contact' => TenantUrl::contact($hotel, $l),
                $kind === 'restauracion' => TenantUrl::restauracion($hotel, $l),
                str_starts_with($kind, 'legal:') => TenantUrl::legal($hotel, $l, substr($kind, 6)),
                default => TenantUrl::premium($hotel, $l),
            };
        }
        return $out;
    }
}
