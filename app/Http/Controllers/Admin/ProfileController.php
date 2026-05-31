<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\TrustedDeviceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function __construct(private TrustedDeviceService $trusted)
    {
    }

    public function edit(Request $request)
    {
        return view('admin.profile.edit', [
            'admin' => $request->user('admin'),
        ]);
    }

    public function update(Request $request)
    {
        $admin = $request->user('admin');

        $data = $request->validate([
            'nombre' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:191', Rule::unique('admins', 'email')->ignore($admin->id)],
            'idioma_panel' => ['required', Rule::in(['es', 'en', 'de', 'fr', 'it'])],
            'password' => ['nullable', 'string', 'min:12', 'max:200', 'confirmed'],
            'current_password' => ['required_with:password', 'string'],
        ], [
            'password.min' => 'Mínimo 12 caracteres.',
            'current_password.required_with' => 'Para cambiar la contraseña debes introducir la actual.',
        ]);

        if (! empty($data['password'])) {
            if (! Hash::check($data['current_password'], $admin->password)) {
                return back()->withErrors(['current_password' => 'La contraseña actual no es correcta.']);
            }
        }

        $payload = [
            'nombre' => $data['nombre'],
            'email' => strtolower($data['email']),
            'idioma_panel' => $data['idioma_panel'],
        ];
        if (! empty($data['password'])) {
            $payload['password'] = $data['password']; // hashed cast
        }

        $admin->update($payload);

        // Si cambio la contrasena, revocamos los dispositivos de confianza del 2FA.
        if (! empty($data['password'])) {
            $this->trusted->revokeAll($admin);
        }

        AuditService::log('admin.profile.updated');

        return redirect()->route('admin.profile.edit')->with('flash_success', 'Perfil actualizado.');
    }
}
