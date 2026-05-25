<?php

namespace App\Services\Analytics;

/**
 * Genera un identificador irreversible y RGPD-compatible del visitante,
 * usando SHA-256 sobre IP + User-Agent + fecha + APP_KEY (sal).
 *
 * Propiedades:
 *   - NO se puede revertir → no es dato personal
 *   - Rota cada día → no se puede trackear el mismo visitante entre días
 *   - Suficiente para agrupar visitas únicas dentro de un mismo día
 *
 * Esto es lo que hace Plausible/Fathom y es lo recomendado por la CNIL francesa
 * y la AEPD española para analytics sin cookie banner.
 */
class VisitorHasher
{
    public function hash(string $ip, string $userAgent, ?\DateTimeInterface $date = null): string
    {
        $day = ($date ?? new \DateTimeImmutable())->format('Y-m-d');
        $salt = (string) config('app.key');
        return hash('sha256', $ip.'|'.$userAgent.'|'.$day.'|'.$salt);
    }
}
