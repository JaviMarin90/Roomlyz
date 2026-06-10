@extends('admin.layouts.app', [
    'title' => 'Web '.($plan === 'basic' ? 'básica' : 'premium').' · '.$hotel->nombre,
    'currentRoute' => 'hotels',
])

@php
    $planLabel = $plan === 'basic' ? 'básica' : 'premium';
    $webUrl = $plan === 'basic'
        ? \App\Support\TenantUrl::basic($hotel, $defaultLocale)
        : \App\Support\TenantUrl::premium($hotel, $defaultLocale);

    // Branding (cabecera)
    $lt = old('logo_type', $hotel->logo_type ?? 'icon');
    $selIcon = old('logo_icon', $hotel->logo_icon ?: 'flower');
    $iconColor = old('logo_icon_color', $hotel->logo_icon_color ?: '#bf6a3a');
    $textColor = old('logo_text_color', $hotel->logo_text_color ?: '#20232a');
    $navSel = old('nav_house_label', $hotel->nav_house_label ?: 'auto');

    // Botón de reserva
    $resPlat = old('reservation_platform', $hotel->reservation_platform);
    $platforms = [
        '' => '— sin botón —', 'booking' => 'Booking', 'airbnb' => 'Airbnb',
        'hotelescom' => 'Hoteles.com', 'expedia' => 'Expedia', 'vrbo' => 'Vrbo',
        'direct' => 'Reserva directa', 'other' => 'Otra',
    ];

    // Normaliza filas de características (icono + texto) con una fila vacía mínima
    $featRows = function ($raw) {
        $out = [];
        foreach ((array) $raw as $f) {
            if (is_array($f)) $out[] = ['icon' => $f['icon'] ?? '', 'text' => $f['text'] ?? ''];
        }
        return $out ?: [['icon' => '', 'text' => '']];
    };

    // Galería (compartida entre idiomas; se toma la del idioma por defecto).
    // Permite hasta 100 aunque la básica solo muestre 5 (las fotos van también a premium).
    $galleryMax = max(100, (int) config('roomlyz.plans.'.$plan.'.limits.images'));
    $galleryItems = [];
    foreach ((array) ($shared->galeria_fotos ?? []) as $g) {
        $p = is_array($g) ? ($g['path'] ?? null) : $g;
        if ($p) $galleryItems[] = ['path' => $p, 'url' => $shared->imageUrl($p)];
    }
@endphp

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.edit', $hotel) }}" class="topbar__back">← {{ $hotel->nombre }}</a>
            <h1>Edición de web</h1>
            {{-- Enlaces a las fichas externas del hotel (Google por Place ID, Booking si está configurado). --}}
            @php $bookingFicha = \App\Support\BookingUrl::resolve($hotel)['url']; @endphp
            <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-top:.45rem">
                @if($hotel->google_place_id)
                    <a href="https://www.google.com/maps/place/?q=place_id:{{ $hotel->google_place_id }}"
                       target="_blank" rel="noopener"
                       style="color:#7b241c;font-size:.82rem;font-weight:600;text-decoration:underline">Ver ficha de Google</a>
                @endif
                @if($bookingFicha)
                    <a href="{{ $bookingFicha }}" target="_blank" rel="noopener"
                       style="color:#1a5fb4;font-size:.82rem;font-weight:600;text-decoration:underline">Ver ficha de Booking</a>
                @endif
            </div>
        </div>
        <div class="topbar__actions" style="display:flex;flex-direction:column;gap:.45rem;align-items:flex-end">
            {{-- Botones principales en horizontal para no estirar la cabecera. --}}
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;justify-content:flex-end">
                <a href="{{ $webUrl }}" target="_blank" rel="noopener" class="btn btn--primary">Ver web →</a>
                <button type="button" class="btn btn--secondary" data-mass-import>Importar en JSON</button>
                <a href="{{ route('admin.hotels.marketing', $hotel) }}" class="btn"
                   style="background:#0e2a4a;border-color:#0e2a4a;color:#fff">Marketing</a>
            </div>
            {{-- Borrar traducciones: texto pequeño y discreto, debajo (era un botón rojo muy llamativo). --}}
            <button type="button" data-clear-translations
                    style="background:none;border:0;padding:0;color:#c0392b;font-size:.78rem;font-weight:400;text-decoration:underline;cursor:pointer">
                Borrar traducciones
            </button>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif
    @if($errors->any())
        <div class="flash flash--error">Revisa los campos: {{ $errors->first() }}</div>
    @endif

    {{-- Pestañas de sección: cambian el apartado a editar sin recargar la página. --}}
    @php
        $sections = $plan === 'premium'
            ? ['idioma' => 'Idioma', 'sub' => 'Sub-cabecera', 'cabecera' => 'Cabecera', 'reserva' => 'Botón de reserva', 'ubicacion' => 'Ubicación', 'galeria' => 'Galería', 'hero' => 'Hero', 'servicios' => 'Servicios', 'descripcion' => 'Descripción', 'faq' => 'Preguntas frecuentes', 'entorno' => 'El entorno', 'opiniones' => 'Opiniones', 'restauracion' => 'Restauración', 'contacto' => 'Contacto', 'seo' => 'SEO', 'habitaciones' => 'Habitaciones', 'textos' => 'Textos']
            : ['idioma' => 'Idioma', 'cabecera' => 'Cabecera', 'reserva' => 'Botón de reserva', 'ubicacion' => 'Ubicación', 'galeria' => 'Galería', 'hero' => 'Hero', 'servicios' => 'Servicios', 'descripcion' => 'Descripción', 'faq' => 'Preguntas frecuentes', 'contacto' => 'Contacto', 'seo' => 'SEO', 'textos' => 'Textos'];
        $orderedLocales = array_values(array_unique(array_merge([$defaultLocale], $enabled)));
    @endphp
    <nav class="ed-sectabs" aria-label="Secciones de la web">
        @foreach($sections as $key => $label)
            <button type="button" class="ed-sectab {{ $loop->first ? 'is-active' : '' }}" data-sectab="{{ $key }}">{{ $label }}</button>
        @endforeach
    </nav>

    <form method="POST" action="{{ route('admin.hotels.web.save', [$hotel, $plan]) }}"
          class="form" enctype="multipart/form-data" id="web-form">
        @csrf

        {{-- ===================== ZONA A · AJUSTES DE LA WEB ===================== --}}
        <div class="editor-card" id="card-ajustes">

            {{-- Idioma por defecto: idioma en el que se rellena la web --}}
            <div class="form-section ed-sec is-active" data-sec="idioma">
                <h2 class="form-section__title">Idioma</h2>
                <p class="field__hint" style="margin-bottom:1rem">Elige el idioma en el que vas a rellenar la web. Lo configuras todo en este idioma y luego, en la pestaña «Textos», pulsas «Traducir a todos los idiomas» para completar los demás.</p>
                <div class="field" style="max-width:380px">
                    <label for="idioma_default">Idioma por defecto</label>
                    <div class="lang-pick">
                        <img class="lang-pick__flag" src="/img/flags/{{ $defaultLocale }}.svg" alt="" width="34" height="22" data-lang-flag>
                        <select id="idioma_default" name="idioma_default" data-lang-select>
                            @foreach($enabled as $code)
                                <option value="{{ $code }}" @selected($defaultLocale === $code)>{{ $localeMeta[$code]['native'] ?? strtoupper($code) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <span class="field__hint">Al guardar, la página se recarga para aplicar el nuevo idioma por defecto en todas las pestañas.</span>
                </div>
            </div>

            @if($plan === 'premium')
                {{-- Sub-cabecera (barra superior) — solo Premium --}}
                <div class="form-section ed-sec" data-sec="sub">
                    <h2 class="form-section__title">Sub-cabecera (barra superior)</h2>
                    <p class="field__hint" style="margin-bottom:1rem">Barra superior oscura con teléfono, email y redes sociales. Cualquier campo que dejes vacío no se muestra.</p>
                    <div class="form-grid">
                        <div class="field">
                            <label for="sub_phone">Teléfono</label>
                            <input id="sub_phone" name="phone" type="text" maxlength="40"
                                   value="{{ old('phone', $hotel->telefono) }}" placeholder="+34 600 000 000">
                        </div>
                        <div class="field">
                            <label for="sub_email">Email</label>
                            <input id="sub_email" name="email" type="email" maxlength="255"
                                   value="{{ old('email', $hotel->email_contacto) }}" placeholder="info@tuhotel.com">
                            @error('email')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="social_facebook">Facebook (URL)</label>
                            <input id="social_facebook" name="social_facebook" type="url" maxlength="500"
                                   value="{{ old('social_facebook', $hotel->social_facebook) }}" placeholder="https://facebook.com/tuhotel">
                            @error('social_facebook')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="social_instagram">Instagram (URL)</label>
                            <input id="social_instagram" name="social_instagram" type="url" maxlength="500"
                                   value="{{ old('social_instagram', $hotel->social_instagram) }}" placeholder="https://instagram.com/tuhotel">
                            @error('social_instagram')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="social_x">X / Twitter (URL)</label>
                            <input id="social_x" name="social_x" type="url" maxlength="500"
                                   value="{{ old('social_x', $hotel->social_x) }}" placeholder="https://x.com/tuhotel">
                            @error('social_x')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="social_tiktok">TikTok (URL)</label>
                            <input id="social_tiktok" name="social_tiktok" type="url" maxlength="500"
                                   value="{{ old('social_tiktok', $hotel->social_tiktok) }}" placeholder="https://tiktok.com/@tuhotel">
                            @error('social_tiktok')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="wa_phone">Botón de WhatsApp (teléfono)</label>
                            <input id="wa_phone" name="whatsapp" type="text" maxlength="40"
                                   value="{{ old('whatsapp', $hotel->whatsapp ?: $hotel->telefono) }}"
                                   placeholder="{{ $hotel->telefono ?: '+34 600 000 000' }}">
                            <span class="field__hint">Si lo rellenas, sale un botón flotante de WhatsApp abajo a la derecha. Si lo dejas vacío, no aparece. Pon el número con prefijo de país.</span>
                            @error('whatsapp')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="wa_size">Tamaño del botón de WhatsApp (px)</label>
                            <input id="wa_size" name="whatsapp_size" type="number" min="44" max="96"
                                   value="{{ old('whatsapp_size', $hotel->whatsapp_size ?: 70) }}" placeholder="70">
                            <span class="field__hint">Entre 44 y 96 px. Por defecto 70.</span>
                            @error('whatsapp_size')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                {{-- Restauración: tipo (define si se muestra la página) — solo Premium --}}
                @php
                    $restType = old('restauracion_type', $hotel->restauracion_type ?: 'nearby');
                    // Galería del restaurante propio (compartida entre idiomas).
                    $restGalleryItems = [];
                    foreach ($hotel->restauranteGaleria() as $rp) { $restGalleryItems[] = ['path' => $rp, 'url' => $hotel->fileUrl($rp)]; }
                    // Horario semanal guardado.
                    $restHorario = is_array($hotel->restaurante_horario) ? $hotel->restaurante_horario : [];
                    $restWeek = ['mon' => 'Lunes', 'tue' => 'Martes', 'wed' => 'Miércoles', 'thu' => 'Jueves', 'fri' => 'Viernes', 'sat' => 'Sábado', 'sun' => 'Domingo'];
                @endphp
                <div class="form-section ed-sec" data-sec="restauracion_cfg">
                    <h2 class="form-section__title">Restauración</h2>
                    <p class="field__hint" style="margin-bottom:1rem">Con <strong>«Ninguna»</strong> la página no se publica. <strong>«Recomendaciones cercanas»</strong> usa los sitios (abajo, por idioma). <strong>«Restaurante propio»</strong> publica una ficha del restaurante del alojamiento (galería, carta en PDF y horario).</p>
                    <div class="form-grid">
                        <div class="field">
                            <label for="restauracion_type">Tipo de restauración</label>
                            <select id="restauracion_type" name="restauracion_type" data-rest-type>
                                <option value="none" @selected($restType === 'none')>Ninguna (ocultar página)</option>
                                <option value="restaurant" @selected($restType === 'restaurant')>Restaurante propio</option>
                                <option value="nearby" @selected($restType === 'nearby')>Recomendaciones cercanas</option>
                            </select>
                            @error('restauracion_type')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    {{-- Bloque del restaurante propio (compartido entre idiomas): galería + horario --}}
                    <div data-rest-mode="restaurant" @if($restType !== 'restaurant') hidden @endif style="margin-top:1.3rem">
                        <div class="ed-field">
                            <div class="ed-field__head">
                                <label>Galería del restaurante</label>
                                <span class="ed-field__hint">La <strong>1ª foto</strong> es la principal (sale junto a la descripción). Las demás van a la galería. Hasta 7 fotos. Arrastra para reordenar. Se guardan al instante e iguales en todos los idiomas.</span>
                            </div>
                            <div class="gallery-upload">
                                <label class="gallery-upload__drop">
                                    <input type="file" multiple accept="image/jpeg,image/png,image/webp" data-restgal-input>
                                    <span>📷 Subir fotos</span>
                                </label>
                                <span class="field__hint" data-restgal-count>{{ count($restGalleryItems) }}/7</span>
                            </div>
                            <div class="gallery" data-restgal></div>
                            <p class="gallery__empty" data-restgal-empty @if(count($restGalleryItems)) hidden @endif>Aún no has subido fotos.</p>
                        </div>

                        <div class="ed-field">
                            <div class="ed-field__head">
                                <label>Horario del restaurante</label>
                                <span class="ed-field__hint">Marca «Cerrado» o añade hasta 2 franjas por día (p. ej. 12:00–15:00 y 19:00–23:00). Igual en todos los idiomas; los días se traducen solos en la web.</span>
                            </div>
                            <div class="rest-hours">
                                <div class="rest-hours__default">
                                    <span class="rest-hours__name">Predeterminado</span>
                                    <div class="rest-hours__ranges">
                                        <span class="rest-hours__range">
                                            <input type="time" data-hdef="0"><span>–</span><input type="time" data-hdef="1">
                                        </span>
                                        <span class="rest-hours__range">
                                            <input type="time" data-hdef="2"><span>–</span><input type="time" data-hdef="3">
                                        </span>
                                    </div>
                                    <button type="button" class="btn btn--ghost btn--sm" data-hdef-apply>Aplicar a todos</button>
                                </div>
                                @foreach($restWeek as $dayKey => $dayLabel)
                                    @php
                                        $d = is_array($restHorario[$dayKey] ?? null) ? $restHorario[$dayKey] : [];
                                        $dClosed = ! empty($d['closed']);
                                        $dRanges = array_values(is_array($d['ranges'] ?? null) ? $d['ranges'] : []);
                                        $r0 = $dRanges[0] ?? [];
                                        $r1 = $dRanges[1] ?? [];
                                    @endphp
                                    <div class="rest-hours__day" data-hday>
                                        <span class="rest-hours__name">{{ $dayLabel }}</span>
                                        <label class="rest-hours__closed">
                                            <input type="checkbox" name="restaurante_horario[{{ $dayKey }}][closed]" value="1" data-hclosed @checked($dClosed)>
                                            <span>Cerrado</span>
                                        </label>
                                        <div class="rest-hours__ranges" data-hranges @if($dClosed) hidden @endif>
                                            <span class="rest-hours__range">
                                                <input type="time" name="restaurante_horario[{{ $dayKey }}][ranges][0][from]" value="{{ $r0['from'] ?? '' }}">
                                                <span>–</span>
                                                <input type="time" name="restaurante_horario[{{ $dayKey }}][ranges][0][to]" value="{{ $r0['to'] ?? '' }}">
                                            </span>
                                            <span class="rest-hours__range">
                                                <input type="time" name="restaurante_horario[{{ $dayKey }}][ranges][1][from]" value="{{ $r1['from'] ?? '' }}">
                                                <span>–</span>
                                                <input type="time" name="restaurante_horario[{{ $dayKey }}][ranges][1][to]" value="{{ $r1['to'] ?? '' }}">
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

            @endif

            {{-- Cabecera / logo --}}
            <div class="form-section ed-sec" data-sec="cabecera">
                <h2 class="form-section__title">Cabecera</h2>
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

                <div data-brand-pane="image" @if($lt !== 'image') hidden @endif>
                    <div class="form-grid">
                        <div class="field field--col-2">
                            @if($hotel->logoUrl())
                                <label>Logo actual</label>
                                <div style="margin-bottom:0.6rem">
                                    <img src="{{ $hotel->logoUrl() }}" alt="Logo {{ $hotel->nombre }}" style="max-height:60px;background:#fff;border:1px solid #e6e3da;border-radius:8px;padding:6px">
                                </div>
                            @endif
                            <label for="logo">Subir logo</label>
                            <input id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp">
                            <span class="field__hint">JPG, PNG o WebP (máx 4 MB). Se optimiza y convierte a WebP.</span>
                            @error('logo')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="logo_width">Ancho en el header (px)</label>
                            <input id="logo_width" name="logo_width" type="number" min="40" max="240" value="{{ old('logo_width', $hotel->logo_width ?: 130) }}">
                            <span class="field__hint">Entre 40 y 240. Recomendado 120-160. La altura se ajusta sola.</span>
                        </div>
                        <div class="field field--col-2">
                            @if($hotel->faviconUrl())
                                <label>Favicon actual</label>
                                <div style="margin-bottom:0.6rem">
                                    <img src="{{ $hotel->faviconUrl() }}" alt="Favicon" style="width:32px;height:32px;background:#fff;border:1px solid #e6e3da;border-radius:6px;padding:4px">
                                </div>
                            @endif
                            <label for="favicon">Icono del navegador (favicon)</label>
                            <input id="favicon" name="favicon" type="file" accept="image/jpeg,image/png,image/webp">
                            <span class="field__hint">Sube un icono cuadrado (1:1) del tamaño que sea. Se adapta y genera el favicon.ico de tu dominio (pestaña del navegador y al compartir).</span>
                            @error('favicon')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="field" style="margin-top:1rem">
                    <label for="nav_house_label">Etiqueta del menú equivalente a «La casa»</label>
                    <select id="nav_house_label" name="nav_house_label">
                        <option value="auto" @selected($navSel === 'auto')>Automático según tipo ({{ ucfirst($hotel->property_type ?? 'hotel') }})</option>
                        <option value="la_casa" @selected($navSel === 'la_casa')>La casa</option>
                        <option value="el_apartamento" @selected($navSel === 'el_apartamento')>El apartamento</option>
                        <option value="el_hotel" @selected($navSel === 'el_hotel')>El hotel</option>
                        <option value="la_casa_rural" @selected($navSel === 'la_casa_rural')>La casa rural</option>
                        <option value="el_alojamiento" @selected($navSel === 'el_alojamiento')>El alojamiento</option>
                    </select>
                    <span class="field__hint">Se traduce automáticamente a los 7 idiomas.</span>
                </div>
            </div>

            {{-- Botón de reserva --}}
            <div class="form-section ed-sec" data-sec="reserva">
                <h2 class="form-section__title">Botón de reserva</h2>
                <div class="form-grid">
                    <div class="field">
                        <label for="reservation_label">Texto del botón</label>
                        <select id="reservation_label" name="reservation_label">
                            <option value="disponibilidad" @selected(old('reservation_label', $hotel->reservation_label ?: 'disponibilidad') === 'disponibilidad')>DISPONIBILIDAD</option>
                            <option value="reservar" @selected(old('reservation_label', $hotel->reservation_label) === 'reservar')>RESERVAR</option>
                            <option value="custom" @selected(old('reservation_label', $hotel->reservation_label) === 'custom')>Otro (lo escribo yo)</option>
                        </select>
                        <span class="field__hint">«DISPONIBILIDAD» y «RESERVAR» se traducen solos. Con «Otro», escribe tu texto abajo.</span>
                    </div>
                    <div class="field field--col-2" data-res-custom-wrap hidden>
                        <label for="reservation_custom_text">Texto del botón (idioma por defecto)</label>
                        <input id="reservation_custom_text" type="text" maxlength="80" data-res-custom placeholder="Ej: Reserva tu estancia">
                        <span class="field__hint">Es el texto en tu idioma por defecto. Para los demás idiomas, ve a «Textos» y pulsa «Traducir a todos los idiomas» (o edítalos a mano).</span>
                    </div>
                    <div class="field">
                        <label for="reservation_mode">Comportamiento del botón</label>
                        <select id="reservation_mode" name="reservation_mode">
                            <option value="modal" @selected(old('reservation_mode', $hotel->reservation_mode ?: 'modal') === 'modal')>Abrir formulario de disponibilidad</option>
                            <option value="booking" @selected(old('reservation_mode', $hotel->reservation_mode) === 'booking')>Ir directo a la plataforma (Booking…)</option>
                            <option value="whatsapp" @selected(old('reservation_mode', $hotel->reservation_mode) === 'whatsapp')>Abrir WhatsApp del hotel</option>
                        </select>
                        <span class="field__hint">El formulario pide fechas y viajeros y abre la plataforma con la búsqueda hecha. Para WhatsApp, rellena el número en la sub-cabecera.</span>
                    </div>
                    <div class="field">
                        <label for="reservation_platform">Plataforma</label>
                        <select id="reservation_platform" name="reservation_platform">
                            @foreach($platforms as $val => $lbl)
                                <option value="{{ $val }}" @selected($resPlat === ($val ?: null))>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field field--col-2">
                        <label for="reservation_url">URL de reserva</label>
                        <input id="reservation_url" name="reservation_url" type="url" maxlength="500"
                               value="{{ old('reservation_url', $hotel->reservation_url) }}" placeholder="https://www.booking.com/hotel/...">
                        @error('reservation_url')<span class="field__error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <p class="field__hint">El botón abre la URL en una pestaña nueva con <code>rel="nofollow"</code>. Si eliges «Otro», el texto que escribas aquí se traduce a los demás idiomas desde la pestaña «Textos».</p>
            </div>

            {{-- Ubicación --}}
            <div class="form-section ed-sec" data-sec="ubicacion">
                <h2 class="form-section__title">Ubicación</h2>
                <div class="form-grid">
                    <div class="field field--col-2">
                        <label for="direccion">Dirección</label>
                        <input id="direccion" name="direccion" type="text" maxlength="255" value="{{ old('direccion', $shared->direccion) }}">
                    </div>
                    <div class="field">
                        <label for="ciudad">Ciudad</label>
                        <input id="ciudad" name="ciudad" type="text" maxlength="100" value="{{ old('ciudad', $shared->ciudad) }}">
                    </div>
                    <div class="field">
                        <label for="codigo_postal">Código postal</label>
                        <input id="codigo_postal" name="codigo_postal" type="text" maxlength="20" value="{{ old('codigo_postal', $shared->codigo_postal) }}">
                    </div>
                </div>
                @if($plan === 'premium')
                    <p class="field__hint">El mapa de la página de contacto se genera automáticamente con el nombre del alojamiento y la ciudad.</p>
                @endif
            </div>

            {{-- Galería (compartida entre idiomas; la 1ª foto es la portada/hero) --}}
            <div class="form-section ed-sec" data-sec="galeria">
                <h2 class="form-section__title">Galería</h2>
                <p class="field__hint">La primera foto es la <strong>portada</strong> (imagen del hero). Máximo {{ $galleryMax }} fotos. Las fotos son las mismas en todos los idiomas. Los cambios aquí se guardan al instante.</p>
                <div class="gallery-upload">
                    <label class="gallery-upload__drop">
                        <input type="file" multiple accept="image/jpeg,image/png,image/webp" data-gallery-input>
                        <span>📷 Subir fotos</span>
                    </label>
                    <span class="field__hint" data-gallery-count>{{ count($galleryItems) }}/{{ $galleryMax }}</span>
                </div>
                <div class="gallery" data-gallery></div>
                <p class="gallery__empty" data-gallery-empty @if(count($galleryItems)) hidden @endif>Aún no has subido fotos.</p>
            </div>
        </div>

        {{-- ===================== ZONA B · TEXTOS (por idioma) ===================== --}}
        <div class="editor-card" id="card-textos" style="display:none">

            <nav class="editor-tabs" role="tablist">
                @foreach($orderedLocales as $loc)
                    <button type="button" role="tab" class="editor-tab {{ $loc === $defaultLocale ? 'is-active' : '' }}"
                            data-tab="{{ $loc }}" aria-selected="{{ $loc === $defaultLocale ? 'true' : 'false' }}">
                        <img src="/img/flags/{{ $loc }}.svg" alt="" width="22" height="14">
                        <span>{{ $localeMeta[$loc]['native'] ?? strtoupper($loc) }}</span>
                    </button>
                @endforeach
            </nav>

            @if($aiAvailable && count($enabled) > 1)
                <div style="padding: 0 1.3rem" data-translate-block>
                    <div class="ai-card ai-card--translate" style="margin:1rem 0">
                        <div>
                            <strong>Traducir con IA</strong>
                            <p>Coge el contenido de <strong>{{ $localeMeta[$defaultLocale]['native'] ?? $defaultLocale }}</strong> (hero, destacados, características, descripción y SEO) y lo traduce a los idiomas que marques.</p>
                            <div data-translate-langs style="display:flex;flex-wrap:wrap;gap:.5rem;margin-top:.6rem">
                                @foreach($orderedLocales as $loc)
                                    @if($loc !== $defaultLocale)
                                        <label style="display:inline-flex;align-items:center;gap:.35rem;font-size:.85rem;font-weight:600;cursor:pointer;background:#fff;border:1px solid var(--line,#e6e9ef);border-radius:8px;padding:.28rem .6rem">
                                            <input type="checkbox" data-translate-lang value="{{ $loc }}" checked>
                                            <img src="/img/flags/{{ $loc }}.svg" alt="" width="20" height="13">
                                            {{ $localeMeta[$loc]['native'] ?? strtoupper($loc) }}
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <button type="button" class="btn btn--primary" data-translate-all>🌐 TRADUCIR TODO</button>
                    </div>
                    <div class="ai-progress" data-translate-progress hidden>
                        <div class="ai-progress__head">
                            <span class="ai-progress__pct" data-translate-pct>0%</span>
                            <span class="ai-progress__eta" data-translate-eta></span>
                        </div>
                        <div class="ai-progress__track"><span class="ai-progress__fill" data-translate-fill></span></div>
                        <p class="ai-progress__status" data-translate-status></p>
                    </div>
                </div>
            @endif

            @foreach($orderedLocales as $loc)
                @php $c = $byLocale[$loc]; @endphp
                <div class="editor-panel {{ $loc === $defaultLocale ? 'is-active' : '' }}" role="tabpanel" data-panel="{{ $loc }}">

                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Título del hero</label>
                            <span class="ed-field__hint">A la derecha, el tamaño en px (def. 36; súbelo si lo quieres más grande).</span>
                        </div>
                        <div class="ed-inline">
                            <input type="text" class="ed-inline__main" name="t[{{ $loc }}][hero_titulo]" data-field-hero-titulo="{{ $loc }}"
                                   value="{{ old('t.'.$loc.'.hero_titulo', $c->hero_titulo) }}" maxlength="200">
                            <input type="number" class="ed-inline__size" min="20" max="160" name="t[{{ $loc }}][hero_title_size]"
                                   data-size="title" data-size-loc="{{ $loc }}"
                                   value="{{ old('t.'.$loc.'.hero_title_size', $c->hero_title_size ?: 36) }}"
                                   placeholder="36" title="Tamaño del título (px)">
                        </div>
                    </div>

                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Subtítulo</label>
                            <span class="ed-field__hint">A la derecha, el tamaño en px (def. 16).</span>
                        </div>
                        <div class="ed-inline">
                            <input type="text" class="ed-inline__main" name="t[{{ $loc }}][hero_subtitulo]" data-field-hero-subtitulo="{{ $loc }}"
                                   value="{{ old('t.'.$loc.'.hero_subtitulo', $c->hero_subtitulo) }}" maxlength="300">
                            <input type="number" class="ed-inline__size" min="10" max="48" name="t[{{ $loc }}][hero_subtitle_size]"
                                   data-size="sub" data-size-loc="{{ $loc }}"
                                   value="{{ old('t.'.$loc.'.hero_subtitle_size', $c->hero_subtitle_size ?: 16) }}"
                                   placeholder="16" title="Tamaño del subtítulo (px)">
                        </div>
                    </div>

                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Texto del botón de reserva</label>
                            <span class="ed-field__hint">Solo se usa si en «Botón de reserva» eliges «Otro». Ej: «Reservar en Booking». Se traduce con el resto.</span>
                        </div>
                        <input type="text" name="t[{{ $loc }}][reservation_button_text]" data-field-reservation-button-text="{{ $loc }}"
                               value="{{ old('t.'.$loc.'.reservation_button_text', $c->reservation_button_text) }}" maxlength="80"
                               placeholder="Reservar en Booking">
                    </div>

                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Destacados del hero</label>
                            <span class="ed-field__hint">3-5, debajo del subtítulo. El icono se mantiene al traducir.</span>
                        </div>
                        @include('admin.hotels.web._feature-list', [
                            'name' => "t[$loc][hero_features]",
                            'listId' => "hero-features-$loc",
                            'type' => 'hero_features',
                            'rows' => $featRows(old('t.'.$loc.'.hero_features', $c->hero_features)),
                            'iconOptions' => $iconOptions,
                        ])
                    </div>

                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Características</label>
                            <span class="ed-field__hint">Las que quieras, con icono. Aparecen en la sección de servicios.</span>
                        </div>
                        @include('admin.hotels.web._feature-list', [
                            'name' => "t[$loc][features]",
                            'listId' => "features-$loc",
                            'type' => 'features',
                            'rows' => $featRows(old('t.'.$loc.'.features', $c->features)),
                            'iconOptions' => $iconOptions,
                        ])
                    </div>

                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Título de la sección «Acerca de este espacio»</label>
                            <span class="ed-field__hint">Por defecto «Acerca de este espacio». Se traduce.</span>
                        </div>
                        <input type="text" name="t[{{ $loc }}][about_title]" data-field-about-title="{{ $loc }}"
                               value="{{ old('t.'.$loc.'.about_title', $c->about_title) }}" maxlength="150"
                               placeholder="Acerca de este espacio">
                    </div>

                    @if($aiAvailable)
                        <div class="ed-field">
                            <div class="ed-field__head">
                                <label>Generar descripción con IA</label>
                                <span class="ed-field__hint">Pega la descripción de Booking u otra web y pulsa Regenerar: crea una versión original de 3 párrafos con negritas en {{ strtoupper($loc) }}, y la mete en el editor de abajo.</span>
                            </div>
                            <textarea data-regen-source="{{ $loc }}" rows="3" placeholder="Pega aquí la descripción del alojamiento (Booking, Airbnb, web…)"></textarea>
                            <button type="button" class="btn btn--secondary" data-regen-btn="{{ $loc }}" style="margin-top:0.5rem">✨ Regenerar con IA</button>
                        </div>
                    @endif

                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Descripción («Acerca de este espacio»)</label>
                            <span class="ed-field__hint">Negritas, cursivas, listas, enlaces. Se traduce manteniendo el formato.</span>
                        </div>
                        <div class="quill-wrap" data-quill-locale="{{ $loc }}"></div>
                        <textarea name="t[{{ $loc }}][descripcion]" data-field-descripcion="{{ $loc }}" hidden>{{ old('t.'.$loc.'.descripcion', $c->descripcion) }}</textarea>
                    </div>

                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Título de la sección «Preguntas frecuentes»</label>
                            <span class="ed-field__hint">Por defecto «Preguntas frecuentes». Se traduce.</span>
                        </div>
                        <input type="text" name="t[{{ $loc }}][faq_title]" data-field-faq-title="{{ $loc }}"
                               value="{{ old('t.'.$loc.'.faq_title', $c->faq_title) }}" maxlength="150" placeholder="Preguntas frecuentes">
                    </div>

                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Preguntas frecuentes</label>
                            <span class="ed-field__hint">Hasta 10. Al traducir se traducen pregunta y respuesta.</span>
                        </div>
                        @php $faqRows = (array) old('t.'.$loc.'.faq', $c->faq ?? []); @endphp
                        <div class="faq-list" id="faq-{{ $loc }}" data-faq-list data-faq-name="t[{{ $loc }}][faq]">
                            @foreach(($faqRows ?: [['q' => '', 'a' => '']]) as $i => $fq)
                                <div class="faq__row">
                                    <input type="text" name="t[{{ $loc }}][faq][{{ $i }}][q]"
                                           value="{{ is_array($fq) ? ($fq['q'] ?? '') : '' }}" placeholder="Pregunta" maxlength="300">
                                    <textarea name="t[{{ $loc }}][faq][{{ $i }}][a]" rows="2" placeholder="Respuesta" maxlength="2000">{{ is_array($fq) ? ($fq['a'] ?? '') : '' }}</textarea>
                                    <button type="button" class="faq__remove" aria-label="quitar">×</button>
                                </div>
                            @endforeach
                        </div>
                        <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
                            <button type="button" class="btn btn--ghost btn--sm" data-faq-add="faq-{{ $loc }}">+ Añadir pregunta</button>
                            <button type="button" class="btn btn--ghost btn--sm" data-faq-import="faq-{{ $loc }}">Importar JSON</button>
                        </div>
                    </div>

                    @if($plan === 'premium')
                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Título de la sección «Reseñas»</label>
                            <span class="ed-field__hint">Por defecto «Reseñas». Se traduce.</span>
                        </div>
                        <input type="text" name="t[{{ $loc }}][reviews_title]" data-field-reviews-title="{{ $loc }}"
                               value="{{ old('t.'.$loc.'.reviews_title', $c->reviews_title) }}" maxlength="150" placeholder="Reseñas">
                    </div>

                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Reseñas (hasta 9)</label>
                            <span class="ed-field__hint">Foto, nombre, fecha y valoración son iguales en todos los idiomas; solo el texto se traduce. La fecha se muestra en la web como «Hace X días/meses/años». Edítalas en el primer idioma y pulsa «Traducir».</span>
                        </div>
                        @php $revRows = (array) old('t.'.$loc.'.reviews', $c->reviews ?? []); @endphp
                        <div class="rev-list" id="reviews-{{ $loc }}" data-rev-list data-rev-name="t[{{ $loc }}][reviews]">
                            @foreach(($revRows ?: [[]]) as $i => $rv)
                                @php $rv = is_array($rv) ? $rv : []; @endphp
                                <div class="rev__row">
                                    <div class="rev__grid">
                                        <input type="url" data-rev-shared data-rev-field="photo" name="t[{{ $loc }}][reviews][{{ $i }}][photo]"
                                               value="{{ $rv['photo'] ?? '' }}" placeholder="URL de la foto (opcional)">
                                        <input type="text" data-rev-shared data-rev-field="name" name="t[{{ $loc }}][reviews][{{ $i }}][name]"
                                               value="{{ $rv['name'] ?? '' }}" placeholder="Nombre" maxlength="120">
                                        <input type="date" data-rev-shared data-rev-field="date" name="t[{{ $loc }}][reviews][{{ $i }}][date]"
                                               value="{{ $rv['date'] ?? '' }}" title="Fecha de la reseña (se mostrará como «Hace X…»)">
                                        <select data-rev-shared data-rev-field="rating" name="t[{{ $loc }}][reviews][{{ $i }}][rating]">
                                            @for($s = 5; $s >= 1; $s--)
                                                <option value="{{ $s }}" @selected((int) ($rv['rating'] ?? 5) === $s)>{{ $s }} ★</option>
                                            @endfor
                                        </select>
                                        <select data-rev-shared data-rev-field="source" name="t[{{ $loc }}][reviews][{{ $i }}][source]">
                                            <option value="" @selected(($rv['source'] ?? '') === '')>Fuente…</option>
                                            <option value="google" @selected(($rv['source'] ?? '') === 'google')>Google</option>
                                            <option value="booking" @selected(($rv['source'] ?? '') === 'booking')>Booking</option>
                                        </select>
                                    </div>
                                    <textarea data-rev-text name="t[{{ $loc }}][reviews][{{ $i }}][text]" rows="2"
                                              placeholder="Texto de la reseña" maxlength="2000">{{ $rv['text'] ?? '' }}</textarea>
                                    <button type="button" class="rev__remove" aria-label="quitar">×</button>
                                </div>
                            @endforeach
                        </div>
                        <div style="display:flex;gap:.5rem;flex-wrap:wrap">
                            <button type="button" class="btn btn--ghost btn--sm" data-rev-add="reviews-{{ $loc }}">+ Añadir reseña</button>
                            <button type="button" class="btn btn--ghost btn--sm" data-rev-import="reviews-{{ $loc }}">Importar JSON</button>
                        </div>
                    </div>
                    @endif

                    @if($plan === 'premium')
                    <div class="ed-field" data-fgroup="entorno">
                        <div class="ed-field__head">
                            <label>Título de la sección «El entorno»</label>
                            <span class="ed-field__hint">Por defecto «El entorno». Se traduce.</span>
                        </div>
                        <input type="text" name="t[{{ $loc }}][entorno_title]" data-field-entorno-title="{{ $loc }}"
                               value="{{ old('t.'.$loc.'.entorno_title', $c->entorno_title) }}" maxlength="150" placeholder="El entorno">
                    </div>
                    <div class="ed-field" data-fgroup="entorno">
                        <div class="ed-field__head">
                            <label>Subtítulo de «El entorno» (opcional)</label>
                            <span class="ed-field__hint">Si lo dejas vacío, no se muestra. Se traduce.</span>
                        </div>
                        <input type="text" name="t[{{ $loc }}][entorno_subtitle]" data-field-entorno-subtitle="{{ $loc }}"
                               value="{{ old('t.'.$loc.'.entorno_subtitle', $c->entorno_subtitle) }}" maxlength="300">
                    </div>
                    <div class="ed-field" data-fgroup="entorno">
                        <div class="ed-field__head">
                            <label>Lugares del entorno (hasta 6)</label>
                            <span class="ed-field__hint">Imagen (URL), título y descripción. La imagen es igual en todos los idiomas; el texto se traduce. Edítalos en el idioma por defecto y pulsa «Traducir».</span>
                        </div>
                        @php $entRows = (array) old('t.'.$loc.'.entorno', $c->entorno_items ?? []); @endphp
                        <div class="ent-list" id="entorno-{{ $loc }}" data-ent-list data-ent-name="t[{{ $loc }}][entorno]">
                            @foreach(($entRows ?: [[]]) as $i => $en)
                                @php $en = is_array($en) ? $en : []; @endphp
                                <div class="ent__row">
                                    <div class="ent__img">
                                        <div class="ent__preview" data-ent-preview>@if(!empty($en['image']))<img src="{{ $en['image'] }}" alt="">@endif</div>
                                        <input type="hidden" data-ent-field="image" name="t[{{ $loc }}][entorno][{{ $i }}][image]" value="{{ $en['image'] ?? '' }}">
                                        <label class="ent__upload"><input type="file" data-ent-image-input accept="image/jpeg,image/png,image/webp"><span>📷 Subir imagen</span></label>
                                        <button type="button" class="btn btn--ghost btn--sm" data-ent-gen title="Buscar imagen en Google por el título">✨ Generar</button>
                                        <input type="url" data-ent-url class="ed-imgurl" placeholder="o pega URL de imagen…">
                                    </div>
                                    <input type="text" data-ent-title name="t[{{ $loc }}][entorno][{{ $i }}][title]"
                                           value="{{ $en['title'] ?? '' }}" placeholder="Título (p. ej. El Acebo)" maxlength="150">
                                    <textarea data-ent-desc name="t[{{ $loc }}][entorno][{{ $i }}][description]" rows="2"
                                              placeholder="Descripción" maxlength="5000">{{ $en['description'] ?? '' }}</textarea>
                                    <button type="button" class="ent__remove" aria-label="quitar">×</button>
                                </div>
                            @endforeach
                        </div>
                        <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
                            <button type="button" class="btn btn--ghost btn--sm" data-ent-add="entorno-{{ $loc }}">+ Añadir lugar</button>
                            <button type="button" class="btn btn--ghost btn--sm" data-ent-import="entorno-{{ $loc }}">Importar JSON</button>
                        </div>
                    </div>
                    @endif

                    @if($plan === 'premium')
                    <div class="ed-field" data-fgroup="restauracion">
                        <div class="ed-field__head">
                            <label>Título de la página «Restauración»</label>
                            <span class="ed-field__hint">Por defecto según el tipo elegido. Se traduce.</span>
                        </div>
                        <input type="text" name="t[{{ $loc }}][restauracion_title]" data-field-restauracion-title="{{ $loc }}"
                               value="{{ old('t.'.$loc.'.restauracion_title', $c->restauracion_title) }}" maxlength="150" placeholder="Restauración">
                    </div>

                    {{-- ── Restaurante propio (por idioma): descripción + carta + PDF ── --}}
                    <div data-fgroup="restauracion" data-rest-mode="restaurant" @if($restType !== 'restaurant') hidden @endif>
                        <div class="ed-field">
                            <div class="ed-field__head">
                                <label>Descripción del restaurante</label>
                                <span class="ed-field__hint">Negritas, cursivas, listas, enlaces. Sale junto a la foto principal. Se edita por idioma.</span>
                            </div>
                            <div class="quill-wrap" data-quill-rest-locale="{{ $loc }}"></div>
                            <textarea name="t[{{ $loc }}][restaurante_descripcion]" data-field-rest-desc="{{ $loc }}" hidden>{{ old('t.'.$loc.'.restaurante_descripcion', $c->restaurante_descripcion) }}</textarea>
                        </div>
                        <div class="ed-field">
                            <div class="ed-field__head">
                                <label>Texto del botón de la carta</label>
                                <span class="ed-field__hint">Por defecto «Nuestra carta» (ya traducido). Cámbialo si quieres.</span>
                            </div>
                            <input type="text" name="t[{{ $loc }}][restaurante_carta_label]" data-field-rest-cartalabel="{{ $loc }}" maxlength="120"
                                   value="{{ old('t.'.$loc.'.restaurante_carta_label', $c->restaurante_carta_label) }}" placeholder="Nuestra carta">
                        </div>
                        <div class="ed-field">
                            <div class="ed-field__head">
                                <label>Carta en PDF</label>
                                <span class="ed-field__hint">Sube el PDF de la carta para este idioma. Si lo dejas vacío, se usa el del idioma por defecto.</span>
                            </div>
                            @php $cartaPdf = old('t.'.$loc.'.restaurante_carta_pdf', $c->restaurante_carta_pdf); @endphp
                            <div class="rest-pdf" data-rest-pdf data-loc="{{ $loc }}">
                                <input type="hidden" name="t[{{ $loc }}][restaurante_carta_pdf]" data-rest-pdf-field value="{{ $cartaPdf }}">
                                <label class="ent__upload"><input type="file" data-rest-pdf-input accept="application/pdf"><span>📄 Subir PDF</span></label>
                                <a href="{{ $cartaPdf ? $hotel->fileUrl($cartaPdf) : '#' }}" target="_blank" rel="noopener" class="rest-pdf__link" data-rest-pdf-link @unless($cartaPdf) hidden @endunless>Ver PDF actual</a>
                                <button type="button" class="rest-pdf__remove" data-rest-pdf-remove @unless($cartaPdf) hidden @endunless aria-label="quitar PDF">×</button>
                            </div>
                        </div>
                    </div>

                    {{-- ── Recomendaciones cercanas (por idioma): subtítulo + sitios ── --}}
                    <div data-fgroup="restauracion" data-rest-mode="nearby" @if($restType !== 'nearby') hidden @endif>
                    <div class="ed-field" data-fgroup="restauracion">
                        <div class="ed-field__head">
                            <label>Subtítulo de «Restauración» (opcional)</label>
                            <span class="ed-field__hint">Si lo dejas vacío, no se muestra. Se traduce.</span>
                        </div>
                        <input type="text" name="t[{{ $loc }}][restauracion_subtitle]" data-field-restauracion-subtitle="{{ $loc }}"
                               value="{{ old('t.'.$loc.'.restauracion_subtitle', $c->restauracion_subtitle) }}" maxlength="300">
                    </div>
                    <div class="ed-field" data-fgroup="restauracion">
                        <div class="ed-field__head">
                            <label>Sitios (hasta 30)</label>
                        </div>
                        @php $restRows = (array) old('t.'.$loc.'.restauracion', $c->restauracion_items ?? []); @endphp
                        <div class="rest-list" id="restauracion-{{ $loc }}" data-rest-list data-rest-name="t[{{ $loc }}][restauracion]">
                            @foreach(($restRows ?: [[]]) as $i => $re)
                                @php $re = is_array($re) ? $re : []; @endphp
                                <div class="rest__row">
                                    <div class="rest__top">
                                        <div class="ent__img">
                                            <div class="ent__preview" data-rest-preview>@if(!empty($re['image']))<img src="{{ $re['image'] }}" alt="">@endif</div>
                                            <input type="hidden" data-rest-field="image" name="t[{{ $loc }}][restauracion][{{ $i }}][image]" value="{{ $re['image'] ?? '' }}">
                                            <label class="ent__upload"><input type="file" data-rest-image-input accept="image/jpeg,image/png,image/webp"><span>📷 Subir imagen</span></label>
                                            <button type="button" class="btn btn--ghost btn--sm" data-rest-gen title="Buscar imagen en Google por el título">✨ Generar</button>
                                            <input type="url" data-rest-url class="ed-imgurl" placeholder="o pega URL de imagen…">
                                        </div>
                                        <input type="text" data-rest-tag name="t[{{ $loc }}][restauracion][{{ $i }}][tag]"
                                               value="{{ $re['tag'] ?? '' }}" placeholder="Etiqueta (p. ej. Desayuno)" maxlength="30">
                                    </div>
                                    <input type="text" data-rest-title name="t[{{ $loc }}][restauracion][{{ $i }}][title]"
                                           value="{{ $re['title'] ?? '' }}" placeholder="Título (p. ej. Restaurante La Era)" maxlength="150">
                                    <textarea data-rest-desc name="t[{{ $loc }}][restauracion][{{ $i }}][description]" rows="2"
                                              placeholder="Descripción" maxlength="5000">{{ $re['description'] ?? '' }}</textarea>
                                    <div class="rest__meta">
                                        <input type="text" data-rest-shared data-rest-field="hours" name="t[{{ $loc }}][restauracion][{{ $i }}][hours]" value="{{ $re['hours'] ?? '' }}" placeholder="Horario (8:00–10:30)" maxlength="80">
                                        <input type="text" data-rest-shared data-rest-field="price" name="t[{{ $loc }}][restauracion][{{ $i }}][price]" value="{{ $re['price'] ?? '' }}" placeholder="Precio (€€)" maxlength="40">
                                        <input type="text" data-rest-shared data-rest-field="distance" name="t[{{ $loc }}][restauracion][{{ $i }}][distance]" value="{{ $re['distance'] ?? '' }}" placeholder="Distancia (a 300 m)" maxlength="80">
                                        <input type="url" data-rest-shared data-rest-field="link" name="t[{{ $loc }}][restauracion][{{ $i }}][link]" value="{{ $re['link'] ?? '' }}" placeholder="Enlace (carta/reserva)" maxlength="500">
                                    </div>
                                    <button type="button" class="rest__remove" aria-label="quitar">×</button>
                                </div>
                            @endforeach
                        </div>
                        <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
                            <button type="button" class="btn btn--ghost btn--sm" data-rest-add="restauracion-{{ $loc }}">+ Añadir sitio</button>
                            <button type="button" class="btn btn--ghost btn--sm" data-rest-import="restauracion-{{ $loc }}">Importar JSON</button>
                        </div>
                    </div>
                    </div>{{-- /data-rest-mode=nearby --}}
                    @endif

                    @if($plan === 'premium')
                    <div class="ed-field" data-fgroup="rooms">
                        <div class="ed-field__head">
                            <label>Habitaciones</label>
                            <span class="ed-field__hint">De 1 a 3 fotos por habitación (la 1ª es la principal; arrastra o pulsa para subir, × para quitar), un título y un subtítulo. Las fotos son iguales en todos los idiomas; título y subtítulo se traducen.</span>
                        </div>
                        @php $roomRows = (array) old('t.'.$loc.'.rooms', $c->rooms_items ?? []); @endphp
                        <div class="rooms-list" id="rooms-{{ $loc }}" data-rooms-list data-rooms-name="t[{{ $loc }}][rooms]">
                            @foreach(($roomRows ?: [[]]) as $i => $rm)
                                @php $rm = is_array($rm) ? $rm : []; $rmPhotos = array_slice(array_values(array_filter((array) ($rm['photos'] ?? []))), 0, 3); @endphp
                                <div class="room2__row">
                                    <div class="room2__photos" data-room-photos>
                                        @foreach($rmPhotos as $p => $ph)
                                            <div class="room2__thumb{{ $p === 0 ? ' is-main' : '' }}">
                                                <img src="{{ $ph }}" alt="">
                                                <input type="hidden" name="t[{{ $loc }}][rooms][{{ $i }}][photos][]" value="{{ $ph }}">
                                                <button type="button" class="room2__photodel" data-room-photo-del aria-label="quitar">×</button>
                                                @if($p === 0)<span class="room2__main">Principal</span>@endif
                                            </div>
                                        @endforeach
                                        @if(count($rmPhotos) < 3)
                                            <label class="ent__upload room2__add"><input type="file" multiple data-room-photo-input accept="image/jpeg,image/png,image/webp"><span>📷 Añadir</span></label>
                                        @endif
                                    </div>
                                    <input type="text" data-room-title name="t[{{ $loc }}][rooms][{{ $i }}][title]" value="{{ $rm['title'] ?? '' }}" placeholder="Nombre de la habitación" maxlength="150">
                                    <textarea data-room-subtitle name="t[{{ $loc }}][rooms][{{ $i }}][subtitle]" rows="2" placeholder="Descripción de la habitación" maxlength="5000">{{ $rm['subtitle'] ?? '' }}</textarea>
                                    <button type="button" class="room2__remove" aria-label="quitar">×</button>
                                </div>
                            @endforeach
                        </div>
                        <div style="display:flex;gap:.5rem;flex-wrap:wrap">
                            <button type="button" class="btn btn--ghost btn--sm" data-room-add="rooms-{{ $loc }}">+ Añadir habitación</button>
                            <button type="button" class="btn btn--ghost btn--sm" data-room-import="rooms-{{ $loc }}">Importar JSON</button>
                        </div>
                    </div>
                    @endif

                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Título de la sección «Contacto y reservas»</label>
                            <span class="ed-field__hint">Por defecto «Contacto y reservas». Se traduce.</span>
                        </div>
                        <input type="text" name="t[{{ $loc }}][contact_title]" data-field-contact-title="{{ $loc }}"
                               value="{{ old('t.'.$loc.'.contact_title', $c->contact_title) }}" maxlength="150" placeholder="Contacto y reservas">
                    </div>

                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Subtítulo de «Contacto y reservas»</label>
                            <span class="ed-field__hint">Texto bajo el título de la sección/página de contacto. Se traduce.</span>
                        </div>
                        <input type="text" name="t[{{ $loc }}][contact_subtitle]" data-field-contact-subtitle="{{ $loc }}"
                               value="{{ old('t.'.$loc.'.contact_subtitle', $c->contact_subtitle) }}" maxlength="300">
                    </div>

                    <div class="ed-row">
                        <div class="ed-field">
                            <div class="ed-field__head"><label>Meta título (SEO)</label><span class="ed-field__hint">Máx 60</span></div>
                            <input type="text" name="t[{{ $loc }}][meta_title]" data-field-meta-title="{{ $loc }}"
                                   value="{{ old('t.'.$loc.'.meta_title', $c->meta_title) }}" maxlength="70">
                        </div>
                        <div class="ed-field">
                            <div class="ed-field__head"><label>Meta description (SEO)</label><span class="ed-field__hint">Máx 160</span></div>
                            <input type="text" name="t[{{ $loc }}][meta_description]" data-field-meta-description="{{ $loc }}"
                                   value="{{ old('t.'.$loc.'.meta_description', $c->meta_description) }}" maxlength="160">
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Imagen lateral de "Acerca de este espacio" (compartida en todos los idiomas) --}}
            <div class="form-section">
                <h2 class="form-section__title">Imagen de «Acerca de este espacio»</h2>
                <p class="field__hint">Foto del entorno o del alojamiento, se muestra a la derecha de la descripción. Es la misma en todos los idiomas.</p>
                @if($hotel->aboutImageUrl())
                    <div style="margin:0.6rem 0">
                        <img src="{{ $hotel->aboutImageUrl() }}" alt="" style="max-height:120px;border:1px solid #e6e3da;border-radius:8px">
                    </div>
                @endif
                <input type="file" name="about_image" accept="image/jpeg,image/png,image/webp">
                @error('about_image')<span class="field__error">{{ $message }}</span>@enderror
            </div>

        </div>

    </form>

    {{-- Modal: confirmar borrado de traducciones (se abre desde el enlace de la cabecera) --}}
    <div class="faq-modal" data-clear-modal hidden>
        <div class="faq-modal__box">
            <div class="faq-modal__head">
                <h3>Borrar traducciones</h3>
                <button type="button" class="faq-modal__close" data-clear-modal-close aria-label="Cerrar">×</button>
            </div>
            <p class="field__hint">Se borrará el contenido traducido de <strong>todos los idiomas excepto {{ strtoupper($hotel->idioma_default ?? 'es') }}</strong> (los inputs y textareas quedarán vacíos). El idioma principal no se toca. Esta acción no se puede deshacer.</p>
            <div class="faq-modal__foot">
                <button type="button" class="btn btn--ghost" data-clear-modal-close>Cancelar</button>
                <button type="button" class="btn btn--danger" data-clear-run>Sí, borrar traducciones</button>
            </div>
        </div>
    </div>

    {{-- Las habitaciones se editan en la pestaña «Habitaciones» como repetidor (fotos + título + subtítulo). --}}

    {{-- Modal: importar preguntas frecuentes desde JSON --}}
    <div class="faq-modal" data-faq-modal hidden>
        <div class="faq-modal__box">
            <div class="faq-modal__head">
                <h3>Importar preguntas (JSON)</h3>
                <button type="button" class="faq-modal__close" data-faq-modal-close aria-label="Cerrar">×</button>
            </div>
            <p class="field__hint">Pega un JSON con formato <code>[{"pregunta":"…","respuesta":"…"}, …]</code>. Se cargan en el idioma actual; los demás se rellenan al traducir.</p>
            <textarea data-faq-import-source rows="10" placeholder='[{"pregunta": "...", "respuesta": "..."}]'></textarea>
            <div class="faq-modal__foot">
                <button type="button" class="btn btn--ghost" data-faq-modal-close>Cancelar</button>
                <button type="button" class="btn btn--primary" data-faq-import-run>Importar preguntas</button>
            </div>
        </div>
    </div>

    {{-- Modal: importar destacados / características desde JSON --}}
    <div class="faq-modal" data-feat-modal hidden>
        <div class="faq-modal__box">
            <div class="faq-modal__head">
                <h3 data-feat-modal-title>Importar (JSON)</h3>
                <button type="button" class="faq-modal__close" data-feat-modal-close aria-label="Cerrar">×</button>
            </div>
            <p class="field__hint">Pega un JSON con formato <code>[{"icono":"…","texto":"…"}, …]</code>. Los iconos se ponen en todos los idiomas y el texto en el idioma actual.</p>
            <textarea data-feat-import-source rows="10" placeholder='[{"icono": "pool", "texto": "Piscina"}]'></textarea>
            <div class="faq-modal__foot">
                <button type="button" class="btn btn--ghost" data-feat-modal-close>Cancelar</button>
                <button type="button" class="btn btn--primary" data-feat-import-run>Importar</button>
            </div>
        </div>
    </div>

    {{-- Modal: importar lugares de "El entorno" desde JSON (título + descripción) --}}
    <div class="faq-modal" data-ent-modal hidden>
        <div class="faq-modal__box">
            <div class="faq-modal__head">
                <h3>Importar lugares del entorno (JSON)</h3>
                <button type="button" class="faq-modal__close" data-ent-modal-close aria-label="Cerrar">×</button>
            </div>
            <p class="field__hint">Pega un JSON con formato <code>[{"titulo":"…","descripcion":"…"}, …]</code>. Importa solo el título y la descripción; las imágenes las subes tú en cada lugar.</p>
            <textarea data-ent-import-source rows="10" placeholder='[{"titulo": "Playa de Merón", "descripcion": "..."}]'></textarea>
            <div class="faq-modal__foot">
                <button type="button" class="btn btn--ghost" data-ent-modal-close>Cancelar</button>
                <button type="button" class="btn btn--primary" data-ent-import-run>Importar lugares</button>
            </div>
        </div>
    </div>

    {{-- Modal: importar reseñas desde JSON --}}
    <div class="faq-modal" data-rev-modal hidden>
        <div class="faq-modal__box">
            <div class="faq-modal__head">
                <h3>Importar reseñas (JSON)</h3>
                <button type="button" class="faq-modal__close" data-rev-modal-close aria-label="Cerrar">×</button>
            </div>
            <p class="field__hint">Pega un JSON con formato <code>[{"nombre":"…","imagen":"…","fecha":"15/09/2025","puntuacion":"5","fuente":"Google","mensaje":"…"}, …]</code>. Importa hasta 9 reseñas en el idioma actual; el texto se traduce luego con «Traducir».</p>
            <textarea data-rev-import-source rows="10" placeholder='[{"nombre": "Rosalia Vitale", "imagen": "https://…", "fecha": "15/09/2025", "puntuacion": "5", "fuente": "Google", "mensaje": "…"}]'></textarea>
            <div class="faq-modal__foot">
                <button type="button" class="btn btn--ghost" data-rev-modal-close>Cancelar</button>
                <button type="button" class="btn btn--primary" data-rev-import-run>Importar reseñas</button>
            </div>
        </div>
    </div>

    {{-- Modal: importar habitaciones desde JSON --}}
    <div class="faq-modal" data-room-modal hidden>
        <div class="faq-modal__box">
            <div class="faq-modal__head">
                <h3>Importar habitaciones (JSON)</h3>
                <button type="button" class="faq-modal__close" data-room-modal-close aria-label="Cerrar">×</button>
            </div>
            <p class="field__hint">Pega un JSON con formato <code>[{"nombre":"…","descripcion":"…"}, …]</code>. Importa el nombre y la descripción en el idioma actual; las fotos las subes tú en cada habitación y el texto se traduce luego con «Traducir».</p>
            <textarea data-room-import-source rows="10" placeholder='[{"nombre": "Habitación matrimonial", "descripcion": "…"}]'></textarea>
            <div class="faq-modal__foot">
                <button type="button" class="btn btn--ghost" data-room-modal-close>Cancelar</button>
                <button type="button" class="btn btn--primary" data-room-import-run>Importar habitaciones</button>
            </div>
        </div>
    </div>

    {{-- Modal: importacion masiva (toda la web en un JSON, excepto opiniones) --}}
    <div class="faq-modal" data-mass-modal hidden>
        <div class="faq-modal__box">
            <div class="faq-modal__head">
                <h3>Importar toda la web (JSON)</h3>
                <button type="button" class="faq-modal__close" data-mass-modal-close aria-label="Cerrar">×</button>
            </div>
            <p class="field__hint">Pega un único JSON con toda la web (textos, destacados, servicios, FAQ, entorno, restauración y habitaciones). Se importa en el idioma actual ({{ strtoupper($defaultLocale ?? 'es') }}); luego pulsa «Traducir». Las imágenes por URL del entorno/restauración se descargan al guardar. <strong>Las opiniones se importan aparte.</strong> Tienes la estructura completa en <code>ejemplo.json</code> (raíz del proyecto).</p>
            <textarea data-mass-import-source rows="14" placeholder='{ "hero_titulo": "…", "servicios": [ … ], "habitaciones": [ … ] }'></textarea>
            <div class="faq-modal__foot">
                <button type="button" class="btn btn--ghost" data-mass-modal-close>Cancelar</button>
                <button type="button" class="btn btn--primary" data-mass-import-run>Importar todo</button>
            </div>
        </div>
    </div>

    {{-- Modal: importar sitios de "Restauración" desde JSON --}}
    <div class="faq-modal" data-rest-modal hidden>
        <div class="faq-modal__box">
            <div class="faq-modal__head">
                <h3>Importar sitios de restauración (JSON)</h3>
                <button type="button" class="faq-modal__close" data-rest-modal-close aria-label="Cerrar">×</button>
            </div>
            <p class="field__hint">Pega un JSON con <code>[{"titulo":"…","descripcion":"…","horario":"…","precio":"…","distancia":"…","enlace":"…"}, …]</code>. Las imágenes y la etiqueta las pones tú en cada sitio. El enlace solo se usa si es una URL (http…).</p>
            <textarea data-rest-import-source rows="10" placeholder='[{"titulo": "...", "descripcion": "...", "horario": "...", "precio": "€€", "distancia": "A 200 m", "enlace": ""}]'></textarea>
            <div class="faq-modal__foot">
                <button type="button" class="btn btn--ghost" data-rest-modal-close>Cancelar</button>
                <button type="button" class="btn btn--primary" data-rest-import-run>Importar sitios</button>
            </div>
        </div>
    </div>

    <style>
        .feat-list { display: flex; flex-direction: column; gap: 0.6rem; margin-bottom: 0.6rem; }
        .feat__row { display: flex; align-items: center; gap: 0.6rem; }
        .feat__preview { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; flex: 0 0 40px; border: 1px solid #e6e3da; border-radius: 8px; color: #6d7b43; background: #fafaf7; }
        .feat__preview svg { width: 22px; height: 22px; }
        .feat__row select { flex: 0 0 200px; max-width: 200px; }
        .feat__row input[type="text"] { flex: 1 1 auto; }
        .feat__remove { flex: 0 0 auto; width: 36px; height: 36px; border-radius: 8px; background: #f3f0ea; color: #9a3b3b; font-size: 1.2rem; line-height: 1; }
        .feat__remove:hover { background: #ecdede; }
        .btn--sm { padding: 0.45rem 0.9rem; font-size: 0.85rem; }

        /* Inputs numéricos y textareas del editor (mismo estilo que los de texto) */
        .ed-field input[type="number"],
        .ed-field textarea {
            width: 100%;
            padding: 0.7rem 0.9rem;
            border: 1px solid var(--line);
            border-radius: 6px;
            font-family: inherit;
            font-size: 0.95rem;
            color: inherit;
            background: #fff;
        }
        .ed-field textarea { resize: vertical; line-height: 1.55; min-height: 70px; }

        /* Fila título + tamaño (80% / 20%) */
        .ed-inline { display: flex; gap: 0.6rem; align-items: stretch; }
        .ed-inline__main { flex: 1 1 80%; min-width: 0; }
        .ed-inline__size { flex: 0 0 20%; max-width: 120px; }
        .ed-inline .ed-inline__main, .ed-inline .ed-inline__size { margin: 0; }
        .ed-field input[type="number"]:focus,
        .ed-field textarea:focus {
            outline: none;
            border-color: #0071c2;
            box-shadow: 0 0 0 3px rgba(0,113,194,0.1);
        }

        /* Filas de preguntas frecuentes */
        .faq-list { display: flex; flex-direction: column; gap: 0.7rem; margin-bottom: 0.6rem; }
        .faq__row {
            position: relative;
            padding: 0.85rem 2.8rem 0.85rem 0.85rem;
            border: 1px solid var(--line); border-radius: 8px; background: #fafaf7;
            display: flex; flex-direction: column; gap: 0.5rem;
        }
        .faq__remove {
            position: absolute; top: 0.6rem; right: 0.6rem;
            width: 30px; height: 30px; border-radius: 8px;
            background: #f3f0ea; color: #9a3b3b; font-size: 1.1rem; line-height: 1;
        }
        .faq__remove:hover { background: #ecdede; }

        /* Filas de reseñas */
        .rev-list { display: flex; flex-direction: column; gap: 0.7rem; margin-bottom: 0.6rem; }
        .rev__row {
            position: relative;
            padding: 0.85rem 2.8rem 0.85rem 0.85rem;
            border: 1px solid var(--line); border-radius: 8px; background: #fafaf7;
            display: flex; flex-direction: column; gap: 0.5rem;
        }
        .rev__grid { display: grid; grid-template-columns: 1.4fr 1fr 1fr 0.7fr 0.9fr; gap: 0.5rem; }
        @media (max-width: 760px) { .rev__grid { grid-template-columns: 1fr 1fr; } }
        .rev__remove {
            position: absolute; top: 0.6rem; right: 0.6rem;
            width: 30px; height: 30px; border-radius: 8px;
            background: #f3f0ea; color: #9a3b3b; font-size: 1.1rem; line-height: 1;
        }
        .rev__remove:hover { background: #ecdede; }

        /* Filas de "El entorno" */
        .ent-list { display: flex; flex-direction: column; gap: 0.7rem; margin-bottom: 0.6rem; }
        .ent__row {
            position: relative;
            padding: 0.85rem 2.8rem 0.85rem 0.85rem;
            border: 1px solid var(--line); border-radius: 8px; background: #fafaf7;
            display: flex; flex-direction: column; gap: 0.5rem;
        }
        .ent__remove {
            position: absolute; top: 0.6rem; right: 0.6rem;
            width: 30px; height: 30px; border-radius: 8px;
            background: #f3f0ea; color: #9a3b3b; font-size: 1.1rem; line-height: 1;
        }
        .ent__remove:hover { background: #ecdede; }
        .ent__img { display: flex; align-items: center; gap: 0.6rem; }
        .ent__preview { width: 84px; height: 52px; flex: 0 0 auto; border-radius: 6px; border: 1px solid var(--line); background: #f0ede6; overflow: hidden; }
        .ent__preview img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .ent__upload { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.5rem 0.85rem; border: 1px dashed var(--line); border-radius: 8px; cursor: pointer; font-size: 0.85rem; background: #fff; white-space: nowrap; }
        .ent__upload:hover { background: #f3f0ea; }
        .ent__upload input { display: none; }
        .ent__upload.is-drop { background: #e9f0e0; border-color: #6d7b43; color: #46532a; }
        .gallery-upload__drop.is-drop { background: #e9f0e0; outline: 2px dashed #6d7b43; outline-offset: 2px; border-radius: 8px; }

        /* Repetidor de Restauración */
        .rest-list { display: flex; flex-direction: column; gap: 0.8rem; margin-bottom: 0.6rem; }
        .rest__row { position: relative; padding: 0.9rem 2.8rem 0.9rem 0.9rem; border: 1px solid var(--line); border-radius: 8px; background: #fafaf7; display: flex; flex-direction: column; gap: 0.55rem; }
        .rest__top { display: flex; align-items: center; gap: 0.8rem; flex-wrap: wrap; }
        .rest__top [data-rest-tag] { flex: 0 0 auto; max-width: 220px; }
        .rest__meta { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 0.5rem; }
        @media (max-width: 760px) { .rest__meta { grid-template-columns: 1fr 1fr; } }
        .rest__remove { position: absolute; top: 0.6rem; right: 0.6rem; width: 30px; height: 30px; border-radius: 8px; background: #f3f0ea; color: #9a3b3b; font-size: 1.1rem; line-height: 1; }
        .rest__remove:hover { background: #ecdede; }

        /* Repetidor de Habitaciones (fotos 1-3 + título + subtítulo) */
        .rooms-list { display: flex; flex-direction: column; gap: 0.8rem; margin-bottom: 0.6rem; }
        .room2__row { position: relative; padding: 0.9rem 2.8rem 0.9rem 0.9rem; border: 1px solid var(--line); border-radius: 8px; background: #fafaf7; display: flex; flex-direction: column; gap: 0.55rem; }
        .room2__photos { display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center; }
        .room2__thumb { position: relative; width: 96px; height: 64px; border-radius: 6px; overflow: hidden; border: 1px solid var(--line); flex: 0 0 auto; }
        .room2__thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .room2__thumb.is-main { outline: 2px solid #6d7b43; outline-offset: -2px; }
        .room2__photodel { position: absolute; top: 2px; right: 2px; width: 22px; height: 22px; border-radius: 6px; background: rgba(20,22,28,.7); color: #fff; font-size: 0.95rem; line-height: 1; }
        .room2__main { position: absolute; bottom: 0; left: 0; right: 0; background: #6d7b43; color: #fff; font-size: 0.62rem; font-weight: 700; text-align: center; padding: 1px 0; }
        .room2__add { height: 64px; }
        .room2__remove { position: absolute; top: 0.6rem; right: 0.6rem; width: 30px; height: 30px; border-radius: 8px; background: #f3f0ea; color: #9a3b3b; font-size: 1.1rem; line-height: 1; }
        .room2__remove:hover { background: #ecdede; }

        /* Modal de importación de FAQ */
        .faq-modal {
            position: fixed; inset: 0; z-index: 300;
            display: flex; align-items: center; justify-content: center;
            background: rgba(15,17,21,0.5); padding: 1rem;
        }
        .faq-modal[hidden] { display: none; }
        .faq-modal__box {
            background: #fff; border-radius: 12px; width: 100%; max-width: 560px;
            max-height: 90vh; overflow: auto; padding: 1.4rem;
            box-shadow: 0 30px 80px -20px rgba(0,0,0,0.4);
        }
        .faq-modal__head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem; }
        .faq-modal__head h3 { margin: 0; font-size: 1.1rem; }
        .faq-modal__close { width: 34px; height: 34px; border-radius: 8px; font-size: 1.3rem; line-height: 1; background: #f3f0ea; }
        .faq-modal textarea {
            width: 100%; padding: 0.7rem 0.9rem; border: 1px solid var(--line); border-radius: 6px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.82rem; margin: 0.7rem 0;
        }
        .faq-modal__foot { display: flex; justify-content: flex-end; gap: 0.6rem; }

        /* Barra de progreso de la traducción */
        .ai-progress { margin: 1rem 0 0; padding: 0.85rem 1rem; background: #faf7ef; border: 1px solid #e6e0cd; border-radius: 10px; }
        .ai-progress__head { display: flex; align-items: baseline; justify-content: space-between; gap: 0.6rem; margin-bottom: 0.45rem; }
        .ai-progress__pct { font-size: 1.05rem; font-weight: 700; color: #6d7b43; letter-spacing: 0.5px; font-variant-numeric: tabular-nums; }
        .ai-progress__eta { font-size: 0.82rem; font-weight: 600; color: #c08545; font-variant-numeric: tabular-nums; }
        .ai-progress__track { height: 10px; background: #ede5cf; border-radius: 6px; overflow: hidden; }
        .ai-progress__fill { display: block; height: 100%; width: 0; background: linear-gradient(90deg, #6d7b43 0%, #94a865 100%); border-radius: 6px; transition: width 260ms ease; box-shadow: 0 0 0 1px rgba(109,123,67,0.15) inset; }
        .ai-progress__status { margin: 0.55rem 0 0; font-size: 0.85rem; color: var(--ink-mute, #5b6371); }

        /* Secciones planas dentro de la tarjeta (sin cajas redondeadas anidadas) */
        .editor-card .form-section {
            background: transparent;
            border: 0;
            border-radius: 0;
            border-bottom: 1px solid var(--line);
            padding: 1.4rem 1.6rem;
            margin: 0;
        }
        .editor-card .form-section:last-child { border-bottom: 0; }

        /* Galería: portada (1ª foto) + arrastre para reordenar */
        .gallery__cover {
            position: absolute; top: 6px; left: 6px;
            background: #6d7b43; color: #fff;
            font-size: 0.68rem; font-weight: 700; letter-spacing: 0.04em;
            padding: 3px 9px; border-radius: 20px;
            pointer-events: none;
        }
        .gallery__tile { cursor: grab; }
        .gallery__tile.is-dragging { opacity: 0.4; }

        @media (max-width: 640px) {
            .feat__row { flex-wrap: wrap; }
            .feat__row select, .feat__row input[type="text"] { flex: 1 1 100%; max-width: none; }
        }

        /* Pestañas de sección + guardado por pestaña */
        .ed-sectabs { display: flex; gap: 0.4rem; flex-wrap: wrap; margin: 0 0 1.2rem; }
        .ed-sectab {
            padding: 0.5rem 0.95rem; border-radius: 8px; font-size: 0.9rem; font-weight: 600;
            color: var(--ink-mute, #5b6371); background: #fff; border: 1px solid var(--line, #e6e3da);
            cursor: pointer; white-space: nowrap;
        }
        .ed-sectab:hover { background: #f3f0ea; }
        .ed-sectab.is-active { background: #20232a; color: #fff; border-color: #20232a; }
        .ed-sec:not(.is-active) { display: none !important; }
        #card-ajustes .form-section.ed-sec { border-bottom: 0; }
        .ed-savebar { display: flex; align-items: center; gap: 0.9rem; margin-top: 1.4rem; padding-top: 1rem; border-top: 1px dashed var(--line, #e6e3da); }
        .ed-savebar__status { font-size: 0.88rem; font-weight: 600; }
        .ed-savebar__status.is-ok { color: #246b3a; }
        .ed-savebar__status.is-err { color: #9a3b3b; }
        .ed-imgurl { width: 100%; margin-top: 0.4rem; font-size: 0.82rem; padding: 0.4rem 0.55rem; border: 1px solid #dcd8cf; border-radius: 7px; }
        .web-toast {
            position: fixed; left: 50%; bottom: 26px; transform: translateX(-50%) translateY(20px);
            background: #20232a; color: #fff; padding: 0.7rem 1.2rem; border-radius: 10px;
            font-size: 0.92rem; font-weight: 600; box-shadow: 0 16px 40px -14px rgba(0,0,0,0.6);
            opacity: 0; pointer-events: none; transition: opacity 220ms ease, transform 220ms ease; z-index: 200;
        }
        .web-toast.is-show { opacity: 1; transform: translateX(-50%) translateY(0); }
        .web-toast.is-err { background: #8c2b2b; }
        .lang-pick { display: flex; align-items: center; gap: 0.7rem; }
        .lang-pick__flag { border-radius: 4px; border: 1px solid var(--line, #e6e3da); flex: 0 0 auto; }
        .lang-pick select { flex: 1 1 auto; font-size: 1.05rem; padding: 0.6rem 0.8rem; }
        .ed-default-note { margin: 0 0 1rem; padding: 0.6rem 0.9rem; background: #fbf7ec; border: 1px solid #ecdfb8; border-radius: 8px; font-size: 0.85rem; color: #7a5e1e; }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

    <script @nonce>
    (function () {
        const ICON_SVGS = @json($iconSvgs);
        const ICON_OPTIONS = @json($iconOptions);
        const TRANSLATE_UNIT_URL = @json(route('admin.hotels.web.translateUnit', [$hotel, $plan]));
        const SRC = @json($defaultLocale);
        const LOCALES = @json(array_values($enabled));
        const LOCALE_META = @json($localeMeta);

        const token = () => document.querySelector('input[name="_token"]').value;
        const wrap = (inner) => inner
            ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + inner + '</svg>'
            : '';
        const esc = (s) => (s || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');

        // ---- Quill por idioma ----
        const quills = {};
        document.querySelectorAll('[data-quill-locale]').forEach((el) => {
            const loc = el.dataset.quillLocale;
            const hidden = document.querySelector('[data-field-descripcion="' + loc + '"]');
            const q = new Quill(el, { theme: 'snow', modules: { toolbar: [
                [{ 'header': [2, 3, false] }], ['bold', 'italic'],
                [{ 'list': 'ordered' }, { 'list': 'bullet' }], ['link'], ['clean'],
            ] } });
            if (hidden && hidden.value) q.root.innerHTML = hidden.value;
            q.on('text-change', () => { if (hidden) hidden.value = q.root.innerHTML; });
            quills[loc] = q;
        });

        // ---- Tabs idioma ----
        document.querySelectorAll('.editor-tab').forEach((btn) => {
            btn.addEventListener('click', () => {
                const tab = btn.dataset.tab;
                document.querySelectorAll('.editor-tab').forEach((b) => {
                    const on = b.dataset.tab === tab;
                    b.classList.toggle('is-active', on);
                    b.setAttribute('aria-selected', on ? 'true' : 'false');
                });
                document.querySelectorAll('.editor-panel').forEach((p) => p.classList.toggle('is-active', p.dataset.panel === tab));
            });
        });

        // ---- Características (icono + texto) ----
        const optionsHtml = (sel) => {
            let h = '<option value="">— icono —</option>';
            Object.keys(ICON_OPTIONS).forEach((k) => { h += '<option value="' + k + '"' + (k === sel ? ' selected' : '') + '>' + ICON_OPTIONS[k] + '</option>'; });
            return h;
        };
        // Construye el dropdown custom de icono (mismo HTML que el partial _feature-list).
        const buildIconselHtml = (name, idx, icon) => {
            icon = icon || '';
            const lbl = icon ? (ICON_OPTIONS[icon] || icon) : '— icono —';
            const svgBtn = icon ? (ICON_SVGS[icon] || '') : '';
            let menu = '<div class="ed-iconsel__item' + (icon === '' ? ' is-active' : '') + '" data-iconsel-item data-value="" role="option"><span data-iconsel-label>— icono —</span></div>';
            Object.keys(ICON_OPTIONS).forEach((k) => {
                const active = k === icon ? ' is-active' : '';
                menu += '<div class="ed-iconsel__item' + active + '" data-iconsel-item data-value="' + k + '" role="option">' + (ICON_SVGS[k] || '') + '<span data-iconsel-label>' + ICON_OPTIONS[k] + '</span></div>';
            });
            return '<div class="ed-iconsel" data-icon-select>' +
                '<select name="' + name + '[' + idx + '][icon]" data-feat-icon class="ed-iconsel__native">' + optionsHtml(icon) + '</select>' +
                '<button type="button" class="ed-iconsel__btn" data-iconsel-toggle>' +
                    '<span data-iconsel-btn-icon>' + svgBtn + '</span>' +
                    '<span class="ed-iconsel__btn-label" data-iconsel-btn-label>' + lbl + '</span>' +
                    '<svg class="ed-iconsel__btn-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>' +
                '</button>' +
                '<div class="ed-iconsel__menu" role="listbox">' + menu + '</div>' +
            '</div>';
        };
        const buildRow = (name, idx, icon, text) => {
            const row = document.createElement('div');
            row.className = 'feat__row';
            row.innerHTML =
                buildIconselHtml(name, idx, icon || '') +
                '<input type="text" name="' + name + '[' + idx + '][text]" value="' + esc(text) + '" placeholder="Texto a mostrar" maxlength="60">' +
                '<button type="button" class="feat__remove" aria-label="quitar">×</button>';
            return row;
        };
        // Devuelve TODAS las filas (incluidas las de texto vacío) para que la
        // traducción mantenga la misma estructura/índices en todos los idiomas.
        const readFeatures = (listEl) => Array.prototype.map.call(
            listEl.querySelectorAll('.feat__row'),
            (r) => ({
                icon: r.querySelector('[data-feat-icon]').value || null,
                text: r.querySelector('input[type="text"]').value.trim(),
            })
        );
        const setFeatures = (listEl, items) => {
            const name = listEl.getAttribute('data-feat-name');
            listEl.innerHTML = '';
            const list = (items && items.length) ? items : [{ icon: '', text: '' }];
            list.forEach((it, idx) => listEl.appendChild(buildRow(name, idx, it.icon || '', it.text || '')));
        };

        // El icono y la estructura (nº/orden de filas) se reflejan en TODOS los
        // idiomas; el texto es independiente (se rellena al traducir).
        const listsOfType = (type) => document.querySelectorAll('[data-feat-type="' + type + '"]');
        const rowIndex = (row) => Array.prototype.indexOf.call(row.parentNode.children, row);

        const setRowIcon = (list, index, icon) => {
            const row = list.querySelectorAll('.feat__row')[index];
            if (!row) return;
            const sel = row.querySelector('[data-feat-icon]');
            if (sel) sel.value = icon || '';
            // Sincronizar el dropdown custom (botón visible + item activo).
            const wrap2 = row.querySelector('.ed-iconsel');
            if (wrap2) {
                const lbl = icon ? (ICON_OPTIONS[icon] || icon) : '— icono —';
                const svgBtn = icon ? (ICON_SVGS[icon] || '') : '';
                const btn = wrap2.querySelector('[data-iconsel-toggle]');
                if (btn) {
                    const iEl = btn.querySelector('[data-iconsel-btn-icon]');
                    const lEl = btn.querySelector('[data-iconsel-btn-label]');
                    if (iEl) iEl.innerHTML = svgBtn;
                    if (lEl) lEl.textContent = lbl;
                }
                wrap2.querySelectorAll('.ed-iconsel__item').forEach((it) => it.classList.remove('is-active'));
                const act = wrap2.querySelector('[data-iconsel-item][data-value="' + (icon || '') + '"]');
                if (act) act.classList.add('is-active');
            }
        };
        const mirrorAddRow = (type) => listsOfType(type).forEach((list) => {
            const name = list.getAttribute('data-feat-name');
            list.appendChild(buildRow(name, list.querySelectorAll('.feat__row').length, '', ''));
        });
        const mirrorRemoveRow = (type, index) => listsOfType(type).forEach((list) => {
            const rows = list.querySelectorAll('.feat__row');
            if (rows[index]) rows[index].remove();
            if (!list.querySelectorAll('.feat__row').length) {
                list.appendChild(buildRow(list.getAttribute('data-feat-name'), 0, '', ''));
            }
        });
        const mirrorIcon = (type, index, icon) => listsOfType(type).forEach((list) => setRowIcon(list, index, icon));

        document.querySelectorAll('[data-feat-list]').forEach((list) => {
            list.addEventListener('change', (e) => {
                if (!e.target.matches('[data-feat-icon]')) return;
                mirrorIcon(list.getAttribute('data-feat-type'), rowIndex(e.target.closest('.feat__row')), e.target.value);
            });
            list.addEventListener('click', (e) => {
                if (!e.target.matches('.feat__remove')) return;
                mirrorRemoveRow(list.getAttribute('data-feat-type'), rowIndex(e.target.closest('.feat__row')));
            });
        });
        document.querySelectorAll('[data-feat-add-type]').forEach((btn) => {
            btn.addEventListener('click', () => mirrorAddRow(btn.getAttribute('data-feat-add-type')));
        });

        // Al cargar, alinea la estructura (iconos) de todos los idiomas a la del
        // idioma de origen, conservando el texto que cada idioma ya tenga por índice.
        const syncStructureFromSource = (type) => {
            const prefix = (type === 'hero_features' ? 'hero-features-' : 'features-');
            const source = document.getElementById(prefix + SRC);
            if (!source) return;
            const icons = Array.prototype.map.call(source.querySelectorAll('[data-feat-icon]'), (s) => s.value);
            listsOfType(type).forEach((list) => {
                if (list === source) return;
                const texts = Array.prototype.map.call(list.querySelectorAll('.feat__row input[type="text"]'), (i) => i.value);
                const name = list.getAttribute('data-feat-name');
                list.innerHTML = '';
                (icons.length ? icons : ['']).forEach((icon, idx) => list.appendChild(buildRow(name, idx, icon, texts[idx] || '')));
            });
        };
        syncStructureFromSource('hero_features');
        syncStructureFromSource('features');

        // ---- Cabecera: tipo de logo + preview + color mirror ----
        const panes = document.querySelectorAll('[data-brand-pane]');
        document.querySelectorAll('[data-brand-type]').forEach((r) => r.addEventListener('change', () => {
            panes.forEach((p) => { p.hidden = (p.getAttribute('data-brand-pane') !== r.value); });
        }));
        const brandPrev = document.querySelector('[data-brand-preview]');
        const brandIcon = document.querySelector('[data-brand-icon]');
        const brandIconColor = document.querySelector('[data-brand-iconcolor]');
        if (brandIcon && brandPrev) brandIcon.addEventListener('change', () => { brandPrev.innerHTML = wrap(ICON_SVGS[brandIcon.value] || ''); });
        if (brandIconColor && brandPrev) brandIconColor.addEventListener('input', () => { brandPrev.style.color = brandIconColor.value; });

        document.querySelectorAll('#web-form input[type="color"]').forEach((color) => {
            const text = document.querySelector('input[data-mirror="' + color.name + '"]');
            if (!text) return;
            color.addEventListener('input', () => { text.value = color.value; });
            text.addEventListener('input', () => {
                if (/^#[0-9a-fA-F]{6}$/.test(text.value)) { color.value = text.value; color.dispatchEvent(new Event('input')); }
            });
        });

        // ---- Traducir a todos los idiomas (campo a campo, con barra de progreso) ----
        const tbtn = document.querySelector('[data-translate-all]');
        const prog = document.querySelector('[data-translate-progress]');
        const progFill = document.querySelector('[data-translate-fill]');
        const progStatus = document.querySelector('[data-translate-status]');
        const progPct = document.querySelector('[data-translate-pct]');
        const progEta = document.querySelector('[data-translate-eta]');

        const FLAT_FIELDS = [
            { key: 'hero_titulo', sel: 'data-field-hero-titulo', label: 'título' },
            { key: 'hero_subtitulo', sel: 'data-field-hero-subtitulo', label: 'subtítulo' },
            { key: 'reservation_button_text', sel: 'data-field-reservation-button-text', label: 'botón de reserva' },
            { key: 'about_title', sel: 'data-field-about-title', label: 'título de «Acerca»' },
            { key: 'faq_title', sel: 'data-field-faq-title', label: 'título de FAQ' },
            { key: 'reviews_title', sel: 'data-field-reviews-title', label: 'título de reseñas' },
            { key: 'entorno_title', sel: 'data-field-entorno-title', label: 'título de el entorno' },
            { key: 'entorno_subtitle', sel: 'data-field-entorno-subtitle', label: 'subtítulo de el entorno' },
            { key: 'restauracion_title', sel: 'data-field-restauracion-title', label: 'título de restauración' },
            { key: 'restauracion_subtitle', sel: 'data-field-restauracion-subtitle', label: 'subtítulo de restauración' },
            { key: 'restaurante_carta_label', sel: 'data-field-rest-cartalabel', label: 'botón de la carta' },
            { key: 'contact_title', sel: 'data-field-contact-title', label: 'título de contacto' },
            { key: 'contact_subtitle', sel: 'data-field-contact-subtitle', label: 'subtítulo de contacto' },
            { key: 'meta_title', sel: 'data-field-meta-title', label: 'meta título' },
            { key: 'meta_description', sel: 'data-field-meta-description', label: 'meta descripción' },
        ];

        const callUnit = (target, texts, html) => fetch(TRANSLATE_UNIT_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token() },
            body: JSON.stringify({ source_locale: SRC, target_locale: target, texts: texts, html: html ? 1 : 0 }),
        }).then((r) => {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        }).then((j) => {
            if (j.error) throw new Error(j.error);
            return j.texts || {};
        });

        if (tbtn) {
            tbtn.addEventListener('click', async () => {
                const srcVal = (sel) => (document.querySelector('[' + sel + '="' + SRC + '"]') || {}).value || '';
                const srcFlat = {};
                FLAT_FIELDS.forEach((f) => { srcFlat[f.key] = srcVal(f.sel); });
                const srcDesc = quills[SRC] ? quills[SRC].root.innerHTML : '';
                const srcRestDesc = (document.querySelector('[data-field-rest-desc="' + SRC + '"]') || {}).value || '';
                const srcHero = readFeatures(document.getElementById('hero-features-' + SRC));
                const srcFeat = readFeatures(document.getElementById('features-' + SRC));
                const srcFaq = readFaq(document.getElementById('faq-' + SRC));
                const srcReviews = readReviews(document.getElementById('reviews-' + SRC));
                const srcEnt = readEntorno(document.getElementById('entorno-' + SRC));
                const srcRest = readRestauracion(document.getElementById('restauracion-' + SRC));
                const srcRooms = readRooms(document.getElementById('rooms-' + SRC));

                if (!srcFlat.hero_titulo && !srcDesc) { alert('Rellena al menos el título o la descripción en ' + SRC.toUpperCase() + '.'); return; }

                // Solo los idiomas marcados (nunca el idioma por defecto).
                const targets = Array.from(document.querySelectorAll('[data-translate-lang]:checked'))
                    .map((c) => c.value)
                    .filter((l) => l !== SRC);
                if (! targets.length) { alert('Marca al menos un idioma al que traducir.'); return; }

                // Alinea estructura (nº de filas, iconos, fotos y campos compartidos) en los
                // idiomas destino SIN borrar el texto ya traducido (lo conserva por posición).
                targets.forEach((t) => {
                    const hf = document.getElementById('hero-features-' + t);
                    if (hf) { const c = readFeatures(hf); setFeatures(hf, srcHero.map((i, k) => ({ icon: i.icon, text: (c[k] && c[k].text) || '' }))); }
                    const ff = document.getElementById('features-' + t);
                    if (ff) { const c = readFeatures(ff); setFeatures(ff, srcFeat.map((i, k) => ({ icon: i.icon, text: (c[k] && c[k].text) || '' }))); }
                    const fq = document.getElementById('faq-' + t);
                    if (fq) { const c = readFaq(fq); setFaq(fq, srcFaq.map((it, k) => ({ q: (c[k] && c[k].q) || '', a: (c[k] && c[k].a) || '' }))); }
                    const rv = document.getElementById('reviews-' + t);
                    if (rv) { const c = readReviews(rv); setReviews(rv, srcReviews.map((r, k) => ({ photo: r.photo, name: r.name, date: r.date, rating: r.rating, source: r.source, text: (c[k] && c[k].text) || '' }))); }
                    const enl = document.getElementById('entorno-' + t);
                    if (enl) { const c = readEntorno(enl); setEntorno(enl, srcEnt.map((e, k) => ({ image: e.image, title: (c[k] && c[k].title) || '', description: (c[k] && c[k].description) || '' }))); }
                    const rest = document.getElementById('restauracion-' + t);
                    if (rest) { const c = readRestauracion(rest); setRestauracion(rest, srcRest.map((re, k) => Object.assign({}, re, { title: (c[k] && c[k].title) || '', description: (c[k] && c[k].description) || '', tag: (c[k] && c[k].tag) || '' }))); }
                    const rms = document.getElementById('rooms-' + t);
                    if (rms) { const c = readRooms(rms); setRooms(rms, srcRooms.map((rm, k) => ({ photos: rm.photos, title: (c[k] && c[k].title) || '', subtitle: (c[k] && c[k].subtitle) || '' }))); }
                });

                // Cola de tareas: SOLO los campos que falten por traducir. Contamos total y hechos.
                const srcHasDesc = quills[SRC] ? quills[SRC].getText().trim() !== '' : false;
                const tasks = [];
                let totalFields = 0, alreadyDone = 0;
                const need = (has, filled) => { if (has) { totalFields++; if (filled) alreadyDone++; } return has && ! filled; };
                targets.forEach((t) => {
                    FLAT_FIELDS.forEach((f) => {
                        const el = document.querySelector('[' + f.sel + '="' + t + '"]');
                        if (need(!! srcFlat[f.key], !! (el && el.value.trim()))) tasks.push({ kind: 'flat', t: t, field: f });
                    });
                    const tDesc = quills[t] ? quills[t].getText().trim() : '';
                    if (need(srcHasDesc, tDesc !== '')) tasks.push({ kind: 'desc', t: t });
                    const tRestDesc = (document.querySelector('[data-field-rest-desc="' + t + '"]') || {}).value || '';
                    const srcHasRestDesc = srcRestDesc.replace(/<[^>]*>/g, '').trim() !== '';
                    if (need(srcHasRestDesc, tRestDesc.replace(/<[^>]*>/g, '').trim() !== '')) tasks.push({ kind: 'restdesc', t: t });
                    const tHero = readFeatures(document.getElementById('hero-features-' + t));
                    srcHero.forEach((it, i) => { if (need(!! it.text, !! (tHero[i] && tHero[i].text))) tasks.push({ kind: 'feat', list: 'hero-features-', label: 'destacado', t: t, i: i, text: it.text }); });
                    const tFeat = readFeatures(document.getElementById('features-' + t));
                    srcFeat.forEach((it, i) => { if (need(!! it.text, !! (tFeat[i] && tFeat[i].text))) tasks.push({ kind: 'feat', list: 'features-', label: 'característica', t: t, i: i, text: it.text }); });
                    const tFaq = readFaq(document.getElementById('faq-' + t));
                    srcFaq.forEach((it, i) => { if (need(!! (it.q || it.a), !! (tFaq[i] && tFaq[i].q))) tasks.push({ kind: 'faq', t: t, i: i, q: it.q, a: it.a }); });
                    const tRev = readReviews(document.getElementById('reviews-' + t));
                    srcReviews.forEach((it, i) => { if (need(!! it.text, !! (tRev[i] && tRev[i].text))) tasks.push({ kind: 'review', t: t, i: i, text: it.text }); });
                    const tEnt = readEntorno(document.getElementById('entorno-' + t));
                    srcEnt.forEach((it, i) => { if (need(!! (it.title || it.description), !! (tEnt[i] && tEnt[i].title))) tasks.push({ kind: 'entorno', t: t, i: i, title: it.title, description: it.description }); });
                    const tRest = readRestauracion(document.getElementById('restauracion-' + t));
                    srcRest.forEach((it, i) => { if (need(!! (it.title || it.description || it.tag), !! (tRest[i] && (tRest[i].title || tRest[i].tag)))) tasks.push({ kind: 'restauracion', t: t, i: i, title: it.title, description: it.description, tag: it.tag }); });
                    const tRoom = readRooms(document.getElementById('rooms-' + t));
                    srcRooms.forEach((it, i) => { if (need(!! (it.title || it.subtitle), !! (tRoom[i] && tRoom[i].title))) tasks.push({ kind: 'rooms', t: t, i: i, title: it.title, subtitle: it.subtitle }); });
                });

                if (! tasks.length) {
                    alert(totalFields > 0
                        ? ('✓ Todo está traducido: ' + totalFields + ' campos en ' + targets.length + ' idiomas. No hay nada pendiente.')
                        : ('No hay nada que traducir todavía. Rellena el contenido en ' + SRC.toUpperCase() + ' primero.'));
                    return;
                }
                if (! confirm('Campos traducibles: ' + totalFields + '\nYa traducidos: ' + alreadyDone + '\nPendientes: ' + tasks.length + '\n\n¿Traducir ahora los ' + tasks.length + ' que faltan? (los ya traducidos no se tocan)')) return;

                tbtn.disabled = true;
                const orig = tbtn.innerHTML;
                tbtn.innerHTML = 'Traduciendo…';
                if (prog) prog.hidden = false;

                let done = 0, errors = 0;
                const startTime = Date.now();
                const langName = (t) => (LOCALE_META[t] && LOCALE_META[t].native) || t.toUpperCase();
                const status = (msg) => { if (progStatus) progStatus.textContent = msg; };
                const formatEta = (ms) => {
                    const s = Math.max(0, Math.round(ms / 1000));
                    if (s < 60) return 'Faltan ~' + Math.max(1, s) + ' s';
                    const m = Math.floor(s / 60), sr = s % 60;
                    if (m < 60) return 'Faltan ~' + m + ' min' + (sr ? ' ' + sr + ' s' : '');
                    const h = Math.floor(m / 60), mr = m % 60;
                    return 'Faltan ~' + h + ' h ' + mr + ' min';
                };
                if (progPct) progPct.textContent = '0%';
                if (progEta) progEta.textContent = 'calculando…';
                if (progFill) progFill.style.width = '0%';
                const advance = () => {
                    done++;
                    const pct = Math.round(done / tasks.length * 100);
                    if (progFill) progFill.style.width = pct + '%';
                    if (progPct) progPct.textContent = pct + '%';
                    if (progEta) {
                        if (done >= tasks.length) {
                            progEta.textContent = '¡Listo!';
                        } else if (done >= 2) {
                            const elapsed = Date.now() - startTime;
                            const avg = elapsed / done;
                            const eta = avg * (tasks.length - done);
                            progEta.textContent = formatEta(eta);
                        }
                    }
                };

                for (const task of tasks) {
                    try {
                        if (task.kind === 'flat') {
                            status('Traduciendo ' + task.field.label + ' al ' + langName(task.t) + '…');
                            const out = await callUnit(task.t, { v: srcFlat[task.field.key] });
                            const el = document.querySelector('[' + task.field.sel + '="' + task.t + '"]'); if (el) el.value = out.v || '';
                        } else if (task.kind === 'desc') {
                            status('Traduciendo descripción al ' + langName(task.t) + '…');
                            const out = await callUnit(task.t, { v: srcDesc }, true);
                            if (quills[task.t]) {
                                quills[task.t].root.innerHTML = out.v || '';
                                const h = document.querySelector('[data-field-descripcion="' + task.t + '"]'); if (h) h.value = out.v || '';
                            }
                        } else if (task.kind === 'restdesc') {
                            status('Traduciendo descripción del restaurante al ' + langName(task.t) + '…');
                            const out = await callUnit(task.t, { v: srcRestDesc }, true);
                            const h = document.querySelector('[data-field-rest-desc="' + task.t + '"]'); if (h) h.value = out.v || '';
                            if (window.RQ && window.RQ[task.t]) window.RQ[task.t].root.innerHTML = out.v || '';
                        } else if (task.kind === 'feat') {
                            status('Traduciendo ' + task.label + ' ' + (task.i + 1) + ' al ' + langName(task.t) + '…');
                            const out = await callUnit(task.t, { v: task.text });
                            const list = document.getElementById(task.list + task.t);
                            const row = list && list.querySelectorAll('.feat__row')[task.i];
                            if (row) row.querySelector('input[type="text"]').value = out.v || '';
                        } else if (task.kind === 'faq') {
                            status('Traduciendo pregunta ' + (task.i + 1) + ' al ' + langName(task.t) + '…');
                            const out = await callUnit(task.t, { q: task.q, a: task.a });
                            const list = document.getElementById('faq-' + task.t);
                            const row = list && list.querySelectorAll('.faq__row')[task.i];
                            if (row) { row.querySelector('input').value = out.q || ''; row.querySelector('textarea').value = out.a || ''; }
                        } else if (task.kind === 'review') {
                            status('Traduciendo reseña ' + (task.i + 1) + ' al ' + langName(task.t) + '…');
                            const out = await callUnit(task.t, { v: task.text });
                            const list = document.getElementById('reviews-' + task.t);
                            const row = list && list.querySelectorAll('.rev__row')[task.i];
                            if (row) row.querySelector('[data-rev-text]').value = out.v || '';
                        } else if (task.kind === 'entorno') {
                            status('Traduciendo lugar ' + (task.i + 1) + ' al ' + langName(task.t) + '…');
                            const out = await callUnit(task.t, { title: task.title, description: task.description });
                            const list = document.getElementById('entorno-' + task.t);
                            const row = list && list.querySelectorAll('.ent__row')[task.i];
                            if (row) { row.querySelector('[data-ent-title]').value = out.title || ''; row.querySelector('[data-ent-desc]').value = out.description || ''; }
                        } else if (task.kind === 'restauracion') {
                            status('Traduciendo sitio ' + (task.i + 1) + ' al ' + langName(task.t) + '…');
                            const out = await callUnit(task.t, { title: task.title, description: task.description, tag: task.tag });
                            const list = document.getElementById('restauracion-' + task.t);
                            const row = list && list.querySelectorAll('.rest__row')[task.i];
                            if (row) { row.querySelector('[data-rest-title]').value = out.title || ''; row.querySelector('[data-rest-desc]').value = out.description || ''; const tg = row.querySelector('[data-rest-tag]'); if (tg) tg.value = out.tag || ''; }
                        } else if (task.kind === 'rooms') {
                            status('Traduciendo habitación ' + (task.i + 1) + ' al ' + langName(task.t) + '…');
                            const out = await callUnit(task.t, { title: task.title, subtitle: task.subtitle });
                            const list = document.getElementById('rooms-' + task.t);
                            const row = list && list.querySelectorAll('.room2__row')[task.i];
                            if (row) { row.querySelector('[data-room-title]').value = out.title || ''; row.querySelector('[data-room-subtitle]').value = out.subtitle || ''; }
                        }
                    } catch (e) { errors++; }
                    advance();
                }

                tbtn.disabled = false;
                tbtn.innerHTML = orig;
                // Guardamos automáticamente para que las traducciones queden persistidas
                // (si no, se quedan solo en el editor y la web pública no las ve).
                status(errors
                    ? ('Guardando… ' + errors + ' campo(s) fallaron: vuelve a pulsar «Traducir» y solo reintentará los que falten.')
                    : ('✓ Traducidos ' + done + ' campos. Guardando…'));
                if (typeof saveWeb === 'function') saveWeb();
            });
        }

        // ---- Borrar traducciones (todos los idiomas menos el principal) ----
        (function () {
            const modal = document.querySelector('[data-clear-modal]');
            const openBtn = document.querySelector('[data-clear-translations]');
            if (!modal || !openBtn) return;
            const CLEAR_URL = @json(route('admin.hotels.web.clearTranslations', [$hotel, $plan]));
            const close = () => { modal.hidden = true; };
            openBtn.addEventListener('click', () => { modal.hidden = false; });
            modal.querySelectorAll('[data-clear-modal-close]').forEach((b) => b.addEventListener('click', close));
            modal.addEventListener('click', (e) => { if (e.target === modal) close(); });
            document.addEventListener('keydown', (e) => { if (!modal.hidden && e.key === 'Escape') close(); });
            const runBtn = modal.querySelector('[data-clear-run]');
            runBtn.addEventListener('click', () => {
                runBtn.disabled = true; const orig = runBtn.textContent; runBtn.textContent = 'Borrando…';
                fetch(CLEAR_URL, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token() } })
                    .then((r) => r.json().then((j) => ({ ok: r.ok, j })))
                    .then(({ ok, j }) => {
                        if (ok && j.ok) { window.location.reload(); return; }
                        alert((j && j.error) || 'No se pudieron borrar las traducciones.');
                        runBtn.disabled = false; runBtn.textContent = orig;
                    })
                    .catch((e) => { alert('Error: ' + e.message); runBtn.disabled = false; runBtn.textContent = orig; });
            });
        })();

        // ---- Regenerar descripción con IA (desde texto pegado) ----
        const GEN_URL = @json(route('admin.hotels.web.generate', [$hotel, $plan]));
        document.querySelectorAll('[data-regen-btn]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const loc = btn.getAttribute('data-regen-btn');
                const ta = document.querySelector('[data-regen-source="' + loc + '"]');
                const src = ta ? ta.value.trim() : '';
                if (src.length < 20) { alert('Pega primero la descripción (al menos 20 caracteres).'); return; }
                btn.disabled = true; const orig = btn.innerHTML; btn.innerHTML = 'Generando...';
                fetch(GEN_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token() },
                    body: JSON.stringify({ source: src, locale: loc }),
                })
                .then((r) => r.json())
                .then((j) => {
                    if (j.error) { alert('Error: ' + j.error); return; }
                    if (j.descripcion && quills[loc]) {
                        quills[loc].root.innerHTML = j.descripcion;
                        const h = document.querySelector('[data-field-descripcion="' + loc + '"]'); if (h) h.value = j.descripcion;
                    }
                })
                .catch((e) => alert('Error: ' + e.message))
                .finally(() => { btn.disabled = false; btn.innerHTML = orig; });
            });
        });

        // ---- Galería (subir / borrar / reordenar arrastrando) ----
        const GAL = {
            max: {{ $galleryMax }},
            upload: @json(route('admin.hotels.web.gallery.upload', [$hotel, $plan])),
            del: @json(route('admin.hotels.web.gallery.delete', [$hotel, $plan])),
            order: @json(route('admin.hotels.web.gallery.order', [$hotel, $plan])),
        };
        const galWrap = document.querySelector('[data-gallery]');
        const galEmpty = document.querySelector('[data-gallery-empty]');
        const galCount = document.querySelector('[data-gallery-count]');
        const galInput = document.querySelector('[data-gallery-input]');
        const jsonHeaders = () => ({ 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token() });

        const renderGallery = (items) => {
            items = items || [];
            if (galCount) galCount.textContent = items.length + '/' + GAL.max;
            if (galEmpty) galEmpty.hidden = items.length > 0;
            if (!galWrap) return;
            galWrap.innerHTML = items.map((it, idx) =>
                '<div class="gallery__tile" draggable="true" data-path="' + esc(it.path) + '">' +
                '<img src="' + esc(it.url) + '" alt="" loading="lazy" draggable="false">' +
                (idx === 0 ? '<span class="gallery__cover">Portada</span>' : '') +
                '<button type="button" class="gallery__remove" data-gallery-remove aria-label="eliminar">×</button>' +
                '</div>'
            ).join('');
        };

        // Subir: ordena por nombre (001, 002…), sube por lotes (evita superar los
        // límites del servidor) y maneja respuestas que no sean JSON sin romper.
        if (galInput) {
            const naturalSort = (a, b) => a.name.localeCompare(b.name, undefined, { numeric: true, sensitivity: 'base' });
            const uploadFiles = (fileList) => {
                let files = Array.prototype.slice.call(fileList)
                    .filter((f) => /^image\//.test(f.type) || /\.(jpe?g|png|webp)$/i.test(f.name));
                if (!files.length) return;
                files.sort(naturalSort); // mantener el orden por número de archivo
                const CHUNK = 4;
                const chunks = [];
                for (let i = 0; i < files.length; i += CHUNK) chunks.push(files.slice(i, i + CHUNK));
                galInput.disabled = true;
                const done = () => { galInput.disabled = false; galInput.value = ''; };
                const sendChunk = (idx) => {
                    if (idx >= chunks.length) { done(); return; }
                    const fd = new FormData();
                    chunks[idx].forEach((f) => fd.append('files[]', f));
                    fetch(GAL.upload, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token() }, body: fd })
                        .then((r) => r.text().then((txt) => {
                            let j;
                            try { j = JSON.parse(txt); }
                            catch (e) { throw new Error(r.status === 413 ? 'Las fotos pesan demasiado; prueba con menos de golpe.' : ('El servidor respondió con un error (' + r.status + '). Inténtalo de nuevo.')); }
                            return j;
                        }))
                        .then((j) => {
                            if (j.gallery) renderGallery(j.gallery);
                            if (j.error) { alert(j.error); done(); return; }
                            sendChunk(idx + 1);
                        })
                        .catch((e) => { done(); alert('Error al subir: ' + e.message); });
                };
                sendChunk(0);
            };

            galInput.addEventListener('change', () => uploadFiles(galInput.files));

            // Arrastrar y soltar fotos sobre el botón "Subir fotos".
            const galDrop = galInput.closest('.gallery-upload__drop');
            if (galDrop) {
                galDrop.addEventListener('dragover', (e) => { e.preventDefault(); galDrop.classList.add('is-drop'); });
                galDrop.addEventListener('dragleave', () => galDrop.classList.remove('is-drop'));
                galDrop.addEventListener('drop', (e) => {
                    e.preventDefault();
                    galDrop.classList.remove('is-drop');
                    const files = e.dataTransfer && e.dataTransfer.files;
                    if (files && files.length) uploadFiles(files);
                });
            }
        }

        if (galWrap) {
            // Borrar
            galWrap.addEventListener('click', (e) => {
                if (!e.target.closest('[data-gallery-remove]')) return;
                const tile = e.target.closest('.gallery__tile');
                if (!tile || !confirm('¿Eliminar esta foto?')) return;
                fetch(GAL.del, { method: 'DELETE', headers: jsonHeaders(), body: JSON.stringify({ path: tile.getAttribute('data-path') }) })
                    .then((r) => r.json()).then((j) => { if (j.gallery) renderGallery(j.gallery); })
                    .catch((e) => alert('Error: ' + e.message));
            });

            // Reordenar arrastrando (la 1ª foto queda como portada/hero)
            let dragEl = null;
            galWrap.addEventListener('dragstart', (e) => {
                const tile = e.target.closest('.gallery__tile');
                if (!tile) return;
                dragEl = tile;
                tile.classList.add('is-dragging');
                e.dataTransfer.effectAllowed = 'move';
            });
            galWrap.addEventListener('dragover', (e) => {
                e.preventDefault();
                const target = e.target.closest('.gallery__tile');
                if (!target || !dragEl || target === dragEl) return;
                const tiles = Array.prototype.slice.call(galWrap.querySelectorAll('.gallery__tile'));
                if (tiles.indexOf(dragEl) < tiles.indexOf(target)) target.after(dragEl);
                else target.before(dragEl);
            });
            galWrap.addEventListener('dragend', () => {
                if (!dragEl) return;
                dragEl.classList.remove('is-dragging');
                dragEl = null;
                // Marca la portada (1ª foto) al vuelo y persiste el nuevo orden
                galWrap.querySelectorAll('.gallery__cover').forEach((b) => b.remove());
                const first = galWrap.querySelector('.gallery__tile');
                if (first) first.insertAdjacentHTML('afterbegin', '<span class="gallery__cover">Portada</span>');
                const paths = Array.prototype.map.call(galWrap.querySelectorAll('.gallery__tile'), (t) => t.getAttribute('data-path'));
                fetch(GAL.order, { method: 'POST', headers: jsonHeaders(), body: JSON.stringify({ paths: paths }) })
                    .then((r) => r.json()).then((j) => { if (j.gallery) renderGallery(j.gallery); })
                    .catch((e) => alert('Error: ' + e.message));
            });
        }

        renderGallery(@json($galleryItems));

        // ---- Preguntas frecuentes (repetidor por idioma) ----
        const buildFaqRow = (name, idx, q, a) => {
            const row = document.createElement('div');
            row.className = 'faq__row';
            row.innerHTML =
                '<input type="text" name="' + name + '[' + idx + '][q]" value="' + esc(q) + '" placeholder="Pregunta" maxlength="300">' +
                '<textarea name="' + name + '[' + idx + '][a]" rows="2" placeholder="Respuesta" maxlength="2000">' + esc(a) + '</textarea>' +
                '<button type="button" class="faq__remove" aria-label="quitar">×</button>';
            return row;
        };
        const readFaq = (listEl) => listEl ? Array.prototype.map.call(listEl.querySelectorAll('.faq__row'), (r) => ({
            q: r.querySelector('input').value.trim(),
            a: r.querySelector('textarea').value.trim(),
        })) : [];
        const setFaq = (listEl, items) => {
            const name = listEl.getAttribute('data-faq-name');
            listEl.innerHTML = '';
            const list = (items && items.length) ? items : [{ q: '', a: '' }];
            list.forEach((it, idx) => listEl.appendChild(buildFaqRow(name, idx, it.q || '', it.a || '')));
        };
        // El nº/orden de preguntas se refleja en TODOS los idiomas; el texto es por idioma.
        const faqLists = () => document.querySelectorAll('[data-faq-list]');
        const faqRowIndex = (row) => Array.prototype.indexOf.call(row.parentNode.children, row);
        const mirrorAddFaq = () => faqLists().forEach((list) => {
            list.appendChild(buildFaqRow(list.getAttribute('data-faq-name'), list.querySelectorAll('.faq__row').length, '', ''));
        });
        const mirrorRemoveFaq = (index) => faqLists().forEach((list) => {
            const rows = list.querySelectorAll('.faq__row');
            if (rows[index]) rows[index].remove();
            if (!list.querySelectorAll('.faq__row').length) {
                list.appendChild(buildFaqRow(list.getAttribute('data-faq-name'), 0, '', ''));
            }
        });
        faqLists().forEach((list) => {
            list.addEventListener('click', (e) => {
                if (!e.target.matches('.faq__remove')) return;
                mirrorRemoveFaq(faqRowIndex(e.target.closest('.faq__row')));
            });
        });
        document.querySelectorAll('[data-faq-add]').forEach((btn) => {
            btn.addEventListener('click', () => mirrorAddFaq());
        });

        // Al cargar, alinea el nº de preguntas de todos los idiomas al del origen,
        // conservando el texto que cada idioma ya tenga por índice.
        (function () {
            const source = document.getElementById('faq-' + SRC);
            if (!source) return;
            const count = source.querySelectorAll('.faq__row').length;
            faqLists().forEach((list) => {
                if (list === source) return;
                const data = Array.prototype.map.call(list.querySelectorAll('.faq__row'), (r) => ({
                    q: r.querySelector('input').value, a: r.querySelector('textarea').value,
                }));
                const name = list.getAttribute('data-faq-name');
                list.innerHTML = '';
                for (let i = 0; i < Math.max(count, 1); i++) {
                    const d = data[i] || { q: '', a: '' };
                    list.appendChild(buildFaqRow(name, i, d.q, d.a));
                }
            });
        })();

        // Importar preguntas frecuentes desde JSON
        (function () {
            const modal = document.querySelector('[data-faq-modal]');
            if (!modal) return;
            const ta = modal.querySelector('[data-faq-import-source]');
            let targetId = null;
            const closeModal = () => { modal.hidden = true; targetId = null; };
            document.querySelectorAll('[data-faq-import]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    targetId = btn.getAttribute('data-faq-import');
                    ta.value = '';
                    modal.hidden = false;
                    ta.focus();
                });
            });
            modal.querySelectorAll('[data-faq-modal-close]').forEach((b) => b.addEventListener('click', closeModal));
            modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', (e) => { if (!modal.hidden && e.key === 'Escape') closeModal(); });
            modal.querySelector('[data-faq-import-run]').addEventListener('click', () => {
                let data;
                try { data = JSON.parse(ta.value); } catch (err) { alert('JSON no válido: ' + err.message); return; }
                if (!Array.isArray(data)) { alert('El JSON debe ser una lista [ … ].'); return; }
                let items = data.map((it) => ({
                    q: String((it && (it.pregunta ?? it.q ?? it.question)) || '').trim(),
                    a: String((it && (it.respuesta ?? it.a ?? it.answer)) || '').trim(),
                })).filter((it) => it.q !== '');
                if (!items.length) { alert('No se encontraron preguntas en el JSON.'); return; }
                if (items.length > 10) items = items.slice(0, 10);
                const target = document.getElementById(targetId);
                if (target) setFaq(target, items);
                // Mismo nº de filas (vacías) en los demás idiomas; se traducen luego.
                faqLists().forEach((list) => { if (list !== target) setFaq(list, items.map(() => ({ q: '', a: '' }))); });
                closeModal();
            });
        })();

        // ---- Reseñas (repetidor por idioma; foto/nombre/fecha/valoración iguales en todos, texto por idioma) ----
        const revRatingOptions = (sel) => {
            let h = '';
            for (let s = 5; s >= 1; s--) h += '<option value="' + s + '"' + (parseInt(sel, 10) === s ? ' selected' : '') + '>' + s + ' ★</option>';
            return h;
        };
        const revSourceOptions = (sel) => {
            const o = (v, l) => '<option value="' + v + '"' + ((sel || '') === v ? ' selected' : '') + '>' + l + '</option>';
            return o('', 'Fuente…') + o('google', 'Google') + o('booking', 'Booking');
        };
        const buildRevRow = (name, idx, rv) => {
            rv = rv || {};
            const row = document.createElement('div');
            row.className = 'rev__row';
            row.innerHTML =
                '<div class="rev__grid">' +
                '<input type="url" data-rev-shared data-rev-field="photo" name="' + name + '[' + idx + '][photo]" value="' + esc(rv.photo) + '" placeholder="URL de la foto (opcional)">' +
                '<input type="text" data-rev-shared data-rev-field="name" name="' + name + '[' + idx + '][name]" value="' + esc(rv.name) + '" placeholder="Nombre" maxlength="120">' +
                '<input type="date" data-rev-shared data-rev-field="date" name="' + name + '[' + idx + '][date]" value="' + esc(rv.date) + '" title="Fecha de la reseña (se mostrará como «Hace X…»)">' +
                '<select data-rev-shared data-rev-field="rating" name="' + name + '[' + idx + '][rating]">' + revRatingOptions(rv.rating || 5) + '</select>' +
                '<select data-rev-shared data-rev-field="source" name="' + name + '[' + idx + '][source]">' + revSourceOptions(rv.source || '') + '</select>' +
                '</div>' +
                '<textarea data-rev-text name="' + name + '[' + idx + '][text]" rows="2" placeholder="Texto de la reseña" maxlength="2000">' + esc(rv.text) + '</textarea>' +
                '<button type="button" class="rev__remove" aria-label="quitar">×</button>';
            return row;
        };
        const readReviews = (listEl) => listEl ? Array.prototype.map.call(listEl.querySelectorAll('.rev__row'), (r) => ({
            photo: r.querySelector('[data-rev-field="photo"]').value.trim(),
            name: r.querySelector('[data-rev-field="name"]').value.trim(),
            date: r.querySelector('[data-rev-field="date"]').value.trim(),
            rating: parseInt(r.querySelector('[data-rev-field="rating"]').value, 10) || 5,
            source: (r.querySelector('[data-rev-field="source"]') || {}).value || '',
            text: r.querySelector('[data-rev-text]').value.trim(),
        })) : [];
        const setReviews = (listEl, items) => {
            const name = listEl.getAttribute('data-rev-name');
            listEl.innerHTML = '';
            ((items && items.length) ? items : [{}]).forEach((rv, idx) => listEl.appendChild(buildRevRow(name, idx, rv)));
        };
        const revLists = () => document.querySelectorAll('[data-rev-list]');
        const revRowIndex = (row) => Array.prototype.indexOf.call(row.parentNode.children, row);
        const REV_MAX = 9;
        const mirrorAddRev = () => revLists().forEach((list) => {
            if (list.querySelectorAll('.rev__row').length >= REV_MAX) return;
            list.appendChild(buildRevRow(list.getAttribute('data-rev-name'), list.querySelectorAll('.rev__row').length, {}));
        });
        const mirrorRemoveRev = (index) => revLists().forEach((list) => {
            const rows = list.querySelectorAll('.rev__row');
            if (rows[index]) rows[index].remove();
            if (!list.querySelectorAll('.rev__row').length) list.appendChild(buildRevRow(list.getAttribute('data-rev-name'), 0, {}));
        });
        // Espeja foto/nombre/fecha/valoración a la misma fila de todos los idiomas (el texto NO).
        const mirrorRevShared = (index, field, value) => revLists().forEach((list) => {
            const row = list.querySelectorAll('.rev__row')[index];
            if (!row) return;
            const el = row.querySelector('[data-rev-field="' + field + '"]');
            if (el) el.value = value;
        });
        const onRevShared = (e) => {
            if (!e.target.matches('[data-rev-shared]')) return;
            mirrorRevShared(revRowIndex(e.target.closest('.rev__row')), e.target.getAttribute('data-rev-field'), e.target.value);
        };
        revLists().forEach((list) => {
            list.addEventListener('input', onRevShared);
            list.addEventListener('change', onRevShared);
            list.addEventListener('click', (e) => {
                if (e.target.matches('.rev__remove')) mirrorRemoveRev(revRowIndex(e.target.closest('.rev__row')));
            });
        });
        document.querySelectorAll('[data-rev-add]').forEach((btn) => btn.addEventListener('click', () => mirrorAddRev()));
        // Al cargar, alinea los campos compartidos de todos los idiomas al del origen, conservando cada texto.
        (function () {
            const source = document.getElementById('reviews-' + SRC);
            if (!source) return;
            const src = readReviews(source);
            revLists().forEach((list) => {
                if (list === source) return;
                const texts = Array.prototype.map.call(list.querySelectorAll('[data-rev-text]'), (t) => t.value);
                setReviews(list, src.map((rv, i) => ({ photo: rv.photo, name: rv.name, date: rv.date, rating: rv.rating, source: rv.source, text: texts[i] || '' })));
            });
        })();

        // Importar reseñas desde JSON. Acepta claves en español (nombre, imagen,
        // fecha, puntuacion, fuente, mensaje) o en inglés. La fecha admite DD/MM/AAAA.
        (function () {
            const modal = document.querySelector('[data-rev-modal]');
            if (!modal) return;
            const ta = modal.querySelector('[data-rev-import-source]');
            let targetId = null;
            const closeModal = () => { modal.hidden = true; targetId = null; };
            document.querySelectorAll('[data-rev-import]').forEach((btn) => {
                btn.addEventListener('click', () => { targetId = btn.getAttribute('data-rev-import'); ta.value = ''; modal.hidden = false; ta.focus(); });
            });
            modal.querySelectorAll('[data-rev-modal-close]').forEach((b) => b.addEventListener('click', closeModal));
            modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', (e) => { if (!modal.hidden && e.key === 'Escape') closeModal(); });

            const toIsoDate = (v) => {
                v = String(v || '').trim();
                const m = v.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
                if (m) return m[3] + '-' + m[2] + '-' + m[1];
                if (/^\d{4}-\d{2}-\d{2}$/.test(v)) return v;
                return '';
            };
            const toSource = (v) => {
                v = String(v || '').trim().toLowerCase();
                if (v.indexOf('google') !== -1) return 'google';
                if (v.indexOf('booking') !== -1) return 'booking';
                return '';
            };

            modal.querySelector('[data-rev-import-run]').addEventListener('click', () => {
                let data;
                try { data = JSON.parse(ta.value); } catch (err) { alert('JSON no válido: ' + err.message); return; }
                if (!Array.isArray(data)) { alert('El JSON debe ser una lista [ … ].'); return; }
                let items = data.map((it) => ({
                    photo: String((it && (it.imagen ?? it.photo)) || '').trim(),
                    name: String((it && (it.nombre ?? it.name)) || '').trim(),
                    date: toIsoDate(it && (it.fecha ?? it.date)),
                    rating: parseInt((it && (it.puntuacion ?? it.rating)) || 5, 10) || 5,
                    source: toSource(it && (it.fuente ?? it.source)),
                    text: String((it && (it.mensaje ?? it.text)) || '').trim(),
                })).filter((it) => it.name !== '' || it.text !== '');
                if (!items.length) { alert('No se encontraron reseñas en el JSON.'); return; }
                if (items.length > REV_MAX) items = items.slice(0, REV_MAX);
                const target = document.getElementById(targetId);
                if (target) setReviews(target, items);
                // En los demás idiomas, mismas filas con los campos compartidos y el texto vacío (se traduce luego).
                revLists().forEach((list) => {
                    if (list === target) return;
                    setReviews(list, items.map((it) => ({ photo: it.photo, name: it.name, date: it.date, rating: it.rating, source: it.source, text: '' })));
                });
                closeModal();
            });
        })();

        // ---- El entorno (repetidor por idioma; imagen compartida, texto por idioma) ----
        const buildEntRow = (name, idx, en) => {
            en = en || {};
            const row = document.createElement('div');
            row.className = 'ent__row';
            const prev = en.image ? '<img src="' + esc(en.image) + '" alt="">' : '';
            row.innerHTML =
                '<div class="ent__img">' +
                    '<div class="ent__preview" data-ent-preview>' + prev + '</div>' +
                    '<input type="hidden" data-ent-field="image" name="' + name + '[' + idx + '][image]" value="' + esc(en.image) + '">' +
                    '<label class="ent__upload"><input type="file" data-ent-image-input accept="image/jpeg,image/png,image/webp"><span>📷 Subir imagen</span></label>' +
                    '<button type="button" class="btn btn--ghost btn--sm" data-ent-gen title="Buscar imagen en Google por el título">✨ Generar</button>' +
                    '<input type="url" data-ent-url class="ed-imgurl" placeholder="o pega URL de imagen…">' +
                '</div>' +
                '<input type="text" data-ent-title name="' + name + '[' + idx + '][title]" value="' + esc(en.title) + '" placeholder="Título" maxlength="150">' +
                '<textarea data-ent-desc name="' + name + '[' + idx + '][description]" rows="2" placeholder="Descripción" maxlength="5000">' + esc(en.description) + '</textarea>' +
                '<button type="button" class="ent__remove" aria-label="quitar">×</button>';
            return row;
        };
        const readEntorno = (listEl) => listEl ? Array.prototype.map.call(listEl.querySelectorAll('.ent__row'), (r) => ({
            image: r.querySelector('[data-ent-field="image"]').value.trim(),
            title: r.querySelector('[data-ent-title]').value.trim(),
            description: r.querySelector('[data-ent-desc]').value.trim(),
        })) : [];
        const setEntorno = (listEl, items) => {
            const name = listEl.getAttribute('data-ent-name');
            listEl.innerHTML = '';
            ((items && items.length) ? items : [{}]).forEach((en, idx) => listEl.appendChild(buildEntRow(name, idx, en)));
        };
        const entLists = () => document.querySelectorAll('[data-ent-list]');
        const entRowIndex = (row) => Array.prototype.indexOf.call(row.parentNode.children, row);
        const ENT_MAX = 6;
        const mirrorAddEnt = () => entLists().forEach((list) => {
            if (list.querySelectorAll('.ent__row').length >= ENT_MAX) return;
            list.appendChild(buildEntRow(list.getAttribute('data-ent-name'), list.querySelectorAll('.ent__row').length, {}));
        });
        const mirrorRemoveEnt = (index) => entLists().forEach((list) => {
            const rows = list.querySelectorAll('.ent__row');
            if (rows[index]) rows[index].remove();
            if (!list.querySelectorAll('.ent__row').length) list.appendChild(buildEntRow(list.getAttribute('data-ent-name'), 0, {}));
        });
        const mirrorEntShared = (index, value) => entLists().forEach((list) => {
            const row = list.querySelectorAll('.ent__row')[index];
            if (!row) return;
            const el = row.querySelector('[data-ent-field="image"]');
            if (el) el.value = value;
        });
        entLists().forEach((list) => {
            list.addEventListener('input', (e) => { if (e.target.matches('[data-ent-shared]')) mirrorEntShared(entRowIndex(e.target.closest('.ent__row')), e.target.value); });
            list.addEventListener('click', (e) => { if (e.target.matches('.ent__remove')) mirrorRemoveEnt(entRowIndex(e.target.closest('.ent__row'))); });
        });
        document.querySelectorAll('[data-ent-add]').forEach((btn) => btn.addEventListener('click', () => mirrorAddEnt()));

        // Subida de imagen por lugar (AJAX). La imagen es la misma en todos los idiomas.
        const ENT_UPLOAD_URL = @json(route('admin.hotels.web.entorno.upload', [$hotel, $plan]));
        const setEntImage = (index, url) => entLists().forEach((list) => {
            const row = list.querySelectorAll('.ent__row')[index];
            if (!row) return;
            const hidden = row.querySelector('[data-ent-field="image"]');
            if (hidden) hidden.value = url;
            const prev = row.querySelector('[data-ent-preview]');
            if (prev) prev.innerHTML = url ? '<img src="' + esc(url) + '" alt="">' : '';
        });
        entLists().forEach((list) => {
            list.addEventListener('change', (e) => {
                if (!e.target.matches('[data-ent-image-input]')) return;
                const input = e.target;
                if (!input.files || !input.files.length) return;
                const idx = entRowIndex(input.closest('.ent__row'));
                const fd = new FormData(); fd.append('image', input.files[0]);
                input.disabled = true;
                fetch(ENT_UPLOAD_URL, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token() }, body: fd })
                    .then((r) => r.json())
                    .then((j) => { if (j.error) alert(j.error); else if (j.url) setEntImage(idx, j.url); })
                    .catch((err) => alert('Error: ' + err.message))
                    .finally(() => { input.disabled = false; input.value = ''; });
            });
        });
        // Imagen por URL: escribe la URL en el campo image (se descarga al guardar).
        entLists().forEach((list) => {
            list.addEventListener('input', (e) => {
                if (!e.target.matches('[data-ent-url]')) return;
                setEntImage(entRowIndex(e.target.closest('.ent__row')), e.target.value.trim());
            });
        });
        // Importar lugares desde JSON (solo título + descripción; las imágenes se suben aparte).
        (function () {
            const modal = document.querySelector('[data-ent-modal]');
            if (!modal) return;
            const ta = modal.querySelector('[data-ent-import-source]');
            let targetId = null;
            const closeModal = () => { modal.hidden = true; targetId = null; };
            document.querySelectorAll('[data-ent-import]').forEach((btn) => {
                btn.addEventListener('click', () => { targetId = btn.getAttribute('data-ent-import'); ta.value = ''; modal.hidden = false; ta.focus(); });
            });
            modal.querySelectorAll('[data-ent-modal-close]').forEach((b) => b.addEventListener('click', closeModal));
            modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', (e) => { if (!modal.hidden && e.key === 'Escape') closeModal(); });
            modal.querySelector('[data-ent-import-run]').addEventListener('click', () => {
                let data;
                try { data = JSON.parse(ta.value); } catch (err) { alert('JSON no válido: ' + err.message); return; }
                if (!Array.isArray(data)) { alert('El JSON debe ser una lista [ … ].'); return; }
                let items = data.map((it) => ({
                    image: '',
                    title: String((it && (it.titulo ?? it.title)) || '').trim(),
                    description: String((it && (it.descripcion ?? it.description)) || '').trim(),
                })).filter((it) => it.title !== '' || it.description !== '');
                if (!items.length) { alert('No se encontraron lugares en el JSON.'); return; }
                if (items.length > 6) items = items.slice(0, 6);
                const target = document.getElementById(targetId);
                if (target) setEntorno(target, items);
                entLists().forEach((list) => { if (list !== target) setEntorno(list, items.map(() => ({ image: '', title: '', description: '' }))); });
                closeModal();
            });
        })();

        // ---- Restauración (repetidor por idioma; imagen + datos compartidos, texto por idioma) ----
        const REST_SHARED = ['hours', 'price', 'distance', 'link'];
        const buildRestRow = (name, idx, re) => {
            re = re || {};
            const row = document.createElement('div');
            row.className = 'rest__row';
            const prev = re.image ? '<img src="' + esc(re.image) + '" alt="">' : '';
            row.innerHTML =
                '<div class="rest__top">' +
                    '<div class="ent__img">' +
                        '<div class="ent__preview" data-rest-preview>' + prev + '</div>' +
                        '<input type="hidden" data-rest-field="image" name="' + name + '[' + idx + '][image]" value="' + esc(re.image) + '">' +
                        '<label class="ent__upload"><input type="file" data-rest-image-input accept="image/jpeg,image/png,image/webp"><span>📷 Subir imagen</span></label>' +
                        '<button type="button" class="btn btn--ghost btn--sm" data-rest-gen title="Buscar imagen en Google por el título">✨ Generar</button>' +
                        '<input type="url" data-rest-url class="ed-imgurl" placeholder="o pega URL de imagen…">' +
                    '</div>' +
                    '<input type="text" data-rest-tag name="' + name + '[' + idx + '][tag]" value="' + esc(re.tag) + '" placeholder="Etiqueta (p. ej. Desayuno)" maxlength="30">' +
                '</div>' +
                '<input type="text" data-rest-title name="' + name + '[' + idx + '][title]" value="' + esc(re.title) + '" placeholder="Título" maxlength="150">' +
                '<textarea data-rest-desc name="' + name + '[' + idx + '][description]" rows="2" placeholder="Descripción" maxlength="5000">' + esc(re.description) + '</textarea>' +
                '<div class="rest__meta">' +
                    '<input type="text" data-rest-shared data-rest-field="hours" name="' + name + '[' + idx + '][hours]" value="' + esc(re.hours) + '" placeholder="Horario (8:00–10:30)" maxlength="80">' +
                    '<input type="text" data-rest-shared data-rest-field="price" name="' + name + '[' + idx + '][price]" value="' + esc(re.price) + '" placeholder="Precio (€€)" maxlength="40">' +
                    '<input type="text" data-rest-shared data-rest-field="distance" name="' + name + '[' + idx + '][distance]" value="' + esc(re.distance) + '" placeholder="Distancia (a 300 m)" maxlength="80">' +
                    '<input type="url" data-rest-shared data-rest-field="link" name="' + name + '[' + idx + '][link]" value="' + esc(re.link) + '" placeholder="Enlace (carta/reserva)" maxlength="500">' +
                '</div>' +
                '<button type="button" class="rest__remove" aria-label="quitar">×</button>';
            return row;
        };
        const readRestauracion = (listEl) => listEl ? Array.prototype.map.call(listEl.querySelectorAll('.rest__row'), (r) => {
            const tagEl = r.querySelector('[data-rest-tag]');
            const o = {
                image: (r.querySelector('[data-rest-field="image"]') || {}).value || '',
                title: r.querySelector('[data-rest-title]').value.trim(),
                description: r.querySelector('[data-rest-desc]').value.trim(),
                tag: tagEl ? tagEl.value.trim() : '',
            };
            REST_SHARED.forEach((f) => { const el = r.querySelector('[data-rest-field="' + f + '"]'); o[f] = el ? el.value.trim() : ''; });
            return o;
        }) : [];
        const setRestauracion = (listEl, items) => {
            const name = listEl.getAttribute('data-rest-name');
            listEl.innerHTML = '';
            ((items && items.length) ? items : [{}]).forEach((re, idx) => listEl.appendChild(buildRestRow(name, idx, re)));
        };
        const restLists = () => document.querySelectorAll('[data-rest-list]');
        const restRowIndex = (row) => Array.prototype.indexOf.call(row.parentNode.children, row);
        const REST_MAX = 30;
        const mirrorAddRest = () => restLists().forEach((list) => {
            if (list.querySelectorAll('.rest__row').length >= REST_MAX) return;
            list.appendChild(buildRestRow(list.getAttribute('data-rest-name'), list.querySelectorAll('.rest__row').length, {}));
        });
        const mirrorRemoveRest = (index) => restLists().forEach((list) => {
            const rows = list.querySelectorAll('.rest__row');
            if (rows[index]) rows[index].remove();
            if (!list.querySelectorAll('.rest__row').length) list.appendChild(buildRestRow(list.getAttribute('data-rest-name'), 0, {}));
        });
        const mirrorRestShared = (index, field, value) => restLists().forEach((list) => {
            const row = list.querySelectorAll('.rest__row')[index];
            if (!row) return;
            const el = row.querySelector('[data-rest-field="' + field + '"]');
            if (el) el.value = value;
        });
        const setRestImage = (index, url) => restLists().forEach((list) => {
            const row = list.querySelectorAll('.rest__row')[index];
            if (!row) return;
            const hidden = row.querySelector('[data-rest-field="image"]');
            if (hidden) hidden.value = url;
            const prev = row.querySelector('[data-rest-preview]');
            if (prev) prev.innerHTML = url ? '<img src="' + esc(url) + '" alt="">' : '';
        });
        const onRestShared = (e) => {
            if (!e.target.matches('[data-rest-shared]')) return;
            mirrorRestShared(restRowIndex(e.target.closest('.rest__row')), e.target.getAttribute('data-rest-field'), e.target.value);
        };
        restLists().forEach((list) => {
            list.addEventListener('input', onRestShared);
            list.addEventListener('input', (e) => {
                if (!e.target.matches('[data-rest-url]')) return;
                setRestImage(restRowIndex(e.target.closest('.rest__row')), e.target.value.trim());
            });
            list.addEventListener('change', (e) => {
                if (e.target.matches('[data-rest-shared]')) { onRestShared(e); return; }
                if (!e.target.matches('[data-rest-image-input]')) return;
                const input = e.target;
                if (!input.files || !input.files.length) return;
                const idx = restRowIndex(input.closest('.rest__row'));
                const fd = new FormData(); fd.append('image', input.files[0]);
                input.disabled = true;
                fetch(ENT_UPLOAD_URL, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token() }, body: fd })
                    .then((r) => r.json()).then((j) => { if (j.error) alert(j.error); else if (j.url) setRestImage(idx, j.url); })
                    .catch((err) => alert('Error: ' + err.message))
                    .finally(() => { input.disabled = false; input.value = ''; });
            });
            list.addEventListener('click', (e) => { if (e.target.matches('.rest__remove')) mirrorRemoveRest(restRowIndex(e.target.closest('.rest__row'))); });
        });
        document.querySelectorAll('[data-rest-add]').forEach((btn) => btn.addEventListener('click', () => mirrorAddRest()));

        // ---- Generar imagen desde Google (entorno y restauración) ----
        const GEN_IMG_URL = @json(route('admin.hotels.web.generateImage', [$hotel, $plan]));
        const generateImage = (btn, kind) => {
            const row = btn.closest(kind === 'ent' ? '.ent__row' : '.rest__row');
            if (!row) return;
            const titleEl = row.querySelector(kind === 'ent' ? '[data-ent-title]' : '[data-rest-title]');
            const query = (titleEl ? titleEl.value : '').trim();
            if (!query) { alert('Escribe primero el título para buscar la imagen en Google.'); return; }
            const idx = (kind === 'ent') ? entRowIndex(row) : restRowIndex(row);
            // Si cambia el título reinicia el contador; si no, avanza para traer otra imagen.
            if (btn.dataset.lastQuery !== query) { btn.dataset.lastQuery = query; btn.dataset.skip = '0'; }
            else { btn.dataset.skip = String((parseInt(btn.dataset.skip || '0', 10)) + 1); }
            const skip = parseInt(btn.dataset.skip || '0', 10);
            const orig = btn.innerHTML; btn.disabled = true; btn.textContent = '⏳…';
            fetch(GEN_IMG_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token() },
                body: JSON.stringify({ query: query, skip: skip }),
            }).then((r) => r.json()).then((j) => {
                if (j.error || !j.url) { alert(j.error || 'No se encontró ninguna imagen. Prueba con otra búsqueda.'); return; }
                if (kind === 'ent') setEntImage(idx, j.url); else setRestImage(idx, j.url);
            }).catch((err) => alert('Error: ' + err.message))
              .finally(() => { btn.disabled = false; btn.innerHTML = orig; });
        };
        document.addEventListener('click', (e) => {
            const eg = e.target.closest('[data-ent-gen]'); if (eg) { generateImage(eg, 'ent'); return; }
            const rg = e.target.closest('[data-rest-gen]'); if (rg) { generateImage(rg, 'rest'); return; }
        });

        (function () {
            const source = document.getElementById('restauracion-' + SRC);
            if (!source) return;
            const src = readRestauracion(source);
            restLists().forEach((list) => {
                if (list === source) return;
                const titles = Array.prototype.map.call(list.querySelectorAll('[data-rest-title]'), (t) => t.value);
                const descs = Array.prototype.map.call(list.querySelectorAll('[data-rest-desc]'), (t) => t.value);
                const tags = Array.prototype.map.call(list.querySelectorAll('[data-rest-tag]'), (t) => t.value);
                setRestauracion(list, src.map((re, i) => Object.assign({}, re, { title: titles[i] || '', description: descs[i] || '', tag: tags[i] || '' })));
            });
        })();

        // Arrastrar y soltar una imagen sobre el botón "Subir imagen" (entorno y restauración).
        document.addEventListener('dragover', (e) => {
            const lbl = e.target.closest('.ent__upload');
            if (lbl) { e.preventDefault(); lbl.classList.add('is-drop'); }
        });
        document.addEventListener('dragleave', (e) => {
            const lbl = e.target.closest('.ent__upload');
            if (lbl) lbl.classList.remove('is-drop');
        });
        document.addEventListener('drop', (e) => {
            const lbl = e.target.closest('.ent__upload');
            if (!lbl) return;
            e.preventDefault();
            lbl.classList.remove('is-drop');
            const dropped = e.dataTransfer && e.dataTransfer.files;
            const input = lbl.querySelector('input[type="file"]');
            if (!dropped || !dropped.length || !input) return;
            try {
                const dt = new DataTransfer();
                Array.prototype.forEach.call(dropped, (f) => { if (/^image\//.test(f.type)) dt.items.add(f); });
                if (!dt.files.length) { alert('Suelta archivos de imagen.'); return; }
                if (input.multiple) {
                    input.files = dt.files; // habitaciones: varias a la vez
                } else {
                    const one = new DataTransfer(); one.items.add(dt.files[0]); input.files = one.files; // entorno/restauración: una
                }
            } catch (err) { return; }
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });

        // Importar sitios de restauración desde JSON.
        (function () {
            const modal = document.querySelector('[data-rest-modal]');
            if (!modal) return;
            const ta = modal.querySelector('[data-rest-import-source]');
            let targetId = null;
            const closeModal = () => { modal.hidden = true; targetId = null; };
            document.querySelectorAll('[data-rest-import]').forEach((btn) => {
                btn.addEventListener('click', () => { targetId = btn.getAttribute('data-rest-import'); ta.value = ''; modal.hidden = false; ta.focus(); });
            });
            modal.querySelectorAll('[data-rest-modal-close]').forEach((b) => b.addEventListener('click', closeModal));
            modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', (e) => { if (!modal.hidden && e.key === 'Escape') closeModal(); });
            modal.querySelector('[data-rest-import-run]').addEventListener('click', () => {
                let data;
                try { data = JSON.parse(ta.value); } catch (err) { alert('JSON no válido: ' + err.message); return; }
                if (!Array.isArray(data)) { alert('El JSON debe ser una lista [ … ].'); return; }
                const url = (v) => { v = String(v || '').trim(); return /^https?:\/\//i.test(v) ? v : ''; };
                let items = data.map((it) => ({
                    image: String((it && (it.imagen ?? it.image)) || '').trim(),
                    tag: String((it && (it.etiqueta ?? it.tag)) || '').trim(),
                    title: String((it && (it.titulo ?? it.title)) || '').trim(),
                    description: String((it && (it.descripcion ?? it.description)) || '').trim(),
                    hours: String((it && (it.horario ?? it.hours)) || '').trim(),
                    price: String((it && (it.precio ?? it.price)) || '').trim(),
                    distance: String((it && (it.distancia ?? it.distance)) || '').trim(),
                    link: url(it && (it.enlace ?? it.link)),
                })).filter((it) => it.title !== '' || it.description !== '');
                if (!items.length) { alert('No se encontraron sitios en el JSON.'); return; }
                if (items.length > REST_MAX) items = items.slice(0, REST_MAX);
                const target = document.getElementById(targetId);
                if (target) setRestauracion(target, items);
                restLists().forEach((list) => { if (list !== target) setRestauracion(list, items.map((it) => Object.assign({}, it, { title: '', description: '', tag: '' }))); });
                closeModal();
            });
        })();

        // ---- Habitaciones (repetidor por idioma; fotos compartidas, título/subtítulo por idioma) ----
        const roomsLists = () => document.querySelectorAll('[data-rooms-list]');
        const roomsRowIndex = (row) => Array.prototype.indexOf.call(row.parentNode.children, row);
        const ROOMS_MAX = 12;
        const getRoomPhotos = (row) => Array.prototype.map.call(row.querySelectorAll('[data-room-photos] input[type="hidden"]'), (i) => i.value).filter(Boolean);
        const renderRoomPhotos = (row, photos) => {
            const list = row.closest('[data-rooms-list]');
            if (!list) return;
            const name = list.getAttribute('data-rooms-name');
            const idx = roomsRowIndex(row);
            const cont = row.querySelector('[data-room-photos]');
            photos = (photos || []).slice(0, 3);
            let html = '';
            photos.forEach((url, p) => {
                html += '<div class="room2__thumb' + (p === 0 ? ' is-main' : '') + '">' +
                    '<img src="' + esc(url) + '" alt="">' +
                    '<input type="hidden" name="' + name + '[' + idx + '][photos][]" value="' + esc(url) + '">' +
                    '<button type="button" class="room2__photodel" data-room-photo-del aria-label="quitar">×</button>' +
                    (p === 0 ? '<span class="room2__main">Principal</span>' : '') +
                    '</div>';
            });
            if (photos.length < 3) html += '<label class="ent__upload room2__add"><input type="file" multiple data-room-photo-input accept="image/jpeg,image/png,image/webp"><span>📷 Añadir</span></label>';
            cont.innerHTML = html;
        };
        const setRoomPhotosAll = (index, photos) => roomsLists().forEach((list) => {
            const row = list.querySelectorAll('.room2__row')[index];
            if (row) renderRoomPhotos(row, photos);
        });
        const buildRoomRow = (name, idx, room) => {
            room = room || {};
            const row = document.createElement('div');
            row.className = 'room2__row';
            row.innerHTML =
                '<div class="room2__photos" data-room-photos></div>' +
                '<input type="text" data-room-title name="' + name + '[' + idx + '][title]" value="' + esc(room.title) + '" placeholder="Nombre de la habitación" maxlength="150">' +
                '<textarea data-room-subtitle name="' + name + '[' + idx + '][subtitle]" rows="2" placeholder="Descripción de la habitación" maxlength="5000">' + esc(room.subtitle) + '</textarea>' +
                '<button type="button" class="room2__remove" aria-label="quitar">×</button>';
            return row;
        };
        const readRooms = (listEl) => listEl ? Array.prototype.map.call(listEl.querySelectorAll('.room2__row'), (r) => ({
            photos: getRoomPhotos(r),
            title: r.querySelector('[data-room-title]').value.trim(),
            subtitle: r.querySelector('[data-room-subtitle]').value.trim(),
        })) : [];
        const setRooms = (listEl, items) => {
            listEl.innerHTML = '';
            ((items && items.length) ? items : [{}]).forEach((room, idx) => {
                const row = buildRoomRow(listEl.getAttribute('data-rooms-name'), idx, room);
                listEl.appendChild(row);
                renderRoomPhotos(row, room.photos || []);
            });
        };
        const mirrorAddRoom = () => roomsLists().forEach((list) => {
            if (list.querySelectorAll('.room2__row').length >= ROOMS_MAX) return;
            const row = buildRoomRow(list.getAttribute('data-rooms-name'), list.querySelectorAll('.room2__row').length, {});
            list.appendChild(row);
            renderRoomPhotos(row, []);
        });
        const mirrorRemoveRoom = (index) => roomsLists().forEach((list) => {
            const rows = list.querySelectorAll('.room2__row');
            if (rows[index]) rows[index].remove();
            if (!list.querySelectorAll('.room2__row').length) { const row = buildRoomRow(list.getAttribute('data-rooms-name'), 0, {}); list.appendChild(row); renderRoomPhotos(row, []); }
        });
        roomsLists().forEach((list) => {
            list.addEventListener('change', (e) => {
                if (!e.target.matches('[data-room-photo-input]')) return;
                const input = e.target;
                if (!input.files || !input.files.length) return;
                const row = input.closest('.room2__row');
                const idx = roomsRowIndex(row);
                let photos = getRoomPhotos(row);
                const slots = 3 - photos.length;
                const files = Array.prototype.slice.call(input.files)
                    .filter((f) => /^image\//.test(f.type) || /\.(jpe?g|png|webp)$/i.test(f.name))
                    .sort((a, b) => a.name.localeCompare(b.name, undefined, { numeric: true, sensitivity: 'base' }))
                    .slice(0, Math.max(0, slots));
                input.value = '';
                if (!files.length) return;
                // Sube las fotos una tras otra (mantiene el orden) y las va añadiendo.
                const uploadOne = (i) => {
                    if (i >= files.length) return;
                    const fd = new FormData(); fd.append('image', files[i]);
                    fetch(ENT_UPLOAD_URL, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token() }, body: fd })
                        .then((r) => r.json())
                        .then((j) => { if (j.error) { alert(j.error); return; } if (j.url) { photos = photos.concat([j.url]); setRoomPhotosAll(idx, photos); } uploadOne(i + 1); })
                        .catch((err) => alert('Error: ' + err.message));
                };
                uploadOne(0);
            });
            list.addEventListener('click', (e) => {
                if (e.target.matches('.room2__remove')) { mirrorRemoveRoom(roomsRowIndex(e.target.closest('.room2__row'))); return; }
                if (e.target.matches('[data-room-photo-del]')) {
                    const row = e.target.closest('.room2__row');
                    const idx = roomsRowIndex(row);
                    const delUrl = e.target.closest('.room2__thumb').querySelector('input[type="hidden"]').value;
                    setRoomPhotosAll(idx, getRoomPhotos(row).filter((u) => u !== delUrl));
                }
            });
        });
        document.querySelectorAll('[data-room-add]').forEach((btn) => btn.addEventListener('click', () => mirrorAddRoom()));
        (function () {
            const source = document.getElementById('rooms-' + SRC);
            if (!source) return;
            const src = readRooms(source);
            roomsLists().forEach((list) => {
                if (list === source) return;
                const titles = Array.prototype.map.call(list.querySelectorAll('[data-room-title]'), (t) => t.value);
                const subs = Array.prototype.map.call(list.querySelectorAll('[data-room-subtitle]'), (t) => t.value);
                setRooms(list, src.map((rm, i) => ({ photos: rm.photos, title: titles[i] || '', subtitle: subs[i] || '' })));
            });
        })();

        // Importar habitaciones desde JSON. Acepta claves en español (nombre,
        // descripcion) o en inglés. Las fotos se suben aparte en cada habitación.
        (function () {
            const modal = document.querySelector('[data-room-modal]');
            if (!modal) return;
            const ta = modal.querySelector('[data-room-import-source]');
            let targetId = null;
            const closeModal = () => { modal.hidden = true; targetId = null; };
            document.querySelectorAll('[data-room-import]').forEach((btn) => {
                btn.addEventListener('click', () => { targetId = btn.getAttribute('data-room-import'); ta.value = ''; modal.hidden = false; ta.focus(); });
            });
            modal.querySelectorAll('[data-room-modal-close]').forEach((b) => b.addEventListener('click', closeModal));
            modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', (e) => { if (!modal.hidden && e.key === 'Escape') closeModal(); });
            modal.querySelector('[data-room-import-run]').addEventListener('click', () => {
                let data;
                try { data = JSON.parse(ta.value); } catch (err) { alert('JSON no válido: ' + err.message); return; }
                if (!Array.isArray(data)) { alert('El JSON debe ser una lista [ … ].'); return; }
                let items = data.map((it) => ({
                    photos: [],
                    title: String((it && (it.nombre ?? it.title)) || '').trim(),
                    subtitle: String((it && (it.descripcion ?? it.subtitle ?? it.description)) || '').trim(),
                })).filter((it) => it.title !== '' || it.subtitle !== '');
                if (!items.length) { alert('No se encontraron habitaciones en el JSON.'); return; }
                if (items.length > ROOMS_MAX) items = items.slice(0, ROOMS_MAX);
                const target = document.getElementById(targetId);
                if (target) setRooms(target, items);
                // En los demás idiomas, mismas filas vacías (texto se traduce luego).
                roomsLists().forEach((list) => {
                    if (list === target) return;
                    setRooms(list, items.map(() => ({ photos: [], title: '', subtitle: '' })));
                });
                closeModal();
            });
        })();
        (function () {
            const source = document.getElementById('entorno-' + SRC);
            if (!source) return;
            const src = readEntorno(source);
            entLists().forEach((list) => {
                if (list === source) return;
                const titles = Array.prototype.map.call(list.querySelectorAll('[data-ent-title]'), (t) => t.value);
                const descs = Array.prototype.map.call(list.querySelectorAll('[data-ent-desc]'), (t) => t.value);
                setEntorno(list, src.map((en, i) => ({ image: en.image, title: titles[i] || '', description: descs[i] || '' })));
            });
        })();

        // Importar destacados / características desde JSON
        (function () {
            const modal = document.querySelector('[data-feat-modal]');
            if (!modal) return;
            const ta = modal.querySelector('[data-feat-import-source]');
            const titleEl = modal.querySelector('[data-feat-modal-title]');
            const runBtn = modal.querySelector('[data-feat-import-run]');
            // El JSON usa el NOMBRE visible del icono (p. ej. "Piscina"); lo convertimos a su clave.
            const LABEL_TO_KEY = {};
            Object.keys(ICON_OPTIONS).forEach((k) => { LABEL_TO_KEY[ICON_OPTIONS[k].toLowerCase()] = k; });
            const resolveIcon = (raw) => {
                raw = String(raw || '').trim();
                if (!raw) return '';
                if (ICON_OPTIONS[raw]) return raw;              // ya es un value/clave
                return LABEL_TO_KEY[raw.toLowerCase()] || '';   // es la etiqueta visible
            };
            let targetId = null, targetType = null;
            const closeModal = () => { modal.hidden = true; targetId = null; targetType = null; };
            document.querySelectorAll('[data-feat-import]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    targetId = btn.getAttribute('data-feat-import');
                    targetType = btn.getAttribute('data-feat-import-type');
                    const word = targetType === 'hero_features' ? 'destacados' : 'características';
                    titleEl.textContent = 'Importar ' + word + ' (JSON)';
                    runBtn.textContent = 'Importar ' + word;
                    ta.value = '';
                    modal.hidden = false;
                    ta.focus();
                });
            });
            modal.querySelectorAll('[data-feat-modal-close]').forEach((b) => b.addEventListener('click', closeModal));
            modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', (e) => { if (!modal.hidden && e.key === 'Escape') closeModal(); });
            runBtn.addEventListener('click', () => {
                let data;
                try { data = JSON.parse(ta.value); } catch (err) { alert('JSON no válido: ' + err.message); return; }
                if (!Array.isArray(data)) { alert('El JSON debe ser una lista [ … ].'); return; }
                let items = data.map((it) => ({
                    icon: resolveIcon(it && (it.icono ?? it.icon)),
                    text: String((it && (it.texto ?? it.text)) || '').trim(),
                })).filter((it) => it.text !== '' || it.icon !== '');
                if (!items.length) { alert('No se encontraron elementos en el JSON.'); return; }
                const max = targetType === 'hero_features' ? 5 : 100;
                if (items.length > max) items = items.slice(0, max);
                const target = document.getElementById(targetId);
                if (target) setFeatures(target, items);
                listsOfType(targetType).forEach((list) => {
                    if (list !== target) setFeatures(list, items.map((it) => ({ icon: it.icon, text: '' })));
                });
                closeModal();
            });
        })();

        // ---- Importación masiva: toda la web en un solo JSON (excepto opiniones) ----
        (function () {
            const modal = document.querySelector('[data-mass-modal]');
            const openBtn = document.querySelector('[data-mass-import]');
            if (!modal || !openBtn) return;
            const ta = modal.querySelector('[data-mass-import-source]');
            const close = () => { modal.hidden = true; };
            openBtn.addEventListener('click', () => { ta.value = ''; modal.hidden = false; ta.focus(); });
            modal.querySelectorAll('[data-mass-modal-close]').forEach((b) => b.addEventListener('click', close));
            modal.addEventListener('click', (e) => { if (e.target === modal) close(); });
            document.addEventListener('keydown', (e) => { if (!modal.hidden && e.key === 'Escape') close(); });

            const LABEL_TO_KEY = {};
            Object.keys(ICON_OPTIONS).forEach((k) => { LABEL_TO_KEY[ICON_OPTIONS[k].toLowerCase()] = k; });
            const resolveIcon = (raw) => { raw = String(raw || '').trim(); if (!raw) return ''; if (ICON_OPTIONS[raw]) return raw; return LABEL_TO_KEY[raw.toLowerCase()] || ''; };
            const S = (v) => String(v == null ? '' : v).trim();
            const setFlat = (sel, val) => { if (val == null) return; const el = document.querySelector('[' + sel + '="' + SRC + '"]'); if (el) el.value = S(val); };
            const setShared = (name, val) => { if (val == null) return; const el = document.querySelector('[name="' + name + '"]'); if (el) el.value = S(val); };

            modal.querySelector('[data-mass-import-run]').addEventListener('click', () => {
                let d;
                try { d = JSON.parse(ta.value); } catch (err) { alert('JSON no válido: ' + err.message); return; }
                if (!d || typeof d !== 'object' || Array.isArray(d)) { alert('El JSON debe ser un objeto { … }.'); return; }

                // Textos planos
                setFlat('data-field-hero-titulo', d.hero_titulo);
                setFlat('data-field-hero-subtitulo', d.hero_subtitulo);
                setFlat('data-field-reservation-button-text', d.boton_reserva);
                setFlat('data-field-about-title', d.titulo_descripcion);
                setFlat('data-field-faq-title', d.titulo_faq);
                setFlat('data-field-entorno-title', d.titulo_entorno);
                setFlat('data-field-entorno-subtitle', d.subtitulo_entorno);
                setFlat('data-field-restauracion-title', d.titulo_restauracion);
                setFlat('data-field-restauracion-subtitle', d.subtitulo_restauracion);
                setFlat('data-field-contact-title', d.titulo_contacto);
                setFlat('data-field-contact-subtitle', d.subtitulo_contacto);
                setFlat('data-field-meta-title', d.meta_titulo);
                setFlat('data-field-meta-description', d.meta_descripcion);

                // Ubicación (campos compartidos, no por idioma)
                setShared('direccion', d.direccion);
                setShared('ciudad', d.ciudad);
                setShared('codigo_postal', d.codigo_postal);

                // Icono de la cabecera (logo). Acepta la clave (p. ej. "sun") o el nombre visible.
                if (d.icono_cabecera) {
                    const sel = document.querySelector('[data-brand-icon]');
                    if (sel) {
                        const raw = S(d.icono_cabecera).toLowerCase();
                        let val = '';
                        Array.prototype.forEach.call(sel.options, (o) => {
                            if (o.value.toLowerCase() === raw || o.textContent.trim().toLowerCase() === raw) val = o.value;
                        });
                        if (val) {
                            const radio = document.querySelector('[data-brand-type][value="icon"]');
                            if (radio && !radio.checked) { radio.checked = true; radio.dispatchEvent(new Event('change', { bubbles: true })); }
                            sel.value = val;
                            sel.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    }
                }

                // Descripción (editor enriquecido)
                if (d.descripcion && quills[SRC]) {
                    quills[SRC].root.innerHTML = S(d.descripcion);
                    const h = document.querySelector('[data-field-descripcion="' + SRC + '"]'); if (h) h.value = quills[SRC].root.innerHTML;
                }

                const mapFeats = (arr) => (Array.isArray(arr) ? arr : [])
                    .map((it) => ({ icon: resolveIcon(it && (it.icono ?? it.icon)), text: S(it && (it.texto ?? it.text)) }))
                    .filter((it) => it.text !== '' || it.icon !== '');
                const hero = document.getElementById('hero-features-' + SRC);
                if (hero && d.destacados) setFeatures(hero, mapFeats(d.destacados).slice(0, 5));
                const feats = document.getElementById('features-' + SRC);
                if (feats && (d.servicios || d.caracteristicas)) setFeatures(feats, mapFeats(d.servicios || d.caracteristicas).slice(0, 100));

                const faqEl = document.getElementById('faq-' + SRC);
                if (faqEl && Array.isArray(d.faq)) setFaq(faqEl, d.faq
                    .map((it) => ({ q: S(it && (it.pregunta ?? it.q)), a: S(it && (it.respuesta ?? it.a)) }))
                    .filter((it) => it.q !== '').slice(0, 10));

                const entEl = document.getElementById('entorno-' + SRC);
                if (entEl && Array.isArray(d.entorno)) setEntorno(entEl, d.entorno
                    .map((it) => ({ image: S(it && (it.imagen ?? it.image)), title: S(it && (it.titulo ?? it.title)), description: S(it && (it.descripcion ?? it.description)) }))
                    .filter((it) => it.title !== '' || it.description !== '' || it.image !== '').slice(0, 6));

                const restEl = document.getElementById('restauracion-' + SRC);
                if (restEl && Array.isArray(d.restauracion)) setRestauracion(restEl, d.restauracion
                    .map((it) => ({
                        image: S(it && (it.imagen ?? it.image)),
                        tag: S(it && (it.etiqueta ?? it.tag)),
                        title: S(it && (it.titulo ?? it.title)),
                        description: S(it && (it.descripcion ?? it.description)),
                        hours: S(it && (it.horario ?? it.hours)),
                        price: S(it && (it.precio ?? it.price)),
                        distance: S(it && (it.distancia ?? it.distance)),
                        link: S(it && (it.enlace ?? it.link)),
                    }))
                    .filter((it) => it.title !== '' || it.description !== '' || it.image !== '').slice(0, REST_MAX));

                const roomEl = document.getElementById('rooms-' + SRC);
                if (roomEl && Array.isArray(d.habitaciones)) setRooms(roomEl, d.habitaciones
                    .map((it) => ({ photos: [], title: S(it && (it.nombre ?? it.title)), subtitle: S(it && (it.descripcion ?? it.subtitle ?? it.description)) }))
                    .filter((it) => it.title !== '' || it.subtitle !== '').slice(0, 12));

                close();
                alert('Importado en ' + SRC.toUpperCase() + '. Revisa el contenido, pulsa «Traducir» para los demás idiomas y guarda (las imágenes por URL se descargan al guardar).');
            });
        })();

        // Tamaño de título y subtítulo: mismo valor en TODOS los idiomas.
        ['title', 'sub'].forEach((kind) => {
            const inputs = document.querySelectorAll('[data-size="' + kind + '"]');
            if (!inputs.length) return;
            const apply = (val) => inputs.forEach((i) => { i.value = val; });
            inputs.forEach((i) => i.addEventListener('input', () => apply(i.value)));
            const src = document.querySelector('[data-size="' + kind + '"][data-size-loc="' + SRC + '"]');
            if (src) apply(src.value);
        });

        // ---- Pestañas de sección + guardado por pestaña (AJAX, sin recargar) ----
        const webForm = document.getElementById('web-form');
        const cardA = document.getElementById('card-ajustes');
        const cardB = document.getElementById('card-textos');
        const webFooter = document.getElementById('web-footer');

        // Cada bloque de "Textos" pertenece a un grupo; cada pestaña enseña solo el suyo.
        // Son los MISMOS campos, así que editar en Hero edita también en Textos (y viceversa).
        const GROUP_BY_SEL = [
            ['hero', ['[data-field-hero-titulo]', '[data-field-hero-subtitulo]', '[data-feat-type="hero_features"]']],
            ['reserva_text', ['[data-field-reservation-button-text]']],
            ['servicios', ['[data-feat-type="features"]']],
            ['descripcion', ['[data-field-about-title]', '[data-regen-source]', '[data-quill-locale]', '[data-field-descripcion]']],
            ['faq', ['[data-field-faq-title]', '[data-faq-list]']],
            ['entorno', ['[data-field-entorno-title]', '[data-field-entorno-subtitle]', '[data-ent-list]']],
            ['opiniones', ['[data-field-reviews-title]', '[data-rev-list]']],
            ['restauracion', ['[data-field-restauracion-title]', '[data-field-restauracion-subtitle]', '[data-rest-list]']],
            ['rooms', ['[data-rooms-list]']],
            ['seo', ['[data-field-meta-title]', '[data-field-meta-description]']],
            ['contacto', ['[data-field-contact-title]', '[data-field-contact-subtitle]']],
        ];
        const groupOf = (el) => {
            for (const pair of GROUP_BY_SEL) { if (pair[1].some((s) => el.querySelector(s))) return pair[0]; }
            return null;
        };
        document.querySelectorAll('.editor-panel .ed-field, .editor-panel .ed-row').forEach((el) => {
            const g = groupOf(el);
            if (g) el.dataset.fgroup = g;
        });
        if (cardB) cardB.querySelectorAll('.form-section').forEach((sec) => {
            if (sec.querySelector('input[name="about_image"]')) sec.dataset.fgroup = 'descripcion';
        });

        const ZONA_A_KEYS = ['idioma', 'sub', 'restauracion_cfg', 'cabecera', 'reserva', 'ubicacion', 'galeria'];
        const SEC_GROUP = { hero: 'hero', servicios: 'servicios', descripcion: 'descripcion', faq: 'faq', entorno: 'entorno', opiniones: 'opiniones', restauracion: 'restauracion', habitaciones: 'rooms', contacto: 'contacto', seo: 'seo', textos: 'all' };
        // Secciones que muestran config (Zona A) + contenido por idioma (Zona B) a la vez.
        const SEC_CONFIG = { restauracion: 'restauracion_cfg' };

        const applyGroup = (group) => {
            if (!cardB) return;
            cardB.querySelectorAll('[data-fgroup]').forEach((el) => {
                el.style.display = (group === 'all' || el.dataset.fgroup === group) ? '' : 'none';
            });
        };

        // Banderas + traducción solo en "Textos"; en el resto se edita el idioma por defecto.
        const langNav = cardB ? cardB.querySelector('.editor-tabs') : null;
        const translateBlock = cardB ? cardB.querySelector('[data-translate-block]') : null;
        const activateLang = (loc) => {
            document.querySelectorAll('.editor-tab').forEach((b) => {
                const on = b.dataset.tab === loc;
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            document.querySelectorAll('.editor-panel').forEach((p) => p.classList.toggle('is-active', p.dataset.panel === loc));
        };
        // Aviso "estás editando en el idioma por defecto" en las pestañas que no son Textos.
        let defaultNote = null;
        if (cardB) {
            defaultNote = document.createElement('div');
            defaultNote.className = 'ed-default-note';
            const dn = (LOCALE_META[SRC] && LOCALE_META[SRC].native) || SRC.toUpperCase();
            defaultNote.textContent = 'Editando en ' + dn + ' (idioma por defecto). Cámbialo en la pestaña «Idioma».';
            defaultNote.style.display = 'none';
            cardB.insertBefore(defaultNote, cardB.firstChild);
        }

        const showSection = (key) => {
            const isA = ZONA_A_KEYS.includes(key);
            const isB = Object.prototype.hasOwnProperty.call(SEC_GROUP, key);
            const cfgKey = SEC_CONFIG[key] || null; // bloque de config (Zona A) asociado
            const showLangUI = (key === 'textos');

            if (cardA) cardA.style.display = (isA || cfgKey) ? '' : 'none';
            if (cardB) cardB.style.display = isB ? '' : 'none';
            if (webFooter) webFooter.style.display = '';

            if (cardA) {
                const aKey = cfgKey || key;
                cardA.querySelectorAll('.ed-sec').forEach((s) => s.classList.toggle('is-active', s.dataset.sec === aKey));
            }
            if (isB) {
                if (langNav) langNav.style.display = showLangUI ? '' : 'none';
                if (translateBlock) translateBlock.style.display = showLangUI ? '' : 'none';
                if (defaultNote) defaultNote.style.display = showLangUI ? 'none' : '';
                if (!showLangUI) activateLang(SRC); // fuera de Textos siempre el idioma por defecto
                applyGroup(SEC_GROUP[key]);
            }

            document.querySelectorAll('.ed-sectab').forEach((t) => t.classList.toggle('is-active', t.dataset.sectab === key));
        };
        document.querySelectorAll('.ed-sectab').forEach((t) => t.addEventListener('click', () => showSection(t.dataset.sectab)));
        const firstTab = document.querySelector('.ed-sectab');
        if (firstTab) showSection(firstTab.dataset.sectab);

        // Toast de aviso (guardado / error)
        let toastEl = null, toastTimer = null;
        const toast = (msg, isErr) => {
            if (!toastEl) { toastEl = document.createElement('div'); toastEl.className = 'web-toast'; document.body.appendChild(toastEl); }
            toastEl.textContent = msg;
            toastEl.classList.toggle('is-err', !!isErr);
            toastEl.classList.add('is-show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 3200);
        };

        // Botón "Guardar" en cada sección de Zona A (salvo galería y reseñas) y uno al final de Textos.
        const addSaveBar = (host, reload) => {
            const bar = document.createElement('div');
            bar.className = 'ed-savebar';
            bar.innerHTML = '<button type="button" class="btn btn--primary" data-save-web' + (reload ? ' data-reload' : '') + '>💾 Guardar</button><span class="ed-savebar__status" data-save-status></span>';
            host.appendChild(bar);
        };
        if (cardA) cardA.querySelectorAll('.form-section.ed-sec').forEach((sec) => {
            if (sec.dataset.sec === 'galeria') return;
            addSaveBar(sec, sec.dataset.sec === 'idioma');
        });
        if (cardB) addSaveBar(cardB, false);

        let saving = false;
        const saveWeb = (btn) => {
            if (saving || !webForm) return;
            saving = true;
            // Volcamos las descripciones (Quill) a sus textareas antes de enviar.
            Object.keys(quills).forEach((loc) => {
                const h = document.querySelector('[data-field-descripcion="' + loc + '"]');
                if (h) h.value = quills[loc].root.innerHTML;
            });
            const status = btn ? btn.parentNode.querySelector('[data-save-status]') : null;
            const orig = btn ? btn.innerHTML : '';
            if (btn) { btn.disabled = true; btn.innerHTML = 'Guardando…'; }
            if (status) { status.className = 'ed-savebar__status'; status.textContent = ''; }

            fetch(webForm.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(webForm),
            })
            .then((r) => r.json().then((j) => ({ ok: r.ok, j })))
            .then(({ ok, j }) => {
                if (ok && j.ok) {
                    toast('Guardado ✓');
                    if (status) { status.classList.add('is-ok'); status.textContent = 'Guardado ✓'; }
                    // Si es el guardado del idioma por defecto, recargamos para aplicarlo en todas las pestañas.
                    if (btn && btn.hasAttribute('data-reload')) { setTimeout(() => window.location.reload(), 350); return; }
                    // Limpiamos los file inputs para no reenviar la misma imagen al volver a guardar.
                    webForm.querySelectorAll('input[type="file"]').forEach((f) => { if (!f.hasAttribute('data-gallery-input')) f.value = ''; });
                } else {
                    const msg = (j && j.errors) ? Object.values(j.errors)[0][0] : ((j && j.message) || 'Error al guardar');
                    toast(msg, true);
                    if (status) { status.classList.add('is-err'); status.textContent = msg; }
                }
            })
            .catch((e) => { toast('Error: ' + e.message, true); if (status) { status.classList.add('is-err'); status.textContent = e.message; } })
            .finally(() => { saving = false; if (btn) { btn.disabled = false; btn.innerHTML = orig; } });
        };

        document.addEventListener('click', (e) => {
            const b = e.target.closest('[data-save-web]');
            if (b) { e.preventDefault(); saveWeb(b); }
        });
        if (webForm) webForm.addEventListener('submit', (e) => { e.preventDefault(); saveWeb(); });

        // Vista previa de la bandera del idioma por defecto (pestaña Idioma).
        const langSel = document.querySelector('[data-lang-select]');
        const langFlag = document.querySelector('[data-lang-flag]');
        if (langSel && langFlag) langSel.addEventListener('change', () => { langFlag.src = '/img/flags/' + langSel.value + '.svg'; });

        // Botón de reserva: con «Otro» aparece un input que se sincroniza con el
        // texto del botón en el idioma por defecto (el que luego se traduce en Textos).
        const resLabel = document.getElementById('reservation_label');
        const resCustomWrap = document.querySelector('[data-res-custom-wrap]');
        const resCustom = document.querySelector('[data-res-custom]');
        const resReal = document.querySelector('[data-field-reservation-button-text="' + SRC + '"]');
        if (resLabel && resCustomWrap) {
            const syncVisible = () => { resCustomWrap.hidden = (resLabel.value !== 'custom'); };
            syncVisible();
            resLabel.addEventListener('change', syncVisible);
            if (resCustom && resReal) {
                resCustom.value = resReal.value;
                resCustom.addEventListener('input', () => { resReal.value = resCustom.value; });
                resReal.addEventListener('input', () => { resCustom.value = resReal.value; });
            }
        }
    })();
    </script>

    {{-- ── Restaurante propio: modo, galería, PDF, horario y descripción WYSIWYG ── --}}
    @if($plan === 'premium')
    <script @nonce>
    (function () {
        const token = () => document.querySelector('input[name="_token"]').value;
        const esc = (s) => (s || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');

        // 1) Toggle de modo: muestra/oculta bloques según el tipo de restauración.
        const typeSel = document.querySelector('[data-rest-type]');
        const applyMode = (type) => {
            document.querySelectorAll('[data-rest-mode]').forEach((el) => {
                el.hidden = (el.dataset.restMode !== type);
            });
        };
        if (typeSel) {
            applyMode(typeSel.value);
            typeSel.addEventListener('change', () => applyMode(typeSel.value));
        }

        // 2) WYSIWYG (Quill) para la descripción del restaurante, por idioma.
        if (window.Quill) {
            document.querySelectorAll('[data-quill-rest-locale]').forEach((el) => {
                const loc = el.dataset.quillRestLocale;
                const hidden = document.querySelector('[data-field-rest-desc="' + loc + '"]');
                const q = new Quill(el, { theme: 'snow', modules: { toolbar: [
                    [{ 'header': [2, 3, false] }], ['bold', 'italic'],
                    [{ 'list': 'ordered' }, { 'list': 'bullet' }], ['link'], ['clean'],
                ] } });
                if (hidden && hidden.value) q.root.innerHTML = hidden.value;
                q.on('text-change', () => { if (hidden) hidden.value = q.root.innerHTML; });
                // Exponemos el editor para que «Traducir a todos» pueda escribir en él.
                (window.RQ = window.RQ || {})[loc] = q;
            });
        }

        // 3) Galería del restaurante (subir / borrar / reordenar) — AJAX, guarda al instante.
        const RGAL = {
            max: 7,
            upload: @json(route('admin.hotels.web.restaurante.gallery.upload', [$hotel, $plan])),
            del: @json(route('admin.hotels.web.restaurante.gallery.delete', [$hotel, $plan])),
            order: @json(route('admin.hotels.web.restaurante.gallery.order', [$hotel, $plan])),
        };
        const rgWrap = document.querySelector('[data-restgal]');
        const rgEmpty = document.querySelector('[data-restgal-empty]');
        const rgCount = document.querySelector('[data-restgal-count]');
        const rgInput = document.querySelector('[data-restgal-input]');
        const jsonHeaders = () => ({ 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token() });

        const renderRgal = (items) => {
            items = items || [];
            if (rgCount) rgCount.textContent = items.length + '/' + RGAL.max;
            if (rgEmpty) rgEmpty.hidden = items.length > 0;
            if (!rgWrap) return;
            rgWrap.innerHTML = items.map((it, idx) =>
                '<div class="gallery__tile" draggable="true" data-path="' + esc(it.path) + '">' +
                '<img src="' + esc(it.url) + '" alt="" loading="lazy" draggable="false">' +
                (idx === 0 ? '<span class="gallery__cover">Principal</span>' : '') +
                '<button type="button" class="gallery__remove" data-rg-remove aria-label="eliminar">×</button>' +
                '</div>'
            ).join('');
        };

        if (rgInput) {
            const uploadFiles = (fileList) => {
                const files = Array.prototype.slice.call(fileList)
                    .filter((f) => /^image\//.test(f.type) || /\.(jpe?g|png|webp)$/i.test(f.name));
                if (!files.length) return;
                const fd = new FormData();
                files.forEach((f) => fd.append('files[]', f));
                rgInput.disabled = true;
                fetch(RGAL.upload, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token() }, body: fd })
                    .then((r) => r.json())
                    .then((j) => { if (j.gallery) renderRgal(j.gallery); if (j.error) alert(j.error); })
                    .catch((e) => alert('Error al subir: ' + e.message))
                    .finally(() => { rgInput.disabled = false; rgInput.value = ''; });
            };
            rgInput.addEventListener('change', () => uploadFiles(rgInput.files));
            const drop = rgInput.closest('.gallery-upload__drop');
            if (drop) {
                drop.addEventListener('dragover', (e) => { e.preventDefault(); drop.classList.add('is-drop'); });
                drop.addEventListener('dragleave', () => drop.classList.remove('is-drop'));
                drop.addEventListener('drop', (e) => { e.preventDefault(); drop.classList.remove('is-drop'); const f = e.dataTransfer && e.dataTransfer.files; if (f && f.length) uploadFiles(f); });
            }
        }

        if (rgWrap) {
            rgWrap.addEventListener('click', (e) => {
                if (!e.target.closest('[data-rg-remove]')) return;
                const tile = e.target.closest('.gallery__tile');
                if (!tile || !confirm('¿Eliminar esta foto?')) return;
                fetch(RGAL.del, { method: 'DELETE', headers: jsonHeaders(), body: JSON.stringify({ path: tile.getAttribute('data-path') }) })
                    .then((r) => r.json()).then((j) => { if (j.gallery) renderRgal(j.gallery); })
                    .catch((e) => alert('Error: ' + e.message));
            });
            let dragEl = null;
            rgWrap.addEventListener('dragstart', (e) => { const t = e.target.closest('.gallery__tile'); if (!t) return; dragEl = t; t.classList.add('is-dragging'); e.dataTransfer.effectAllowed = 'move'; });
            rgWrap.addEventListener('dragover', (e) => {
                e.preventDefault();
                const target = e.target.closest('.gallery__tile');
                if (!target || !dragEl || target === dragEl) return;
                const tiles = Array.prototype.slice.call(rgWrap.querySelectorAll('.gallery__tile'));
                if (tiles.indexOf(dragEl) < tiles.indexOf(target)) target.after(dragEl); else target.before(dragEl);
            });
            rgWrap.addEventListener('dragend', () => {
                if (!dragEl) return;
                dragEl.classList.remove('is-dragging'); dragEl = null;
                rgWrap.querySelectorAll('.gallery__cover').forEach((b) => b.remove());
                const first = rgWrap.querySelector('.gallery__tile');
                if (first) first.insertAdjacentHTML('afterbegin', '<span class="gallery__cover">Principal</span>');
                const paths = Array.prototype.map.call(rgWrap.querySelectorAll('.gallery__tile'), (t) => t.getAttribute('data-path'));
                fetch(RGAL.order, { method: 'POST', headers: jsonHeaders(), body: JSON.stringify({ paths: paths }) })
                    .then((r) => r.json()).then((j) => { if (j.gallery) renderRgal(j.gallery); })
                    .catch((e) => alert('Error: ' + e.message));
            });
            renderRgal(@json($restGalleryItems ?? []));
        }

        // 4) Subida del PDF de la carta (por idioma).
        const PDF_URL = @json(route('admin.hotels.web.restaurante.menu.upload', [$hotel, $plan]));
        document.querySelectorAll('[data-rest-pdf]').forEach((box) => {
            const input = box.querySelector('[data-rest-pdf-input]');
            const field = box.querySelector('[data-rest-pdf-field]');
            const link = box.querySelector('[data-rest-pdf-link]');
            const removeBtn = box.querySelector('[data-rest-pdf-remove]');
            if (input) input.addEventListener('change', () => {
                if (!input.files || !input.files[0]) return;
                const fd = new FormData();
                fd.append('pdf', input.files[0]);
                input.disabled = true;
                fetch(PDF_URL, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token() }, body: fd })
                    .then((r) => r.json())
                    .then((j) => {
                        if (j.path) { field.value = j.path; if (link) { link.href = j.url; link.hidden = false; } if (removeBtn) removeBtn.hidden = false; }
                        else if (j.error || j.message) alert(j.error || j.message);
                    })
                    .catch((e) => alert('Error al subir el PDF: ' + e.message))
                    .finally(() => { input.disabled = false; input.value = ''; });
            });
            if (removeBtn) removeBtn.addEventListener('click', () => {
                field.value = ''; if (link) link.hidden = true; removeBtn.hidden = true;
            });
        });

        // 5) Horario: al marcar «Cerrado» se ocultan las franjas de ese día.
        document.querySelectorAll('[data-hday]').forEach((day) => {
            const closed = day.querySelector('[data-hclosed]');
            const ranges = day.querySelector('[data-hranges]');
            if (closed && ranges) closed.addEventListener('change', () => { ranges.hidden = closed.checked; });
        });

        // 5b) «Predeterminado» → rellena las franjas de TODOS los días y los abre.
        const hdefApply = document.querySelector('[data-hdef-apply]');
        if (hdefApply) hdefApply.addEventListener('click', () => {
            const vals = [0, 1, 2, 3].map((i) => {
                const el = document.querySelector('[data-hdef="' + i + '"]');
                return el ? el.value : '';
            });
            document.querySelectorAll('[data-hday]').forEach((day) => {
                const closed = day.querySelector('[data-hclosed]');
                const ranges = day.querySelector('[data-hranges]');
                if (closed) closed.checked = false;
                if (ranges) {
                    ranges.hidden = false;
                    const ins = ranges.querySelectorAll('input[type="time"]');
                    vals.forEach((v, i) => { if (ins[i]) ins[i].value = v; });
                }
            });
        });
    })();
    </script>
    @endif
@endsection
