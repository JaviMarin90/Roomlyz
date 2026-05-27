@extends('admin.layouts.app', [
    'title' => __('admin.hotel_edit_title'),
    'currentRoute' => 'hotels',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.index') }}" class="topbar__back">← {{ __('admin.nav_hotels') }}</a>
            <h1>{{ $hotel->nombre }}</h1>
            <p class="topbar__sub">
                {{ ucfirst($hotel->property_type ?? 'hotel') }} ·
                <a href="https://{{ $hotel->dominio_custom ?: $hotel->dominio_demo }}" target="_blank" rel="noopener">
                    {{ $hotel->dominio_custom ?: $hotel->dominio_demo }}
                </a>
                · <span class="badge badge--{{ $hotel->estado }}">{{ __('admin.hotel_status_'.$hotel->estado) }}</span>
            </p>
        </div>
        <div class="topbar__actions" style="display:flex;gap:0.5rem;flex-wrap:wrap">
            <a href="https://{{ $hotel->dominio_custom ?: $hotel->dominio_demo }}" target="_blank" rel="noopener" class="btn btn--ghost">
                Ver web →
            </a>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    {{-- ── Tarjeta: Acceso del propietario ── --}}
    @php
        $owner = \App\Models\User::where('hotel_id', $hotel->id)->where('rol', 'hotel_owner')->first();
        $flashCred = session('flash_credentials');
    @endphp
    <div class="owner-card">
        <div class="owner-card__head">
            <h2>🔑 Acceso del propietario</h2>
            <span class="owner-card__sub">El propietario usa estas credenciales en <strong>panel.roomlyz.com</strong></span>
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

    {{-- ── Edición de contenido: las dos webs ── --}}
    <h2 style="margin:2rem 0 1rem">Edición de contenido</h2>
    <div class="hub-grid">
        <a href="{{ route('admin.hotels.web.show', [$hotel, 'basic']) }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18"/><path d="M7 6.5h.01M10 6.5h.01"/>
                </svg>
            </div>
            <h3>Web básica</h3>
            <p>Landing de una página: cabecera, hero, características, descripción y contacto. Todo en una pantalla, con traducción a los 7 idiomas.</p>
        </a>

        <a href="{{ route('admin.hotels.web.show', [$hotel, 'premium']) }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="m12 3 2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9 6.8 19.2l1-5.8L3.5 9.2l5.9-.9z"/>
                </svg>
            </div>
            <h3>Web premium</h3>
            <p>Web completa: hereda los datos de la básica y añade galería ampliada, habitaciones, servicios y más.</p>
        </a>
    </div>

    {{-- ── Avanzado y técnico ── --}}
    <h2 style="margin:2.5rem 0 1rem">Avanzado y técnico</h2>
    <div class="hub-grid">
        <a href="{{ route('admin.hotels.rooms.index', $hotel) }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M3 18V8h10a4 4 0 0 1 4 4v6"/><path d="M3 14h18"/>
                </svg>
            </div>
            <h3>Habitaciones</h3>
            <p>Habitaciones, capacidades, camas, baños y descripción (premium).</p>
        </a>

        <a href="{{ route('admin.hotels.amenities.edit', $hotel) }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M20 6L9 17l-5-5"/>
                </svg>
            </div>
            <h3>Servicios (amenities)</h3>
            <p>Catálogo de amenities para la web premium.</p>
        </a>

        <a href="{{ route('admin.hotels.contents.index', $hotel) }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="M21 15l-5-5L5 21"/>
                </svg>
            </div>
            <h3>Galería e idiomas (clásico)</h3>
            <p>Editor antiguo por plan/idioma. Útil para gestionar fotos mientras integramos la galería en las webs.</p>
        </a>

        <a href="{{ route('admin.analytics.hotel', $hotel) }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-5"/>
                </svg>
            </div>
            <h3>Estadísticas</h3>
            <p>Visitas, países, conversión y reservas de este hotel.</p>
        </a>

        <a href="#datos-tecnicos" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                </svg>
            </div>
            <h3>Datos técnicos</h3>
            <p>Plan, dominio, slug, idiomas, estado, capacidad, geolocalización…</p>
        </a>
    </div>

    {{-- ── Datos técnicos (form clásico, abajo) ── --}}
    <h2 id="datos-tecnicos" style="margin:2.5rem 0 1rem;scroll-margin-top:1rem">Datos técnicos</h2>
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

    {{-- ── Publicación ── --}}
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
                    <li>{{ __('admin.publish_pre_1', ['domain' => $publishDomain]) }}</li>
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

    {{-- ── Zona peligrosa ── --}}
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
