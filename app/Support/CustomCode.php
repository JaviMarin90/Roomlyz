<?php

namespace App\Support;

/**
 * Prepara el código personalizado (head/body) que el admin inyecta en la web de
 * un hotel. Añade el nonce de la CSP a las etiquetas <script> que no lo lleven,
 * para que no las bloquee la política de seguridad. Es código de confianza
 * (solo lo edita el superadmin), así que se inyecta tal cual salvo ese ajuste.
 */
class CustomCode
{
    public static function prepare(?string $html): string
    {
        $html = (string) $html;
        if (trim($html) === '') {
            return '';
        }

        $nonce = app()->bound('csp_nonce') ? (string) app('csp_nonce') : '';
        if ($nonce === '') {
            return $html;
        }

        // Añade nonce="..." a cada <script ...> que aún no tenga atributo nonce.
        return preg_replace_callback(
            '/<script\b(?![^>]*\bnonce=)([^>]*)>/i',
            fn ($m) => '<script nonce="'.$nonce.'"'.$m[1].'>',
            $html
        );
    }
}
