<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Services\StripePricingService;
use App\Support\LocalizedUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function __construct(private StripePricingService $pricing)
    {
    }

    public function forHotels(Request $request)
    {
        return $this->render($request, 'marketing.for-hotels', 'for_hotels');
    }

    public function forBnb(Request $request)
    {
        return $this->render($request, 'marketing.for-bnb', 'for_bnb');
    }

    public function forAgritourism(Request $request)
    {
        return $this->render($request, 'marketing.for-agritourism', 'for_agritourism');
    }

    public function pricing(Request $request)
    {
        $planPricing = [
            'basic' => [
                'monthly' => $this->pricing->amount('basic', 'monthly') ?? 29,
                'yearly' => $this->pricing->amount('basic', 'yearly') ?? 290,
                'monthly_equivalent' => $this->pricing->monthlyEquivalent('basic') ?? 24.17,
                'savings' => $this->pricing->annualSavings('basic') ?? 58,
            ],
            'premium' => [
                'monthly' => $this->pricing->amount('premium', 'monthly') ?? 59,
                'yearly' => $this->pricing->amount('premium', 'yearly') ?? 590,
                'monthly_equivalent' => $this->pricing->monthlyEquivalent('premium') ?? 49.17,
                'savings' => $this->pricing->annualSavings('premium') ?? 118,
            ],
        ];

        return $this->render($request, 'marketing.pricing', 'pricing', [
            'plans' => config('roomlyz.plans'),
            'planPricing' => $planPricing,
        ]);
    }

    public function advantages(Request $request)
    {
        return $this->render($request, 'marketing.advantages', 'advantages');
    }

    public function contact(Request $request)
    {
        return $this->render($request, 'marketing.contact', 'contact');
    }

    public function privacy(Request $request)
    {
        return $this->render($request, 'marketing.privacy', 'privacy');
    }

    public function terms(Request $request)
    {
        return $this->render($request, 'marketing.terms', 'terms');
    }

    public function cookies(Request $request)
    {
        return $this->render($request, 'marketing.cookies', 'cookies');
    }

    /**
     * Procesa el formulario de contacto:
     *  - Valida campos + checkbox GDPR
     *  - Loguea siempre la solicitud (storage/logs/security-YYYY-MM-DD.log)
     *  - Si SMTP está configurado, envía email al superadmin
     *  - Redirige al /contacto/ del locale del usuario con ?ok=1
     */
    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:120',
            'hotel' => 'required|string|max:120',
            'email' => 'required|email:rfc|max:191',
            'mensaje' => 'nullable|string|max:2000',
            'gdpr' => 'accepted',
            'locale' => 'nullable|string|in:'.implode(',', array_keys(config('roomlyz.locales'))),
        ]);

        $locale = $data['locale'] ?? $request->attributes->get('locale', config('roomlyz.default_locale', 'es'));

        // Log SIEMPRE (no se pierde el contacto aunque el email falle)
        Log::channel('security')->info('contact.form.received', [
            'nombre' => $data['nombre'],
            'hotel' => $data['hotel'],
            'email' => $data['email'],
            'mensaje' => $data['mensaje'] ?? null,
            'ip' => $request->ip(),
            'ua' => substr((string) $request->userAgent(), 0, 256),
            'locale' => $locale,
        ]);

        // Envío SMTP si está configurado
        if (config('mail.mailers.smtp.host') && config('mail.mailers.smtp.username')) {
            try {
                $body = "Nuevo contacto desde www.roomlyz.com ({$locale})\n\n"
                    ."Nombre: {$data['nombre']}\n"
                    ."Hotel:  {$data['hotel']}\n"
                    ."Email:  {$data['email']}\n\n"
                    ."Mensaje:\n".($data['mensaje'] ?? '—');

                $email = $data['email'];
                $hotel = $data['hotel'];

                Mail::raw($body, function ($m) use ($email, $hotel) {
                    $m->to(config('roomlyz.superadmin_email'))
                      ->subject('[Roomlyz] Nuevo contacto · '.$hotel)
                      ->replyTo($email);
                });
            } catch (\Throwable $e) {
                Log::channel('security')->warning('contact.form.mail_failed', [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Redirect al /contacto/ del locale con flag de éxito
        $url = LocalizedUrl::to('contact', $locale).'?ok=1#contact-thanks';

        return redirect($url);
    }

    private function render(Request $request, string $view, string $routeName, array $extra = [])
    {
        return view($view, array_merge([
            'currentRoute' => $routeName,
            'currentLocale' => $request->attributes->get('locale', app()->getLocale()),
        ], $extra));
    }
}
