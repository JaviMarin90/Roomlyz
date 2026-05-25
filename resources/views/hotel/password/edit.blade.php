@extends('hotel.layouts.app', [
    'title' => 'Cambiar contraseña · Roomlyz',
    'currentRoute' => 'password',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">Tu cuenta</span>
            <h1>Cambiar contraseña</h1>
            <p class="topbar__sub">Mantén tu cuenta segura con una contraseña fuerte.</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="POST" action="{{ route('hotel.password.update') }}" class="form">
        @csrf
        @method('PUT')

        <div class="form-section">
            <h2 class="form-section__title">Cambiar contraseña</h2>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="current_password">Contraseña actual</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password">
                    @error('current_password')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="password">Nueva contraseña</label>
                    <input id="password" name="password" type="password" required minlength="10" autocomplete="new-password">
                    <span class="field__hint">Mínimo 10 caracteres</span>
                    @error('password')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="password_confirmation">Confirmar nueva contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="10" autocomplete="new-password">
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn--primary">Actualizar contraseña</button>
        </div>
    </form>
@endsection
