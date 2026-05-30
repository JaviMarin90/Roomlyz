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

        // Si el host es Brevo, validar el puerto/scheme habitual.
        if (! empty($cfg['host']) && str_contains((string) $cfg['host'], 'brevo')) {
            if ((int) $cfg['port'] !== 587) {
                $issues[] = 'Para Brevo el puerto recomendado es 587 (TLS). Tienes '.$cfg['port'].'.';
            }
            if (! in_array(strtolower((string) ($cfg['scheme'] ?? '')), ['tls', '', null], true)) {
                $issues[] = 'Para Brevo el scheme recomendado es "tls". Tienes "'.$cfg['scheme'].'".';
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
        if (str_contains($low, 'tls') || str_contains($low, 'ssl') || str_contains($low, 'certificate')) {
            return 'Fallo de TLS/SSL al negociar con el servidor SMTP. Suele bastar con poner MAIL_SCHEME=tls. Mensaje completo: '.$msg;
        }
        if (str_contains($low, 'must be from address') || str_contains($low, 'sender not allowed') || str_contains($low, '550')) {
            return 'El servidor SMTP rechaza el remitente. Verifica que noreply@roomlyz.com esta dado de alta y autenticado en Brevo (DKIM/SPF). Mensaje completo: '.$msg;
        }
        return 'Error SMTP: '.$msg;
    }
}
