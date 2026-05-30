@extends('admin.layouts.app', ['title' => 'Diagnóstico de email', 'currentRoute' => 'settings'])

@section('topbar')
    <a href="{{ route('admin.settings.edit') }}" class="topbar__back">← Ajustes</a>
    <h1>Diagnóstico de email (SMTP)</h1>
    <p class="topbar__sub">Aquí ves la configuración SMTP del .env, los avisos típicos y puedes enviar un email de prueba para verificar que la conexión con Brevo funciona.</p>
@endsection

@section('content')

    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif
    @error('mail_test')
        <div class="flash flash--error" style="white-space:pre-wrap">{{ $message }}</div>
    @enderror

    <style>
        .mt-conf { display: grid; grid-template-columns: 200px 1fr; gap: .55rem 1rem; padding: 1.2rem 1.4rem; border: 1px solid var(--line); border-radius: 12px; background: #fff; }
        .mt-conf__k { color: var(--ink-soft, #6b7785); font-weight: 600; font-size: .88rem; }
        .mt-conf__v { color: var(--ink, #0e3a5f); font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .92rem; word-break: break-all; }
        .mt-conf__v.is-empty { color: #d92d20; font-style: italic; }
        .mt-pill { display: inline-block; padding: 1px 8px; border-radius: 999px; font-size: .72rem; font-weight: 700; letter-spacing: .03em; text-transform: uppercase; }
        .mt-pill--ok { background: rgba(45,106,63,.12); color: #2d6a3f; }
        .mt-pill--ko { background: rgba(217,45,32,.12); color: #d92d20; }
        .mt-issues { margin: 1.2rem 0; padding: 1rem 1.2rem; background: rgba(217,45,32,.06); border-left: 3px solid #d92d20; border-radius: 8px; }
        .mt-issues h3 { margin: 0 0 .5rem; color: #d92d20; font-size: .92rem; }
        .mt-issues ul { margin: 0; padding-left: 1.2rem; color: #7a1d12; }
        .mt-form { margin-top: 1.6rem; padding: 1.6rem; background: #fff; border: 1px solid var(--line); border-radius: 12px; }
        .mt-form__title { margin: 0 0 .3rem; font-size: 1.05rem; color: var(--ink); font-weight: 700; }
        .mt-form__sub { margin: 0 0 1.2rem; color: var(--ink-soft, #6b7785); font-size: .9rem; }
        .mt-form .field { margin-bottom: 1rem; }
        .mt-form input[type="email"] { width: 100%; max-width: 380px; padding: .7rem .9rem; border: 1px solid var(--line); border-radius: 8px; font-size: .95rem; }
        .mt-hint { margin-top: 1.4rem; padding: 1rem 1.2rem; background: #f8f9fb; border-radius: 8px; font-size: .88rem; color: var(--ink-soft, #6b7785); line-height: 1.55; }
        .mt-hint code { background: #eef0f4; padding: 1px 6px; border-radius: 4px; font-size: .82rem; }
    </style>

    <h2 style="margin:1.2rem 0 .8rem">Configuración SMTP activa</h2>
    <div class="mt-conf">
        <div class="mt-conf__k">Driver</div>
        <div class="mt-conf__v">{{ $config['mailer'] ?: '—' }}</div>

        <div class="mt-conf__k">Host : Puerto</div>
        <div class="mt-conf__v {{ ! $config['host'] ? 'is-empty' : '' }}">{{ $config['host'] ?: '— no configurado —' }}{{ $config['port'] ? ' : '.$config['port'] : '' }}</div>

        <div class="mt-conf__k">Scheme (TLS/SSL)</div>
        <div class="mt-conf__v">{{ $config['scheme'] ?: '(no establecido)' }}</div>

        <div class="mt-conf__k">Usuario SMTP</div>
        <div class="mt-conf__v {{ ! $config['username'] ? 'is-empty' : '' }}">{{ $config['username_masked'] ?: '— vacío —' }}</div>

        <div class="mt-conf__k">Contraseña SMTP</div>
        <div class="mt-conf__v">
            @if($config['has_password'])
                <span class="mt-pill mt-pill--ok">configurada</span>
            @else
                <span class="mt-pill mt-pill--ko">vacía</span>
            @endif
        </div>

        <div class="mt-conf__k">Remitente (From)</div>
        <div class="mt-conf__v {{ ! $config['from_address'] ? 'is-empty' : '' }}">
            {{ $config['from_address'] ?: '— vacío —' }}@if($config['from_name']) <span style="color:var(--ink-soft)">({{ $config['from_name'] }})</span>@endif
        </div>

        <div class="mt-conf__k">Soporte (tickets)</div>
        <div class="mt-conf__v">{{ $config['support_email'] ?: '— no configurado, se usa el del primer admin —' }}</div>
    </div>

    @if(! empty($issues))
        <div class="mt-issues">
            <h3>⚠ Avisos detectados</h3>
            <ul>
                @foreach($issues as $issue)
                    <li>{{ $issue }}</li>
                @endforeach
            </ul>
        </div>
    @else
        <p style="margin:1rem 0;padding:.85rem 1.2rem;background:rgba(45,106,63,.06);border-left:3px solid #2d6a3f;border-radius:8px;color:#235430">
            ✓ La configuración tiene buena pinta. Si igual no llegan emails, prueba a enviar uno aquí abajo.
        </p>
    @endif

    <div class="mt-form">
        <h2 class="mt-form__title">Enviar email de prueba</h2>
        <p class="mt-form__sub">Manda un email simple a la dirección que pongas para verificar que el SMTP funciona. Si falla, te muestro el error exacto del servidor.</p>
        <form method="POST" action="{{ route('admin.settings.email.test') }}">
            @csrf
            <div class="field">
                <label for="to" style="display:block;margin-bottom:.35rem;font-weight:600;color:var(--ink)">Email destino</label>
                <input id="to" name="to" type="email" required value="{{ old('to', auth('admin')->user()?->email) }}" placeholder="tu@email.com">
                <span class="field__hint" style="display:block;margin-top:.35rem;font-size:.82rem;color:var(--ink-soft)">Por defecto se manda al email del admin que está logueado.</span>
            </div>
            <button type="submit" class="btn btn--primary">📨 Enviar email de prueba</button>
        </form>
    </div>

    <div class="mt-hint">
        <strong>Si no te llega:</strong>
        <ol style="margin:.5rem 0 0;padding-left:1.2rem">
            <li>Comprueba primero la carpeta de <strong>spam</strong> del destinatario.</li>
            <li>Entra en <a href="https://app.brevo.com/" target="_blank" rel="noopener">Brevo</a> → <em>Transactional → Logs (Real time)</em>. Si Brevo no registra el envío, es que tu app NI siquiera conectó con Brevo (problema de credenciales o de red).</li>
            <li>Si Brevo lo registra como <em>delivered</em> pero no llega, mira tu DNS: hay que tener configurados <strong>SPF, DKIM y DMARC</strong> del dominio <code>roomlyz.com</code> en Brevo. Sin esto los proveedores marcan como spam o rechazan.</li>
            <li>Si arriba salen avisos en rojo, atácalos primero: sin esos básicos no envías nada.</li>
        </ol>
    </div>

@endsection
