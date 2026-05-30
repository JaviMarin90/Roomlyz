@extends('hotel.layouts.app', [
    'title' => 'Perfil · Roomlyz',
    'currentRoute' => 'profile',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">Tu cuenta</span>
            <h1>{{ __('panel.profile') }}</h1>
            <p class="topbar__sub">{{ __('panel.profile_sub') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    {{-- Datos básicos --}}
    <form method="POST" action="{{ route('hotel.profile.update') }}" class="form">
        @csrf
        @method('PUT')

        <div class="form-section">
            <h2 class="form-section__title">{{ __('panel.profile_basic') }}</h2>
            <p class="field__hint" style="margin:0 0 1rem">
                Estos son los datos que usamos para contactarte y para enviarte las facturas y emails del sistema.
            </p>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="nombre">{{ __('panel.name') }}</label>
                    <input id="nombre" name="nombre" type="text" required maxlength="120"
                           value="{{ old('nombre', $user->nombre) }}">
                    @error('nombre')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="email">Email de contacto</label>
                    <input id="email" name="email" type="email" required maxlength="191"
                           value="{{ old('email', $user->email) }}"
                           placeholder="tu@email.com">
                    <span class="field__hint">A este email enviamos las facturas y los avisos importantes.</span>
                    @error('email')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="telefono">Teléfono de contacto</label>
                    <input id="telefono" name="telefono" type="text" maxlength="40"
                           value="{{ old('telefono', $user->telefono) }}"
                           placeholder="+34 600 000 000">
                    <span class="field__hint">Solo para que podamos contactarte si hace falta.</span>
                    @error('telefono')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field field--col-2">
                    <label for="idioma_panel">{{ __('panel.language') }}</label>
                    <select id="idioma_panel" name="idioma_panel">
                        @foreach(config('roomlyz.locales') as $code => $loc)
                            <option value="{{ $code }}" @selected(old('idioma_panel', $user->idioma_panel ?? 'es') === $code)>{{ $loc['native'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn--primary">{{ __('panel.save') }}</button>
        </div>
    </form>

    <div class="form-section" style="margin-top:1.5rem">
        <h2 class="form-section__title">{{ __('panel.gdpr_section') }}</h2>
        <div>
            <strong>{{ __('panel.gdpr_export') }}</strong>
            <p style="margin:0.3rem 0 0.6rem;color:var(--ink-soft);font-size:0.9rem">{{ __('panel.gdpr_export_sub') }}</p>
            <a href="{{ route('hotel.gdpr.export') }}" class="btn btn--secondary" style="padding:0.5rem 1rem;font-size:0.85rem">⬇ JSON</a>
        </div>
    </div>

    <div class="danger-zone" style="margin-top:1.5rem">
        <div class="danger-zone__head">
            <h2>{{ __('panel.gdpr_delete') }}</h2>
        </div>
        <p class="danger-zone__warn">{{ __('panel.gdpr_delete_warn') }}</p>
        <form method="POST" action="{{ route('hotel.gdpr.delete') }}" class="danger-zone__form"
              onsubmit="return confirm('¿Estás seguro? Esta acción no se puede deshacer.');">
            @csrf
            <div class="field">
                <label for="del_password">{{ __('panel.current_password') }}</label>
                <input id="del_password" name="password" type="password" required>
                @error('password')<span class="field__error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="del_confirmation">{{ __('panel.gdpr_delete_confirm') }}</label>
                <input id="del_confirmation" name="confirmation" type="text" required placeholder="BORRAR">
                @error('confirmation')<span class="field__error">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="btn btn--danger">{{ __('panel.gdpr_delete_btn') }}</button>
        </form>
    </div>
@endsection
