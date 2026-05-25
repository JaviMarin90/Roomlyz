<?php

namespace App\Services\Importer;

use App\Services\OpenAiService;
use Illuminate\Support\Facades\Log;

/**
 * Importador "pegando HTML": el admin copia el HTML completo de la página
 * de Booking/Airbnb/Hoteles.com/etc. y lo pega en un textarea.
 *
 * Estrategia:
 *  1) Primero parseamos OG / JSON-LD / metatags con HtmlMetaParser
 *     (gratis, instantáneo, sin tokens)
 *  2) Luego pedimos a OpenAI que extraiga el resto de datos estructurados
 *     desde el texto visible del HTML (capacidad, dormitorios, camas, baños,
 *     descripción larga reescrita, slug propuesto, tipo de propiedad...)
 *  3) Devolvemos JSON unificado listo para que el wizard pinte el form.
 */
class HtmlPasteImporter
{
    public function __construct(private OpenAiService $openai)
    {
    }

    /**
     * @return array{
     *   title:?string, description:?string, description_html:?string,
     *   images:array<string>,
     *   address:?string, city:?string, country:?string,
     *   latitude:?float, longitude:?float,
     *   capacity:?int, bedrooms:?int, beds:?int, bathrooms:?int,
     *   property_type:?string, slug:?string,
     *   meta_title:?string, meta_description:?string,
     *   ai_used:bool, error:?string
     * }
     */
    public function import(string $html, ?string $sourceUrl = null): array
    {
        if (trim($html) === '') {
            return $this->emptyResult('html_vacio');
        }

        // Limitar HTML para no reventar memoria
        if (strlen($html) > 2_000_000) {
            $html = mb_substr($html, 0, 2_000_000);
        }

        // 1) Parser local rápido — extrae lo que tiene OG/JSON-LD
        $oldBacktrack = ini_get('pcre.backtrack_limit');
        ini_set('pcre.backtrack_limit', '6000000');

        try {
            $parser = new HtmlMetaParser($html, $sourceUrl ?? '');
            $local = [
                'title' => $parser->title(),
                'description' => $parser->description(),
                'images' => $parser->images(),
                'address' => $parser->address(),
                'city' => $parser->city(),
                'country' => $parser->country(),
                'latitude' => $parser->latitude(),
                'longitude' => $parser->longitude(),
                'property_type' => $parser->propertyType(),
            ];
        } catch (\Throwable $e) {
            Log::warning('HtmlMetaParser failed', ['err' => $e->getMessage()]);
            $local = [
                'title' => null, 'description' => null, 'images' => [],
                'address' => null, 'city' => null, 'country' => null,
                'latitude' => null, 'longitude' => null, 'property_type' => null,
            ];
        } finally {
            ini_set('pcre.backtrack_limit', $oldBacktrack);
        }

        // 2) Texto visible para enviar a OpenAI (sin tags ni scripts)
        $visibleText = $this->extractVisibleText($html);

        // 3) Pedir a OpenAI los campos numéricos + reescritura larga
        $ai = null;
        $aiUsed = false;
        if ($this->openai->isConfigured() && $visibleText !== '') {
            try {
                $ai = $this->askOpenAi($visibleText, $local);
                $aiUsed = true;
            } catch (\Throwable $e) {
                Log::warning('OpenAI extract failed', ['err' => $e->getMessage()]);
            }
        }

        // 4) Merge: AI gana en numéricos y descripción; local gana en images y geo
        $merged = [
            'title' => $ai['title'] ?? $local['title'],
            'description' => $ai['description'] ?? $local['description'],
            'description_html' => $ai['description_html'] ?? null,
            'images' => $local['images'],
            'address' => $local['address'] ?? ($ai['address'] ?? null),
            'city' => $local['city'] ?? ($ai['city'] ?? null),
            'country' => $local['country'] ?? ($ai['country'] ?? null),
            'latitude' => $local['latitude'],
            'longitude' => $local['longitude'],
            'capacity' => $ai['capacity'] ?? null,
            'bedrooms' => $ai['bedrooms'] ?? null,
            'beds' => $ai['beds'] ?? null,
            'bathrooms' => $ai['bathrooms'] ?? null,
            'property_type' => $ai['property_type'] ?? $local['property_type'],
            'slug' => $ai['slug'] ?? $this->slugify($ai['title'] ?? $local['title'] ?? ''),
            'meta_title' => $ai['meta_title'] ?? null,
            'meta_description' => $ai['meta_description'] ?? null,
            'ai_used' => $aiUsed,
            'error' => null,
        ];

        // FALLBACK último recurso: si después de todo NO hay título o descripción,
        // los sacamos del HTML visible. Así el usuario nunca ve la pantalla vacía.
        if (empty($merged['title'])) {
            $merged['title'] = $this->extractFallbackTitle($html, $visibleText);
        }
        if (empty($merged['description'])) {
            $merged['description'] = $this->extractFallbackDescription($visibleText);
        }
        if (empty($merged['slug']) && ! empty($merged['title'])) {
            $merged['slug'] = $this->slugify($merged['title']);
        }

        return $merged;
    }

    /** Busca el primer <h1> y si no, los primeros 80 caracteres del texto visible. */
    private function extractFallbackTitle(string $html, string $visibleText): ?string
    {
        if (preg_match('#<h1[^>]*>(.+?)</h1>#is', $html, $m)) {
            $t = trim(strip_tags(html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            if ($t !== '') return mb_substr($t, 0, 150);
        }
        if (preg_match('#<title[^>]*>(.+?)</title>#is', $html, $m)) {
            $t = trim(html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            // Separamos por ' | ', ' - ', ' · ' (Booking pone "Hotel X - Booking.com")
            $t = preg_split('/\s[|\-·]\s/', $t)[0] ?? $t;
            if ($t !== '') return mb_substr($t, 0, 150);
        }
        if ($visibleText !== '') {
            return mb_substr(trim($visibleText), 0, 120);
        }
        return null;
    }

    /** Primer párrafo largo (>120 chars) del texto visible. */
    private function extractFallbackDescription(string $visibleText): ?string
    {
        if ($visibleText === '') return null;
        // Por líneas, busca la primera con más de 120 caracteres
        $lines = preg_split('/\n+/', $visibleText) ?: [];
        foreach ($lines as $line) {
            $line = trim($line);
            if (mb_strlen($line) >= 120) {
                return mb_substr($line, 0, 800);
            }
        }
        // Si no hay ninguna línea larga, devolvemos los primeros 500 chars
        return mb_substr(trim($visibleText), 0, 500);
    }

    private function askOpenAi(string $visibleText, array $localHints): array
    {
        // Limitar a primeros 12000 chars del texto visible (suficiente para descripciones largas)
        $textForAi = mb_substr($visibleText, 0, 12_000);

        $hintsJson = json_encode($localHints, JSON_UNESCAPED_UNICODE);

        $system = <<<SYS
Eres un extractor de datos de páginas web de alojamientos turísticos (Booking, Airbnb, Hoteles.com, etc.).

Recibirás el TEXTO VISIBLE de la página (sin HTML). Debes extraer datos estructurados y devolver SOLO un JSON con estos campos:

{
  "title": "Nombre del alojamiento exacto",
  "description": "Descripción corta en 1-2 frases en español, no copiada literalmente",
  "description_html": "Descripción LARGA en español, 3-5 párrafos en HTML simple (<p><strong>), reescrita sin copiar literal, manteniendo TODOS los hechos numéricos exactos",
  "capacity": entero (huéspedes máximos) o null,
  "bedrooms": entero (dormitorios) o null,
  "beds": entero (camas) o null,
  "bathrooms": entero (baños) o null,
  "property_type": uno de "hotel"|"villa"|"apartment"|"rural" o null,
  "slug": slug en kebab-case basado en el título (sin tildes, sin espacios),
  "address": dirección si la encuentras o null,
  "city": ciudad si está o null,
  "country": código ISO-2 país (ES, IT, FR...) si lo deduces o null,
  "meta_title": SEO title máx 60 caracteres,
  "meta_description": SEO description máx 155 caracteres
}

Reglas estrictas:
- JAMÁS inventes datos numéricos. Si no aparece, null.
- description_html reformula completamente, evita plagio. Usa tono editorial cálido.
- Idioma SIEMPRE español, aunque el texto original esté en otro idioma.
- Devuelve JSON limpio, sin markdown, sin ```json.
SYS;

        $user = "PISTAS extraídas por parser local (úsalas si te ayudan):\n".$hintsJson."\n\nTEXTO VISIBLE DE LA PÁGINA:\n\n".$textForAi;

        $response = $this->openai->extractStructured($user, [
            'title', 'description', 'description_html',
            'capacity', 'bedrooms', 'beds', 'bathrooms',
            'property_type', 'slug', 'address', 'city', 'country',
            'meta_title', 'meta_description',
        ]);

        // El método extractStructured ya valida JSON. Si vino vacío, normaliza.
        return $response;
    }

    /**
     * Extrae el texto visible del HTML (descarta scripts, estilos, comentarios).
     */
    private function extractVisibleText(string $html): string
    {
        // Quitar scripts y estilos
        $clean = preg_replace('#<script[^>]*>.*?</script>#is', ' ', $html) ?? $html;
        $clean = preg_replace('#<style[^>]*>.*?</style>#is', ' ', $clean) ?? $clean;
        $clean = preg_replace('#<!--.*?-->#s', ' ', $clean) ?? $clean;
        // Convertir <br> y bloques a saltos
        $clean = preg_replace('#<(?:br|p|div|li|h[1-6])[^>]*>#i', "\n", $clean) ?? $clean;
        $clean = strip_tags($clean);
        $clean = html_entity_decode($clean, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        // Normalizar espacios
        $clean = preg_replace('/[ \t]+/', ' ', $clean) ?? $clean;
        $clean = preg_replace('/\n{3,}/', "\n\n", $clean) ?? $clean;
        return trim($clean);
    }

    private function slugify(string $text): string
    {
        $text = mb_strtolower(trim($text));
        // Quitar tildes
        $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
        $text = preg_replace('/[^a-z0-9]+/i', '-', $text) ?? $text;
        $text = trim($text, '-');
        return mb_substr($text, 0, 60);
    }

    private function emptyResult(string $err): array
    {
        return [
            'title' => null, 'description' => null, 'description_html' => null,
            'images' => [],
            'address' => null, 'city' => null, 'country' => null,
            'latitude' => null, 'longitude' => null,
            'capacity' => null, 'bedrooms' => null, 'beds' => null, 'bathrooms' => null,
            'property_type' => null, 'slug' => null,
            'meta_title' => null, 'meta_description' => null,
            'ai_used' => false, 'error' => $err,
        ];
    }
}
