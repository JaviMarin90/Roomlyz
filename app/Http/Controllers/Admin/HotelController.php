<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHotelRequest;
use App\Http\Requests\Admin\UpdateHotelRequest;
use App\Models\Hotel;
use App\Services\Analytics\AnalyticsReportService;
use App\Services\AuditService;
use App\Services\HotelOnboardingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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
            'plan' => ['nullable', Rule::in(['none', 'basic', 'premium', 'booking'])],
            'outreach' => ['nullable', Rule::in($outreachStatuses)],
        ]);

        $query = Hotel::query()
            ->select(['id', 'uuid', 'slug', 'nombre', 'dominio_original', 'dominio_demo',
                      'dominio_custom', 'plan_activo', 'estado', 'pais', 'demo_expires_at',
                      'outreach_status', 'last_contact_at', 'created_at'])
            // Para derivar la etapa del embudo en la columna Outreach (evita N+1).
            ->with('marketing:id,hotel_id,steps');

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
                'pais' => 'ES',
                // Trial gratis: 7 días por defecto (configurable en roomlyz.trial_days).
                // demo_expires_at se usa también como fecha fin del trial.
                'demo_expires_at' => now()->addDays((int) config('roomlyz.trial_days', 7))->format('Y-m-d'),
            ]),
        ]);
    }

    public function store(StoreHotelRequest $request, HotelOnboardingService $onboarding)
    {
        $data = $request->validated();

        // Aviso de Place ID duplicado: si ya esta vinculado a otro hotel y el admin
        // no ha confirmado, recargamos el formulario con un modal en vez de crear.
        $placeOwner = $request->boolean('force_place_id')
            ? null
            : $this->placeIdOwner($data['google_place_id'] ?? null);
        if ($placeOwner) {
            return back()->withInput()->with('place_id_conflict', [
                'name' => $placeOwner->nombre,
                'edit_url' => route('admin.hotels.edit', $placeOwner),
            ]);
        }

        // Al dar de alta el hotel se genera ya el usuario propietario y su
        // contraseña (sin enviar email: es outreach frío). Las credenciales quedan
        // disponibles para los mensajes de marketing vía [USER] y [PASSWORD].
        $hotel = DB::transaction(function () use ($data, $onboarding) {
            $hotel = Hotel::create($data);

            AuditService::log(
                accion: 'hotel.create',
                hotelId: $hotel->id,
                datosNuevos: $this->loggable($hotel),
            );

            $onboarding->createOwner($hotel, sendEmail: false);

            return $hotel;
        });

        return redirect()->route('admin.hotels.edit', $hotel)
            ->with('flash_success', 'Hotel creado correctamente.');
    }

    public function edit(Hotel $hotel, AnalyticsReportService $reports)
    {
        // Estadísticas del hotel (últimos 30 días) embebidas en la ficha.
        // El cambio de rango se hace por AJAX contra admin.analytics.hotel.
        $range = 30;
        $end = Carbon::today();
        $start = $end->copy()->subDays($range - 1);
        [$prevStart, $prevEnd] = $reports->previousPeriod($start, $end);
        $totals = $reports->totals($hotel->id, $start, $end);
        $totalsPrev = $reports->totals($hotel->id, $prevStart, $prevEnd);
        $pv = $totals['pageviews'];
        $conversion = $pv > 0 ? round(($totals['booking_clicks'] / $pv) * 100, 2) : 0;

        return view('admin.hotels.edit', [
            'hotel' => $hotel,
            // Métricas reducidas (visitas, únicas, clics en reservar), igual que en el resto.
            'clientView' => true,
            'range' => $range,
            'start' => $start,
            'end' => $end,
            'totals' => $totals,
            'conversion' => $conversion,
            'varPageviews' => $reports->variation($totals['pageviews'], $totalsPrev['pageviews']),
            'varUniques' => $reports->variation($totals['uniques'], $totalsPrev['uniques']),
            'varBooking' => $reports->variation($totals['booking_clicks'], $totalsPrev['booking_clicks']),
            'series' => $reports->timeSeries($hotel->id, $start, $end),
            'topCountries' => $reports->topCountries($hotel->id, $start, $end, 10),
            'topReferrers' => $reports->topReferrers($hotel->id, $start, $end, 10),
            'topPages' => $reports->topPages($hotel->id, $start, $end, 10),
            'devices' => $reports->devices($hotel->id, $start, $end),
        ]);
    }

    public function update(UpdateHotelRequest $request, Hotel $hotel)
    {
        $data = $request->validated();

        // Aviso de Place ID duplicado (ignorando el propio hotel).
        $placeOwner = $request->boolean('force_place_id')
            ? null
            : $this->placeIdOwner($data['google_place_id'] ?? null, $hotel->id);
        if ($placeOwner) {
            return back()->withInput()->with('place_id_conflict', [
                'name' => $placeOwner->nombre,
                'edit_url' => route('admin.hotels.edit', $placeOwner),
            ]);
        }

        $before = $this->loggable($hotel);

        // Override manual del admin: si pone el hotel en 'activo' (sin Stripe de por medio)
        // marcamos el flag para que el ciclo automatico (TrialExpireCommand + TenantMiddleware)
        // no lo toque. Volverlo a 'demo' o 'suspendido' libera el flag para que retome el
        // ciclo normal.
        $newEstado = $data['estado'] ?? null;
        if ($newEstado === 'activo' && $hotel->estado !== 'activo' && $hotel->plan_activo === 'none') {
            $data['estado_set_by_admin'] = true;
        }
        if (in_array($newEstado, ['demo', 'suspendido'], true)) {
            $data['estado_set_by_admin'] = false;
        }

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
     * Comprobacion en tiempo real (AJAX) de disponibilidad de un Place ID.
     * Devuelve si ese Place ID ya esta vinculado a otro hotel mientras Javi
     * escribe/pega en el formulario de alta o edicion.
     */
    public function checkPlaceId(Request $request)
    {
        $placeId = trim((string) $request->query('place_id', ''));

        if ($placeId === '') {
            return response()->json(['status' => 'empty']);
        }

        $ignoreId = $request->integer('ignore') ?: null;
        $owner = $this->placeIdOwner($placeId, $ignoreId);

        if ($owner) {
            return response()->json([
                'status' => 'taken',
                'name' => $owner->nombre,
                'edit_url' => route('admin.hotels.edit', $owner),
            ]);
        }

        return response()->json(['status' => 'available']);
    }

    /**
     * Devuelve el hotel (distinto de $ignoreId) que ya tiene vinculado ese
     * google_place_id, o null si no hay ninguno. Sirve para avisar de duplicados.
     */
    private function placeIdOwner(?string $placeId, ?int $ignoreId = null): ?Hotel
    {
        $placeId = trim((string) $placeId);
        if ($placeId === '') {
            return null;
        }

        return Hotel::where('google_place_id', $placeId)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->first();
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
