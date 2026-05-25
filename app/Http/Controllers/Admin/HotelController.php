<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHotelRequest;
use App\Http\Requests\Admin\UpdateHotelRequest;
use App\Models\Hotel;
use App\Services\AuditService;
use App\Services\HotelOnboardingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
