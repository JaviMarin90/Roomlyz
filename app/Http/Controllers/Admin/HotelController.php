<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHotelRequest;
use App\Http\Requests\Admin\UpdateHotelRequest;
use App\Models\Hotel;
use App\Services\AuditService;
use App\Services\HotelOnboardingService;
use App\Support\Icons;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class HotelController extends Controller
{
    /**
     * Listado paginado con filtros (search, estado, plan).
     */
    public function index(Request $request)
    {
        $outreachStatuses = [
            'sin_contactar', 'email_enviado', 'whatsapp_enviado',
            'demo_activa', 'negociando', 'cliente', 'descartado',
        ];

        $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'estado' => ['nullable', Rule::in(['demo', 'activo', 'suspendido', 'inactivo'])],
            'plan' => ['nullable', Rule::in(['none', 'basic', 'premium'])],
            'outreach' => ['nullable', Rule::in($outreachStatuses)],
        ]);

        $query = Hotel::query()
            ->select(['id', 'uuid', 'slug', 'nombre', 'dominio_original', 'dominio_demo',
                      'dominio_custom', 'plan_activo', 'estado', 'pais', 'demo_expires_at',
                      'outreach_status', 'last_contact_at', 'created_at']);

        if ($search = $request->input('q')) {
            // LIKE seguro: Eloquent usa prepared statements internamente.
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'LIKE', '%'.$search.'%')
                  ->orWhere('slug', 'LIKE', '%'.$search.'%')
                  ->orWhere('dominio_original', 'LIKE', '%'.$search.'%')
                  ->orWhere('dominio_demo', 'LIKE', '%'.$search.'%')
                  ->orWhere('dominio_custom', 'LIKE', '%'.$search.'%');
            });
        }

        if ($estado = $request->input('estado')) {
            $query->where('estado', $estado);
        }

        if ($plan = $request->input('plan')) {
            $query->where('plan_activo', $plan);
        }

        if ($outreach = $request->input('outreach')) {
            $query->where('outreach_status', $outreach);
        }

        $hotels = $query->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.hotels.index', [
            'hotels' => $hotels,
            'outreachStatuses' => $outreachStatuses,
            'filters' => [
                'q' => $request->input('q'),
                'estado' => $request->input('estado'),
                'plan' => $request->input('plan'),
                'outreach' => $request->input('outreach'),
            ],
        ]);
    }

    public function create()
    {
        return view('admin.hotels.create', [
            'hotel' => new Hotel([
                'plan_activo' => 'none',
                'estado' => 'demo',
                'idioma_default' => config('roomlyz.default_locale', 'es'),
                'pais' => 'IT',
                // Trial gratis: 7 días por defecto (configurable en roomlyz.trial_days).
                // demo_expires_at se usa también como fecha fin del trial.
                'demo_expires_at' => now()->addDays((int) config('roomlyz.trial_days', 7))->format('Y-m-d'),
            ]),
        ]);
    }

    public function store(StoreHotelRequest $request, HotelOnboardingService $onboarding)
    {
        $data = $request->validated();

        $result = DB::transaction(function () use ($data, $onboarding) {
            $hotel = Hotel::create($data);

            AuditService::log(
                accion: 'hotel.create',
                hotelId: $hotel->id,
                datosNuevos: $this->loggable($hotel),
            );

            // Crear automáticamente el usuario propietario + enviar credenciales por email
            $ob = $onboarding->createOwner($hotel);

            return ['hotel' => $hotel, 'onboarding' => $ob];
        });

        $msg = 'Hotel creado correctamente.';
        $redirect = redirect()->route('admin.hotels.edit', $result['hotel'])
            ->with('flash_success', $msg);

        // Mostrar credenciales (tarjeta destacada)
        if (! empty($result['onboarding']['plain_password'])) {
            $redirect->with('flash_credentials', [
                'username' => $result['onboarding']['user']->username,
                'email' => $result['onboarding']['user']->email,
                'password' => $result['onboarding']['plain_password'],
                'email_sent' => $result['onboarding']['email_sent'],
            ]);
        }

        return $redirect;
    }

    public function edit(Hotel $hotel)
    {
        return view('admin.hotels.edit', [
            'hotel' => $hotel,
        ]);
    }

    public function update(UpdateHotelRequest $request, Hotel $hotel)
    {
        $data = $request->validated();
        $before = $this->loggable($hotel);

        DB::transaction(function () use ($hotel, $data, $before) {
            $hotel->update($data);

            AuditService::log(
                accion: 'hotel.update',
                hotelId: $hotel->id,
                datosAnteriores: $before,
                datosNuevos: $this->loggable($hotel->fresh()),
            );
        });

        return redirect()
            ->route('admin.hotels.edit', $hotel)
            ->with('flash_success', 'Cambios guardados.');
    }

    /**
     * Guarda la apariencia de la cabecera (Básica): logotipo (icono SVG + colores
     * o imagen subida optimizada a WebP), ancho del logo y etiqueta del menú "La casa".
     */
    public function updateBranding(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'logo_type' => ['required', Rule::in(['icon', 'image'])],
            'logo' => ['nullable', 'file', 'image', 'mimes:jpeg,png,webp', 'max:4096'],
            'logo_width' => ['nullable', 'integer', 'min:40', 'max:240'],
            'logo_icon' => ['nullable', Rule::in(Icons::LOGO_KEYS)],
            'logo_icon_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'logo_text_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'nav_house_label' => ['nullable', Rule::in([
                'auto', 'la_casa', 'el_apartamento', 'el_hotel', 'la_casa_rural', 'el_alojamiento',
            ])],
        ], [
            'logo.max' => 'El logo no puede superar 4 MB.',
            'logo.mimes' => 'El logo debe ser JPG, PNG o WebP.',
        ]);

        $hotel->logo_type = $data['logo_type'];
        $hotel->logo_width = $data['logo_width'] ?? null;
        $hotel->logo_icon = $data['logo_icon'] ?? null;
        $hotel->logo_icon_color = $data['logo_icon_color'] ?? null;
        $hotel->logo_text_color = $data['logo_text_color'] ?? null;
        $hotel->nav_house_label = ($data['nav_house_label'] ?? 'auto') === 'auto'
            ? null
            : $data['nav_house_label'];

        if ($request->hasFile('logo')) {
            $oldPath = $hotel->logo_path;
            $hotel->logo_path = $this->processLogo($hotel, $request->file('logo'));

            // Borra el logo anterior si vivía en el disco del hotel.
            $prefix = '/hotels/'.$hotel->id.'/';
            if ($oldPath && str_starts_with($oldPath, $prefix)) {
                Storage::disk('hotels')->delete(ltrim(substr($oldPath, strlen('/hotels/')), '/'));
            }
        }

        $hotel->save();

        AuditService::log(
            accion: 'hotel.branding.update',
            hotelId: $hotel->id,
            datosNuevos: [
                'logo_type' => $hotel->logo_type,
                'logo_icon' => $hotel->logo_icon,
                'nav_house_label' => $hotel->nav_house_label,
                'has_logo' => (bool) $hotel->logo_path,
            ],
        );

        return redirect()
            ->route('admin.hotels.edit', $hotel)
            ->with('flash_success', 'Apariencia de la cabecera guardada.');
    }

    /**
     * Optimiza el logo: redimensiona a un máximo razonable y lo guarda en WebP
     * (manteniendo transparencia). Devuelve la URL pública (/hotels/{id}/...).
     */
    private function processLogo(Hotel $hotel, UploadedFile $file): string
    {
        $img = @imagecreatefromstring(file_get_contents($file->getRealPath()));
        abort_if($img === false, 422, 'Imagen inválida');

        $origW = imagesx($img);
        $origH = imagesy($img);
        $maxW = 480;                                  // suficiente para retina; el ancho mostrado lo fija logo_width
        $newW = min($origW, $maxW);
        $newH = (int) round($origH * ($newW / $origW));

        $canvas = imagecreatetruecolor($newW, $newH);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 0, 0, 0, 127));
        imagecopyresampled($canvas, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
        imagedestroy($img);

        $useWebp = function_exists('imagewebp');
        $ext = $useWebp ? 'webp' : 'png';
        $relative = $hotel->id.'/logo-'.Str::random(10).'.'.$ext;
        $absolute = Storage::disk('hotels')->path($relative);
        if (! is_dir(dirname($absolute))) {
            @mkdir(dirname($absolute), 0755, true);
        }

        $useWebp ? imagewebp($canvas, $absolute, 90) : imagepng($canvas, $absolute);
        imagedestroy($canvas);

        return '/hotels/'.$relative;
    }

    public function destroy(Request $request, Hotel $hotel)
    {
        // Confirmación textual obligatoria para evitar borrados accidentales.
        $request->validate([
            'confirmation' => ['required', 'string', 'in:'.$hotel->slug],
        ], [
            'confirmation.in' => 'Para borrar, escribe el slug exacto del hotel.',
        ]);

        $before = $this->loggable($hotel);

        DB::transaction(function () use ($hotel, $before) {
            $hotelId = $hotel->id;
            $hotel->delete();

            AuditService::log(
                accion: 'hotel.delete',
                hotelId: $hotelId,
                datosAnteriores: $before,
            );
        });

        return redirect()
            ->route('admin.hotels.index')
            ->with('flash_success', 'Hotel eliminado.');
    }

    /**
     * Snapshot ligero del hotel para audit_log.
     * Quitamos campos sensibles (los encrypted del modelo ya están redacted en AuditService,
     * pero los excluimos aquí también para no inflar la tabla).
     */
    private function loggable(Hotel $hotel): array
    {
        return [
            'slug' => $hotel->slug,
            'nombre' => $hotel->nombre,
            'dominio_original' => $hotel->dominio_original,
            'dominio_demo' => $hotel->dominio_demo,
            'dominio_custom' => $hotel->dominio_custom,
            'plan_activo' => $hotel->plan_activo,
            'estado' => $hotel->estado,
            'idioma_default' => $hotel->idioma_default,
            'pais' => $hotel->pais,
            'demo_expires_at' => $hotel->demo_expires_at?->toIso8601String(),
        ];
    }
}
