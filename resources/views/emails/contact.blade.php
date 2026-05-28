@php
    $T = [
        'es' => ['intro' => 'Nuevo mensaje desde el formulario de contacto de', 'name' => 'Nombre', 'email' => 'Email', 'subject' => 'Asunto', 'message' => 'Mensaje', 'reply' => 'Responde directamente a este correo para contestar a'],
        'en' => ['intro' => 'New message from the contact form of', 'name' => 'Name', 'email' => 'Email', 'subject' => 'Subject', 'message' => 'Message', 'reply' => 'Reply directly to this email to respond to'],
        'it' => ['intro' => 'Nuovo messaggio dal modulo di contatto di', 'name' => 'Nome', 'email' => 'Email', 'subject' => 'Oggetto', 'message' => 'Messaggio', 'reply' => 'Rispondi direttamente a questa email per contattare'],
        'fr' => ['intro' => 'Nouveau message depuis le formulaire de contact de', 'name' => 'Nom', 'email' => 'Email', 'subject' => 'Objet', 'message' => 'Message', 'reply' => 'Répondez directement à cet email pour contacter'],
        'de' => ['intro' => 'Neue Nachricht über das Kontaktformular von', 'name' => 'Name', 'email' => 'E-Mail', 'subject' => 'Betreff', 'message' => 'Nachricht', 'reply' => 'Antworten Sie direkt auf diese E-Mail, um zu erreichen'],
        'nl' => ['intro' => 'Nieuw bericht via het contactformulier van', 'name' => 'Naam', 'email' => 'E-mail', 'subject' => 'Onderwerp', 'message' => 'Bericht', 'reply' => 'Beantwoord deze e-mail rechtstreeks om te reageren naar'],
        'pt' => ['intro' => 'Nova mensagem do formulário de contacto de', 'name' => 'Nome', 'email' => 'Email', 'subject' => 'Assunto', 'message' => 'Mensagem', 'reply' => 'Responde diretamente a este email para contactar'],
    ];
    $L = $T[$locale] ?? $T['es'];
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"></head>
<body style="margin:0; padding:0; background:#f4f3ef; font-family:Arial, Helvetica, sans-serif; color:#20232a;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f3ef; padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e6e3da;">
                    <tr>
                        <td style="background:#1f2d4d; padding:18px 24px; color:#ffffff; font-size:16px; font-weight:bold;">
                            {{ $L['intro'] }} {{ $hotelName }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px;">
                            <p style="margin:0 0 6px; font-size:12px; text-transform:uppercase; letter-spacing:.5px; color:#8a8d82;">{{ $L['name'] }}</p>
                            <p style="margin:0 0 18px; font-size:15px;">{{ $visitorName }}</p>

                            <p style="margin:0 0 6px; font-size:12px; text-transform:uppercase; letter-spacing:.5px; color:#8a8d82;">{{ $L['email'] }}</p>
                            <p style="margin:0 0 18px; font-size:15px;"><a href="mailto:{{ $visitorEmail }}" style="color:#34507e;">{{ $visitorEmail }}</a></p>

                            <p style="margin:0 0 6px; font-size:12px; text-transform:uppercase; letter-spacing:.5px; color:#8a8d82;">{{ $L['subject'] }}</p>
                            <p style="margin:0 0 18px; font-size:15px;">{{ $subjectText }}</p>

                            <p style="margin:0 0 6px; font-size:12px; text-transform:uppercase; letter-spacing:.5px; color:#8a8d82;">{{ $L['message'] }}</p>
                            <div style="margin:0; font-size:15px; line-height:1.6; white-space:pre-wrap; background:#f7f6f2; border:1px solid #ece9e1; border-radius:8px; padding:14px;">{{ $messageBody }}</div>

                            <p style="margin:22px 0 0; font-size:13px; color:#8a8d82;">{{ $L['reply'] }} <strong>{{ $visitorName }}</strong>.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:14px 24px; background:#faf9f6; border-top:1px solid #ece9e1; font-size:12px; color:#a7a99f;">
                            Roomlyz
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
