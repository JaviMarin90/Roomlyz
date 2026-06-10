@extends('admin.layouts.app', [
    'title' => __('admin.settings_title'),
    'currentRoute' => 'settings',
])

@section('topbar')
    <div class="topbar__row" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap">
        <div>
            <span class="eyebrow">{{ __('admin.nav_settings') }}</span>
            <h1>{{ __('admin.settings_h1') }}</h1>
            <p class="topbar__sub">{{ __('admin.settings_sub') }}</p>
        </div>
        <a href="{{ route('admin.settings.email') }}" class="btn btn--secondary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="vertical-align:-3px;margin-right:.35rem"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 7L2 7"/></svg>
            Diagnóstico de email
        </a>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" class="form" novalidate enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- ─────── Datos fiscales del emisor (Roomlyz) ─────── --}}
        <div class="form-section">
            <h2 class="form-section__title">🧾 Datos fiscales del emisor</h2>
            <p class="field__hint" style="margin-bottom:1rem">
                Estos datos se imprimen en TODAS las facturas que emite Roomlyz a tus clientes. Se guardan como snapshot inmutable en cada factura, así que si los cambias luego, las facturas ya emitidas conservan los datos antiguos.
            </p>

            <div class="form-grid">
                <div class="field">
                    <label for="tax_company_name">Nombre comercial</label>
                    <input id="tax_company_name" name="tax_company_name" type="text" maxlength="120"
                           value="{{ old('tax_company_name', $values['tax_company_name']) }}"
                           placeholder="Roomlyz">
                    <span class="field__hint">Ej: <code>Roomlyz</code>. Es el nombre con el que tu marca aparece en la factura.</span>
                </div>
                <div class="field">
                    <label for="tax_legal_name">Razón social (titular fiscal)</label>
                    <input id="tax_legal_name" name="tax_legal_name" type="text" maxlength="191"
                           value="{{ old('tax_legal_name', $values['tax_legal_name']) }}"
                           placeholder="Javier Marín Bernal">
                    <span class="field__hint">Tu nombre fiscal (autónomo) o el de la S.L. Aparece debajo del nombre comercial.</span>
                </div>
                <div class="field">
                    <label for="tax_legal_id">NIF / CIF / DNI</label>
                    <input id="tax_legal_id" name="tax_legal_id" type="text" maxlength="32"
                           value="{{ old('tax_legal_id', $values['tax_legal_id']) }}"
                           placeholder="77759458T">
                </div>
                <div class="field">
                    <label for="tax_email">Email del emisor</label>
                    <input id="tax_email" name="tax_email" type="email" maxlength="191"
                           value="{{ old('tax_email', $values['tax_email']) }}"
                           placeholder="javier@roomlyz.com">
                </div>
                <div class="field field--col-2">
                    <label for="tax_street">Dirección fiscal (calle + nº + piso)</label>
                    <input id="tax_street" name="tax_street" type="text" maxlength="191"
                           value="{{ old('tax_street', $values['tax_street']) }}"
                           placeholder="Camino de Murcia, 91, 2E">
                </div>
                <div class="field">
                    <label for="tax_postal_code">Código postal</label>
                    <input id="tax_postal_code" name="tax_postal_code" type="text" maxlength="20"
                           value="{{ old('tax_postal_code', $values['tax_postal_code']) }}"
                           placeholder="30530">
                </div>
                <div class="field">
                    <label for="tax_city">Localidad</label>
                    <input id="tax_city" name="tax_city" type="text" maxlength="80"
                           value="{{ old('tax_city', $values['tax_city']) }}"
                           placeholder="Cieza">
                </div>
                <div class="field">
                    <label for="tax_province">Provincia / región</label>
                    <input id="tax_province" name="tax_province" type="text" maxlength="80"
                           value="{{ old('tax_province', $values['tax_province']) }}"
                           placeholder="Murcia">
                </div>
                <div class="field">
                    <label for="tax_country">País (2 letras ISO)</label>
                    <input id="tax_country" name="tax_country" type="text" maxlength="2" minlength="2"
                           value="{{ old('tax_country', $values['tax_country']) }}"
                           placeholder="ES" style="text-transform:uppercase">
                </div>
            </div>
        </div>

        {{-- ─────── Tracking / Booking afiliados ─────── --}}
        <div class="form-section">
            <h2 class="form-section__title">{{ __('admin.settings_section_tracking') }}</h2>
            <p class="field__hint" style="margin-bottom:1rem">{{ __('admin.settings_section_tracking_hint') }}</p>

            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="booking_affiliate_id">{{ __('admin.settings_aid_label') }}</label>
                    <input id="booking_affiliate_id" name="booking_affiliate_id" type="text" maxlength="20"
                           placeholder="1234567"
                           value="{{ old('booking_affiliate_id', $values['booking_affiliate_id']) }}">
                    <span class="field__hint">{{ __('admin.settings_aid_hint') }}</span>
                    @error('booking_affiliate_id')<span class="field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">🖼️ Generar imagen</h2>
            <p class="field__hint" style="margin-bottom:1rem">El botón «Generar imagen» del editor busca en <strong>Bing Images</strong> (sin API). Si Bing bloquea la IP del servidor, pon aquí varios proxies (uno por línea): se barajan y, si uno falla, se reintenta con otro automáticamente.</p>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="image_scraper_proxies">Proxies (opcional, uno por línea)</label>
                    <textarea id="image_scraper_proxies" name="image_scraper_proxies" rows="4"
                              placeholder="123.45.67.89:8080:usuario:contraseña">{{ old('image_scraper_proxies', $values['image_scraper_proxies']) }}</textarea>
                    <span class="field__hint">Formato <code>ip:puerto:usuario:contraseña</code> (usuario y contraseña opcionales).</span>
                    @error('image_scraper_proxies')<span class="field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- ─────── Homepage — Hotel demo ─────── --}}
        <div class="form-section">
            <h2 class="form-section__title">🏨 Hotel demo de la homepage</h2>
            <p class="field__hint" style="margin-bottom:1rem">
                Configura el caso de éxito que sale en roomlyz.com. La imagen, el nombre, la URL y las valoraciones son editables.
            </p>

            <div class="form-grid">
                <div class="field">
                    <label for="home_demo_hotel_name">Nombre del hotel demo</label>
                    <input id="home_demo_hotel_name" name="home_demo_hotel_name" type="text" maxlength="120"
                           value="{{ old('home_demo_hotel_name', $values['home_demo_hotel_name']) }}">
                </div>

                <div class="field">
                    <label for="home_demo_hotel_url">URL pública del hotel demo (clicable)</label>
                    <input id="home_demo_hotel_url" name="home_demo_hotel_url" type="url" maxlength="255"
                           placeholder="https://acquazzurraholidays.com"
                           value="{{ old('home_demo_hotel_url', $values['home_demo_hotel_url']) }}">
                </div>

                <div class="field">
                    <label for="home_demo_hotel_rating">Valoración Booking (ej: 8.8)</label>
                    <input id="home_demo_hotel_rating" name="home_demo_hotel_rating" type="text" maxlength="8"
                           value="{{ old('home_demo_hotel_rating', $values['home_demo_hotel_rating']) }}">
                </div>

                <div class="field">
                    <label for="home_demo_hotel_rooms">Nº habitaciones</label>
                    <input id="home_demo_hotel_rooms" name="home_demo_hotel_rooms" type="text" maxlength="16"
                           value="{{ old('home_demo_hotel_rooms', $values['home_demo_hotel_rooms']) }}">
                </div>

                <div class="field">
                    <label for="home_demo_hotel_reviews">Nº reseñas</label>
                    <input id="home_demo_hotel_reviews" name="home_demo_hotel_reviews" type="text" maxlength="16"
                           value="{{ old('home_demo_hotel_reviews', $values['home_demo_hotel_reviews']) }}">
                </div>

                <div class="field field--col-2">
                    <label for="home_demo_hotel_image_upload">Imagen del hotel demo (JPG/PNG/WebP, máx 5MB)</label>
                    <input id="home_demo_hotel_image_upload" name="home_demo_hotel_image_upload" type="file" accept="image/jpeg,image/png,image/webp">
                    @if($values['home_demo_hotel_image'])
                        <p style="margin-top:0.5rem;font-size:0.85rem;color:var(--ink-mute)">
                            Actual: <a href="{{ $values['home_demo_hotel_image'] }}" target="_blank">{{ $values['home_demo_hotel_image'] }}</a>
                        </p>
                    @else
                        <p style="margin-top:0.5rem;font-size:0.85rem;color:var(--ink-mute)">
                            Si no subes nada, se usa la imagen actual de Unsplash.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ─────── Demos clicables Basic/Premium ─────── --}}
        <div class="form-section">
            <h2 class="form-section__title">🎯 Demos públicas de los planes</h2>
            <p class="field__hint" style="margin-bottom:1rem">
                URLs que se enlazan desde los botones "Ver demo de plan…" en la homepage. Mete enlaces a webs reales que ejemplifiquen cada plan.
            </p>
            <div class="form-grid">
                <div class="field">
                    <label for="home_demo_basic_url">URL demo plan Basic</label>
                    <input id="home_demo_basic_url" name="home_demo_basic_url" type="url" maxlength="255"
                           placeholder="https://demo-basic.roomlyz.com"
                           value="{{ old('home_demo_basic_url', $values['home_demo_basic_url']) }}">
                </div>
                <div class="field">
                    <label for="home_demo_premium_url">URL demo plan Premium</label>
                    <input id="home_demo_premium_url" name="home_demo_premium_url" type="url" maxlength="255"
                           placeholder="https://acquazzurraholidays.com"
                           value="{{ old('home_demo_premium_url', $values['home_demo_premium_url']) }}">
                </div>
            </div>
        </div>

        {{-- ─────── Contador y WhatsApp ─────── --}}
        <div class="form-section">
            <h2 class="form-section__title">📊 Contador y contacto</h2>

            <div class="form-grid">
                <div class="field">
                    <label for="home_hotel_counter_base">Base del contador de hoteles</label>
                    <input id="home_hotel_counter_base" name="home_hotel_counter_base" type="number" min="0" max="99999"
                           value="{{ old('home_hotel_counter_base', $values['home_hotel_counter_base']) }}">
                    <span class="field__hint">Se suma a los hoteles activos reales. Pon 143 para empezar.</span>
                </div>

                <div class="field">
                    <label for="home_whatsapp_number">WhatsApp (sin espacios, con prefijo)</label>
                    <input id="home_whatsapp_number" name="home_whatsapp_number" type="text" maxlength="32"
                           placeholder="34868048819"
                           value="{{ old('home_whatsapp_number', $values['home_whatsapp_number']) }}">
                    <span class="field__hint">El número al que se enlaza el botón WhatsApp del homepage.</span>
                </div>
            </div>
        </div>

        {{-- ─────── Textos de marketing (pasos + mensajes spintax) ─────── --}}
        <div class="form-section">
            <h2 class="form-section__title">📣 Textos de marketing</h2>
            <p class="field__hint" style="margin-bottom:1rem">
                Crea los pasos del embudo de outreach y, dentro de cada uno, los mensajes (spintax en español).
                Cada mensaje tiene 4 variantes según <strong>TIPO</strong> y <strong>TRATO</strong>: cambia los selectores
                de abajo para editar cada combinación. Máximo <strong>6 mensajes en total</strong> (uno por punto del embudo).
            </p>

            <div style="display:flex;gap:1rem;flex-wrap:wrap;align-items:flex-end;margin-bottom:1rem">
                <div class="field" style="margin:0">
                    <label for="mks-tipo">TIPO</label>
                    <select id="mks-tipo">
                        <option value="ficha">Ficha sin dominio</option>
                        <option value="expirado">Dominio expirado</option>
                    </select>
                </div>
                <div class="field" style="margin:0">
                    <label for="mks-trato">TRATO</label>
                    <select id="mks-trato">
                        <option value="vosotros">De vosotros</option>
                        <option value="tu">De tú</option>
                    </select>
                </div>
                <div style="margin-left:auto;font-weight:700;color:var(--ink-soft,#6b7785)">
                    <span id="mks-count">0</span>/6 mensajes
                </div>
            </div>

            <p class="field__hint" style="margin-bottom:1rem">
                Placeholders: <code>[HOTEL]</code> <code>[DOMINIO]</code> <code>[URL]</code> <code>[USER]</code> <code>[PASSWORD]</code>
                <code>[SALUDO]</code> (Buenos días/tardes). Spintax: <code>{texto a|texto b|texto c}</code> elige uno al azar.
                Negritas de WhatsApp con <code>*asteriscos*</code>.
            </p>

            <div id="mks-steps"></div>

            <div style="display:flex;gap:.6rem;margin-top:1rem">
                <button type="button" class="btn btn--secondary" id="mks-add-step">+ Añadir paso</button>
            </div>

            @error('marketing_steps')<span class="field__error" style="display:block;margin-top:.6rem">{{ $message }}</span>@enderror
            <input type="hidden" name="marketing_steps" id="mks-data">
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn--primary">{{ __('admin.settings_save') }}</button>
        </div>
    </form>

    <style>
        .mks-step{border:1px solid var(--line,#e6e9ef);border-radius:12px;padding:1rem 1.1rem;margin-bottom:1rem;background:#fcfbf8}
        .mks-step__head{display:flex;gap:.6rem;align-items:center;margin-bottom:.8rem}
        .mks-step__name{font:inherit;font-weight:700;padding:.5rem .7rem;border:1px solid #dcd8cf;border-radius:8px;flex:1}
        .mks-msg{border:1px solid #ece9e1;border-radius:10px;padding:.7rem .8rem;margin-bottom:.7rem;background:#fff}
        .mks-msg__bar{display:flex;align-items:center;gap:1rem;margin-bottom:.5rem;flex-wrap:wrap}
        .mks-msg__num{font-weight:800;color:var(--accent,#c9a25a)}
        .mks-msg__price{display:inline-flex;align-items:center;gap:.4rem;font-size:.82rem;color:#6b7785;cursor:pointer}
        .mks-msg textarea{font:inherit;width:100%;min-height:120px;resize:vertical;padding:.7rem .8rem;border:1px solid #dcd8cf;border-radius:8px;line-height:1.5}
        .mks-x{margin-left:auto;border:1px solid #f0b3ad;background:#fff;color:#b3261e;border-radius:7px;padding:.3rem .6rem;cursor:pointer;font-weight:700;font-size:.8rem}
        .mks-addmsg{border:1px dashed #cdd2da;background:#fff;border-radius:8px;padding:.5rem .9rem;cursor:pointer;font-weight:600;font-size:.85rem;color:var(--ink,#0e3a5f)}
        .mks-addmsg:disabled{opacity:.45;cursor:default}
    </style>

    <script @nonce>
    (function () {
        const VKEYS = ['ficha|vosotros', 'ficha|tu', 'expirado|vosotros', 'expirado|tu'];
        const MAX = 6;
        let model = @json($values['marketing_steps']);
        if (!Array.isArray(model)) model = [];

        const stepsEl = document.getElementById('mks-steps');
        const tipoSel = document.getElementById('mks-tipo');
        const tratoSel = document.getElementById('mks-trato');
        const countEl = document.getElementById('mks-count');
        const addStepBtn = document.getElementById('mks-add-step');
        const dataInput = document.getElementById('mks-data');
        const form = dataInput.closest('form');

        function curKey() { return tipoSel.value + '|' + tratoSel.value; }
        function totalMsgs() { return model.reduce((n, s) => n + (s.messages ? s.messages.length : 0), 0); }
        function emptyVariants() { const v = {}; VKEYS.forEach(k => v[k] = ''); return v; }

        function render() {
            const key = curKey();
            stepsEl.innerHTML = '';
            let globalNum = 0;
            model.forEach(function (step, si) {
                const card = document.createElement('div');
                card.className = 'mks-step';

                const head = document.createElement('div');
                head.className = 'mks-step__head';
                const name = document.createElement('input');
                name.className = 'mks-step__name';
                name.type = 'text';
                name.maxLength = 120;
                name.placeholder = 'Nombre del paso (ej. SALUDO INICIAL)';
                name.value = step.name || '';
                name.addEventListener('input', function () { model[si].name = name.value; });
                const delStep = document.createElement('button');
                delStep.type = 'button';
                delStep.className = 'mks-x';
                delStep.textContent = '🗑 Paso';
                delStep.addEventListener('click', function () { model.splice(si, 1); render(); });
                head.appendChild(name);
                head.appendChild(delStep);
                card.appendChild(head);

                (step.messages || []).forEach(function (msg, mi) {
                    globalNum++;
                    const block = document.createElement('div');
                    block.className = 'mks-msg';

                    const bar = document.createElement('div');
                    bar.className = 'mks-msg__bar';
                    const num = document.createElement('span');
                    num.className = 'mks-msg__num';
                    num.textContent = 'Mensaje ' + globalNum;
                    const priceLbl = document.createElement('label');
                    priceLbl.className = 'mks-msg__price';
                    const priceChk = document.createElement('input');
                    priceChk.type = 'checkbox';
                    priceChk.checked = !!msg.price_image;
                    priceChk.addEventListener('change', function () { model[si].messages[mi].price_image = priceChk.checked; });
                    priceLbl.appendChild(priceChk);
                    priceLbl.appendChild(document.createTextNode(' Avisar imagen de precio'));
                    const delMsg = document.createElement('button');
                    delMsg.type = 'button';
                    delMsg.className = 'mks-x';
                    delMsg.textContent = '✕';
                    delMsg.addEventListener('click', function () { model[si].messages.splice(mi, 1); render(); });
                    bar.appendChild(num);
                    bar.appendChild(priceLbl);
                    bar.appendChild(delMsg);
                    block.appendChild(bar);

                    const ta = document.createElement('textarea');
                    if (!msg.variants) msg.variants = emptyVariants();
                    ta.value = msg.variants[key] || '';
                    ta.addEventListener('input', function () { model[si].messages[mi].variants[key] = ta.value; });
                    block.appendChild(ta);

                    card.appendChild(block);
                });

                const addMsg = document.createElement('button');
                addMsg.type = 'button';
                addMsg.className = 'mks-addmsg';
                addMsg.textContent = '+ Mensaje';
                addMsg.disabled = totalMsgs() >= MAX;
                addMsg.addEventListener('click', function () {
                    if (totalMsgs() >= MAX) return;
                    if (!model[si].messages) model[si].messages = [];
                    model[si].messages.push({ price_image: false, variants: emptyVariants() });
                    render();
                });
                card.appendChild(addMsg);

                stepsEl.appendChild(card);
            });

            countEl.textContent = totalMsgs();
            addStepBtn.disabled = totalMsgs() >= MAX;
        }

        tipoSel.addEventListener('change', render);
        tratoSel.addEventListener('change', render);
        addStepBtn.addEventListener('click', function () {
            model.push({ name: '', messages: [] });
            render();
        });
        form.addEventListener('submit', function () {
            dataInput.value = JSON.stringify(model);
        });

        render();
    })();
    </script>
@endsection
