<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelMarketing;
use App\Services\AuditService;
use App\Services\OpenAiService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Seccion "Marketing" de cada hotel: embudo de outreach por pasos (saludo,
 * gancho...). Los textos y el estado de cada paso se guardan en hotel_marketing,
 * sin tocar los datos reales del hotel. Al marcar un paso como enviado/contestado
 * se actualiza el Outreach del hotel (estado + fecha de ultimo contacto).
 */
class HotelMarketingController extends Controller
{
    /** Pasos del embudo, en orden. Cada paso se desbloquea cuando el anterior está "contestado". */
    public const STEPS = ['saludo', 'gancho', 'presentacion'];

    /** Emojis que rotan en las plantillas base. */
    private const HOOK_EMOJIS = ['😊', '🥰', '😀', '😋', '☺️', '🤗', '😇'];
    private const MONKEY_EMOJIS = ['🙊', '🙈', '😜'];

    public function __construct(private OpenAiService $openai)
    {
    }

    public function show(Hotel $hotel)
    {
        $marketing = HotelMarketing::firstOrNew(['hotel_id' => $hotel->id]);

        $fields = array_merge($this->defaultFields($hotel), (array) ($marketing->fields ?? []));
        $steps = (array) ($marketing->steps ?? []);

        return view('admin.hotels.marketing.show', [
            'hotel' => $hotel,
            'fields' => $fields,
            'inputLang' => $marketing->input_lang ?: 'es',
            'outputLang' => $marketing->output_lang,
            'steps' => $steps,
            'baseTemplates' => [
                'saludo' => $this->baseSaludo($fields),
                'gancho' => $this->baseGancho($fields),
                'presentacion' => $this->basePresentacion($fields, $this->webUrl($hotel)),
            ],
            'stepsMeta' => [
                'saludo' => ['title' => 'Saludo inicial', 'btn' => 'Regenerar saludo', 'adapt' => 'Adaptar saludo'],
                'gancho' => ['title' => 'Revelar gancho', 'btn' => 'Regenerar gancho', 'adapt' => 'Adaptar gancho'],
                'presentacion' => ['title' => 'Presentación y envío', 'btn' => 'Regenerar presentación', 'adapt' => 'Adaptar presentación'],
            ],
            'locales' => config('roomlyz.locales'),
        ]);
    }

    /** Guarda los campos editables de la cabecera (Guardar). */
    public function saveFields(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'hotel_name' => ['nullable', 'string', 'max:150'],
            'city' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'string', 'max:191'],
            'domain' => ['nullable', 'string', 'max:191'],
            'reservation_network' => ['nullable', 'string', 'max:60'],
            'reviews_count' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'reviews_rating' => ['nullable', 'numeric', 'between:0,5'],
            'treatment' => ['nullable', Rule::in(['usted', 'tu', 'ustedes', 'vosotros'])],
            'comment' => ['nullable', 'string', 'max:2000'],
            'recovery' => ['nullable', 'boolean'],
        ]);

        $m = HotelMarketing::firstOrNew(['hotel_id' => $hotel->id]);
        $m->fields = array_merge($this->defaultFields($hotel), $data, ['recovery' => $request->boolean('recovery')]);
        if (! $m->input_lang) {
            $m->input_lang = 'es';
        }
        $m->save();

        AuditService::log('hotel.marketing.fields', $hotel->id);

        return back()->with('flash_success', 'Datos de marketing guardados.');
    }

    /** Guarda los idiomas de entrada/salida (AJAX, al cambiar los selects). */
    public function savePrefs(Request $request, Hotel $hotel)
    {
        $localesCsv = implode(',', array_keys(config('roomlyz.locales')));

        $data = $request->validate([
            'input_lang' => ['required', 'in:'.$localesCsv],
            'output_lang' => ['nullable', 'in:'.$localesCsv],
        ]);

        $m = HotelMarketing::firstOrNew(['hotel_id' => $hotel->id]);
        $m->input_lang = $data['input_lang'];
        $m->output_lang = $data['output_lang'] ?: null;
        $m->save();

        return response()->json(['ok' => true]);
    }

    /** Guarda el texto + estado de un paso y sincroniza el Outreach (AJAX). */
    public function saveStep(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'step' => ['required', Rule::in(self::STEPS)],
            'left' => ['nullable', 'string', 'max:5000'],
            'right' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'in:none,sent,answered'],
        ]);

        $m = HotelMarketing::firstOrNew(['hotel_id' => $hotel->id]);
        $steps = (array) $m->steps;
        $prev = $steps[$data['step']] ?? [];
        $now = now()->toIso8601String();

        $entry = [
            'left' => $data['left'] ?? '',
            'right' => $data['right'] ?? '',
            'status' => $data['status'],
            'sent_at' => $prev['sent_at'] ?? null,
            'answered_at' => $prev['answered_at'] ?? null,
        ];

        if ($data['status'] === 'none') {
            $entry['sent_at'] = null;
            $entry['answered_at'] = null;
        } elseif ($data['status'] === 'sent') {
            $entry['sent_at'] = $entry['sent_at'] ?: $now;
            $entry['answered_at'] = null;
        } elseif ($data['status'] === 'answered') {
            $entry['sent_at'] = $entry['sent_at'] ?: $now;
            $entry['answered_at'] = $now;
        }

        $steps[$data['step']] = $entry;
        $m->steps = $steps;
        if (! $m->input_lang) {
            $m->input_lang = 'es';
        }
        $m->save();

        $this->syncOutreach($hotel, $data['status']);

        return response()->json(['ok' => true, 'step' => $data['step'], 'status' => $data['status']]);
    }

    /** Regenera el mensaje del paso con IA (Responses API, gpt-5.5). AJAX. */
    public function regenerate(Request $request, Hotel $hotel)
    {
        $localesCsv = implode(',', array_keys(config('roomlyz.locales')));

        $data = $request->validate([
            'step' => ['required', Rule::in(self::STEPS)],
            'input_lang' => ['required', 'in:'.$localesCsv],
            'output_lang' => ['nullable', 'in:'.$localesCsv],
            'current' => ['nullable', 'string', 'max:5000'],
            'hotel_name' => ['nullable', 'string', 'max:150'],
            'city' => ['nullable', 'string', 'max:120'],
            'domain' => ['nullable', 'string', 'max:191'],
            'reviews_count' => ['nullable', 'string', 'max:20'],
            'reviews_rating' => ['nullable', 'string', 'max:10'],
            'treatment' => ['nullable', Rule::in(['usted', 'tu', 'ustedes', 'vosotros'])],
            'recovery' => ['nullable', 'boolean'],
        ]);

        // Contexto: valores actuales del formulario por encima de lo guardado y los defaults.
        $m = HotelMarketing::firstOrNew(['hotel_id' => $hotel->id]);
        $f = array_merge($this->defaultFields($hotel), (array) ($m->fields ?? []));
        foreach (['hotel_name', 'city', 'domain', 'reviews_count', 'reviews_rating', 'treatment'] as $k) {
            if ($request->filled($k)) {
                $f[$k] = $request->input($k);
            }
        }
        if ($request->has('recovery')) {
            $f['recovery'] = $request->boolean('recovery');
        }

        // El saludo es spintax local (sin IA) y barajado para que salga distinto cada vez.
        if ($data['step'] === 'saludo') {
            return response()->json(['ok' => true, 'left' => $this->buildSaludoSpintax($f), 'right' => '']);
        }

        if (! $this->openai->isConfigured()) {
            return response()->json(['error' => 'OpenAI no está configurado (OPENAI_API_KEY).'], 503);
        }

        $prompt = match ($data['step']) {
            'gancho' => $this->ganchoPrompt($f, $data['input_lang'], $data['current'] ?? ''),
            'presentacion' => $this->presentacionPrompt($f, $data['input_lang'], $this->webUrl($hotel), $data['current'] ?? ''),
        };

        try {
            $left = $this->openai->respond($prompt, 'medium');
            $right = '';
            if (! empty($data['output_lang']) && $data['output_lang'] !== $data['input_lang']) {
                $right = $this->openai->respond(
                    $this->adaptPrompt($left, $data['output_lang']),
                    'medium'
                );
            }
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

        return response()->json(['ok' => true, 'left' => $left, 'right' => $right]);
    }

    /** Adapta (no traduce literal) el texto de la izquierda al idioma de salida. AJAX. */
    public function adapt(Request $request, Hotel $hotel)
    {
        $localesCsv = implode(',', array_keys(config('roomlyz.locales')));

        $data = $request->validate([
            'text' => ['required', 'string', 'max:5000'],
            'output_lang' => ['required', 'in:'.$localesCsv],
            'step' => ['nullable', Rule::in(self::STEPS)],
        ]);

        if (! $this->openai->isConfigured()) {
            return response()->json(['error' => 'OpenAI no está configurado (OPENAI_API_KEY).'], 503);
        }

        // El saludo está en spintax: hay que conservar la estructura de llaves al adaptar.
        $prompt = ($data['step'] ?? null) === 'saludo'
            ? $this->adaptSpintaxPrompt($data['text'], $data['output_lang'])
            : $this->adaptPrompt($data['text'], $data['output_lang']);

        try {
            $right = $this->openai->respond($prompt, 'medium');
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

        return response()->json(['ok' => true, 'right' => $right]);
    }

    /**
     * Reconstruye la plantilla base de un paso con los valores actuales (sin IA).
     * Lo usa el checkbox "Recuperación" para refrescar el mensaje del gancho.
     * Persiste el flag de recuperación para que se recuerde al recargar.
     */
    public function template(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'step' => ['required', Rule::in(self::STEPS)],
            'recovery' => ['nullable', 'boolean'],
            'domain' => ['nullable', 'string', 'max:191'],
            'reviews_count' => ['nullable', 'string', 'max:20'],
            'reviews_rating' => ['nullable', 'string', 'max:10'],
        ]);

        $m = HotelMarketing::firstOrNew(['hotel_id' => $hotel->id]);
        $saved = array_merge($this->defaultFields($hotel), (array) ($m->fields ?? []));
        $saved['recovery'] = $request->boolean('recovery');
        $m->fields = $saved;
        if (! $m->input_lang) {
            $m->input_lang = 'es';
        }
        $m->save();

        // Para construir usamos los valores actuales del formulario (no se persisten).
        $build = $saved;
        foreach (['domain', 'reviews_count', 'reviews_rating'] as $k) {
            if ($request->filled($k)) {
                $build[$k] = $request->input($k);
            }
        }

        $text = match ($data['step']) {
            'saludo' => $this->baseSaludo($build),
            'gancho' => $this->baseGancho($build),
            'presentacion' => $this->basePresentacion($build, $this->webUrl($hotel)),
        };

        return response()->json(['ok' => true, 'text' => $text]);
    }

    // ─────────────────────────── helpers ───────────────────────────

    /** Outreach: WhatsApp enviado / Negociando + fecha. Solo avanza, no degrada. */
    private function syncOutreach(Hotel $hotel, string $status): void
    {
        if ($status === 'none') {
            return;
        }

        $update = ['last_contact_at' => now()];

        if ($status === 'sent') {
            if (in_array($hotel->outreach_status, [null, 'sin_contactar', 'email_enviado', 'whatsapp_enviado'], true)) {
                $update['outreach_status'] = 'whatsapp_enviado';
            }
        } elseif ($status === 'answered') {
            if ($hotel->outreach_status !== 'cliente') {
                $update['outreach_status'] = 'negociando';
            }
        }

        $hotel->update($update);
    }

    /** Valores por defecto de los campos, tomados de lo que ya sabemos del hotel. */
    private function defaultFields(Hotel $hotel): array
    {
        $content = $hotel->content('premium', $hotel->idioma_default ?? 'es')
            ?? $hotel->content('basic', $hotel->idioma_default ?? 'es')
            ?? $hotel->contents()->first();

        return [
            'hotel_name' => $hotel->nombre ?? '',
            'city' => $content->ciudad ?? '',
            'phone' => $hotel->telefono ?? '',
            'email' => $hotel->email_contacto ?? '',
            'domain' => $hotel->dominio_custom ?? '',
            'reservation_network' => 'Booking',
            'reviews_count' => $hotel->reviews_count !== null ? (string) $hotel->reviews_count : '',
            'reviews_rating' => $hotel->reviews_rating !== null ? (string) $hotel->reviews_rating : '',
            // Trato por defecto: vosotros (informal plural, España).
            'treatment' => 'vosotros',
            'comment' => '',
            // El hotel tenia un dominio que se le caduco y se lo recuperamos.
            'recovery' => false,
        ];
    }

    /** URL pública donde está publicada la web del hotel (subdominio demo o dominio propio). */
    private function webUrl(Hotel $hotel): string
    {
        return $hotel->dominio_demo ?: ($hotel->dominio_custom ?: '');
    }

    private function greetWord(): string
    {
        $h = (int) now()->setTimezone('Europe/Madrid')->format('G');
        if ($h >= 6 && $h < 13) {
            return 'Buenos días';
        }
        if ($h >= 13 && $h < 21) {
            return 'Buenas tardes';
        }
        return 'Buenas noches';
    }

    private function baseSaludo(array $f): string
    {
        return $this->buildSaludoSpintax($f);
    }

    /**
     * Construye el saludo en formato spintax {a|b|c}. El trato se ignora aquí
     * (lo pidió Javi). Se barajan las alternativas para que cada "Regenerar"
     * devuelva un spintax visualmente distinto.
     */
    private function buildSaludoSpintax(array $f): string
    {
        $name = trim($f['hotel_name'] ?? '') !== '' ? $f['hotel_name'] : '[NOMBRE HOTEL]';
        $greet = $this->greetWord();                   // "Buenos días" / "Buenas tardes" / "Buenas noches"
        $greetLower = mb_strtolower($greet, 'UTF-8');   // "buenos días"

        $g1 = [$greet, 'Hola', 'Hola, muy buenas', 'Hola, '.$greetLower];
        $g2 = ['. 🤗', '. 😇', '. 😊', '. 🙂', '.'];
        $g3 = ['Hablo con', 'Es este el teléfono de contacto de', 'Este es el contacto de', 'Este es el WhatsApp de', 'Es este el WhatsApp de', 'Es este el contacto de'];

        shuffle($g1);
        shuffle($g2);
        shuffle($g3);

        return '{'.implode('|', $g1).'}{'.implode('|', $g2).'} ¿{'.implode('|', $g3).'} '.$name.'?';
    }

    private function baseGancho(array $f): string
    {
        $e = self::HOOK_EMOJIS[array_rand(self::HOOK_EMOJIS)];
        $m = self::MONKEY_EMOJIS[array_rand(self::MONKEY_EMOJIS)];
        $count = trim((string) ($f['reviews_count'] ?? '')) !== '' ? $f['reviews_count'] : 'XXX';
        $rating = trim((string) ($f['reviews_rating'] ?? '')) !== ''
            ? number_format((float) $f['reviews_rating'], 1, ',', '')
            : 'X,X';

        $hasDomain = trim($f['domain'] ?? '') !== '';

        // Recuperación + dominio propio: pitch de "web propia" con apunte de dominio caducado al final.
        if (! empty($f['recovery']) && $hasDomain) {
            return "Genial {$e} os escribo porque vuestro hotel me ha gustado mucho, {$count} reseñas y un {$rating} de valoración media en Google no lo tiene cualquiera. Lo único que le falta es *tener una web propia* {$m} así que os he preparado una web entera de varias páginas, con las habitaciones, vuestras fotos, el entorno y traducida a 7 idiomas entre muchas otras cosas. Os la puedo enseñar? sin compromiso ninguno, estoy seguro de que os encantará. Además, me he dado cuenta que en su día teníais un dominio propio del hotel y se os ha caducado 😢 pero tranquilos que os lo recuperamos y dejamos ahí la web que os he preparado.";
        }

        // Recuperación (sin dominio): el hotel tenía un dominio que se le caducó y se lo recuperamos.
        if (! empty($f['recovery'])) {
            return "Genial {$e} os escribo porque vuestro hotel me ha gustado mucho, {$count} reseñas en Google y un {$rating} de valoración media no lo tiene cualquiera. He visto que en su día teníais un dominio del hotel y se os ha caducado {$m} una pena porque era vuestro, pero tranquilos que os lo recuperamos y dejamos ahí la web que os he preparado, entera y ya acabada, con todos los datos del hotel, las habitaciones, vuestras fotos, el entorno y lo más importante *traducida a 7 idiomas* entre muchas otras cosas más. Os la puedo enseñar? sin compromiso ninguno, estoy seguro de que os encantará";
        }

        if (! $hasDomain) {
            return "Genial {$e} os escribo porque vuestro hotel me ha gustado mucho, {$count} reseñas en Google y un {$rating} de valoración media no lo tiene cualquiera. Lo único que le falta es *tener una web propia* {$m} así que os he preparado una web entera de varias páginas, con las habitaciones, vuestras fotos, el entorno y traducida a 7 idiomas entre muchas otras cosas. Os la puedo enseñar? sin compromiso ninguno, estoy seguro de que os encantará.";
        }

        return "Genial {$e} os escribo porque vuestro hotel me ha gustado mucho, {$count} reseñas en Google y un {$rating} de valoración media no lo tiene cualquiera. He visto que tenéis vuestro dominio pero la web está en construcción todavía {$m} sé que estas cosas se suelen quedar a medias con el lío del día a día, así que os he montado una web entera ya acabada, con todos los datos de vuestro hotel, con las habitaciones, vuestras fotos, el entorno y lo más importante *traducida a 7 idiomas* entre muchas otras cosas más. Os la puedo enseñar? sin compromiso ninguno, estoy seguro de que os encantará.";
    }

    private function basePresentacion(array $f, string $webUrl): string
    {
        $url = trim($webUrl) !== '' ? $webUrl : '(tu-web).roomlyz.com';

        return "Por cierto, que no me he presentado, soy Javier de Roomlyz 🙂\n\nAquí tenéis la web 👉 {$url}\n\nUna web bien bonita para presentar mejor vuestro hotel y enviar las consultas o reservas a Booking, WhatsApp o los canales que ya usáis habitualmente. Si os gusta me decís y os cuento más, y si no, sin compromiso ninguno, ni os insisto ni nada, simplemente la quito. La he hecho con todo el gusto del mundo igualmente. 🥰";
    }

    private function langName(string $code): string
    {
        return [
            'es' => 'español (España)',
            'en' => 'inglés',
            'it' => 'italiano',
            'fr' => 'francés',
            'de' => 'alemán',
            'nl' => 'neerlandés',
            'pt' => 'portugués',
        ][$code] ?? 'español';
    }

    /** Instrucción de trato (persona gramatical) para los prompts de IA. */
    private function treatmentPhrase(string $t): string
    {
        return [
            'usted' => 'Trato de USTED (singular formal): trátale de usted ("su hotel", "usted", "le").',
            'tu' => 'Trato de TÚ (singular informal): tutéale ("tu hotel", "tú", "te").',
            'ustedes' => 'Trato de USTEDES (plural formal): "su hotel", "ustedes", "les".',
            'vosotros' => 'Trato de VOSOTROS (plural informal, España): "vuestro hotel", "vosotros", "os".',
        ][$t] ?? 'Trato de VOSOTROS (plural informal): "vuestro hotel", "vosotros", "os".';
    }

    private function ganchoPrompt(array $f, string $lang, string $current): string
    {
        $L = $this->langName($lang);
        $count = trim((string) ($f['reviews_count'] ?? '')) !== '' ? $f['reviews_count'] : 'varias';
        $rating = trim((string) ($f['reviews_rating'] ?? '')) !== ''
            ? number_format((float) $f['reviews_rating'], 1, ',', '')
            : 'muy alta';
        $hasDomain = trim($f['domain'] ?? '') !== '';
        if (! empty($f['recovery']) && $hasDomain) {
            $domainPart = 'El hotel todavía no tiene una web propia (lo que le falta es tener su propia web; ese es el gancho principal). Además, te has dado cuenta de que en su día TENÍA un dominio propio del hotel que se le ha caducado: menciónalo con tacto al FINAL del mensaje y ofrécele que se lo recuperáis y dejáis ahí la web que ya le has preparado.';
        } elseif (! empty($f['recovery'])) {
            $domainPart = 'El hotel TENÍA un dominio propio que se le ha caducado. Menciónalo con tacto y empatía (una pena, porque era suyo) y ofrécele que se lo RECUPERAS y dejas ahí la web que ya le has preparado, acabada.';
        } elseif ($hasDomain) {
            $domainPart = 'El hotel YA tiene dominio propio, pero su web está en construcción / a medias. Menciónalo con tacto y empatía (estas cosas se suelen quedar a medias con el lío del día a día).';
        } else {
            $domainPart = 'El hotel NO tiene web propia todavía; lo único que le falta es tener una web propia.';
        }
        $treat = $this->treatmentPhrase($f['treatment'] ?? 'vosotros');
        $avoid = trim($current) !== ''
            ? "\n\nNo repitas este mensaje anterior, genera uno claramente distinto:\n\"{$current}\""
            : '';

        return <<<P
Eres el fundador de Roomlyz y escribes el SEGUNDO mensaje de WhatsApp (el "gancho"), después de que el hotel haya respondido al saludo.

Objetivo: halagar de forma sincera sus reseñas ({$count} reseñas en Google y {$rating} de valoración media) y ofrecerle ENSEÑARLE, sin compromiso, una web completa que ya le has preparado (web de varias páginas, con las habitaciones, sus fotos, el entorno y traducida a 7 idiomas, entre otras cosas). Termina preguntando si se la puedes enseñar.

{$domainPart}

Idioma del mensaje: {$L}. {$treat} Trato cercano y natural, humano, nada agresivo. Incluye 1 o 2 emojis con naturalidad. Longitud de un mensaje de WhatsApp (3-5 frases).

Escribe solo el mensaje, sin comillas ni explicaciones.{$avoid}
P;
    }

    private function presentacionPrompt(array $f, string $lang, string $webUrl, string $current): string
    {
        $L = $this->langName($lang);
        $url = trim($webUrl) !== '' ? $webUrl : 'el enlace de la web';
        $treat = $this->treatmentPhrase($f['treatment'] ?? 'vosotros');
        $avoid = trim($current) !== ''
            ? "\n\nNo repitas este mensaje anterior, genera uno claramente distinto:\n\"{$current}\""
            : '';

        return <<<P
Eres Javier, fundador de Roomlyz, y escribes el TERCER mensaje de WhatsApp: te presentas brevemente, compartes el enlace de la web que ya le has preparado al hotel y le quitas toda la presión.

Objetivo: presentarte como Javier de Roomlyz, compartir el enlace ({$url}), explicar en una frase que es una web bonita para presentar mejor su hotel y enviar las consultas o reservas a Booking, WhatsApp o los canales que ya usan habitualmente, y dejar muy claro que es SIN compromiso: si no les interesa la quitas y ya está, sin insistir.

Idioma del mensaje: {$L}. {$treat} Trato cercano, humano y muy amable. Incluye algún emoji con naturalidad. Puede tener saltos de línea. El enlace {$url} debe aparecer tal cual.

Escribe solo el mensaje, sin comillas ni explicaciones.{$avoid}
P;
    }

    private function adaptPrompt(string $text, string $to): string
    {
        $T = $this->langName($to);

        return <<<P
Adapta el siguiente mensaje al {$T}, manteniendo el mismo tono cercano y natural, los emojis y el sentido. No lo traduzcas de forma literal: que suene como lo diría un nativo. Devuelve solo el mensaje adaptado, sin comillas ni explicaciones.

Mensaje:
{$text}
P;
    }

    /** Adapta un spintax conservando la estructura de llaves {a|b|c}. */
    private function adaptSpintaxPrompt(string $text, string $to): string
    {
        $T = $this->langName($to);

        return <<<P
El siguiente mensaje está en formato SPINTAX: uno o varios grupos de alternativas entre llaves separadas por la barra vertical, así {opción1|opción2|opción3}. Adáptalo al {$T}.

REGLAS OBLIGATORIAS:
- Conserva EXACTAMENTE la estructura: las mismas llaves, el mismo número de alternativas en cada grupo y los separadores "|".
- Adapta de forma natural el contenido de cada alternativa (como lo diría un nativo, no literal).
- Conserva los emojis, los signos de interrogación de apertura/cierre y lo que esté entre corchetes (p. ej. [NOMBRE HOTEL]) tal cual.
- No añadas ni quites alternativas ni grupos. No expliques nada.

Devuelve solo el spintax adaptado.

Mensaje:
{$text}
P;
    }
}
