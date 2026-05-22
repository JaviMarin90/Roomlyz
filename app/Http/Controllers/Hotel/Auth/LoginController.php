<?php

namespace App\Http\Controllers\Hotel\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show()
    {
        if (Auth::guard('hotel')->check()) {
            return redirect()->route('hotel.dashboard');
        }

        return view('hotel.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:191',
            'password' => 'required|string|max:191',
        ]);

        $throttleKey = 'hotel_login:'.strtolower($data['email']).'|'.$request->ip();
        $maxAttempts = (int) config('security.rate_limits.login.max_attempts', 5);
        $decay = (int) config('security.rate_limits.login.decay_minutes', 15) * 60;

        if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            AuditService::log('hotel.login.throttled', null, null, ['email' => $data['email']]);

            throw ValidationException::withMessages([
                'email' => __('admin.login_error_throttle', ['minutes' => ceil($seconds / 60)]),
            ]);
        }

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($throttleKey, $decay);
            AuditService::log('hotel.login.failed', null, null, ['email' => $data['email']]);

            throw ValidationException::withMessages([
                'email' => __('admin.login_error_credentials'),
            ]);
        }

        if (! $user->activo) {
            AuditService::log('hotel.login.disabled', null, null, ['email' => $data['email']]);
            throw ValidationException::withMessages([
                'email' => __('admin.login_error_disabled'),
            ]);
        }

        RateLimiter::clear($throttleKey);

        Auth::guard('hotel')->login($user, false);
        $request->session()->regenerate();

        $user->forceFill([
            'ultimo_login' => now(),
            'ip_ultimo_login' => $request->ip(),
        ])->save();

        AuditService::log('hotel.login.ok', $user->hotel_id, null, ['email' => $user->email]);

        return redirect()->route('hotel.dashboard');
    }

    public function logout(Request $request)
    {
        if ($user = Auth::guard('hotel')->user()) {
            AuditService::log('hotel.logout', $user->hotel_id, null, ['email' => $user->email]);
        }

        Auth::guard('hotel')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('hotel.login');
    }
}
