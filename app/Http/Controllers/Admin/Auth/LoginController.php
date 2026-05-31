<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Services\AuditService;
use App\Services\TrustedDeviceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function __construct(private TrustedDeviceService $trusted)
    {
    }

    public function show()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:191',
            'password' => 'required|string|max:191',
            'remember' => 'sometimes|boolean',
        ]);

        $throttleKey = 'admin_login:'.strtolower($data['email']).'|'.$request->ip();
        $maxAttempts = (int) config('security.rate_limits.login.max_attempts', 5);
        $decay = (int) config('security.rate_limits.login.decay_minutes', 15) * 60;

        if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            AuditService::log('admin.login.throttled', null, null, ['email' => $data['email']]);

            throw ValidationException::withMessages([
                'email' => __('admin.login_error_throttle', ['minutes' => ceil($seconds / 60)]),
            ]);
        }

        $admin = Admin::where('email', $data['email'])->first();

        if (! $admin || ! Hash::check($data['password'], $admin->password)) {
            RateLimiter::hit($throttleKey, $decay);
            AuditService::log('admin.login.failed', null, null, ['email' => $data['email']]);

            throw ValidationException::withMessages([
                'email' => __('admin.login_error_credentials'),
            ]);
        }

        if (! $admin->activo) {
            AuditService::log('admin.login.disabled', null, null, ['email' => $data['email']]);
            throw ValidationException::withMessages([
                'email' => __('admin.login_error_disabled'),
            ]);
        }

        RateLimiter::clear($throttleKey);

        // Login pero MARCA 2FA pendiente — el middleware bloqueará el panel hasta que pase
        Auth::guard('admin')->login($admin, false);
        $request->session()->put('admin.two_factor_passed', false);
        // Guardamos la intención de "recuérdame" para aplicar la cookie de 15 días tras pasar 2FA
        if ($request->boolean('remember')) {
            $request->session()->put('admin.remember_15d', true);
        }
        $request->session()->regenerate();

        AuditService::log('admin.login.password_ok', null, null, ['email' => $data['email']]);

        // Si aún no ha activado 2FA, forzar setup
        if (! $admin->two_factor_enabled || ! $admin->two_factor_secret) {
            return redirect()->route('admin.2fa.setup');
        }

        return redirect()->route('admin.2fa.challenge');
    }

    public function logout(Request $request)
    {
        if ($admin = Auth::guard('admin')->user()) {
            AuditService::log('admin.logout', null, null, ['email' => $admin->email]);
        }

        // Olvidamos (revocamos) el dispositivo de confianza del 2FA de este navegador.
        $this->trusted->forgetCurrent($request);

        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
