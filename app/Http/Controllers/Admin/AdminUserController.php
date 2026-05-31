<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAdminRequest;
use App\Http\Requests\Admin\UpdateAdminRequest;
use App\Models\Admin;
use App\Services\AuditService;
use App\Services\TrustedDeviceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    /**
     * Bcrypt cost para admins (CLAUDE.md: 14 rounds).
     */
    private const ADMIN_HASH_ROUNDS = 14;

    public function __construct(private TrustedDeviceService $trusted)
    {
    }

    public function index()
    {
        $admins = Admin::query()
            ->select(['id', 'nombre', 'email', 'two_factor_enabled', 'activo', 'ultimo_login', 'created_at'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('admin.admins.index', [
            'admins' => $admins,
        ]);
    }

    public function create()
    {
        return view('admin.admins.create', [
            'admin' => new Admin(['activo' => true]),
        ]);
    }

    public function store(StoreAdminRequest $request)
    {
        $data = $request->validated();
        $password = $data['password'];
        unset($data['password']);

        $admin = DB::transaction(function () use ($data, $password) {
            $admin = new Admin($data);
            $admin->password = Hash::make($password, ['rounds' => self::ADMIN_HASH_ROUNDS]);
            $admin->save();

            AuditService::log(
                accion: 'admin.create',
                datosNuevos: $this->loggable($admin),
            );

            return $admin;
        });

        return redirect()
            ->route('admin.users.index')
            ->with('flash_success', 'Admin creado. Comparte la contraseña por canal seguro y exígele cambiarla al loguearse.');
    }

    public function edit(Admin $admin)
    {
        return view('admin.admins.edit', [
            'admin' => $admin,
        ]);
    }

    public function update(UpdateAdminRequest $request, Admin $admin)
    {
        $data = $request->validated();
        $newPassword = $data['password'] ?? null;
        unset($data['password']);

        // Protección anti-self-lock: si soy yo, no puedo desactivarme
        if ((int) auth('admin')->id() === (int) $admin->id && empty($data['activo'])) {
            return back()->withErrors(['activo' => __('admin.admin_self_lock_error')]);
        }

        $before = $this->loggable($admin);

        DB::transaction(function () use ($admin, $data, $newPassword, $before) {
            $admin->fill($data);
            if ($newPassword) {
                $admin->password = Hash::make($newPassword, ['rounds' => self::ADMIN_HASH_ROUNDS]);
                // Cambio de contrasena: por seguridad, dejan de confiar todos los dispositivos.
                $this->trusted->revokeAll($admin);
            }
            $admin->save();

            AuditService::log(
                accion: 'admin.update',
                datosAnteriores: $before,
                datosNuevos: $this->loggable($admin->fresh()),
            );
        });

        return redirect()
            ->route('admin.users.edit', $admin)
            ->with('flash_success', 'Cambios guardados.');
    }

    public function reset2fa(Admin $admin)
    {
        $admin->update([
            'two_factor_secret' => null,
            'two_factor_enabled' => false,
        ]);

        // Al resetear el 2FA dejan de valer todos los dispositivos de confianza.
        $this->trusted->revokeAll($admin);

        AuditService::log(
            accion: 'admin.reset_2fa',
            datosNuevos: ['email' => $admin->email],
        );

        return back()->with('flash_success', '2FA reseteado. '.$admin->nombre.' configurará uno nuevo al iniciar sesión.');
    }

    public function destroy(Request $request, Admin $admin)
    {
        if ((int) auth('admin')->id() === (int) $admin->id) {
            return back()->withErrors(['confirmation' => __('admin.admin_delete_self_error')]);
        }

        $request->validate([
            'confirmation' => ['required', 'string', 'in:'.$admin->email],
        ], [
            'confirmation.in' => 'Escribe el email exacto del admin para confirmar.',
        ]);

        $before = $this->loggable($admin);

        DB::transaction(function () use ($admin, $before) {
            $admin->delete();

            AuditService::log(
                accion: 'admin.delete',
                datosAnteriores: $before,
            );
        });

        return redirect()
            ->route('admin.users.index')
            ->with('flash_success', 'Admin eliminado.');
    }

    private function loggable(Admin $admin): array
    {
        return [
            'id' => $admin->id,
            'nombre' => $admin->nombre,
            'email' => $admin->email,
            'activo' => (bool) $admin->activo,
            'two_factor_enabled' => (bool) $admin->two_factor_enabled,
        ];
    }
}
