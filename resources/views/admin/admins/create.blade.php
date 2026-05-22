@extends('admin.layouts.app', [
    'title' => __('admin.admin_create_title'),
    'currentRoute' => 'admins',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.users.index') }}" class="topbar__back">← Administradores</a>
            <h1>{{ __('admin.admin_create_h1') }}</h1>
            <p class="topbar__sub">{{ __('admin.admin_create_sub') }}</p>
        </div>
    </div>
@endsection

@section('content')
    <form method="POST" action="{{ route('admin.users.store') }}" class="form" novalidate autocomplete="off">
        @csrf

        <div class="form-section">
            <h2 class="form-section__title">Cuenta</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="nombre">{{ __('admin.admin_f_nombre') }} <span class="req">*</span></label>
                    <input id="nombre" name="nombre" type="text" required maxlength="100"
                           value="{{ old('nombre') }}" autocomplete="off">
                    @error('nombre')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="email">{{ __('admin.admin_f_email') }} <span class="req">*</span></label>
                    <input id="email" name="email" type="email" required maxlength="255"
                           value="{{ old('email') }}" autocomplete="off">
                    @error('email')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field field--col-2">
                    <label for="password">{{ __('admin.admin_f_password') }} <span class="req">*</span></label>
                    <input id="password" name="password" type="password" required minlength="12"
                           autocomplete="new-password">
                    <span class="field__hint">{{ __('admin.admin_f_password_hint') }}</span>
                    @error('password')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field field--col-2">
                    <label for="password_confirmation">Confirmar contraseña <span class="req">*</span></label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="12"
                           autocomplete="new-password">
                </div>
                <div class="field field--col-2">
                    <label class="check">
                        <input type="checkbox" name="activo" value="1" checked>
                        <span>{{ __('admin.admin_f_activo') }}</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('admin.users.index') }}" class="btn btn--ghost">Cancelar</a>
            <button type="submit" class="btn btn--primary">{{ __('admin.admin_btn_create') }}</button>
        </div>
    </form>
@endsection
