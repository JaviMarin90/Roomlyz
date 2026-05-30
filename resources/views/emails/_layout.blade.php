{{-- Layout base reutilizable para TODOS los emails transaccionales de Roomlyz.
     Hijas: @extends('emails._layout') + @section('heading') + @section('content').

     Variables opcionales:
       $title       → <title> del HTML
       $preheader   → texto oculto de pre-cabecera (lo que el cliente lee en la lista del inbox)
       $locale      → idioma del destinatario (es, en, it, fr, de, nl, pt)
       $showFooterUnsubscribe (bool) → si true, muestra "no quieres recibir más emails como este"
                                        (solo para emails NO transaccionales — los de factura/ticket no)

     Responsive · Dark mode amigable · Fuente system · Sin tracking pixel.
--}}
@php
    $loc = $locale ?? app()->getLocale() ?? 'es';
    $baseDomain = config('roomlyz.base_domain', 'roomlyz.com');
    $issuer = [
        'name' => config('roomlyz.tax.company_name', 'Roomlyz'),
        'address' => config('roomlyz.tax.company_address', ''),
        'country' => config('roomlyz.tax.company_country', 'ES'),
        'vat' => config('roomlyz.tax.company_vat', ''),
    ];
    // URLs legales por idioma — usan www.roomlyz.com.
    $legalBase = 'https://www.'.$baseDomain;
    $supportEmail = 'support@'.$baseDomain;
    $unsub = $showFooterUnsubscribe ?? false;

    // Logo del email: si existe public/img/logo-white.png lo usamos sobre
    // header navy (estilo SaaS clásico). Si no, usamos el logo normal sobre
    // header BLANCO con borde inferior sutil para que se vea bien.
    $hasWhiteLogo = file_exists(public_path('img/logo-white.png'));
    $emailLogoSrc = $hasWhiteLogo ? asset('img/logo-white.png') : asset('img/logo.png');
    $emailHeaderBg = $hasWhiteLogo ? '#0e3a5f' : '#ffffff';
    $emailHeaderExtra = $hasWhiteLogo ? '' : 'border-bottom:1px solid #e6e9ef;';
@endphp
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="{{ $loc }}" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="format-detection" content="telephone=no, address=no, email=no">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <title>{{ $title ?? 'Roomlyz' }}</title>

    <style>
        /* Fuente system-safe (no carga remota, no spam-flag) */
        body, table, td, p, a, span, strong, div {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif !important;
        }
        /* Responsive: en móvil reducimos padding del card y tamaño base */
        @media only screen and (max-width: 620px) {
            .rmlz-card { width: 100% !important; border-radius: 0 !important; }
            .rmlz-pad  { padding-left: 22px !important; padding-right: 22px !important; }
            .rmlz-h    { font-size: 19px !important; line-height: 1.3 !important; }
            .rmlz-body { font-size: 15px !important; }
            .rmlz-foot { padding-left: 22px !important; padding-right: 22px !important; font-size: 11px !important; }
        }
        /* Dark mode amigable */
        @media (prefers-color-scheme: dark) {
            .rmlz-body-bg   { background: #0e1620 !important; }
            .rmlz-card      { background: #1a2330 !important; }
            .rmlz-h         { color: #e2e8ef !important; }
            .rmlz-body, .rmlz-body p, .rmlz-body span, .rmlz-body td { color: #cbd2dc !important; }
            .rmlz-foot      { background: #15202e !important; color: #8b95a3 !important; }
            .rmlz-foot a    { color: #cbd2dc !important; }
            .rmlz-box       { background: #15202e !important; }
        }
        /* Botón hover (clientes que lo permiten) */
        .rmlz-btn:hover { filter: brightness(1.08); }
    </style>
</head>
<body class="rmlz-body-bg" style="margin:0;padding:0;background:#f5f6f8;color:#1a2330;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale">

{{-- Preheader oculto (lo que se ve en la vista previa del inbox antes de abrir) --}}
@if(! empty($preheader))
    <div style="display:none;font-size:1px;line-height:1px;max-height:0;max-width:0;opacity:0;overflow:hidden;mso-hide:all;color:transparent">
        {{ $preheader }}&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;
    </div>
@endif

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="rmlz-body-bg" style="background:#f5f6f8;padding:28px 0">
    <tr>
        <td align="center">
            <table role="presentation" class="rmlz-card" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:100%;background:#ffffff;border-radius:12px;overflow:hidden">

                {{-- Cabecera con logo: navy si hay logo blanco, blanco si no --}}
                <tr>
                    <td style="background:{{ $emailHeaderBg }};padding:22px 28px;{{ $emailHeaderExtra }}" align="center">
                        <a href="https://www.{{ $baseDomain }}" style="text-decoration:none;border:0">
                            <img src="{{ $emailLogoSrc }}" alt="Roomlyz" height="38" style="display:block;border:0;height:38px;max-width:180px;outline:none;text-decoration:none">
                        </a>
                    </td>
                </tr>

                {{-- Heading --}}
                @hasSection('heading')
                    <tr>
                        <td class="rmlz-pad rmlz-h" style="padding:30px 32px 6px;font-size:20px;font-weight:700;color:#0e3a5f;line-height:1.25">
                            @yield('heading')
                        </td>
                    </tr>
                @endif

                {{-- Cuerpo --}}
                <tr>
                    <td class="rmlz-pad rmlz-body" style="padding:14px 32px 28px;font-size:15px;line-height:1.6;color:#1a2330">
                        @yield('content')
                    </td>
                </tr>

                {{-- Pie legal --}}
                <tr>
                    <td class="rmlz-foot rmlz-pad" style="background:#f1f3f6;padding:22px 32px;font-size:12px;color:#6b7785;line-height:1.55" align="center">
                        <div style="margin-bottom:8px">
                            <strong style="color:#0e3a5f">{{ $issuer['name'] ?: 'Roomlyz' }}</strong>
                            @if($issuer['address'])· {{ $issuer['address'] }}@endif
                            @if($issuer['vat'])· {{ trans('emails.vat_label', [], $loc) ?: 'NIF/VAT' }} {{ $issuer['vat'] }}@endif
                        </div>
                        <div style="margin-bottom:6px">
                            <a href="{{ $legalBase }}" style="color:#6b7785;text-decoration:underline">www.{{ $baseDomain }}</a>
                            ·
                            <a href="mailto:{{ $supportEmail }}" style="color:#6b7785;text-decoration:underline">{{ $supportEmail }}</a>
                        </div>
                        <div style="margin-bottom:6px">
                            <a href="{{ $legalBase }}/{{ trans('emails.privacy_slug', [], $loc) ?: 'privacy' }}" style="color:#6b7785;text-decoration:underline">{{ trans('emails.privacy', [], $loc) ?: 'Privacy' }}</a>
                            ·
                            <a href="{{ $legalBase }}/{{ trans('emails.terms_slug', [], $loc) ?: 'terms' }}" style="color:#6b7785;text-decoration:underline">{{ trans('emails.terms', [], $loc) ?: 'Terms' }}</a>
                            ·
                            <a href="{{ $legalBase }}/{{ trans('emails.cookies_slug', [], $loc) ?: 'cookies' }}" style="color:#6b7785;text-decoration:underline">{{ trans('emails.cookies', [], $loc) ?: 'Cookies' }}</a>
                        </div>
                        <div style="color:#9aa3b0;font-size:11px;margin-top:8px">
                            {{ trans('emails.footer_automatic', [], $loc) ?: 'This is an automated email, please do not reply.' }}
                        </div>
                        @if($unsub)
                            <div style="color:#9aa3b0;font-size:11px;margin-top:6px">
                                {{ trans('emails.footer_unsub_pre', [], $loc) ?: 'Do not want these emails?' }}
                                <a href="{{ $legalBase }}/{{ trans('emails.privacy_slug', [], $loc) ?: 'privacy' }}#opt-out" style="color:#6b7785;text-decoration:underline">{{ trans('emails.footer_unsub_link', [], $loc) ?: 'Manage preferences' }}</a>
                            </div>
                        @endif
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
