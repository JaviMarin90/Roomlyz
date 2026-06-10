<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelContent;
use App\Services\AuditService;
use App\Services\GoogleImageScraperService;
use App\Services\HotelImageService;
use App\Services\OpenAiService;
use App\Support\Icons;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Editor unificado de una web (Básica o Premium) en UNA sola página.
 *
 * Estructura de la página:
 *   - Zona A · Ajustes de la web (compartidos, iguales en todos los idiomas):
 *       branding de la cabecera (logo/icono + colores + etiqueta "La casa"),
 *       botón de reserva, colores y ubicación.
 *   - Zona B · Textos (pestañas por idioma): hero, destacados, características,
 *       descripción y SEO, con botón "Traducir a todos los idiomas" (IA, inline).
 *
 * Todo se guarda con un único submit. Premium hereda los datos de la Básica
 * (la precarga se resuelve al renderizar, fase posterior).
 */
class WebEditorController extends Controller
{
    private const PLANS = ['basic', 'premium'];

    public function __construct(
        private OpenAiService $openai,
        private HotelImageService $images,
    ) {
    }

    public function show(Hotel $hotel, string $plan)
    {
        abort_unless(in_array($plan, self::PLANS, true), 404);

        $enabled = $this->editorLocales();
        $default = $hotel->idioma_default ?? 'es';

        $contents = HotelContent::where('hotel_id', $hotel->id)
            ->where('plan', $plan)
            ->whereIn('idioma', $enabled)
            ->get()
            ->keyBy('idioma');

        $byLocale = [];
        foreach ($enabled as $loc) {
            $byLocale[$loc] = $contents->get($loc) ?? new HotelContent([
                'hotel_id' => $hotel->id, 'plan' => $plan, 'idioma' => $loc,
            ]);
        }

        // Datos compartidos: tomamos los del idioma por defecto como referencia.
        $shared = $byLocale[$default] ?? reset($byLocale);

        return view('admin.hotels.web.basic', [
            'hotel' => $hotel,
            'plan' => $plan,
            'enabled' => $enabled,
            'defaultLocale' => $default,
            'byLocale' => $byLocale,
            'shared' => $shared,
            'localeMeta' => config('roomlyz.locales'),
            'iconOptions' => Icons::amenityOptions(),
            'logoOptions' => Icons::logoOptions(),
            'iconSvgs' => Icons::all(),
            'aiAvailable' => $this->openai->isConfigured(),
        ]);
    }

    public function save(Request $request, Hotel $hotel, string $plan)
    {
        abort_unless(in_array($plan, self::PLANS, true), 404);
        $enabled = $this->editorLocales();

        $rules = [
            // Idioma por defecto (en el que se rellena la web)
            'idioma_default' => ['nullable', Rule::in($enabled)],
            // Cabecera (hotel)
            'logo_type' => ['required', Rule::in(['icon', 'image'])],
            'logo' => ['nullable', 'file', 'image', 'mimes:jpeg,png,webp', 'max:4096'],
            'favicon' => ['nullable', 'file', 'image', 'mimes:jpeg,png,webp', 'max:4096'],
            'about_image' => ['nullable', 'file', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
            'logo_width' => ['nullable', 'integer', 'min:40', 'max:240'],
            'logo_icon' => ['nullable', Rule::in(Icons::LOGO_KEYS)],
            'logo_icon_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'logo_text_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'nav_house_label' => ['nullable', Rule::in(['auto', 'la_casa', 'el_apartamento', 'el_hotel', 'la_casa_rural', 'el_alojamiento'])],
            // Botón de reserva (plataforma + URL en el hotel; el texto va por idioma)
            'reservation_platform' => ['nullable', Rule::in(['booking', 'airbnb', 'hotelescom', 'expedia', 'vrbo', 'direct', 'other'])],
            'reservation_url' => ['nullable', 'url', 'max:500'],
            'reservation_mode' => ['nullable', Rule::in(['modal', 'booking', 'whatsapp'])],
            'reservation_label' => ['nullable', Rule::in(['reservar', 'disponibilidad', 'custom'])],
            // Sub-cabecera Premium (teléfono/email del hotel + redes sociales)
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email:rfc', 'max:255'],
            'social_facebook' => ['nullable', 'url:http,https', 'max:500'],
            'social_instagram' => ['nullable', 'url:http,https', 'max:500'],
            'social_x' => ['nullable', 'url:http,https', 'max:500'],
            'social_tiktok' => ['nullable', 'url:http,https', 'max:500'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'whatsapp_size' => ['nullable', 'integer', 'min:44', 'max:96'],
            // Reseñas (config global, Premium)
            'reviews_source' => ['nullable', Rule::in(['none', 'booking', 'google'])],
            'reviews_rating' => ['nullable', 'numeric', 'between:0,5'],
            'reviews_count' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            // Restauración (config global, Premium)
            'restauracion_type' => ['nullable', Rule::in(['none', 'restaurant', 'nearby'])],
            // Restaurante propio: horario semanal compartido (se sanea en el guardado).
            'restaurante_horario' => ['nullable', 'array'],
            // Compartidos (content, iguales en todos los idiomas)
            'direccion' => ['nullable', 'string', 'max:255'],
            'ciudad' => ['nullable', 'string', 'max:100'],
            'codigo_postal' => ['nullable', 'string', 'max:20'],
            'latitud' => ['nullable', 'numeric', 'between:-90,90'],
            'longitud' => ['nullable', 'numeric', 'between:-180,180'],
        ];
        // ── Truncado defensivo antes de validar ──
        // Las traducciones automaticas (OpenAI) y los textos largos del cliente
        // ocasionalmente exceden el limite del campo. En lugar de tirar 422 a la
        // cara del usuario, truncamos al maximo y dejamos la validacion solo
        // como salvaguarda final. Limites generosos para no perder contenido util.
        // IMPORTANTE: cada límite DEBE coincidir con el largo real de su columna en
        // la BD. Si se trunca por encima de la columna, una traducción larga (p. ej.
        // meta_title) provoca "Data too long" (error 500) al guardar.
        $limits = [
            'hero_titulo' => 200,
            'hero_subtitulo' => 300,
            'about_title' => 150,
            'meta_title' => 70,
            'meta_description' => 160,
            'reservation_button_text' => 80,
            'services_title' => 150,
            'faq_title' => 150,
            'contact_title' => 150,
            'contact_subtitle' => 300,
            'reviews_title' => 150,
            'entorno_title' => 150,
            'entorno_subtitle' => 300,
            'restauracion_title' => 150,
            'restauracion_subtitle' => 300,
            'restaurante_carta_label' => 120,
        ];
        $itemLimits = [
            // [path bajo t.{loc}, max]
            ['faq', 'q', 500],
            ['faq', 'a', 3000],
            ['reviews', 'name', 200],
            ['reviews', 'date', 100],
            ['reviews', 'text', 5000],
            ['entorno', 'title', 250],
            ['entorno', 'description', 8000],
            ['restauracion', 'title', 250],
            ['restauracion', 'description', 8000],
            ['restauracion', 'tag', 30],
            ['restauracion', 'hours', 120],
            ['restauracion', 'price', 80],
            ['restauracion', 'distance', 120],
            ['rooms', 'title', 250],
            ['rooms', 'subtitle', 8000],
        ];
        $tInput = (array) $request->input('t', []);
        foreach ($enabled as $loc) {
            if (! isset($tInput[$loc]) || ! is_array($tInput[$loc])) continue;
            foreach ($limits as $field => $max) {
                if (isset($tInput[$loc][$field]) && is_string($tInput[$loc][$field])) {
                    $tInput[$loc][$field] = mb_substr($tInput[$loc][$field], 0, $max);
                }
            }
            foreach ($itemLimits as [$arrayKey, $field, $max]) {
                if (! isset($tInput[$loc][$arrayKey]) || ! is_array($tInput[$loc][$arrayKey])) continue;
                foreach ($tInput[$loc][$arrayKey] as $i => $item) {
                    if (is_array($item) && isset($item[$field]) && is_string($item[$field])) {
                        $tInput[$loc][$arrayKey][$i][$field] = mb_substr($item[$field], 0, $max);
                    }
                }
            }
        }
        $request->merge(['t' => $tInput]);

        foreach ($enabled as $loc) {
            $rules["t.$loc.hero_titulo"] = ['nullable', 'string', 'max:300'];
            $rules["t.$loc.hero_title_size"] = ['nullable', 'integer', 'min:20', 'max:160'];
            $rules["t.$loc.hero_subtitulo"] = ['nullable', 'string', 'max:500'];
            $rules["t.$loc.hero_subtitle_size"] = ['nullable', 'integer', 'min:10', 'max:48'];
            $rules["t.$loc.descripcion"] = ['nullable', 'string', 'max:30000'];
            $rules["t.$loc.about_title"] = ['nullable', 'string', 'max:300'];
            $rules["t.$loc.meta_title"] = ['nullable', 'string', 'max:200'];
            $rules["t.$loc.meta_description"] = ['nullable', 'string', 'max:320'];
            $rules["t.$loc.reservation_button_text"] = ['nullable', 'string', 'max:120'];
            $rules["t.$loc.hero_features"] = ['nullable', 'array', 'max:5'];
            $rules["t.$loc.features"] = ['nullable', 'array', 'max:100'];
            $rules["t.$loc.services_title"] = ['nullable', 'string', 'max:300'];
            $rules["t.$loc.faq_title"] = ['nullable', 'string', 'max:300'];
            $rules["t.$loc.contact_title"] = ['nullable', 'string', 'max:300'];
            $rules["t.$loc.contact_subtitle"] = ['nullable', 'string', 'max:500'];
            $rules["t.$loc.faq"] = ['nullable', 'array', 'max:10'];
            $rules["t.$loc.faq.*.q"] = ['nullable', 'string', 'max:500'];
            $rules["t.$loc.faq.*.a"] = ['nullable', 'string', 'max:3000'];
            $rules["t.$loc.reviews_title"] = ['nullable', 'string', 'max:300'];
            $rules["t.$loc.reviews"] = ['nullable', 'array', 'max:9'];
            $rules["t.$loc.reviews.*.photo"] = ['nullable', 'string', 'max:500'];
            $rules["t.$loc.reviews.*.name"] = ['nullable', 'string', 'max:200'];
            $rules["t.$loc.reviews.*.date"] = ['nullable', 'string', 'max:100'];
            $rules["t.$loc.reviews.*.rating"] = ['nullable', 'integer', 'min:1', 'max:5'];
            $rules["t.$loc.reviews.*.source"] = ['nullable', 'string', 'max:20'];
            $rules["t.$loc.reviews.*.text"] = ['nullable', 'string', 'max:5000'];
            $rules["t.$loc.entorno_title"] = ['nullable', 'string', 'max:300'];
            $rules["t.$loc.entorno_subtitle"] = ['nullable', 'string', 'max:500'];
            $rules["t.$loc.entorno"] = ['nullable', 'array', 'max:6'];
            // La imagen entra como URL (puede ser larga) o data URI base64 (MB);
            // se descarga/decodifica y se guarda como ruta corta. El tope alto es
            // solo para dejar pasar la validacion del valor crudo.
            $rules["t.$loc.entorno.*.image"] = ['nullable', 'string', 'max:16000000'];
            $rules["t.$loc.entorno.*.title"] = ['nullable', 'string', 'max:250'];
            $rules["t.$loc.entorno.*.description"] = ['nullable', 'string', 'max:8000'];
            $rules["t.$loc.restauracion_title"] = ['nullable', 'string', 'max:300'];
            $rules["t.$loc.restauracion_subtitle"] = ['nullable', 'string', 'max:500'];
            $rules["t.$loc.restauracion"] = ['nullable', 'array', 'max:30'];
            $rules["t.$loc.restauracion.*.image"] = ['nullable', 'string', 'max:16000000'];
            $rules["t.$loc.restauracion.*.title"] = ['nullable', 'string', 'max:250'];
            $rules["t.$loc.restauracion.*.description"] = ['nullable', 'string', 'max:8000'];
            $rules["t.$loc.restauracion.*.tag"] = ['nullable', 'string', 'max:30'];
            $rules["t.$loc.restauracion.*.hours"] = ['nullable', 'string', 'max:120'];
            $rules["t.$loc.restauracion.*.price"] = ['nullable', 'string', 'max:80'];
            $rules["t.$loc.restauracion.*.distance"] = ['nullable', 'string', 'max:120'];
            $rules["t.$loc.restauracion.*.link"] = ['nullable', 'string', 'max:500'];
            // Restaurante propio (por idioma): descripción HTML, texto del botón y PDF.
            $rules["t.$loc.restaurante_descripcion"] = ['nullable', 'string', 'max:30000'];
            $rules["t.$loc.restaurante_carta_label"] = ['nullable', 'string', 'max:120'];
            $rules["t.$loc.restaurante_carta_pdf"] = ['nullable', 'string', 'max:255'];
            $rules["t.$loc.rooms"] = ['nullable', 'array', 'max:12'];
            $rules["t.$loc.rooms.*.photos"] = ['nullable', 'array', 'max:3'];
            $rules["t.$loc.rooms.*.photos.*"] = ['nullable', 'string', 'max:500'];
            $rules["t.$loc.rooms.*.title"] = ['nullable', 'string', 'max:250'];
            $rules["t.$loc.rooms.*.subtitle"] = ['nullable', 'string', 'max:8000'];
        }

        $data = $request->validate($rules);

        DB::transaction(function () use ($request, $hotel, $plan, $enabled, $data) {
            // 1) Cabecera + botón de reserva (en el hotel)
            if (! empty($data['idioma_default'])) {
                $hotel->idioma_default = $data['idioma_default'];
            }
            $hotel->logo_type = $data['logo_type'];
            $hotel->logo_width = $data['logo_width'] ?? null;
            $hotel->logo_icon = $data['logo_icon'] ?? null;
            $hotel->logo_icon_color = $data['logo_icon_color'] ?? null;
            $hotel->logo_text_color = $data['logo_text_color'] ?? null;
            $hotel->nav_house_label = ($data['nav_house_label'] ?? 'auto') === 'auto' ? null : $data['nav_house_label'];
            $hotel->reservation_platform = $data['reservation_platform'] ?? null;
            $hotel->reservation_url = $data['reservation_url'] ?? null;
            $hotel->reservation_mode = $data['reservation_mode'] ?? 'modal';
            $hotel->reservation_label = $data['reservation_label'] ?? 'disponibilidad';

            // Sub-cabecera Premium: teléfono/email del hotel + redes (solo desde el editor premium).
            if ($plan === 'premium') {
                $hotel->telefono = $data['phone'] ?? null;
                $hotel->email_contacto = $data['email'] ?? null;
                $hotel->social_facebook = $data['social_facebook'] ?? null;
                $hotel->social_instagram = $data['social_instagram'] ?? null;
                $hotel->social_x = $data['social_x'] ?? null;
                $hotel->social_tiktok = $data['social_tiktok'] ?? null;
                $hotel->whatsapp = $data['whatsapp'] ?? null;
                $hotel->whatsapp_size = $data['whatsapp_size'] ?? null;
                $hotel->reviews_source = $data['reviews_source'] ?? 'none';
                $hotel->reviews_rating = $data['reviews_rating'] ?? null;
                $hotel->reviews_count = $data['reviews_count'] ?? null;
                $hotel->restauracion_type = $data['restauracion_type'] ?? 'none';
                // Horario del restaurante propio (compartido entre idiomas).
                $hotel->restaurante_horario = $this->cleanHorario($data['restaurante_horario'] ?? null);
            }

            if ($request->hasFile('logo')) {
                $old = $hotel->logo_path;
                $hotel->logo_path = $this->images->storeLogo($hotel, $request->file('logo'));
                $prefix = '/hotels/'.$hotel->id.'/';
                if ($old && str_starts_with($old, $prefix)) {
                    $this->images->delete($hotel, ltrim(substr($old, strlen('/hotels/')), '/'));
                }
            }

            // Favicon propio del hotel (se genera el .ico a partir del icono 1:1 subido).
            if ($request->hasFile('favicon')) {
                $oldFav = $hotel->favicon_path;
                $hotel->favicon_path = $this->images->storeFavicon($hotel, $request->file('favicon'));
                $prefix = '/hotels/'.$hotel->id.'/';
                if ($oldFav && str_starts_with($oldFav, $prefix)) {
                    $this->images->delete($hotel, ltrim(substr($oldFav, strlen('/hotels/')), '/'));
                }
            }

            // Imagen de la sección "Acerca de este espacio" (relativa; imageUrl añade /hotels/{id}/)
            if ($request->hasFile('about_image')) {
                $oldAbout = $hotel->about_image;
                $hotel->about_image = basename($this->images->store($hotel, $request->file('about_image')));
                if ($oldAbout && ! str_starts_with($oldAbout, 'http') && ! str_starts_with($oldAbout, '/')) {
                    $this->images->delete($hotel, $hotel->id.'/'.ltrim($oldAbout, '/'));
                }
            }

            $hotel->save();

            // El middleware tenant cachea el hotel 60s; lo invalidamos para que los
            // cambios (cabecera, sub-cabecera, redes…) se vean al instante.
            foreach (array_filter([$hotel->dominio_demo, $hotel->dominio_custom]) as $d) {
                Cache::forget('tenant:hotel:domain:'.$d);
            }

            // 2) Datos compartidos del contenido (iguales en todos los idiomas).
            // Los colores no se tocan aquí: la Básica usa una paleta fija.
            // La galería se gestiona aparte (AJAX) sobre el idioma por defecto;
            // aquí la propagamos a todos los idiomas para que compartan fotos.
            $default = $hotel->idioma_default ?? 'es';
            $sharedGallery = optional(
                HotelContent::where(['hotel_id' => $hotel->id, 'plan' => $plan, 'idioma' => $default])->first()
            )->galeria_fotos;

            $sharedContent = [
                'direccion' => $data['direccion'] ?? null,
                'ciudad' => $data['ciudad'] ?? null,
                'codigo_postal' => $data['codigo_postal'] ?? null,
                'latitud' => $data['latitud'] ?? null,
                'longitud' => $data['longitud'] ?? null,
                'galeria_fotos' => is_array($sharedGallery) ? array_values($sharedGallery) : [],
            ];

            // 3) Contenido por idioma. La información común se guarda en AMBOS planes:
            //    básica y premium comparten todo lo básico (si cambias algo aquí, se
            //    refleja en el otro plan). La premium añadirá sus campos extra aparte,
            //    que NO se tocan al propagar (no están en $payload).
            $otherPlan = $plan === 'basic' ? 'premium' : 'basic';

            foreach ($enabled as $loc) {
                $t = $data['t'][$loc] ?? [];
                $heroFeatures = $this->cleanFeatures($t['hero_features'] ?? null);
                $features = $this->cleanFeatures($t['features'] ?? null);
                $faq = $this->cleanFaq($t['faq'] ?? null);
                $reviews = $plan === 'premium' ? $this->cleanReviews($t['reviews'] ?? null) : [];
                $entornoItems = $plan === 'premium' ? $this->cleanEntorno($hotel, $t['entorno'] ?? null) : [];
                $restItems = $plan === 'premium' ? $this->cleanRestauracion($hotel, $t['restauracion'] ?? null) : [];
                $roomsItems = $plan === 'premium' ? $this->cleanRooms($t['rooms'] ?? null) : [];

                $hasContent = ! empty($t['hero_titulo']) || ! empty($t['descripcion'])
                    || ! empty($heroFeatures) || ! empty($features) || ! empty($faq) || ! empty($reviews)
                    || ! empty($entornoItems) || ! empty($t['entorno_title'])
                    || ! empty($restItems) || ! empty($t['restauracion_title']) || ! empty($roomsItems)
                    || ! empty($t['restaurante_descripcion']) || ! empty($t['restaurante_carta_pdf']);
                if (! $hasContent) {
                    continue; // idioma sin rellenar: no creamos fila vacía
                }

                $payload = array_merge($sharedContent, [
                    // No autorellenar con el nombre del hotel: si va vacío se guarda vacío
                    // (la web pública ya muestra el nombre del hotel como fallback) y así
                    // "Traducir" puede rellenar ese idioma en vez de saltarlo por estar lleno.
                    // Cadena vacía (no null): la columna hero_titulo es NOT NULL.
                    'hero_titulo' => $t['hero_titulo'] ?? '',
                    'hero_title_size' => $t['hero_title_size'] ?? null,
                    'hero_subtitulo' => $t['hero_subtitulo'] ?? null,
                    'hero_subtitle_size' => $t['hero_subtitle_size'] ?? null,
                    'hero_features' => $heroFeatures,
                    'descripcion' => $t['descripcion'] ?? null,
                    'about_title' => $t['about_title'] ?? null,
                    'features' => $features,
                    'services_title' => $t['services_title'] ?? null,
                    'faq' => $faq,
                    'faq_title' => $t['faq_title'] ?? null,
                    'contact_title' => $t['contact_title'] ?? null,
                    'contact_subtitle' => $t['contact_subtitle'] ?? null,
                    'reservation_button_text' => $t['reservation_button_text'] ?? null,
                    'meta_title' => $t['meta_title'] ?? null,
                    'meta_description' => $t['meta_description'] ?? null,
                ]);

                // Plan actual: se publica. Las reseñas son premium-only (no se propagan).
                $current = array_merge($payload, ['publicado' => true]);
                if ($plan === 'premium') {
                    $current['reviews_title'] = $t['reviews_title'] ?? null;
                    $current['reviews'] = $reviews;
                    $current['entorno_title'] = $t['entorno_title'] ?? null;
                    $current['entorno_subtitle'] = $t['entorno_subtitle'] ?? null;
                    $current['entorno_items'] = $entornoItems;
                    $current['restauracion_title'] = $t['restauracion_title'] ?? null;
                    $current['restauracion_subtitle'] = $t['restauracion_subtitle'] ?? null;
                    $current['restauracion_items'] = $restItems;
                    // Restaurante propio (por idioma): descripción, botón y PDF de la carta.
                    $current['restaurante_descripcion'] = $t['restaurante_descripcion'] ?? null;
                    $current['restaurante_carta_label'] = isset($t['restaurante_carta_label']) ? trim((string) $t['restaurante_carta_label']) : null;
                    $current['restaurante_carta_pdf'] = isset($t['restaurante_carta_pdf']) ? trim((string) $t['restaurante_carta_pdf']) : null;
                    $current['rooms_items'] = $roomsItems;
                }
                HotelContent::updateOrCreate(
                    ['hotel_id' => $hotel->id, 'plan' => $plan, 'idioma' => $loc],
                    $current
                );

                // Otro plan: mismos campos comunes (comparten casi todo) y sus
                // posibles campos extra (no incluidos en $payload) se conservan.
                // Lo publicamos también: al guardar una web (p. ej. premium) la otra
                // (básica) queda igualmente disponible sin tener que entrar a guardarla.
                $other = HotelContent::firstOrNew(['hotel_id' => $hotel->id, 'plan' => $otherPlan, 'idioma' => $loc]);
                $other->fill($payload);
                $other->publicado = true;
                $other->save();
            }

            AuditService::log('hotel.web.save', $hotel->id, datosNuevos: ['plan' => $plan, 'idiomas' => $enabled]);
        });

        $msg = 'Web '.($plan === 'basic' ? 'básica' : 'premium').' guardada.';

        // Guardado por pestaña (AJAX): respondemos JSON y la página no se recarga.
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg]);
        }

        return redirect()
            ->route('admin.hotels.web.show', [$hotel, $plan])
            ->with('flash_success', $msg);
    }

    /**
     * AJAX: traduce los textos del idioma origen a todos los demás habilitados,
     * incluyendo el texto de destacados y características (manteniendo el icono).
     */
    public function translateAll(Request $request, Hotel $hotel, string $plan)
    {
        abort_unless(in_array($plan, self::PLANS, true), 404);

        $data = $request->validate([
            'source_locale' => ['required', Rule::in(array_keys(config('roomlyz.locales')))],
            'fields' => ['required', 'array'],
            'fields.hero_titulo' => ['nullable', 'string', 'max:200'],
            'fields.hero_subtitulo' => ['nullable', 'string', 'max:300'],
            'fields.descripcion' => ['nullable', 'string', 'max:20000'],
            'fields.about_title' => ['nullable', 'string', 'max:150'],
            'fields.meta_title' => ['nullable', 'string', 'max:70'],
            'fields.meta_description' => ['nullable', 'string', 'max:160'],
            'fields.reservation_button_text' => ['nullable', 'string', 'max:80'],
            'fields.services_title' => ['nullable', 'string', 'max:150'],
            'fields.faq_title' => ['nullable', 'string', 'max:150'],
            'fields.contact_title' => ['nullable', 'string', 'max:150'],
            'fields.hero_features' => ['nullable', 'array', 'max:5'],
            'fields.features' => ['nullable', 'array', 'max:100'],
            'fields.faq' => ['nullable', 'array', 'max:10'],
        ]);

        if (! $this->openai->isConfigured()) {
            return response()->json(['error' => 'OpenAI no configurado'], 503);
        }

        $src = $data['source_locale'];
        $targets = array_values(array_filter($this->editorLocales(), fn ($l) => $l !== $src));
        $flat = ['hero_titulo', 'hero_subtitulo', 'descripcion', 'about_title', 'services_title', 'faq_title', 'contact_title', 'meta_title', 'meta_description', 'reservation_button_text'];
        $out = [];

        try {
            foreach ($targets as $target) {
                $row = [];
                foreach ($flat as $field) {
                    $val = $data['fields'][$field] ?? '';
                    $row[$field] = $val ? $this->openai->translate((string) $val, $src, $target) : '';
                }
                foreach (['hero_features', 'features'] as $listField) {
                    $row[$listField] = $this->translateFeatures($data['fields'][$listField] ?? [], $src, $target);
                }
                $row['faq'] = $this->translateFaq($data['fields']['faq'] ?? [], $src, $target);
                $out[$target] = $row;
            }

            return response()->json(['translations' => $out]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * AJAX: borra TODAS las traducciones (todos los idiomas menos el principal)
     * de este plan, eliminando sus filas de hotel_content. El idioma por defecto
     * no se toca. Tras esto, los campos de los demás idiomas quedan vacíos.
     */
    public function clearTranslations(Request $request, Hotel $hotel, string $plan)
    {
        abort_unless(in_array($plan, self::PLANS, true), 404);

        $default = $hotel->idioma_default ?: 'es';

        $deleted = HotelContent::where('hotel_id', $hotel->id)
            ->where('plan', $plan)
            ->where('idioma', '!=', $default)
            ->delete();

        AuditService::log('hotel.web.clear_translations', $hotel->id, datosNuevos: ['plan' => $plan, 'deleted' => $deleted]);

        return response()->json(['ok' => true, 'deleted' => $deleted]);
    }

    /**
     * AJAX: traduce un pequeño lote de textos (1-3) de un idioma a otro.
     * El editor lo llama campo a campo / item a item para no agotar el tiempo
     * de la petición (antes traducía todo de golpe y daba timeout).
     */
    public function translateUnit(Request $request, Hotel $hotel, string $plan)
    {
        abort_unless(in_array($plan, self::PLANS, true), 404);

        $data = $request->validate([
            'source_locale' => ['required', Rule::in(array_keys(config('roomlyz.locales')))],
            'target_locale' => ['required', Rule::in(array_keys(config('roomlyz.locales')))],
            'texts' => ['required', 'array', 'max:4'],
            'texts.*' => ['nullable', 'string', 'max:20000'],
            'html' => ['nullable', 'boolean'],
        ]);

        if (! $this->openai->isConfigured()) {
            return response()->json(['error' => 'OpenAI no configurado'], 503);
        }

        // Solo la descripción admite HTML; el resto de campos son texto plano,
        // así que limpiamos cualquier etiqueta que la IA pueda añadir (p. ej. <p>).
        $keepHtml = (bool) ($data['html'] ?? false);

        try {
            $out = [];
            foreach ($data['texts'] as $key => $val) {
                $val = (string) $val;
                if ($val === '') {
                    $out[$key] = '';
                    continue;
                }
                $translated = $this->openai->translate($val, $data['source_locale'], $data['target_locale']);
                $out[$key] = $keepHtml
                    ? $translated
                    : trim(html_entity_decode(strip_tags($translated), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }
            return response()->json(['texts' => $out]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * AJAX: genera una descripción original (HTML, 3 párrafos con negritas) a
     * partir de un texto pegado (Booking/otra web), en el idioma indicado.
     */
    public function generateDescription(Request $request, Hotel $hotel, string $plan)
    {
        abort_unless(in_array($plan, self::PLANS, true), 404);
        $data = $request->validate([
            'source' => ['required', 'string', 'min:20', 'max:8000'],
            'locale' => ['required', Rule::in(array_keys(config('roomlyz.locales')))],
        ]);

        if (! $this->openai->isConfigured()) {
            return response()->json(['error' => 'OpenAI no configurado'], 503);
        }

        try {
            return response()->json(['descripcion' => $this->openai->describeFromSource($data['source'], $data['locale'])]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // ===================== Galería (AJAX) =====================
    // La galería es compartida entre idiomas: se gestiona sobre el idioma por
    // defecto y se sincroniza a todas las filas de contenido del plan.

    public function galleryUpload(Request $request, Hotel $hotel, string $plan)
    {
        abort_unless(in_array($plan, self::PLANS, true), 404);
        $request->validate([
            'files' => ['required', 'array'],
            'files.*' => ['file', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
        ]);

        // La galería se comparte con Premium, así que permitimos subir hasta 100
        // aunque la Básica solo muestre las 5 primeras en su web pública.
        $max = max(100, (int) config('roomlyz.plans.'.$plan.'.limits.images'));
        $content = $this->defaultContent($hotel, $plan);
        $gallery = is_array($content->galeria_fotos) ? array_values($content->galeria_fotos) : [];

        $allowed = max(0, $max - count($gallery));
        if ($allowed === 0) {
            return response()->json(['error' => "Has alcanzado el límite de {$max} fotos para esta web."], 422);
        }

        foreach (array_slice($request->file('files'), 0, $allowed) as $file) {
            // store() devuelve "{id}/archivo"; guardamos solo el nombre relativo
            // porque HotelContent::imageUrl() ya antepone /hotels/{id}/.
            $stored = $this->images->store($hotel, $file);
            $gallery[] = ['path' => basename($stored)];
        }

        $this->syncGallery($hotel, $plan, $gallery);

        return response()->json(['gallery' => $this->galleryPayload($content, $gallery), 'max' => $max]);
    }

    public function galleryDelete(Request $request, Hotel $hotel, string $plan)
    {
        abort_unless(in_array($plan, self::PLANS, true), 404);
        $request->validate(['path' => ['required', 'string', 'max:300']]);

        $target = $request->input('path');
        $content = $this->defaultContent($hotel, $plan);

        $gallery = array_values(array_filter(
            (array) ($content->galeria_fotos ?? []),
            fn ($i) => (is_array($i) ? ($i['path'] ?? null) : $i) !== $target
        ));

        $this->syncGallery($hotel, $plan, $gallery);
        // El path guardado es relativo (sin id); reconstruimos {id}/archivo para borrar.
        if (! str_starts_with($target, 'http')) {
            $this->images->delete($hotel, $hotel->id.'/'.ltrim($target, '/'));
        }

        return response()->json(['gallery' => $this->galleryPayload($content, $gallery)]);
    }

    /** Reordena la galería al nuevo orden recibido (la 1ª foto es la portada/hero). */
    public function galleryReorder(Request $request, Hotel $hotel, string $plan)
    {
        abort_unless(in_array($plan, self::PLANS, true), 404);
        $data = $request->validate([
            'paths' => ['required', 'array'],
            'paths.*' => ['string', 'max:300'],
        ]);

        $content = $this->defaultContent($hotel, $plan);

        // Indexamos las fotos actuales por su path para recolocarlas en el nuevo orden.
        $byPath = [];
        foreach ((array) ($content->galeria_fotos ?? []) as $item) {
            $p = is_array($item) ? ($item['path'] ?? null) : $item;
            if ($p !== null) {
                $byPath[$p] = $item;
            }
        }

        $ordered = [];
        foreach ($data['paths'] as $p) {
            if (isset($byPath[$p])) {
                $ordered[] = $byPath[$p];
                unset($byPath[$p]);
            }
        }
        // Por seguridad, conservamos al final cualquier foto que no viniera en la lista.
        foreach ($byPath as $item) {
            $ordered[] = $item;
        }

        $this->syncGallery($hotel, $plan, $ordered);

        return response()->json(['gallery' => $this->galleryPayload($content, $ordered)]);
    }

    /** AJAX: sube una imagen para un lugar de "El entorno" y devuelve su URL pública. */
    public function entornoImageUpload(Request $request, Hotel $hotel, string $plan)
    {
        abort_unless(in_array($plan, self::PLANS, true), 404);
        $request->validate([
            'image' => ['required', 'file', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
        ]);

        // store() devuelve "{id}/archivo"; devolvemos la URL pública completa
        // (se guarda tal cual en entorno_items, igual que la foto de una reseña).
        $stored = $this->images->store($hotel, $request->file('image'));

        return response()->json(['url' => asset('hotels/'.$hotel->id.'/'.basename($stored))]);
    }

    /**
     * "Generar imagen": busca en Google Images la primera imagen para el texto
     * (nombre del lugar/sitio) usando un proxy de Ajustes y devuelve su URL. El
     * front la pone como imagen del item; al guardar se descarga al servidor.
     */
    public function generateImage(Request $request, Hotel $hotel, string $plan, GoogleImageScraperService $scraper)
    {
        abort_unless(in_array($plan, self::PLANS, true), 404);
        $data = $request->validate([
            'query' => ['required', 'string', 'max:150'],
            'skip' => ['nullable', 'integer', 'min:0', 'max:50'],
        ]);

        $url = $scraper->firstImage($data['query'], (int) ($data['skip'] ?? 0));
        if (! $url) {
            return response()->json([
                'error' => $scraper->lastError()
                    ?: 'No se pudo obtener una imagen. Prueba con otra búsqueda o revisa la API/proxies en Ajustes.',
            ], 422);
        }

        return response()->json(['url' => $url]);
    }

    // ============ Restaurante propio: galería (7 fotos) + carta PDF ============
    // La galería y el horario son compartidos (van en el hotel, no por idioma).
    // La galería se gestiona por AJAX igual que la galería principal.

    private const RESTAURANTE_GALLERY_MAX = 7;

    public function restauranteGalleryUpload(Request $request, Hotel $hotel, string $plan)
    {
        abort_unless(in_array($plan, self::PLANS, true), 404);
        $request->validate([
            'files' => ['required', 'array'],
            'files.*' => ['file', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
        ]);

        $gallery = array_values((array) ($hotel->restaurante_galeria ?? []));
        $allowed = max(0, self::RESTAURANTE_GALLERY_MAX - count($gallery));
        if ($allowed === 0) {
            return response()->json(['error' => 'Máximo '.self::RESTAURANTE_GALLERY_MAX.' fotos (1 principal + 6 de galería).'], 422);
        }

        foreach (array_slice($request->file('files'), 0, $allowed) as $file) {
            $stored = $this->images->store($hotel, $file);
            $gallery[] = ['path' => basename($stored)];
        }

        $hotel->restaurante_galeria = $gallery;
        $hotel->save();
        $this->forgetTenantCache($hotel);

        return response()->json(['gallery' => $this->restauranteGalleryPayload($hotel, $gallery), 'max' => self::RESTAURANTE_GALLERY_MAX]);
    }

    public function restauranteGalleryDelete(Request $request, Hotel $hotel, string $plan)
    {
        abort_unless(in_array($plan, self::PLANS, true), 404);
        $request->validate(['path' => ['required', 'string', 'max:300']]);

        $target = $request->input('path');
        $gallery = array_values(array_filter(
            (array) ($hotel->restaurante_galeria ?? []),
            fn ($i) => (is_array($i) ? ($i['path'] ?? null) : $i) !== $target
        ));

        $hotel->restaurante_galeria = $gallery;
        $hotel->save();
        $this->forgetTenantCache($hotel);

        if (! str_starts_with($target, 'http')) {
            $this->images->delete($hotel, $hotel->id.'/'.ltrim($target, '/'));
        }

        return response()->json(['gallery' => $this->restauranteGalleryPayload($hotel, $gallery)]);
    }

    /** Reordena la galería del restaurante (la 1ª foto es la principal/hero). */
    public function restauranteGalleryReorder(Request $request, Hotel $hotel, string $plan)
    {
        abort_unless(in_array($plan, self::PLANS, true), 404);
        $data = $request->validate([
            'paths' => ['required', 'array'],
            'paths.*' => ['string', 'max:300'],
        ]);

        $byPath = [];
        foreach ((array) ($hotel->restaurante_galeria ?? []) as $item) {
            $p = is_array($item) ? ($item['path'] ?? null) : $item;
            if ($p !== null) {
                $byPath[$p] = $item;
            }
        }

        $ordered = [];
        foreach ($data['paths'] as $p) {
            if (isset($byPath[$p])) {
                $ordered[] = $byPath[$p];
                unset($byPath[$p]);
            }
        }
        foreach ($byPath as $item) {
            $ordered[] = $item;
        }

        $hotel->restaurante_galeria = $ordered;
        $hotel->save();
        $this->forgetTenantCache($hotel);

        return response()->json(['gallery' => $this->restauranteGalleryPayload($hotel, $ordered)]);
    }

    /** AJAX: sube el PDF de la carta y devuelve su ruta relativa + URL pública. */
    public function restauranteMenuUpload(Request $request, Hotel $hotel, string $plan)
    {
        abort_unless(in_array($plan, self::PLANS, true), 404);
        $request->validate([
            'pdf' => ['required', 'file', 'mimes:pdf', 'max:12288'],
        ]);

        // basename: guardamos solo el nombre; fileUrl() ya antepone /hotels/{id}/.
        $path = basename($this->images->storePdf($hotel, $request->file('pdf')));

        return response()->json(['path' => $path, 'url' => $hotel->fileUrl($path)]);
    }

    private function restauranteGalleryPayload(Hotel $hotel, array $gallery): array
    {
        $out = [];
        foreach ($gallery as $item) {
            $path = is_array($item) ? ($item['path'] ?? null) : $item;
            if ($path) {
                $out[] = ['path' => $path, 'url' => $hotel->fileUrl($path)];
            }
        }
        return $out;
    }

    /** Invalida el caché del middleware tenant para reflejar cambios al instante. */
    private function forgetTenantCache(Hotel $hotel): void
    {
        foreach (array_filter([$hotel->dominio_demo, $hotel->dominio_custom]) as $d) {
            Cache::forget('tenant:hotel:domain:'.strtolower($d));
        }
    }

    /**
     * Sanea el horario semanal del restaurante. Estructura esperada por día
     * (mon..sun): ['closed' => bool, 'ranges' => [['08:00','15:00'], ...]].
     * Conserva como máximo 2 franjas por día y descarta las horas inválidas.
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
                    $from = $this->normalizeTime($range['from'] ?? ($range[0] ?? ''));
                    $to = $this->normalizeTime($range['to'] ?? ($range[1] ?? ''));
                    if ($from !== '' && $to !== '') {
                        $ranges[] = ['from' => $from, 'to' => $to];
                    }
                    if (count($ranges) >= 2) {
                        break;
                    }
                }
            }
            // Solo guardamos el día si está marcado cerrado o tiene alguna franja.
            if ($closed || ! empty($ranges)) {
                $out[$day] = ['closed' => $closed, 'ranges' => $ranges];
            }
        }
        return $out;
    }

    /** Normaliza "HH:MM" (00:00–23:59) o devuelve cadena vacía si no es válida. */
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

    /** Fila de contenido del idioma por defecto (la crea vacía si no existe). */
    private function defaultContent(Hotel $hotel, string $plan): HotelContent
    {
        return HotelContent::firstOrCreate(
            ['hotel_id' => $hotel->id, 'plan' => $plan, 'idioma' => $hotel->idioma_default ?? 'es'],
            ['hero_titulo' => $hotel->nombre, 'publicado' => false],
        );
    }

    /** Aplica la misma galería a TODAS las filas del hotel (básica y premium, todos los idiomas). */
    private function syncGallery(Hotel $hotel, string $plan, array $gallery): void
    {
        HotelContent::where('hotel_id', $hotel->id)
            ->get()
            ->each(function (HotelContent $c) use ($gallery) {
                $c->galeria_fotos = $gallery;
                $c->save();
            });
    }

    private function galleryPayload(HotelContent $content, array $gallery): array
    {
        $out = [];
        foreach ($gallery as $item) {
            $path = is_array($item) ? ($item['path'] ?? null) : $item;
            if ($path) {
                $out[] = ['path' => $path, 'url' => $content->imageUrl($path)];
            }
        }
        return $out;
    }

    private function translateFeatures(mixed $list, string $src, string $target): array
    {
        if (! is_array($list)) {
            return [];
        }
        $out = [];
        foreach ($list as $item) {
            if (! is_array($item)) {
                continue;
            }
            // Mantenemos TODAS las filas (mismo icono y orden en todos los idiomas);
            // solo traducimos el texto si lo hay.
            $text = trim((string) ($item['text'] ?? ''));
            $out[] = [
                'icon' => $item['icon'] ?? null,
                'text' => $text !== '' ? $this->openai->translate($text, $src, $target) : '',
            ];
        }
        return $out;
    }

    private function cleanFeatures(mixed $list): array
    {
        if (! is_array($list)) {
            return [];
        }
        $out = [];
        foreach ($list as $item) {
            if (! is_array($item)) {
                continue;
            }
            $text = isset($item['text']) ? trim((string) $item['text']) : '';
            if ($text === '') {
                continue;
            }
            $icon = isset($item['icon']) ? trim((string) $item['icon']) : '';
            $out[] = ['icon' => ($icon !== '' && Icons::exists($icon)) ? $icon : null, 'text' => $text];
        }
        return $out;
    }

    /** Limpia las preguntas frecuentes: descarta las que no tienen pregunta. */
    private function cleanFaq(mixed $list): array
    {
        if (! is_array($list)) {
            return [];
        }
        $out = [];
        foreach ($list as $item) {
            if (! is_array($item)) {
                continue;
            }
            $q = isset($item['q']) ? trim((string) $item['q']) : '';
            $a = isset($item['a']) ? trim((string) $item['a']) : '';
            if ($q === '') {
                continue;
            }
            $out[] = ['q' => $q, 'a' => $a];
            if (count($out) >= 10) {
                break;
            }
        }
        return $out;
    }

    /** Limpia las reseñas: descarta las que no tienen ni nombre ni texto (máx 9). */
    private function cleanReviews(mixed $list): array
    {
        if (! is_array($list)) {
            return [];
        }
        $out = [];
        foreach ($list as $item) {
            if (! is_array($item)) {
                continue;
            }
            $name = isset($item['name']) ? trim((string) $item['name']) : '';
            $text = isset($item['text']) ? trim((string) $item['text']) : '';
            if ($name === '' && $text === '') {
                continue;
            }
            $rating = (int) ($item['rating'] ?? 5);
            $out[] = [
                'photo' => isset($item['photo']) ? trim((string) $item['photo']) : '',
                'name' => $name,
                'date' => isset($item['date']) ? trim((string) $item['date']) : '',
                'rating' => max(1, min(5, $rating ?: 5)),
                'source' => in_array(($item['source'] ?? ''), ['google', 'booking'], true) ? (string) $item['source'] : '',
                'text' => $text,
            ];
            if (count($out) >= 9) {
                break;
            }
        }
        return $out;
    }

    /** Caché por petición: URL externa → URL local ya descargada (evita re-descargas por idioma). */
    private array $imageUrlCache = [];

    /**
     * Normaliza el valor de una imagen de item antes de guardarlo:
     *   - URL externa (http/https): se descarga, optimiza y guarda → URL nuestra.
     *     Si la descarga falla, conserva la URL original (al menos se ve).
     *   - data URI base64 (data:image/...;base64,...): se decodifica, optimiza y
     *     guarda → URL nuestra. Si falla, se descarta (no guardamos el base64
     *     gigante en la BD).
     *   - Si ya es una imagen nuestra o no es ni URL ni data URI, se deja tal cual.
     */
    private function localizeImage(Hotel $hotel, string $img): string
    {
        $img = trim($img);
        if ($img === '') {
            return '';
        }
        if (str_contains($img, '/hotels/'.$hotel->id.'/')) {
            return $img; // ya es una imagen subida nuestra
        }
        if (isset($this->imageUrlCache[$img])) {
            return $this->imageUrlCache[$img];
        }
        // Imagen embebida en base64
        if (preg_match('#^data:image/#i', $img)) {
            $stored = $this->images->storeFromData($hotel, $img);
            $local = $stored ? asset('hotels/'.$hotel->id.'/'.basename($stored)) : '';

            return $this->imageUrlCache[$img] = $local;
        }
        if (! preg_match('#^https?://#i', $img)) {
            return $img;
        }
        $stored = $this->images->storeFromUrl($hotel, $img);
        $local = $stored ? asset('hotels/'.$hotel->id.'/'.basename($stored)) : $img;

        return $this->imageUrlCache[$img] = $local;
    }

    /** Limpia los elementos de "El entorno": descarta los vacíos (máx 6). */
    private function cleanEntorno(Hotel $hotel, mixed $list): array
    {
        if (! is_array($list)) {
            return [];
        }
        $out = [];
        foreach ($list as $item) {
            if (! is_array($item)) {
                continue;
            }
            $title = isset($item['title']) ? trim((string) $item['title']) : '';
            $desc = isset($item['description']) ? trim((string) $item['description']) : '';
            $img = isset($item['image']) ? trim((string) $item['image']) : '';
            if ($title === '' && $desc === '' && $img === '') {
                continue;
            }
            $out[] = ['image' => $this->localizeImage($hotel, $img), 'title' => $title, 'description' => $desc];
            if (count($out) >= 6) {
                break;
            }
        }
        return $out;
    }

    /** Limpia los elementos de "Restauración": descarta los vacíos (máx 30). */
    private function cleanRestauracion(Hotel $hotel, mixed $list): array
    {
        if (! is_array($list)) {
            return [];
        }
        $out = [];
        foreach ($list as $item) {
            if (! is_array($item)) {
                continue;
            }
            $title = isset($item['title']) ? trim((string) $item['title']) : '';
            $desc = isset($item['description']) ? trim((string) $item['description']) : '';
            $img = isset($item['image']) ? trim((string) $item['image']) : '';
            if ($title === '' && $desc === '' && $img === '') {
                continue;
            }
            $out[] = [
                'image' => $this->localizeImage($hotel, $img),
                'title' => $title,
                'description' => $desc,
                'tag' => trim((string) ($item['tag'] ?? '')),
                'hours' => isset($item['hours']) ? trim((string) $item['hours']) : '',
                'price' => isset($item['price']) ? trim((string) $item['price']) : '',
                'distance' => isset($item['distance']) ? trim((string) $item['distance']) : '',
                'link' => isset($item['link']) ? trim((string) $item['link']) : '',
            ];
            if (count($out) >= 30) {
                break;
            }
        }
        return $out;
    }

    /** Limpia las habitaciones: fotos (máx 3), título y subtítulo; descarta vacías (máx 12). */
    private function cleanRooms(mixed $list): array
    {
        if (! is_array($list)) {
            return [];
        }
        $out = [];
        foreach ($list as $item) {
            if (! is_array($item)) {
                continue;
            }
            $title = isset($item['title']) ? trim((string) $item['title']) : '';
            $subtitle = isset($item['subtitle']) ? trim((string) $item['subtitle']) : '';
            $photos = [];
            foreach ((array) ($item['photos'] ?? []) as $p) {
                $p = trim((string) $p);
                if ($p !== '') {
                    $photos[] = $p;
                }
                if (count($photos) >= 3) {
                    break;
                }
            }
            if ($title === '' && empty($photos)) {
                continue;
            }
            $out[] = ['photos' => $photos, 'title' => $title, 'subtitle' => $subtitle];
            if (count($out) >= 12) {
                break;
            }
        }
        return $out;
    }

    /** Traduce pregunta y respuesta de cada FAQ, manteniendo el orden. */
    private function translateFaq(mixed $list, string $src, string $target): array
    {
        if (! is_array($list)) {
            return [];
        }
        $out = [];
        foreach ($list as $item) {
            if (! is_array($item)) {
                continue;
            }
            // Mantenemos todas las filas (mismo nº/orden en todos los idiomas);
            // solo traducimos lo que tenga texto.
            $q = trim((string) ($item['q'] ?? ''));
            $a = trim((string) ($item['a'] ?? ''));
            $out[] = [
                'q' => $q !== '' ? $this->openai->translate($q, $src, $target) : '',
                'a' => $a !== '' ? $this->openai->translate($a, $src, $target) : '',
            ];
        }
        return $out;
    }

    /**
     * El editor del admin trabaja SIEMPRE con los 7 idiomas (traducimos todo).
     * El cliente decide después en qué idiomas publica su web (languages_enabled).
     */
    private function editorLocales(): array
    {
        return array_keys(config('roomlyz.locales'));
    }
}
