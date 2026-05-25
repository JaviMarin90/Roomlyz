<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Wrapper minimal de Brevo (Sendinblue) Transactional Email API.
 *
 * Configuración en .env:
 *   BREVO_API_KEY=xkeysib-xxxxxxxxxxxxxx
 *   BREVO_SENDER_EMAIL=noreply@roomlyz.com
 *   BREVO_SENDER_NAME=Roomlyz
 *
 * 300 emails/día gratis. Más que suficiente para SaaS B2B europeo.
 */
class BrevoService
{
    private string $apiKey;
    private string $senderEmail;
    private string $senderName;
    private string $endpoint = 'https://api.brevo.com/v3/smtp/email';

    public function __construct()
    {
        $this->apiKey = (string) config('services.brevo.key', env('BREVO_API_KEY', ''));
        $this->senderEmail = (string) config('services.brevo.sender_email', env('BREVO_SENDER_EMAIL', 'noreply@roomlyz.com'));
        $this->senderName = (string) config('services.brevo.sender_name', env('BREVO_SENDER_NAME', 'Roomlyz'));
    }

    public function isConfigured(): bool
    {
        return $this->apiKey !== '';
    }

    /**
     * Envía un email transaccional.
     *
     * @param string|array $to     Email destino. Puede ser string o ['email' => ..., 'name' => ...]
     * @param string       $subject
     * @param string       $htmlBody HTML completo del mensaje
     * @param string|null  $textBody Versión texto plano (opcional)
     * @return bool true si se envió
     */
    public function send($to, string $subject, string $htmlBody, ?string $textBody = null): bool
    {
        if (! $this->isConfigured()) {
            Log::warning('Brevo no configurado; email NO enviado', ['to' => $to, 'subject' => $subject]);
            return false;
        }

        $toArray = is_string($to) ? [['email' => $to]] : (isset($to[0]) ? $to : [$to]);

        try {
            $response = Http::withHeaders([
                'api-key' => $this->apiKey,
                'accept' => 'application/json',
                'content-type' => 'application/json',
            ])
                ->timeout(15)
                ->post($this->endpoint, [
                    'sender' => [
                        'email' => $this->senderEmail,
                        'name' => $this->senderName,
                    ],
                    'to' => $toArray,
                    'subject' => $subject,
                    'htmlContent' => $htmlBody,
                    'textContent' => $textBody ?: strip_tags($htmlBody),
                ]);

            if (! $response->successful()) {
                Log::warning('Brevo email failed', ['status' => $response->status(), 'body' => $response->body()]);
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('Brevo email exception', ['err' => $e->getMessage()]);
            return false;
        }
    }
}
