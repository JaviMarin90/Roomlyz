<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\BrevoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Perfil del usuario propietario: nombre, email (con verificación), idioma
 * del panel, eliminación de cuenta, exportación GDPR.
 *
 * El password está en PasswordController por separado.
 */
class ProfileController extends Controller
{
    public function __construct(private BrevoService $mailer)
    {
    }

    public function edit(Request $request)
    {
        return view('hotel.profile.edit', [
            'user' => $request->user('hotel'),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user('hotel');

        $data = $request->validate([
            'nombre' => ['required', 'string', 'min:2', 'max:120'],
            'idioma_panel' => ['required', Rule::in(['es', 'en', 'it', 'fr', 'de', 'nl', 'pt'])],
        ]);

        $user->update($data);

        AuditService::log('user.profile.updated', $user->hotel_id);

        return redirect()->route('hotel.profile.edit')->with('flash_success', __('panel.profile_saved'));
    }

    /**
     * Solicitar cambio de email: genera token y envía email al NUEVO email
     * con un link de confirmación.
     */
    public function requestEmailChange(Request $request)
    {
        $user = $request->user('hotel');

        $data = $request->validate([
            'new_email' => ['required', 'email:rfc', 'max:191', 'different:current_email', Rule::unique('users', 'email')],
            'current_password' => ['required', 'string'],
        ]);

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => __('panel.current_password_wrong')]);
        }

        $token = Str::random(64);

        $user->update([
            'pending_email' => strtolower($data['new_email']),
            'email_change_token' => Hash::make($token),
            'email_change_sent_at' => now(),
        ]);

        $base = config('roomlyz.base_domain', 'roomlyz.com');
        $confirmUrl = 'https://panel.'.$base.'/perfil/email/confirmar/'.$token.'?uid='.$user->uuid;

        $html = '<div style="font-family:sans-serif;max-width:560px;margin:0 auto;background:#fff;padding:32px;border-radius:12px">'
            .'<h2 style="margin:0 0 16px;color:#0071c2">Confirma tu nuevo email</h2>'
            .'<p>Has solicitado cambiar el email de tu cuenta en Roomlyz a esta dirección.</p>'
            .'<p>Pulsa el botón para confirmar. El enlace caduca en 1 hora.</p>'
            .'<p style="margin:24px 0"><a href="'.$confirmUrl.'" style="background:#0071c2;color:#fff;padding:14px 28px;border-radius:6px;text-decoration:none;font-weight:600">Confirmar cambio</a></p>'
            .'<p style="color:#767676;font-size:13px">Si no fuiste tú, ignora este email y avísanos.</p>'
            .'</div>';

        $this->mailer->send(strtolower($data['new_email']), '✉ Confirma tu nuevo email · Roomlyz', $html);

        return back()->with('flash_success', __('panel.email_change_sent'));
    }

    public function confirmEmailChange(Request $request, string $token)
    {
        $uid = $request->query('uid');
        if (! $uid) abort(404);

        $user = \App\Models\User::where('uuid', $uid)->first();
        if (! $user || ! $user->pending_email || ! $user->email_change_token) abort(404);
        if ($user->email_change_sent_at?->addHour()->isPast()) {
            $user->update(['pending_email' => null, 'email_change_token' => null, 'email_change_sent_at' => null]);
            return redirect()->route('hotel.login')->withErrors(['email' => __('panel.email_change_expired')]);
        }
        if (! Hash::check($token, $user->email_change_token)) {
            return redirect()->route('hotel.login')->withErrors(['email' => __('panel.email_change_invalid')]);
        }

        $user->update([
            'email' => $user->pending_email,
            'pending_email' => null,
            'email_change_token' => null,
            'email_change_sent_at' => null,
        ]);

        AuditService::log('user.email.changed', $user->hotel_id);

        return redirect()->route('hotel.login')->with('flash_success', __('panel.email_change_done'));
    }
}
