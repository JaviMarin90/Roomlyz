<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\User;
use App\Services\AuditService;
use App\Services\HotelOnboardingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Operaciones admin sobre el usuario propietario de un hotel:
 *  - Regenerar contraseña (genera nueva, opcionalmente envía email Brevo)
 *  - Acceder como propietario (impersonate — entra al panel cliente como el dueño)
 *  - Volver al admin tras impersonar
 */
class HotelOwnerController extends Controller
{
    public function __construct(private HotelOnboardingService $onboarding)
    {
    }

    /**
     * Regenera la contraseña del propietario (o crea el usuario si no existía).
     * La nueva contraseña aparece en la sesión "flash" para que Javier la copie.
     */
    public function regeneratePassword(Hotel $hotel)
    {
        $owner = User::where('hotel_id', $hotel->id)->where('rol', 'hotel_owner')->first();

        if (! $owner) {
            // Si no existe el propietario, lo creamos (caso recuperación)
            $result = $this->onboarding->createOwner($hotel);
            $msg = 'Usuario propietario creado.';
            if (! empty($result['plain_password'])) {
                $msg .= ' Contraseña: '.$result['plain_password'].' — guárdala AHORA, no se vuelve a mostrar.';
            }
            return redirect()->route('admin.hotels.edit', $hotel)->with('flash_success', $msg);
        }

        // Generar nueva contraseña
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
        $pwd = '';
        for ($i = 0; $i < 14; $i++) {
            $pwd .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        $owner->update(['password' => $pwd]);
        AuditService::log('hotel.owner.password.regenerated', $hotel->id);

        return redirect()->route('admin.hotels.edit', $hotel)
            ->with('flash_success', 'Nueva contraseña para '.$owner->email.': '.$pwd.' — guárdala AHORA, no se vuelve a mostrar.')
            ->with('flash_credentials', ['email' => $owner->email, 'password' => $pwd]);
    }

    /**
     * Iniciar sesión como propietario (impersonate).
     * Guardamos el admin_id original en sesión para poder volver.
     */
    public function impersonate(Request $request, Hotel $hotel)
    {
        $owner = User::where('hotel_id', $hotel->id)->where('rol', 'hotel_owner')->first();
        if (! $owner) {
            return back()->withErrors(['impersonate' => 'No hay usuario propietario para este hotel.']);
        }

        $admin = $request->user('admin');
        $request->session()->put('impersonated_from_admin_id', $admin->id);

        Auth::guard('hotel')->login($owner, false);

        AuditService::log('admin.impersonate', $hotel->id, datosNuevos: ['user_id' => $owner->id]);

        $panelUrl = 'https://panel.'.config('roomlyz.base_domain').'/';
        return redirect()->away($panelUrl);
    }
}
