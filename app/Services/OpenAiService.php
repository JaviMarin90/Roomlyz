<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Wrapper minimal de la API de OpenAI (Chat Completions).
 *
 * No usa librería oficial para evitar dependencia extra: solo HTTP client de Laravel.
 *
 * Usos:
 *   - rewrite($text, $locale, $tone): reescribe sin copiar literal,
 *     manteniendo datos. Útil para importar desde Booking/Airbnb sin plagiar.
 *   - translate($text, $sourceLocale, $targetLocale): traduce respetando HTML.
 *   - extractStructured($text): extrae datos clave de un texto libre (json).
 *
 * Configuración:
 *   .env → OPENAI_API_KEY, OPENAI_MODEL (default gpt-4o-mini)
 */
class OpenAiService
{
    private string $apiKey;
    private string $model;
    private string $outreachModel;
    private string $endpoint = 'https://api.openai.com/v1/chat/completions';
    private string $responsesEndpoint = 'https://api.openai.com/v1/responses';

    public function __construct()
    {
        $this->apiKey = (string) config('services.openai.key', env('OPENAI_API_KEY', ''));
        $this->model = (string) config('services.openai.model', env('OPENAI_MODEL', 'gpt-4o-mini'));
        $this->outreachModel = (string) config('services.openai.outreach_model', 'gpt-5.5');
    }

    public function isConfigured(): bool
    {
        return $this->apiKey !== '';
    }

    /**
     * Reescribe un texto en el mismo idioma, sin copiar literal, manteniendo
     * los hechos concretos (capacidad, dirección, etc).
     *
     * @param string $text          Texto original (puede contener HTML simple)
     * @param string $locale        Idioma del texto (es/en/it/fr/de)
     * @param string $tone          'editorial' (por defecto) | 'concise' | 'warm'
     */
    public function rewrite(string $text, string $locale, string $tone = 'editorial'): string
    {
        $toneInstructions = [
            'editorial' => 'Tono editorial elegante, estilo revista de viajes (Monocle, Cereal). Frases cortas y largas combinadas. Sin clichés de Booking.',
            'concise' => 'Tono conciso y directo. Sin adjetivos vacíos.',
            'warm' => 'Tono cálido y personal, como si lo escribiera el propio anfitrión.',
        ][$tone] ?? 'Tono profesional y natural.';

        $localeNames = [
            'es' => 'español', 'en' => 'inglés', 'it' => 'italiano', 'fr' => 'francés', 'de' => 'alemán',
        ];
        $lang = $localeNames[$locale] ?? 'español';

        $system = <<<SYS
Eres un copywriter de turismo de lujo que reescribe descripciones de alojamiento.
Reglas estrictas:
- NUNCA inventes datos (capacidad, servicios, ubicación, distancias…). Si el original no lo dice, no lo incluyas.
- NO copies frases literales. Reformula completamente.
- Mantén el idioma original ({$lang}).
- {$toneInstructions}
- Conserva los datos numéricos y nombres propios exactos.
- Devuelve SOLO el texto reescrito, sin comentarios ni explicaciones.
SYS;

        $response = $this->chat([
            ['role' => 'system', 'content' => $system],
            ['role' => 'user', 'content' => "Reescribe este texto:\n\n".$text],
        ], temperature: 0.7);

        return trim($response);
    }

    /**
     * Genera una descripción ORIGINAL del alojamiento a partir de un texto fuente
     * (p. ej. la descripción de Booking/Airbnb). Devuelve HTML: 3 párrafos <p> con
     * algunas <strong> en lo importante. No copia literal y no inventa datos.
     */
    public function describeFromSource(string $source, string $locale): string
    {
        $localeNames = [
            'es' => 'español', 'en' => 'inglés', 'it' => 'italiano', 'fr' => 'francés',
            'de' => 'alemán', 'nl' => 'neerlandés', 'pt' => 'portugués',
        ];
        $lang = $localeNames[$locale] ?? 'español';

        $system = <<<SYS
Eres un copywriter experto en alojamientos turísticos.
A partir del TEXTO FUENTE que te paso (puede venir de Booking, Airbnb u otra web), redactas una descripción ORIGINAL y atractiva del alojamiento en {$lang}.

Reglas estrictas:
- EXACTAMENTE 3 párrafos, no muy largos (2-4 frases cada uno).
- Devuelve SOLO HTML: cada párrafo envuelto en <p>...</p>.
- Resalta con <strong> las palabras o frases realmente importantes (1-3 por párrafo), sin abusar.
- NO copies frases literales del original: reformula por completo, con un estilo natural, fluido y humano.
- NUNCA inventes datos (capacidad, servicios, distancias, ubicación, precios). Usa solo lo que aparezca en el texto fuente.
- Nada de encabezados, listas ni markdown: solo <p> y <strong>.
- No añadas comentarios, comillas ni explicaciones alrededor del resultado.
SYS;

        $response = $this->chat([
            ['role' => 'system', 'content' => $system],
            ['role' => 'user', 'content' => "TEXTO FUENTE:\n\n".$source],
        ], temperature: 0.7);

        return trim($response);
    }

    /**
     * Traduce un texto (preservando HTML simple) de un idioma a otro.
     */
    public function translate(string $text, string $sourceLocale, string $targetLocale): string
    {
        $names = [
            'es' => 'spanish', 'en' => 'english', 'it' => 'italian', 'fr' => 'french',
            'de' => 'german', 'nl' => 'dutch', 'pt' => 'portuguese',
        ];
        $from = $names[$sourceLocale] ?? 'spanish';
        $to = $names[$targetLocale] ?? 'english';

        $system = <<<SYS
You are a professional translator specialised in tourism and hotel/accommodation websites. Translate the text from {$from} to {$to} faithfully and idiomatically.
Rules:
- Translate ONLY what is written. Do NOT add, expand, explain, summarise, paraphrase or invent anything. Keep the SAME meaning and roughly the same length as the source.
- A short title stays a short title; a heading stays a heading; a label stays a label. NEVER turn a title or heading into a sentence, a description or marketing copy.
- Use natural, fluent {$to} with the correct hospitality vocabulary; avoid literal false friends. For example a hotel "camera" (IT) is a guest room: ES "habitación", EN "room", DE "Zimmer", FR "chambre", PT "quarto", NL "kamer" — NEVER "cámara".
- Preserve all HTML tags exactly (e.g. <p>, <br>, <strong>).
- Preserve numbers, measurements, proper nouns, brand names and addresses verbatim.
- Keep the right register for {$to} (tu/usted, formal/informal as appropriate for the culture).
- Output ONLY the translated text, with no comments, quotes or added context.
SYS;

        $response = $this->chat([
            ['role' => 'system', 'content' => $system],
            ['role' => 'user', 'content' => $text],
        ], temperature: 0.3);

        return trim($response);
    }

    /**
     * Traduce un LOTE de textos en una sola tanda (json mode), preservando las
     * claves. Pensado para la landing roomlyz.com: muchas cadenas cortas que
     * se traducen juntas para ahorrar llamadas.
     *
     * Se trocea en bloques para evitar respuestas truncadas. Si un bloque falla
     * o devuelve una clave vacia, se mantiene el texto original (sin romper).
     *
     * @param array<string,string> $map  clave => texto en idioma origen
     * @return array<string,string>       clave => texto traducido
     */
    public function translateBundle(array $map, string $sourceLocale, string $targetLocale, int $chunkSize = 25, bool $throwOnError = false): array
    {
        $names = [
            'es' => 'spanish', 'en' => 'english', 'it' => 'italian', 'fr' => 'french',
            'de' => 'german', 'nl' => 'dutch', 'pt' => 'portuguese',
        ];
        $from = $names[$sourceLocale] ?? 'spanish';
        $to = $names[$targetLocale] ?? 'english';

        // Solo traducimos cadenas con contenido; el resto se queda igual.
        $translatable = array_filter($map, fn ($v) => is_string($v) && trim($v) !== '');
        $out = $map;

        $system = <<<SYS
You translate marketing/website copy for a SaaS that builds websites for accommodations, from {$from} to {$to}.
You receive a JSON object mapping keys to source strings. Translate ONLY the string VALUES.
Rules:
- Return a JSON object with the EXACT same keys. Never add, remove or rename keys.
- Preserve any HTML tags exactly.
- Preserve placeholders verbatim: tokens like :year, :pct, :hotel, :domain, :email, {name}, %s.
- Keep proper nouns, brand names (Roomlyz), people names and numbers as they are.
- Use natural, fluent {$to}. Adapt tone (tu/usted, formal/informal) to the culture.
- Do not translate to any language other than {$to}.
SYS;

        foreach (array_chunk($translatable, $chunkSize, true) as $chunk) {
            try {
                $response = $this->chat([
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => json_encode($chunk, JSON_UNESCAPED_UNICODE)],
                ], temperature: 0.3, jsonMode: true);

                $decoded = json_decode($response, true);
                if (! is_array($decoded)) {
                    Log::warning('translateBundle: JSON invalido', ['target' => $targetLocale]);
                    continue;
                }

                foreach ($chunk as $key => $original) {
                    $value = $decoded[$key] ?? null;
                    $out[$key] = (is_string($value) && trim($value) !== '') ? trim($value) : $original;
                }
            } catch (\Throwable $e) {
                Log::warning('translateBundle: chunk fallido', ['target' => $targetLocale, 'err' => $e->getMessage()]);
                if ($throwOnError) {
                    throw $e;
                }
                // Mantiene los originales de este bloque y sigue.
            }
        }

        return $out;
    }

    /**
     * Extrae datos estructurados de un texto libre.
     * Devuelve un array con los campos solicitados (nullables si no se encuentran).
     *
     * @param string $rawText  Texto del que extraer (descripción larga de Booking, etc.)
     * @param array  $schema   Lista de campos a extraer (ej: ['capacity', 'bedrooms', 'bathrooms', 'city', 'country'])
     */
    public function extractStructured(string $rawText, array $schema): array
    {
        $fields = implode(', ', $schema);
        $system = <<<SYS
You extract structured data from accommodation descriptions.
Output ONLY a valid JSON object with these keys: {$fields}.
If a field is not mentioned in the text, set its value to null.
Numbers must be integers, not strings. Do not invent data.
SYS;

        $response = $this->chat([
            ['role' => 'system', 'content' => $system],
            ['role' => 'user', 'content' => $rawText],
        ], temperature: 0.0, jsonMode: true);

        $data = json_decode($response, true);
        if (! is_array($data)) {
            Log::warning('OpenAI extractStructured returned invalid JSON', ['response' => $response]);
            return array_fill_keys($schema, null);
        }
        return array_merge(array_fill_keys($schema, null), $data);
    }

    /**
     * Genera texto con el modelo de razonamiento (Responses API, gpt-5.5).
     * Pensado para los mensajes de outreach de la seccion Marketing.
     *
     * @param string $prompt  Instruccion + contexto (todo en el mensaje de usuario).
     * @param string $effort  Nivel de razonamiento: none|low|medium|high|xhigh (default medium).
     */
    public function respond(string $prompt, string $effort = 'medium', int $maxOutputTokens = 4000): string
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('OpenAI API key no configurada. Define OPENAI_API_KEY en el .env.');
        }

        $payload = [
            'model' => $this->outreachModel,
            'reasoning' => ['effort' => $effort],
            'input' => [
                ['role' => 'user', 'content' => $prompt],
            ],
            'max_output_tokens' => $maxOutputTokens,
        ];

        $response = Http::withToken($this->apiKey)
            ->timeout(90)
            ->retry(1, 1500, throw: false)
            ->post($this->responsesEndpoint, $payload);

        if (! $response->successful()) {
            Log::warning('OpenAI Responses API error', ['status' => $response->status(), 'body' => $response->body()]);
            throw new RuntimeException('OpenAI API error: '.$response->status().' '.$response->body());
        }

        $json = $response->json();

        // Texto: preferimos el atajo output_text; si no, recorremos el array output.
        $text = (string) ($json['output_text'] ?? '');
        if ($text === '' && is_array($json['output'] ?? null)) {
            foreach ($json['output'] as $item) {
                if (($item['type'] ?? '') !== 'message') {
                    continue;
                }
                foreach (($item['content'] ?? []) as $c) {
                    if (($c['type'] ?? '') === 'output_text') {
                        $text .= $c['text'] ?? '';
                    }
                }
            }
        }

        $text = trim($text);

        // El modelo agoto el presupuesto razonando sin llegar a responder.
        if ($text === '' && ($json['status'] ?? '') === 'incomplete') {
            throw new RuntimeException('El modelo no llego a responder (se agoto el presupuesto razonando). Reintenta.');
        }

        // Quita comillas envolventes que el modelo a veces añade.
        $text = trim($text, "\"“”");

        return $text;
    }

    /**
     * Llamada base a Chat Completions.
     */
    private function chat(array $messages, float $temperature = 0.7, bool $jsonMode = false): string
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('OpenAI API key no configurada. Define OPENAI_API_KEY en el .env.');
        }

        $payload = [
            'model' => $this->model,
            'messages' => $messages,
            'temperature' => $temperature,
        ];
        if ($jsonMode) {
            $payload['response_format'] = ['type' => 'json_object'];
        }

        $response = Http::withToken($this->apiKey)
            ->timeout(60)
            ->retry(2, 1500, throw: false)
            ->post($this->endpoint, $payload);

        if (! $response->successful()) {
            Log::warning('OpenAI API error', ['status' => $response->status(), 'body' => $response->body()]);
            throw new RuntimeException('OpenAI API error: '.$response->status().' '.$response->body());
        }

        return (string) ($response->json('choices.0.message.content') ?? '');
    }
}
