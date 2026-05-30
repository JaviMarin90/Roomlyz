<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailTestController extends Controller
{
    /**
     * Pantalla de diagnostico de email: muestra la config SMTP actual
     * (sin exponer la contrasena) + un formulario para enviar un email
     * de prueba a la direccion que el admin indique.
     */
    public function show()
    {
        return view('admin.settings.email', [
            'config' => $this->configSnapshot(),
            'issues' => $this->detectIssues(),
        ]);
    }

    /**
     * Envia un Mail::raw a la direccion indicada. Si el SMTP falla,
     * capturamos la excepcion REAL y la mostramos al admin para que vea
     * el motivo exacto (TLS, auth, host, etc.).
     */
    public function test(Request $request)
    {
        $data = $request->validate([
            'to' => ['required', 'email:rfc', 'max:191'],
        ]);

        $to = strtolower(trim($data['to']));
        $body = $this->buildTestBody();

        try {
            Mail::raw($body, function ($m) use ($to) {
                $m->to($to)->subject('✓ Roomlyz · Email de prueba SMTP');
            });

            AuditService::log(
                accion: 'mail.test.sent',
                datosNuevos: ['to' => $to],
            );

            return back()->with('flash_success',
                '✓ Email enviado a '.$to.'. Comprueba la bandeja (y la carpeta de spam). '
                .'Si no llega en 1-2 min, revisa la dashboard de Brevo (Logs / Real Time) para ver el estado.'
            );
        } catch (\Throwable $e) {
            // El admin necesita ver el mensaje REAL del fallo SMTP.
            return back()
                ->withErrors(['mail_test' => $this->humanizeError($e)])
                ->withInput();
        }
    }

    /**
     * Snapshot legible de la config SMTP actual. La contrasena la enmascaramos:
     * solo se ve "configurada" / "vacia".
     */
    private function configSnapshot(): array
    {
        $mailer = config('mail.default', 'smtp');
        $smtp = config('mail.mailers.'.$mailer, []);

        $user = $smtp['username'] ?? null;
        $maskedUser = $user
            ? mb_substr($user, 0, 4).str_repeat('•', max(0, mb_strlen($user) - 6)).mb_substr($user, -2)
            : null;

        $hasPassword = ! empty($smtp['password']);

        return [
            'mailer'      => $mailer,
            'host'        => $smtp['host'] ?? null,
            'port'        => $smtp['port'] ?? null,
            'scheme'      => $smtp['scheme'] ?? null,
            'username'    => $user,
            'username_masked' => $maskedUser,
            'has_password' => $hasPassword,
            'timeout'     => $smtp['timeout'] ?? null,
            'from_address' => config('mail.from.address'),
            'from_name'   => config('mail.from.name'),
            'support_email' => env('ROOMLYZ_SUPPORT_EMAIL'),
        ];
    }

    /**
     * Detecta los fallos mas comunes y los devuelve como avisos legibles.
     */
    private function detectIssues(): array
    {
        $cfg = $this->configSnapshot();
        $issues = [];

        if (empty($cfg['host'])) {
            $issues[] = 'No hay MAIL_HOST configurado en el .env. Sin host SMTP no se puede enviar nada.';
        }
        if (empty($cfg['port'])) {
            $issues[] = 'No hay MAIL_PORT configurado (deberia ser 587 con TLS para Brevo).';
        }
        if (empty($cfg['username'])) {
            $issues[] = 'No hay MAIL_USERNAME (el login SMTP de Brevo, no la API key).';
        }
        if (! $cfg['has_password']) {
            $issues[] = 'No hay MAIL_PASSWORD (la SMTP key de Brevo).';
        }
        if (empty($cfg['from_address'])) {
            $issues[] = 'No hay MAIL_FROM_ADDRESS. Brevo rechaza emails sin remitente.';
        } elseif (str_contains((string) $cfg['from_address'], '@example')) {
            $issues[] = 'MAIL_FROM_ADDRESS sigue apuntando a un email de ejemplo (@example.com). Cambialo a noreply@roomlyz.com o similar.';
        }

        // Validacion general del scheme (Laravel 11 / Symfony Mailer).
        // Schemes validos: "smtp" (STARTTLS automatico en 587) o "smtps" (SSL directo en 465).
        // El valor antiguo "tls" YA NO funciona en Laravel 11.
        $scheme = strtolower((string) ($cfg['scheme'] ?? ''));
        if ($scheme === 'tls' || $scheme === 'ssl') {
            $issues[] = 'MAIL_SCHEME="'.$cfg['scheme'].'" ya no es válido en Laravel 11. Cambia a "smtp" (recomendado, con port 587 hace STARTTLS automáticamente) o "smtps" (SSL directo en port 465). O quita la variable entera del .env si MAIL_PORT=587.';
        } elseif ($scheme !== '' && ! in_array($scheme, ['smtp', 'smtps'], true)) {
            $issues[] = 'MAIL_SCHEME="'.$cfg['scheme'].'" no es un valor reconocido. Usa "smtp", "smtps" o quita la variable del .env.';
        }

        // Si el host es Brevo, sugerencia especifica de puerto.
        if (! empty($cfg['host']) && str_contains((string) $cfg['host'], 'brevo')) {
            if ((int) $cfg['port'] !== 587 && (int) $cfg['port'] !== 465) {
                $issues[] = 'Para Brevo el puerto debe ser 587 (con MAIL_SCHEME=smtp para STARTTLS) o 465 (con MAIL_SCHEME=smtps para SSL). Tienes '.$cfg['port'].'.';
            }
        }

        return $issues;
    }

    private function buildTestBody(): string
    {
        return implode("\n", [
            'Email de prueba enviado desde el panel admin de Roomlyz.',
            '',
            'Si lees esto, tu SMTP esta conectando correctamente y los emails',
            'transaccionales (factura, ticket, password reset, etc.) llegaran',
            'sin problemas.',
            '',
            'Configuracion detectada:',
            '  Driver:       '.config('mail.default'),
            '  Host:         '.config('mail.mailers.smtp.host').':'.config('mail.mailers.smtp.port'),
            '  Scheme:       '.(config('mail.mailers.smtp.scheme') ?: '(default)'),
            '  Remitente:    '.config('mail.from.address').' ('.config('mail.from.name').')',
            '  Generado:     '.now()->toAtomString(),
            '',
            '— Roomlyz',
        ]);
    }

    /**
     * Convierte el mensaje crudo de la excepcion en algo accionable.
     */
    private function humanizeError(\Throwable $e): string
    {
        $msg = $e->getMessage();
        $low = strtolower($msg);

        if (str_contains($low, 'authentication failed') || str_contains($low, '535')) {
            return 'Autenticación SMTP rechazada por el servidor. Revisa MAIL_USERNAME y MAIL_PASSWORD (la SMTP key de Brevo, NO la API key). Mensaje completo: '.$msg;
        }
        if (str_contains($low, 'connection refused') || str_contains($low, 'could not connect') || str_contains($low, 'connection timed out')) {
            return 'No se pudo conectar al servidor SMTP. Comprueba MAIL_HOST y MAIL_PORT (Brevo = smtp-relay.brevo.com:587). Mensaje completo: '.$msg;
        }
        if (str_contains($low, 'scheme is not supported') || (str_contains($low, 'scheme') && str_contains($low, 'smtp'))) {
            return 'MAIL_SCHEME tiene un valor inválido para Laravel 11. Cambia el .env a MAIL_SCHEME=smtp (puerto 587 con STARTTLS, recomendado para Brevo) o MAIL_SCHEME=smtps (puerto 465 SSL). El valor antiguo "tls" YA NO funciona. Mensaje completo: '.$msg;
        }
        if (str_contains($low, 'tls') || str_contains($low, 'ssl') || str_contains($low, 'certificate')) {
            return 'Fallo de TLS/SSL al negociar con el servidor SMTP. Pon MAIL_SCHEME=smtp (port 587) o MAIL_SCHEME=smtps (port 465). Mensaje completo: '.$msg;
        }
        if (str_contains($low, 'must be from address') || str_contains($low, 'sender not allowed') || str_contains($low, '550')) {
            return 'El servidor SMTP rechaza el remitente. Verifica que noreply@roomlyz.com esta dado de alta y autenticado en Brevo (DKIM/SPF). Mensaje completo: '.$msg;
        }
        return 'Error SMTP: '.$msg;
    }
}
