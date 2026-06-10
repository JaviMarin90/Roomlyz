<?php

namespace App\Support;

use App\Models\Hotel;

/**
 * Genera las URLs del tenant según idioma + plan.
 *
 * Estructura:
 *   premium default:  https://dominio.com/
 *   premium otro:     https://dominio.com/{locale}/
 *   basic default:    https://dominio.com/basico
 *   basic otro:       https://dominio.com/{locale}/basico
 *
 * El idioma default del hotel NO lleva prefijo (mejor SEO, evita duplicados).
 */
class TenantUrl
{
    /** Slug de la página de contacto por idioma (single source of truth para rutas y enlaces). */
    public const CONTACT_SLUGS = [
        'es' => 'contacto',
        'en' => 'contact',
        'it' => 'contatti',
        'fr' => 'contact',
        'de' => 'kontakt',
        'nl' => 'contact',
        'pt' => 'contacto',
    ];

    /** Slug de la página de habitaciones por idioma. */
    public const ROOMS_SLUGS = [
        'es' => 'habitaciones',
        'en' => 'rooms',
        'it' => 'camere',
        'fr' => 'chambres',
        'de' => 'zimmer',
        'nl' => 'kamers',
        'pt' => 'quartos',
    ];

    /** Slug de la página "El alojamiento" por idioma (genérico para cualquier tipo). */
    public const LA_CASA_SLUGS = [
        'es' => 'alojamiento',
        'en' => 'the-property',
        'it' => 'la-struttura',
        'fr' => 'l-hebergement',
        'de' => 'die-unterkunft',
        'nl' => 'de-accommodatie',
        'pt' => 'o-alojamento',
    ];

    /** Slugs antiguos de esa página («la-casa»…): se redirigen 301 al nuevo. */
    public const LA_CASA_SLUGS_LEGACY = [
        'es' => 'la-casa',
        'en' => 'the-house',
        'it' => 'la-casa',
        'fr' => 'la-maison',
        'de' => 'das-haus',
        'nl' => 'het-huis',
        'pt' => 'a-casa',
    ];

    /** Slug de la página "Restauración" por idioma. */
    public const RESTAURACION_SLUGS = [
        'es' => 'restauracion',
        'en' => 'dining',
        'it' => 'ristorante',
        'fr' => 'restauration',
        'de' => 'gastronomie',
        'nl' => 'restaurant',
        'pt' => 'restauracao',
    ];

    /**
     * Anclas (#fragmentos) de las secciones, traducidas por idioma. No afectan al
     * SEO (Google ignora el fragmento) pero dan una URL coherente al navegar.
     * La clave interna es estable (en español); el valor cambia por idioma.
     */
    public const ANCHORS = [
        'inicio'       => ['es' => 'inicio', 'en' => 'home', 'it' => 'inizio', 'fr' => 'accueil', 'de' => 'start', 'nl' => 'start', 'pt' => 'inicio'],
        'la-casa'      => ['es' => 'la-casa', 'en' => 'the-house', 'it' => 'la-casa', 'fr' => 'la-maison', 'de' => 'das-haus', 'nl' => 'het-huis', 'pt' => 'a-casa'],
        'entorno'      => ['es' => 'entorno', 'en' => 'area', 'it' => 'dintorni', 'fr' => 'alentours', 'de' => 'umgebung', 'nl' => 'omgeving', 'pt' => 'arredores'],
        'reviews'      => ['es' => 'opiniones', 'en' => 'reviews', 'it' => 'recensioni', 'fr' => 'avis', 'de' => 'bewertungen', 'nl' => 'beoordelingen', 'pt' => 'avaliacoes'],
        'faq'          => ['es' => 'faq', 'en' => 'faq', 'it' => 'faq', 'fr' => 'faq', 'de' => 'faq', 'nl' => 'faq', 'pt' => 'faq'],
        'alojamiento'  => ['es' => 'alojamiento', 'en' => 'property', 'it' => 'struttura', 'fr' => 'logement', 'de' => 'unterkunft', 'nl' => 'accommodatie', 'pt' => 'alojamento'],
        'servicios'    => ['es' => 'servicios', 'en' => 'amenities', 'it' => 'servizi', 'fr' => 'services', 'de' => 'ausstattung', 'nl' => 'voorzieningen', 'pt' => 'servicos'],
        'habitaciones' => ['es' => 'habitaciones', 'en' => 'rooms', 'it' => 'camere', 'fr' => 'chambres', 'de' => 'zimmer', 'nl' => 'kamers', 'pt' => 'quartos'],
        'galeria'      => ['es' => 'galeria', 'en' => 'gallery', 'it' => 'galleria', 'fr' => 'galerie', 'de' => 'galerie', 'nl' => 'galerij', 'pt' => 'galeria'],
        'contacto'     => ['es' => 'contacto', 'en' => 'contact', 'it' => 'contatti', 'fr' => 'contact', 'de' => 'kontakt', 'nl' => 'contact', 'pt' => 'contacto'],
    ];

    public static function premium(Hotel $hotel, string $locale): string
    {
        $base = self::base($hotel);
        $default = $hotel->idioma_default ?? 'es';
        $prefix = self::previewPrefix();

        if ($locale === $default) {
            return $base.$prefix.'/';
        }
        return $base.$prefix.'/'.$locale.'/';
    }

    /**
     * Si estamos sirviendo la web Premium en modo "preview" (rutas /premium/*
     * para hoteles Basic — middleware PremiumPreview), devolvemos '/premium'
     * como prefijo. Asi todas las URLs internas (nav, lang switcher,
     * canonical, hreflang) cuelgan de /premium/ y se mantienen en preview.
     */
    private static function previewPrefix(): string
    {
        try {
            if (app()->bound('request') && request()->attributes->get('preview_premium')) {
                return '/premium';
            }
        } catch (\Throwable $e) {
            // En contextos sin request (CLI, sitemap admin) no aplica.
        }
        return '';
    }

    public static function basic(Hotel $hotel, string $locale): string
    {
        $base = self::base($hotel);
        $default = $hotel->idioma_default ?? 'es';

        if ($locale === $default) {
            return $base.'/basic/';
        }
        return $base.'/'.$locale.'/basic/';
    }

    /**
     * URL del plan actual en otro idioma (para el lang switcher).
     */
    public static function forPlanLocale(Hotel $hotel, string $plan, string $locale): string
    {
        return $plan === 'basic' ? self::basic($hotel, $locale) : self::premium($hotel, $locale);
    }

    /**
     * URL de una página legal (aviso-legal | privacidad | cookies) en el idioma dado.
     * Ahora cuelgan de la RAIZ (sin /legal/) — las antiguas /legal/{doc} hacen 301.
     */
    public static function legal(Hotel $hotel, string $locale, string $doc): string
    {
        $base = self::base($hotel);
        $default = $hotel->idioma_default ?? 'es';

        return $locale === $default
            ? $base.'/'.$doc.'/'
            : $base.'/'.$locale.'/'.$doc.'/';
    }

    /** Slug de contacto en el idioma dado (fallback inglés). */
    public static function contactSlug(string $locale): string
    {
        return self::CONTACT_SLUGS[$locale] ?? 'contact';
    }

    /**
     * URL de la página de contacto en el idioma dado.
     *   default:  https://dominio.com/contacto
     *   otro:     https://dominio.com/{locale}/contact
     */
    public static function contact(Hotel $hotel, string $locale): string
    {
        $base = self::base($hotel);
        $default = $hotel->idioma_default ?? 'es';
        $slug = self::contactSlug($locale);
        $prefix = self::previewPrefix();

        return $locale === $default
            ? $base.$prefix.'/'.$slug.'/'
            : $base.$prefix.'/'.$locale.'/'.$slug.'/';
    }

    /** Slug de habitaciones en el idioma dado (fallback inglés). */
    public static function roomsSlug(string $locale): string
    {
        return self::ROOMS_SLUGS[$locale] ?? 'rooms';
    }

    /**
     * URL de la página de habitaciones en el idioma dado.
     *   default:  https://dominio.com/habitaciones
     *   otro:     https://dominio.com/{locale}/rooms
     */
    public static function rooms(Hotel $hotel, string $locale): string
    {
        $base = self::base($hotel);
        $default = $hotel->idioma_default ?? 'es';
        $slug = self::roomsSlug($locale);

        return $locale === $default
            ? $base.'/'.$slug
            : $base.'/'.$locale.'/'.$slug;
    }

    /** Slug de "La casa" en el idioma dado (fallback inglés). */
    public static function laCasaSlug(string $locale): string
    {
        return self::LA_CASA_SLUGS[$locale] ?? 'the-house';
    }

    /**
     * URL de la página "La casa" en el idioma dado.
     *   default:  https://dominio.com/la-casa
     *   otro:     https://dominio.com/{locale}/the-house
     */
    public static function laCasa(Hotel $hotel, string $locale): string
    {
        $base = self::base($hotel);
        $default = $hotel->idioma_default ?? 'es';
        $slug = self::laCasaSlug($locale);
        $prefix = self::previewPrefix();

        return $locale === $default
            ? $base.$prefix.'/'.$slug.'/'
            : $base.$prefix.'/'.$locale.'/'.$slug.'/';
    }

    /** Slug de "Restauración" en el idioma dado (fallback inglés). */
    public static function restauracionSlug(string $locale): string
    {
        return self::RESTAURACION_SLUGS[$locale] ?? 'dining';
    }

    /** Ancla (#fragmento) de una sección en el idioma dado, SIN la almohadilla. */
    public static function anchor(string $key, string $locale): string
    {
        return self::ANCHORS[$key][$locale] ?? self::ANCHORS[$key]['es'] ?? $key;
    }

    /** URL de la página "Restauración" en el idioma dado (con barra final). */
    public static function restauracion(Hotel $hotel, string $locale): string
    {
        $base = self::base($hotel);
        $default = $hotel->idioma_default ?? 'es';
        $slug = self::restauracionSlug($locale);
        $prefix = self::previewPrefix();

        return $locale === $default
            ? $base.$prefix.'/'.$slug.'/'
            : $base.$prefix.'/'.$locale.'/'.$slug.'/';
    }

    /**
     * Base https://dominio (sin slash final).
     */
    public static function base(Hotel $hotel): string
    {
        $domain = $hotel->dominio_custom ?: $hotel->dominio_demo;
        return 'https://'.$domain;
    }
}
