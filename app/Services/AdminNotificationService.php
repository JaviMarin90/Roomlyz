<?php

namespace App\Services;

use App\Models\AdminNotification;
use App\Models\Hotel;

/**
 * Crea notificaciones para el panel superadmin (Javier). Los textos van en
 * español (uso interno). Cada evento tiene su helper; push() centraliza la
 * creación y deduplica por dedupe_key (no repite una notificación pendiente).
 */
class AdminNotificationService
{
    /**
     * Crea una notificación. Si se pasa dedupeKey y ya existe una sin leer con
     * esa misma clave, no se duplica (devuelve la existente).
     */
    public static function push(string $type, string $title, ?string $body = null, ?Hotel $hotel = null, array $data = [], ?string $dedupeKey = null): AdminNotification
    {
        if ($dedupeKey) {
            $existing = AdminNotification::whereNull('read_at')
                ->where('dedupe_key', $dedupeKey)
                ->first();
            if ($existing) {
                return $existing;
            }
        }

        return AdminNotification::create([
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'hotel_id' => $hotel?->id,
            'data' => $data ?: null,
            'dedupe_key' => $dedupeKey,
        ]);
    }

    public static function subscriptionCreated(Hotel $hotel, string $plan, ?string $interval = null): AdminNotification
    {
        $planName = ucfirst($plan);
        $cycle = $interval === 'year' ? 'anual' : ($interval === 'month' ? 'mensual' : '');

        return self::push(
            'subscription_created',
            "Nueva suscripción · {$hotel->nombre}",
            trim("{$hotel->nombre} se ha suscrito al plan {$planName} {$cycle}.").' 🎉',
            $hotel,
            ['plan' => $plan, 'interval' => $interval],
        );
    }

    public static function subscriptionCanceled(Hotel $hotel, ?string $plan = null): AdminNotification
    {
        return self::push(
            'subscription_canceled',
            "Suscripción cancelada · {$hotel->nombre}",
            "{$hotel->nombre} ha cancelado su suscripción".($plan ? " (plan {$plan})" : '').'.',
            $hotel,
            ['plan' => $plan],
        );
    }

    public static function subscriptionRenewed(Hotel $hotel, ?string $amount = null): AdminNotification
    {
        return self::push(
            'subscription_renewed',
            "Renovación · {$hotel->nombre}",
            "{$hotel->nombre} ha renovado su suscripción".($amount ? " ({$amount})" : '').'.',
            $hotel,
            ['amount' => $amount],
        );
    }

    public static function fiscalUpdated(Hotel $hotel): AdminNotification
    {
        return self::push(
            'fiscal_updated',
            "Datos fiscales actualizados · {$hotel->nombre}",
            "{$hotel->nombre} ha modificado sus datos fiscales de facturación.",
            $hotel,
        );
    }

    public static function demoExpiring(Hotel $hotel, int $daysLeft = 1): AdminNotification
    {
        $when = $daysLeft <= 0 ? 'hoy' : ($daysLeft === 1 ? 'mañana' : "en {$daysLeft} días");
        $date = $hotel->demo_expires_at?->format('d/m/Y');

        return self::push(
            'demo_expiring',
            "Demo a punto de expirar · {$hotel->nombre}",
            "La demo de {$hotel->nombre} expira {$when}".($date ? " ({$date})" : '').' y todavía no ha convertido. Buen momento para un último contacto.',
            $hotel,
            ['days_left' => $daysLeft],
            // Una sola notificación de expiración por hotel y día de caducidad.
            dedupeKey: 'demo_expiring:'.$hotel->id.':'.($hotel->demo_expires_at?->format('Y-m-d') ?? 'na'),
        );
    }
}
