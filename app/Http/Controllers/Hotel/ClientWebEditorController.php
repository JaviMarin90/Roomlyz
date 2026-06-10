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
            'social_facebook' => ['nullable', 'url:http,https', 'max:255'],
            'social_instagram' => ['nullable', 'url:http,https', 'max:255'],
            'social_x' => ['nullable', 'url:http,https', 'max:255'],
            'social_tiktok' => ['nullable', 'url:http,https', 'max:255'],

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
            'reservation_mode' => ['nullable', Rule::in(['modal', 'booking', 'whatsapp'])],
            'reservation_label' => ['nullable', Rule::in(['disponibilidad', 'reservar', 'custom'])],

            // ── Editables solo en Premium ──
            // El entorno: array de items con image + title + description.
            // Misma estructura que el admin (hotel_content.entorno_items).
            'entorno_title' => ['nullable', 'string', 'max:200'],
            'entorno_subtitle' => ['nullable', 'string', 'max:400'],
            'entorno_items' => ['nullable', 'array', 'max:8'],
            'entorno_items.*.image' => ['nullable', 'string', 'max:500'],
            'entorno_items.*.title' => ['nullable', 'string', 'max:120'],
            'entorno_items.*.description' => ['nullable', 'string', 'max:400'],

            // Opiniones (reviews): name + rating + text + date opcional.
            'reviews_title' => ['nullable', 'string', 'max:200'],
            'reviews' => ['nullable', 'array', 'max:12'],
            'reviews.*.name' => ['nullable', 'string', 'max:120'],
            'reviews.*.rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'reviews.*.text' => ['nullable', 'string', 'max:1000'],

            // Restauración: titulo + subtitulo + items (mismos campos que el admin).
            'restauracion_title' => ['nullable', 'string', 'max:200'],
            'restauracion_subtitle' => ['nullable', 'string', 'max:400'],
            'restauracion_items' => ['nullable', 'array', 'max:8'],
            'restauracion_items.*.image' => ['nullable', 'string', 'max:500'],
            'restauracion_items.*.title' => ['nullable', 'string', 'max:120'],
            'restauracion_items.*.description' => ['nullable', 'string', 'max:400'],
            'restauracion_items.*.tag' => ['nullable', Rule::in(['', 'breakfast', 'lunch', 'dinner', 'recommended'])],
            'restauracion_items.*.hours' => ['nullable', 'string', 'max:60'],
            'restauracion_items.*.price' => ['nullable', 'string', 'max:60'],
            'restauracion_items.*.distance' => ['nullable', 'string', 'max:60'],
            'restauracion_items.*.link' => ['nullable', 'url', 'max:500'],

            // Habitaciones (rooms_items en hotel_content): photos[] + title + subtitle.
            // Misma estructura que el admin para mantener compatibilidad.
            'rooms_items' => ['nullable', 'array', 'max:12'],
            'rooms_items.*.title' => ['nullable', 'string', 'max:120'],
            'rooms_items.*.subtitle' => ['nullable', 'string', 'max:200'],
            'rooms_items.*.photos' => ['nullable', 'array', 'max:3'],
            'rooms_items.*.photos.*' => ['nullable', 'string', 'max:500'],

            // Restaurante propio: tipo + ficha (galería/horario compartidos; descripción/carta por idioma).
            'restauracion_type' => ['nullable', Rule::in(['none', 'restaurant', 'nearby'])],
            'restaurante_galeria' => ['nullable', 'array', 'max:7'],
            'restaurante_galeria.*' => ['nullable', 'string', 'max:500'],
            'restaurante_horario' => ['nullable', 'array'],
            'restaurante_descripcion' => ['nullable', 'string', 'max:30000'],
            'restaurante_carta_label' => ['nullable', 'string', 'max:120'],
            'restaurante_carta_pdf' => ['nullable', 'string', 'max:255'],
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
            // El entorno: titulo/subtitulo + items {image, title, description}.
            // Misma estructura que el admin guarda en hotel_content.entorno_items.
            if (isset($data['entorno_title'])) {
                $contentPayload['entorno_title'] = $data['entorno_title'];
            }
            if (isset($data['entorno_subtitle'])) {
                $contentPayload['entorno_subtitle'] = $data['entorno_subtitle'];
            }
            if (isset($data['entorno_items'])) {
                $cleanEntorno = [];
                foreach ((array) $data['entorno_items'] as $it) {
                    $title = trim((string) ($it['title'] ?? ''));
                    $desc = trim((string) ($it['description'] ?? ''));
                    $img = trim((string) ($it['image'] ?? ''));
                    if ($title === '' && $desc === '' && $img === '') continue;
                    $cleanEntorno[] = ['image' => $img, 'title' => $title, 'description' => $desc];
                    if (count($cleanEntorno) >= 6) break;
                }
                $contentPayload['entorno_items'] = $cleanEntorno;
            }

            // Opiniones: title + items {name, rating, text}.
            if (isset($data['reviews_title'])) {
                $contentPayload['reviews_title'] = $data['reviews_title'];
            }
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

            // Restauracion: titulo + subtitulo + items completos (image, title, description,
            // tag, hours, price, distance, link). Misma estructura que el admin.
            if (isset($data['restauracion_title'])) {
                $contentPayload['restauracion_title'] = $data['restauracion_title'];
            }
            if (isset($data['restauracion_subtitle'])) {
                $contentPayload['restauracion_subtitle'] = $data['restauracion_subtitle'];
            }
            if (isset($data['restauracion_items'])) {
                $tags = ['', 'breakfast', 'lunch', 'dinner', 'recommended'];
                $cleanRest = [];
                foreach ((array) $data['restauracion_items'] as $it) {
                    $title = trim((string) ($it['title'] ?? ''));
                    // Solo se permite <strong> en la descripción (negrita); el resto de etiquetas fuera.
                    $desc = trim(strip_tags((string) ($it['description'] ?? ''), '<strong>'));
                    $img = trim((string) ($it['image'] ?? ''));
                    if ($title === '' && $desc === '' && $img === '') continue;
                    $tag = (string) ($it['tag'] ?? '');
                    $cleanRest[] = [
                        'image' => $img,
                        'title' => $title,
                        'description' => $desc,
                        'tag' => in_array($tag, $tags, true) ? $tag : '',
                        'hours' => trim((string) ($it['hours'] ?? '')),
                        'price' => trim((string) ($it['price'] ?? '')),
                        'distance' => trim((string) ($it['distance'] ?? '')),
                        'link' => trim((string) ($it['link'] ?? '')),
                    ];
                    if (count($cleanRest) >= 8) break;
                }
                $contentPayload['restauracion_items'] = $cleanRest;
            }

            // Restaurante propio (por idioma): descripción HTML, texto del botón y PDF de la carta.
            if (array_key_exists('restaurante_descripcion', $data)) {
                $contentPayload['restaurante_descripcion'] = $data['restaurante_descripcion'];
            }
            if (array_key_exists('restaurante_carta_label', $data)) {
                $contentPayload['restaurante_carta_label'] = isset($data['restaurante_carta_label']) ? trim((string) $data['restaurante_carta_label']) : null;
            }
            if (array_key_exists('restaurante_carta_pdf', $data)) {
                $contentPayload['restaurante_carta_pdf'] = isset($data['restaurante_carta_pdf']) ? trim((string) $data['restaurante_carta_pdf']) : null;
            }

            // Habitaciones (hotel_content.rooms_items): photos[] + title + subtitle.
            if (isset($data['rooms_items'])) {
                $cleanRooms = [];
                foreach ((array) $data['rooms_items'] as $r) {
                    $title = trim((string) ($r['title'] ?? ''));
                    $subtitle = trim((string) ($r['subtitle'] ?? ''));
                    $photos = [];
                    foreach ((array) ($r['photos'] ?? []) as $p) {
                        $p = trim((string) $p);
                        if ($p !== '') $photos[] = $p;
                        if (count($photos) >= 3) break;
                    }
                    if ($title === '' && empty($photos)) continue;
                    $cleanRooms[] = ['photos' => $photos, 'title' => $title, 'subtitle' => $subtitle];
                    if (count($cleanRooms) >= 12) break;
                }
                $contentPayload['rooms_items'] = $cleanRooms;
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
            'reservation_mode' => $data['reservation_mode'] ?? null,
            'reservation_label' => $data['reservation_label'] ?? null,
            'restauracion_type' => $data['restauracion_type'] ?? null,
            'restaurante_galeria' => array_key_exists('restaurante_galeria', $data) ? $this->cleanGaleria($data['restaurante_galeria']) : null,
            'restaurante_horario' => array_key_exists('restaurante_horario', $data) ? $this->cleanHorario($data['restaurante_horario']) : null,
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
        // Plan único: el cliente siempre edita la web completa (la antigua premium).
        return 'premium';
    }

    /**
     * Sube el PDF de la carta del restaurante. Se almacena en disco; el path
     * viaja en el draft de hotel_content y se publica al aprobar.
     */
    public function restauranteMenuUpload(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;

        $request->validate([
            'pdf' => ['required', 'file', 'mimes:pdf', 'max:12288'],
        ]);

        // basename: guardamos solo el nombre; fileUrl() ya antepone /hotels/{id}/.
        $path = basename($this->images->storePdf($hotel, $request->file('pdf')));

        return response()->json(['path' => $path, 'url' => $hotel->fileUrl($path)]);
    }

    /** Normaliza la galería del restaurante: lista de nombres de archivo (máx 7). */
    private function cleanGaleria(mixed $list): array
    {
        $out = [];
        foreach ((array) $list as $p) {
            $p = trim((string) $p);
            if ($p !== '') {
                $out[] = basename($p);
            }
            if (count($out) >= 7) {
                break;
            }
        }
        return $out;
    }

    /**
     * Sanea el horario semanal (mon..sun): ['closed' => bool, 'ranges' => [['from','to'], ...]].
     * Máximo 2 franjas por día; descarta horas inválidas.
     */
    private function cleanHorario(mixed $week): array
    {
        $days = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
        if (! is_array($week)) {
            return [];
        }
        $out = [];
        foreach ($days as $day) {
            $row = $week[$day] ?? null;
            if (! is_array($row)) {
                continue;
            }
            $closed = ! empty($row['closed']);
            $ranges = [];
            if (! $closed) {
                foreach ((array) ($row['ranges'] ?? []) as $range) {
                    $from = $this->normalizeTime($range['from'] ?? '');
                    $to = $this->normalizeTime($range['to'] ?? '');
                    if ($from !== '' && $to !== '') {
                        $ranges[] = ['from' => $from, 'to' => $to];
                    }
                    if (count($ranges) >= 2) {
                        break;
                    }
                }
            }
            if ($closed || ! empty($ranges)) {
                $out[$day] = ['closed' => $closed, 'ranges' => $ranges];
            }
        }
        return $out;
    }

    private function normalizeTime(mixed $value): string
    {
        $value = trim((string) $value);
        if (! preg_match('/^(\d{1,2}):(\d{2})$/', $value, $m)) {
            return '';
        }
        $h = (int) $m[1];
        $min = (int) $m[2];
        if ($h > 23 || $min > 59) {
            return '';
        }
        return sprintf('%02d:%02d', $h, $min);
    }
}
