<?php

namespace App\Services;

use App\Models\Hotel;
use Illuminate\Support\Facades\Cache;

class TenantService
{
    public static function findByDomain(string $domain): ?Hotel
    {
        return Cache::remember(
            "tenant:hotel:domain:{$domain}",
            60,
            fn () => Hotel::where('dominio_demo', $domain)
                ->orWhere('dominio_custom', $domain)
                ->first()
        );
    }

    public static function forgetCache(?string $domain): void
    {
        if ($domain) {
            Cache::forget("tenant:hotel:domain:{$domain}");
        }
    }

    /**
     * URL pública de un plan concreto de un hotel.
     * Ej: https://basic.acquazzurraholidays.com
     */
    public static function publicUrl(Hotel $hotel, string $plan): ?string
    {
        if (! $hotel->dominio_demo) {
            return null;
        }

        return sprintf('https://%s.%s', $plan, $hotel->dominio_demo);
    }
}
