<?php

namespace App\Services\Analytics;

/**
 * Parser ligero de User-Agent. Devuelve dispositivo, navegador y OS.
 * Sin dependencias externas: regex sobre patrones comunes.
 *
 * No es 100% preciso (ningún UA parser lo es), pero cubre >95% de tráfico real
 * y suficiente para reporting agregado.
 */
class UserAgentParser
{
    private const BOT_PATTERNS = [
        'bot', 'crawler', 'spider', 'scrape', 'curl', 'wget', 'python-requests',
        'googlebot', 'bingbot', 'yandexbot', 'duckduckbot', 'baiduspider',
        'facebookexternalhit', 'twitterbot', 'whatsapp', 'telegrambot',
        'slackbot', 'discordbot', 'linkedinbot', 'pinterest',
        'semrush', 'ahrefs', 'mj12bot', 'dotbot', 'lighthouse', 'headlesschrome',
    ];

    public function parse(?string $userAgent): array
    {
        $ua = strtolower(trim((string) $userAgent));

        if ($ua === '') {
            return ['device' => 'unknown', 'browser' => null, 'os' => null, 'is_bot' => false];
        }

        $isBot = $this->isBot($ua);
        if ($isBot) {
            return ['device' => 'bot', 'browser' => null, 'os' => null, 'is_bot' => true];
        }

        return [
            'device' => $this->detectDevice($ua),
            'browser' => $this->detectBrowser($ua),
            'os' => $this->detectOs($ua),
            'is_bot' => false,
        ];
    }

    public function isBot(string $ua): bool
    {
        foreach (self::BOT_PATTERNS as $pattern) {
            if (str_contains($ua, $pattern)) {
                return true;
            }
        }
        return false;
    }

    private function detectDevice(string $ua): string
    {
        if (str_contains($ua, 'ipad') || str_contains($ua, 'tablet')) {
            return 'tablet';
        }
        if (str_contains($ua, 'mobile') || str_contains($ua, 'iphone') || str_contains($ua, 'android')) {
            return 'mobile';
        }
        return 'desktop';
    }

    private function detectBrowser(string $ua): ?string
    {
        // Orden importa (Edge contiene "chrome", Opera contiene "chrome"...)
        if (str_contains($ua, 'edg/'))           return 'Edge';
        if (str_contains($ua, 'opr/') || str_contains($ua, 'opera')) return 'Opera';
        if (str_contains($ua, 'firefox/'))       return 'Firefox';
        if (str_contains($ua, 'samsungbrowser')) return 'Samsung';
        if (str_contains($ua, 'chrome/'))        return 'Chrome';
        if (str_contains($ua, 'safari/'))        return 'Safari';
        return null;
    }

    private function detectOs(string $ua): ?string
    {
        if (str_contains($ua, 'windows nt')) return 'Windows';
        if (str_contains($ua, 'iphone') || str_contains($ua, 'ipad') || str_contains($ua, 'ipod')) return 'iOS';
        if (str_contains($ua, 'android'))    return 'Android';
        if (str_contains($ua, 'mac os'))     return 'macOS';
        if (str_contains($ua, 'linux'))      return 'Linux';
        if (str_contains($ua, 'cros'))       return 'ChromeOS';
        return null;
    }
}
