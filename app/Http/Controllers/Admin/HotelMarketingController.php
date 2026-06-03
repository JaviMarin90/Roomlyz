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

    public function __construct(private OpenAiService $openai)
    {
    }

    public function show(Hotel $hotel)
    {
        $marketing = HotelMarketing::firstOrNew(['hotel_id' => $hotel->id]);

        $fields = array_merge($this->defaultFields($hotel), (array) ($marketing->fields ?? []));
        $steps = (array) ($marketing->steps ?? []);

        // Acceso del propietario: se crea/regenera aquí, al preparar el envío al cliente.
        $owner = \App\Models\User::where('hotel_id', $hotel->id)->where('rol', 'hotel_owner')->first();

        return view('admin.hotels.marketing.show', [
            'hotel' => $hotel,
            'owner' => $owner,
            'flashCred' => session('flash_credentials'),
            'fields' => $fields,
            'inputLang' => $marketing->input_lang ?: 'es',
            'outputLang' => $marketing->output_lang,
            'steps' => $steps,
            'baseTemplates' => [
                'saludo' => $this->baseSaludo($fields),
                'gancho' => $this->buildGanchoParts($fields, $this->webUrl($hotel)),
                'presentacion' => $this->buildPresentacionParts($fields, $this->webUrl($hotel)),
            ],
            'stepsMeta' => [
                'saludo' => ['title' => 'Saludo inicial', 'btn' => 'Regenerar saludo', 'adapt' => 'Adaptar saludo'],
                'gancho' => ['title' => 'Enviar web', 'btn' => 'Regenerar', 'adapt' => 'Adaptar'],
                'presentacion' => ['title' => 'Presentación e información', 'btn' => 'Regenerar presentación', 'adapt' => 'Adaptar presentación'],
            ],
            'locales' => config('roomlyz.locales'),
        ]);
    }

    /** Guarda los campos editables de la cabecera (Guardar). */
    public function saveFields(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'hotel_name' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'string', 'max:191'],
            'domain' => ['nullable', 'string', 'max:191'],
            'treatment' => ['nullable', Rule::in(['tu', 'vosotros'])],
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

    /**
     * Marca el hotel como "NO LE INTERESA": outreach descartado, sin plan e inactivo,
     * sin caducidad de demo. Se conserva en la base de datos (con su Place ID) para
     * saber que ya lo contactamos y que no le interesó. No se borra.
     */
    public function markNotInterested(Hotel $hotel)
    {
        $hotel->update([
            'outreach_status' => 'descartado',
            'plan_activo' => 'none',
            'estado' => 'inactivo',
            // Fijado por el admin: el ciclo automático (trial:expire) no lo toca.
            'estado_set_by_admin' => true,
            'demo_expires_at' => null,
            // Fecha en la que se marcó como "no le interesa".
            'last_contact_at' => now(),
        ]);

        AuditService::log('hotel.marketing.not_interested', $hotel->id);

        return back()->with('flash_success', 'Hotel marcado como «NO LE INTERESA».');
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
            'left2' => ['nullable', 'string', 'max:5000'],
            'right2' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'in:none,sent,answered'],
        ]);

        $m = HotelMarketing::firstOrNew(['hotel_id' => $hotel->id]);
        $steps = (array) $m->steps;
        $prev = $steps[$data['step']] ?? [];
        $now = now()->toIso8601String();

        $entry = [
            'left' => $data['left'] ?? '',
            'right' => $data['right'] ?? '',
            'left2' => $data['left2'] ?? '',
            'right2' => $data['right2'] ?? '',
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
            'domain' => ['nullable', 'string', 'max:191'],
            'treatment' => ['nullable', Rule::in(['tu', 'vosotros'])],
            'recovery' => ['nullable', 'boolean'],
        ]);

        // Contexto: valores actuales del formulario por encima de lo guardado y los defaults.
        $m = HotelMarketing::firstOrNew(['hotel_id' => $hotel->id]);
        $f = array_merge($this->defaultFields($hotel), (array) ($m->fields ?? []));
        foreach (['hotel_name', 'domain', 'treatment'] as $k) {
            if ($request->filled($k)) {
                $f[$k] = $request->input($k);
            }
        }
        if ($request->has('recovery')) {
            $f['recovery'] = $request->boolean('recovery');
        }

        // Los tres pasos son spintax local (sin IA): una versión concreta distinta
        // cada vez. La traducción al idioma de salida se hace aparte, con "Adaptar".
        if ($data['step'] === 'saludo') {
            return response()->json(['ok' => true, 'left' => $this->buildSaludo($f), 'right' => '']);
        }

        $parts = $data['step'] === 'gancho'
            ? $this->buildGanchoParts($f, $this->webUrl($hotel))
            : $this->buildPresentacionParts($f, $this->webUrl($hotel));

        return response()->json(['ok' => true, 'left' => $parts['part1'], 'left2' => $parts['part2'], 'right' => '', 'right2' => '']);
    }

    /** Adapta (no traduce literal) el texto de la izquierda al idioma de salida. AJAX. */
    public function adapt(Request $request, Hotel $hotel)
    {
        $localesCsv = implode(',', array_keys(config('roomlyz.locales')));

        $data = $request->validate([
            'text' => ['required', 'string', 'max:5000'],
            'output_lang' => ['required', 'in:'.$localesCsv],
        ]);

        if (! $this->openai->isConfigured()) {
            return response()->json(['error' => 'OpenAI no está configurado (OPENAI_API_KEY).'], 503);
        }

        try {
            $right = $this->openai->respond($this->adaptPrompt($data['text'], $data['output_lang']), 'medium');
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
            'treatment' => ['nullable', Rule::in(['tu', 'vosotros'])],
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
        foreach (['domain', 'treatment'] as $k) {
            if ($request->filled($k)) {
                $build[$k] = $request->input($k);
            }
        }

        // El gancho y la presentación son dos partes (dos WhatsApp seguidos).
        if ($data['step'] === 'gancho' || $data['step'] === 'presentacion') {
            $parts = $data['step'] === 'gancho'
                ? $this->buildGanchoParts($build, $this->webUrl($hotel))
                : $this->buildPresentacionParts($build, $this->webUrl($hotel));

            return response()->json(['ok' => true, 'text' => $parts['part1'], 'text2' => $parts['part2']]);
        }

        return response()->json(['ok' => true, 'text' => $this->baseSaludo($build)]);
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
        return [
            'hotel_name' => $hotel->nombre ?? '',
            'phone' => $hotel->telefono ?? '',
            'email' => $hotel->email_contacto ?? '',
            // Dominio propio: el de producción o, si solo está reservado, el objetivo.
            'domain' => $hotel->dominio_custom ?: ($hotel->dominio_propio_objetivo ?? ''),
            // Trato por defecto: vosotros (informal plural, España).
            'treatment' => 'vosotros',
            'comment' => '',
            // Recuperación marcada por defecto si el hotel tiene dominio propio.
            'recovery' => (bool) $hotel->recovery_offer_enabled,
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
        return $this->buildSaludo($f);
    }

    /**
     * Construye un saludo concreto eligiendo al azar una alternativa de cada
     * grupo del spintax base (el trato se ignora aquí, lo pidió Javi). Cada
     * "Regenerar" devuelve una frase normal distinta, lista para enviar.
     */
    private function buildSaludo(array $f): string
    {
        $name = trim($f['hotel_name'] ?? '') !== '' ? $f['hotel_name'] : '[NOMBRE HOTEL]';
        $greet = $this->greetWord();                   // "Buenos días" / "Buenas tardes" / "Buenas noches"
        $greetLower = mb_strtolower($greet, 'UTF-8');   // "buenos días"

        $g1 = [$greet, 'Hola', 'Hola, muy buenas', 'Hola, '.$greetLower];
        $g2 = ['. 🤗', '. 😇', '. 😊', '. 🙂', '.'];
        $g3 = ['Hablo con', 'Es este el teléfono de contacto de', 'Este es el contacto de', 'Este es el WhatsApp de', 'Es este el WhatsApp de', 'Es este el contacto de'];

        $a = $g1[array_rand($g1)];
        $b = $g2[array_rand($g2)];
        $c = $g3[array_rand($g3)];

        return $a.$b.' ¿'.$c.' '.$name.'?';
    }

    /**
     * Resuelve un texto spintax {a|b|c}: cada grupo se sustituye por una de sus
     * alternativas al azar. Los grupos de una sola opción quedan tal cual (sin
     * llaves). No admite anidación (el spintax de marketing no la usa).
     */
    private function spin(string $text): string
    {
        return preg_replace_callback('/\{([^{}]*)\}/u', function ($m) {
            $options = explode('|', $m[1]);

            return $options[array_rand($options)];
        }, $text);
    }

    /**
     * Construye el gancho como DOS partes (se envían como dos WhatsApp seguidos).
     * Hay dos versiones según el trato (tú / vosotros). Con "Recuperación": parte
     * 1 = bloque del dominio caducado, parte 2 = pitch de la web. Sin recuperación:
     * parte 1 = pitch, parte 2 = vacía (no hay bloque de dominio).
     * Devuelve ['part1' => ..., 'part2' => ...].
     */
    private function buildGanchoParts(array $f, string $webUrl): array
    {
        $name = trim($f['hotel_name'] ?? '') !== '' ? $f['hotel_name'] : '[NOMBRE DEL ALOJAMIENTO]';
        $url = trim($webUrl) !== '' ? $webUrl : 'tu-web.roomlyz.com';
        $domain = trim($f['domain'] ?? '') !== '' ? $f['domain'] : '[DOMINIO PROPIO]';
        $head = ":\n\n👉 https://".$url."\n\n";

        if (($f['treatment'] ?? 'vosotros') === 'tu') {
            // Trato de tú (singular)
            $block1 = '{¡Perfecto!|¡Genial!} {🤗|😊|🙂} Te {escribo|contacto|escribo este WhatsApp} {ya que|porque} {he creado|he preparado|he diseñado} una {página web nueva|nueva página web} para '.$name.$head.'{Es que he visto|El motivo es|He visto|Es que he comprobado} que el dominio que tenías {caducó|ha caducado|está expirado|expiró} ('.$domain.'). Yo {podría recuperarlo|te ayudaría a recuperarlo|puedo recuperarlo|lo podría recuperar} y dejar la web nueva que he {creado|diseñado|preparado} {en|bajo} {el|tu} dominio de siempre. {🤗|😇|😊|🙂|😉}';
            $block2 = '{Es una pena|Da rabia|Es una lástima} que con esa {valoración|puntuación|nota} tan alta que tienes en {Booking y Google}, no tengas una {buena web|buena página web|web en condiciones|página web decente}. La web que {yo he creado|he preparado|he montado} ha quedado {muy|súper} completa, con {toda la|la} información del alojamiento, {con sus fotos|las mejores fotos|una gran galería de imágenes}, con {opiniones reales|reseñas reales|comentarios reales} de los huéspedes y disponible en 7 idiomas, entre {muchas otras cosas|otras muchas funciones}.'."\n\n".'Si te {gusta|ha gustado}, me lo {dices|comentas} y te {comento|explico|cuento} más sobre {cómo funciona|el funcionamiento de} mi plataforma (Roomlyz). Si por el contrario no te {gusta|encaja} o no te hace falta, me lo {dices|comentas} igualmente y la {elimino|borro|quito del sistema}. Sin{ ningún| ningún tipo de} compromiso. {😉|😊|👍|🙂}';
            // Sin recuperación: parte 1 (saludo + enlace + pitch) y parte 2 (cierre).
            $noRec1 = '{¡Perfecto!|¡Genial!} {🤗|😊|🙂} Te {escribo|contacto|escribo este WhatsApp} porque *{he creado|he preparado|he diseñado} una {página web nueva|nueva página web}* para '.$name.$head.'{Es una pena|Da rabia|Es una lástima} que con esa {valoración|puntuación|nota} tan alta que tienes en {Booking y Google}, no tengas una {buena web|buena página web|web en condiciones|página web decente}. La web que {yo he creado|he preparado|he montado} ha quedado {muy|súper} completa, con {toda la|la} información del alojamiento, {con sus fotos|las mejores fotos|una gran galería de imágenes}, con {opiniones reales|reseñas reales|comentarios reales} de los huéspedes y disponible en 7 idiomas, entre {muchas otras cosas|otras muchas funciones}.';
            $noRec2 = 'Si te {gusta|ha gustado}, me lo {dices|comentas} y te {comento|explico|cuento} más sobre {cómo funciona|el funcionamiento de} mi plataforma (Roomlyz). {Te pondría|Pondríamos|Te registraría} *un dominio propio* para el alojamiento, por ejemplo: '.$domain.', que {no está registrado|está libre|está disponible}. ✅'."\n\n".'Si no te {gusta|encaja|interesa} o no te hace falta, me lo {dices|comentas} igualmente y la {elimino|borro|quito del sistema}. Sin{ ningún| ningún tipo de} compromiso. {😉|😊|👍|🙂}';
        } else {
            // Trato de vosotros (plural)
            $block1 = '{¡Perfecto!|¡Genial!} {🤗|😊|🙂} Os {escribo|contacto|escribo este WhatsApp} {ya que|porque} {os he creado|os he preparado|os he diseñado|os he dejado lista} una {página web nueva|nueva página web} para '.$name.$head.'{Es que he visto|El motivo es|He visto|Es que he comprobado} que {vuestro|el} dominio que teníais {caducó|ha caducado|está expirado|expiró} ('.$domain.'). Yo {podría recuperarlo|os ayudaría a recuperarlo|puedo recuperarlo|lo podría recuperar} y dejar la web nueva que he {creado|diseñado|preparado} {en|bajo} {el|vuestro} dominio de siempre. {🤗|😇|😊|🙂|😉}';
            $block2 = '{Es una pena|Da rabia|Es una lástima} que con esa {valoración|puntuación|nota} tan alta que tenéis en {Booking y Google}, no tengáis una {buena web|buena página web|web en condiciones|página web decente}. La web que {yo os he creado|os he preparado|os he montado} ha quedado {muy|súper} completa, con {toda la|la} información del alojamiento, {con vuestras fotos|vuestras mejores fotos|vuestra galería de imágenes}, con {opiniones reales|reseñas reales|comentarios reales} de vuestros huéspedes y disponible en 7 idiomas, entre {muchas otras cosas|otras muchas funciones}.'."\n\n".'Si os {gusta|ha gustado}, me lo {decís|comentáis} y os {comento|explico|cuento} más sobre {cómo funciona|el funcionamiento de} mi plataforma (Roomlyz). Si por el contrario no os {gusta|encaja} o no os hace falta, me lo {decís|comentáis} igualmente y la {elimino|borro|quito del sistema}. Sin{ ningún| ningún tipo de} compromiso. {😉|😊|👍|🙂}';
            // Sin recuperación: parte 1 (saludo + enlace + pitch) y parte 2 (cierre).
            $noRec1 = '{¡Perfecto!|¡Genial!} {🤗|😊|🙂} Os {escribo|contacto|escribo este WhatsApp} porque *{os he creado|os he preparado|os he diseñado|os he dejado lista} una {página web nueva|nueva página web}* para '.$name.$head.'{Es una pena|Da rabia|Es una lástima} que con esa {valoración|puntuación|nota} tan alta que tenéis en {Booking y Google}, no tengáis una {buena web|buena página web|web en condiciones|página web decente}. La web que {yo os he creado|os he preparado|os he montado} ha quedado {muy|súper} completa, con {toda la|la} información del alojamiento, {con vuestras fotos|vuestras mejores fotos|vuestra galería de imágenes}, con {opiniones reales|reseñas reales|comentarios reales} de vuestros huéspedes y disponible en 7 idiomas, entre {muchas otras cosas|otras muchas funciones}.';
            $noRec2 = 'Si os {gusta|ha gustado}, me lo {decís|comentáis} y os {comento|explico|cuento} más sobre {cómo funciona|el funcionamiento de} mi plataforma (Roomlyz). {Os pondría|Pondríamos|Os registraría} *un dominio propio* para el alojamiento, por ejemplo: '.$domain.', que {no está registrado|está libre|está disponible}. ✅'."\n\n".'Si no os {gusta|encaja|interesa} o no os hace falta, me lo {decís|comentáis} igualmente y la {elimino|borro|quito del sistema}. Sin{ ningún| ningún tipo de} compromiso. {😉|😊|👍|🙂}';
        }

        // Sin recuperación: dos mensajes (presentación con enlace + cierre).
        if (empty($f['recovery'])) {
            return ['part1' => trim($this->spin($noRec1)), 'part2' => trim($this->spin($noRec2))];
        }

        // Con recuperación: parte 1 = bloque del dominio caducado, parte 2 = pitch.
        return [
            'part1' => trim($this->spin($block1)),
            'part2' => trim($this->spin($block2)),
        ];
    }

    /**
     * Construye la presentación como DOS partes (dos WhatsApp seguidos), con
     * versión tú / vosotros. Sustituye el subdominio (premium y /basic/) y un
     * número de alojamientos aleatorio (140-190) + ese número +1.
     * Devuelve ['part1' => ..., 'part2' => ...].
     */
    private function buildPresentacionParts(array $f, string $webUrl): array
    {
        $url = trim($webUrl) !== '' ? $webUrl : 'tu-web.roomlyz.com';
        $n = random_int(140, 190);
        $n1 = $n + 1;

        if (($f['treatment'] ?? 'vosotros') === 'tu') {
            // Trato de tú (singular)
            $part1 = '{Me voy a presentar que todavía no me he presentado|Me presento, que todavía no lo he hecho}, soy Javi, CEO de Roomlyz.com, en el que ya contamos con '.$n.' alojamientos ('.$n1.' si te animas con el tuyo 😜) en {menos de|apenas} 1 mes desde que lancé {el|este} servicio.'."\n\n".'La {página web|web|nueva web} como {habrás podido ver|habrás visto|has visto} es muy completa, te incluye: tu propio dominio, que en este caso recuperaríamos el tuyo anterior, alojamiento, adaptación a 7 idiomas (Italiano, Inglés, Español, Francés, Alemán, Neerlandés y Portugués), {reseñas|opiniones|valoraciones} reales de tus huéspedes, {email|correo} personalizado nombre@tudominio.com, estadísticas y Optimización SEO avanzada, entre {otras|muchas otras} {funciones|cosas}.';
            $part2 = '{Doy|Tienes} *14 DÍAS DE PRUEBA GRATIS*, {sin necesidad de poner tarjeta|sin meter tarjeta}. Si no te interesa, {sin problema|no pasa nada|no te preocupes}, la {borro|elimino|quito del sistema}, ya te lo {comenté|dije}, {sin ningún tipo de compromiso|sin compromiso|sin ningún compromiso}.'."\n\n".'El precio, tal y como te lo {adjunto|dejo|pongo} en la imagen, {son|serían} *29€ al mes* {con el IVA ya incluido|(IVA incluido)}. *{NO HAY PERMANENCIA|SIN PERMANENCIA}*. {Cancela|Puedes cancelar|Podrás cancelar} cuando {te apetezca|quieras} sin problema ni ataduras. Además, {también tenemos|tenemos también} {opción|la opción} de pago anual que {son|serían|tiene un coste de} *290€ al año* {con el IVA ya incluido|(IVA incluido)}, es decir, que {tienes|tendrías|conseguirías|consigues} *DOS MESES GRATIS*. 🥰';
        } else {
            // Trato de vosotros (plural)
            $part1 = '{Me voy a presentar que todavía no me he presentado|Me presento, que todavía no lo he hecho}, soy Javi, CEO de Roomlyz.com, en el que ya contamos con '.$n.' alojamientos ('.$n1.' si os animáis con el vuestro 😜) en {menos de|apenas} 1 mes desde que lancé {el|este} servicio.'."\n\n".'La {página web|web|nueva web} como {habréis podido ver|habréis visto|habéis visto} es muy completa, os incluye: vuestro propio dominio, que en este caso recuperaríamos el vuestro anterior, alojamiento, adaptación a 7 idiomas (Italiano, Inglés, Español, Francés, Alemán, Neerlandés y Portugués), {reseñas|opiniones|valoraciones} reales de vuestros huéspedes, {email|correo} personalizado nombre@vuestrodominio.com, estadísticas y Optimización SEO avanzada, entre {otras|muchas otras} {funciones|cosas}.';
            $part2 = '{Doy|Tenéis} *14 DÍAS DE PRUEBA GRATIS*, {sin necesidad de poner tarjeta|sin meter tarjeta}. Si no os interesa, {sin problema|no pasa nada|no os preocupéis}, la {borro|elimino|quito del sistema}, ya os lo {comenté|dije}, {sin ningún tipo de compromiso|sin compromiso|sin ningún compromiso}.'."\n\n".'El precio, tal y como os lo {adjunto|dejo|pongo} en la imagen, {son|serían} *29€ al mes* {con el IVA ya incluido|(IVA incluido)}. *{NO HAY PERMANENCIA|SIN PERMANENCIA}*. {Cancelad|Podéis cancelar|Podréis cancelar} cuando {os apetezca|queráis} sin problema ni ataduras. Además, {también tenemos|tenemos también} {opción|la opción} de pago anual que {son|serían|tiene un coste de} *290€ al año* {con el IVA ya incluido|(IVA incluido)}, es decir, que {tenéis|tendríais|conseguiríais|conseguís} *DOS MESES GRATIS*. 🥰';
        }

        return ['part1' => trim($this->spin($part1)), 'part2' => trim($this->spin($part2))];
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

    private function adaptPrompt(string $text, string $to): string
    {
        $T = $this->langName($to);

        return <<<P
Adapta el siguiente mensaje al {$T}, manteniendo el mismo tono cercano y natural, los emojis y el sentido. No lo traduzcas de forma literal: que suene como lo diría un nativo. Devuelve solo el mensaje adaptado, sin comillas ni explicaciones.

Mensaje:
{$text}
P;
    }
}
