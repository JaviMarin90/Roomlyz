<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\TrustedDeviceService;
use App\Services\TwoFactorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\ValidationException;

class TwoFactorController extends Controller
{
    public function __construct(
        private TwoFactorService $tfa,
        private TrustedDeviceService $trusted,
    ) {
    }

    public function showSetup(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        if (! $admin) {
            return redirect()->route('admin.login');
        }

        // Generar y guardar en sesión un secret temporal hasta confirmar con el código
        if (! $request->session()->has('tfa.pending_secret')) {
            $request->session()->put('tfa.pending_secret', $this->tfa->generateSecret());
        }
        $secret = $request->session()->get('tfa.pending_secret');

        $qrSvg = $this->tfa->qrSvg($admin->email, $secret);

        return view('admin.auth.2fa-setup', [
            'secret' => $secret,
            'qrSvg' => $qrSvg,
        ]);
    }

    public function activate(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        if (! $admin) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'code' => 'required|digits:6',
        ]);

        $secret = $request->session()->get('tfa.pending_secret');
        if (! $secret || ! $this->tfa->verify($secret, $data['code'])) {
            throw ValidationException::withMessages([
                'code' => __('admin.tfa_setup_error'),
            ]);
        }

        $admin->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_enabled' => true,
        ])->save();

        $request->session()->forget('tfa.pending_secret');
        $request->session()->put('admin.two_factor_passed', true);
        $request->session()->put('admin.ultimo_login', now()->toIso8601String());

        $admin->forceFill([
            'ultimo_login' => now(),
            'ip_ultimo_login' => $request->ip(),
        ])->save();

        $this->applyRememberCookieIfRequested($request, $admin);

        AuditService::log('admin.2fa.activated');

        return redirect()->route('admin.dashboard');
    }

    public function showChallenge()
    {
        $admin = Auth::guard('admin')->user();
        if (! $admin) {
            return redirect()->route('admin.login');
        }

        if (! $admin->two_factor_enabled || ! $admin->two_factor_secret) {
            return redirect()->route('admin.2fa.setup');
        }

        return view('admin.auth.2fa-challenge');
    }

    public function verifyChallenge(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        if (! $admin) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'code' => 'required|digits:6',
        ]);

        if (! $this->tfa->verify((string) $admin->two_factor_secret, $data['code'])) {
            AuditService::log('admin.2fa.failed');

            throw ValidationException::withMessages([
                'code' => __('admin.tfa_challenge_error'),
            ]);
        }

        $request->session()->put('admin.two_factor_passed', true);

        $admin->forceFill([
            'ultimo_login' => now(),
            'ip_ultimo_login' => $request->ip(),
        ])->save();

        $this->applyRememberCookieIfRequested($request, $admin);

        AuditService::log('admin.2fa.passed');

        return redirect()->route('admin.dashboard');
    }

    /**
     * Aplica una cookie "remember me" de 15 días si el usuario marcó la casilla
     * al introducir email+contraseña. Sobrescribe la cookie por defecto de Laravel
     * (que dura 5 años) por una de 15 días, usando el guard 'admin'.
     */
    private function applyRememberCookieIfRequested(Request $request, $admin): void
    {
        if (! $request->session()->pull('admin.remember_15d')) {
            return;
        }

        // Auth::login(true) genera/persiste remember_token en la BD
        Auth::guard('admin')->login($admin, true);
        $admin->refresh();

        $cookieName = Auth::guard('admin')->getRecallerName();
        $value = $admin->getAuthIdentifier().'|'.$admin->getRememberToken().'|'.$admin->getAuthPassword();

        // 15 días en minutos
        Cookie::queue($cookieName, $value, 60 * 24 * TrustedDeviceService::DAYS);

        // Dispositivo de confianza: no se vuelve a pedir el 2FA en este navegador
        // durante los mismos días que el "Recuérdame".
        $this->trusted->trust($admin, $request, TrustedDeviceService::DAYS);
    }
}
