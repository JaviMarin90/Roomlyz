<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\User;
use App\Services\AuditService;
use App\Services\HotelOnboardingService;

/**
 * Operaciones admin sobre el usuario propietario de un hotel:
 *  - Crear/regenerar usuario y contraseña (se gestiona desde la sección Marketing,
 *    cuando se va a enviar al cliente el acceso al panel).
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
            return redirect()->route('admin.hotels.marketing', $hotel)
                ->with('flash_success', $msg)
                ->with('flash_credentials', [
                    'username' => $result['user']->username ?? null,
                    'email' => $result['user']->email,
                    'password' => $result['plain_password'] ?? '',
                    'email_sent' => $result['email_sent'] ?? false,
                ]);
        }

        // Generar nueva contraseña
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
        $pwd = '';
        for ($i = 0; $i < 14; $i++) {
            $pwd .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        // Recalcular el USUARIO desde el estado actual del hotel (dominio propio →
        // subdominio demo → slug). Útil cuando se quitó el dominio y el usuario
        // seguía siendo el dominio antiguo. Se normaliza igual que en el login.
        $newUsername = strtolower(trim((string) ($hotel->dominio_custom ?: ($hotel->dominio_demo ?: $hotel->slug))));
        $newUsername = preg_replace('#^https?://#', '', $newUsername);
        $newUsername = preg_replace('#^www\.#', '', $newUsername);
        $newUsername = rtrim($newUsername, '/');
        // Si queda vacío o lo tiene otro usuario, conservamos el actual.
        if ($newUsername === '' || User::where('username', $newUsername)->where('id', '!=', $owner->id)->exists()) {
            $newUsername = $owner->username;
        }

        // initial_password se guarda cifrada (cast 'encrypted') para [PASSWORD].
        $owner->update(['username' => $newUsername, 'password' => $pwd, 'initial_password' => $pwd]);
        AuditService::log('hotel.owner.credentials.regenerated', $hotel->id);

        return redirect()->route('admin.hotels.marketing', $hotel)
            ->with('flash_success', 'Usuario y contraseña regenerados — cópialos antes de salir.')
            ->with('flash_credentials', [
                'username' => $newUsername,
                'email' => $owner->email,
                'password' => $pwd,
                'email_sent' => false,
            ]);
    }
}
