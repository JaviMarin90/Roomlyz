<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Configuracion NO traducible de la landing roomlyz.com (logo, favicon, codigo
 * head/body, imagenes, colores, redes, contacto...). Fila unica (id=1).
 *
 * Las claves se guardan PLANAS dentro del JSON `data` (ej: 'hero.image',
 * 'subheader.color'). Lectura cacheada 5 min; se invalida al guardar.
 */
class SiteConfig extends Model
{
    protected $table = 'site_config';

    protected $fillable = ['data'];

    protected $casts = [
        'data' => 'array',
    ];

    public $timestamps = true;

    private const CACHE_KEY = 'site_config:data';

    /** Devuelve (o crea) la fila singleton. */
    public static function current(): self
    {
        return static::firstOrCreate(['id' => 1], ['data' => []]);
    }

    /** Mapa de configuracion guardada (cacheado). */
    public static function all_(): array
    {
        return Cache::remember(self::CACHE_KEY, 300, function () {
            return (array) (static::current()->data ?? []);
        });
    }

    /** Valor de una clave: guardado, si no, el default de config/site-defaults.php. */
    public static function get(string $key, $default = null)
    {
        $saved = self::all_();
        if (array_key_exists($key, $saved) && $saved[$key] !== null && $saved[$key] !== '') {
            return $saved[$key];
        }

        $defaults = (array) config('site-defaults.config', []);

        return $defaults[$key] ?? $default;
    }

    /** Mezcla un conjunto de claves planas en `data` y guarda. */
    public static function setMany(array $values): void
    {
        $row = static::current();
        $data = (array) ($row->data ?? []);

        foreach ($values as $key => $value) {
            $data[$key] = $value;
        }

        $row->data = $data;
        $row->save();

        Cache::forget(self::CACHE_KEY);
    }

    /** Valor efectivo (guardado + defaults) de TODAS las claves de config. */
    public static function effective(): array
    {
        return array_merge((array) config('site-defaults.config', []), self::all_());
    }
}
