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
     * Cascada: idioma -> master(es) -> default de config/site-defaults.php.
     */
    public static function text(string $key, ?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();

        $localeData = self::dataFor($locale);
        if (isset($localeData[$key]) && $localeData[$key] !== '') {
            return (string) $localeData[$key];
        }

        if ($locale !== self::MASTER) {
            $masterData = self::dataFor(self::MASTER);
            if (isset($masterData[$key]) && $masterData[$key] !== '') {
                return (string) $masterData[$key];
            }
        }

        $defaults = (array) config('site-defaults.texts', []);

        return (string) ($defaults[$key] ?? '');
    }

    /**
     * Mapa COMPLETO de textos efectivos para un idioma (defaults + master + idioma).
     * Lo usa el editor (Textos) y la traduccion como fuente.
     */
    public static function effective(string $locale): array
    {
        $defaults = (array) config('site-defaults.texts', []);
        $master = self::dataFor(self::MASTER);
        $own = self::dataFor($locale);

        // Para el master, defaults + master. Para otros, defaults + master + propio.
        $base = $locale === self::MASTER
            ? array_merge($defaults, $master)
            : array_merge($defaults, $master, $own);

        return $base;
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
