@extends('admin.layouts.app', [
    'title' => __('admin.hotel_edit_title'),
    'currentRoute' => 'hotels',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.index') }}" class="topbar__back">← {{ __('admin.nav_hotels') }}</a>
            <h1>{{ __('admin.hotel_edit_h1', ['name' => $hotel->nombre]) }}</h1>
            <p class="topbar__sub">{{ __('admin.hotel_edit_sub') }}</p>
        </div>
        <div class="topbar__actions" style="display:flex;gap:0.5rem;flex-wrap:wrap">
            <a href="{{ route('admin.hotels.editor.show', $hotel) }}" class="btn btn--primary">✨ Editor contenidos</a>
            <a href="{{ route('admin.hotels.rooms.index', $hotel) }}" class="btn btn--secondary">Habitaciones</a>
            <a href="{{ route('admin.hotels.amenities.edit', $hotel) }}" class="btn btn--secondary">Amenities</a>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    {{-- Tarjeta: Acceso del propietario --}}
    @php
        $owner = \App\Models\User::where('hotel_id', $hotel->id)->where('rol', 'hotel_owner')->first();
        $flashCred = session('flash_credentials');
    @endphp
    <div class="owner-card">
        <div class="owner-card__head">
            <h2>🔑 Acceso del propietario</h2>
            <span class="owner-card__sub">El propietario del hotel usa estas credenciales en <strong>panel.roomlyz.com</strong></span>
        </div>

        @if($flashCred)
            <div class="owner-cred owner-cred--new">
                <p class="owner-cred__warn">⚠ Esta contraseña <strong>SOLO se muestra ahora</strong>. Cópiala y envíasela al propietario.</p>
                <div class="owner-cred__row">
                    <span class="owner-cred__label">Usuario (dominio):</span>
                    <code id="credUser">{{ $flashCred['username'] ?? $flashCred['email'] }}</code>
                    <button type="button" class="owner-cred__copy" onclick="navigator.clipboard.writeText(document.getElementById('credUser').textContent)">Copiar</button>
                </div>
                <div class="owner-cred__row">
                    <span class="owner-cred__label">Contraseña:</span>
                    <code id="credPwd">{{ $flashCred['password'] }}</code>
                    <button type="button" class="owner-cred__copy" onclick="navigator.clipboard.writeText(document.getElementById('credPwd').textContent)">Copiar</button>
                </div>
                <p style="margin-top:0.6rem;color:var(--ink-mute);font-size:0.85rem">
                    Email de contacto del propietario: <code>{{ $flashCred['email'] }}</code>
                </p>
            </div>
        @endif

        @if($owner)
            <div class="owner-card__row">
                <div>
                    <div class="owner-card__label">Usuario del propietario (dominio)</div>
                    <strong>{{ $owner->username ?: '—' }}</strong>
                    <span style="display:block;color:var(--ink-mute);font-size:0.82rem;margin-top:4px">Email de contacto: {{ $owner->email }}</span>
                    @if($owner->ultimo_login)
                        <span style="display:block;color:var(--ink-mute);font-size:0.82rem;margin-top:4px">Último acceso: {{ $owner->ultimo_login->diffForHumans() }}</span>
                    @else
                        <span style="display:block;color:var(--ink-mute);font-size:0.82rem;margin-top:4px">Aún no ha accedido al panel</span>
                    @endif
                </div>
                <div class="owner-card__actions">
                    <form method="POST" action="{{ route('admin.hotels.owner.regenerate', $hotel) }}" style="display:inline"
                          onsubmit="return confirm('¿Regenerar contraseña del propietario? La actual quedará inválida.');">
                        @csrf
                        <button type="submit" class="btn btn--secondary" style="padding:0.5rem 0.9rem;font-size:0.85rem">
                            🔄 Regenerar contraseña
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.hotels.owner.impersonate', $hotel) }}" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn--primary" style="padding:0.5rem 0.9rem;font-size:0.85rem">
                            👤 Acceder como propietario →
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="owner-card__row">
                <div>
                    <div class="owner-card__label">No hay usuario propietario</div>
                    <span style="color:var(--ink-mute);font-size:0.9rem">Crea el usuario propietario para que pueda acceder a panel.roomlyz.com</span>
                </div>
                <form method="POST" action="{{ route('admin.hotels.owner.regenerate', $hotel) }}">
                    @csrf
                    <button type="submit" class="btn btn--primary" style="padding:0.5rem 1rem">+ Crear propietario</button>
                </form>
            </div>
        @endif
    </div>

    <form method="POST" action="{{ route('admin.hotels.update', $hotel) }}" class="form" novalidate>
        @csrf
        @method('PUT')

        @include('admin.hotels.partials.form-fields')

        <div class="form-footer">
            <a href="{{ route('admin.hotels.index') }}" class="btn btn--ghost">
                {{ __('admin.hotel_btn_cancel') }}
            </a>
            <button type="submit" class="btn btn--primary">
                {{ __('admin.hotel_btn_save') }}
            </button>
        </div>
    </form>

    {{-- Publicación --}}
    @php
        $publishDomain = $hotel->dominio_custom ?: $hotel->dominio_demo;
    @endphp
    <div class="publish-zone">
        <div class="publish-zone__head">
            <h2>{{ __('admin.publish_section_title') }}</h2>
            <p>{{ __('admin.publish_section_sub') }}</p>
        </div>

        @if($errors->has('publish'))
            <div class="flash flash--error">{{ $errors->first('publish') }}</div>
        @endif

        @if(! $publishDomain)
            <div class="flash flash--error">{{ __('admin.publish_no_domain') }}</div>
        @else
            <div class="publish-zone__target">
                <span class="field__hint">{{ __('admin.publish_target_domain') }}</span>
                <ul>
                    <li>https://{{ $publishDomain }}</li>
                    <li>https://www.{{ $publishDomain }} (redirige al apex)</li>
                </ul>
            </div>

            <div class="publish-zone__checks">
                <strong>{{ __('admin.publish_preconditions') }}</strong>
                <ol>
                    <li>{{ __('admin.publish_pre_1', [
                        'domain' => $publishDomain,
                    ]) }}</li>
                    <li>{{ __('admin.publish_pre_2') }}</li>
                    <li>{{ __('admin.publish_pre_3') }}</li>
                </ol>
            </div>

            <form method="POST" action="{{ route('admin.hotels.publish', $hotel) }}"
                  class="publish-zone__form"
                  onsubmit="return confirm('Esto va a tocar Nginx en producción y emitir SSL. ¿Continuar?');">
                @csrf
                <div class="field">
                    <label for="publish_confirmation">
                        {{ __('admin.publish_confirm_label', ['slug' => $hotel->slug]) }}
                    </label>
                    <input id="publish_confirmation" name="confirmation" type="text" required autocomplete="off">
                    @error('confirmation')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn--primary">
                    {{ __('admin.publish_btn') }}
                </button>
            </form>
        @endif
    </div>

    {{-- Zona peligrosa --}}
    <div class="danger-zone">
        <div class="danger-zone__head">
            <h2>{{ __('admin.hotel_section_danger') }}</h2>
        </div>
        <p class="danger-zone__warn">{{ __('admin.hotel_delete_warning') }}</p>

        <form method="POST" action="{{ route('admin.hotels.destroy', $hotel) }}" class="danger-zone__form"
              onsubmit="return confirm('¿Eliminar el hotel {{ $hotel->nombre }}? Esta acción no se puede deshacer.');">
            @csrf
            @method('DELETE')
            <div class="field">
                <label for="confirmation">
                    {{ __('admin.hotel_delete_confirm_label', ['slug' => $hotel->slug]) }}
                </label>
                <input id="confirmation" name="confirmation" type="text" required autocomplete="off"
                       placeholder="{{ __('admin.hotel_delete_confirm_placeholder') }}">
                @error('confirmation')<span class="field__error">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="btn btn--danger">
                {{ __('admin.hotel_btn_delete') }}
            </button>
        </form>
    </div>
@endsection
