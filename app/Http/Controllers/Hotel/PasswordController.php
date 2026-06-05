<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Mail\PasswordChangedMail;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordController extends Controller
{
    public function edit(Request $request)
    {
        return view('hotel.password.edit', [
            'user' => $request->user('hotel'),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user('hotel');

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:10', 'max:200', 'confirmed', 'different:current_password'],
        ], [
            'password.different' => 'La nueva contraseña debe ser diferente de la actual.',
            'password.min' => 'Mínimo 10 caracteres.',
        ]);

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual no es correcta.']);
        }

        // Al cambiar el cliente su contraseña se borra la copia cifrada inicial:
        // deja de mostrarse en marketing ([PASSWORD]).
        $user->update(['password' => $data['password'], 'initial_password' => null]);

        AuditService::log('user.password.changed', $user->hotel_id);

        // Aviso de seguridad: email al usuario con la IP y la hora del cambio.
        if ($user->email) {
            try {
                Mail::to($user->email)
                    ->locale($user->idioma_panel ?? 'es')
                    ->send(new PasswordChangedMail(
                        $user,
                        (string) $request->ip(),
                        now()->format('d/m/Y H:i').' UTC'
                    ));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('hotel.password.edit')
            ->with('flash_success', 'Contraseña actualizada correctamente.');
    }
}
