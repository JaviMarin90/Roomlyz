{{-- Campos del form de hotel. Compartido por create.blade y edit.blade. --}}

@php
    // AID de Booking global (configurado en /ajustes) para usar como placeholder por defecto.
    try {
        $globalAid = app(\App\Services\SettingsService::class)->get('booking_affiliate_id');
    } catch (\Throwable $e) {
        $globalAid = null;
    }
@endphp

<style>
    /* Forzamos 3 columnas en las secciones que lo necesitan (Plan, Tipo y Reservar).
       Colapsa a 1 columna en pantallas estrechas para que siga legible. */
    .form-grid--3 { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; }
    /* Campo que ocupa 2 de las 3 columnas (el Place ID, para que el indicador quepa al lado). */
    .field--span-2 { grid-column: span 2; }
    @media (max-width: 760px) {
        .form-grid--3 { grid-template-columns: 1fr !important; }
        .field--span-2 { grid-column: auto; }
    }
</style>

{{-- ── TIPO DE ALOJAMIENTO — arriba del todo: el Place ID es lo mas critico ── --}}
<div class="form-section">
    <h2 class="form-section__title">Tipo de alojamiento</h2>

    <div class="form-grid form-grid--3">
        <div class="field">
            <label for="property_type">Tipo</label>
            <select id="property_type" name="property_type">
                @foreach(['hotel' => 'Hotel', 'villa' => 'Villa', 'apartment' => 'Apartamento', 'rural' => 'Casa rural'] as $val => $lbl)
                    <option value="{{ $val }}" @selected(old('property_type', $hotel->property_type ?? 'hotel') === $val)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="field field--span-2">
            <label for="google_place_id">Google Place ID @unless($hotel->exists)<span class="req">*</span>@endunless</label>
            <div style="display:flex;align-items:center;gap:.7rem">
                <input id="google_place_id" name="google_place_id" type="text" maxlength="191"
                       style="flex:1;min-width:0"
                       value="{{ old('google_place_id', $hotel->google_place_id) }}"
                       placeholder="Pega la URL de Google Maps o el Place ID (ChIJ…)"
                       autocomplete="off" spellcheck="false"
                       data-place-id-check="{{ route('admin.hotels.place-id.check') }}"
                       data-place-id-ignore="{{ $hotel->exists ? $hotel->id : '' }}"
                       @unless($hotel->exists)required @endunless>
                {{-- Indicador de disponibilidad en tiempo real: gris (vacio), verde (libre), rojo (ocupado). --}}
                <div data-pid-status
                     style="display:flex;align-items:center;gap:.45rem;font-size:.85rem;font-weight:600;color:var(--ink-soft);white-space:nowrap;flex:0 0 auto">
                    <span data-pid-dot
                          style="width:13px;height:13px;border-radius:50%;background:#cbd5e1;flex:0 0 auto;transition:background .15s"></span>
                    <span data-pid-text></span>
                </div>
            </div>
            @error('google_place_id')<span class="field__error">{{ $message }}</span>@enderror
            {{-- Marca de confirmacion cuando el Place ID ya esta en otro hotel (modal abajo). --}}
            <input type="hidden" name="force_place_id" value="0" data-force-place-id>
        </div>
    </div>
</div>

{{-- ── INFORMACIÓN BÁSICA ── --}}
<div class="form-section">
    <h2 class="form-section__title">{{ __('admin.hotel_section_basic') }}</h2>

    <div class="form-grid">
        @php
            // El dominio de producción NUNCA debe precargarse con un subdominio roomlyz
            // (eso es la demo, va en su propio campo). Si dominio_demo es un subdominio
            // roomlyz lo ignoramos como fallback del campo de dominio propio.
            $baseDomain = (string) config('roomlyz.base_domain');
            $demoIsRoomlyzSub = $hotel->dominio_demo && \Illuminate\Support\Str::endsWith(strtolower($hotel->dominio_demo), '.'.$baseDomain);
            // Dominio propio: el activo (dominio_custom) o, si solo está reservado, el objetivo.
            $customValue = $hotel->dominio_custom
                ?: ($hotel->dominio_propio_objetivo
                ?: ((! $demoIsRoomlyzSub ? $hotel->dominio_demo : null) ?: $hotel->dominio_original));
            // Dónde publicar: 'custom' (dominio propio) o 'subdomain' (por defecto).
            $domainTarget = old('domain_target', $hotel->dominio_custom ? 'custom' : 'subdomain');
            // Etiqueta del subdominio (lo que va antes de .roomlyz.com).
            $subdomainValue = $demoIsRoomlyzSub
                ? substr($hotel->dominio_demo, 0, -strlen('.'.$baseDomain))
                : '';
        @endphp

        <div class="field">
            <label for="nombre">{{ __('admin.hotel_f_nombre') }} <span class="req">*</span></label>
            <input id="nombre" name="nombre" type="text" required maxlength="150"
                   value="{{ old('nombre', $hotel->nombre) }}">
            @error('nombre')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="domain_target">¿Dónde se publica la web?</label>
            <select id="domain_target" name="domain_target">
                <option value="subdomain" @selected($domainTarget === 'subdomain')>Subdominio Roomlyz</option>
                <option value="custom" @selected($domainTarget === 'custom')>Dominio propio</option>
            </select>
            @error('domain_target')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="email_contacto">{{ __('admin.hotel_f_email') }}</label>
            <input id="email_contacto" name="email_contacto" type="email" maxlength="255"
                   value="{{ old('email_contacto', $hotel->email_contacto) }}">
            @error('email_contacto')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="telefono">{{ __('admin.hotel_f_telefono') }}</label>
            <input id="telefono" name="telefono" type="text" maxlength="40"
                   value="{{ old('telefono', $hotel->telefono) }}">
            @error('telefono')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="numero_licencia">Nº de licencia</label>
            <input id="numero_licencia" name="numero_licencia" type="text" maxlength="60"
                   placeholder="VT-1234-AB"
                   value="{{ old('numero_licencia', $hotel->numero_licencia ?? '') }}">
            <span class="field__hint">Opcional. Si se rellena, aparece en el footer de la web del hotel.</span>
            @error('numero_licencia')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="social_instagram">Instagram</label>
            <input id="social_instagram" name="social_instagram" type="text" maxlength="255"
                   placeholder="https://instagram.com/tuhotel"
                   value="{{ old('social_instagram', $hotel->social_instagram ?? '') }}">
            <span class="field__hint">Opcional. Se usará en la sección de Marketing.</span>
            @error('social_instagram')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="dominio_custom">Dominio propio</label>
            <input id="dominio_custom" name="dominio_custom" type="text" maxlength="255"
                   placeholder="hotelvistamar.com"
                   value="{{ old('dominio_custom', $customValue) }}">
            <span class="field__hint">Dominio del cliente. Sin <code>https://</code> ni <code>www.</code>.</span>
            @error('dominio_custom')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="social_facebook">Facebook</label>
            <input id="social_facebook" name="social_facebook" type="text" maxlength="255"
                   placeholder="https://facebook.com/tuhotel"
                   value="{{ old('social_facebook', $hotel->social_facebook ?? '') }}">
            <span class="field__hint">Opcional. Se usará en la sección de Marketing.</span>
            @error('social_facebook')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field field--col-2">
            <label for="subdomain">Subdominio Roomlyz</label>
            <div style="display:flex;align-items:center;gap:.4rem">
                <input id="subdomain" name="subdomain" type="text" maxlength="63"
                       style="flex:1"
                       placeholder="villadalias"
                       data-slug-auto="{{ $hotel->exists ? '0' : '1' }}"
                       value="{{ old('subdomain', $subdomainValue) }}">
                <span style="color:var(--ink-soft);white-space:nowrap">.{{ $baseDomain }}</span>
            </div>
            <span class="field__hint">
                Escribe solo el nombre, sin puntos. La demo se publica en
                <code>{{ old('subdomain', $subdomainValue) ?: 'nombrehotel' }}.{{ $baseDomain }}</code>.
            </span>
            @error('subdomain')<span class="field__error">{{ $message }}</span>@enderror
            @error('dominio_demo')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field field--col-2">
            <label for="expired_redirect_url">Redirección 301 (opcional)</label>
            <input id="expired_redirect_url" name="expired_redirect_url" type="url" maxlength="500"
                   placeholder="https://www.booking.com/hotel/es/villa-dalias.html"
                   value="{{ old('expired_redirect_url', $hotel->expired_redirect_url ?? '') }}">
            <span class="field__hint">
                Si la demo expira sin contratar plan, todo el tráfico al dominio (con o sin www, cualquier ruta) hace <strong>301</strong> a esta URL.
                Útil para devolver al cliente a su listing de Booking o Airbnb si no contrata.
                Déjalo vacío si no quieres redirigir: el dominio mostrará el placeholder.
            </span>
            @error('expired_redirect_url')<span class="field__error">{{ $message }}</span>@enderror
        </div>
    </div>
</div>

{{-- ── PLAN / ESTADO / EXPIRACIÓN — 3 columnas en una línea ── --}}
<div class="form-section">
    <h2 class="form-section__title">{{ __('admin.hotel_section_plan') }}</h2>

    <div class="form-grid form-grid--3">
        <div class="field">
            <label for="plan_activo">{{ __('admin.hotel_f_plan') }} <span class="req">*</span></label>
            <select id="plan_activo" name="plan_activo" required>
                <option value="none" @selected(old('plan_activo', $hotel->plan_activo) === 'none')>
                    Sin plan
                </option>
                <option value="premium" @selected(old('plan_activo', $hotel->plan_activo) === 'premium')>
                    Plan de pago · 29€/mes
                </option>
                <option value="booking" @selected(old('plan_activo', $hotel->plan_activo) === 'booking')>
                    Plan gratuito Booking
                </option>
            </select>
            @error('plan_activo')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="estado">
                {{ __('admin.hotel_f_estado') }} <span class="req">*</span>
                @if($hotel->exists && $hotel->estado_set_by_admin)
                    <span style="font-size:.7rem;font-weight:600;background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:99px;margin-left:.4rem">
                        Manual · no expira
                    </span>
                @endif
            </label>
            <select id="estado" name="estado" required>
                @foreach(['demo','activo','suspendido','inactivo'] as $estado)
                    <option value="{{ $estado }}" @selected(old('estado', $hotel->estado) === $estado)>
                        {{ __('admin.hotel_status_'.$estado) }}
                    </option>
                @endforeach
            </select>
            <span class="field__hint">
                Si pones <strong>«Activo»</strong> sin plan contratado, se queda fijo y no se aplica la expiración automática.
                Cambiar a «Demo» o «Suspendido» libera el bloqueo.
            </span>
            @error('estado')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="demo_expires_at">{{ __('admin.hotel_f_demo_expires') }}</label>
            <input id="demo_expires_at" name="demo_expires_at" type="date"
                   value="{{ old('demo_expires_at', $hotel->demo_expires_at?->format('Y-m-d')) }}">
            @error('demo_expires_at')<span class="field__error">{{ $message }}</span>@enderror
        </div>
    </div>
</div>

{{-- ── BOTÓN RESERVAR (web PREMIUM, con modal de disponibilidad) ── --}}
<div class="form-section">
    <h2 class="form-section__title">Botón Reservar · web premium</h2>
    <p class="field__hint" style="margin-bottom:1rem">La web premium abre el modal de disponibilidad y luego lleva a la plataforma.</p>

    <div class="form-grid form-grid--3">
        <div class="field">
            <label for="reservation_platform">Plataforma</label>
            <select id="reservation_platform" name="reservation_platform">
                <option value="">— sin reserva online —</option>
                @foreach(['booking' => 'Booking.com', 'airbnb' => 'Airbnb', 'hotelescom' => 'Hoteles.com', 'expedia' => 'Expedia', 'vrbo' => 'Vrbo', 'direct' => 'Reserva directa', 'other' => 'Otra'] as $val => $lbl)
                    <option value="{{ $val }}" @selected(old('reservation_platform', $hotel->reservation_platform) === $val)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="reservation_url">URL de reserva</label>
            <input id="reservation_url" name="reservation_url" type="url" maxlength="500"
                   value="{{ old('reservation_url', $hotel->reservation_url) }}"
                   placeholder="https://www.booking.com/hotel/...">
            @error('reservation_url')<span class="field__error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="reservation_button_text">Texto del botón</label>
            <input id="reservation_button_text" name="reservation_button_text" type="text" maxlength="80"
                   value="{{ old('reservation_button_text', $hotel->reservation_button_text) }}"
                   placeholder="Reservar en Booking">
            <span class="field__hint">Vacío = texto por defecto.</span>
        </div>
    </div>
</div>

{{-- ── META (idioma, país) — solo al editar. Al crear, el idioma por defecto es siempre español. --}}
@if($hotel->exists)
<div class="form-section">
    <h2 class="form-section__title">{{ __('admin.hotel_section_meta') }}</h2>

    <div class="form-grid">
        <div class="field">
            <label for="idioma_default">{{ __('admin.hotel_f_idioma') }} <span class="req">*</span></label>
            <select id="idioma_default" name="idioma_default" required>
                @foreach(config('roomlyz.locales') as $code => $locale)
                    <option value="{{ $code }}" @selected(old('idioma_default', $hotel->idioma_default) === $code)>
                        {{ $locale['native'] }}
                    </option>
                @endforeach
            </select>
            @error('idioma_default')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="pais">{{ __('admin.hotel_f_pais') }} <span class="req">*</span></label>
            <input id="pais" name="pais" type="text" maxlength="2" minlength="2" required
                   value="{{ old('pais', $hotel->pais) }}" style="text-transform:uppercase">
            @error('pais')<span class="field__error">{{ $message }}</span>@enderror
        </div>
    </div>
</div>
@endif

{{-- ── MODAL: Place ID duplicado ──
     Aparece solo cuando, al guardar, el Place ID ya estaba vinculado a otro hotel.
     "VER HOTEL" abre la ficha de ese hotel; "CONTINUAR IGUALMENTE" reenvia el form
     con force_place_id=1 (lo crea/guarda igual); la X cierra para corregir el ID. --}}
@if(session('place_id_conflict'))
    @php $pidConflict = session('place_id_conflict'); @endphp
    <div data-pid-modal
         style="position:fixed;inset:0;z-index:1000;display:flex;align-items:center;justify-content:center;padding:1rem">
        <div data-pid-close style="position:absolute;inset:0;background:rgba(14,22,40,.55)"></div>
        <div role="dialog" aria-modal="true" aria-label="Place ID duplicado"
             style="position:relative;background:#fff;border-radius:14px;max-width:460px;width:100%;padding:1.8rem;box-shadow:0 30px 80px -20px rgba(0,0,0,.5)">
            <button type="button" data-pid-close aria-label="Cerrar"
                    style="position:absolute;top:.4rem;right:.7rem;border:0;background:transparent;font-size:1.8rem;line-height:1;cursor:pointer;color:#8a8f98">&times;</button>
            <h3 style="margin:0 0 .8rem;font-size:1.2rem;color:#0e3a5f">Place ID duplicado</h3>
            <p style="margin:0 0 1.5rem;color:#4a5568;line-height:1.55">
                Este Place ID ya está vinculado al hotel <strong>{{ $pidConflict['name'] }}</strong>.
                Compruébalo o continúa igualmente si es correcto.
            </p>
            <div style="display:flex;gap:.6rem;flex-wrap:wrap">
                <a href="{{ $pidConflict['edit_url'] }}" class="btn btn--secondary"
                   style="flex:1;justify-content:center;text-align:center;white-space:nowrap">VER HOTEL</a>
                <button type="submit" data-pid-continue class="btn btn--primary"
                        style="flex:1;justify-content:center;white-space:nowrap">CONTINUAR IGUALMENTE</button>
            </div>
        </div>
    </div>
    <script @nonce>
    (function () {
        var modal = document.querySelector('[data-pid-modal]');
        if (!modal) return;
        // Cerrar (X o fondo): quita el modal sin hacer nada, para corregir el ID.
        modal.querySelectorAll('[data-pid-close]').forEach(function (el) {
            el.addEventListener('click', function () { modal.remove(); });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && document.body.contains(modal)) modal.remove();
        });
        // Continuar igualmente: marca el forzado antes de enviar el formulario.
        var cont = modal.querySelector('[data-pid-continue]');
        var force = document.querySelector('[data-force-place-id]');
        if (cont && force) {
            cont.addEventListener('click', function () { force.value = '1'; });
        }
    })();
    </script>
@endif

{{-- ── TRACKING / AFILIADO BOOKING ── --}}
<div class="form-section">
    <h2 class="form-section__title">{{ __('admin.tracking_section_title') }}</h2>
    <p class="field__hint" style="margin-bottom:1rem">{{ __('admin.tracking_section_hint') }}</p>

    <div class="form-grid">
        <div class="field field--col-2">
            <label for="booking_affiliate_id">{{ __('admin.tracking_aid_label') }}</label>
            <input id="booking_affiliate_id" name="booking_affiliate_id" type="text" maxlength="20"
                   placeholder="{{ $globalAid ?: '1234567' }}"
                   value="{{ old('booking_affiliate_id', $hotel->booking_affiliate_id) }}">
            <span class="field__hint">
                @if($globalAid)
                    Si lo dejas vacío, se usa el AID global de <a href="{{ route('admin.settings.edit') }}">Ajustes</a> (<code>{{ $globalAid }}</code>).
                @else
                    Vacío = sin AID. Configura el AID global en <a href="{{ route('admin.settings.edit') }}">Ajustes</a> para que se aplique a todos los hoteles.
                @endif
            </span>
            @error('booking_affiliate_id')<span class="field__error">{{ $message }}</span>@enderror
        </div>
    </div>
</div>

{{-- ── CRM OUTREACH (interno) — solo al editar, no en el alta ── --}}
@if($hotel->exists)
<div class="form-section">
    <h2 class="form-section__title">{{ __('admin.outreach_section_title') }}</h2>
    <p class="field__hint" style="margin-bottom:1rem">{{ __('admin.outreach_section_hint') }}</p>

    <div class="form-grid">
        <div class="field">
            <label for="outreach_status">{{ __('admin.outreach_label') }}</label>
            <select id="outreach_status" name="outreach_status">
                @foreach(['sin_contactar','email_enviado','whatsapp_enviado','demo_activa','negociando','cliente','descartado'] as $st)
                    <option value="{{ $st }}" @selected(old('outreach_status', $hotel->outreach_status ?? 'sin_contactar') === $st)>
                        {{ __('admin.outreach_status_'.$st) }}
                    </option>
                @endforeach
            </select>
            @error('outreach_status')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="last_contact_at">{{ __('admin.outreach_last_contact') }}</label>
            <input id="last_contact_at" name="last_contact_at" type="date"
                   value="{{ old('last_contact_at', $hotel->last_contact_at?->format('Y-m-d')) }}">
            @error('last_contact_at')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="contact_email">{{ __('admin.outreach_contact_email') }}</label>
            <input id="contact_email" name="contact_email" type="email" maxlength="255"
                   placeholder="info@hotel.com"
                   value="{{ old('contact_email', $hotel->contact_email) }}">
            @error('contact_email')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="contact_phone">{{ __('admin.outreach_contact_phone') }}</label>
            <input id="contact_phone" name="contact_phone" type="text" maxlength="40"
                   placeholder="+34 600 000 000"
                   value="{{ old('contact_phone', $hotel->contact_phone) }}">
            @error('contact_phone')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field field--col-2">
            <label for="outreach_notes">{{ __('admin.outreach_notes') }}</label>
            <textarea id="outreach_notes" name="outreach_notes" rows="4" maxlength="5000"
                      placeholder="{{ __('admin.outreach_notes_placeholder') }}">{{ old('outreach_notes', $hotel->outreach_notes) }}</textarea>
            @error('outreach_notes')<span class="field__error">{{ $message }}</span>@enderror
        </div>
    </div>
</div>
@endif

{{-- Al cambiar el idioma por defecto del hotel, sincronizamos el código de país.
     Lee el ISO definido en config('roomlyz.locales') (es-ES → ES, en-GB → GB, etc.). --}}
@php
    $localeToCountry = [];
    foreach (config('roomlyz.locales', []) as $code => $meta) {
        $iso = $meta['iso'] ?? '';
        $parts = explode('-', $iso);
        $localeToCountry[$code] = isset($parts[1]) ? strtoupper($parts[1]) : strtoupper($code);
    }
@endphp
<script @nonce>
(function () {
    const map = {!! json_encode($localeToCountry) !!};
    const idi = document.getElementById('idioma_default');
    const pais = document.getElementById('pais');
    if (! idi || ! pais) return;
    idi.addEventListener('change', function () {
        const country = map[idi.value] || idi.value.toUpperCase();
        pais.value = country;
    });
})();
</script>

<script @nonce>
(function () {
    // 1) Autogenera el subdominio desde el nombre (solo al crear y mientras el
    //    usuario no escriba el subdominio a mano). "Hotel Aspavientos B&B" -> "hotel-aspavientos-bb".
    const nombre = document.getElementById('nombre');
    const sub = document.getElementById('subdomain');
    if (nombre && sub) {
        let autoFill = sub.dataset.slugAuto === '1' && sub.value.trim() === '';
        const slugify = function (s) {
            return s.toString().normalize('NFD').replace(/[̀-ͯ]/g, '') // quita acentos
                .toLowerCase()
                .replace(/&/g, '')             // "B&B" -> "bb"
                .replace(/[^a-z0-9]+/g, '-')   // resto no alfanumérico -> guion
                .replace(/^-+|-+$/g, '');      // sin guiones en los extremos
        };
        sub.addEventListener('input', function () { autoFill = false; }); // el usuario toma el control
        nombre.addEventListener('input', function () {
            if (autoFill) sub.value = slugify(nombre.value);
        });
    }

    // 2) Al escribir la Redirección 301 (Booking), rellena el botón Reservar
    //    premium: plataforma = Booking y URL de reserva = esa misma URL.
    const redir = document.getElementById('expired_redirect_url');
    const platf = document.getElementById('reservation_platform');
    const resUrl = document.getElementById('reservation_url');
    if (redir && platf && resUrl) {
        redir.addEventListener('input', function () {
            const v = redir.value.trim();
            if (v === '') return;
            platf.value = 'booking';
            resUrl.value = v;
        });
    }
})();
</script>

{{-- Place ID: limpia la URL pegada (deja solo ChI…) y comprueba disponibilidad en vivo. --}}
<script @nonce>
(function () {
    const input = document.getElementById('google_place_id');
    if (!input) return;
    const checkUrl = input.dataset.placeIdCheck;
    const ignoreId = input.dataset.placeIdIgnore || '';
    const status = document.querySelector('[data-pid-status]');
    const dot = status ? status.querySelector('[data-pid-dot]') : null;
    const text = status ? status.querySelector('[data-pid-text]') : null;
    const SOFT = 'var(--ink-soft)';

    // Todos los Place ID empiezan por "ChI"; extrae ese trozo de una URL o texto.
    function extractPlaceId(raw) {
        const m = String(raw).match(/ChI[A-Za-z0-9_-]+/);
        return m ? m[0] : String(raw).trim();
    }

    function setStatus(color, label, textColor) {
        if (dot) dot.style.background = color;
        if (text) text.textContent = label;
        if (status) status.style.color = textColor || color;
    }

    let timer = null;

    function check(placeId) {
        if (placeId === '') {
            setStatus('#cbd5e1', 'Introduce un Place ID para comprobar', SOFT);
            return;
        }
        setStatus('#cbd5e1', 'Comprobando…', SOFT);
        const url = checkUrl + '?place_id=' + encodeURIComponent(placeId)
            + (ignoreId ? '&ignore=' + encodeURIComponent(ignoreId) : '');
        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                // Descarta la respuesta si el usuario ya cambio el valor.
                if (extractPlaceId(input.value) !== placeId) return;
                if (data.status === 'available') {
                    setStatus('#16a34a', 'Disponible', '#16a34a');
                } else if (data.status === 'taken') {
                    setStatus('#dc2626', 'No disponible · ya está en «' + data.name + '»', '#dc2626');
                } else {
                    setStatus('#cbd5e1', 'Introduce un Place ID para comprobar', SOFT);
                }
            })
            .catch(function () {
                setStatus('#cbd5e1', 'No se pudo comprobar', SOFT);
            });
    }

    input.addEventListener('input', function () {
        // 1) Si han pegado una URL, deja solo el Place ID.
        const cleaned = extractPlaceId(input.value);
        if (cleaned !== input.value) input.value = cleaned;
        // 2) Debounce de la comprobacion contra la BD.
        clearTimeout(timer);
        const current = input.value.trim();
        timer = setTimeout(function () { check(current); }, 350);
    });

    // Comprobacion inicial si el campo ya trae valor (edicion u old()).
    if (input.value.trim() !== '') check(extractPlaceId(input.value));
})();
</script>

