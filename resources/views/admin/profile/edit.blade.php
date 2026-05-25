@extends('admin.layouts.app', [
    'title' => 'Mi perfil · Roomlyz',
    'currentRoute' => 'profile',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">Mi cuenta</span>
            <h1>Mi perfil</h1>
            <p class="topbar__sub">Edita tu nombre, email, idioma del panel y contraseña.</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.profile.update') }}" class="form">
        @csrf
        @method('PUT')

        <div class="form-section">
            <h2 class="form-section__title">Datos personales</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="nombre">Nombre</label>
                    <input id="nombre" name="nombre" type="text" required maxlength="120"
                           value="{{ old('nombre', $admin->nombre) }}">
                    @error('nombre')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" required maxlength="191"
                           value="{{ old('email', $admin->email) }}">
                    @error('email')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="idioma_panel">Idioma del panel</label>
                    <select id="idioma_panel" name="idioma_panel">
                        @foreach(['es' => 'Español','en' => 'English','de' => 'Deutsch','fr' => 'Français','it' => 'Italiano'] as $code => $name)
                            <option value="{{ $code }}" @selected(old('idioma_panel', $admin->idioma_panel ?? 'es') === $code)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">Cambiar contraseña (opcional)</h2>
            <p class="field__hint" style="margin-bottom:1rem">Déjalo vacío si no quieres cambiarla.</p>
            <div class="form-grid">
                <div class="field">
                    <label for="current_password">Contraseña actual</label>
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password">
                    @error('current_password')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="password">Nueva contraseña</label>
                    <input id="password" name="password" type="password" minlength="12" autocomplete="new-password">
                    <span class="field__hint">Mínimo 12 caracteres</span>
                    @error('password')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="password_confirmation">Confirmar nueva contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" minlength="12" autocomplete="new-password">
                </div>
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('admin.dashboard') }}" class="btn btn--ghost">Cancelar</a>
            <button type="submit" class="btn btn--primary">Guardar cambios</button>
        </div>
    </form>
@endsection
