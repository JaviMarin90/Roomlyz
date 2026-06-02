@extends('admin.layouts.app', [
    'title' => 'Marketing · '.$hotel->nombre,
    'currentRoute' => 'hotels',
])

@php
    // Etiqueta (bandera + nombre nativo) de un idioma.
    $flagLabel = function (?string $code) use ($locales) {
        if (! $code) return '';
        $name = $locales[$code]['native'] ?? strtoupper($code);
        return '<img src="/img/flags/'.$code.'.svg" width="22" height="14" alt=""> '.e($name);
    };
    $nativeMap = collect($locales)->map(fn ($l) => $l['native'] ?? '')->toArray();
    $stepKeys = array_keys($stepsMeta);
@endphp

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.edit', $hotel) }}" class="topbar__back">← {{ $hotel->nombre }}</a>
            <h1>Marketing</h1>
            <p class="topbar__sub">Mensajes de outreach para meter al hotel en el embudo. Vinculado al estado de contacto.</p>
        </div>
    </div>
@endsection

@section('content')
<style>
    .mkt-card{background:#fff;border:1px solid var(--line,#e6e9ef);border-radius:14px;padding:1.4rem 1.6rem;margin-bottom:1.4rem}
    .mkt-card__title{margin:0 0 1rem;font-size:1.05rem;color:var(--ink,#0e3a5f)}
    .mkt-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem}
    .mkt-field{display:flex;flex-direction:column;gap:.35rem}
    .mkt-field--full{grid-column:1 / -1}
    .mkt-field label{font-size:.8rem;font-weight:600;color:var(--ink-soft,#6b7785)}
    .mkt-field__row{display:flex;align-items:center;justify-content:space-between;gap:.6rem}
    .mkt-recovery{display:inline-flex;align-items:center;gap:.35rem;font-size:.75rem;font-weight:700;color:var(--accent,#c9a25a);cursor:pointer;text-transform:uppercase;letter-spacing:.03em}
    .mkt-recovery input{width:15px;height:15px;cursor:pointer}
    .mkt-field input,.mkt-field textarea,.mkt-field select{font:inherit;padding:.6rem .7rem;border:1px solid #dcd8cf;border-radius:9px;width:100%;background:#fff}
    .mkt-field textarea{resize:vertical;min-height:64px}
    .mkt-save{margin-top:1.1rem;display:flex;justify-content:flex-end}

    .mkt-langs{display:grid;grid-template-columns:1fr 1fr;gap:1.2rem;margin-bottom:1.6rem}
    .mkt-lang label{display:block;font-size:.8rem;font-weight:700;color:var(--ink-soft,#6b7785);margin-bottom:.4rem}
    .lang-pick{display:flex;align-items:center;gap:.55rem;background:#fff;border:1px solid #dcd8cf;border-radius:10px;padding:.15rem .7rem}
    .lang-pick img{border-radius:3px;flex:none;box-shadow:0 0 0 1px rgba(0,0,0,.06)}
    .lang-pick select{font:inherit;border:0;background:transparent;padding:.6rem .2rem;width:100%;cursor:pointer}
    .lang-pick select:focus{outline:none}

    .mkt-step{background:#fff;border:1px solid var(--line,#e6e9ef);border-radius:14px;padding:1.5rem 1.6rem;margin-bottom:1.2rem;position:relative}
    .mkt-step__head{display:flex;align-items:center;gap:.6rem;margin:0 0 1.1rem}
    .mkt-step__num{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:50%;background:var(--accent,#c9a25a);color:#fff;font-weight:800;font-size:.85rem;flex:none}
    .mkt-step__title{margin:0;font-size:1.05rem;letter-spacing:.04em;text-transform:uppercase;color:var(--ink,#0e3a5f)}
    .mkt-step__lock{margin-left:auto;font-size:.8rem;color:var(--ink-soft,#8a8f98);display:none}
    .mkt-step.is-locked{opacity:.55}
    .mkt-step.is-locked .mkt-step__lock{display:inline}

    .mkt-tas{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
    .mkt-ta__label{display:flex;align-items:center;gap:.45rem;font-size:.82rem;font-weight:700;color:var(--ink,#0e3a5f);margin-bottom:.4rem}
    .mkt-ta__label img{border-radius:3px;box-shadow:0 0 0 1px rgba(0,0,0,.06)}
    .mkt-ta__wrap{position:relative}
    .mkt-ta__wrap textarea{font:inherit;width:100%;min-height:150px;resize:vertical;padding:.8rem .9rem;padding-right:2.4rem;border:1px solid #dcd8cf;border-radius:10px;line-height:1.5}
    .mkt-copy{position:absolute;top:.5rem;right:.5rem;border:1px solid #e2e0d8;background:#fff;border-radius:8px;width:30px;height:30px;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;color:#8a8f98;padding:0}
    .mkt-copy:hover{color:var(--ink,#0e3a5f);border-color:#cdd2da}
    .mkt-copy.is-copied{color:#2d6a3f;border-color:#2d6a3f}

    .mkt-actions{margin-top:1rem;display:flex;gap:.6rem;flex-wrap:wrap}
    .mkt-regen{display:inline-flex;align-items:center;gap:.5rem;background:var(--accent,#c9a25a);color:#fff;border:0;border-radius:9px;padding:.65rem 1.2rem;font-weight:700;cursor:pointer;letter-spacing:.03em;text-transform:uppercase;font-size:.82rem}
    .mkt-regen:hover{filter:brightness(.96)}
    .mkt-regen:disabled{opacity:.6;cursor:default}
    .mkt-regen--alt{background:#0e3a5f}

    .mkt-checks{display:flex;flex-wrap:wrap;gap:1.2rem;margin-top:1.1rem;padding-top:1rem;border-top:1px solid #f0eee8}
    .mkt-check{display:inline-flex;align-items:center;gap:.5rem;font-size:.9rem;font-weight:600;cursor:pointer}
    .mkt-check input{width:18px;height:18px;cursor:pointer}
    .mkt-check--sent{color:#6b7785}
    .mkt-check--answered{color:#2d6a3f}

    @@media (max-width:820px){
        .mkt-grid{grid-template-columns:1fr 1fr}
        .mkt-tas{grid-template-columns:1fr}
    }
    @@media (max-width:560px){
        .mkt-grid{grid-template-columns:1fr}
        .mkt-langs{grid-template-columns:1fr}
    }
</style>

@if(session('flash_success'))
    <div class="flash flash--success">{{ session('flash_success') }}</div>
@endif

{{-- ─────────── Campos editables (Guardar) ─────────── --}}
<form method="POST" action="{{ route('admin.hotels.marketing.fields', $hotel) }}" class="mkt-card">
    @csrf
    <h2 class="mkt-card__title">Datos del hotel</h2>
    <div class="mkt-grid">
        <div class="mkt-field">
            <label for="f-hotel_name">Nombre del hotel</label>
            <input id="f-hotel_name" name="hotel_name" type="text" maxlength="150" value="{{ old('hotel_name', $fields['hotel_name']) }}">
        </div>
        <div class="mkt-field">
            <label for="f-city">Ciudad del hotel</label>
            <input id="f-city" name="city" type="text" maxlength="120" value="{{ old('city', $fields['city']) }}">
        </div>
        <div class="mkt-field">
            <label for="f-phone">Teléfono</label>
            <input id="f-phone" name="phone" type="text" maxlength="40" value="{{ old('phone', $fields['phone']) }}">
        </div>
        <div class="mkt-field">
            <label for="f-email">Email de contacto</label>
            <input id="f-email" name="email" type="text" maxlength="191" value="{{ old('email', $fields['email']) }}">
        </div>
        <div class="mkt-field">
            <div class="mkt-field__row">
                <label for="f-domain">Dominio propio</label>
                <label class="mkt-recovery" title="El hotel tenía un dominio caducado y se lo recuperamos">
                    <input type="checkbox" name="recovery" value="1" data-recovery @checked(old('recovery', ! empty($fields['recovery'])))>
                    Recuperación
                </label>
            </div>
            <input id="f-domain" name="domain" type="text" maxlength="191" placeholder="hotelvistamar.com" value="{{ old('domain', $fields['domain']) }}">
        </div>
        <div class="mkt-field">
            <label for="f-network">Red de reservas</label>
            <input id="f-network" name="reservation_network" type="text" maxlength="60" value="{{ old('reservation_network', $fields['reservation_network'] ?: 'Booking') }}">
        </div>
        <div class="mkt-field">
            <label for="f-reviews_count">Valoraciones</label>
            <input id="f-reviews_count" name="reviews_count" type="number" min="0" step="1" value="{{ old('reviews_count', $fields['reviews_count']) }}">
        </div>
        <div class="mkt-field">
            <label for="f-reviews_rating">Puntuación media</label>
            <input id="f-reviews_rating" name="reviews_rating" type="number" min="0" max="5" step="0.1" value="{{ old('reviews_rating', $fields['reviews_rating']) }}">
        </div>
        @php $tr = old('treatment', $fields['treatment'] ?? 'vosotros'); @endphp
        <div class="mkt-field">
            <label for="f-treatment">Trato</label>
            <select id="f-treatment" name="treatment">
                <option value="usted" @selected($tr === 'usted')>De usted</option>
                <option value="tu" @selected($tr === 'tu')>De tú</option>
                <option value="ustedes" @selected($tr === 'ustedes')>De ustedes</option>
                <option value="vosotros" @selected($tr === 'vosotros')>De vosotros</option>
            </select>
        </div>
        <div class="mkt-field mkt-field--full">
            <label for="f-comment">Comentario adicional</label>
            <textarea id="f-comment" name="comment" maxlength="2000">{{ old('comment', $fields['comment']) }}</textarea>
        </div>
    </div>
    <div class="mkt-save">
        <button type="submit" class="btn btn--primary">Guardar</button>
    </div>
</form>

{{-- ─────────── Idiomas de entrada / salida ─────────── --}}
<div class="mkt-langs">
    <div class="mkt-lang">
        <label>Idioma entrada</label>
        <div class="lang-pick">
            <img id="mkt-input-flag" src="/img/flags/{{ $inputLang }}.svg" width="26" height="17" alt="">
            <select id="mkt-input-lang">
                @foreach($locales as $code => $loc)
                    <option value="{{ $code }}" @selected($inputLang === $code)>{{ $loc['native'] ?? strtoupper($code) }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="mkt-lang">
        <label>Idioma salida</label>
        <div class="lang-pick">
            <img id="mkt-output-flag" src="/img/flags/{{ $outputLang ?: 'es' }}.svg" width="26" height="17" alt="" @if(! $outputLang) hidden @endif>
            <select id="mkt-output-lang">
                <option value="" @selected(! $outputLang)>— Ninguno —</option>
                @foreach($locales as $code => $loc)
                    <option value="{{ $code }}" @selected($outputLang === $code)>{{ $loc['native'] ?? strtoupper($code) }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

{{-- ─────────── Secciones del embudo ─────────── --}}
@php $prevAnswered = true; @endphp
@foreach($stepsMeta as $key => $meta)
    @php
        $st = $steps[$key] ?? [];
        $status = $st['status'] ?? 'none';
        $leftVal = ($st['left'] ?? '') !== '' ? $st['left'] : ($baseTemplates[$key] ?? '');
        $rightVal = $st['right'] ?? '';
        $locked = ! $prevAnswered;
        $num = $loop->iteration;
    @endphp
    <section class="mkt-step {{ $locked ? 'is-locked' : '' }}" data-step="{{ $key }}" data-status="{{ $status }}">
        <div class="mkt-step__head">
            <span class="mkt-step__num">{{ $num }}</span>
            <h2 class="mkt-step__title">{{ $meta['title'] }}</h2>
            <span class="mkt-step__lock">🔒 Disponible al marcar el paso anterior como contestado</span>
        </div>

        <div class="mkt-tas">
            <div class="mkt-ta" data-side="left">
                <div class="mkt-ta__label" data-role="left-label">{!! $flagLabel($inputLang) !!}</div>
                <div class="mkt-ta__wrap">
                    <textarea data-left>{{ $leftVal }}</textarea>
                    <button type="button" class="mkt-copy" data-copy aria-label="Copiar" title="Copiar">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
                    </button>
                </div>
            </div>
            <div class="mkt-ta" data-side="right" @if(! $outputLang) hidden @endif>
                <div class="mkt-ta__label" data-role="right-label">{!! $flagLabel($outputLang) !!}</div>
                <div class="mkt-ta__wrap">
                    <textarea data-right>{{ $rightVal }}</textarea>
                    <button type="button" class="mkt-copy" data-copy aria-label="Copiar" title="Copiar">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="mkt-actions">
            <button type="button" class="mkt-regen" data-regen>{{ $meta['btn'] }}</button>
            <button type="button" class="mkt-regen mkt-regen--alt" data-adapt @if(! $outputLang) hidden @endif>{{ $meta['adapt'] }}</button>
        </div>

        <div class="mkt-checks">
            <label class="mkt-check mkt-check--sent">
                <input type="checkbox" data-chk-sent @checked(in_array($status, ['sent', 'answered'], true))>
                Mensaje enviado, sin contestar
            </label>
            <label class="mkt-check mkt-check--answered">
                <input type="checkbox" data-chk-answered @checked($status === 'answered')>
                Mensaje enviado y contestado
            </label>
        </div>
    </section>
    @php $prevAnswered = ($status === 'answered'); @endphp
@endforeach

<script @nonce>
(function () {
    const CSRF = '{{ csrf_token() }}';
    const ROUTES = {
        prefs: '{{ route('admin.hotels.marketing.prefs', $hotel) }}',
        step: '{{ route('admin.hotels.marketing.step', $hotel) }}',
        regen: '{{ route('admin.hotels.marketing.regenerate', $hotel) }}',
        adapt: '{{ route('admin.hotels.marketing.adapt', $hotel) }}',
        template: '{{ route('admin.hotels.marketing.template', $hotel) }}',
    };
    const NATIVE = {!! json_encode($nativeMap, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    const STEP_ORDER = {!! json_encode($stepKeys) !!};
    const FLAG = '/img/flags/';

    function post(url, data) {
        return fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: JSON.stringify(data),
        }).then(function (r) {
            return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok, j: j }; });
        });
    }

    function labelHtml(code) {
        if (!code) return '';
        return '<img src="' + FLAG + code + '.svg" width="22" height="14" alt=""> ' + (NATIVE[code] || code.toUpperCase());
    }

    const inputSel = document.getElementById('mkt-input-lang');
    const outputSel = document.getElementById('mkt-output-lang');
    const inputFlag = document.getElementById('mkt-input-flag');
    const outputFlag = document.getElementById('mkt-output-flag');

    function refreshLangs() {
        inputFlag.src = FLAG + inputSel.value + '.svg';
        const out = outputSel.value;
        if (out) { outputFlag.src = FLAG + out + '.svg'; outputFlag.hidden = false; }
        else { outputFlag.hidden = true; }

        document.querySelectorAll('[data-role="left-label"]').forEach(function (el) { el.innerHTML = labelHtml(inputSel.value); });
        document.querySelectorAll('.mkt-ta[data-side="right"]').forEach(function (el) { el.hidden = !out; });
        if (out) document.querySelectorAll('[data-role="right-label"]').forEach(function (el) { el.innerHTML = labelHtml(out); });
        // Los botones de "Adaptar" solo tienen sentido si hay idioma de salida.
        document.querySelectorAll('[data-adapt]').forEach(function (el) { el.hidden = !out; });
    }

    function savePrefs() {
        post(ROUTES.prefs, { input_lang: inputSel.value, output_lang: outputSel.value });
    }

    inputSel.addEventListener('change', function () { refreshLangs(); savePrefs(); });
    outputSel.addEventListener('change', function () { refreshLangs(); savePrefs(); });

    // Copiar al portapapeles
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const ta = btn.closest('.mkt-ta__wrap').querySelector('textarea');
            navigator.clipboard.writeText(ta.value).then(function () {
                btn.classList.add('is-copied');
                setTimeout(function () { btn.classList.remove('is-copied'); }, 1200);
            });
        });
    });

    function fieldVal(name) {
        const el = document.querySelector('[name="' + name + '"]');
        return el ? el.value : '';
    }

    const recoveryChk = document.querySelector('[data-recovery]');
    function recoveryVal() { return recoveryChk && recoveryChk.checked ? 1 : 0; }

    function sectionByStep(step) { return document.querySelector('.mkt-step[data-step="' + step + '"]'); }

    // Bloqueo en cascada: cada paso se habilita solo si el anterior está "contestado".
    function applyLock() {
        let prevAnswered = true;
        STEP_ORDER.forEach(function (step) {
            const sec = sectionByStep(step);
            if (!sec) return;
            const locked = !prevAnswered;
            sec.classList.toggle('is-locked', locked);
            sec.querySelectorAll('textarea, button, input').forEach(function (el) { el.disabled = locked; });
            prevAnswered = (sec.dataset.status === 'answered');
        });
    }

    // Regenerar con IA
    document.querySelectorAll('[data-regen]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const sec = btn.closest('.mkt-step');
            if (sec.classList.contains('is-locked')) return;
            const step = sec.dataset.step;
            const leftTa = sec.querySelector('[data-left]');
            const rightTa = sec.querySelector('[data-right]');
            const original = btn.textContent;
            btn.disabled = true; btn.textContent = 'Generando…';
            post(ROUTES.regen, {
                step: step,
                input_lang: inputSel.value,
                output_lang: outputSel.value,
                current: leftTa.value,
                hotel_name: fieldVal('hotel_name'),
                city: fieldVal('city'),
                domain: fieldVal('domain'),
                reviews_count: fieldVal('reviews_count'),
                reviews_rating: fieldVal('reviews_rating'),
                treatment: fieldVal('treatment'),
                recovery: recoveryVal(),
            }).then(function (res) {
                btn.disabled = false; btn.textContent = original;
                if (!res.ok) { alert((res.j && res.j.error) || 'No se pudo generar el mensaje.'); return; }
                if (res.j.left) leftTa.value = res.j.left;
                if (outputSel.value && rightTa) rightTa.value = res.j.right || '';
            }).catch(function () {
                btn.disabled = false; btn.textContent = original;
                alert('Error de red al generar el mensaje.');
            });
        });
    });

    // Adaptar: coge el texto de la izquierda (manual o generado) y lo adapta al
    // idioma de salida en el textarea derecho. No traduce literal.
    document.querySelectorAll('[data-adapt]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const sec = btn.closest('.mkt-step');
            if (sec.classList.contains('is-locked')) return;
            const out = outputSel.value;
            if (!out) return;
            const leftTa = sec.querySelector('[data-left]');
            const rightTa = sec.querySelector('[data-right]');
            const text = leftTa.value.trim();
            if (!text) { alert('Escribe primero el mensaje en el idioma de entrada.'); return; }
            const original = btn.textContent;
            btn.disabled = true; btn.textContent = 'Adaptando…';
            post(ROUTES.adapt, { text: text, output_lang: out, step: sec.dataset.step }).then(function (res) {
                btn.disabled = false; btn.textContent = original;
                if (!res.ok) { alert((res.j && res.j.error) || 'No se pudo adaptar el mensaje.'); return; }
                if (rightTa) rightTa.value = res.j.right || '';
            }).catch(function () {
                btn.disabled = false; btn.textContent = original;
                alert('Error de red al adaptar el mensaje.');
            });
        });
    });

    // Checkboxes de cada paso
    document.querySelectorAll('.mkt-step').forEach(function (sec) {
        const step = sec.dataset.step;
        const sent = sec.querySelector('[data-chk-sent]');
        const answered = sec.querySelector('[data-chk-answered]');
        const leftTa = sec.querySelector('[data-left]');
        const rightTa = sec.querySelector('[data-right]');

        function compute() {
            if (answered.checked) return 'answered';
            if (sent.checked) return 'sent';
            return 'none';
        }
        function persist(status) {
            sec.dataset.status = status;
            applyLock();
            post(ROUTES.step, {
                step: step,
                status: status,
                left: leftTa.value,
                right: rightTa ? rightTa.value : '',
            }).then(function (res) {
                if (!res.ok) alert((res.j && res.j.error) || 'No se pudo guardar el estado.');
            });
        }

        sent.addEventListener('change', function () {
            if (!sent.checked) answered.checked = false;
            persist(compute());
        });
        answered.addEventListener('change', function () {
            if (answered.checked) sent.checked = true;
            persist(compute());
        });
    });

    // Checkbox "Recuperación": persiste el flag y, si el gancho aún no se ha
    // enviado, refresca su mensaje a la variante de recuperación (o la normal).
    if (recoveryChk) {
        recoveryChk.addEventListener('change', function () {
            const gancho = sectionByStep('gancho');
            post(ROUTES.template, {
                step: 'gancho',
                recovery: recoveryVal(),
                domain: fieldVal('domain'),
                reviews_count: fieldVal('reviews_count'),
                reviews_rating: fieldVal('reviews_rating'),
            }).then(function (res) {
                if (!res.ok || !gancho) return;
                if (gancho.dataset.status === 'none') {
                    const lt = gancho.querySelector('[data-left]');
                    if (lt && res.j.text) lt.value = res.j.text;
                }
            });
        });
    }

    refreshLangs();
    applyLock();
})();
</script>
@endsection
