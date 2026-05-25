<?php

namespace App\Services\Analytics;

/**
 * Procesa el header Referer:
 *   - Extrae solo el host (descarta path y query, por privacy + tamaño)
 *   - Clasifica el tipo (search, social, direct, other)
 *   - Filtra referers internos (mismo dominio) → direct
 */
class ReferrerParser
{
    private const SEARCH_HOSTS = [
        'google.', 'bing.', 'duckduckgo.', 'yahoo.', 'yandex.', 'baidu.',
        'ecosia.', 'qwant.', 'startpage.', 'brave.', 'kagi.',
    ];

    private const SOCIAL_HOSTS = [
        'facebook.com', 't.co', 'twitter.com', 'x.com', 'instagram.com',
        'tiktok.com', 'pinterest.', 'linkedin.com', 'youtube.com', 'reddit.com',
        'whatsapp.com', 'telegram.', 'snapchat.com', 'threads.net',
        'fb.me', 'm.facebook.com', 'l.facebook.com', 'lm.facebook.com',
        'instagram.', 'tripadvisor.', 'booking.com',
    ];

    /**
     * @return array{host: ?string, type: 'direct'|'search'|'social'|'other'}
     */
    public function parse(?string $referer, ?string $currentHost = null): array
    {
        if (! $referer) {
            return ['host' => null, 'type' => 'direct'];
        }

        $host = parse_url($referer, PHP_URL_HOST);
        if (! $host) {
            return ['host' => null, 'type' => 'direct'];
        }

        $host = strtolower($host);
        $host = preg_replace('/^www\./', '', $host);

        // Referer interno (misma web) → direct
        $current = $currentHost ? strtolower(preg_replace('/^www\./', '', $currentHost)) : null;
        if ($current && $host === $current) {
            return ['host' => null, 'type' => 'direct'];
        }

        $type = $this->classify($host);
        return ['host' => $host, 'type' => $type];
    }

    private function classify(string $host): string
    {
        foreach (self::SEARCH_HOSTS as $needle) {
            if (str_contains($host, $needle)) return 'search';
        }
        foreach (self::SOCIAL_HOSTS as $needle) {
            if (str_contains($host, $needle)) return 'social';
        }
        return 'other';
    }
}
