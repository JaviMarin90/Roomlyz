<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('panel.reset_page_title') }}</title>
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
        <h1 style="margin:0 0 8px;font-size:1.4rem">{{ __('panel.reset_heading') }}</h1>
        <p style="margin:0 0 24px;color:#767676;font-size:0.92rem">{{ __('panel.reset_min_chars') }}</p>

        <form method="POST" action="{{ route('hotel.password.update.token') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="field">
                <label for="email">{{ __('panel.reset_email_label') }}</label>
                <input id="email" name="email" type="email" required value="{{ $email }}" readonly>
            </div>
            <div class="field">
                <label for="password">{{ __('panel.reset_new_password_label') }}</label>
                <input id="password" name="password" type="password" required minlength="10" autofocus autocomplete="new-password">
                @error('password')<span class="field__error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="password_confirmation">{{ __('panel.reset_confirm_password_label') }}</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="10" autocomplete="new-password">
            </div>
            @error('email')<div class="flash flash--error">{{ $message }}</div>@enderror
            <button type="submit" class="btn btn--primary" style="width:100%;margin-top:1rem">{{ __('panel.reset_submit') }}</button>
        </form>
    </div>
</div>
</body>
</html>
