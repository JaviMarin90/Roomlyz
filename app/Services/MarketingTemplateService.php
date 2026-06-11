<?php

namespace App\Services;

/**
 * Textos de outreach (marketing) editables desde Ajustes.
 *
 * Estructura guardada en el setting "marketing_steps" (JSON):
 *   [ { name, messages: [ { price_image, price_text, variants: { "tipo": spintax } } ] } ]
 *   - tipo: nobooking (ficha sin Booking) | booking (ficha con Booking)
 *
 * Límite: 6 mensajes en total (uno por punto del embudo de outreach).
 * Placeholders: [HOTEL] [DOMINIO] [URL] [USER] [PASSWORD] [SALUDO] [saludo].
 * Spintax {a|b|c}: cada grupo se sustituye por una alternativa al azar.
 */
class MarketingTemplateService
{
    /** Máximo de mensajes en total (= puntos del embudo). */
    public const MAX_MESSAGES = 6;

    /** Tipos de variante disponibles (según si el hotel está o no en Booking). */
    public const TYPES = ['nobooking', 'booking'];

    /** Aviso por defecto al copiar un mensaje marcado con imagen de precio. */
    public const DEFAULT_PRICE_TEXT = 'Recuerda adjuntar la imagen del precio en su idioma';

    public function __construct(private SettingsService $settings)
    {
    }

    /** Pasos configurados; si no hay nada guardado, devuelve el seed editable. */
    public function steps(): array
    {
        $raw = $this->settings->get('marketing_steps');
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && $decoded !== []) {
                return $decoded;
            }
        }
        if (is_array($raw) && $raw !== []) {
            return $this->normalize($raw);
        }

        return $this->defaultSteps();
    }

    /** Clave de variante según si el hotel está en Booking o no. */
    public function variantKey(bool $hasBooking): string
    {
        return $hasBooking ? 'booking' : 'nobooking';
    }

    /**
     * Texto de la variante pedida con fallback: si está vacía, prueba el otro
     * tipo y, por último, cualquier variante no vacía.
     */
    public function resolveVariant(array $message, string $key): string
    {
        $variants = $message['variants'] ?? [];
        if (! empty($variants[$key])) {
            return (string) $variants[$key];
        }

        foreach (self::TYPES as $k) {
            if (! empty($variants[$k])) {
                return (string) $variants[$k];
            }
        }
        foreach ($variants as $v) {
            if (! empty($v)) {
                return (string) $v;
            }
        }

        return '';
    }

    /**
     * Normaliza la estructura guardada al formato nuevo (variantes booking/nobooking
     * + price_text). Convierte el formato antiguo "tipo|trato" (4 variantes) tomando
     * el texto principal (ficha|vosotros) como semilla de ambos tipos nuevos.
     */
    public function normalize(array $steps): array
    {
        foreach ($steps as &$step) {
            $messages = [];
            foreach (($step['messages'] ?? []) as $msg) {
                if (! is_array($msg)) {
                    continue;
                }
                $messages[] = $this->normalizeMessage($msg);
            }
            $step['messages'] = $messages;
        }

        return $steps;
    }

    /** Normaliza un mensaje suelto al formato nuevo. */
    private function normalizeMessage(array $msg): array
    {
        $variants = (array) ($msg['variants'] ?? []);

        // ¿Formato antiguo? Las claves llevaban "tipo|trato".
        $isOld = false;
        foreach (array_keys($variants) as $k) {
            if (str_contains((string) $k, '|')) {
                $isOld = true;
                break;
            }
        }

        if ($isOld) {
            $seed = (string) ($variants['ficha|vosotros'] ?? '');
            if ($seed === '') {
                foreach ($variants as $v) {
                    if (! empty($v)) {
                        $seed = (string) $v;
                        break;
                    }
                }
            }
            $variants = ['nobooking' => $seed, 'booking' => $seed];
        } else {
            $variants = [
                'nobooking' => (string) ($variants['nobooking'] ?? ''),
                'booking' => (string) ($variants['booking'] ?? ''),
            ];
        }

        return [
            'price_image' => ! empty($msg['price_image']),
            'price_text' => trim((string) ($msg['price_text'] ?? '')) ?: self::DEFAULT_PRICE_TEXT,
            'variants' => $variants,
        ];
    }

    /** Sustituye placeholders y resuelve el spintax a una versión concreta. */
    public function render(string $template, array $ctx): string
    {
        $repl = [
            '[HOTEL]' => $ctx['hotel'] ?? '[NOMBRE DEL ALOJAMIENTO]',
            '[DOMINIO]' => $ctx['domain'] ?? '[DOMINIO PROPIO]',
            '[URL]' => $ctx['url'] ?? 'tu-web.roomlyz.com',
            '[USER]' => $ctx['user'] ?? '',
            '[PASSWORD]' => $ctx['password'] ?? '',
            '[SALUDO]' => $ctx['saludo'] ?? '',
            '[saludo]' => $ctx['saludo_lower'] ?? '',
        ];

        return trim($this->spin(strtr($template, $repl)));
    }

    /**
     * Lista lineal de mensajes en orden, con su paso. Cada item:
     * ['key' => "s:m", 'step' => int, 'msg' => int, 'step_name' => str, 'price_image' => bool, 'message' => array].
     */
    public function flatMessages(array $steps): array
    {
        $out = [];
        foreach ($steps as $s => $step) {
            foreach (($step['messages'] ?? []) as $m => $message) {
                $out[] = [
                    'key' => $s.':'.$m,
                    'step' => $s,
                    'msg' => $m,
                    'step_name' => $step['name'] ?? ('Paso '.($s + 1)),
                    'price_image' => ! empty($message['price_image']),
                    'price_text' => trim((string) ($message['price_text'] ?? '')) ?: self::DEFAULT_PRICE_TEXT,
                    'message' => $message,
                ];
            }
        }

        return $out;
    }

    /** Cuenta total de mensajes en una estructura de pasos. */
    public function countMessages(array $steps): int
    {
        $total = 0;
        foreach ($steps as $step) {
            $total += count($step['messages'] ?? []);
        }

        return $total;
    }

    /**
     * Resuelve un texto spintax {a|b|c}: cada grupo se sustituye por una de sus
     * alternativas al azar. Sin anidación (el spintax de marketing no la usa).
     */
    public function spin(string $text): string
    {
        return preg_replace_callback('/\{([^{}]*)\}/u', function ($m) {
            $options = explode('|', $m[1]);

            return $options[array_rand($options)];
        }, $text);
    }

    /** Saludo según la hora (Europe/Madrid): "Buenos días" / "tardes" / "noches". */
    public function greetWord(): string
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

    /**
     * Seed inicial: textos base en español con spintax, en el formato nuevo
     * (variantes booking/nobooking). Solo se usa si no hay nada guardado en Ajustes.
     * La variante "con Booking" menciona la nota de Booking; la "sin Booking" no.
     */
    public function defaultSteps(): array
    {
        $head = ":\n\n👉 https://[URL]\n\n";

        // ── Saludo (igual en ambas variantes) ──
        $saludo = '{[SALUDO]|Hola|Hola, muy buenas|Hola, [saludo]}{. 🤗|. 😇|. 😊|. 🙂|.} ¿{Hablo con|Es este el teléfono de contacto de|Este es el contacto de|Este es el WhatsApp de|Es este el WhatsApp de|Es este el contacto de} [HOTEL]?';

        // ── Enviar web · mensaje 1 ──
        $web1_booking = '{¡Perfecto!|¡Genial!} {🤗|😊|🙂} Os {escribo|contacto|escribo este WhatsApp} porque *{os he creado|os he preparado|os he diseñado|os he dejado lista} una {página web nueva|nueva página web}* para [HOTEL]'.$head.'{Es una pena|Da rabia|Es una lástima} que con esa {valoración|puntuación|nota} tan alta que tenéis en {Booking y Google}, no tengáis una {buena web|buena página web|web en condiciones|página web decente}. La web que {yo os he creado|os he preparado|os he montado} ha quedado {muy|súper} completa, con {toda la|la} información del alojamiento, {con vuestras fotos|vuestras mejores fotos|vuestra galería de imágenes}, con {opiniones reales|reseñas reales|comentarios reales} de vuestros huéspedes y disponible en 7 idiomas, entre {muchas otras cosas|otras muchas funciones}.';
        $web1_nobooking = '{¡Perfecto!|¡Genial!} {🤗|😊|🙂} Os {escribo|contacto|escribo este WhatsApp} porque *{os he creado|os he preparado|os he diseñado|os he dejado lista} una {página web nueva|nueva página web}* para [HOTEL]'.$head.'{Es una pena|Da rabia|Es una lástima} que con esa {valoración|puntuación|nota} tan alta que tenéis en Google, no tengáis una {buena web|buena página web|web en condiciones|página web decente}. La web que {yo os he creado|os he preparado|os he montado} ha quedado {muy|súper} completa, con {toda la|la} información del alojamiento, {con vuestras fotos|vuestras mejores fotos|vuestra galería de imágenes}, con {opiniones reales|reseñas reales|comentarios reales} de vuestros huéspedes y disponible en 7 idiomas, entre {muchas otras cosas|otras muchas funciones}.';

        // ── Enviar web · mensaje 2 (igual en ambas variantes) ──
        $web2 = 'Si os {gusta|ha gustado}, me lo {decís|comentáis} y os {comento|explico|cuento} más sobre {cómo funciona|el funcionamiento de} mi plataforma (Roomlyz). {Os pondría|Pondríamos|Os registraría} *un dominio propio* para el alojamiento, por ejemplo: [DOMINIO], que {no está registrado|está libre|está disponible}. ✅'."\n\n".'Si no os {gusta|encaja|interesa} o no os hace falta, me lo {decís|comentáis} igualmente y la {elimino|borro|quito del sistema}. Sin{ ningún| ningún tipo de} compromiso. {😉|😊|👍|🙂}';

        // ── Presentación · mensaje 1 (igual en ambas variantes) ──
        $pre1 = '{Me voy a presentar que todavía no me he presentado|Me presento, que todavía no lo he hecho}, soy Javi, CEO de Roomlyz.com.'."\n\n".'La {página web|web|nueva web} como {habréis podido ver|habréis visto|habéis visto} es muy completa, os incluye: vuestro propio dominio, alojamiento, adaptación a 7 idiomas (Italiano, Inglés, Español, Francés, Alemán, Neerlandés y Portugués), {reseñas|opiniones|valoraciones} reales de vuestros huéspedes, {email|correo} personalizado nombre@vuestrodominio.com, estadísticas y Optimización SEO avanzada, entre {otras|muchas otras} {funciones|cosas}.';

        // ── Presentación · mensaje 2 (lleva imagen del precio; igual en ambas) ──
        $pre2 = '{Doy|Tenéis} *14 DÍAS DE PRUEBA GRATIS*, {sin necesidad de poner tarjeta|sin meter tarjeta}. Si no os interesa, {sin problema|no pasa nada|no os preocupéis}, la {borro|elimino|quito del sistema}, ya os lo {comenté|dije}, {sin ningún tipo de compromiso|sin compromiso|sin ningún compromiso}.'."\n\n".'El precio, tal y como os lo {adjunto|dejo|pongo} en la imagen, {son|serían} *29€ al mes* {con el IVA ya incluido|(IVA incluido)}. *{NO HAY PERMANENCIA|SIN PERMANENCIA}*. {Cancelad|Podéis cancelar|Podréis cancelar} cuando {os apetezca|queráis} sin problema ni ataduras. Además, {también tenemos|tenemos también} {opción|la opción} de pago anual que {son|serían|tiene un coste de} *290€ al año* {con el IVA ya incluido|(IVA incluido)}, es decir, que {tenéis|tendríais|conseguiríais|conseguís} *DOS MESES GRATIS*. 🥰';

        $mk = fn (string $nobooking, string $booking, bool $price = false) => [
            'price_image' => $price,
            'price_text' => self::DEFAULT_PRICE_TEXT,
            'variants' => ['nobooking' => $nobooking, 'booking' => $booking],
        ];

        return [
            ['name' => 'SALUDO INICIAL', 'messages' => [
                $mk($saludo, $saludo),
            ]],
            ['name' => 'ENVIAR WEB', 'messages' => [
                $mk($web1_nobooking, $web1_booking),
                $mk($web2, $web2),
            ]],
            ['name' => 'PRESENTACIÓN E INFORMACIÓN', 'messages' => [
                $mk($pre1, $pre1),
                $mk($pre2, $pre2, true),
            ]],
        ];
    }
}
