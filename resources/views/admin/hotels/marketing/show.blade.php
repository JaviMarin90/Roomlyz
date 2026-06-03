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
    @php $hotelDomain = $hotel->dominio_custom ?: ($hotel->dominio_demo ?: $hotel->dominio_original); @endphp
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.edit', $hotel) }}" class="topbar__back">← {{ $hotel->nombre }}</a>
            <h1>Marketing</h1>
            <p class="topbar__sub">Mensajes de outreach para meter al hotel en el embudo. Vinculado al estado de contacto.</p>
        </div>
        <div class="topbar__actions" style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;justify-content:flex-end">
            @if($hotelDomain)
                <a href="https://{{ $hotelDomain }}" target="_blank" rel="noopener" class="btn btn--primary">Ver web →</a>
            @endif
            <a href="{{ route('admin.hotels.web.show', [$hotel, 'premium']) }}" class="btn btn--secondary">Editar Web</a>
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

{{-- ─────────── Acceso del propietario (se genera al enviar al cliente) ─────────── --}}
<div class="mkt-card">
    <h2 class="mkt-card__title">Acceso del propietario</h2>

    @if($flashCred)
        <div style="background:#fff8e6;border:1px solid #f0d98a;border-radius:10px;padding:1rem 1.1rem;margin-bottom:1rem">
            <p style="margin:0 0 .7rem;color:#92400e;font-size:.88rem">⚠ Esta contraseña <strong>solo se muestra ahora</strong>. Cópiala y envíasela al propietario.</p>
            <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.45rem;flex-wrap:wrap">
                <span style="font-size:.8rem;color:var(--ink-soft,#6b7785);min-width:120px">Usuario (dominio):</span>
                <code id="credUser">{{ $flashCred['username'] ?? $flashCred['email'] }}</code>
                <button type="button" class="btn btn--ghost btn--sm" data-mkt-copy="credUser">Copiar</button>
            </div>
            <div style="display:flex;align-items:center;gap:.6rem;flex-wrap:wrap">
                <span style="font-size:.8rem;color:var(--ink-soft,#6b7785);min-width:120px">Contraseña:</span>
                <code id="credPwd">{{ $flashCred['password'] }}</code>
                <button type="button" class="btn btn--ghost btn--sm" data-mkt-copy="credPwd">Copiar</button>
            </div>
            <p style="margin:.7rem 0 0;color:var(--ink-soft,#6b7785);font-size:.82rem">Email de contacto: <code>{{ $flashCred['email'] }}</code></p>
        </div>
    @endif

    @if($owner)
        <div class="mkt-field__row" style="align-items:flex-start">
            <div>
                <div style="font-size:.8rem;color:var(--ink-soft,#6b7785)">Usuario del propietario (dominio)</div>
                <strong>{{ $owner->username ?: '—' }}</strong>
                <span style="display:block;color:var(--ink-soft,#6b7785);font-size:.82rem;margin-top:4px">Email de contacto: {{ $owner->email }}</span>
                @if($owner->ultimo_login)
                    <span style="display:block;color:var(--ink-soft,#6b7785);font-size:.82rem;margin-top:2px">Último acceso: {{ $owner->ultimo_login->diffForHumans() }}</span>
                @else
                    <span style="display:block;color:var(--ink-soft,#6b7785);font-size:.82rem;margin-top:2px">Aún no ha accedido al panel</span>
                @endif
            </div>
            <form method="POST" action="{{ route('admin.hotels.owner.regenerate', $hotel) }}"
                  data-confirm="¿Regenerar usuario y contraseña del propietario? Los actuales quedarán inválidos.">
                @csrf
                <button type="submit" class="btn btn--secondary btn--sm">🔄 Regenerar usuario y contraseña</button>
            </form>
        </div>
    @else
        <div class="mkt-field__row" style="align-items:center">
            <span style="color:var(--ink-soft,#6b7785);font-size:.9rem">Aún no hay acceso. Genéralo cuando vayas a enviar la web y el acceso al cliente.</span>
            <form method="POST" action="{{ route('admin.hotels.owner.regenerate', $hotel) }}">
                @csrf
                <button type="submit" class="btn btn--primary btn--sm">+ Generar acceso del propietario</button>
            </form>
        </div>
    @endif
</div>

<script @nonce>
(function () {
    document.querySelectorAll('[data-mkt-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var el = document.getElementById(btn.getAttribute('data-mkt-copy'));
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
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
        });
    });
    var discardBtn = document.querySelector('[data-discard]');
    if (discardBtn) discardBtn.addEventListener('click', function (e) {
        if (!window.confirm('¿Marcar este hotel como NO LE INTERESA? Pasará a SIN PLAN e INACTIVO y se ocultará el embudo. Se guarda en la base de datos.')) e.preventDefault();
    });
})();
</script>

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
        @php $tr = old('treatment', $fields['treatment'] ?? 'vosotros'); @endphp
        <div class="mkt-field">
            <label for="f-treatment">Trato</label>
            <select id="f-treatment" name="treatment" data-treatment>
                <option value="vosotros" @selected($tr === 'vosotros')>De vosotros</option>
                <option value="tu" @selected($tr === 'tu')>De tú</option>
            </select>
        </div>
        <div class="mkt-field mkt-field--full">
            <label for="f-comment">Comentario adicional</label>
            <textarea id="f-comment" name="comment" maxlength="2000">{{ old('comment', $fields['comment']) }}</textarea>
        </div>
    </div>
    <div class="mkt-save" style="justify-content:space-between">
        {{-- Marca el hotel como descartado: NO LE INTERESA. Usa formaction para enviar
             este mismo formulario (con su CSRF) a otra ruta; el contenido se ignora. --}}
        <button type="submit" class="btn btn--danger" formnovalidate
                formaction="{{ route('admin.hotels.marketing.discard', $hotel) }}"
                data-discard>NO LE INTERESA</button>
        <button type="submit" class="btn btn--primary">Guardar</button>
    </div>
</form>

@if($hotel->outreach_status === 'descartado')
    {{-- Hotel marcado como NO LE INTERESA: se oculta el embudo, solo queda la fecha. --}}
    <div class="mkt-card" style="border-color:#f0b3ad;background:#fff5f4">
        <p style="margin:0;color:#b3261e;font-weight:800;font-size:1.05rem">NO LE INTERESA</p>
        <p style="margin:.4rem 0 0;color:var(--ink-soft,#6b7785);font-size:.9rem">
            Marcado el {{ $hotel->last_contact_at?->format('d/m/Y') ?? '—' }}.
            Se guarda en la base de datos para no volver a contactarlo (y por su Place ID).
        </p>
    </div>
@else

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
        // "Enviar web" y "Presentación" se componen de DOS partes (dos WhatsApp seguidos).
        $two = in_array($key, ['gancho', 'presentacion'], true);
        if ($two) {
            $base = is_array($baseTemplates[$key] ?? null) ? $baseTemplates[$key] : ['part1' => '', 'part2' => ''];
            $leftVal = ($st['left'] ?? '') !== '' ? $st['left'] : ($base['part1'] ?? '');
            $left2Val = ($st['left2'] ?? '') !== '' ? $st['left2'] : ($base['part2'] ?? '');
            $right2Val = $st['right2'] ?? '';
        } else {
            $leftVal = ($st['left'] ?? '') !== '' ? $st['left'] : ($baseTemplates[$key] ?? '');
        }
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
                <div class="mkt-ta__label" data-role="left-label" @if($two) data-suffix=" · 1" @endif>{!! $flagLabel($inputLang) !!}{{ $two ? ' · 1' : '' }}</div>
                <div class="mkt-ta__wrap">
                    <textarea data-left>{{ $leftVal }}</textarea>
                    <button type="button" class="mkt-copy" data-copy aria-label="Copiar" title="Copiar">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
                    </button>
                </div>
                @if($two)
                <div class="mkt-ta__label" data-role="left-label" data-suffix=" · 2" style="margin-top:.9rem">{!! $flagLabel($inputLang) !!} · 2</div>
                <div class="mkt-ta__wrap">
                    <textarea data-left2>{{ $left2Val }}</textarea>
                    <button type="button" class="mkt-copy" data-copy aria-label="Copiar" title="Copiar">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
                    </button>
                </div>
                @endif
            </div>
            <div class="mkt-ta" data-side="right" @if(! $outputLang) hidden @endif>
                <div class="mkt-ta__label" data-role="right-label" @if($two) data-suffix=" · 1" @endif>{!! $flagLabel($outputLang) !!}{{ $two ? ' · 1' : '' }}</div>
                <div class="mkt-ta__wrap">
                    <textarea data-right>{{ $rightVal }}</textarea>
                    <button type="button" class="mkt-copy" data-copy aria-label="Copiar" title="Copiar">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
                    </button>
                </div>
                @if($two)
                <div class="mkt-ta__label" data-role="right-label" data-suffix=" · 2" style="margin-top:.9rem">{!! $flagLabel($outputLang) !!} · 2</div>
                <div class="mkt-ta__wrap">
                    <textarea data-right2>{{ $right2Val }}</textarea>
                    <button type="button" class="mkt-copy" data-copy aria-label="Copiar" title="Copiar">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
                    </button>
                </div>
                @endif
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
@endif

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

    function labelHtml(code, suffix) {
        if (!code) return '';
        return '<img src="' + FLAG + code + '.svg" width="22" height="14" alt=""> ' + (NATIVE[code] || code.toUpperCase()) + (suffix || '');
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

        document.querySelectorAll('[data-role="left-label"]').forEach(function (el) { el.innerHTML = labelHtml(inputSel.value, el.dataset.suffix); });
        document.querySelectorAll('.mkt-ta[data-side="right"]').forEach(function (el) { el.hidden = !out; });
        if (out) document.querySelectorAll('[data-role="right-label"]').forEach(function (el) { el.innerHTML = labelHtml(out, el.dataset.suffix); });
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
                // Aviso al copiar el mensaje 2 (es o traducido) de la presentación:
                // ese mensaje hace referencia a la imagen del precio.
                const sec = btn.closest('.mkt-step');
                const isPart2 = ta.hasAttribute('data-left2') || ta.hasAttribute('data-right2');
                if (sec && sec.dataset.step === 'presentacion' && isPart2) {
                    alert('Recuerda adjuntar la imagen del precio en su idioma');
                }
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
                domain: fieldVal('domain'),
                treatment: fieldVal('treatment'),
                recovery: recoveryVal(),
            }).then(function (res) {
                btn.disabled = false; btn.textContent = original;
                if (!res.ok) { alert((res.j && res.j.error) || 'No se pudo generar el mensaje.'); return; }
                if (res.j.left !== undefined) leftTa.value = res.j.left;
                const leftTa2 = sec.querySelector('[data-left2]');
                if (leftTa2 && res.j.left2 !== undefined) leftTa2.value = res.j.left2;
                if (outputSel.value) {
                    if (rightTa && res.j.right !== undefined) rightTa.value = res.j.right || '';
                    const rightTa2 = sec.querySelector('[data-right2]');
                    if (rightTa2 && res.j.right2 !== undefined) rightTa2.value = res.j.right2 || '';
                }
            }).catch(function () {
                btn.disabled = false; btn.textContent = original;
                alert('Error de red al generar el mensaje.');
            });
        });
    });

    // Adaptar: coge el texto de la izquierda (manual o generado) y lo adapta al
    // idioma de salida en el textarea derecho. No traduce literal. En "Enviar web"
    // hay dos partes, así que se adaptan ambas.
    document.querySelectorAll('[data-adapt]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const sec = btn.closest('.mkt-step');
            if (sec.classList.contains('is-locked')) return;
            const out = outputSel.value;
            if (!out) return;
            const pairs = [[sec.querySelector('[data-left]'), sec.querySelector('[data-right]')]];
            const l2 = sec.querySelector('[data-left2]'), r2 = sec.querySelector('[data-right2]');
            if (l2 && r2) pairs.push([l2, r2]);
            const jobs = pairs.filter(function (p) { return p[0] && p[1] && p[0].value.trim(); });
            if (!jobs.length) { alert('Escribe primero el mensaje en el idioma de entrada.'); return; }
            const original = btn.textContent;
            btn.disabled = true; btn.textContent = 'Adaptando…';
            Promise.all(jobs.map(function (p) {
                return post(ROUTES.adapt, { text: p[0].value.trim(), output_lang: out }).then(function (res) {
                    if (res.ok && p[1]) p[1].value = res.j.right || '';
                    return res.ok;
                });
            })).then(function (oks) {
                btn.disabled = false; btn.textContent = original;
                if (oks.indexOf(false) !== -1) alert('No se pudo adaptar alguna parte del mensaje.');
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
        const leftTa2 = sec.querySelector('[data-left2]');
        const rightTa2 = sec.querySelector('[data-right2]');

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
                left2: leftTa2 ? leftTa2.value : '',
                right2: rightTa2 ? rightTa2.value : '',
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

    // Refresca un paso de dos partes a la variante que toque (trato +
    // recuperación), solo si ese paso aún no se ha enviado.
    function refreshStep(step) {
        const sec = sectionByStep(step);
        if (!sec || sec.dataset.status !== 'none') return;
        post(ROUTES.template, {
            step: step,
            recovery: recoveryVal(),
            domain: fieldVal('domain'),
            treatment: fieldVal('treatment'),
        }).then(function (res) {
            if (!res.ok) return;
            const lt = sec.querySelector('[data-left]');
            const lt2 = sec.querySelector('[data-left2]');
            if (lt && res.j.text !== undefined) lt.value = res.j.text;
            if (lt2 && res.j.text2 !== undefined) lt2.value = res.j.text2;
        });
    }

    if (recoveryChk) {
        // La recuperación solo afecta al gancho ("Enviar web").
        recoveryChk.addEventListener('change', function () { refreshStep('gancho'); });
    }
    const treatmentSel = document.querySelector('[data-treatment]');
    if (treatmentSel) {
        // El trato afecta a "Enviar web" y a "Presentación".
        treatmentSel.addEventListener('change', function () { refreshStep('gancho'); refreshStep('presentacion'); });
    }

    refreshLangs();
    applyLock();
})();
</script>
@endsection
