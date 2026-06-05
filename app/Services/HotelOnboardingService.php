<?php

namespace App\Services;

use App\Models\Hotel;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Onboarding del hotel cuando se crea desde admin (manual o por importador).
 *
 * - Genera usuario propietario con username = dominio
 * - Genera contraseña aleatoria
 * - Envía email a la dirección de contacto con las credenciales
 *
 * Si el email no se puede enviar (Brevo no configurado, error), las
 * credenciales quedan visibles en el panel admin del hotel para
 * que Javier las copie y envíe manualmente.
 */
class HotelOnboardingService
{
    public function __construct(private BrevoService $mailer)
    {
    }

    /**
     * Crea el usuario propietario del hotel y (opcionalmente) envía email con
     * credenciales. La contraseña se guarda además cifrada en initial_password
     * para poder mostrarla en marketing con [PASSWORD].
     *
     * @param  bool  $sendEmail  Enviar email de credenciales (false en outreach frío).
     * @return array{user: User, plain_password: string, email_sent: bool}
     */
    /**
     * Garantiza que el hotel tenga propietario con credenciales mostrables en
     * marketing ([USER]/[PASSWORD]):
     *  - Si no hay propietario, lo crea (sin email).
     *  - Si lo hay pero le falta la copia cifrada de la contraseña Y nunca ha
     *    accedido al panel (outreach frío), le regenera una nueva. No se toca si
     *    el cliente ya entró: le romperíamos el acceso.
     */
    public function ensureCredentials(Hotel $hotel): User
    {
        $owner = User::where('hotel_id', $hotel->id)->where('rol', 'hotel_owner')->first();

        if (! $owner) {
            return $this->createOwner($hotel, sendEmail: false)['user'];
        }

        if (empty($owner->initial_password) && empty($owner->ultimo_login)) {
            $pwd = $this->generatePassword();
            $owner->update(['password' => $pwd, 'initial_password' => $pwd]);
        }

        return $owner;
    }

    public function createOwner(Hotel $hotel, bool $sendEmail = true): array
    {
        $email = (string) ($hotel->email_contacto ?? $hotel->contact_email ?? '');
        $domainBased = $hotel->dominio_custom ?: $hotel->dominio_demo ?: $hotel->slug;

        // Si ya existe usuario para este hotel, no creamos otro
        $existing = User::where('hotel_id', $hotel->id)->where('rol', 'hotel_owner')->first();
        if ($existing) {
            return ['user' => $existing, 'plain_password' => '', 'email_sent' => false];
        }

        $plainPassword = $this->generatePassword();

        // El propietario hará login con el dominio del hotel (ej. villadalias.com)
        $username = strtolower(trim($domainBased));

        $user = User::create([
            'hotel_id' => $hotel->id,
            'nombre' => $hotel->nombre,
            'username' => $username,
            'email' => $email ?: 'owner@'.$domainBased,
            'password' => $plainPassword, // se hashea automáticamente por el cast 'hashed'
            'initial_password' => $plainPassword, // cifrada (cast 'encrypted') para [PASSWORD]
            'rol' => 'hotel_owner',
            'idioma_panel' => $hotel->idioma_default ?? 'es',
            'activo' => true,
        ]);

        // Email con credenciales (solo si se pide: en outreach frío no se envía)
        $emailSent = false;
        if ($sendEmail && $email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailSent = $this->sendCredentialsEmail($hotel, $email, $username, $plainPassword);
        }

        Log::info('Hotel owner creado', [
            'hotel_id' => $hotel->id,
            'user_id' => $user->id,
            'email_sent' => $emailSent,
        ]);

        return [
            'user' => $user,
            'plain_password' => $plainPassword,
            'email_sent' => $emailSent,
        ];
    }

    private function generatePassword(int $length = 14): string
    {
        // Sin caracteres ambiguos (0, O, l, I) para que el usuario lo escriba fácil
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
        $pwd = '';
        for ($i = 0; $i < $length; $i++) {
            $pwd .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
        return $pwd;
    }

    private function sendCredentialsEmail(Hotel $hotel, string $email, string $username, string $password): bool
    {
        $base = (string) config('roomlyz.base_domain', 'roomlyz.com');
        $panelUrl = 'https://panel.'.$base.'/login';

        $subject = '✨ Tu acceso a Roomlyz · '.$hotel->nombre;

        $html = view('emails.owner-credentials', [
            'hotelName' => $hotel->nombre,
            'panelUrl' => $panelUrl,
            'username' => $username,
            'password' => $password,
            'siteUrl' => 'https://'.($hotel->dominio_custom ?: $hotel->dominio_demo),
        ])->render();

        return $this->mailer->send(
            ['email' => $email, 'name' => $hotel->nombre],
            $subject,
            $html,
        );
    }
}
