@extends('admin.layouts.app', [
    'title' => __('admin.admin_edit_title'),
    'currentRoute' => 'admins',
])

@php $me = auth('admin')->id(); @endphp

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.users.index') }}" class="topbar__back">← Administradores</a>
            <h1>{{ __('admin.admin_edit_h1', ['name' => $admin->nombre]) }}</h1>
            <p class="topbar__sub">{{ __('admin.admin_edit_sub') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $admin) }}" class="form" novalidate autocomplete="off">
        @csrf
        @method('PUT')

        <div class="form-section">
            <h2 class="form-section__title">Cuenta</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="nombre">{{ __('admin.admin_f_nombre') }} <span class="req">*</span></label>
                    <input id="nombre" name="nombre" type="text" required maxlength="100"
                           value="{{ old('nombre', $admin->nombre) }}" autocomplete="off">
                    @error('nombre')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="email">{{ __('admin.admin_f_email') }} <span class="req">*</span></label>
                    <input id="email" name="email" type="email" required maxlength="255"
                           value="{{ old('email', $admin->email) }}" autocomplete="off">
                    @error('email')<span class="field__error">{{ $message }}</span>@enderror
                </div>

                <div class="field field--col-2">
                    <label for="password">{{ __('admin.admin_f_password_change') }}</label>
                    <input id="password" name="password" type="password" minlength="12" autocomplete="new-password">
                    <span class="field__hint">{{ __('admin.admin_f_password_change_hint') }}</span>
                    @error('password')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field field--col-2">
                    <label for="password_confirmation">Confirmar nueva contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" minlength="12" autocomplete="new-password">
                </div>

                <div class="field field--col-2">
                    <label class="check">
                        <input type="checkbox" name="activo" value="1"
                               @checked(old('activo', $admin->activo))
                               @disabled((int) $me === (int) $admin->id)>
                        <span>{{ __('admin.admin_f_activo') }}</span>
                    </label>
                    @if((int) $me === (int) $admin->id)
                        <span class="field__hint">No puedes desactivar tu propia cuenta.</span>
                    @endif
                    @error('activo')<span class="field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('admin.users.index') }}" class="btn btn--ghost">Cancelar</a>
            <button type="submit" class="btn btn--primary">{{ __('admin.admin_btn_save') }}</button>
        </div>
    </form>

    {{-- Reset 2FA --}}
    @if($admin->two_factor_enabled)
        <div class="form-section">
            <h2 class="form-section__title">2FA</h2>
            <p class="field__hint" style="margin-bottom:1rem">
                Resetear el 2FA fuerza a {{ $admin->nombre }} a configurar uno nuevo en su próximo login. Útil si perdió su app autenticadora.
            </p>
            <form method="POST" action="{{ route('admin.users.reset2fa', $admin) }}"
                  onsubmit="return confirm('{{ __('admin.admin_action_reset_2fa_confirm', ['name' => $admin->nombre]) }}');">
                @csrf
                <button type="submit" class="btn btn--secondary">{{ __('admin.admin_btn_reset_2fa') }}</button>
            </form>
        </div>
    @endif

    {{-- Eliminar --}}
    @if((int) $me !== (int) $admin->id)
        <div class="danger-zone">
            <div class="danger-zone__head">
                <h2>Eliminar administrador</h2>
            </div>
            <p class="danger-zone__warn">
                Esta acción borra la cuenta de {{ $admin->nombre }} de forma permanente. No es reversible.
            </p>
            <form method="POST" action="{{ route('admin.users.destroy', $admin) }}"
                  class="danger-zone__form"
                  onsubmit="return confirm('{{ __('admin.admin_action_delete_confirm', ['name' => $admin->nombre]) }}');">
                @csrf
                @method('DELETE')
                <div class="field">
                    <label for="confirmation">
                        {{ __('admin.admin_delete_label') }}
                    </label>
                    <input id="confirmation" name="confirmation" type="text" required autocomplete="off"
                           placeholder="{{ $admin->email }}">
                    @error('confirmation')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn--danger">{{ __('admin.admin_btn_delete') }}</button>
            </form>
        </div>
    @endif
@endsection
