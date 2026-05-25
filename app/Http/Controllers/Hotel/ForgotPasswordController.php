<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BrevoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Reset de contraseña para usuarios del panel cliente (hotel_owner).
 *
 * Usa la tabla password_reset_tokens nativa de Laravel.
 * Email de reset enviado vía Brevo.
 */
class ForgotPasswordController extends Controller
{
    public function __construct(private BrevoService $mailer)
    {
    }

    public function showRequest()
    {
        return view('hotel.auth.forgot');
    }

    public function sendLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        // Rate limit por IP — 5 intentos por hora
        $key = 'forgot:'.sha1($request->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['email' => 'Demasiados intentos. Inténtalo en una hora.']);
        }
        RateLimiter::hit($key, 3600);

        $email = strtolower($request->input('email'));

        // Buscar usuario (silenciosamente — no revelamos si existe o no)
        $user = User::where('email', $email)->where('rol', 'hotel_owner')->where('activo', true)->first();

        if ($user) {
            // Generar token y guardarlo en password_reset_tokens
            $token = Str::random(64);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                ['token' => Hash::make($token), 'created_at' => now()]
            );

            // Enviar email
            $base = config('roomlyz.base_domain', 'roomlyz.com');
            $resetUrl = 'https://panel.'.$base.'/restablecer-contrasena/'.$token.'?email='.urlencode($email);

            $html = '<div style="font-family:sans-serif;max-width:560px;margin:0 auto;background:#fff;padding:32px;border-radius:12px">'
                .'<h2 style="margin:0 0 16px;color:#0071c2">Restablece tu contraseña</h2>'
                .'<p>Hemos recibido una solicitud para restablecer la contraseña de tu cuenta en Roomlyz.</p>'
                .'<p>Pulsa el botón para crear una nueva contraseña. El enlace caduca en 60 minutos.</p>'
                .'<p style="margin:24px 0"><a href="'.$resetUrl.'" style="background:#0071c2;color:#fff;padding:14px 28px;border-radius:6px;text-decoration:none;font-weight:600">Restablecer contraseña</a></p>'
                .'<p style="color:#767676;font-size:13px">Si no fuiste tú, ignora este email — tu contraseña actual sigue siendo válida.</p>'
                .'</div>';

            $this->mailer->send($email, '🔐 Restablece tu contraseña · Roomlyz', $html);
        }

        return back()->with('flash_success', 'Si la cuenta existe, hemos enviado un email con instrucciones para restablecer tu contraseña.');
    }

    public function showReset(Request $request, string $token)
    {
        return view('hotel.auth.reset', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:10', 'max:200', 'confirmed'],
        ]);

        $email = strtolower($data['email']);

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();
        if (! $record) {
            return back()->withErrors(['email' => 'Token inválido o caducado.']);
        }
        if (! Hash::check($data['token'], $record->token)) {
            return back()->withErrors(['email' => 'Token inválido.']);
        }
        // Caduca en 60 min
        if (\Illuminate\Support\Carbon::parse($record->created_at)->addHour()->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return back()->withErrors(['email' => 'El enlace ha caducado. Solicita uno nuevo.']);
        }

        $user = User::where('email', $email)->where('rol', 'hotel_owner')->first();
        if (! $user) {
            return back()->withErrors(['email' => 'Cuenta no encontrada.']);
        }

        $user->update(['password' => $data['password']]); // hashed cast
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return redirect()->route('hotel.login')
            ->with('flash_success', 'Contraseña actualizada. Inicia sesión con la nueva contraseña.');
    }
}
