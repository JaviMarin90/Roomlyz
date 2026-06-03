<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteConfig;
use App\Models\SiteContent;
use App\Services\AuditService;
use App\Services\OpenAiService;
use App\Services\StripePricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Editor de la landing publica roomlyz.com (seccion admin "Web Roomlyz.com").
 *
 * Una sola pagina con pestanas. Cada pestana guarda por AJAX (texto + config).
 * Las imagenes se suben/borran por AJAX aparte. La pestana "Textos" concentra
 * todas las cadenas traducibles y permite traducirlas a los 7 idiomas con IA.
 */
class SiteController extends Controller
{
    /** Carpeta publica donde se guardan las imagenes de la landing. */
    private const UPLOAD_DIR = 'uploads/site';

    /** Claves traducidas por peticion (bloque pequeno para no agotar el timeout). */
    private const TRANSLATE_CHUNK = 25;

    public function __construct(
        private OpenAiService $openai,
        private StripePricingService $pricing,
    ) {
    }

    public function edit(Request $request)
    {
        $locales = config('roomlyz.locales');
        $master = SiteContent::MASTER;
        $targetLocales = array_values(array_filter(array_keys($locales), fn ($l) => $l !== $master));

        // Textos efectivos por idioma (defaults + master + propio) para precargar.
        $localeTexts = [];
        foreach (array_keys($locales) as $loc) {
            $localeTexts[$loc] = SiteContent::effective($loc);
        }

        // Precio del plan único desde Stripe (solo lectura, para la pestaña Precios).
        $planPricing = [
            'premium' => [
                'monthly' => $this->pricing->amount('premium', 'monthly') ?? 29,
                'yearly' => $this->pricing->amount('premium', 'yearly') ?? 290,
                'monthly_equivalent' => $this->pricing->monthlyEquivalent('premium') ?? 24.17,
            ],
        ];

        return view('admin.site.edit', [
            'title' => 'Web Roomlyz.com',
            'currentRoute' => 'site',
            'config' => SiteConfig::effective(),
            'texts' => $localeTexts[$master],     // master ES para las pestanas de seccion
            'localeTexts' => $localeTexts,        // todos los idiomas para la pestana Textos
            'locales' => $locales,
            'targetLocales' => $targetLocales,
            'master' => $master,
            'aiAvailable' => $this->openai->isConfigured(),
            'planPricing' => $planPricing,
        ]);
    }

    /**
     * Guarda una pestana por AJAX. Acepta:
     *   text[clave]   → cadenas traducibles (se guardan en el master ES)
     *   config[clave] → ajustes no traducibles (color, tamano, url, codigo...)
     * Solo se aceptan claves conocidas (whitelist por defaults) para no meter basura.
     */
    public function save(Request $request)
    {
        $textInput = (array) $request->input('text', []);
        $configInput = (array) $request->input('config', []);

        $validTextKeys = array_keys((array) config('site-defaults.texts.'.SiteContent::MASTER, []));
        $validConfigKeys = array_keys((array) config('site-defaults.config', []));

        // Idioma destino de los textos: master ES por defecto; un idioma valido
        // si la pestana "Textos" guarda una traduccion concreta.
        $textLocale = SiteContent::MASTER;
        $reqLocale = $request->input('locale');
        if ($reqLocale && in_array($reqLocale, array_keys(config('roomlyz.locales')), true)) {
            $textLocale = $reqLocale;
        }

        // Textos
        $texts = [];
        foreach ($textInput as $key => $value) {
            if (in_array($key, $validTextKeys, true)) {
                $texts[$key] = is_string($value) ? mb_substr($value, 0, 8000) : $value;
            }
        }
        if ($texts) {
            SiteContent::saveLocale($textLocale, $texts);
        }

        // Config no traducible (no imagenes; eso va por uploadImage).
        // Se castea segun el tipo del valor por defecto (bool/int/string).
        $defaults = (array) config('site-defaults.config', []);
        $config = [];
        foreach ($configInput as $key => $value) {
            if (! in_array($key, $validConfigKeys, true) || is_array($value)) {
                continue;
            }
            $default = $defaults[$key] ?? null;
            if (is_bool($default)) {
                $config[$key] = filter_var($value, FILTER_VALIDATE_BOOLEAN);
            } elseif (is_int($default)) {
                $config[$key] = (int) $value;
            } else {
                $max = in_array($key, ['head_code', 'body_code'], true) ? 50000 : 2000;
                $config[$key] = mb_substr((string) $value, 0, $max);
            }
        }
        if ($config) {
            SiteConfig::setMany($config);
        }

        AuditService::log('site.save', null, datosNuevos: ['tab' => $request->input('tab')]);

        return response()->json(['ok' => true]);
    }

    /**
     * Sube una imagen y la asocia a una clave de config.
     * Si la clave por defecto es un array (ej: hero.trust_logos), se anade a la lista.
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'key' => ['required', 'string', 'max:60'],
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg,ico,avif', 'max:5120'],
        ]);

        $key = $request->input('key');
        $defaults = (array) config('site-defaults.config', []);
        if (! array_key_exists($key, $defaults)) {
            return response()->json(['error' => 'Clave no valida'], 422);
        }

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $ext = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'svg', 'ico', 'avif'], true) ? $ext : 'png';
        $filename = Str::random(24).'.'.$ext;

        $dir = public_path(self::UPLOAD_DIR);
        File::ensureDirectoryExists($dir);
        $file->move($dir, $filename);
        $url = '/'.self::UPLOAD_DIR.'/'.$filename;

        // Array (lista de imagenes) vs escalar
        if (is_array($defaults[$key])) {
            $current = (array) SiteConfig::get($key, []);
            $current[] = $url;
            SiteConfig::setMany([$key => array_values($current)]);
            $value = array_values($current);
        } else {
            SiteConfig::setMany([$key => $url]);
            $value = $url;
        }

        AuditService::log('site.image.upload', null, datosNuevos: ['key' => $key]);

        return response()->json(['ok' => true, 'url' => $url, 'value' => $value]);
    }

    /**
     * Borra una imagen de una clave de config.
     * Para arrays se borra solo el valor indicado; para escalares se pone a null.
     */
    public function deleteImage(Request $request)
    {
        $request->validate([
            'key' => ['required', 'string', 'max:60'],
            'value' => ['nullable', 'string', 'max:300'],
        ]);

        $key = $request->input('key');
        $defaults = (array) config('site-defaults.config', []);
        if (! array_key_exists($key, $defaults)) {
            return response()->json(['error' => 'Clave no valida'], 422);
        }

        $target = $request->input('value');

        if (is_array($defaults[$key])) {
            $current = (array) SiteConfig::get($key, []);
            $current = array_values(array_filter($current, fn ($v) => $v !== $target));
            SiteConfig::setMany([$key => $current]);
            $this->deletePhysical($target);
            $value = $current;
        } else {
            $current = SiteConfig::get($key);
            SiteConfig::setMany([$key => null]);
            $this->deletePhysical(is_string($current) ? $current : null);
            $value = null;
        }

        return response()->json(['ok' => true, 'value' => $value]);
    }

    /**
     * Traduce un BLOQUE de los textos del master (ES) a un idioma destino y lo
     * guarda (regenera/sobrescribe). El JS llama por bloques (offset) hasta done.
     * Asi cada peticion es corta (una sola llamada a OpenAI) y no agota el timeout.
     */
    public function translate(Request $request)
    {
        $request->validate([
            'locale' => ['required', 'string', 'in:'.implode(',', array_keys(config('roomlyz.locales')))],
            'offset' => ['nullable', 'integer', 'min:0'],
            'keys' => ['nullable', 'array'],
            'keys.*' => ['string', 'max:80'],
        ]);

        $target = $request->input('locale');
        if ($target === SiteContent::MASTER) {
            return response()->json(['error' => 'El idioma master no se traduce.'], 422);
        }

        if (! $this->openai->isConfigured()) {
            return response()->json(['error' => 'OpenAI no esta configurado (OPENAI_API_KEY).'], 503);
        }

        @set_time_limit(120);

        // Fuente: textos efectivos del master (defaults + lo guardado en ES).
        // Se excluyen las características de planes (fijas) y las claves con master
        // vacío (no hay nada que traducir).
        $source = SiteContent::effective(SiteContent::MASTER);
        // Se excluyen: claves vacías, características fijas del plan y los restos del
        // modelo de dos planes (basic.*, nombre/lema y "más popular"), ya sin uso.
        $source = array_filter(
            $source,
            fn ($v, $k) => $v !== ''
                && ! str_starts_with($k, 'pricing.basic.')
                && ! preg_match('/^pricing\.premium\.(feat\d+|name|tagline)$/', $k)
                && $k !== 'pricing.popular',
            ARRAY_FILTER_USE_BOTH
        );

        // Modo incremental: si el cliente envía la lista de claves vacías en el
        // idioma destino, solo se traducen esas. Las que ya tienen texto (traducidas
        // o ajustadas a mano) se quedan como están.
        $requestedKeys = $request->input('keys');
        if (is_array($requestedKeys) && $requestedKeys) {
            $source = array_intersect_key($source, array_flip($requestedKeys));
        }

        $keys = array_keys($source);
        $total = count($keys);
        $offset = (int) $request->input('offset', 0);

        $sliceKeys = array_slice($keys, $offset, self::TRANSLATE_CHUNK);
        if (empty($sliceKeys)) {
            return response()->json(['ok' => true, 'done' => true, 'next' => $offset, 'total' => $total, 'texts' => []]);
        }

        $subSource = array_intersect_key($source, array_flip($sliceKeys));

        try {
            // Una sola llamada para este bloque; si falla, lanza para que el JS reintente.
            $translated = $this->openai->translateBundle($subSource, SiteContent::MASTER, $target, 1000, throwOnError: true);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

        // Guarda (mezcla) este bloque en el idioma destino.
        SiteContent::saveLocale($target, $translated);

        $next = $offset + self::TRANSLATE_CHUNK;
        $done = $next >= $total;
        if ($done) {
            AuditService::log('site.translate', null, datosNuevos: ['locale' => $target, 'total' => $total]);
        }

        return response()->json([
            'ok' => true,
            'done' => $done,
            'next' => $next,
            'total' => $total,
            'progress' => min($next, $total),
            'texts' => $translated,
        ]);
    }

    private function deletePhysical(?string $url): void
    {
        if (! $url || ! str_starts_with($url, '/'.self::UPLOAD_DIR.'/')) {
            return;
        }
        $path = public_path(ltrim($url, '/'));
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
