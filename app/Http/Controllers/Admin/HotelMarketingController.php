<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelMarketing;
use App\Models\User;
use App\Services\AuditService;
use App\Services\HotelOnboardingService;
use App\Services\MarketingTemplateService;
use App\Services\OpenAiService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Seccion "Marketing" de cada hotel: embudo de outreach por mensajes. Los pasos
 * y textos (spintax) se definen en Ajustes (MarketingTemplateService); aqui solo
 * se resuelven con los datos del hotel y se guarda el estado de cada mensaje en
 * hotel_marketing. Al marcar un mensaje enviado/contestado se sincroniza el Outreach.
 */
class HotelMarketingController extends Controller
{
    public function __construct(
        private OpenAiService $openai,
        private MarketingTemplateService $tpl,
        private HotelOnboardingService $onboarding,
    ) {
    }

    public function show(Hotel $hotel)
    {
        // Acceso del propietario: se genera/completa al vuelo (hoteles antiguos sin
        // owner o sin copia de contraseña), sin email. Así [USER]/[PASSWORD] funcionan.
        $owner = $this->onboarding->ensureCredentials($hotel);

        $marketing = HotelMarketing::firstOrNew(['hotel_id' => $hotel->id]);

        // Primera vez (sin fila guardada): fija el idioma de salida según el TLD del
        // dominio propio y lo PERSISTE, para que se recuerde aunque luego solo se
        // marque un mensaje (que no toca el idioma de salida).
        if (! $marketing->exists) {
            $marketing->input_lang = $marketing->input_lang ?: 'es';
            $marketing->output_lang = $this->defaultOutputLang($hotel);
            $marketing->save();
        }

        $fields = array_merge($this->defaultFields($hotel), (array) ($marketing->fields ?? []));
        $savedSteps = (array) ($marketing->steps ?? []);

        $variantKey = $this->tpl->variantKey((bool) ($fields['booking'] ?? false));
        $ctx = $this->context($hotel, $fields);

        $outputLang = $marketing->output_lang;

        // Pasos con sus mensajes ya resueltos (texto guardado si lo hay, si no el base spintax).
        $steps = [];
        $orderedKeys = [];
        foreach ($this->tpl->steps() as $s => $step) {
            $messages = [];
            foreach (($step['messages'] ?? []) as $m => $message) {
                $key = $s.':'.$m;
                $orderedKeys[] = $key;
                $st = $savedSteps[$key] ?? [];
                $base = $this->tpl->render($this->tpl->resolveVariant($message, $variantKey), $ctx);
                $messages[] = [
                    'key' => $key,
                    'left' => ($st['text'] ?? '') !== '' ? $st['text'] : $base,
                    'right' => $st['right'] ?? '',
                    'status' => $st['status'] ?? 'none',
                    'price_image' => ! empty($message['price_image']),
                    'price_text' => trim((string) ($message['price_text'] ?? '')) ?: MarketingTemplateService::DEFAULT_PRICE_TEXT,
                ];
            }
            $steps[] = ['name' => $step['name'] ?? ('Paso '.($s + 1)), 'messages' => $messages];
        }

        return view('admin.hotels.marketing.show', [
            'hotel' => $hotel,
            'owner' => $owner,
            'flashCred' => session('flash_credentials'),
            'fields' => $fields,
            'inputLang' => $marketing->input_lang ?: 'es',
            'outputLang' => $outputLang,
            'steps' => $steps,
            'orderedKeys' => $orderedKeys,
            'locales' => config('roomlyz.locales'),
        ]);
    }

    /** Guarda los campos editables de la cabecera (Guardar). */
    public function saveFields(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'hotel_name' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'domain' => ['nullable', 'string', 'max:191'],
            'booking' => ['nullable', 'boolean'],
        ]);

        // El teléfono edita el del propio hotel (no es un campo de marketing).
        $phone = $data['phone'] ?? null;
        unset($data['phone']);
        if (($hotel->telefono ?? '') !== ($phone ?? '')) {
            $hotel->telefono = $phone;
            $hotel->save();
        }

        $m = HotelMarketing::firstOrNew(['hotel_id' => $hotel->id]);
        $m->fields = array_merge($this->defaultFields($hotel), $data, ['booking' => $request->boolean('booking')]);
        if (! $m->input_lang) {
            $m->input_lang = 'es';
        }
        $m->save();

        AuditService::log('hotel.marketing.fields', $hotel->id);

        return back()->with('flash_success', 'Datos de marketing guardados.');
    }

    /**
     * Marca el hotel como "NO LE INTERESA": outreach descartado, sin plan e inactivo,
     * sin caducidad de demo. Se conserva en la base de datos (con su Place ID).
     */
    public function markNotInterested(Hotel $hotel)
    {
        $hotel->update([
            'outreach_status' => 'descartado',
            'plan_activo' => 'none',
            'estado' => 'inactivo',
            'estado_set_by_admin' => true,
            'demo_expires_at' => null,
            'last_contact_at' => now(),
        ]);

        AuditService::log('hotel.marketing.not_interested', $hotel->id);

        return back()->with('flash_success', 'Hotel marcado como «NO LE INTERESA».');
    }

    /**
     * Marca el hotel como "CONTRATADO" en el CRM: outreach pasa a 'cliente' (se
     * pinta en verde). NO toca plan_activo ni estado: del cobro y la activación
     * se encarga Stripe (fuente de verdad). Solo refleja que ya es cliente.
     */
    public function markHired(Hotel $hotel)
    {
        $hotel->update([
            'outreach_status' => 'cliente',
            'last_contact_at' => now(),
        ]);

        AuditService::log('hotel.marketing.hired', $hotel->id);

        return back()->with('flash_success', 'Hotel marcado como «CONTRATADO».');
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

    /** Guarda el texto + estado de un mensaje y sincroniza el Outreach (AJAX). */
    public function saveStep(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'key' => ['required', Rule::in($this->validKeys())],
            'text' => ['nullable', 'string', 'max:5000'],
            'right' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'in:none,sent,answered'],
        ]);

        $m = HotelMarketing::firstOrNew(['hotel_id' => $hotel->id]);
        $steps = (array) $m->steps;
        $prev = $steps[$data['key']] ?? [];
        $now = now()->toIso8601String();

        $entry = [
            'text' => $data['text'] ?? '',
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

        $steps[$data['key']] = $entry;
        $m->steps = $steps;
        if (! $m->input_lang) {
            $m->input_lang = 'es';
        }
        $m->save();

        $this->syncOutreach($hotel, $data['status']);

        return response()->json(['ok' => true, 'key' => $data['key'], 'status' => $data['status']]);
    }

    /** Regenera (re-spin) el texto base de un mensaje con los datos actuales. AJAX. */
    public function regenerate(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'key' => ['required', Rule::in($this->validKeys())],
            'hotel_name' => ['nullable', 'string', 'max:150'],
            'domain' => ['nullable', 'string', 'max:191'],
            'booking' => ['nullable', 'boolean'],
        ]);

        $f = $this->buildFields($request, $hotel);
        $message = $this->messageByKey($data['key']);
        if (! $message) {
            return response()->json(['error' => 'Mensaje no encontrado.'], 404);
        }

        $variantKey = $this->tpl->variantKey((bool) ($f['booking'] ?? false));
        $left = $this->tpl->render($this->tpl->resolveVariant($message, $variantKey), $this->context($hotel, $f));

        return response()->json(['ok' => true, 'left' => $left]);
    }

    /**
     * Re-renderiza TODOS los mensajes a la variante que toque (trato + recuperación).
     * Lo usan el checkbox "Recuperación" y el select de trato. AJAX.
     * Persiste el flag de recuperación para que se recuerde al recargar.
     */
    public function template(Request $request, Hotel $hotel)
    {
        $request->validate([
            'booking' => ['nullable', 'boolean'],
            'domain' => ['nullable', 'string', 'max:191'],
        ]);

        // Persistir el flag de Booking para que se recuerde al recargar.
        $m = HotelMarketing::firstOrNew(['hotel_id' => $hotel->id]);
        $saved = array_merge($this->defaultFields($hotel), (array) ($m->fields ?? []));
        $saved['booking'] = $request->boolean('booking');
        $m->fields = $saved;
        if (! $m->input_lang) {
            $m->input_lang = 'es';
        }
        $m->save();

        $f = $this->buildFields($request, $hotel);
        $variantKey = $this->tpl->variantKey((bool) ($f['booking'] ?? false));
        $ctx = $this->context($hotel, $f);

        $texts = [];
        foreach ($this->tpl->flatMessages($this->tpl->steps()) as $item) {
            $texts[$item['key']] = $this->tpl->render($this->tpl->resolveVariant($item['message'], $variantKey), $ctx);
        }

        return response()->json(['ok' => true, 'texts' => $texts]);
    }

    /** Adapta (no traduce literal) el texto al idioma de salida con IA. AJAX. */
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

    // ─────────────────────────── helpers ───────────────────────────

    /** Claves válidas de mensaje ("s:m") según la config actual. */
    private function validKeys(): array
    {
        return array_column($this->tpl->flatMessages($this->tpl->steps()), 'key');
    }

    /** Localiza el mensaje config por su clave "s:m". */
    private function messageByKey(string $key): ?array
    {
        [$s, $m] = array_pad(explode(':', $key), 2, null);
        $steps = $this->tpl->steps();

        return $steps[(int) $s]['messages'][(int) $m] ?? null;
    }

    /** Campos efectivos: defaults + guardados + overrides del formulario. */
    private function buildFields(Request $request, Hotel $hotel): array
    {
        $m = HotelMarketing::firstOrNew(['hotel_id' => $hotel->id]);
        $f = array_merge($this->defaultFields($hotel), (array) ($m->fields ?? []));
        foreach (['hotel_name', 'domain'] as $k) {
            if ($request->filled($k)) {
                $f[$k] = $request->input($k);
            }
        }
        if ($request->has('booking')) {
            $f['booking'] = $request->boolean('booking');
        }

        return $f;
    }

    /** Contexto de placeholders para render(). */
    private function context(Hotel $hotel, array $f): array
    {
        $greet = $this->tpl->greetWord();
        // Credenciales del propietario para [USER] y [PASSWORD]. La contraseña
        // sale de initial_password (cifrada); vacía si el cliente ya la cambió.
        $owner = User::where('hotel_id', $hotel->id)->where('rol', 'hotel_owner')->first();

        return [
            'hotel' => trim($f['hotel_name'] ?? '') !== '' ? $f['hotel_name'] : '[NOMBRE DEL ALOJAMIENTO]',
            'domain' => trim($f['domain'] ?? '') !== '' ? $f['domain'] : '[DOMINIO PROPIO]',
            'url' => $this->webUrl($hotel) ?: 'tu-web.roomlyz.com',
            'user' => $owner->username ?? '',
            'password' => $owner->initial_password ?? '',
            'saludo' => $greet,
            'saludo_lower' => mb_strtolower($greet, 'UTF-8'),
        ];
    }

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
            // Dominio propio: el de producción o, si solo está reservado, el objetivo.
            'domain' => $hotel->dominio_custom ?: ($hotel->dominio_propio_objetivo ?? ''),
            // Booking por defecto: marcado si el hotel tiene una URL de Booking configurada.
            'booking' => $this->hotelHasBooking($hotel),
        ];
    }

    /** ¿El hotel tiene una URL de Booking.com configurada? */
    private function hotelHasBooking(Hotel $hotel): bool
    {
        return (\App\Support\BookingUrl::resolve($hotel)['platform'] ?? null) === 'booking';
    }

    /**
     * Idioma de salida por defecto según el TLD del dominio propio:
     * .it→it, .fr→fr, .de→de; .es y el resto (o sin dominio) → ninguno.
     */
    private function defaultOutputLang(Hotel $hotel): ?string
    {
        $domain = $hotel->dominio_custom ?: ($hotel->dominio_propio_objetivo ?? '');
        $domain = strtolower(trim($domain));
        if ($domain === '') {
            return null;
        }

        return match (true) {
            str_ends_with($domain, '.it') => 'it',
            str_ends_with($domain, '.fr') => 'fr',
            str_ends_with($domain, '.de') => 'de',
            default => null,
        };
    }

    /** URL pública donde está publicada la web del hotel (subdominio demo o dominio propio). */
    private function webUrl(Hotel $hotel): string
    {
        return $hotel->dominio_demo ?: ($hotel->dominio_custom ?: '');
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
