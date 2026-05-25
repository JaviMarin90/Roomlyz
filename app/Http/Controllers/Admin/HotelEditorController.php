<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelContent;
use App\Services\AuditService;
use App\Services\OpenAiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Editor unificado de contenido del hotel.
 *
 * Una sola página que reemplaza "Contenidos" + (parcialmente) los tabs separados:
 *   - Pestañas por idioma con bandera
 *   - 5 campos por idioma: hero_titulo, hero_subtitulo, descripcion (HTML Quill),
 *     meta_title, meta_description
 *   - Card "Breve descripción → IA genera título + subtítulo + descripción + metas"
 *   - Botón "Traducir a TODOS los idiomas con IA" (AJAX)
 *   - Guardar todos los idiomas en un solo submit
 *
 * Solo se edita el plan PREMIUM; el plan BASIC hereda los mismos campos
 * y limita la galería a las primeras 5 fotos automáticamente al renderizar.
 */
class HotelEditorController extends Controller
{
    public function __construct(private OpenAiService $openai)
    {
    }

    public function show(Hotel $hotel)
    {
        $enabled = is_array($hotel->languages_enabled) && ! empty($hotel->languages_enabled)
            ? $hotel->languages_enabled
            : [$hotel->idioma_default ?? 'es'];

        // Cargar contents existentes para el plan premium
        $contents = HotelContent::where('hotel_id', $hotel->id)
            ->where('plan', 'premium')
            ->whereIn('idioma', $enabled)
            ->get()
            ->keyBy('idioma');

        // Asegurar entry vacía para cada idioma habilitado
        $byLocale = [];
        foreach ($enabled as $loc) {
            $byLocale[$loc] = $contents->get($loc) ?? new HotelContent([
                'hotel_id' => $hotel->id, 'plan' => 'premium', 'idioma' => $loc,
            ]);
        }

        return view('admin.hotels.editor.show', [
            'hotel' => $hotel,
            'enabled' => $enabled,
            'byLocale' => $byLocale,
            'defaultLocale' => $hotel->idioma_default ?? 'es',
            'aiAvailable' => $this->openai->isConfigured(),
            'allLocales' => array_keys(config('roomlyz.locales')),
        ]);
    }

    public function save(Request $request, Hotel $hotel)
    {
        $enabled = is_array($hotel->languages_enabled) && ! empty($hotel->languages_enabled)
            ? $hotel->languages_enabled
            : [$hotel->idioma_default ?? 'es'];

        $rules = [];
        foreach ($enabled as $loc) {
            $rules["t.$loc.hero_titulo"] = ['nullable', 'string', 'max:200'];
            $rules["t.$loc.hero_subtitulo"] = ['nullable', 'string', 'max:300'];
            $rules["t.$loc.descripcion"] = ['nullable', 'string', 'max:20000'];
            $rules["t.$loc.meta_title"] = ['nullable', 'string', 'max:70'];
            $rules["t.$loc.meta_description"] = ['nullable', 'string', 'max:320'];
        }
        $data = $request->validate($rules);

        DB::transaction(function () use ($hotel, $enabled, $data) {
            foreach ($enabled as $loc) {
                $payload = $data['t'][$loc] ?? [];
                // Solo guardamos si hay al menos título o descripción
                if (empty($payload['hero_titulo']) && empty($payload['descripcion'])) {
                    continue;
                }
                HotelContent::updateOrCreate(
                    ['hotel_id' => $hotel->id, 'plan' => 'premium', 'idioma' => $loc],
                    [
                        'hero_titulo' => $payload['hero_titulo'] ?? '',
                        'hero_subtitulo' => $payload['hero_subtitulo'] ?? null,
                        'descripcion' => $payload['descripcion'] ?? null,
                        'meta_title' => $payload['meta_title'] ?? null,
                        'meta_description' => $payload['meta_description'] ?? null,
                        'publicado' => true,
                    ]
                );
            }

            // Heredar Premium → Basic (mismos textos + galería limitada a 5)
            $this->inheritToBasic($hotel, $enabled);

            AuditService::log('hotel.editor.save', $hotel->id);
        });

        return redirect()->route('admin.hotels.editor.show', $hotel)
            ->with('flash_success', 'Contenido guardado en '.count($enabled).' idiomas. La versión Basic se ha sincronizado automáticamente.');
    }

    /**
     * Endpoint AJAX: genera título + descripción + metas a partir de una breve descripción.
     */
    public function generateFromBrief(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'brief' => ['required', 'string', 'min:10', 'max:1000'],
            'locale' => ['required', Rule::in(array_keys(config('roomlyz.locales')))],
        ]);

        if (! $this->openai->isConfigured()) {
            return response()->json(['error' => 'OpenAI no configurado'], 503);
        }

        $localeName = ['es'=>'español','it'=>'italiano','fr'=>'francés','de'=>'alemán','en'=>'inglés','nl'=>'neerlandés','pt'=>'portugués'][$data['locale']] ?? 'español';

        $system = <<<SYS
Eres un copywriter experto en webs de alojamientos turísticos y SEO.

Recibes una BREVE descripción del alojamiento. Generas en {$localeName} estos campos en formato JSON:

{
  "hero_titulo": "Título H1 enfocado a SEO, descriptivo, máximo 65 caracteres, sin clichés",
  "hero_subtitulo": "Subtítulo evocador 1 frase, 80-140 caracteres",
  "descripcion": "Descripción HTML 3-5 párrafos detallados <p>...</p> con algunas <strong> en lo importante. Que NO sea contenido duplicado, original y bonito, describiendo bien el alojamiento, capacidad, ubicación, servicios.",
  "meta_title": "SEO title óptimo, 50-60 caracteres, con keyword principal",
  "meta_description": "SEO description, 140-160 caracteres, llamativa, con CTA implícito"
}

Reglas estrictas:
- JAMÁS inventes datos numéricos que no estén en la brief.
- Tono cálido, profesional, evocador. Sin clichés genéricos ("descubre", "déjate llevar").
- Idioma SIEMPRE {$localeName}.
- Devuelve JSON limpio, sin markdown ni ```.
SYS;

        try {
            $response = $this->openai->extractStructured(
                'BRIEF DEL ALOJAMIENTO:'."\n\n".$data['brief']."\n\nGenera el JSON ahora.",
                ['hero_titulo', 'hero_subtitulo', 'descripcion', 'meta_title', 'meta_description'],
            );

            // Forzamos system prompt llamando directamente
            // El extractStructured ya usa system. Aquí usamos un wrapper extra.
            $response = $this->callOpenAiCustomSystem($system, 'BRIEF:'.$data['brief']);

            return response()->json(['fields' => $response]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Endpoint AJAX: traduce los campos del idioma source a TODOS los demás habilitados.
     */
    public function translateAll(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'source_locale' => ['required', Rule::in(array_keys(config('roomlyz.locales')))],
            'fields' => ['required', 'array'],
            'fields.hero_titulo' => ['nullable', 'string', 'max:200'],
            'fields.hero_subtitulo' => ['nullable', 'string', 'max:300'],
            'fields.descripcion' => ['nullable', 'string', 'max:20000'],
            'fields.meta_title' => ['nullable', 'string', 'max:70'],
            'fields.meta_description' => ['nullable', 'string', 'max:320'],
        ]);

        if (! $this->openai->isConfigured()) {
            return response()->json(['error' => 'OpenAI no configurado'], 503);
        }

        $enabled = is_array($hotel->languages_enabled) && ! empty($hotel->languages_enabled)
            ? $hotel->languages_enabled
            : [$hotel->idioma_default ?? 'es'];

        $targets = array_values(array_filter($enabled, fn ($l) => $l !== $data['source_locale']));
        $out = [];

        try {
            foreach ($targets as $target) {
                $out[$target] = [];
                foreach (['hero_titulo','hero_subtitulo','descripcion','meta_title','meta_description'] as $field) {
                    $val = $data['fields'][$field] ?? '';
                    if (! $val) { $out[$target][$field] = ''; continue; }
                    $out[$target][$field] = $this->openai->translate($val, $data['source_locale'], $target);
                }
            }
            return response()->json(['translations' => $out]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /** Llamada custom a OpenAI con system prompt específico (para generateFromBrief) */
    private function callOpenAiCustomSystem(string $system, string $user): array
    {
        $apiKey = (string) config('services.openai.key');
        $model = (string) config('services.openai.model', 'gpt-4o-mini');

        $response = \Illuminate\Support\Facades\Http::withToken($apiKey)
            ->timeout(60)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => $user],
                ],
                'temperature' => 0.7,
                'response_format' => ['type' => 'json_object'],
            ]);

        if (! $response->successful()) {
            throw new \RuntimeException('OpenAI: '.$response->status());
        }
        $content = (string) ($response->json('choices.0.message.content') ?? '{}');
        $parsed = json_decode($content, true);
        return is_array($parsed) ? $parsed : [];
    }

    /**
     * Sincroniza Premium → Basic (mismos textos, galería limitada a 5 fotos).
     */
    private function inheritToBasic(Hotel $hotel, array $locales): void
    {
        foreach ($locales as $loc) {
            $premium = HotelContent::where(['hotel_id' => $hotel->id, 'plan' => 'premium', 'idioma' => $loc])->first();
            if (! $premium) continue;

            $gallery = is_array($premium->galeria_fotos) ? array_slice($premium->galeria_fotos, 0, 5) : [];

            HotelContent::updateOrCreate(
                ['hotel_id' => $hotel->id, 'plan' => 'basic', 'idioma' => $loc],
                [
                    'hero_titulo' => $premium->hero_titulo,
                    'hero_subtitulo' => $premium->hero_subtitulo,
                    'descripcion' => $premium->descripcion,
                    'meta_title' => $premium->meta_title,
                    'meta_description' => $premium->meta_description,
                    'galeria_fotos' => $gallery,
                    'color_primario' => $premium->color_primario,
                    'color_acento' => $premium->color_acento,
                    'direccion' => $premium->direccion,
                    'ciudad' => $premium->ciudad,
                    'codigo_postal' => $premium->codigo_postal,
                    'latitud' => $premium->latitud,
                    'longitud' => $premium->longitud,
                    'booking_url' => $premium->booking_url,
                    'publicado' => true,
                ]
            );
        }
    }
}
