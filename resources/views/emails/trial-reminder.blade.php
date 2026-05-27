<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('emails.trial_reminder_subject', ['days' => $daysLeft]) }}</title>
</head>
<body style="margin:0;padding:0;background:#faf6ee;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1a2434;line-height:1.55">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background:#faf6ee;padding:40px 16px">
        <tr>
            <td align="center">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="max-width:560px;background:#ffffff;border-radius:14px;padding:36px 32px;box-shadow:0 4px 24px rgba(0,0,0,0.05)">
                    <tr>
                        <td>
                            <p style="font-size:13px;color:#a8693f;letter-spacing:0.08em;text-transform:uppercase;font-weight:700;margin:0 0 0.6rem">Roomlyz</p>
                            <h1 style="font-size:1.55rem;font-weight:700;margin:0 0 1rem;color:#1a2434;letter-spacing:-0.01em">
                                {{ __('emails.trial_reminder_h1', ['days' => $daysLeft]) }}
                            </h1>
                            <p style="font-size:1rem;margin:0 0 1.2rem">{{ __('emails.trial_reminder_lead', ['hotel' => $hotel->nombre]) }}</p>
                            <p style="font-size:1rem;margin:0 0 1.6rem">{{ __('emails.trial_reminder_body') }}</p>

                            <p style="text-align:center;margin:2rem 0">
                                <a href="{{ $panelUrl }}" style="background:#1a2434;color:#ffffff;text-decoration:none;padding:14px 28px;border-radius:10px;font-weight:600;display:inline-block">
                                    {{ __('emails.trial_reminder_cta') }}
                                </a>
                            </p>

                            <p style="font-size:0.9rem;color:#5a6b80;margin:1.5rem 0 0">
                                {{ __('emails.trial_reminder_footnote') }}
                            </p>
                        </td>
                    </tr>
                </table>
                <p style="font-size:0.78rem;color:#8a8576;margin-top:1.2rem;text-align:center">
                    Roomlyz · <a href="https://roomlyz.com" style="color:#8a8576;text-decoration:underline">roomlyz.com</a>
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
