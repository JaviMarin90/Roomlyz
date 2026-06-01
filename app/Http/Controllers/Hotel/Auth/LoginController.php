<?php

namespace App\Http\Controllers\Hotel\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show(Request $request)
    {
        if (Auth::guard('hotel')->check()) {
            return redirect()->route('hotel.dashboard');
        }

        // Si entran por /{locale}/login, recordamos el idioma en cookie para que
        // el POST del formulario y los mensajes de error salgan en ese idioma.
        $seg = $request->segment(1);
        if (in_array($seg, ['es', 'en', 'de', 'fr', 'it'], true)) {
            Cookie::queue(cookie('roomlyz_locale', $seg, 60 * 24 * 365));
        }

        return view('hotel.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:191',
            'password' => 'required|string|max:191',
            'remember' => 'sometimes|boolean',
        ], [
            'username.required' => __('panel.login_username_required'),
        ]);

        $rememberRequested = $request->boolean('remember');

        // El propietario hace login con su dominio (ej. villadalias.com).
        // Limpiamos http(s):// y www. por si lo escribe el usuario completo.
        $login = strtolower(trim($data['username']));
        $login = preg_replace('#^https?://#', '', $login);
        $login = preg_replace('#^www\.#', '', $login);
        $login = rtrim($login, '/');

        $throttleKey = 'hotel_login:'.$login.'|'.$request->ip();
        $maxAttempts = (int) config('security.rate_limits.login.max_attempts', 5);
        $decay = (int) config('security.rate_limits.login.decay_minutes', 15) * 60;

        if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            AuditService::log('hotel.login.throttled', null, null, ['username' => $login]);

            throw ValidationException::withMessages([
                'username' => __('admin.login_error_throttle', ['minutes' => ceil($seconds / 60)]),
            ]);
        }

        // Buscamos por username (dominio). Si parece email, también probamos por email
        // como compatibilidad para hoteles antiguos.
        $user = User::where('username', $login)->first();
        if (! $user && filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $login)->first();
        }

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($throttleKey, $decay);
            AuditService::log('hotel.login.failed', null, null, ['username' => $login]);

            throw ValidationException::withMessages([
                'username' => __('admin.login_error_credentials'),
            ]);
        }

        if (! $user->activo) {
            AuditService::log('hotel.login.disabled', null, null, ['username' => $login]);
            throw ValidationException::withMessages([
                'username' => __('admin.login_error_disabled'),
            ]);
        }

        RateLimiter::clear($throttleKey);

        // 2FA: si el usuario lo tiene activado, NO completamos sesión todavía,
        // guardamos el id pendiente y redirigimos al challenge.
        if ($user->two_factor_enabled && $user->two_factor_secret) {
            $request->session()->put('hotel.2fa.pending_user', $user->id);
            if ($rememberRequested) {
                $request->session()->put('hotel.remember_15d', true);
            }
            return redirect()->route('hotel.2fa.challenge');
        }

        if ($rememberRequested) {
            $this->applyRememberCookie($user);
        } else {
            Auth::guard('hotel')->login($user, false);
        }
        $request->session()->regenerate();

        $user->forceFill([
            'ultimo_login' => now(),
            'ip_ultimo_login' => $request->ip(),
        ])->save();

        AuditService::log('hotel.login.ok', $user->hotel_id, null, ['username' => $user->username]);

        return redirect()->route('hotel.dashboard');
    }

    public function showChallenge(Request $request)
    {
        $pendingId = $request->session()->get('hotel.2fa.pending_user');
        if (! $pendingId) return redirect()->route('hotel.login');
        return view('hotel.auth.challenge');
    }

    public function verifyChallenge(Request $request, \App\Services\TwoFactorService $tfa)
    {
        $pendingId = $request->session()->get('hotel.2fa.pending_user');
        if (! $pendingId) return redirect()->route('hotel.login');

        $user = User::find($pendingId);
        if (! $user) return redirect()->route('hotel.login');

        $data = $request->validate(['code' => ['required', 'regex:/^\d{6}$/']]);

        if (! $tfa->verify((string) $user->two_factor_secret, $data['code'])) {
            return back()->withErrors(['code' => __('admin.tfa_challenge_error')]);
        }

        if ($request->session()->pull('hotel.remember_15d')) {
            $this->applyRememberCookie($user);
        } else {
            Auth::guard('hotel')->login($user, false);
        }
        $request->session()->forget('hotel.2fa.pending_user');
        $request->session()->regenerate();

        $user->forceFill([
            'ultimo_login' => now(),
            'ip_ultimo_login' => $request->ip(),
        ])->save();

        AuditService::log('hotel.login.ok.2fa', $user->hotel_id);

        return redirect()->route('hotel.dashboard');
    }

    /**
     * Inicia sesión con remember y sobrescribe la cookie de Laravel (5 años por
     * defecto) por una de 15 días en minutos para el guard 'hotel'.
     */
    private function applyRememberCookie(User $user): void
    {
        Auth::guard('hotel')->login($user, true);
        $user->refresh();

        $cookieName = Auth::guard('hotel')->getRecallerName();
        $value = $user->getAuthIdentifier().'|'.$user->getRememberToken().'|'.$user->getAuthPassword();

        Cookie::queue($cookieName, $value, 60 * 24 * 15);
    }

    public function logout(Request $request)
    {
        if ($user = Auth::guard('hotel')->user()) {
            AuditService::log('hotel.logout', $user->hotel_id, null, ['username' => $user->username]);
        }

        Auth::guard('hotel')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('hotel.login');
    }
}
