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
    private string $translateModel;
    private string $outreachModel;
    private string $endpoint = 'https://api.openai.com/v1/chat/completions';
    private string $responsesEndpoint = 'https://api.openai.com/v1/responses';

    public function __construct()
    {
        $this->apiKey = (string) config('services.openai.key', env('OPENAI_API_KEY', ''));
        $this->model = (string) config('services.openai.model', env('OPENAI_MODEL', 'gpt-4o-mini'));
        $this->translateModel = (string) config('services.openai.translate_model', 'gpt-4o');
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
     * Adapta un texto (preservando HTML simple) de un idioma a otro.
     *
     * No es una traducción literal: localiza el texto para que suene como si lo
     * hubiera escrito un hotelero nativo del idioma destino, usando el vocabulario
     * propio del sector del alojamiento y el registro de cortesía adecuado. Nunca
     * inventa ni omite datos. Usa el modelo de traducción dedicado (gpt-4o).
     */
    public function translate(string $text, string $sourceLocale, string $targetLocale): string
    {
        $names = [
            'es' => 'spanish', 'en' => 'english', 'it' => 'italian', 'fr' => 'french',
            'de' => 'german', 'nl' => 'dutch', 'pt' => 'portuguese',
        ];
        $from = $names[$sourceLocale] ?? 'spanish';
        $to = $names[$targetLocale] ?? 'english';
        $register = $this->hospitalityRegister($targetLocale);
        $glossary = $this->hospitalityGlossary($targetLocale);

        $system = <<<SYS
You are a NATIVE {$to} copywriter who localises websites for hotels, villas, apartments and rural houses. Your job is ADAPTATION, not literal translation: rewrite the {$from} text so it reads as if it had been written from scratch by a {$to}-speaking hotelier, using the exact words the hospitality industry uses in {$to}.
Rules:
- Keep the SAME meaning and the SAME facts. NEVER add, remove, invent or omit information (capacity, services, distances, prices, locations, dates).
- Do NOT translate word by word. Reformulate so it never sounds like a translation: natural flow, native idioms, no calques, no literal false friends. (e.g. IT "camera" = a guest room → "room/Zimmer/chambre/habitación", NEVER "camera/cámara".)
- Respect the FORMAT: a short title stays a short, punchy title; a heading stays a heading; a label stays a short label. NEVER turn a title or heading into a full sentence, a description or extra marketing copy.
- Register & courtesy for {$to}: {$register}
- Use the industry's own vocabulary in {$to}: {$glossary}
- Preserve all HTML tags exactly (<p>, <br>, <strong>...). Preserve numbers, measurements, proper nouns, brand names and addresses verbatim.
- Output ONLY the adapted text, with no comments, quotes or notes.
SYS;

        $response = $this->chat([
            ['role' => 'system', 'content' => $system],
            ['role' => 'user', 'content' => $text],
        ], temperature: 0.4, model: $this->translateModel);

        return trim($response);
    }

    /**
     * Registro y forma de cortesía que un hotelero usaría al dirigirse al huésped
     * en cada idioma. Evita que el texto suene demasiado coloquial o demasiado frío.
     */
    private function hospitalityRegister(string $locale): string
    {
        return [
            'es' => 'Trato de "usted" cercano y hospitalario, sin sonar acartonado.',
            'en' => 'Warm, polished international tourism English; address the guest as "you".',
            'it' => 'Dai del "Lei" o usa forme impersonali; tono accogliente e curato, mai colloquiale.',
            'fr' => 'Vouvoiement systématique ("vous"); ton chaleureux, élégant et soigné.',
            'de' => 'Höfliche Anrede mit "Sie"; einladender, gepflegter, sachlicher Ton.',
            'nl' => 'Beleefde aanspreekvorm "u" voor gasten; gastvrij maar toegankelijk.',
            'pt' => 'Português de Portugal (não brasileiro); trato cortês e acolhedor.',
        ][$locale] ?? 'Polite, warm and welcoming register suitable for hospitality.';
    }

    /**
     * Mini-glosario con la terminología nativa del sector del alojamiento en cada
     * idioma destino. No es exhaustivo: orienta al modelo hacia las palabras que de
     * verdad usan los hoteleros y portales de reservas de ese idioma.
     */
    private function hospitalityGlossary(string $locale): string
    {
        return [
            'es' => 'habitación (no "cuarto"), baño privado, desayuno incluido, media pensión / pensión completa, vistas al mar, estancia, huéspedes, alojamiento, acogedor, en pleno centro de, a pocos pasos de, anfitrión, entrada/salida (check-in/check-out).',
            'en' => 'room / double room / twin room, en-suite bathroom, breakfast included, half board / full board, sea view, stay, guests, accommodation, cosy, in the heart of, a short walk from, host, self check-in.',
            'it' => 'camera (matrimoniale/doppia), bagno privato, colazione inclusa, mezza pensione / pensione completa, vista mare, soggiorno, ospiti, struttura/alloggio, accogliente, nel cuore di, a due passi da, immersa nel verde, check-in/check-out.',
            'fr' => 'chambre (double), salle de bain privative, petit-déjeuner inclus, demi-pension / pension complète, vue sur mer, séjour, hôtes/voyageurs, hébergement, chaleureux, au cœur de, à deux pas de, arrivée/départ (check-in/check-out).',
            'de' => 'Zimmer / Doppelzimmer, eigenes Bad, Frühstück inklusive, Halbpension / Vollpension, Meerblick, Aufenthalt, Gäste, Unterkunft, gemütlich, im Herzen von, nur wenige Gehminuten von, Anreise/Abreise (Check-in/Check-out).',
            'nl' => 'kamer / tweepersoonskamer, eigen badkamer, ontbijt inbegrepen, halfpension / volpension, zeezicht, verblijf, gasten, accommodatie, gezellig, in het hart van, op loopafstand van, in-/uitchecken.',
            'pt' => 'quarto (duplo), casa de banho privativa, pequeno-almoço incluído, meia pensão / pensão completa, vista (para o) mar, estadia, hóspedes, alojamento, acolhedor, no coração de, a dois passos de, check-in/check-out.',
        ][$locale] ?? 'Use the standard hospitality vocabulary of the target language for rooms, board, services and location.';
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

        $register = $this->hospitalityRegister($targetLocale);

        $system = <<<SYS
You are a NATIVE {$to} marketing copywriter localising the website copy of Roomlyz, a SaaS that builds professional websites for accommodations (hotels, villas, apartments, rural houses). Source language: {$from}.
You receive a JSON object mapping keys to source strings. Adapt ONLY the string VALUES so the copy sounds like it was written by a native {$to} marketer for accommodation owners — never like a literal translation.
Rules:
- Return a JSON object with the EXACT same keys. Never add, remove or rename keys.
- Keep the SAME meaning and facts; do not invent features. Match the length and the format (a button label stays a short label, a headline stays a headline).
- Reformulate naturally: native idioms, no calques, no literal false friends. Use the hospitality industry's own words in {$to}.
- Register & tone for {$to}: {$register}
- Preserve any HTML tags exactly. Preserve placeholders verbatim: tokens like :year, :pct, :hotel, :domain, :email, {name}, %s.
- Keep proper nouns, brand names (Roomlyz), people names and numbers as they are.
- Do not translate to any language other than {$to}.
SYS;

        foreach (array_chunk($translatable, $chunkSize, true) as $chunk) {
            try {
                $response = $this->chat([
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => json_encode($chunk, JSON_UNESCAPED_UNICODE)],
                ], temperature: 0.4, jsonMode: true, model: $this->translateModel);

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
     *
     * @param string|null $model  Si se pasa, sobreescribe el modelo por defecto
     *                            (lo usan las traducciones para subir a gpt-4o).
     */
    private function chat(array $messages, float $temperature = 0.7, bool $jsonMode = false, ?string $model = null): string
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('OpenAI API key no configurada. Define OPENAI_API_KEY en el .env.');
        }

        $payload = [
            'model' => $model ?? $this->model,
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
