{{-- Layout base reutilizable para todos los emails de Roomlyz.
     Las plantillas hijas usan @extends('emails._layout') + @section('heading') + @section('content'). --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Roomlyz' }}</title>
</head>
<body style="margin:0;padding:0;background:#f5f6f8;font-family:Arial,Helvetica,sans-serif;color:#1a2330">
<table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="background:#f5f6f8;padding:28px 0">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" border="0" role="presentation" style="width:600px;max-width:100%;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 16px rgba(14,58,95,0.08)">
                {{-- Cabecera con logo --}}
                <tr>
                    <td style="background:#0e3a5f;padding:22px 28px" align="center">
                        <img src="{{ asset('img/logo.png') }}" alt="Roomlyz" height="34" style="display:block;border:0;height:34px;max-width:170px">
                    </td>
                </tr>

                {{-- Titulo (heading) --}}
                @hasSection('heading')
                    <tr>
                        <td style="padding:30px 32px 6px;font-size:20px;font-weight:700;color:#0e3a5f;line-height:1.25">
                            @yield('heading')
                        </td>
                    </tr>
                @endif

                {{-- Cuerpo --}}
                <tr>
                    <td style="padding:14px 32px 28px;font-size:15px;line-height:1.6;color:#1a2330">
                        @yield('content')
                    </td>
                </tr>

                {{-- Pie --}}
                <tr>
                    <td style="background:#f1f3f6;padding:18px 32px;font-size:12px;color:#6b7785" align="center">
                        Roomlyz · <a href="https://www.{{ config('roomlyz.base_domain', 'roomlyz.com') }}" style="color:#6b7785;text-decoration:underline">www.{{ config('roomlyz.base_domain', 'roomlyz.com') }}</a><br>
                        Este email es automático, por favor no respondas a esta dirección.
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
