<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\TwoFactorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * 2FA opcional para usuarios cliente (hotel_owner).
 * Reutiliza TwoFactorService (Google Authenticator / Authy compatible).
 */
class TwoFactorController extends Controller
{
    public function __construct(private TwoFactorService $tfa)
    {
    }

    public function show(Request $request)
    {
        $user = $request->user('hotel');

        // Si no está activo todavía, generamos un secret pendiente y QR
        if (! $user->two_factor_enabled) {
            $secret = $request->session()->get('hotel.2fa.setup_secret');
            if (! $secret) {
                $secret = $this->tfa->generateSecret();
                $request->session()->put('hotel.2fa.setup_secret', $secret);
            }
            $qrSvg = $this->tfa->qrSvg($user->email, $secret);
        } else {
            $secret = null;
            $qrSvg = null;
        }

        return view('hotel.security.two-factor', [
            'user' => $user,
            'secret' => $secret,
            'qrSvg' => $qrSvg,
        ]);
    }

    public function activate(Request $request)
    {
        $user = $request->user('hotel');
        if ($user->two_factor_enabled) {
            return back()->withErrors(['code' => __('panel.2fa_already_on')]);
        }

        $secret = $request->session()->get('hotel.2fa.setup_secret');
        if (! $secret) {
            return back()->withErrors(['code' => __('panel.2fa_no_setup')]);
        }

        $data = $request->validate(['code' => ['required', 'regex:/^\d{6}$/']]);

        if (! $this->tfa->verify($secret, $data['code'])) {
            return back()->withErrors(['code' => __('panel.2fa_code_wrong')]);
        }

        $user->update([
            'two_factor_secret' => $secret,
            'two_factor_enabled' => true,
            'two_factor_confirmed_at' => now(),
        ]);
        $request->session()->forget('hotel.2fa.setup_secret');

        AuditService::log('user.2fa.activated', $user->hotel_id);
        return redirect()->route('hotel.2fa.show')->with('flash_success', __('panel.2fa_activated'));
    }

    public function deactivate(Request $request)
    {
        $user = $request->user('hotel');
        $data = $request->validate([
            'password' => ['required', 'string'],
        ]);
        if (! Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['password' => __('panel.current_password_wrong')]);
        }

        $user->update([
            'two_factor_secret' => null,
            'two_factor_enabled' => false,
            'two_factor_confirmed_at' => null,
        ]);
        AuditService::log('user.2fa.deactivated', $user->hotel_id);
        return back()->with('flash_success', __('panel.2fa_deactivated'));
    }
}
