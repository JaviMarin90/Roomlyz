@extends('hotel.layouts.auth', [
    'title' => 'Acceso · Panel del hotel',
])

@section('content')
    <span class="eyebrow">Tu panel</span>
    <h1 class="auth__h1">Accede al panel</h1>
    <p class="auth__sub">Edita los textos y las fotos de tu web cuando quieras.</p>

    @if($errors->any())
        <div class="auth__error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('hotel.login.attempt') }}" class="auth__form" autocomplete="off">
        @csrf
        <div class="auth__field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" required autofocus
                   value="{{ old('email') }}" autocomplete="username">
        </div>
        <div class="auth__field">
            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
        </div>
        <button type="submit" class="auth__submit">Entrar</button>
        <p style="margin-top:1.2rem;text-align:center;font-size:0.9rem">
            <a href="{{ route('hotel.password.forgot') }}" style="color:#0071c2">¿Olvidaste tu contraseña?</a>
        </p>
    </form>
@endsection
