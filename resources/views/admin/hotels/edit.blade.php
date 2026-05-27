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

    {{-- ── Hub visual: mismas opciones que el panel del propietario ── --}}
    <h2 style="margin:2rem 0 1rem">Edición del contenido</h2>
    <div class="hub-grid">
        <a href="{{ route('admin.hotels.editor.show', $hotel) }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M4 4h16v16H4z"/><path d="M4 9h16M9 4v16"/>
                </svg>
            </div>
            <h3>Textos y portada</h3>
            <p>Título, descripción, datos básicos y traducciones de la web pública.</p>
        </a>

        <a href="{{ route('admin.hotels.rooms.index', $hotel) }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M3 18V8h10a4 4 0 0 1 4 4v6"/><path d="M3 14h18"/>
                </svg>
            </div>
            <h3>Habitaciones</h3>
            <p>Habitaciones, capacidades, camas, baños y descripción.</p>
        </a>

        <a href="{{ route('admin.hotels.amenities.edit', $hotel) }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M20 6L9 17l-5-5"/>
                </svg>
            </div>
            <h3>Servicios</h3>
            <p>Amenities: WiFi, piscina, parking, aire acondicionado…</p>
        </a>

        <a href="{{ route('admin.hotels.contents.index', $hotel) }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="M21 15l-5-5L5 21"/>
                </svg>
            </div>
            <h3>Galería e idiomas</h3>
            <p>Gestiona las fotos y las versiones por idioma del contenido.</p>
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

    {{-- ── Apariencia de la cabecera (Básica) ── --}}
    @php
        $logoOptions = \App\Support\Icons::logoOptions();
        $logoSvgs = \App\Support\Icons::all();
        $lt = old('logo_type', $hotel->logo_type ?? 'icon');
        $selIcon = old('logo_icon', $hotel->logo_icon ?: 'flower');
        $iconColor = old('logo_icon_color', $hotel->logo_icon_color ?: '#bf6a3a');
        $textColor = old('logo_text_color', $hotel->logo_text_color ?: '#20232a');
        $navSel = old('nav_house_label', $hotel->nav_house_label ?: 'auto');
    @endphp
    <h2 style="margin:2.5rem 0 1rem">Apariencia de la cabecera</h2>
    <form method="POST" action="{{ route('admin.hotels.branding.update', $hotel) }}"
          class="form" enctype="multipart/form-data" id="branding-form">
        @csrf
        @method('PUT')

        <div class="form-section">
            <h2 class="form-section__title">Logotipo</h2>
            <div style="display:flex;gap:1.5rem;flex-wrap:wrap;margin-bottom:0.6rem">
                <label class="check">
                    <input type="radio" name="logo_type" value="icon" @checked($lt === 'icon') data-brand-type>
                    <span>Icono + nombre del hotel</span>
                </label>
                <label class="check">
                    <input type="radio" name="logo_type" value="image" @checked($lt === 'image') data-brand-type>
                    <span>Imagen (logo subido)</span>
                </label>
            </div>

            {{-- Opción A: icono SVG + colores --}}
            <div data-brand-pane="icon" @if($lt !== 'icon') hidden @endif>
                <div class="form-grid">
                    <div class="field">
                        <label for="logo_icon">Icono</label>
                        <div style="display:flex;align-items:center;gap:0.6rem">
                            <span data-brand-preview style="display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;flex:0 0 46px;border:1px solid #e6e3da;border-radius:10px;color:{{ $iconColor }};background:#fff">{!! \App\Support\Icons::svg($selIcon) !!}</span>
                            <select id="logo_icon" name="logo_icon" data-brand-icon>
                                @foreach($logoOptions as $key => $label)
                                    <option value="{{ $key }}" @selected($selIcon === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="field">
                        <label for="logo_icon_color">Color del icono</label>
                        <div class="color-row">
                            <input id="logo_icon_color" name="logo_icon_color" type="color" value="{{ $iconColor }}" data-brand-iconcolor>
                            <input type="text" value="{{ $iconColor }}" data-mirror="logo_icon_color" maxlength="7">
                        </div>
                    </div>
                    <div class="field">
                        <label for="logo_text_color">Color del nombre</label>
                        <div class="color-row">
                            <input id="logo_text_color" name="logo_text_color" type="color" value="{{ $textColor }}">
                            <input type="text" value="{{ $textColor }}" data-mirror="logo_text_color" maxlength="7">
                        </div>
                    </div>
                </div>
                <p class="field__hint">El nombre del hotel («{{ $hotel->nombre }}») se muestra junto al icono.</p>
            </div>

            {{-- Opción B: imagen subida (se optimiza a WebP) --}}
            <div data-brand-pane="image" @if($lt !== 'image') hidden @endif>
                <div class="form-grid">
                    <div class="field field--col-2">
                        @if($hotel->logoUrl())
                            <label>Logo actual</label>
                            <div style="margin-bottom:0.6rem">
                                <img src="{{ $hotel->logoUrl() }}" alt="Logo {{ $hotel->nombre }}"
                                     style="max-height:60px;background:#fff;border:1px solid #e6e3da;border-radius:8px;padding:6px">
                            </div>
                        @endif
                        <label for="logo">Subir logo</label>
                        <input id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp">
                        <span class="field__hint">JPG, PNG o WebP (máx 4 MB). Se optimiza y convierte a WebP automáticamente.</span>
                        @error('logo')<span class="field__error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="logo_width">Ancho en el header (px)</label>
                        <input id="logo_width" name="logo_width" type="number" min="40" max="240"
                               value="{{ old('logo_width', $hotel->logo_width ?: 130) }}">
                        <span class="field__hint">Entre 40 y 240 px. Recomendado 120-160.</span>
                        @error('logo_width')<span class="field__error">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">Etiqueta del menú</h2>
            <div class="field">
                <label for="nav_house_label">Sección equivalente a «La casa»</label>
                <select id="nav_house_label" name="nav_house_label">
                    <option value="auto" @selected($navSel === 'auto')>Automático según tipo ({{ ucfirst($hotel->property_type ?? 'hotel') }})</option>
                    <option value="la_casa" @selected($navSel === 'la_casa')>La casa</option>
                    <option value="el_apartamento" @selected($navSel === 'el_apartamento')>El apartamento</option>
                    <option value="el_hotel" @selected($navSel === 'el_hotel')>El hotel</option>
                    <option value="la_casa_rural" @selected($navSel === 'la_casa_rural')>La casa rural</option>
                    <option value="el_alojamiento" @selected($navSel === 'el_alojamiento')>El alojamiento</option>
                </select>
                <span class="field__hint">Se traduce automáticamente a los 7 idiomas en la web.</span>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn--primary">Guardar apariencia</button>
        </div>
    </form>

    <script>
        (function () {
            const form = document.getElementById('branding-form');
            if (!form) return;
            const ICON_SVGS = @json($logoSvgs);

            // Mostrar/ocultar panel según tipo de logo
            const panes = form.querySelectorAll('[data-brand-pane]');
            form.querySelectorAll('[data-brand-type]').forEach((radio) => {
                radio.addEventListener('change', () => {
                    panes.forEach((p) => { p.hidden = (p.getAttribute('data-brand-pane') !== radio.value); });
                });
            });

            // Vista previa del icono al cambiar el select / color
            const preview = form.querySelector('[data-brand-preview]');
            const iconSel = form.querySelector('[data-brand-icon]');
            const iconColor = form.querySelector('[data-brand-iconcolor]');
            const wrap = (inner) => inner
                ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + inner + '</svg>'
                : '';
            if (iconSel && preview) {
                iconSel.addEventListener('change', () => { preview.innerHTML = wrap(ICON_SVGS[iconSel.value] || ''); });
            }
            if (iconColor && preview) {
                iconColor.addEventListener('input', () => { preview.style.color = iconColor.value; });
            }

            // Espejo entre color picker y texto hex
            form.querySelectorAll('input[type="color"]').forEach((color) => {
                const text = form.querySelector('input[data-mirror="' + color.name + '"]');
                if (!text) return;
                color.addEventListener('input', () => { text.value = color.value; });
                text.addEventListener('input', () => {
                    if (/^#[0-9a-fA-F]{6}$/.test(text.value)) {
                        color.value = text.value;
                        color.dispatchEvent(new Event('input'));
                    }
                });
            });
        })();
    </script>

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
