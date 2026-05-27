<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHotelContentRequest;
use App\Http\Requests\Admin\UploadHotelImageRequest;
use App\Models\Hotel;
use App\Models\HotelContent;
use App\Services\AuditService;
use App\Services\HotelImageService;
use App\Services\TranslationQueueService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class HotelContentController extends Controller
{
    public function __construct(
        private HotelImageService $images,
        private TranslationQueueService $translations,
    ) {
    }

    /**
     * Encola jobs de traducción de este content a todos los demás idiomas del hotel.
     */
    public function enqueueTranslations(Hotel $hotel, string $plan, string $idioma)
    {
        $this->validatePlanLocale($plan, $idioma);
        $count = $this->translations->enqueueHotelContent($hotel, $plan, $idioma);
        AuditService::log('hotel_content.translate.enqueued', $hotel->id, datosNuevos: ['plan' => $plan, 'from' => $idioma, 'count' => $count]);

        return redirect()->route('admin.hotels.contents.edit', [$hotel, $plan, $idioma])
            ->with('flash_success', "Encoladas {$count} traducciones. Se procesan automáticamente en los próximos minutos.");
    }

    /**
     * Matriz 3 planes × N idiomas con estado de cada celda.
     */
    public function index(Hotel $hotel)
    {
        $locales = config('roomlyz.locales');
        $plans = ['basic', 'premium'];

        $existing = HotelContent::query()
            ->where('hotel_id', $hotel->id)
            ->get(['id', 'plan', 'idioma', 'publicado', 'updated_at'])
            ->keyBy(fn ($c) => $c->plan.'.'.$c->idioma);

        return view('admin.hotels.contents.index', [
            'hotel' => $hotel,
            'plans' => $plans,
            'locales' => $locales,
            'matrix' => $existing,
        ]);
    }

    /**
     * Muestra el editor para un (hotel, plan, idioma).
     * Si no existe registro aún, crea uno en blanco en memoria para el form.
     */
    public function edit(Request $request, Hotel $hotel, string $plan, string $idioma)
    {
        $this->validatePlanLocale($plan, $idioma);

        $content = HotelContent::firstOrNew([
            'hotel_id' => $hotel->id,
            'plan' => $plan,
            'idioma' => $idioma,
        ], [
            'hero_titulo' => '',
            'color_primario' => '#1a3c5e',
            'color_acento' => '#c9a84c',
            'servicios' => [],
            'galeria_fotos' => [],
            'publicado' => false,
        ]);

        return view('admin.hotels.contents.edit', [
            'hotel' => $hotel,
            'plan' => $plan,
            'idioma' => $idioma,
            'content' => $content,
            'locales' => config('roomlyz.locales'),
        ]);
    }

    public function update(UpdateHotelContentRequest $request, Hotel $hotel, string $plan, string $idioma)
    {
        $this->validatePlanLocale($plan, $idioma);
        $data = $request->validated();

        DB::transaction(function () use ($hotel, $plan, $idioma, $data) {
            $content = HotelContent::firstOrNew([
                'hotel_id' => $hotel->id,
                'plan' => $plan,
                'idioma' => $idioma,
            ]);

            $before = $content->exists ? $this->loggable($content) : null;

            $isNew = ! $content->exists;

            // Convertir campos restaurant_* a JSON restaurant_info (si vienen)
            $restaurantInfo = null;
            if (array_key_exists('restaurant_enabled', $data) || array_key_exists('restaurant_name', $data)) {
                $services = array_values(array_filter(array_map('trim', $data['restaurant_services'] ?? [])));
                $restaurantInfo = [
                    'enabled' => (bool) ($data['restaurant_enabled'] ?? false),
                    'name' => $data['restaurant_name'] ?? null,
                    'description_html' => $data['restaurant_description_html'] ?? null,
                    'schedule' => $data['restaurant_schedule'] ?? null,
                    'services' => $services,
                    'photo' => $data['restaurant_photo'] ?? null,
                ];
            }

            // Quitar campos restaurant_* del fill (se guardan en restaurant_info)
            foreach (['restaurant_enabled','restaurant_name','restaurant_description_html','restaurant_schedule','restaurant_services','restaurant_photo'] as $k) {
                unset($data[$k]);
            }

            $content->fill($data);
            if ($restaurantInfo !== null) {
                $content->restaurant_info = $restaurantInfo;
            }
            // Preservar galeria existente — se gestiona aparte por endpoints específicos
            if (! array_key_exists('galeria_fotos', $data)) {
                $content->galeria_fotos = $content->galeria_fotos ?? [];
            }
            $content->save();

            AuditService::log(
                accion: $isNew ? 'hotel_content.create' : 'hotel_content.update',
                hotelId: $hotel->id,
                datosAnteriores: $before,
                datosNuevos: $this->loggable($content->fresh()),
            );
        });

        return redirect()
            ->route('admin.hotels.contents.edit', [$hotel, $plan, $idioma])
            ->with('flash_success', 'Contenido guardado.');
    }

    /**
     * Sube una o varias imágenes a la galería de un (hotel, plan, idioma).
     */
    public function uploadImage(UploadHotelImageRequest $request, Hotel $hotel, string $plan, string $idioma)
    {
        $this->validatePlanLocale($plan, $idioma);

        $content = HotelContent::firstOrCreate(
            ['hotel_id' => $hotel->id, 'plan' => $plan, 'idioma' => $idioma],
            ['hero_titulo' => $hotel->nombre]
        );

        $files = $request->file('files') ?? [$request->file('file')];
        $files = array_filter($files);

        // Límite de la galería según plan
        $maxImages = (int) (config('roomlyz.plans.'.$plan.'.limits.images') ?? 50);
        $currentCount = count($content->galeria_fotos ?? []);
        $allowedNow = max(0, $maxImages - $currentCount);

        if ($allowedNow === 0) {
            return back()->withErrors(['file' => 'Has alcanzado el límite de imágenes para el plan '.$plan.' ('.$maxImages.').']);
        }

        $files = array_slice($files, 0, $allowedNow);

        $newPaths = [];
        foreach ($files as $file) {
            $newPaths[] = ['path' => $this->images->store($hotel, $file)];
        }

        $gallery = array_values(array_merge($content->galeria_fotos ?? [], $newPaths));
        $content->galeria_fotos = $gallery;
        $content->save();

        AuditService::log(
            accion: 'hotel_content.images.upload',
            hotelId: $hotel->id,
            datosNuevos: ['plan' => $plan, 'idioma' => $idioma, 'added' => count($newPaths)],
        );

        return back()->with('flash_success', count($newPaths).' imagen(es) subidas.');
    }

    public function deleteImage(Request $request, Hotel $hotel, string $plan, string $idioma)
    {
        $this->validatePlanLocale($plan, $idioma);

        $request->validate([
            'path' => ['required', 'string', 'max:300'],
        ]);

        $content = HotelContent::where([
            'hotel_id' => $hotel->id,
            'plan' => $plan,
            'idioma' => $idioma,
        ])->first();

        if (! $content) {
            return back();
        }

        $target = $request->input('path');
        $gallery = $content->galeria_fotos ?? [];

        $newGallery = array_values(array_filter($gallery, function ($item) use ($target) {
            $itemPath = is_array($item) ? ($item['path'] ?? null) : $item;
            return $itemPath !== $target;
        }));

        if (count($newGallery) === count($gallery)) {
            return back()->withErrors(['path' => 'Imagen no encontrada.']);
        }

        $this->images->delete($hotel, $target);

        $content->galeria_fotos = $newGallery;
        $content->save();

        AuditService::log(
            accion: 'hotel_content.images.delete',
            hotelId: $hotel->id,
            datosNuevos: ['plan' => $plan, 'idioma' => $idioma, 'path' => $target],
        );

        return back()->with('flash_success', 'Imagen eliminada.');
    }

    /**
     * Duplica el contenido de (plan, idiomaOrigen) a (plan, idiomaDestino).
     * Útil para Javi: rellenar ES primero y duplicar a IT/FR/DE/EN como base de traducción.
     */
    public function duplicateLocale(Request $request, Hotel $hotel, string $plan, string $idioma)
    {
        $this->validatePlanLocale($plan, $idioma);

        $data = $request->validate([
            'destinos' => ['required', 'array', 'min:1'],
            'destinos.*' => ['string', Rule::in(array_keys(config('roomlyz.locales')))],
        ]);

        $source = HotelContent::where([
            'hotel_id' => $hotel->id,
            'plan' => $plan,
            'idioma' => $idioma,
        ])->first();

        if (! $source) {
            return back()->withErrors(['idioma' => 'No hay contenido origen para duplicar.']);
        }

        $copied = 0;
        DB::transaction(function () use ($source, $hotel, $plan, $data, &$copied) {
            foreach ($data['destinos'] as $dest) {
                if ($dest === $source->idioma) {
                    continue;
                }
                $clone = HotelContent::firstOrNew([
                    'hotel_id' => $hotel->id,
                    'plan' => $plan,
                    'idioma' => $dest,
                ]);
                $clone->fill($source->only([
                    'hero_titulo', 'hero_subtitulo', 'hero_features', 'descripcion', 'booking_url',
                    'servicios', 'features', 'galeria_fotos', 'color_primario', 'color_acento',
                    'meta_title', 'meta_description', 'schema_markup',
                    'direccion', 'ciudad', 'codigo_postal', 'latitud', 'longitud',
                ]));
                $clone->publicado = false; // siempre como borrador
                $clone->save();
                $copied++;
            }

            AuditService::log(
                accion: 'hotel_content.duplicate',
                hotelId: $hotel->id,
                datosNuevos: ['plan' => $plan, 'origen' => $source->idioma, 'destinos' => $data['destinos']],
            );
        });

        return redirect()
            ->route('admin.hotels.contents.index', $hotel)
            ->with('flash_success', "Copiado a {$copied} idioma(s) como borrador.");
    }

    private function validatePlanLocale(string $plan, string $idioma): void
    {
        abort_unless(in_array($plan, ['basic', 'standard', 'premium'], true), 404);
        abort_unless(array_key_exists($idioma, config('roomlyz.locales')), 404);
    }

    private function loggable(HotelContent $content): array
    {
        return [
            'plan' => $content->plan,
            'idioma' => $content->idioma,
            'hero_titulo' => $content->hero_titulo,
            'publicado' => $content->publicado,
            'gallery_count' => count($content->galeria_fotos ?? []),
            'servicios_count' => count($content->servicios ?? []),
        ];
    }
}
