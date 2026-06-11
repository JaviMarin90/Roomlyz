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
    .mkt-grid{display:grid;grid-template-columns:1.3fr 1fr 1.3fr 0.9fr;gap:1rem;align-items:end}
    .mkt-field{display:flex;flex-direction:column;gap:.35rem}
    .mkt-field label{font-size:.8rem;font-weight:600;color:var(--ink-soft,#6b7785)}
    .mkt-field__row{display:flex;align-items:center;justify-content:space-between;gap:.6rem}
    .mkt-recovery{display:inline-flex;align-items:center;gap:.35rem;font-size:.75rem;font-weight:700;color:var(--accent,#c9a25a);cursor:pointer;text-transform:uppercase;letter-spacing:.03em}
    .mkt-recovery input{width:15px;height:15px;cursor:pointer}
    .mkt-field input,.mkt-field textarea,.mkt-field select{font:inherit;padding:.6rem .7rem;border:1px solid #dcd8cf;border-radius:9px;width:100%;background:#fff}
    .mkt-save{margin-top:1.1rem;display:flex;justify-content:space-between}

    .mkt-langs{display:grid;grid-template-columns:1fr 1fr;gap:1.2rem;margin-bottom:1.6rem}
    .mkt-lang label{display:block;font-size:.8rem;font-weight:700;color:var(--ink-soft,#6b7785);margin-bottom:.4rem}
    .lang-pick{display:flex;align-items:center;gap:.55rem;background:#fff;border:1px solid #dcd8cf;border-radius:10px;padding:.15rem .7rem}
    .lang-pick img{border-radius:3px;flex:none;box-shadow:0 0 0 1px rgba(0,0,0,.06)}
    .lang-pick select{font:inherit;border:0;background:transparent;padding:.6rem .2rem;width:100%;cursor:pointer}
    .lang-pick select:focus{outline:none}

    .mkt-step{background:#fff;border:1px solid var(--line,#e6e9ef);border-radius:14px;padding:1.5rem 1.6rem;margin-bottom:1.2rem}
    .mkt-step__head{display:flex;align-items:center;gap:.7rem;margin:0 0 1.1rem}
    .mkt-step__title{margin:0;font-size:1.05rem;letter-spacing:.04em;text-transform:uppercase;color:var(--ink,#0e3a5f)}

    .mkt-msg{display:flex;align-items:flex-start;gap:.7rem;padding-top:1.1rem;margin-top:1.1rem;border-top:1px dashed #ece9e1}
    .mkt-msg:first-of-type{padding-top:0;margin-top:0;border-top:0}
    .mkt-msg__body{flex:1;min-width:0}
    .mkt-msg__num{display:inline-flex;align-items:center;justify-content:center;width:26px;height:26px;border-radius:50%;background:var(--accent,#c9a25a);color:#fff;font-weight:800;font-size:.8rem;flex:none}
    .mkt-msg__num--spacer{visibility:hidden}
    .mkt-msg__lock{font-size:.78rem;color:var(--ink-soft,#8a8f98);display:none;margin-bottom:.5rem}
    .mkt-msg.is-locked{opacity:.5}
    .mkt-msg.is-locked .mkt-msg__lock{display:inline-block}

    .mkt-tas{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
    .mkt-ta__label{display:flex;align-items:center;gap:.45rem;font-size:.82rem;font-weight:700;color:var(--ink,#0e3a5f);margin-bottom:.4rem}
    .mkt-ta__label img{border-radius:3px;box-shadow:0 0 0 1px rgba(0,0,0,.06)}
    .mkt-ta__wrap{position:relative}
    .mkt-ta__wrap textarea{font:inherit;width:100%;min-height:150px;resize:vertical;padding:.8rem .9rem;padding-right:2.4rem;border:1px solid #dcd8cf;border-radius:10px;line-height:1.5}
    .mkt-copy{position:absolute;top:.5rem;right:.5rem;border:1px solid #e2e0d8;background:#fff;border-radius:8px;width:30px;height:30px;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;color:#8a8f98;padding:0}
    .mkt-copy:hover{color:var(--ink,#0e3a5f);border-color:#cdd2da}
    .mkt-copy.is-copied{color:#2d6a3f;border-color:#2d6a3f}

    .mkt-actions{margin-top:1rem;display:flex;gap:.6rem;flex-wrap:wrap}
    .mkt-regen{display:inline-flex;align-items:center;gap:.5rem;background:var(--accent,#c9a25a);color:#fff;border:0;border-radius:9px;padding:.6rem 1.1rem;font-weight:700;cursor:pointer;letter-spacing:.03em;text-transform:uppercase;font-size:.8rem}
    .mkt-regen:hover{filter:brightness(.96)}
    .mkt-regen:disabled{opacity:.6;cursor:default}
    .mkt-regen--alt{background:#0e3a5f}

    .mkt-checks{display:flex;flex-wrap:wrap;gap:1.2rem;margin-top:1rem}
    .mkt-check{display:inline-flex;align-items:center;gap:.5rem;font-size:.88rem;font-weight:600;cursor:pointer}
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
    var hiredBtn = document.querySelector('[data-hired]');
    if (hiredBtn) hiredBtn.addEventListener('click', function (e) {
        if (!window.confirm('¿Marcar este hotel como CONTRATADO? El embudo se mostrará como cliente (en verde). El plan y el cobro los gestiona Stripe.')) e.preventDefault();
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
            <input id="f-phone" name="phone" type="text" maxlength="40" placeholder="+34 600 000 000" value="{{ old('phone', $hotel->telefono) }}">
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
    </div>
    <div class="mkt-save">
        <div style="display:flex;gap:.5rem;flex-wrap:wrap">
            {{-- Estados del CRM (NO LE INTERESA / CONTRATADO). Usan formaction para enviar
                 este mismo formulario (con su CSRF) a otra ruta; el contenido se ignora. --}}
            <button type="submit" class="btn btn--danger" formnovalidate
                    formaction="{{ route('admin.hotels.marketing.discard', $hotel) }}"
                    data-discard>NO LE INTERESA</button>
            <button type="submit" class="btn btn--success" formnovalidate
                    formaction="{{ route('admin.hotels.marketing.hired', $hotel) }}"
                    data-hired>CONTRATADO</button>
        </div>
        <button type="submit" class="btn btn--primary">Guardar</button>
    </div>
</form>

@if($hotel->outreach_status === 'cliente')
    {{-- Hotel CONTRATADO: cartel verde. El embudo sigue visible debajo (histórico). --}}
    <div class="mkt-card" style="border-color:#a8d8bb;background:#eefaf2">
        <p style="margin:0;color:#1f7a44;font-weight:800;font-size:1.05rem">✓ CONTRATADO</p>
        <p style="margin:.4rem 0 0;color:var(--ink-soft,#6b7785);font-size:.9rem">
            Este hotel es cliente. El plan y el cobro los gestiona Stripe.
        </p>
    </div>
@endif

@if($hotel->outreach_status === 'descartado')
    {{-- Hotel marcado como NO LE INTERESA: se oculta el embudo, solo queda la fecha. --}}
    <div class="mkt-card" style="border-color:#f0b3ad;background:#fff5f4">
        <p style="margin:0;color:#b3261e;font-weight:800;font-size:1.05rem">NO LE INTERESA</p>
        <p style="margin:.4rem 0 0;color:var(--ink-soft,#6b7785);font-size:.9rem">
            Marcado el {{ $hotel->last_contact_at?->format('d/m/Y') ?? '—' }}.
            Se guarda en la base de datos para no volver a contactarlo (y por su Place ID).
        </p>
    </div>
@elseif(empty($steps))
    <div class="mkt-card">
        <p style="margin:0;color:var(--ink-soft,#6b7785)">No hay textos de marketing configurados. Créalos en
            <a href="{{ route('admin.settings.edit') }}">Ajustes → Textos de marketing</a>.</p>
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

{{-- ─────────── Pasos del embudo (config de Ajustes) ─────────── --}}
@php $msgNum = 0; @endphp
@foreach($steps as $s => $step)
    @php $stepFirstNum = $msgNum + 1; @endphp
    <section class="mkt-step">
        <div class="mkt-step__head">
            @if(count($step['messages']))
                <span class="mkt-msg__num">{{ $stepFirstNum }}</span>
            @endif
            <h2 class="mkt-step__title">{{ $step['name'] }}</h2>
        </div>

        @foreach($step['messages'] as $message)
            @php $msgNum++; @endphp
            <div class="mkt-msg" data-key="{{ $message['key'] }}" data-status="{{ $message['status'] }}" @if($message['price_image']) data-price-image @endif>
                @if($loop->first)
                    {{-- El número del primer mensaje ya va junto al título del paso. --}}
                    <span class="mkt-msg__num mkt-msg__num--spacer" aria-hidden="true">{{ $msgNum }}</span>
                @else
                    <span class="mkt-msg__num">{{ $msgNum }}</span>
                @endif

                <div class="mkt-msg__body">
                    <span class="mkt-msg__lock">🔒 Disponible al marcar el mensaje anterior como contestado</span>

                    <div class="mkt-tas">
                        <div class="mkt-ta" data-side="left">
                            <div class="mkt-ta__label" data-role="left-label">{!! $flagLabel($inputLang) !!}</div>
                            <div class="mkt-ta__wrap">
                                <textarea data-left>{{ $message['left'] }}</textarea>
                                <button type="button" class="mkt-copy" data-copy aria-label="Copiar" title="Copiar">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
                                </button>
                            </div>
                        </div>
                        <div class="mkt-ta" data-side="right" @if(! $outputLang) hidden @endif>
                            <div class="mkt-ta__label" data-role="right-label">{!! $flagLabel($outputLang) !!}</div>
                            <div class="mkt-ta__wrap">
                                <textarea data-right>{{ $message['right'] }}</textarea>
                                <button type="button" class="mkt-copy" data-copy aria-label="Copiar" title="Copiar">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mkt-actions">
                        <button type="button" class="mkt-regen" data-regen>Regenerar</button>
                        <button type="button" class="mkt-regen mkt-regen--alt" data-adapt @if(! $outputLang) hidden @endif>Adaptar</button>
                    </div>

                    <div class="mkt-checks">
                        <label class="mkt-check mkt-check--sent">
                            <input type="checkbox" data-chk-sent @checked(in_array($message['status'], ['sent', 'answered'], true))>
                            Mensaje enviado, sin contestar
                        </label>
                        <label class="mkt-check mkt-check--answered">
                            <input type="checkbox" data-chk-answered @checked($message['status'] === 'answered')>
                            Mensaje enviado y contestado
                        </label>
                    </div>
                </div>
            </div>
        @endforeach
    </section>
@endforeach
@endif

{{-- ─────────── Traducción libre (independiente del embudo) ─────────── --}}
<section class="mkt-card mkt-free">
    <h2 class="mkt-card__title">Traducción libre</h2>
    <p style="margin:-.5rem 0 1.1rem;color:var(--ink-soft,#6b7785);font-size:.88rem">
        Adapta cualquier texto suelto a otro idioma con IA. No tiene relación con los mensajes del embudo de arriba.
    </p>

    <div class="mkt-tas">
        <div class="mkt-ta">
            <div class="mkt-ta__label">
                <img src="/img/flags/es.svg" width="22" height="14" alt=""> Español
            </div>
            <div class="mkt-ta__wrap">
                <textarea data-free-left placeholder="Escribe aquí el texto en español…"></textarea>
                <button type="button" class="mkt-copy" data-copy aria-label="Copiar" title="Copiar">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
                </button>
            </div>
        </div>
        <div class="mkt-ta" data-free-rightcol @if(! $outputLang) hidden @endif>
            <div class="mkt-ta__label" data-free-rightlabel>{!! $flagLabel($outputLang) !!}</div>
            <div class="mkt-ta__wrap">
                <textarea data-free-right placeholder="Aquí aparecerá la adaptación…"></textarea>
                <button type="button" class="mkt-copy" data-copy aria-label="Copiar" title="Copiar">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
                </button>
            </div>
        </div>
    </div>

    <p data-free-nolang style="margin:.4rem 0 0;color:var(--ink-soft,#6b7785);font-size:.82rem" @if($outputLang) hidden @endif>
        Elige un «Idioma salida» arriba para adaptar el texto.
    </p>

    <div class="mkt-actions">
        <button type="button" class="mkt-regen mkt-regen--alt" data-free-adapt>Adaptar al idioma →</button>
        <button type="button" class="mkt-regen" data-free-back>← Traducir al español</button>
    </div>
</section>

<script @nonce>
(function () {
    const leftTa = document.querySelector('[data-free-left]');
    const rightTa = document.querySelector('[data-free-right]');
    // El idioma de la derecha es SIEMPRE el «Idioma salida» elegido arriba.
    const outputSel = document.getElementById('mkt-output-lang');
    const rightCol = document.querySelector('[data-free-rightcol]');
    const rightLabel = document.querySelector('[data-free-rightlabel]');
    const noLang = document.querySelector('[data-free-nolang]');
    const adaptBtn = document.querySelector('[data-free-adapt]');
    const backBtn = document.querySelector('[data-free-back]');
    if (!leftTa || !adaptBtn) return;

    const CSRF = '{{ csrf_token() }}';
    const ADAPT_URL = '{{ route('admin.hotels.marketing.adapt', $hotel) }}';

    function currentOut() { return outputSel ? outputSel.value : ''; }

    // Sincroniza la etiqueta (bandera + idioma) y la visibilidad con el select de arriba.
    function syncRight() {
        const out = currentOut();
        if (rightCol) rightCol.hidden = !out;
        if (noLang) noLang.hidden = !!out;
        if (out && rightLabel) {
            const name = outputSel.options[outputSel.selectedIndex].text;
            rightLabel.innerHTML = '<img src="/img/flags/' + out + '.svg" width="22" height="14" alt=""> ' + name;
        }
    }
    if (outputSel) outputSel.addEventListener('change', syncRight);
    syncRight();

    // Copiar al portapapeles (botones propios de esta tarjeta)
    document.querySelectorAll('.mkt-free [data-copy]').forEach(function (cbtn) {
        cbtn.addEventListener('click', function () {
            const ta = cbtn.closest('.mkt-ta__wrap').querySelector('textarea');
            if (!ta.value.trim()) return;
            navigator.clipboard.writeText(ta.value).then(function () {
                cbtn.classList.add('is-copied');
                setTimeout(function () { cbtn.classList.remove('is-copied'); }, 1200);
            });
        });
    });

    // Adapta `text` a `lang` y vuelca el resultado en `targetTa`.
    function adapt(btn, text, lang, targetTa, emptyMsg) {
        if (!text) { alert(emptyMsg); return; }
        const original = btn.textContent;
        btn.disabled = true; btn.textContent = 'Adaptando…';
        fetch(ADAPT_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: JSON.stringify({ text: text, output_lang: lang }),
        }).then(function (r) {
            return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok, j: j }; });
        }).then(function (res) {
            btn.disabled = false; btn.textContent = original;
            if (!res.ok) { alert((res.j && res.j.error) || 'No se pudo adaptar el texto.'); return; }
            targetTa.value = res.j.right || '';
        }).catch(function () {
            btn.disabled = false; btn.textContent = original;
            alert('Error de red al adaptar el texto.');
        });
    }

    // Español (izquierda) → idioma de salida (derecha)
    adaptBtn.addEventListener('click', function () {
        const out = currentOut();
        if (!out) { alert('Elige primero un «Idioma salida» arriba.'); return; }
        adapt(adaptBtn, leftTa.value.trim(), out, rightTa, 'Escribe primero el texto en español.');
    });

    // Idioma (derecha) → español (izquierda): para entender lo que responde el cliente.
    if (backBtn) backBtn.addEventListener('click', function () {
        adapt(backBtn, rightTa.value.trim(), 'es', leftTa, 'Escribe primero el texto en el idioma de la derecha.');
    });
})();
</script>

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
    const ORDER = {!! json_encode($orderedKeys) !!};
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
    if (!inputSel) return; // hotel descartado o sin textos

    function refreshLangs() {
        inputFlag.src = FLAG + inputSel.value + '.svg';
        const out = outputSel.value;
        if (out) { outputFlag.src = FLAG + out + '.svg'; outputFlag.hidden = false; }
        else { outputFlag.hidden = true; }

        document.querySelectorAll('[data-role="left-label"]').forEach(function (el) { el.innerHTML = labelHtml(inputSel.value); });
        document.querySelectorAll('.mkt-ta[data-side="right"]').forEach(function (el) { el.hidden = !out; });
        if (out) document.querySelectorAll('[data-role="right-label"]').forEach(function (el) { el.innerHTML = labelHtml(out); });
        document.querySelectorAll('[data-adapt]').forEach(function (el) { el.hidden = !out; });
    }

    function savePrefs() {
        post(ROUTES.prefs, { input_lang: inputSel.value, output_lang: outputSel.value });
    }

    inputSel.addEventListener('change', function () { refreshLangs(); savePrefs(); });
    outputSel.addEventListener('change', function () { refreshLangs(); savePrefs(); });

    // Copiar al portapapeles (+ aviso de imagen de precio si el mensaje lo lleva)
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const ta = btn.closest('.mkt-ta__wrap').querySelector('textarea');
            navigator.clipboard.writeText(ta.value).then(function () {
                btn.classList.add('is-copied');
                setTimeout(function () { btn.classList.remove('is-copied'); }, 1200);
                const msg = btn.closest('.mkt-msg');
                if (msg && msg.hasAttribute('data-price-image')) {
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
    function msgByKey(key) { return document.querySelector('.mkt-msg[data-key="' + key + '"]'); }

    // Bloqueo en cascada: cada mensaje se habilita solo si el anterior está "contestado".
    function applyLock() {
        let prevAnswered = true;
        ORDER.forEach(function (key) {
            const msg = msgByKey(key);
            if (!msg) return;
            const locked = !prevAnswered;
            msg.classList.toggle('is-locked', locked);
            msg.querySelectorAll('textarea, button, input').forEach(function (el) { el.disabled = locked; });
            prevAnswered = (msg.dataset.status === 'answered');
        });
    }

    // Regenerar (re-spin) el texto base del mensaje
    document.querySelectorAll('[data-regen]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const msg = btn.closest('.mkt-msg');
            if (msg.classList.contains('is-locked')) return;
            const leftTa = msg.querySelector('[data-left]');
            const original = btn.textContent;
            btn.disabled = true; btn.textContent = 'Generando…';
            post(ROUTES.regen, {
                key: msg.dataset.key,
                hotel_name: fieldVal('hotel_name'),
                domain: fieldVal('domain'),
                treatment: fieldVal('treatment'),
                recovery: recoveryVal(),
            }).then(function (res) {
                btn.disabled = false; btn.textContent = original;
                if (!res.ok) { alert((res.j && res.j.error) || 'No se pudo generar el mensaje.'); return; }
                if (res.j.left !== undefined) leftTa.value = res.j.left;
            }).catch(function () {
                btn.disabled = false; btn.textContent = original;
                alert('Error de red al generar el mensaje.');
            });
        });
    });

    // Adaptar: coge el texto de la izquierda y lo adapta al idioma de salida (IA).
    document.querySelectorAll('[data-adapt]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const msg = btn.closest('.mkt-msg');
            if (msg.classList.contains('is-locked')) return;
            const out = outputSel.value;
            if (!out) return;
            const leftTa = msg.querySelector('[data-left]');
            const rightTa = msg.querySelector('[data-right]');
            if (!leftTa.value.trim()) { alert('Escribe primero el mensaje en el idioma de entrada.'); return; }
            const original = btn.textContent;
            btn.disabled = true; btn.textContent = 'Adaptando…';
            post(ROUTES.adapt, { text: leftTa.value.trim(), output_lang: out }).then(function (res) {
                btn.disabled = false; btn.textContent = original;
                if (!res.ok) { alert((res.j && res.j.error) || 'No se pudo adaptar el mensaje.'); return; }
                if (rightTa) rightTa.value = res.j.right || '';
            }).catch(function () {
                btn.disabled = false; btn.textContent = original;
                alert('Error de red al adaptar el mensaje.');
            });
        });
    });

    // Checkboxes de cada mensaje
    document.querySelectorAll('.mkt-msg').forEach(function (msg) {
        const sent = msg.querySelector('[data-chk-sent]');
        const answered = msg.querySelector('[data-chk-answered]');
        const leftTa = msg.querySelector('[data-left]');
        const rightTa = msg.querySelector('[data-right]');

        function compute() {
            if (answered.checked) return 'answered';
            if (sent.checked) return 'sent';
            return 'none';
        }
        function persist(status) {
            msg.dataset.status = status;
            applyLock();
            post(ROUTES.step, {
                key: msg.dataset.key,
                status: status,
                text: leftTa.value,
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

    // Al cambiar trato o recuperación, re-renderiza los mensajes aún no enviados.
    function refreshTexts() {
        post(ROUTES.template, {
            recovery: recoveryVal(),
            domain: fieldVal('domain'),
            treatment: fieldVal('treatment'),
        }).then(function (res) {
            if (!res.ok || !res.j.texts) return;
            Object.keys(res.j.texts).forEach(function (key) {
                const msg = msgByKey(key);
                if (!msg || msg.dataset.status !== 'none') return;
                const lt = msg.querySelector('[data-left]');
                if (lt) lt.value = res.j.texts[key];
            });
        });
    }

    if (recoveryChk) recoveryChk.addEventListener('change', refreshTexts);
    const treatmentSel = document.querySelector('[data-treatment]');
    if (treatmentSel) treatmentSel.addEventListener('change', refreshTexts);

    refreshLangs();
    applyLock();
})();
</script>
@endsection
