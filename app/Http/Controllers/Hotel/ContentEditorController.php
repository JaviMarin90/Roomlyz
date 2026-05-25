<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\HotelContent;
use App\Services\DraftService;
use App\Services\OpenAiService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Editor de contenido para el propietario del hotel (panel.roomlyz.com).
 *
 * A diferencia del admin: NO modifica directamente la BD.
 * Crea ContentDraft con status=pending. Javier los aprueba desde su admin.
 *
 * Reutiliza la misma vista que el admin (admin.hotels.editor.show) pero
 * con un flag $clientMode=true para mostrar el mensaje correcto.
 */
class ContentEditorController extends Controller
{
    public function __construct(
        private DraftService $drafts,
        private OpenAiService $openai,
    ) {
    }

    public function show(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;

        $enabled = is_array($hotel->languages_enabled) && ! empty($hotel->languages_enabled)
            ? $hotel->languages_enabled
            : [$hotel->idioma_default ?? 'es'];

        $contents = HotelContent::where('hotel_id', $hotel->id)
            ->where('plan', 'premium')
            ->whereIn('idioma', $enabled)
            ->get()
            ->keyBy('idioma');

        $byLocale = [];
        foreach ($enabled as $loc) {
            $byLocale[$loc] = $contents->get($loc) ?? new HotelContent([
                'hotel_id' => $hotel->id, 'plan' => 'premium', 'idioma' => $loc,
            ]);
        }

        // Cuántos drafts pendientes tiene este propietario
        $pendingCount = \App\Models\ContentDraft::where('hotel_id', $hotel->id)
            ->where('status', 'pending')
            ->count();

        return view('hotel.editor.show', [
            'hotel' => $hotel,
            'enabled' => $enabled,
            'byLocale' => $byLocale,
            'defaultLocale' => $hotel->idioma_default ?? 'es',
            'aiAvailable' => $this->openai->isConfigured(),
            'allLocales' => array_keys(config('roomlyz.locales')),
            'pendingCount' => $pendingCount,
        ]);
    }

    public function generateFromBrief(Request $request)
    {
        $data = $request->validate([
            'brief' => ['required', 'string', 'min:10', 'max:1000'],
            'locale' => ['required', Rule::in(array_keys(config('roomlyz.locales')))],
        ]);

        if (! $this->openai->isConfigured()) {
            return response()->json(['error' => 'OpenAI no configurado'], 503);
        }

        $localeName = ['es'=>'español','it'=>'italiano','fr'=>'francés','de'=>'alemán','en'=>'inglés','nl'=>'neerlandés','pt'=>'portugués'][$data['locale']] ?? 'español';

        $system = "Eres un copywriter de alojamientos turísticos. Genera JSON con campos: hero_titulo (H1 SEO, máx 65 chars), hero_subtitulo (1 frase 80-140 chars), descripcion (HTML 3-5 párrafos con algunas <strong>, sin plagio), meta_title (50-60 chars), meta_description (140-160 chars). Todo en {$localeName}. No inventes datos numéricos. Devuelve JSON limpio.";

        try {
            $apiKey = (string) config('services.openai.key');
            $model = (string) config('services.openai.model', 'gpt-4o-mini');
            $response = \Illuminate\Support\Facades\Http::withToken($apiKey)->timeout(60)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [
                        ['role' => 'system', 'content' => $system],
                        ['role' => 'user', 'content' => 'BRIEF: '.$data['brief']],
                    ],
                    'temperature' => 0.7,
                    'response_format' => ['type' => 'json_object'],
                ]);
            if (! $response->successful()) {
                return response()->json(['error' => 'OpenAI '.$response->status()], 500);
            }
            $content = (string) ($response->json('choices.0.message.content') ?? '{}');
            $fields = json_decode($content, true) ?: [];
            return response()->json(['fields' => $fields]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function translateAll(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;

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

    public function save(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;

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

        $drafts = 0;
        foreach ($enabled as $loc) {
            $payload = $data['t'][$loc] ?? [];
            if (empty($payload['hero_titulo']) && empty($payload['descripcion'])) continue;

            $draft = $this->drafts->proposeHotelContent(
                $hotel, 'premium', $loc,
                [
                    'hero_titulo' => $payload['hero_titulo'] ?? '',
                    'hero_subtitulo' => $payload['hero_subtitulo'] ?? null,
                    'descripcion' => $payload['descripcion'] ?? null,
                    'meta_title' => $payload['meta_title'] ?? null,
                    'meta_description' => $payload['meta_description'] ?? null,
                ],
                $user
            );
            if ($draft) $drafts++;
        }

        $msg = $drafts > 0
            ? "Hemos recibido tus cambios ({$drafts} idioma".($drafts > 1 ? 's' : '')."). Los revisaremos antes de publicarlos — normalmente en menos de 24h."
            : "No detectamos cambios respecto a la versión actual.";

        return redirect()->route('hotel.editor.show')->with('flash_success', $msg);
    }
}
