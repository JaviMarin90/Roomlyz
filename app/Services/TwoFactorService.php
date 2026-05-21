<?php

namespace App\Services;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorService
{
    private Google2FA $g2fa;

    public function __construct()
    {
        $this->g2fa = new Google2FA();
        $this->g2fa->setWindow((int) config('security.two_factor.window', 1));
    }

    public function generateSecret(): string
    {
        return $this->g2fa->generateSecretKey(32);
    }

    public function verify(string $secret, string $code): bool
    {
        if (! $secret || ! preg_match('/^\d{6}$/', $code)) {
            return false;
        }

        return (bool) $this->g2fa->verifyKey($secret, $code);
    }

    /**
     * Devuelve un SVG inline con el QR para añadir la cuenta a la app autenticadora.
     */
    public function qrSvg(string $email, string $secret, int $size = 220): string
    {
        $issuer = config('security.two_factor.issuer', 'Roomlyz');
        $otpauth = $this->g2fa->getQRCodeUrl($issuer, $email, $secret);

        $renderer = new ImageRenderer(
            new RendererStyle($size, 1),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);

        return $writer->writeString($otpauth);
    }
}
