<?php

namespace App\Services\Importer;

/**
 * Parser de metadatos públicos de páginas web de alojamientos.
 *
 * Estrategia en cascada:
 *   1) Schema.org JSON-LD (lo más limpio, usado por Booking/Airbnb/Hoteles.com)
 *   2) Open Graph (og:title, og:description, og:image…)
 *   3) Twitter Card
 *   4) Meta tags estándar
 *   5) Itemprop microdata (fallback)
 */
class HtmlMetaParser
{
    private string $html;
    private string $baseUrl;
    private array $jsonLd = [];
    private array $og = [];
    private array $twitter = [];
    private array $meta = [];

    public function __construct(string $html, string $baseUrl = '')
    {
        $this->html = $html;
        $this->baseUrl = $baseUrl;
        $this->parse();
    }

    private function parse(): void
    {
        // JSON-LD
        if (preg_match_all('#<script[^>]*type=["\']application/ld\+json["\'][^>]*>(.+?)</script>#is', $this->html, $m)) {
            foreach ($m[1] as $jsonBlock) {
                $decoded = json_decode(trim($jsonBlock), true);
                if (is_array($decoded)) {
                    if (isset($decoded['@graph']) && is_array($decoded['@graph'])) {
                        foreach ($decoded['@graph'] as $node) {
                            $this->jsonLd[] = $node;
                        }
                    } elseif ($this->isList($decoded)) {
                        foreach ($decoded as $node) {
                            if (is_array($node)) $this->jsonLd[] = $node;
                        }
                    } else {
                        $this->jsonLd[] = $decoded;
                    }
                }
            }
        }

        // Meta tags: og, twitter, name=...
        if (preg_match_all('#<meta\s+([^>]+)>#i', $this->html, $matches)) {
            foreach ($matches[1] as $attrs) {
                $tag = $this->parseAttrs($attrs);
                $prop = $tag['property'] ?? $tag['name'] ?? null;
                $content = $tag['content'] ?? null;
                if (! $prop || $content === null) continue;

                if (str_starts_with($prop, 'og:')) {
                    $key = substr($prop, 3);
                    if ($key === 'image') {
                        $this->og['images'][] = $content;
                    } else {
                        $this->og[$key] = $content;
                    }
                } elseif (str_starts_with($prop, 'twitter:')) {
                    $this->twitter[substr($prop, 8)] = $content;
                } else {
                    $this->meta[strtolower($prop)] = $content;
                }
            }
        }
    }

    public function title(): ?string
    {
        $t = $this->findInJsonLd(['Hotel', 'LodgingBusiness', 'Place', 'TouristAttraction', 'Product'], 'name')
            ?? $this->og['title']
            ?? $this->twitter['title']
            ?? $this->extractHtmlTitle();
        return $this->cleanString($t);
    }

    public function description(): ?string
    {
        $d = $this->findInJsonLd(['Hotel', 'LodgingBusiness', 'Place', 'TouristAttraction', 'Product'], 'description')
            ?? $this->og['description']
            ?? $this->twitter['description']
            ?? $this->meta['description'];
        return $this->cleanString($d, 5000);
    }

    public function images(): array
    {
        $imgs = [];
        // De JSON-LD
        foreach ($this->jsonLd as $node) {
            if (! is_array($node)) continue;
            if (isset($node['image'])) {
                if (is_string($node['image'])) {
                    $imgs[] = $node['image'];
                } elseif (is_array($node['image'])) {
                    foreach ($node['image'] as $img) {
                        if (is_string($img)) $imgs[] = $img;
                        elseif (is_array($img) && isset($img['url']) && is_string($img['url'])) $imgs[] = $img['url'];
                    }
                }
            }
            if (isset($node['photo']) && is_array($node['photo'])) {
                foreach ($node['photo'] as $p) {
                    if (is_array($p) && isset($p['contentUrl'])) $imgs[] = $p['contentUrl'];
                }
            }
        }

        // De OG
        foreach ($this->og['images'] ?? [] as $url) {
            $imgs[] = $url;
        }

        // Twitter image
        if (! empty($this->twitter['image'])) {
            $imgs[] = $this->twitter['image'];
        }

        // Resolver URLs relativas, limpiar, dedupar
        $imgs = array_map(fn ($u) => $this->resolveUrl($u), $imgs);
        $imgs = array_filter($imgs, fn ($u) => $u && filter_var($u, FILTER_VALIDATE_URL));
        return array_values(array_unique($imgs));
    }

    public function address(): ?string
    {
        $addr = $this->findInJsonLd(['Hotel', 'LodgingBusiness', 'Place', 'PostalAddress'], 'address');
        if (is_array($addr)) {
            $parts = array_filter([
                $addr['streetAddress'] ?? null,
                $addr['addressLocality'] ?? null,
                $addr['postalCode'] ?? null,
                $addr['addressCountry'] ?? null,
            ]);
            return implode(', ', $parts) ?: null;
        }
        return is_string($addr) ? $addr : null;
    }

    public function city(): ?string
    {
        foreach ($this->jsonLd as $node) {
            if (! is_array($node)) continue;
            $addr = $node['address'] ?? null;
            if (is_array($addr) && isset($addr['addressLocality']) && is_string($addr['addressLocality'])) {
                return $addr['addressLocality'];
            }
        }
        // og:locality (raro pero existe)
        return $this->og['locality'] ?? null;
    }

    public function country(): ?string
    {
        foreach ($this->jsonLd as $node) {
            if (! is_array($node)) continue;
            $addr = $node['address'] ?? null;
            if (is_array($addr) && isset($addr['addressCountry'])) {
                $c = $addr['addressCountry'];
                if (is_array($c) && isset($c['name'])) return $c['name'];
                if (is_string($c)) return $c;
            }
        }
        return null;
    }

    public function latitude(): ?float
    {
        foreach ($this->jsonLd as $node) {
            if (! is_array($node)) continue;
            $geo = $node['geo'] ?? null;
            if (is_array($geo) && isset($geo['latitude'])) {
                return is_numeric($geo['latitude']) ? (float) $geo['latitude'] : null;
            }
        }
        $og = $this->og['latitude'] ?? null;
        return is_numeric($og) ? (float) $og : null;
    }

    public function longitude(): ?float
    {
        foreach ($this->jsonLd as $node) {
            if (! is_array($node)) continue;
            $geo = $node['geo'] ?? null;
            if (is_array($geo) && isset($geo['longitude'])) {
                return is_numeric($geo['longitude']) ? (float) $geo['longitude'] : null;
            }
        }
        $og = $this->og['longitude'] ?? null;
        return is_numeric($og) ? (float) $og : null;
    }

    public function rating(): ?float
    {
        foreach ($this->jsonLd as $node) {
            if (! is_array($node)) continue;
            $agg = $node['aggregateRating'] ?? null;
            if (is_array($agg) && isset($agg['ratingValue'])) {
                return is_numeric($agg['ratingValue']) ? (float) $agg['ratingValue'] : null;
            }
        }
        return null;
    }

    public function reviewCount(): ?int
    {
        foreach ($this->jsonLd as $node) {
            if (! is_array($node)) continue;
            $agg = $node['aggregateRating'] ?? null;
            if (is_array($agg)) {
                $c = $agg['reviewCount'] ?? $agg['ratingCount'] ?? null;
                if (is_numeric($c)) return (int) $c;
            }
        }
        return null;
    }

    public function propertyType(): ?string
    {
        foreach ($this->jsonLd as $node) {
            if (! is_array($node)) continue;
            $type = $node['@type'] ?? null;
            if (is_string($type)) {
                $t = strtolower($type);
                if (str_contains($t, 'hotel')) return 'hotel';
                if (str_contains($t, 'apartment')) return 'apartment';
                if (str_contains($t, 'house') || str_contains($t, 'villa')) return 'villa';
                if (str_contains($t, 'cottage') || str_contains($t, 'rural')) return 'rural';
            }
        }
        return null;
    }

    private function findInJsonLd(array $types, string $field): mixed
    {
        $types = array_map('strtolower', $types);
        foreach ($this->jsonLd as $node) {
            if (! is_array($node)) continue;
            $nodeType = $node['@type'] ?? null;
            $nodeTypes = is_array($nodeType) ? array_map('strtolower', $nodeType) : [strtolower((string) $nodeType)];
            if (! array_intersect($types, $nodeTypes)) continue;
            if (isset($node[$field])) return $node[$field];
        }
        return null;
    }

    private function extractHtmlTitle(): ?string
    {
        if (preg_match('#<title[^>]*>(.+?)</title>#is', $this->html, $m)) {
            return trim(html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        }
        return null;
    }

    /** array_is_list polyfill (PHP < 8.1 compat). */
    private function isList(array $arr): bool
    {
        if (function_exists('array_is_list')) {
            return array_is_list($arr);
        }
        $i = 0;
        foreach ($arr as $k => $_) {
            if ($k !== $i++) return false;
        }
        return true;
    }

    private function parseAttrs(string $attrs): array
    {
        $out = [];
        if (preg_match_all('#([a-zA-Z\-:]+)\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))#', $attrs, $m, PREG_SET_ORDER)) {
            foreach ($m as $a) {
                $key = strtolower($a[1]);
                $val = $a[2] !== '' ? $a[2] : ($a[3] !== '' ? $a[3] : ($a[4] ?? ''));
                $out[$key] = html_entity_decode($val, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
        }
        return $out;
    }

    private function resolveUrl(string $url): string
    {
        if (preg_match('#^https?://#i', $url)) return $url;
        if (str_starts_with($url, '//')) return 'https:'.$url;
        if (! $this->baseUrl) return $url;

        $parts = parse_url($this->baseUrl);
        if (! $parts) return $url;
        $scheme = $parts['scheme'] ?? 'https';
        $host = $parts['host'] ?? '';
        if (str_starts_with($url, '/')) {
            return $scheme.'://'.$host.$url;
        }
        return $scheme.'://'.$host.'/'.$url;
    }

    private function cleanString(?string $s, int $maxLen = 1000): ?string
    {
        if ($s === null) return null;
        if (is_array($s)) return null;
        $s = html_entity_decode((string) $s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $s = trim($s);
        if ($s === '') return null;
        if (mb_strlen($s) > $maxLen) $s = mb_substr($s, 0, $maxLen);
        return $s;
    }
}
