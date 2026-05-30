<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Perfil del usuario propietario: nombre, email, teléfono, idioma del panel.
 * Email y teléfono se editan directamente (sin token de confirmación).
 * Eliminación de cuenta y exportación GDPR siguen en sus controllers/rutas.
 *
 * El password está en PasswordController por separado.
 */
class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('hotel.profile.edit', [
            'user' => $request->user('hotel'),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user('hotel');

        $data = $request->validate([
            'nombre' => ['required', 'string', 'min:2', 'max:120'],
            'email' => [
                'required', 'email:rfc', 'max:191',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'telefono' => ['nullable', 'string', 'max:40'],
            'idioma_panel' => ['required', Rule::in(['es', 'en', 'it', 'fr', 'de', 'nl', 'pt'])],
        ]);

        $data['email'] = strtolower(trim($data['email']));

        $user->update($data);

        AuditService::log('user.profile.updated', $user->hotel_id);

        return redirect()->route('hotel.profile.edit')->with('flash_success', __('panel.profile_saved'));
    }
}
