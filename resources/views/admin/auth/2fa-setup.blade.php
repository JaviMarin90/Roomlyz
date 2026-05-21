@extends('admin.layouts.auth', [
    'title' => __('admin.tfa_setup_title'),
    'brandTitle' => 'Un paso más y entras al panel.',
    'brandSub' => 'Tu cuenta necesita autenticación en dos pasos. Usa Google Authenticator, Authy, 1Password o cualquier app TOTP.',
])

@section('content')
    <span class="eyebrow">Configuración inicial</span>
    <h1 class="auth__h1">{{ __('admin.tfa_setup_h1') }}</h1>
    <p class="auth__sub">{{ __('admin.tfa_setup_sub') }}</p>

    <div class="auth__qr">
        {!! $qrSvg !!}
    </div>

    <span class="auth__secret-label">{{ __('admin.tfa_setup_secret_label') }}</span>
    <div class="auth__secret">{{ $secret }}</div>

    @if($errors->any())
        <div class="auth__error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.2fa.activate') }}" class="auth__form" autocomplete="off">
        @csrf
        <div class="auth__field auth__field--code">
            <label for="code">{{ __('admin.tfa_setup_code') }}</label>
            <input id="code" type="text" name="code" inputmode="numeric" pattern="\d{6}"
                   maxlength="6" required autofocus autocomplete="one-time-code">
        </div>
        <button type="submit" class="auth__submit">
            {{ __('admin.tfa_setup_submit') }}
        </button>
    </form>
@endsection
