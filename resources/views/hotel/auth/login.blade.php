@extends('hotel.layouts.auth', [
    'title' => __('panel.login_title'),
])

@section('content')
    <span class="eyebrow">{{ __('panel.login_eyebrow') }}</span>
    <h1 class="auth__h1">{{ __('panel.login_h1') }}</h1>
    <p class="auth__sub">{{ __('panel.login_sub') }}</p>

    @if($errors->any())
        <div class="auth__error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('hotel.login.attempt') }}" class="auth__form" autocomplete="off">
        @csrf
        <div class="auth__field">
            <label for="username">{{ __('panel.login_username') }}</label>
            <input id="username" type="text" name="username" required autofocus
                   value="{{ old('username') }}" autocomplete="username" spellcheck="false">
        </div>
        <div class="auth__field">
            <label for="password">{{ __('panel.login_password') }}</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
        </div>
        <label class="auth__remember" style="display:flex;align-items:center;gap:.55rem;margin:.2rem 0 1.1rem;font-size:.88rem;color:#3a4a5c;cursor:pointer;user-select:none">
            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} style="width:1rem;height:1rem;accent-color:#0071c2">
            <span>{{ __('panel.login_remember') }}</span>
        </label>
        <button type="submit" class="auth__submit">{{ __('panel.login_submit') }}</button>
        <p style="margin-top:1.2rem;text-align:center;font-size:0.9rem">
            <a href="{{ route('hotel.password.forgot') }}" style="color:#0071c2">{{ __('panel.login_forgot') }}</a>
        </p>
    </form>

    {{-- Selector de idioma: bandera + código, cada uno lleva a /{idioma}/login --}}
    <div class="auth__langs" style="margin-top:1.5rem;display:flex;justify-content:center;gap:.9rem;flex-wrap:wrap">
        @foreach(['es' => 'ES', 'en' => 'EN', 'de' => 'DE', 'fr' => 'FR', 'it' => 'IT'] as $code => $lbl)
            <a href="{{ route('hotel.login.locale', ['locale' => $code]) }}"
               style="display:flex;flex-direction:column;align-items:center;gap:.25rem;text-decoration:none;{{ app()->getLocale() === $code ? 'font-weight:700;color:#0e3a5f' : 'color:#9aa6b4' }}">
                <img src="/img/flags/{{ $code }}.svg" width="28" height="18" alt="{{ $lbl }}" style="border-radius:3px;box-shadow:0 0 0 1px rgba(0,0,0,.1)">
                <span style="font-size:.74rem;letter-spacing:.04em">{{ $lbl }}</span>
            </a>
        @endforeach
    </div>
@endsection
