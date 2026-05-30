<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Textos TRADUCIBLES de la landing roomlyz.com. Una fila por idioma.
 *
 * `data` es un mapa PLANO clave => texto (ej: 'hero.h1' => '...'). La fila 'es'
 * es el master. En publico, fallback en cascada: locale -> es -> default config.
 */
class SiteContent extends Model
{
    protected $table = 'site_contents';

    protected $fillable = ['locale', 'data', 'published'];

    protected $casts = [
        'data' => 'array',
        'published' => 'boolean',
    ];

    private const CACHE_PREFIX = 'site_content:';

    /** Idioma master del que se traduce al resto. */
    public const MASTER = 'es';

    /** Datos guardados de un idioma (cacheado). */
    public static function dataFor(string $locale): array
    {
        return Cache::remember(self::CACHE_PREFIX.$locale, 300, function () use ($locale) {
            $row = static::where('locale', $locale)->first();

            return (array) ($row?->data ?? []);
        });
    }

    /**
     * Texto efectivo de una clave en un idioma.
     * Cascada: guardado(idioma) -> default(idioma) -> guardado(es) -> default(es).
     * Los defaults estan organizados por idioma en config/site-defaults.php.
     */
    public static function text(string $key, ?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        $all = (array) config('site-defaults.texts', []);

        $own = self::dataFor($locale);
        if (isset($own[$key]) && $own[$key] !== '') {
            return (string) $own[$key];
        }

        if ($locale !== self::MASTER) {
            $localeDefaults = (array) ($all[$locale] ?? []);
            if (isset($localeDefaults[$key]) && $localeDefaults[$key] !== '') {
                return (string) $localeDefaults[$key];
            }
            $master = self::dataFor(self::MASTER);
            if (isset($master[$key]) && $master[$key] !== '') {
                return (string) $master[$key];
            }
        }

        $esDefaults = (array) ($all[self::MASTER] ?? []);

        return (string) ($esDefaults[$key] ?? '');
    }

    /**
     * Mapa COMPLETO de textos efectivos para un idioma.
     * Base: defaults(es) -> defaults(idioma) -> guardado(idioma).
     * Lo usa el editor (Textos) y la traduccion como fuente.
     */
    public static function effective(string $locale): array
    {
        $all = (array) config('site-defaults.texts', []);
        $es = (array) ($all[self::MASTER] ?? []);

        if ($locale === self::MASTER) {
            return array_merge($es, self::dataFor(self::MASTER));
        }

        $localeDefaults = (array) ($all[$locale] ?? []);

        return array_merge($es, $localeDefaults, self::dataFor($locale));
    }

    /** Mezcla claves en el idioma indicado y guarda. */
    public static function saveLocale(string $locale, array $values): void
    {
        $row = static::firstOrNew(['locale' => $locale]);
        $data = (array) ($row->data ?? []);

        foreach ($values as $key => $value) {
            $data[$key] = $value;
        }

        $row->data = $data;
        $row->published = true;
        $row->save();

        Cache::forget(self::CACHE_PREFIX.$locale);
    }

    public static function forgetCache(string $locale): void
    {
        Cache::forget(self::CACHE_PREFIX.$locale);
    }
}
