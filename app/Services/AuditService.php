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
            'datos_anteriores' => $datosAnteriores,
            'datos_nuevos' => $datosNuevos,
            'created_at' => now(),
        ]);
    }
}
