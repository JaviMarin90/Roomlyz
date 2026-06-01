<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Support\LocalizedUrl;

/**
 * robots.txt y sitemap.xml de roomlyz.com (landing comercial).
 * El sitemap lista home + legales en los 7 idiomas, con alternates hreflang.
 */
class SiteSeoController extends Controller
{
    public function robots()
    {
        $domain = config('roomlyz.base_domain', 'roomlyz.com');

        $body = "User-agent: *\n"
            ."Allow: /\n\n"
            ."Sitemap: https://www.{$domain}/sitemap.xml\n";

        return response($body, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemap()
    {
        $locales = array_keys(config('roomlyz.locales'));

        // route => [changefreq, priority]
        $routes = [
            'home' => ['weekly', '1.0'],
            'contact' => ['monthly', '0.6'],
            'legal' => ['yearly', '0.3'],
            'privacy' => ['yearly', '0.3'],
            'cookies' => ['yearly', '0.3'],
            'terms' => ['yearly', '0.3'],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";

        foreach ($routes as $route => [$freq, $prio]) {
            $alternates = LocalizedUrl::hreflangs($route);
            foreach ($locales as $loc) {
                $xml .= "  <url>\n";
                $xml .= '    <loc>'.htmlspecialchars(LocalizedUrl::url($route, $loc), ENT_XML1).'</loc>'."\n";
                foreach ($alternates as $hl => $url) {
                    $xml .= '    <xhtml:link rel="alternate" hreflang="'.$hl.'" href="'.htmlspecialchars($url, ENT_XML1).'"/>'."\n";
                }
                $xml .= '    <changefreq>'.$freq.'</changefreq>'."\n";
                $xml .= '    <priority>'.$prio.'</priority>'."\n";
                $xml .= "  </url>\n";
            }
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
