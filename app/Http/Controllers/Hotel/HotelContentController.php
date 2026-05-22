<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHotelContentRequest;
use App\Http\Requests\Admin\UploadHotelImageRequest;
use App\Models\HotelContent;
use App\Services\AuditService;
use App\Services\HotelImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Editor de contenidos del lado cliente (panel.roomlyz.com).
 * El cliente solo puede editar el contenido de SU hotel — la resolución del hotel
 * viene del HotelAuthMiddleware que la guarda en $request->attributes->get('hotel').
 *
 * Se reutilizan las vistas/forms del admin (admin.hotels.contents.*) con un layout
 * propio del cliente, para no duplicar la lógica del editor.
 */
class HotelContentController extends Controller
{
    public function __construct(private HotelImageService $images)
    {
    }

    public function index(Request $request)
    {
        $hotel = $request->attributes->get('hotel');
        // Cliente solo ve los planes que tiene contratados (plan_activo).
        // Si plan_activo = 'none' (demo no activada), enseñamos los 2 igualmente para que pueda preparar contenido.
        $plans = $this->allowedPlans($hotel);
        $locales = config('roomlyz.locales');

        $existing = HotelContent::query()
            ->where('hotel_id', $hotel->id)
            ->get(['id', 'plan', 'idioma', 'publicado', 'updated_at'])
            ->keyBy(fn ($c) => $c->plan.'.'.$c->idioma);

        return view('hotel.contents.index', [
            'hotel' => $hotel,
            'plans' => $plans,
            'locales' => $locales,
            'matrix' => $existing,
        ]);
    }

    public function edit(Request $request, string $plan, string $idioma)
    {
        $hotel = $request->attributes->get('hotel');
        $this->validatePlanLocale($hotel, $plan, $idioma);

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

    public function update(UpdateHotelContentRequest $request, string $plan, string $idioma)
    {
        $hotel = $request->attributes->get('hotel');
        $this->validatePlanLocale($hotel, $plan, $idioma);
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
            ->route('hotel.contents.edit', [$plan, $idioma])
            ->with('flash_success', 'Contenido guardado.');
    }

    public function uploadImage(UploadHotelImageRequest $request, string $plan, string $idioma)
    {
        $hotel = $request->attributes->get('hotel');
        $this->validatePlanLocale($hotel, $plan, $idioma);

        $content = HotelContent::firstOrCreate(
            ['hotel_id' => $hotel->id, 'plan' => $plan, 'idioma' => $idioma],
            ['hero_titulo' => $hotel->nombre]
        );

        $files = $request->file('files') ?? [$request->file('file')];
        $files = array_filter($files);

        $maxImages = (int) (config('roomlyz.plans.'.$plan.'.limits.images') ?? 50);
        $currentCount = count($content->galeria_fotos ?? []);
        $allowedNow = max(0, $maxImages - $currentCount);

        if ($allowedNow === 0) {
            return back()->withErrors(['file' => 'Has alcanzado el límite de imágenes ('.$maxImages.') del plan '.$plan.'.']);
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
            userType: 'hotel_user',
        );

        return back()->with('flash_success', count($newPaths).' imagen(es) subidas.');
    }

    public function deleteImage(Request $request, string $plan, string $idioma)
    {
        $hotel = $request->attributes->get('hotel');
        $this->validatePlanLocale($hotel, $plan, $idioma);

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
            userType: 'hotel_user',
        );

        return back()->with('flash_success', 'Imagen eliminada.');
    }

    /** Planes permitidos para este hotel desde el panel cliente. */
    private function allowedPlans($hotel): array
    {
        // Si el hotel tiene plan_activo concreto, solo ese.
        if (in_array($hotel->plan_activo, ['basic', 'standard'], true)) {
            return [$hotel->plan_activo];
        }
        // En demo o sin plan, dejamos editar los dos para que pueda preparar contenido.
        return ['basic', 'standard'];
    }

    private function validatePlanLocale($hotel, string $plan, string $idioma): void
    {
        abort_unless(in_array($plan, $this->allowedPlans($hotel), true), 404);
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
