<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Mail\SiteContactMail;
use App\Models\Setting;
use App\Support\LocalizedUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    use SiteViewData;

    public function legalNotice(Request $request)
    {
        return $this->legal($request, 'notice');
    }

    public function privacy(Request $request)
    {
        return $this->legal($request, 'privacy');
    }

    public function cookies(Request $request)
    {
        return $this->legal($request, 'cookies');
    }

    public function terms(Request $request)
    {
        return $this->legal($request, 'terms');
    }

    /** Página de contacto / soporte de roomlyz.com (formulario + WhatsApp + email). */
    public function contactPage(Request $request)
    {
        $locale = $request->attributes->get('locale', app()->getLocale());

        return view('site.contact', $this->siteData($locale) + [
            'currentRoute' => 'contact',
        ]);
    }

    /**
     * Renderiza una pagina legal. El contenido vive en lang/{locale}/site-legal.php
     * (fallback a ES). Los datos del emisor salen de /ajustes (Settings) con
     * placeholders [pendiente] donde falten.
     */
    private function legal(Request $request, string $page)
    {
        $locale = $request->attributes->get('locale', app()->getLocale());

        $content = trans('site-legal', [], $locale);
        if (! is_array($content) || ! isset($content[$page])) {
            $content = trans('site-legal', [], 'es');
        }

        $issuer = $this->issuer();
        $pageData = $this->applyTokens($content[$page] ?? [], $issuer);

        $routeName = $page === 'notice' ? 'legal' : $page;

        return view('site.legal', $this->siteData($locale) + [
            'currentRoute' => $routeName,
            'page' => $page,
            'pageData' => $pageData,
            'issuer' => $issuer,
        ]);
    }

    /** Datos fiscales del emisor (Roomlyz) desde Settings, con fallback a config. */
    private function issuer(): array
    {
        $domain = config('roomlyz.base_domain', 'roomlyz.com');
        $email = Setting::get('tax.email', '') ?: ('support@'.$domain);

        $parts = array_filter([
            Setting::get('tax.street', config('roomlyz.tax.company_address', '')),
            trim(Setting::get('tax.postal_code', '').' '.Setting::get('tax.city', '')),
            Setting::get('tax.province', ''),
            Setting::get('tax.country', config('roomlyz.tax.company_country', 'ES')),
        ]);
        $address = $parts ? implode(', ', $parts) : '';

        return [
            'company'    => Setting::get('tax.company_name', config('roomlyz.tax.company_name', 'Roomlyz')) ?: 'Roomlyz',
            'legal_name' => Setting::get('tax.legal_name', ''),
            'legal_id'   => Setting::get('tax.legal_id', config('roomlyz.tax.company_vat', '')),
            'address'    => $address,
            'city'       => Setting::get('tax.city', ''),
            'country'    => Setting::get('tax.country', config('roomlyz.tax.company_country', 'ES')),
            'email'      => $email,
            'domain'     => $domain,
        ];
    }

    /** Sustituye :company, :legal_id, :address, :email, :domain, :year... en el contenido. */
    private function applyTokens(array $data, array $issuer): array
    {
        $ph = '[pendiente]';
        $map = [
            ':company'    => $issuer['company'] ?: $ph,
            ':legal_name' => $issuer['legal_name'] ?: ($issuer['company'] ?: $ph),
            ':legal_id'   => $issuer['legal_id'] ?: $ph,
            ':address'    => $issuer['address'] ?: $ph,
            ':city'       => $issuer['city'] ?: $ph,
            ':country'    => $issuer['country'] ?: $ph,
            ':email'      => $issuer['email'],
            ':domain'     => $issuer['domain'],
            ':year'       => (string) now()->year,
        ];

        array_walk_recursive($data, function (&$value) use ($map) {
            if (is_string($value)) {
                $value = strtr($value, $map);
            }
        });

        return $data;
    }

    /**
     * Procesa el formulario de contacto:
     *  - Valida + checkbox RGPD
     *  - Loguea SIEMPRE (no se pierde el contacto aunque el email falle)
     *  - Envia email con plantilla (SiteContactMail) al superadmin
     *  - Redirige al home del locale con ?ok=1#probar
     */
    public function sendContact(Request $request)
    {
        // Dos orígenes: el formulario "probar gratis" de la landing (demo) y la
        // página de contacto/soporte (soporte). Cambian validación y redirección.
        $source = $request->input('source') === 'soporte' ? 'soporte' : 'demo';
        $localesCsv = implode(',', array_keys(config('roomlyz.locales')));

        $data = $request->validate([
            'nombre' => 'required|string|max:120',
            // En demo el alojamiento es obligatorio; en soporte es opcional.
            'alojamiento' => ($source === 'soporte' ? 'nullable' : 'required').'|string|max:120',
            'email' => 'required|email:rfc|max:191',
            // En soporte el mensaje es obligatorio; en demo es opcional.
            'mensaje' => ($source === 'soporte' ? 'required' : 'nullable').'|string|max:2000',
            'asunto' => 'nullable|string|max:120',
            'gdpr' => 'accepted',
            'locale' => 'nullable|string|in:'.$localesCsv,
            // Honeypot anti-spam (debe venir vacio)
            'website' => 'nullable|max:0',
        ]);

        $locale = $data['locale'] ?? $request->attributes->get('locale', config('roomlyz.default_locale', 'es'));

        // Log defensivo: nunca debe tumbar el formulario (p. ej. si el fichero de
        // log no es escribible). Se intenta el canal 'security' y, si falla, el por defecto.
        try {
            Log::channel('security')->info('site.contact.received', [
                'nombre' => $data['nombre'],
                'alojamiento' => $data['alojamiento'],
                'email' => $data['email'],
                'mensaje' => $data['mensaje'] ?? null,
                'ip' => $request->ip(),
                'locale' => $locale,
            ]);
        } catch (\Throwable $e) {
            try {
                Log::info('site.contact.received', ['email' => $data['email'], 'alojamiento' => $data['alojamiento']]);
            } catch (\Throwable $e2) {
                // Ni siquiera el log por defecto: lo ignoramos para no perder el contacto.
            }
        }

        // Envio de email: cualquier fallo se traga (no se pierde la solicitud).
        try {
            if (config('mail.mailers.smtp.host') && config('mail.mailers.smtp.username')) {
                Mail::to(config('roomlyz.superadmin_email'))->send(new SiteContactMail(
                    nombre: $data['nombre'],
                    alojamiento: $data['alojamiento'] ?? '',
                    email: $data['email'],
                    mensaje: $data['mensaje'] ?? null,
                    lang: $locale,
                    asunto: $data['asunto'] ?? null,
                    source: $source,
                ));
            }
        } catch (\Throwable $e) {
            try {
                Log::warning('site.contact.mail_failed', ['error' => $e->getMessage()]);
            } catch (\Throwable $e2) {
            }
        }

        if ($source === 'soporte') {
            return redirect(LocalizedUrl::to('contact', $locale).'?ok=1#contact-form');
        }

        return redirect('/'.$locale.'/?ok=1#probar');
    }
}
