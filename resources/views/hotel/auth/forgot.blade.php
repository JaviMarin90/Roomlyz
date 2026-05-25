<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña · Roomlyz</title>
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
        <h1 style="margin:0 0 8px;font-size:1.4rem">Recuperar contraseña</h1>
        <p style="margin:0 0 24px;color:#767676;font-size:0.92rem">Introduce el email con el que creamos tu cuenta. Te enviaremos un enlace para restablecerla.</p>

        @if(session('flash_success'))
            <div class="flash flash--success">{{ session('flash_success') }}</div>
        @endif

        <form method="POST" action="{{ route('hotel.password.send-link') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" required autofocus autocomplete="email"
                       value="{{ old('email') }}">
                @error('email')<span class="field__error">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="btn btn--primary" style="width:100%;margin-top:1rem">Enviar enlace</button>
        </form>

        <p style="margin-top:1.5rem;text-align:center;font-size:0.9rem">
            <a href="{{ route('hotel.login') }}" style="color:#0071c2">← Volver al inicio de sesión</a>
        </p>
    </div>
</div>
</body>
</html>
