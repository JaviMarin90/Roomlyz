<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Acceso a Roomlyz</title>
</head>
<body style="margin:0;padding:0;background:#f7f4ef;font-family:'Helvetica Neue',Arial,sans-serif;color:#111;">
    <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background:#f7f4ef;padding:40px 20px;">
        <tr>
            <td align="center">
                <table cellpadding="0" cellspacing="0" border="0" width="560" style="max-width:560px;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                    {{-- Header --}}
                    <tr>
                        <td style="background:#0071c2;color:#fff;padding:32px 36px;">
                            <h1 style="margin:0;font-size:22px;font-weight:800;letter-spacing:-0.01em;">Bienvenido a Roomlyz</h1>
                            <p style="margin:8px 0 0;font-size:14px;opacity:0.92;">Tu web ya está lista para que la personalices.</p>
                        </td>
                    </tr>
                    {{-- Body --}}
                    <tr>
                        <td style="padding:36px;">
                            <p style="margin:0 0 20px;font-size:16px;line-height:1.6;">Hola,</p>

                            <p style="margin:0 0 20px;font-size:16px;line-height:1.6;">
                                Hemos creado la web profesional para <strong>{{ $hotelName }}</strong> y ya está publicada en:
                            </p>

                            <p style="margin:0 0 28px;">
                                <a href="{{ $siteUrl }}" style="color:#0071c2;font-weight:700;font-size:16px;text-decoration:none;">{{ $siteUrl }}</a>
                            </p>

                            <p style="margin:0 0 16px;font-size:16px;line-height:1.6;">
                                Para personalizar fotos, textos y datos, accede a tu panel privado con estas credenciales:
                            </p>

                            <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background:#f7f4ef;border-radius:8px;padding:24px;margin:0 0 28px;">
                                <tr>
                                    <td style="padding:8px 0;font-size:13px;color:#767676;text-transform:uppercase;letter-spacing:0.08em;font-weight:600;">Panel:</td>
                                </tr>
                                <tr>
                                    <td style="padding:0 0 16px;font-size:15px;">
                                        <a href="{{ $panelUrl }}" style="color:#0071c2;font-weight:700;text-decoration:none;">{{ $panelUrl }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;font-size:13px;color:#767676;text-transform:uppercase;letter-spacing:0.08em;font-weight:600;">Usuario:</td>
                                </tr>
                                <tr>
                                    <td style="padding:0 0 16px;font-size:15px;font-weight:700;">{{ $username }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;font-size:13px;color:#767676;text-transform:uppercase;letter-spacing:0.08em;font-weight:600;">Contraseña temporal:</td>
                                </tr>
                                <tr>
                                    <td style="padding:0;font-size:18px;font-family:'Courier New',monospace;font-weight:700;background:#fff;padding:12px 16px;border-radius:6px;border:1px solid #ebebeb;">{{ $password }}</td>
                                </tr>
                            </table>

                            <p style="margin:0 0 24px;font-size:14px;line-height:1.6;color:#4a4a4a;">
                                Recomendamos que <strong>cambies la contraseña en tu primer inicio de sesión</strong>.
                            </p>

                            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;color:#4a4a4a;">
                                Una vez dentro podrás editar textos, subir fotos, traducir a otros idiomas y revisar las estadísticas de tu web. Los cambios serán revisados antes de publicarse.
                            </p>

                            <p style="margin:0;font-size:15px;line-height:1.6;color:#4a4a4a;">
                                Si tienes cualquier duda, responde a este email y te ayudamos.
                            </p>
                        </td>
                    </tr>
                    {{-- Footer --}}
                    <tr>
                        <td style="background:#111;color:#ccc;padding:20px 36px;font-size:13px;">
                            <p style="margin:0;">Roomlyz · Webs profesionales para hoteles y alojamientos</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
