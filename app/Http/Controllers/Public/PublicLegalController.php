<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Support\TenantUrl;
use Illuminate\Http\Request;

/**
 * Páginas legales de la web pública del hotel (plan básico):
 *   /legal/aviso-legal · /legal/privacidad · /legal/cookies
 *
 * El RESPONSABLE es el propio hotel (es su web y su dominio); Roomlyz solo figura
 * como desarrollador. La web no instala cookies propias (analítica sin cookies),
 * por eso no hay banner; la política de cookies lo explica.
 *
 * Contenido en español o inglés (resto de idiomas → inglés como respaldo).
 */
class PublicLegalController extends Controller
{
    private const DOCS = ['aviso-legal', 'privacidad', 'cookies'];

    public function show(Request $request, string $doc)
    {
        return $this->render($request, $doc, $request->attributes->get('hotel')->idioma_default ?? 'es');
    }

    public function showLocale(Request $request, string $locale, string $doc)
    {
        $hotel = $request->attributes->get('hotel');
        // El idioma por defecto va sin prefijo: /{default}/legal/... → 301 a /legal/...
        if ($locale === ($hotel->idioma_default ?? 'es')) {
            abort_unless(in_array($doc, self::DOCS, true), 404);
            return redirect(TenantUrl::legal($hotel, $locale, $doc), 301);
        }
        $enabled = is_array($hotel->languages_enabled) && ! empty($hotel->languages_enabled)
            ? $hotel->languages_enabled
            : [$hotel->idioma_default ?? 'es'];
        abort_unless(in_array($locale, $enabled, true), 404);
        app()->setLocale($locale);

        return $this->render($request, $doc, $locale);
    }

    private function render(Request $request, string $doc, string $locale)
    {
        abort_unless(in_array($doc, self::DOCS, true), 404);

        /** @var Hotel $hotel */
        $hotel = $request->attributes->get('hotel');

        return view('public.legal', array_merge(
            $this->content($doc, $locale, $hotel),
            [
                'hotel' => $hotel,
                'doc' => $doc,
                'currentLocale' => $locale,
            ]
        ));
    }

    /**
     * Devuelve ['title' => ..., 'html' => ...] del documento en el idioma dado.
     */
    private function content(string $doc, string $locale, Hotel $hotel): array
    {
        $es = $locale === 'es';

        $name = $hotel->billing_name ?: $hotel->nombre;
        $domain = $hotel->dominio_custom ?: $hotel->dominio_demo;
        $email = $hotel->email_contacto;
        $vat = $hotel->billing_vat;
        $address = trim(implode(', ', array_filter([
            $hotel->billing_address,
            trim(($hotel->billing_postal_code ?? '').' '.($hotel->billing_city ?? '')),
            $hotel->billing_country ?: $hotel->pais,
        ])));
        $year = date('Y');

        $e = fn ($v) => e((string) $v);
        $nameH = $e($name);
        $domainH = $e($domain);
        $contactLine = '<ul>'
            .'<li>'.($es ? 'Titular' : 'Owner').': <strong>'.$nameH.'</strong></li>'
            .($vat ? '<li>'.($es ? 'NIF/CIF' : 'Tax ID').': '.$e($vat).'</li>' : '')
            .($address ? '<li>'.($es ? 'Domicilio' : 'Address').': '.$e($address).'</li>' : '')
            .($email ? '<li>'.($es ? 'Correo' : 'Email').': '.$e($email).'</li>' : '')
            .'<li>'.($es ? 'Sitio web' : 'Website').': '.$domainH.'</li>'
            .'</ul>';

        if ($doc === 'aviso-legal') {
            return $es ? [
                'title' => 'Aviso legal',
                'html' => $contactLine
                    .'<p>Este sitio web es titularidad de <strong>'.$nameH.'</strong> y está alojado en el dominio '.$domainH.'. El uso del sitio implica la aceptación de las presentes condiciones.</p>'
                    .'<p><strong>Propiedad intelectual.</strong> Los contenidos (textos, imágenes, logotipos) pertenecen a su titular o cuentan con autorización para su uso. Queda prohibida su reproducción sin consentimiento.</p>'
                    .'<p><strong>Responsabilidad.</strong> El titular no se hace responsable del mal uso del sitio ni de los contenidos de páginas externas enlazadas.</p>'
                    .'<p><strong>Enlaces de afiliación.</strong> Esta web incluye enlaces a plataformas de reserva (p. ej. Booking.com) que pueden generar una comisión sin coste adicional para el usuario. La gestión de la reserva y de sus datos en dichas plataformas se rige por sus propias condiciones y políticas.</p>'
                    .'<p><strong>Legislación aplicable.</strong> Estas condiciones se rigen por la legislación española.</p>'
                    .'<p class="b-legal__by">Sitio desarrollado con <a href="https://roomlyz.com" target="_blank" rel="noopener">Roomlyz</a>.</p>',
            ] : [
                'title' => 'Legal notice',
                'html' => $contactLine
                    .'<p>This website is owned by <strong>'.$nameH.'</strong> and hosted on the domain '.$domainH.'. Using the site implies acceptance of these terms.</p>'
                    .'<p><strong>Intellectual property.</strong> All content (texts, images, logos) belongs to the owner or is used with permission. Reproduction without consent is prohibited.</p>'
                    .'<p><strong>Liability.</strong> The owner is not liable for misuse of the site or for the content of external linked pages.</p>'
                    .'<p><strong>Affiliate links.</strong> This site includes links to booking platforms (e.g. Booking.com) that may earn a commission at no extra cost to the user. Bookings and data handling on those platforms are governed by their own terms and policies.</p>'
                    .'<p class="b-legal__by">Website built with <a href="https://roomlyz.com" target="_blank" rel="noopener">Roomlyz</a>.</p>',
            ];
        }

        if ($doc === 'privacidad') {
            return $es ? [
                'title' => 'Política de privacidad',
                'html' => '<p><strong>Responsable del tratamiento:</strong></p>'.$contactLine
                    .'<p><strong>Qué datos tratamos.</strong> Esta web es informativa y no incluye formularios de registro. Solo se tratan datos de navegación de forma agregada y anónima (estadísticas de visitas sin cookies) y los datos que el usuario facilite voluntariamente al contactar por teléfono o correo.</p>'
                    .'<p><strong>Finalidad y base jurídica.</strong> Atender tus consultas y elaborar estadísticas anónimas de uso del sitio (interés legítimo). No se elaboran perfiles ni se ceden datos a terceros con fines comerciales.</p>'
                    .'<p><strong>Reservas externas.</strong> Si reservas a través de un enlace a Booking.com u otra plataforma, tus datos los trata dicha plataforma según su propia política de privacidad.</p>'
                    .'<p><strong>Tus derechos.</strong> Puedes ejercer tus derechos de acceso, rectificación, supresión, oposición, limitación y portabilidad escribiendo a '.($email ? $e($email) : 'el correo de contacto').'.</p>'
                    .'<p class="b-legal__by">Sitio desarrollado con <a href="https://roomlyz.com" target="_blank" rel="noopener">Roomlyz</a>.</p>',
            ] : [
                'title' => 'Privacy policy',
                'html' => '<p><strong>Data controller:</strong></p>'.$contactLine
                    .'<p><strong>What data we process.</strong> This is an informational website with no sign-up forms. We only process navigation data in aggregated, anonymous form (cookieless visit statistics) and any data you voluntarily provide when contacting us by phone or email.</p>'
                    .'<p><strong>Purpose and legal basis.</strong> To answer your enquiries and produce anonymous usage statistics (legitimate interest). We do not build profiles or share data with third parties for commercial purposes.</p>'
                    .'<p><strong>External bookings.</strong> If you book through a link to Booking.com or another platform, your data is processed by that platform under its own privacy policy.</p>'
                    .'<p><strong>Your rights.</strong> You may exercise your rights of access, rectification, erasure, objection, restriction and portability by writing to '.($email ? $e($email) : 'the contact email').'.</p>'
                    .'<p class="b-legal__by">Website built with <a href="https://roomlyz.com" target="_blank" rel="noopener">Roomlyz</a>.</p>',
            ];
        }

        // cookies
        return $es ? [
            'title' => 'Política de cookies',
            'html' => '<p>Esta web <strong>no instala cookies propias</strong>. Las estadísticas de visitas se obtienen mediante una analítica sin cookies que no identifica a los usuarios.</p>'
                .'<p><strong>Cookies de terceros.</strong> Al pulsar los botones de reserva se abre Booking.com (u otra plataforma) en una pestaña nueva. Esas plataformas pueden instalar sus propias cookies en su dominio; su uso se rige por las políticas de cookies de dichas plataformas, ajenas a este sitio.</p>'
                .'<p>Como no usamos cookies propias, no se muestra un banner de consentimiento. Puedes configurar tu navegador para bloquear o eliminar cookies de terceros en cualquier momento.</p>'
                .'<p class="b-legal__by">Sitio desarrollado con <a href="https://roomlyz.com" target="_blank" rel="noopener">Roomlyz</a>.</p>',
        ] : [
            'title' => 'Cookie policy',
            'html' => '<p>This website <strong>does not install its own cookies</strong>. Visit statistics are collected through cookieless analytics that does not identify users.</p>'
                .'<p><strong>Third-party cookies.</strong> Clicking the booking buttons opens Booking.com (or another platform) in a new tab. Those platforms may set their own cookies on their domain; their use is governed by those platforms\' cookie policies, which are outside this site.</p>'
                .'<p>As we do not use our own cookies, no consent banner is shown. You can configure your browser to block or delete third-party cookies at any time.</p>'
                .'<p class="b-legal__by">Website built with <a href="https://roomlyz.com" target="_blank" rel="noopener">Roomlyz</a>.</p>',
        ];
    }
}
