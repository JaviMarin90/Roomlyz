<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHotelContentRequest;
use App\Http\Requests\Admin\UploadHotelImageRequest;
use App\Models\Hotel;
use App\Models\HotelContent;
use App\Services\AuditService;
use App\Services\HotelImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Editor de contenidos del cliente (panel.roomlyz.com).
 *
 * Diseño UX: el cliente NUNCA ve "planes" — solo idiomas. El plan se infiere de
 * $hotel->plan_activo (o 'basic' por defecto en demo). El número de idiomas
 * disponibles depende del plan:
 *   - basic: 2 idiomas a elegir (configurables en languages_enabled)
 *   - premium: los 5 idiomas
 *
 * El hotel debe haber elegido sus idiomas antes de poder editar contenido (wizard inicial).
 */
class HotelContentController extends Controller
{
    public function __construct(private HotelImageService $images)
    {
    }

    /**
     * Página principal: muestra una tarjeta por idioma habilitado, con estado.
     * Si el hotel aún no ha elegido idiomas → redirige al wizard.
     */
    public function index(Request $request)
    {
        $hotel = $request->attributes->get('hotel');
        $plan = $this->planFor($hotel);
        $enabledLocales = $this->resolveEnabledLocales($hotel, $plan);

        if (empty($enabledLocales)) {
            return redirect()->route('hotel.contents.setup');
        }

        $contents = HotelContent::query()
            ->where('hotel_id', $hotel->id)
            ->where('plan', $plan)
            ->whereIn('idioma', $enabledLocales)
            ->get(['idioma', 'hero_titulo', 'publicado', 'updated_at'])
            ->keyBy('idioma');

        return view('hotel.contents.index', [
            'hotel' => $hotel,
            'plan' => $plan,
            'locales' => $this->localesData($enabledLocales),
            'contents' => $contents,
        ]);
    }

    /**
     * Wizard de selección inicial de idiomas (solo plan basic).
     * Premium tiene los 5 automáticamente y no necesita wizard.
     */
    public function setup(Request $request)
    {
        $hotel = $request->attributes->get('hotel');
        $plan = $this->planFor($hotel);

        // Premium: forzar los 5 idiomas y volver al index.
        if ($plan === 'premium') {
            $hotel->update(['languages_enabled' => array_keys(config('roomlyz.locales'))]);
            return redirect()->route('hotel.contents.index');
        }

        return view('hotel.contents.setup', [
            'hotel' => $hotel,
            'plan' => $plan,
            'locales' => config('roomlyz.locales'),
            'defaultLocale' => $hotel->idioma_default,
            'maxLanguages' => (int) (config('roomlyz.plans.'.$plan.'.limits.languages') ?? 2),
        ]);
    }

    public function setupSave(Request $request)
    {
        $hotel = $request->attributes->get('hotel');
        $plan = $this->planFor($hotel);
        $maxLanguages = (int) (config('roomlyz.plans.'.$plan.'.limits.languages') ?? 2);

        $data = $request->validate([
            'languages' => ['required', 'array', 'min:1', 'max:'.$maxLanguages],
            'languages.*' => ['string', Rule::in(array_keys(config('roomlyz.locales')))],
        ], [
            'languages.max' => "Tu plan permite hasta {$maxLanguages} idiomas. Para más, actualiza a Premium.",
        ]);

        $languages = array_values(array_unique($data['languages']));
        $hotel->update(['languages_enabled' => $languages]);

        AuditService::log(
            accion: 'hotel.languages.set',
            hotelId: $hotel->id,
            datosNuevos: ['languages' => $languages, 'plan' => $plan],
        );

        return redirect()->route('hotel.contents.index')
            ->with('flash_success', 'Idiomas configurados. Ya puedes empezar a editar tu web.');
    }

    public function edit(Request $request, string $idioma)
    {
        $hotel = $request->attributes->get('hotel');
        $plan = $this->planFor($hotel);
        $this->validateLocale($hotel, $plan, $idioma);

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

        return view('hotel.contents.edit', [
            'hotel' => $hotel,
            'plan' => $plan,
            'idioma' => $idioma,
            'content' => $content,
            'locales' => config('roomlyz.locales'),
        ]);
    }

    public function update(UpdateHotelContentRequest $request, string $idioma)
    {
        $hotel = $request->attributes->get('hotel');
        $plan = $this->planFor($hotel);
        $this->validateLocale($hotel, $plan, $idioma);
        $data = $request->validated();

        DB::transaction(function () use ($hotel, $plan, $idioma, $data) {
            $content = HotelContent::firstOrNew([
                'hotel_id' => $hotel->id,
                'plan' => $plan,
                'idioma' => $idioma,
            ]);

            $isNew = ! $content->exists;
            $before = $isNew ? null : $this->loggable($content);

            $content->fill($data);
            $content->save();

            AuditService::log(
                accion: $isNew ? 'hotel_content.create' : 'hotel_content.update',
                hotelId: $hotel->id,
                datosAnteriores: $before,
                datosNuevos: $this->loggable($content->fresh()),
            );
        });

        return redirect()
            ->route('hotel.contents.edit', $idioma)
            ->with('flash_success', 'Contenido guardado.');
    }

    public function uploadImage(UploadHotelImageRequest $request, string $idioma)
    {
        $hotel = $request->attributes->get('hotel');
        $plan = $this->planFor($hotel);
        $this->validateLocale($hotel, $plan, $idioma);

        $content = HotelContent::firstOrCreate(
            ['hotel_id' => $hotel->id, 'plan' => $plan, 'idioma' => $idioma],
            ['hero_titulo' => $hotel->nombre]
        );

        $files = $request->file('files') ?? [$request->file('file')];
        $files = array_filter($files);

        $maxImages = (int) (config('roomlyz.plans.'.$plan.'.limits.images') ?? 50);
        $currentCount = count($content->galeria_fotos ?? []);
        // maxImages == 0 significa ilimitado (plan Premium)
        $allowedNow = $maxImages === 0 ? count($files) : max(0, $maxImages - $currentCount);

        if ($allowedNow === 0) {
            return back()->withErrors(['file' => 'Has alcanzado el límite de imágenes ('.$maxImages.') de tu plan.']);
        }

        $files = array_slice($files, 0, $allowedNow);
        $newPaths = [];
        foreach ($files as $file) {
            $newPaths[] = ['path' => $this->images->store($hotel, $file)];
        }

        $content->galeria_fotos = array_values(array_merge($content->galeria_fotos ?? [], $newPaths));
        $content->save();

        AuditService::log(
            accion: 'hotel_content.images.upload',
            hotelId: $hotel->id,
            datosNuevos: ['plan' => $plan, 'idioma' => $idioma, 'added' => count($newPaths)],
        );

        return back()->with('flash_success', count($newPaths).' imagen(es) subidas.');
    }

    public function deleteImage(Request $request, string $idioma)
    {
        $hotel = $request->attributes->get('hotel');
        $plan = $this->planFor($hotel);
        $this->validateLocale($hotel, $plan, $idioma);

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

    /** Plan a usar para este hotel (basic en demo). */
    private function planFor(Hotel $hotel): string
    {
        return in_array($hotel->plan_activo, ['basic', 'premium'], true)
            ? $hotel->plan_activo
            : 'basic';
    }

    /**
     * Idiomas habilitados. Premium → siempre los 5. Basic → languages_enabled del hotel.
     */
    private function resolveEnabledLocales(Hotel $hotel, string $plan): array
    {
        if ($plan === 'premium') {
            return array_keys(config('roomlyz.locales'));
        }

        $enabled = $hotel->languages_enabled;
        if (! is_array($enabled) || empty($enabled)) {
            return [];
        }

        // Saneamiento: solo locales válidos
        $valid = array_keys(config('roomlyz.locales'));
        return array_values(array_intersect($enabled, $valid));
    }

    private function localesData(array $codes): array
    {
        $all = config('roomlyz.locales');
        $out = [];
        foreach ($codes as $code) {
            if (isset($all[$code])) {
                $out[$code] = $all[$code];
            }
        }
        return $out;
    }

    private function validateLocale(Hotel $hotel, string $plan, string $idioma): void
    {
        $enabled = $this->resolveEnabledLocales($hotel, $plan);
        abort_unless(in_array($idioma, $enabled, true), 404);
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
