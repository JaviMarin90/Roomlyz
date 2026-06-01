@extends('admin.layouts.app', [
    'title' => __('admin.hotel_edit_title'),
    'currentRoute' => 'hotels',
])

@php
    // Dominio efectivo del hotel (prioridad: custom -> demo -> original).
    $hotelDomain = $hotel->dominio_custom ?: ($hotel->dominio_demo ?: $hotel->dominio_original);
    $propertyTypeLabels = ['hotel' => 'Hotel', 'villa' => 'Villa', 'apartment' => 'Apartamento', 'rural' => 'Casa rural'];
    $propertyTypeLabel = $propertyTypeLabels[$hotel->property_type ?? 'hotel'] ?? ucfirst($hotel->property_type ?? 'hotel');
@endphp

@section('topbar')
    <style>
        .hotel-head{display:flex;align-items:center;justify-content:space-between;gap:1.25rem;flex-wrap:wrap}
        .hotel-head__info{min-width:0;flex:1}
        .hotel-head__back{display:inline-flex;align-items:center;gap:.3rem;color:var(--ink-soft,#6b7785);text-decoration:none;font-size:.85rem;margin-bottom:.35rem}
        .hotel-head__back:hover{color:var(--ink,#0e3a5f)}
        .hotel-head h1{margin:.1rem 0 .55rem;font-size:1.7rem;line-height:1.15}
        .hotel-chips{display:flex;align-items:center;gap:.5rem;flex-wrap:wrap}
        .hotel-chip{display:inline-flex;align-items:center;gap:.35rem;padding:.28rem .65rem;border-radius:999px;background:rgba(14,58,95,0.06);color:var(--ink,#0e3a5f);font-size:.78rem;font-weight:600;text-decoration:none}
        .hotel-chip--link:hover{background:rgba(14,58,95,0.12)}
        .hotel-chip svg{flex:none}
        .hotel-head__cta{flex:none}
        .hotel-head__cta .btn{padding:.65rem 1.15rem;font-weight:700;display:inline-flex;align-items:center;gap:.5rem}
    </style>
    <div class="hotel-head">
        <div class="hotel-head__info">
            <a href="{{ route('admin.hotels.index') }}" class="hotel-head__back">← {{ __('admin.nav_hotels') }}</a>
            <h1>{{ $hotel->nombre }}</h1>
            <div class="hotel-chips">
                <span class="hotel-chip">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21V8l9-5 9 5v13"/><path d="M9 21V12h6v9"/></svg>
                    {{ $propertyTypeLabel }}
                </span>
                @if($hotelDomain)
                    <a href="https://{{ $hotelDomain }}" target="_blank" rel="noopener" class="hotel-chip hotel-chip--link">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14 14 0 0 1 0 18"/><path d="M12 3a14 14 0 0 0 0 18"/></svg>
                        {{ $hotelDomain }}
                    </a>
                @endif
                <span class="badge badge--{{ $hotel->estado }}">{{ __('admin.hotel_status_'.$hotel->estado) }}</span>
            </div>
        </div>
        @if($hotelDomain)
            <div class="hotel-head__cta">
                <a href="https://{{ $hotelDomain }}" target="_blank" rel="noopener" class="btn btn--primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></svg>
                    Ver web
                </a>
            </div>
        @endif
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    {{-- ── Edición de contenido + Acceso del propietario (misma fila) ── --}}
    @php
        $owner = \App\Models\User::where('hotel_id', $hotel->id)->where('rol', 'hotel_owner')->first();
        $flashCred = session('flash_credentials');
    @endphp

    <style>
        /* 3 columnas iguales en tamaño y altura. Las tarjetas se estiran al alto mayor. */
        .edit-hub{display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:1rem;align-items:stretch;margin-bottom:1.5rem}
        .edit-hub > .hub-card, .edit-hub > .owner-card{margin:0;display:flex;flex-direction:column;height:100%}
        @media (max-width:1100px){.edit-hub{grid-template-columns:1fr 1fr}.edit-hub > .owner-card{grid-column:1 / -1}}
        @media (max-width:640px){.edit-hub{grid-template-columns:1fr}.edit-hub > .owner-card{grid-column:auto}}
        .hub-card--primary{border-color:var(--accent,#c9a25a);box-shadow:0 6px 18px rgba(0,0,0,.07)}
        .hub-card__flag{display:inline-block;font-size:.7rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--accent,#c9a25a);margin-bottom:.4rem}
    </style>

    <h2 style="margin:0 0 1rem">Edición de contenido</h2>
    <div class="edit-hub">
        {{-- Premium primero: la básica hereda sus datos --}}
        <a href="{{ route('admin.hotels.web.show', [$hotel, 'premium']) }}" class="hub-card hub-card--primary">
            <span class="hub-card__flag">Empieza por aquí</span>
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="m12 3 2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9 6.8 19.2l1-5.8L3.5 9.2l5.9-.9z"/>
                </svg>
            </div>
            <h3>Web premium</h3>
            <p>Web completa: hereda los datos de la básica y añade galería ampliada, habitaciones, el entorno, opiniones y más.</p>
        </a>

        {{-- Básica: comparte la información con la premium --}}
        <a href="{{ route('admin.hotels.web.show', [$hotel, 'basic']) }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18"/><path d="M7 6.5h.01M10 6.5h.01"/>
                </svg>
            </div>
            <h3>Web básica</h3>
            <p>Landing de una página. Comparte la información con la premium, así que al guardar la premium queda casi lista.</p>
        </a>

        {{-- Acceso del propietario (sin cabecera, solo el bloque con los datos y acciones) --}}
        <div class="owner-card">
        @if($flashCred)
            <div class="owner-cred owner-cred--new">
                <p class="owner-cred__warn">⚠ Esta contraseña <strong>SOLO se muestra ahora</strong>. Cópiala y envíasela al propietario.</p>
                <div class="owner-cred__row">
                    <span class="owner-cred__label">Usuario (dominio):</span>
                    <code id="credUser">{{ $flashCred['username'] ?? $flashCred['email'] }}</code>
                    <button type="button" class="owner-cred__copy" data-copy-target="credUser">Copiar</button>
                </div>
                <div class="owner-cred__row">
                    <span class="owner-cred__label">Contraseña:</span>
                    <code id="credPwd">{{ $flashCred['password'] }}</code>
                    <button type="button" class="owner-cred__copy" data-copy-target="credPwd">Copiar</button>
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
                          data-confirm="¿Regenerar usuario y contraseña del propietario? Los actuales quedarán inválidos.">
                        @csrf
                        <button type="submit" class="btn btn--secondary" style="padding:0.5rem 0.9rem;font-size:0.85rem">
                            🔄 Regenerar usuario y contraseña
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
        </div>{{-- /owner-card --}}
    </div>{{-- /edit-hub --}}

    {{-- ── Estadísticas de este hotel ── --}}
    <div class="topbar__row" style="margin:2.5rem 0 1rem;align-items:center;gap:1rem;flex-wrap:wrap">
        <h2 style="margin:0">Estadísticas de este hotel</h2>
        <div style="display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap;margin-left:auto">
            @include('admin.analytics.partials.range-selector', [
                'range' => $range,
                'route' => route('admin.analytics.hotel', $hotel),
            ])
            <form method="POST" action="{{ route('admin.analytics.hotel.reset', $hotel) }}" style="display:inline"
                  data-confirm="¿Reiniciar las estadísticas de este hotel a cero? Se borrarán todas las visitas y eventos registrados. No se puede deshacer.">
                @csrf
                <button type="submit" class="btn btn--danger" style="padding:0.5rem 0.9rem;font-size:0.85rem">↺ Reiniciar estadísticas</button>
            </form>
        </div>
    </div>
    <div id="analytics-body" data-base-url="{{ route('admin.analytics.hotel', $hotel) }}">
        @include('admin.analytics.partials.detail-body')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" crossorigin="anonymous"></script>
    @include('admin.analytics.partials.dashboard-js')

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

    {{-- ── Publicación (solo se muestra si NO está ya en producción) ── --}}
    @if($hotel->estado !== 'activo')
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
    @endif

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

    <script @nonce>
    (function () {
        // Copiar al portapapeles (la CSP bloquea onclick inline).
        document.querySelectorAll('[data-copy-target]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var el = document.getElementById(btn.getAttribute('data-copy-target'));
                if (!el) return;
                var text = el.textContent.trim();
                var done = function () { var o = btn.textContent; btn.textContent = '✓ Copiado'; setTimeout(function () { btn.textContent = o; }, 1200); };
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text).then(done).catch(function () { window.prompt('Copia manualmente:', text); });
                } else {
                    window.prompt('Copia manualmente:', text);
                }
            });
        });
        // Confirmación de formularios marcados con data-confirm.
        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
            });
        });
    })();
    </script>
@endsection
