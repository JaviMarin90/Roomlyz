@extends('admin.layouts.auth', ['title' => __('admin.login_title')])

@section('content')
    <span class="eyebrow">Acceso administradores</span>
    <h1 class="auth__h1">{{ __('admin.login_h1') }}</h1>
    <p class="auth__sub">{{ __('admin.login_sub') }}</p>

    @if($errors->any())
        <div class="auth__error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.attempt') }}" class="auth__form" autocomplete="off">
        @csrf
        <div class="auth__field">
            <label for="login-email">{{ __('admin.login_email') }}</label>
            <input id="login-email" type="email" name="email" required autofocus
                   value="{{ old('email') }}" autocomplete="username">
        </div>
        <div class="auth__field">
            <label for="login-password">{{ __('admin.login_password') }}</label>
            <input id="login-password" type="password" name="password" required
                   autocomplete="current-password">
        </div>
        <label class="auth__remember" style="display:flex;align-items:center;gap:.55rem;margin:.2rem 0 1.1rem;font-size:.88rem;color:#3a4a5c;cursor:pointer;user-select:none">
            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} style="width:1rem;height:1rem;accent-color:#0071c2">
            <span>{{ __('admin.login_remember') }}</span>
        </label>
        <button type="submit" class="auth__submit">
            {{ __('admin.login_submit') }}
        </button>
    </form>
@endsection
