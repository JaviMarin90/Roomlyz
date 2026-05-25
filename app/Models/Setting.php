<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Settings globales key-value para el SaaS.
 * Acceso: Setting::get('homepage.demo_hotel_name', 'Hotel Demo')
 * Escritura: Setting::set('homepage.demo_hotel_name', 'Acquazzurra')
 *
 * Cache: 5 min para evitar query por petición.
 */
class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public $timestamps = true;

    public static function get(string $key, $default = null)
    {
        return Cache::remember('setting:'.$key, 300, function () use ($key, $default) {
            $row = static::where('key', $key)->first();
            return $row?->value ?? $default;
        });
    }

    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('setting:'.$key);
    }

    public static function forget(string $key): void
    {
        static::where('key', $key)->delete();
        Cache::forget('setting:'.$key);
    }
}
