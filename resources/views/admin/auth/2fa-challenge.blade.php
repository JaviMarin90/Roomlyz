@extends('admin.layouts.auth', [
    'title' => __('admin.tfa_challenge_title'),
    'brandTitle' => 'Casi dentro.',
    'brandSub' => 'Por seguridad, te pedimos el código TOTP en cada inicio de sesión.',
])

@section('content')
    <span class="eyebrow">Verificación 2FA</span>
    <h1 class="auth__h1">{{ __('admin.tfa_challenge_h1') }}</h1>
    <p class="auth__sub">{{ __('admin.tfa_challenge_sub') }}</p>

    @if($errors->any())
        <div class="auth__error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.2fa.verify') }}" class="auth__form" autocomplete="off">
        @csrf
        <div class="auth__field auth__field--code">
            <label for="code">{{ __('admin.tfa_setup_code') }}</label>
            <input id="code" type="text" name="code" inputmode="numeric" pattern="\d{6}"
                   maxlength="6" required autofocus autocomplete="one-time-code">
        </div>
        <button type="submit" class="auth__submit">
            {{ __('admin.tfa_challenge_submit') }}
        </button>
    </form>
@endsection
