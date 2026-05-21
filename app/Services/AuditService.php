<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditService
{
    /**
     * Registra una acción en el audit_log.
     */
    public static function log(
        string $accion,
        ?int $hotelId = null,
        ?array $datosAnteriores = null,
        ?array $datosNuevos = null,
    ): void {
        $userType = 'system';
        $userId = null;

        if ($admin = Auth::guard('admin')->user()) {
            $userType = 'admin';
            $userId = $admin->id;
        } elseif ($user = Auth::guard('hotel')->user()) {
            $userType = 'hotel_user';
            $userId = $user->id;
            $hotelId = $hotelId ?? $user->hotel_id;
        }

        AuditLog::create([
            'user_type' => $userType,
            'user_id' => $userId,
            'hotel_id' => $hotelId,
            'accion' => $accion,
            'ip' => Request::ip(),
            'user_agent' => substr((string) Request::userAgent(), 0, 1024),
            'datos_anteriores' => self::sanitize($datosAnteriores),
            'datos_nuevos' => self::sanitize($datosNuevos),
            'created_at' => now(),
        ]);
    }

    /**
     * Quita cualquier campo sensible antes de persistirlo en el log.
     * Cumple CLAUDE.md: "Logs: nunca loguees datos sensibles del usuario".
     */
    private static function sanitize(?array $data): ?array
    {
        if ($data === null) {
            return null;
        }

        $forbidden = [
            'password', 'password_confirmation', 'current_password',
            'two_factor_secret', 'two_factor_recovery_codes',
            'remember_token', 'token', 'api_key', 'secret',
            'stripe_customer_id', 'email_contacto', 'telefono',
        ];

        foreach ($forbidden as $key) {
            if (array_key_exists($key, $data)) {
                $data[$key] = '[REDACTED]';
            }
        }

        return $data;
    }
}
