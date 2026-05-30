<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelContent;
use App\Services\AuditService;
use App\Services\DraftService;
use App\Services\HotelImageService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Editor de "Mi web" del panel del propietario.
 *
 * Diferencias clave con WebEditorController (admin):
 *   - El cliente solo ve UN idioma (su idioma_panel o idioma_default del hotel),
 *     no las pestañas multi-idioma.
 *   - El cliente NO publica al momento: cada save crea un ContentDraft pendiente
 *     que el admin tiene que aprobar desde /cambios-pendientes.
 *   - Las secciones premium están bloqueadas con candado si el hotel es basic.
 *   - Sin botón IA de descripción (solo el admin tiene acceso para no quemar tokens).
 *   - El plan que se edita es el PLAN ACTUAL del hotel (basic o premium). Si el hotel
 *     está en demo, edita el premium (que es lo que se le enseña).
 */
class ClientWebEditorController extends Controller
{
    public function __construct(
        private DraftService $drafts,
        private HotelImageService $images,
    ) {
    }

    /**
     * Devuelve la galeria efectiva que ve el cliente: pending_gallery si tiene
     * cambios sin aprobar, si no, la galeria publicada del HotelContent.
     */
    private function effectiveGallery(Hotel $hotel, ?HotelContent $content): array
    {
        if (is_array($hotel->pending_gallery) && ! empty($hotel->pending_gallery)) {
            return array_values($hotel->pending_gallery);
        }
        if ($content && is_array($content->galeria_fotos)) {
            return array_values($content->galeria_fotos);
        }
        return [];
    }

    /**
     * Sube una imagen a la galeria del hotel.
     * Las imagenes se almacenan inmediatamente en disco pero NO se publican:
     * van a hotels.pending_gallery hasta que el admin apruebe el draft.
     */
    public function galleryUpload(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;

        $request->validate([
            'file' => ['required', 'file', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
        ]);

        $plan = $this->planForHotel($hotel);
        $locale = $hotel->idioma_default ?? 'es';
        $content = HotelContent::firstOrNew([
            'hotel_id' => $hotel->id, 'plan' => $plan, 'idioma' => $locale,
        ]);

        $current = $this->effectiveGallery($hotel, $content);
        $max = $plan === 'basic' ? 5 : 100;

        if (count($current) >= $max) {
            return response()->json(['error' => "Has alcanzado el limite de {$max} fotos para tu plan."], 422);
        }

        $stored = $this->images->store($hotel, $request->file('file'));
        $current[] = ['path' => basename($stored)];

        $hotel->update(['pending_gallery' => $current]);

        return response()->json([
            'gallery' => $this->galleryPayload($content, $current),
            'count' => count($current),
            'max' => $max,
        ]);
    }

    public function galleryDelete(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;

        $request->validate([
            'path' => ['required', 'string', 'max:300'],
        ]);

        $plan = $this->planForHotel($hotel);
        $locale = $hotel->idioma_default ?? 'es';
        $content = HotelContent::firstOrNew([
            'hotel_id' => $hotel->id, 'plan' => $plan, 'idioma' => $locale,
        ]);

        $current = $this->effectiveGallery($hotel, $content);
        $target = $request->input('path');
        $filtered = array_values(array_filter($current, function ($item) use ($target) {
            $p = is_array($item) ? ($item['path'] ?? null) : $item;
            return $p !== $target;
        }));

        $hotel->update(['pending_gallery' => $filtered]);

        return response()->json([
            'gallery' => $this->galleryPayload($content, $filtered),
            'count' => count($filtered),
        ]);
    }

    public function galleryReorder(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;

        $data = $request->validate([
            'paths' => ['required', 'array'],
            'paths.*' => ['string', 'max:300'],
        ]);

        $plan = $this->planForHotel($hotel);
        $locale = $hotel->idioma_default ?? 'es';
        $content = HotelContent::firstOrNew([
            'hotel_id' => $hotel->id, 'plan' => $plan, 'idioma' => $locale,
        ]);

        $current = $this->effectiveGallery($hotel, $content);
        $byPath = [];
        foreach ($current as $item) {
            $p = is_array($item) ? ($item['path'] ?? null) : $item;
            if ($p !== null) $byPath[$p] = $item;
        }
        $ordered = [];
        foreach ($data['paths'] as $p) {
            if (isset($byPath[$p])) {
                $ordered[] = $byPath[$p];
                unset($byPath[$p]);
            }
        }
        foreach ($byPath as $item) $ordered[] = $item;

        $hotel->update(['pending_gallery' => $ordered]);

        return response()->json([
            'gallery' => $this->galleryPayload($content, $ordered),
            'count' => count($ordered),
        ]);
    }

    /**
     * Subida de foto generica (entorno, restauracion, habitaciones).
     * La foto se almacena en el disco del hotel y devolvemos {path, url}.
     * El cliente la asocia a un item en su form y al enviar a revision
     * el path se incluye en el draft. Si el draft se rechaza queda huerfana
     * (cron de limpieza mensual barre las no referenciadas).
     */
    public function uploadItemPhoto(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;

        $request->validate([
            'file' => ['required', 'file', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
        ]);

        $plan = $this->planForHotel($hotel);
        $locale = $hotel->idioma_default ?? 'es';
        $content = HotelContent::firstOrNew([
            'hotel_id' => $hotel->id, 'plan' => $plan, 'idioma' => $locale,
        ]);

        $stored = $this->images->store($hotel, $request->file('file'));
        $path = basename($stored);

        return response()->json([
            'path' => $path,
            'url' => $content->imageUrl($path),
        ]);
    }

    /**
     * Formato comun del JSON que devuelven los 3 endpoints AJAX de la galeria.
     * El path es relativo dentro del disco del hotel (sin {id}/ delante).
     */
    private function galleryPayload(HotelContent $content, array $gallery): array
    {
        return array_values(array_map(function ($item) use ($content) {
            $path = is_array($item) ? ($item['path'] ?? null) : $item;
            return [
                'path' => $path,
                'url' => $path ? $content->imageUrl($path) : null,
            ];
        }, $gallery));
    }

    public function show(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;

        $plan = $this->planForHotel($hotel);
        $locale = $hotel->idioma_default ?? 'es';

        $content = HotelContent::firstOrNew(
            ['hotel_id' => $hotel->id, 'plan' => $plan, 'idioma' => $locale]
        );

        // Pendientes propios del cliente: si tiene cambios en revisión, los mostramos.
        $pendingDrafts = \App\Models\ContentDraft::where('hotel_id', $hotel->id)
            ->where('status', 'pending')
            ->count();

        return view('hotel.web.edit', [
            'user' => $user,
            'hotel' => $hotel,
            'plan' => $plan,
            'locale' => $locale,
            'content' => $content,
            'pendingDrafts' => $pendingDrafts,
            'isBasic' => $plan === 'basic',
            'isPremium' => $plan === 'premium',
            'isDemo' => $hotel->estado === 'demo',
        ]);
    }

    /**
     * El cliente envía el formulario. En lugar de aplicar los cambios al instante,
     * los guardamos como ContentDraft pendiente. El admin los revisa en
     * /cambios-pendientes y los aprueba o rechaza.
     */
    public function save(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;
        $plan = $this->planForHotel($hotel);
        $locale = $hotel->idioma_default ?? 'es';

        $data = $request->validate([
            // Hero
            'hero_titulo' => ['nullable', 'string', 'max:200'],
            'hero_subtitulo' => ['nullable', 'string', 'max:300'],

            // Descripción (HTML del editor)
            'descripcion' => ['nullable', 'string', 'max:30000'],

            // Contacto del hotel (datos en el modelo Hotel, no en HotelContent)
            'telefono' => ['nullable', 'string', 'max:40'],
            'email_contacto' => ['nullable', 'email:rfc', 'max:191'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_x' => ['nullable', 'url', 'max:255'],
            'social_tiktok' => ['nullable', 'url', 'max:255'],

            // Idiomas
            'idioma_default' => ['nullable', 'string', 'size:2'],
            'languages_enabled' => ['nullable', 'array', 'max:7'],
            'languages_enabled.*' => ['string', 'size:2', 'in:es,en,it,fr,de,nl,pt'],
            // Compat: campo viejo del basic (un solo idioma extra)
            'second_language' => ['nullable', 'string', 'size:2'],

            // Botón de reserva
            'reservation_platform' => ['nullable', Rule::in(['booking', 'airbnb', 'hotelescom', 'expedia', 'vrbo', 'direct', 'other'])],
            'reservation_url' => ['nullable', 'url', 'max:500'],
            'reservation_button_text' => ['nullable', 'string', 'max:80'],

            // ── Editables solo en Premium ──
            // El entorno: array de items con photo (path) + title + description.
            'entorno_items' => ['nullable', 'array', 'max:8'],
            'entorno_items.*.photo' => ['nullable', 'string', 'max:300'],
            'entorno_items.*.title' => ['nullable', 'string', 'max:120'],
            'entorno_items.*.description' => ['nullable', 'string', 'max:400'],

            // Opiniones: array con name + rating + text.
            'reviews' => ['nullable', 'array', 'max:12'],
            'reviews.*.name' => ['nullable', 'string', 'max:120'],
            'reviews.*.rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'reviews.*.text' => ['nullable', 'string', 'max:1000'],

            // Restauración: tipo + descripción + items (restaurantes recomendados / platos / etc.).
            'restauracion_type' => ['nullable', Rule::in(['none', 'breakfast', 'restaurant', 'kitchen', 'nearby'])],
            'restaurant_description' => ['nullable', 'string', 'max:2000'],
            'restaurant_items' => ['nullable', 'array', 'max:8'],
            'restaurant_items.*.photo' => ['nullable', 'string', 'max:300'],
            'restaurant_items.*.title' => ['nullable', 'string', 'max:120'],
            'restaurant_items.*.description' => ['nullable', 'string', 'max:400'],

            // Habitaciones: editar las existentes (id) o crear nuevas (id vacío).
            'rooms' => ['nullable', 'array', 'max:30'],
            'rooms.*.id' => ['nullable', 'integer'],
            'rooms.*.nombre' => ['nullable', 'string', 'max:120'],
            'rooms.*.capacidad' => ['nullable', 'integer', 'min:1', 'max:30'],
            'rooms.*.beds' => ['nullable', 'integer', 'min:0', 'max:20'],
            'rooms.*.descripcion' => ['nullable', 'string', 'max:2000'],
            'rooms.*.photo' => ['nullable', 'string', 'max:300'],
        ]);

        $changesCreated = 0;

        // 1) Cambios sobre el HotelContent (textos)
        // En Premium tambien aceptamos los repeaters (entorno, opiniones, restauracion).
        // En Basic solo hero/descripcion (los repeaters estan locked en la UI y los ignoramos).
        $contentPayload = array_filter([
            'hero_titulo' => $data['hero_titulo'] ?? null,
            'hero_subtitulo' => $data['hero_subtitulo'] ?? null,
            'descripcion' => $data['descripcion'] ?? null,
        ], fn ($v) => $v !== null);

        if ($plan === 'premium') {
            // El entorno: limpiamos items vacios (sin titulo ni descripcion).
            // Sin enlace — Javi pidio quitarlo.
            if (isset($data['entorno_items'])) {
                $cleanEntorno = [];
                foreach ((array) $data['entorno_items'] as $it) {
                    $t = trim((string) ($it['title'] ?? ''));
                    $d = trim((string) ($it['description'] ?? ''));
                    $p = trim((string) ($it['photo'] ?? ''));
                    if ($t === '' && $d === '' && $p === '') continue;
                    $cleanEntorno[] = [
                        'photo' => $p ?: null,
                        'title' => $t,
                        'description' => $d,
                    ];
                }
                $contentPayload['entorno_items'] = $cleanEntorno;
            }

            // Opiniones: solo guardamos las que tengan nombre o texto.
            if (isset($data['reviews'])) {
                $cleanReviews = [];
                foreach ((array) $data['reviews'] as $r) {
                    $n = trim((string) ($r['name'] ?? ''));
                    $t = trim((string) ($r['text'] ?? ''));
                    if ($n === '' && $t === '') continue;
                    $cleanReviews[] = [
                        'name' => $n,
                        'rating' => isset($r['rating']) ? max(1, min(5, (int) $r['rating'])) : null,
                        'text' => $t,
                    ];
                }
                $contentPayload['reviews'] = $cleanReviews;
            }
        }

        if (! empty($contentPayload)) {
            $draft = $this->drafts->proposeHotelContent($hotel, $plan, $locale, $contentPayload, $user);
            if ($draft) $changesCreated++;
        }

        // 1a) Galeria pendiente: si el cliente ha tocado la galeria via AJAX
        //     (upload/delete/reorder), hotels.pending_gallery tiene el nuevo
        //     array. Creamos un draft hotel_gallery con esos datos.
        if (is_array($hotel->pending_gallery)) {
            $draftG = $this->drafts->proposeGallery($hotel, $hotel->pending_gallery, $user);
            if ($draftG) $changesCreated++;
        }

        // 1b) Restauracion (Premium): tipo + descripcion + items (restaurantes recomendados / platos).
        if ($plan === 'premium' && (isset($data['restauracion_type']) || isset($data['restaurant_description']) || isset($data['restaurant_items']))) {
            $cleanItems = [];
            foreach ((array) ($data['restaurant_items'] ?? []) as $it) {
                $t = trim((string) ($it['title'] ?? ''));
                $d = trim((string) ($it['description'] ?? ''));
                $p = trim((string) ($it['photo'] ?? ''));
                if ($t === '' && $d === '' && $p === '') continue;
                $cleanItems[] = ['photo' => $p ?: null, 'title' => $t, 'description' => $d];
            }
            $desc = trim((string) ($data['restaurant_description'] ?? ''));
            $info = ($desc !== '' || ! empty($cleanItems))
                ? array_filter([
                    'description' => $desc ?: null,
                    'items' => $cleanItems ?: null,
                ], fn ($v) => $v !== null)
                : null;
            $draftR = $this->drafts->proposeRestaurant($hotel, $info, $user);
            if ($draftR) $changesCreated++;
        }

        // 1c) Habitaciones (Premium): drafts independientes por habitacion editada.
        //     El modelo Room tiene columnas (capacity, beds, photos JSON, ...) y los textos
        //     (nombre, descripcion) viven en RoomTranslation por idioma. Construimos el
        //     payload del draft con ambos: campos de Room en raiz + _translations[locale] = {...}.
        if ($plan === 'premium' && isset($data['rooms']) && is_array($data['rooms'])) {
            foreach ($data['rooms'] as $r) {
                $nombre = trim((string) ($r['nombre'] ?? ''));
                if ($nombre === '') continue;

                $room = isset($r['id']) && $r['id']
                    ? \App\Models\Room::where('hotel_id', $hotel->id)->where('id', (int) $r['id'])->first()
                    : null;

                // Campos del modelo Room que pueden cambiar desde el cliente.
                $roomFields = [];
                if (isset($r['capacidad']) && $r['capacidad'] !== '') {
                    $roomFields['capacity'] = (int) $r['capacidad'];
                }
                if (isset($r['beds']) && $r['beds'] !== '') {
                    $roomFields['beds'] = (int) $r['beds'];
                }
                // Si subio una foto nueva, la ponemos como primera (portada).
                // Resto de fotos existentes se conservan a continuacion.
                $newPhoto = trim((string) ($r['photo'] ?? ''));
                if ($newPhoto !== '') {
                    $existing = $room && is_array($room->photos) ? $room->photos : [];
                    // Si la primera era distinta, sustituimos; si no, mantenemos como esta.
                    $firstExisting = ! empty($existing)
                        ? (is_array($existing[0]) ? ($existing[0]['path'] ?? null) : $existing[0])
                        : null;
                    if ($firstExisting !== $newPhoto) {
                        $rest = array_slice($existing, 1);
                        $roomFields['photos'] = array_values(array_merge([['path' => $newPhoto]], $rest));
                    }
                }

                $payload = $roomFields + [
                    '_translations' => [
                        $locale => [
                            'nombre' => $nombre,
                            'subtitulo' => null,
                            'descripcion_html' => trim((string) ($r['descripcion'] ?? '')) ?: null,
                        ],
                    ],
                ];

                $draftRoom = $this->drafts->proposeRoom($hotel, $room, $payload, $user);
                if ($draftRoom) $changesCreated++;
            }
        }

        // 2) Cambios sobre datos del Hotel (contacto + redes + idioma + botón reserva)
        // Resolvemos languages_enabled a partir del checkbox array nuevo, o el campo
        // legacy second_language (basic) para compat hacia atras.
        $resolvedLangs = null;
        if (isset($data['languages_enabled']) && is_array($data['languages_enabled'])) {
            $langs = array_values(array_unique($data['languages_enabled']));
            // El principal siempre debe estar incluido (el JS lo fuerza pero por seguridad)
            $defaultLang = $data['idioma_default'] ?? ($hotel->idioma_default ?? 'es');
            if (! in_array($defaultLang, $langs, true)) {
                $langs[] = $defaultLang;
            }
            // En basic, limitamos a 2 idiomas max (principal + 1 extra)
            if ($plan === 'basic' && count($langs) > 2) {
                $extras = array_values(array_filter($langs, fn ($l) => $l !== $defaultLang));
                $langs = array_merge([$defaultLang], array_slice($extras, 0, 1));
            }
            $resolvedLangs = $langs;
        } elseif (! empty($data['second_language'])) {
            $defaultLang = $data['idioma_default'] ?? ($hotel->idioma_default ?? 'es');
            $resolvedLangs = array_values(array_unique([$defaultLang, $data['second_language']]));
        }

        $hotelPayload = array_filter([
            'telefono' => $data['telefono'] ?? null,
            'email_contacto' => $data['email_contacto'] ?? null,
            'whatsapp' => $data['whatsapp'] ?? null,
            'social_facebook' => $data['social_facebook'] ?? null,
            'social_instagram' => $data['social_instagram'] ?? null,
            'social_x' => $data['social_x'] ?? null,
            'social_tiktok' => $data['social_tiktok'] ?? null,
            'idioma_default' => $data['idioma_default'] ?? null,
            'languages_enabled' => $resolvedLangs,
            'reservation_platform' => $data['reservation_platform'] ?? null,
            'reservation_url' => $data['reservation_url'] ?? null,
            'reservation_button_text' => $data['reservation_button_text'] ?? null,
        ], fn ($v) => $v !== null && $v !== '');

        if (! empty($hotelPayload)) {
            $current = $hotel->only(array_keys($hotelPayload));
            if ($current != $hotelPayload) {
                \App\Models\ContentDraft::create([
                    'hotel_id' => $hotel->id,
                    'proposed_by_user_id' => $user->id,
                    'subject_type' => 'hotel',
                    'subject_id' => $hotel->id,
                    'action' => 'update',
                    'payload_json' => $hotelPayload,
                    'previous_json' => $current,
                    'status' => 'pending',
                ]);
                $changesCreated++;
            }
        }

        AuditService::log('client.web.submitted', $hotel->id, datosNuevos: [
            'changes' => $changesCreated,
            'plan' => $plan,
        ]);

        $msg = $changesCreated > 0
            ? '✓ Cambios enviados a revisión. Un administrador los aprobará en menos de 24 horas y te avisaremos por email cuando estén online.'
            : 'No se detectaron cambios que enviar.';

        return redirect()->route('hotel.mi-web')->with('flash_success', $msg);
    }

    /**
     * Plan que se edita: el plan_activo del hotel, o premium si está en demo
     * (al demo le enseñamos la premium como ancla para que decida pagar).
     */
    private function planForHotel(Hotel $hotel): string
    {
        if (in_array($hotel->plan_activo, ['basic', 'premium'], true)) {
            return $hotel->plan_activo;
        }
        return 'premium';
    }
}
