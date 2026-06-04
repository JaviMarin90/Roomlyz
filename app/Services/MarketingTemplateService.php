<?php

namespace App\Services;

/**
 * Textos de outreach (marketing) editables desde Ajustes.
 *
 * Estructura guardada en el setting "marketing_steps" (JSON):
 *   [ { name, messages: [ { price_image, variants: { "tipo|trato": spintax } } ] } ]
 *   - tipo:  ficha (sin dominio) | expirado (dominio caducado, recuperación)
 *   - trato: vosotros | tu
 *
 * Límite: 5 mensajes en total (uno por punto del embudo de outreach).
 * Placeholders: [HOTEL] [DOMINIO] [URL] [N] [N1] [SALUDO] [saludo].
 * Spintax {a|b|c}: cada grupo se sustituye por una alternativa al azar.
 */
class MarketingTemplateService
{
    /** Máximo de mensajes en total (= puntos del embudo). */
    public const MAX_MESSAGES = 5;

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
            return $raw;
        }

        return $this->defaultSteps();
    }

    /** Clave de variante a partir del estado del hotel. */
    public function variantKey(bool $recovery, string $treatment): string
    {
        $tipo = $recovery ? 'expirado' : 'ficha';
        $trato = $treatment === 'tu' ? 'tu' : 'vosotros';

        return $tipo.'|'.$trato;
    }

    /**
     * Texto de la variante pedida con fallback: si está vacía, prueba el otro
     * tipo con el mismo trato y, por último, cualquier variante no vacía.
     */
    public function resolveVariant(array $message, string $key): string
    {
        $variants = $message['variants'] ?? [];
        if (! empty($variants[$key])) {
            return (string) $variants[$key];
        }

        [, $trato] = array_pad(explode('|', $key), 2, 'vosotros');
        foreach (['ficha|'.$trato, 'expirado|'.$trato] as $k) {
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

    /** Sustituye placeholders y resuelve el spintax a una versión concreta. */
    public function render(string $template, array $ctx): string
    {
        $repl = [
            '[HOTEL]' => $ctx['hotel'] ?? '[NOMBRE DEL ALOJAMIENTO]',
            '[DOMINIO]' => $ctx['domain'] ?? '[DOMINIO PROPIO]',
            '[URL]' => $ctx['url'] ?? 'tu-web.roomlyz.com',
            '[N]' => (string) ($ctx['n'] ?? ''),
            '[N1]' => (string) ($ctx['n1'] ?? ''),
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
     * Seed inicial: los textos que estaban hardcodeados, pasados a placeholders y
     * a la estructura nueva. 5 mensajes exactos (Saludo×1, Enviar web×2, Presentación×2).
     * Javi los ve ya cargados en Ajustes y los edita a su gusto.
     */
    public function defaultSteps(): array
    {
        $head = ":\n\n👉 https://[URL]\n\n";

        // ── Saludo (no depende de tipo/trato; misma variante en las 4) ──
        $saludo = '{[SALUDO]|Hola|Hola, muy buenas|Hola, [saludo]}{. 🤗|. 😇|. 😊|. 🙂|.} ¿{Hablo con|Es este el teléfono de contacto de|Este es el contacto de|Este es el WhatsApp de|Es este el WhatsApp de|Es este el contacto de} [HOTEL]?';

        // ── Enviar web · mensaje 1 ──
        $web1_ficha_vos = '{¡Perfecto!|¡Genial!} {🤗|😊|🙂} Os {escribo|contacto|escribo este WhatsApp} porque *{os he creado|os he preparado|os he diseñado|os he dejado lista} una {página web nueva|nueva página web}* para [HOTEL]'.$head.'{Es una pena|Da rabia|Es una lástima} que con esa {valoración|puntuación|nota} tan alta que tenéis en {Booking y Google}, no tengáis una {buena web|buena página web|web en condiciones|página web decente}. La web que {yo os he creado|os he preparado|os he montado} ha quedado {muy|súper} completa, con {toda la|la} información del alojamiento, {con vuestras fotos|vuestras mejores fotos|vuestra galería de imágenes}, con {opiniones reales|reseñas reales|comentarios reales} de vuestros huéspedes y disponible en 7 idiomas, entre {muchas otras cosas|otras muchas funciones}.';
        $web1_ficha_tu = '{¡Perfecto!|¡Genial!} {🤗|😊|🙂} Te {escribo|contacto|escribo este WhatsApp} porque *{he creado|he preparado|he diseñado} una {página web nueva|nueva página web}* para [HOTEL]'.$head.'{Es una pena|Da rabia|Es una lástima} que con esa {valoración|puntuación|nota} tan alta que tienes en {Booking y Google}, no tengas una {buena web|buena página web|web en condiciones|página web decente}. La web que {yo he creado|he preparado|he montado} ha quedado {muy|súper} completa, con {toda la|la} información del alojamiento, {con sus fotos|las mejores fotos|una gran galería de imágenes}, con {opiniones reales|reseñas reales|comentarios reales} de los huéspedes y disponible en 7 idiomas, entre {muchas otras cosas|otras muchas funciones}.';
        $web1_exp_vos = '{¡Perfecto!|¡Genial!} {🤗|😊|🙂} Os {escribo|contacto|escribo este WhatsApp} {ya que|porque} {os he creado|os he preparado|os he diseñado|os he dejado lista} una {página web nueva|nueva página web} para [HOTEL]'.$head.'{Es que he visto|El motivo es|He visto|Es que he comprobado} que {vuestro|el} dominio que teníais {caducó|ha caducado|está expirado|expiró} ([DOMINIO]). Yo {podría recuperarlo|os ayudaría a recuperarlo|puedo recuperarlo|lo podría recuperar} y dejar la web nueva que he {creado|diseñado|preparado} {en|bajo} {el|vuestro} dominio de siempre. {🤗|😇|😊|🙂|😉}';
        $web1_exp_tu = '{¡Perfecto!|¡Genial!} {🤗|😊|🙂} Te {escribo|contacto|escribo este WhatsApp} {ya que|porque} {he creado|he preparado|he diseñado} una {página web nueva|nueva página web} para [HOTEL]'.$head.'{Es que he visto|El motivo es|He visto|Es que he comprobado} que el dominio que tenías {caducó|ha caducado|está expirado|expiró} ([DOMINIO]). Yo {podría recuperarlo|te ayudaría a recuperarlo|puedo recuperarlo|lo podría recuperar} y dejar la web nueva que he {creado|diseñado|preparado} {en|bajo} {el|tu} dominio de siempre. {🤗|😇|😊|🙂|😉}';

        // ── Enviar web · mensaje 2 ──
        $web2_ficha_vos = 'Si os {gusta|ha gustado}, me lo {decís|comentáis} y os {comento|explico|cuento} más sobre {cómo funciona|el funcionamiento de} mi plataforma (Roomlyz). {Os pondría|Pondríamos|Os registraría} *un dominio propio* para el alojamiento, por ejemplo: [DOMINIO], que {no está registrado|está libre|está disponible}. ✅'."\n\n".'Si no os {gusta|encaja|interesa} o no os hace falta, me lo {decís|comentáis} igualmente y la {elimino|borro|quito del sistema}. Sin{ ningún| ningún tipo de} compromiso. {😉|😊|👍|🙂}';
        $web2_ficha_tu = 'Si te {gusta|ha gustado}, me lo {dices|comentas} y te {comento|explico|cuento} más sobre {cómo funciona|el funcionamiento de} mi plataforma (Roomlyz). {Te pondría|Pondríamos|Te registraría} *un dominio propio* para el alojamiento, por ejemplo: [DOMINIO], que {no está registrado|está libre|está disponible}. ✅'."\n\n".'Si no te {gusta|encaja|interesa} o no te hace falta, me lo {dices|comentas} igualmente y la {elimino|borro|quito del sistema}. Sin{ ningún| ningún tipo de} compromiso. {😉|😊|👍|🙂}';
        $web2_exp_vos = '{Es una pena|Da rabia|Es una lástima} que con esa {valoración|puntuación|nota} tan alta que tenéis en {Booking y Google}, no tengáis una {buena web|buena página web|web en condiciones|página web decente}. La web que {yo os he creado|os he preparado|os he montado} ha quedado {muy|súper} completa, con {toda la|la} información del alojamiento, {con vuestras fotos|vuestras mejores fotos|vuestra galería de imágenes}, con {opiniones reales|reseñas reales|comentarios reales} de vuestros huéspedes y disponible en 7 idiomas, entre {muchas otras cosas|otras muchas funciones}.'."\n\n".'Si os {gusta|ha gustado}, me lo {decís|comentáis} y os {comento|explico|cuento} más sobre {cómo funciona|el funcionamiento de} mi plataforma (Roomlyz). Si por el contrario no os {gusta|encaja} o no os hace falta, me lo {decís|comentáis} igualmente y la {elimino|borro|quito del sistema}. Sin{ ningún| ningún tipo de} compromiso. {😉|😊|👍|🙂}';
        $web2_exp_tu = '{Es una pena|Da rabia|Es una lástima} que con esa {valoración|puntuación|nota} tan alta que tienes en {Booking y Google}, no tengas una {buena web|buena página web|web en condiciones|página web decente}. La web que {yo he creado|he preparado|he montado} ha quedado {muy|súper} completa, con {toda la|la} información del alojamiento, {con sus fotos|las mejores fotos|una gran galería de imágenes}, con {opiniones reales|reseñas reales|comentarios reales} de los huéspedes y disponible en 7 idiomas, entre {muchas otras cosas|otras muchas funciones}.'."\n\n".'Si te {gusta|ha gustado}, me lo {dices|comentas} y te {comento|explico|cuento} más sobre {cómo funciona|el funcionamiento de} mi plataforma (Roomlyz). Si por el contrario no te {gusta|encaja} o no te hace falta, me lo {dices|comentas} igualmente y la {elimino|borro|quito del sistema}. Sin{ ningún| ningún tipo de} compromiso. {😉|😊|👍|🙂}';

        // ── Presentación · mensaje 1 (mismo texto para ficha y expirado) ──
        $pre1_vos = '{Me voy a presentar que todavía no me he presentado|Me presento, que todavía no lo he hecho}, soy Javi, CEO de Roomlyz.com, en el que ya contamos con [N] alojamientos ([N1] si os animáis con el vuestro 😜) en {menos de|apenas} 1 mes desde que lancé {el|este} servicio.'."\n\n".'La {página web|web|nueva web} como {habréis podido ver|habréis visto|habéis visto} es muy completa, os incluye: vuestro propio dominio, alojamiento, adaptación a 7 idiomas (Italiano, Inglés, Español, Francés, Alemán, Neerlandés y Portugués), {reseñas|opiniones|valoraciones} reales de vuestros huéspedes, {email|correo} personalizado nombre@vuestrodominio.com, estadísticas y Optimización SEO avanzada, entre {otras|muchas otras} {funciones|cosas}.';
        $pre1_tu = '{Me voy a presentar que todavía no me he presentado|Me presento, que todavía no lo he hecho}, soy Javi, CEO de Roomlyz.com, en el que ya contamos con [N] alojamientos ([N1] si te animas con el tuyo 😜) en {menos de|apenas} 1 mes desde que lancé {el|este} servicio.'."\n\n".'La {página web|web|nueva web} como {habrás podido ver|habrás visto|has visto} es muy completa, te incluye: tu propio dominio, alojamiento, adaptación a 7 idiomas (Italiano, Inglés, Español, Francés, Alemán, Neerlandés y Portugués), {reseñas|opiniones|valoraciones} reales de tus huéspedes, {email|correo} personalizado nombre@tudominio.com, estadísticas y Optimización SEO avanzada, entre {otras|muchas otras} {funciones|cosas}.';

        // ── Presentación · mensaje 2 (lleva imagen del precio) ──
        $pre2_vos = '{Doy|Tenéis} *14 DÍAS DE PRUEBA GRATIS*, {sin necesidad de poner tarjeta|sin meter tarjeta}. Si no os interesa, {sin problema|no pasa nada|no os preocupéis}, la {borro|elimino|quito del sistema}, ya os lo {comenté|dije}, {sin ningún tipo de compromiso|sin compromiso|sin ningún compromiso}.'."\n\n".'El precio, tal y como os lo {adjunto|dejo|pongo} en la imagen, {son|serían} *29€ al mes* {con el IVA ya incluido|(IVA incluido)}. *{NO HAY PERMANENCIA|SIN PERMANENCIA}*. {Cancelad|Podéis cancelar|Podréis cancelar} cuando {os apetezca|queráis} sin problema ni ataduras. Además, {también tenemos|tenemos también} {opción|la opción} de pago anual que {son|serían|tiene un coste de} *290€ al año* {con el IVA ya incluido|(IVA incluido)}, es decir, que {tenéis|tendríais|conseguiríais|conseguís} *DOS MESES GRATIS*. 🥰';
        $pre2_tu = '{Doy|Tienes} *14 DÍAS DE PRUEBA GRATIS*, {sin necesidad de poner tarjeta|sin meter tarjeta}. Si no te interesa, {sin problema|no pasa nada|no te preocupes}, la {borro|elimino|quito del sistema}, ya te lo {comenté|dije}, {sin ningún tipo de compromiso|sin compromiso|sin ningún compromiso}.'."\n\n".'El precio, tal y como te lo {adjunto|dejo|pongo} en la imagen, {son|serían} *29€ al mes* {con el IVA ya incluido|(IVA incluido)}. *{NO HAY PERMANENCIA|SIN PERMANENCIA}*. {Cancela|Puedes cancelar|Podrás cancelar} cuando {te apetezca|quieras} sin problema ni ataduras. Además, {también tenemos|tenemos también} {opción|la opción} de pago anual que {son|serían|tiene un coste de} *290€ al año* {con el IVA ya incluido|(IVA incluido)}, es decir, que {tienes|tendrías|conseguirías|consigues} *DOS MESES GRATIS*. 🥰';

        return [
            [
                'name' => 'SALUDO INICIAL',
                'messages' => [
                    ['price_image' => false, 'variants' => [
                        'ficha|vosotros' => $saludo, 'ficha|tu' => $saludo,
                        'expirado|vosotros' => $saludo, 'expirado|tu' => $saludo,
                    ]],
                ],
            ],
            [
                'name' => 'ENVIAR WEB',
                'messages' => [
                    ['price_image' => false, 'variants' => [
                        'ficha|vosotros' => $web1_ficha_vos, 'ficha|tu' => $web1_ficha_tu,
                        'expirado|vosotros' => $web1_exp_vos, 'expirado|tu' => $web1_exp_tu,
                    ]],
                    ['price_image' => false, 'variants' => [
                        'ficha|vosotros' => $web2_ficha_vos, 'ficha|tu' => $web2_ficha_tu,
                        'expirado|vosotros' => $web2_exp_vos, 'expirado|tu' => $web2_exp_tu,
                    ]],
                ],
            ],
            [
                'name' => 'PRESENTACIÓN E INFORMACIÓN',
                'messages' => [
                    ['price_image' => false, 'variants' => [
                        'ficha|vosotros' => $pre1_vos, 'ficha|tu' => $pre1_tu,
                        'expirado|vosotros' => $pre1_vos, 'expirado|tu' => $pre1_tu,
                    ]],
                    ['price_image' => true, 'variants' => [
                        'ficha|vosotros' => $pre2_vos, 'ficha|tu' => $pre2_tu,
                        'expirado|vosotros' => $pre2_vos, 'expirado|tu' => $pre2_tu,
                    ]],
                ],
            ],
        ];
    }
}
