<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\AdminTrustedDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

/**
 * "Recordar este dispositivo" para el 2FA del admin.
 *
 * Genera un token aleatorio, guarda solo su hash en BD con caducidad y deja una
 * cookie (cifrada por Laravel) con el token. Mientras la cookie coincida con un
 * registro valido y no caducado, el middleware salta el 2FA en ese dispositivo.
 *
 * Es independiente del remember_token de Laravel: no se rompe aunque este cambie,
 * y se puede revocar (logout, reseteo de 2FA, cambio de contrasena).
 */
class TrustedDeviceService
{
    /** Nombre de la cookie del dispositivo de confianza. */
    public const COOKIE = 'admin_tfa_trust';

    /** Dias que dura la confianza (los mismos que el "Recuerdame"). */
    public const DAYS = 15;

    /** Crea un dispositivo de confianza y deja la cookie en el navegador. */
    public function trust(Admin $admin, Request $request, ?int $days = null): void
    {
        $days = $days ?: self::DAYS;
        $token = Str::random(48);

        AdminTrustedDevice::create([
            'admin_id' => $admin->id,
            'token_hash' => hash('sha256', $token),
            'expires_at' => now()->addDays($days),
            'last_used_at' => now(),
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        // httpOnly + secure + sameSite los aplica la config de sesion; se cifra por EncryptCookies.
        Cookie::queue(self::COOKIE, $token, 60 * 24 * $days);

        $this->prune($admin);
    }

    /** True si la cookie corresponde a un dispositivo de confianza valido. */
    public function passes(Admin $admin, Request $request): bool
    {
        $token = (string) $request->cookie(self::COOKIE);
        if ($token === '') {
            return false;
        }

        $device = AdminTrustedDevice::query()
            ->where('admin_id', $admin->id)
            ->where('token_hash', hash('sha256', $token))
            ->where('expires_at', '>', now())
            ->first();

        if (! $device) {
            return false;
        }

        $device->forceFill(['last_used_at' => now()])->save();

        return true;
    }

    /** Olvida (revoca) el dispositivo de la cookie actual y borra la cookie. */
    public function forgetCurrent(Request $request): void
    {
        $token = (string) $request->cookie(self::COOKIE);
        if ($token !== '') {
            AdminTrustedDevice::where('token_hash', hash('sha256', $token))->delete();
        }

        Cookie::queue(Cookie::forget(self::COOKIE));
    }

    /** Revoca TODOS los dispositivos de confianza de un admin. */
    public function revokeAll(Admin $admin): void
    {
        AdminTrustedDevice::where('admin_id', $admin->id)->delete();
    }

    /** Limpia los dispositivos caducados de un admin. */
    private function prune(Admin $admin): void
    {
        AdminTrustedDevice::where('admin_id', $admin->id)
            ->where('expires_at', '<=', now())
            ->delete();
    }
}
