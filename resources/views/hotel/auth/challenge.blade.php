<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('panel.challenge_page_title') }}</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="auth-wrap">
    <div class="auth-box">
        <h1 style="margin:0 0 8px;font-size:1.4rem">{{ __('admin.tfa_challenge_h1') }}</h1>
        <p style="margin:0 0 24px;color:#767676;font-size:0.92rem">{{ __('admin.tfa_challenge_sub') }}</p>

        <form method="POST" action="{{ route('hotel.2fa.verify') }}">
            @csrf
            <div class="field">
                <label for="code">{{ __('admin.tfa_setup_code') ?? __('panel.challenge_code_label') }}</label>
                <input id="code" name="code" type="text" inputmode="numeric" pattern="\d{6}" maxlength="6" required autofocus
                       style="font-size:1.4rem;letter-spacing:0.4em;text-align:center;font-family:monospace">
                @error('code')<span class="field__error">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="btn btn--primary" style="width:100%;margin-top:1rem">{{ __('admin.tfa_challenge_submit') }}</button>
        </form>
    </div>
</div>
</body>
</html>
