@extends('hotel.layouts.app', [
    'title' => 'Suscripción · Roomlyz',
    'currentRoute' => 'billing',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ $hotel->nombre }}</span>
            <h1>Suscripción</h1>
            <p class="topbar__sub">Gestiona tu plan, tarjeta y facturas.</p>
        </div>
    </div>
@endsection

@section('content')
    @if(request('checkout') === 'success')
        <div class="flash flash--success">¡Pago completado! Tu suscripción se está activando. Si en unos segundos no la ves aquí, recarga la página.</div>
    @endif
    @if(request('checkout') === 'cancel')
        <div class="flash flash--error">Cancelaste el proceso de pago. Tu hotel sigue como estaba.</div>
    @endif
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif
    @if($errors->any())
        <div class="flash flash--error" style="white-space:pre-wrap;line-height:1.5">
            @foreach($errors->all() as $err){{ $err }}
@endforeach
        </div>
    @endif

    @php
        // Plan activo: lo determina el hotel (lo deja el webhook) — más robusto que
        // depender SOLO de la fila de subscriptions.
        $activePlan = $hotel->plan_activo ?? 'none';
        $hasActivePlan = in_array($activePlan, ['basic', 'premium'], true)
            && in_array($hotel->estado, ['activo', 'suspendido'], true);
        $activeInterval = $subscription?->plan_interval ?? 'monthly';
        $oppositePlan = $activePlan === 'premium' ? 'basic' : 'premium';
        $cancelPending = $subscription && $subscription->canceled_at;

        $plans = [
            'basic' => [
                'name' => 'Basic',
                'tagline' => 'Web limpia y profesional, en una sola página.',
                'features' => [
                    'Web en tu dominio propio',
                    'Diseño limpio en una sola página',
                    '2 idiomas a elegir',
                    'Galería de hasta 5 fotos',
                    'Botón "Reservar" enlazado a tu sistema',
                    'Datos de contacto y mapa',
                    'SEO básico',
                    'Soporte por email',
                ],
                'highlight' => false,
            ],
            'premium' => [
                'name' => 'Premium',
                'tagline' => 'Todo lo que necesitas para vender directo.',
                'features' => [
                    'Web multipágina en tu dominio',
                    '7 idiomas con traducción automática',
                    'Galería hasta 100 fotos',
                    'Habitaciones detalladas con carrusel',
                    'Sección "El entorno" y restauración',
                    'Opiniones reales Google + Booking',
                    'Botón reserva con comprobador de fechas',
                    'Estadísticas en tiempo real',
                    'SEO avanzado + Schema.org',
                    'Soporte prioritario',
                ],
                'highlight' => true,
            ],
        ];
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, ',', '.'), '0'), ',');
    @endphp

    @if($hasActivePlan)
        {{-- ════════════ MODO "YA SUSCRITO" ════════════ --}}

        @php
            $pp = $planPricing[$activePlan] ?? null;
            $currentName = $plans[$activePlan]['name'] ?? ucfirst($activePlan);
            $oppositeName = $plans[$oppositePlan]['name'] ?? ucfirst($oppositePlan);
            $isPremium = $activePlan === 'premium';
        @endphp

        <style>
            .biz-card { background:#fff; border:1px solid var(--line,#e6e9ef); border-radius:14px; padding:1.6rem 1.8rem; margin-bottom:1.2rem }
            .biz-card--featured { border-color:#c9a25a; background:linear-gradient(135deg,rgba(201,162,90,.06) 0%,#fff 60%) }
            .biz-card__top { display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; flex-wrap:wrap; margin-bottom:1.2rem }
            .biz-card__plan-name { font-size:1.55rem; font-weight:800; color:var(--ink,#0e3a5f); margin:0; line-height:1.15 }
            .biz-card__plan-tag { color:var(--ink-soft,#6b7785); font-size:.95rem; margin:.3rem 0 0 }
            .biz-card__badges { display:flex; gap:.5rem; align-items:center; flex-wrap:wrap }
            .biz-pill { display:inline-flex; align-items:center; gap:.3rem; padding:.3rem .75rem; border-radius:999px; font-size:.78rem; font-weight:700; letter-spacing:.04em; text-transform:uppercase }
            .biz-pill--ok { background:rgba(45,106,63,.12); color:#2d6a3f }
            .biz-pill--warn { background:rgba(245,180,0,.16); color:#8b6a00 }
            .biz-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:1rem; margin-bottom:1.5rem }
            .biz-grid__item { padding:.85rem 1rem; background:rgba(14,58,95,.04); border-radius:9px }
            .biz-grid__lbl { display:block; font-size:.75rem; color:var(--ink-soft,#6b7785); text-transform:uppercase; letter-spacing:.06em; margin-bottom:.3rem }
            .biz-grid__val { display:block; font-size:1.05rem; font-weight:700; color:var(--ink,#0e3a5f) }
            .biz-grid__val small { font-weight:500; color:var(--ink-soft,#6b7785) }
            .biz-actions { display:flex; gap:.7rem; flex-wrap:wrap }
            @media (max-width:680px) { .biz-grid { grid-template-columns:1fr } }

            .change-plan { background:#fff; border:1px solid var(--line,#e6e9ef); border-radius:14px; padding:1.6rem 1.8rem; margin-bottom:1.2rem }
            .change-plan__head { margin-bottom:1.2rem }
            .change-plan__head h2 { margin:0 0 .3rem; font-size:1.15rem; color:var(--ink,#0e3a5f) }
            .change-plan__head p { margin:0; color:var(--ink-soft,#6b7785); font-size:.92rem }
            .change-plan__opt { display:flex; gap:1rem; align-items:center; justify-content:space-between; padding:1.1rem 1.2rem; border:1px solid var(--line,#e6e9ef); border-radius:10px; flex-wrap:wrap }
            .change-plan__opt-info strong { display:block; color:var(--ink,#0e3a5f); font-size:1.05rem; margin-bottom:.2rem }
            .change-plan__opt-info small { color:var(--ink-soft,#6b7785); font-size:.85rem }
            .change-plan__opt-price { font-weight:700; color:var(--ink,#0e3a5f); white-space:nowrap }
        </style>

        {{-- ── Card del plan activo ── --}}
        <div class="biz-card biz-card--featured">
            <div class="biz-card__top">
                <div>
                    <span style="font-size:.78rem;letter-spacing:.08em;text-transform:uppercase;color:#c9a25a;font-weight:700">Tu plan actual</span>
                    <h2 class="biz-card__plan-name">{{ $currentName }}</h2>
                    <p class="biz-card__plan-tag">{{ $plans[$activePlan]['tagline'] ?? '' }}</p>
                </div>
                <div class="biz-card__badges">
                    @if($cancelPending)
                        <span class="biz-pill biz-pill--warn">⚠ Pendiente de cancelar</span>
                    @else
                        <span class="biz-pill biz-pill--ok">✓ Activo</span>
                    @endif
                </div>
            </div>

            <div class="biz-grid">
                <div class="biz-grid__item">
                    <span class="biz-grid__lbl">Ciclo</span>
                    <span class="biz-grid__val">
                        @if($activeInterval === 'yearly') Anual @else Mensual @endif
                        @if($pp)
                            <br><small>{{ $fmt($activeInterval === 'yearly' ? ($pp['yearly'] ?? 0) : ($pp['monthly'] ?? 0)) }}€ + IVA</small>
                        @endif
                    </span>
                </div>
                <div class="biz-grid__item">
                    <span class="biz-grid__lbl">Próximo cobro</span>
                    <span class="biz-grid__val">
                        @if($cancelPending)
                            —
                            <br><small>cancelada</small>
                        @elseif($subscription?->current_period_end)
                            {{ $subscription->current_period_end->format('d/m/Y') }}
                        @else
                            —
                        @endif
                    </span>
                </div>
                <div class="biz-grid__item">
                    <span class="biz-grid__lbl">Web</span>
                    <span class="biz-grid__val">
                        @if($hotel->dominio_custom || $hotel->dominio_demo)
                            <a href="https://{{ $hotel->dominio_custom ?: $hotel->dominio_demo }}" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline;font-size:.95rem;font-weight:700;word-break:break-all">{{ $hotel->dominio_custom ?: $hotel->dominio_demo }}</a>
                        @else
                            —
                        @endif
                    </span>
                </div>
            </div>

            <div class="biz-actions" style="align-items:center">
                <form method="POST" action="{{ route('hotel.billing.portal') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn--secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:-3px;margin-right:.3rem"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
                        Cambiar tarjeta / Datos fiscales
                    </button>
                </form>
                <a href="{{ route('hotel.invoices.index') }}" class="btn btn--secondary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:-3px;margin-right:.3rem"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Ver mis facturas
                </a>

                {{-- Bajada a Basic: enlace discreto a la derecha, sin parecer un boton --}}
                @if($isPremium && ! $cancelPending)
                    <form method="POST" action="{{ route('hotel.billing.checkout') }}"
                          style="display:inline;margin-left:auto"
                          onsubmit="return confirm('¿Bajar al plan Basic? Perderás estadísticas, galería ampliada, habitaciones detalladas, El entorno, Restauración, 7 idiomas y soporte prioritario.');">
                        @csrf
                        <input type="hidden" name="plan" value="basic">
                        <input type="hidden" name="interval" value="{{ $activeInterval }}">
                        <button type="submit" style="background:none;border:0;padding:.4rem .2rem;color:var(--ink-soft,#6b7785);font-size:.82rem;text-decoration:underline;cursor:pointer;font-weight:500">
                            Bajar a Basic
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- ── Banner GRANDE de upgrade: solo cuando el plan actual es Basic ── --}}
        @if(! $isPremium && ! $cancelPending)
            @php $premiumPp = $planPricing['premium'] ?? null; @endphp
            <style>
                .upgrade-banner { position:relative; margin-bottom:1.2rem; border-radius:18px; overflow:hidden; background:linear-gradient(135deg,#0e3a5f 0%, #1a4d7a 60%, #2d6a8e 100%); color:#fff; padding:2.2rem 2.2rem 2rem; }
                .upgrade-banner::before { content:''; position:absolute; top:-50px; right:-50px; width:200px; height:200px; background:radial-gradient(circle, rgba(255,215,102,.18) 0%, transparent 70%); pointer-events:none }
                .upgrade-banner__crown { position:absolute; top:1.3rem; right:1.5rem; opacity:.9 }
                .upgrade-banner__eyebrow { display:inline-block; padding:.3rem .85rem; border-radius:999px; background:rgba(255,215,102,.18); color:#ffd766; font-weight:700; font-size:.72rem; letter-spacing:.12em; text-transform:uppercase; margin-bottom:1rem }
                .upgrade-banner h2 { margin:0 0 .6rem; color:#fff; font-size:1.7rem; line-height:1.2; max-width:30ch; font-weight:800 }
                .upgrade-banner__sub { margin:0 0 1.4rem; color:rgba(255,255,255,.82); font-size:1rem; line-height:1.55; max-width:62ch }
                .upgrade-perks { display:grid; grid-template-columns:repeat(2, minmax(0,1fr)); gap:.7rem 1.5rem; margin:0 0 1.8rem; padding:0; list-style:none }
                .upgrade-perks li { display:flex; gap:.55rem; align-items:flex-start; color:rgba(255,255,255,.92); font-size:.95rem; line-height:1.45 }
                .upgrade-perks svg { flex:none; color:#ffd766; margin-top:2px }
                .upgrade-banner__footer { display:flex; align-items:center; gap:1.4rem; flex-wrap:wrap; padding-top:1.4rem; border-top:1px solid rgba(255,255,255,.14) }
                .upgrade-banner__price { color:#fff }
                .upgrade-banner__price strong { font-size:1.8rem; font-weight:800 }
                .upgrade-banner__price small { color:rgba(255,255,255,.7); font-size:.85rem }
                .upgrade-banner__cta { padding:1rem 1.8rem; background:#ffd766; color:#0e3a5f; border:0; border-radius:10px; font-weight:800; font-size:1rem; cursor:pointer; box-shadow:0 6px 20px rgba(255,215,102,.35); transition:transform 160ms ease, box-shadow 160ms ease; text-decoration:none; display:inline-flex; align-items:center; gap:.5rem }
                .upgrade-banner__cta:hover { transform:translateY(-1px); box-shadow:0 8px 24px rgba(255,215,102,.45); background:#ffcd45 }
                .upgrade-banner__note { color:rgba(255,255,255,.7); font-size:.82rem; margin-left:auto }
                @media (max-width:680px) { .upgrade-perks { grid-template-columns:1fr } .upgrade-banner h2 { font-size:1.4rem } .upgrade-banner__footer { flex-direction:column; align-items:flex-start; gap:1rem } .upgrade-banner__note { margin-left:0 } }
            </style>
            <div class="upgrade-banner">
                <svg class="upgrade-banner__crown" width="46" height="46" viewBox="0 0 24 24">
                    <defs>
                        <linearGradient id="up-crown" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#ffd766"/>
                            <stop offset="100%" stop-color="#d99404"/>
                        </linearGradient>
                    </defs>
                    <path d="M3 18l1.5-8.5 4.5 4.2L12 6l3 7.7 4.5-4.2L21 18z" fill="url(#up-crown)" stroke="#a06c00" stroke-width=".7" stroke-linejoin="round"/>
                    <rect x="3" y="18" width="18" height="2.5" rx=".4" fill="#a06c00"/>
                    <circle cx="4.5" cy="9.5" r="1.1" fill="#fff8dc" stroke="#a06c00" stroke-width=".4"/>
                    <circle cx="12" cy="6" r="1.3" fill="#fff8dc" stroke="#a06c00" stroke-width=".4"/>
                    <circle cx="19.5" cy="9.5" r="1.1" fill="#fff8dc" stroke="#a06c00" stroke-width=".4"/>
                    <circle cx="12" cy="19.3" r=".7" fill="#c83d3d"/>
                </svg>

                <span class="upgrade-banner__eyebrow">Sube a Premium</span>
                <h2>Tu hotel está dejando dinero sobre la mesa.</h2>
                <p class="upgrade-banner__sub">
                    Con Premium tus huéspedes encuentran toda la información que necesitan para reservarte directamente — y tú dejas de pagar comisiones por cada visita que llegaba ya decidida.
                </p>

                <ul class="upgrade-perks">
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        <span><strong>Estadísticas en tiempo real</strong>: visitas, países, clics a reservar, conversión.</span>
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        <span><strong>Galería de hasta 100 fotos</strong> en alta resolución.</span>
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        <span><strong>Habitaciones detalladas</strong> con carrusel, descripción y datos.</span>
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        <span><strong>Sección "El entorno"</strong> con lugares de interés cercanos.</span>
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        <span><strong>Restauración</strong> (desayuno, restaurante, cocina o cercanos).</span>
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        <span><strong>Opiniones reales</strong> de Google y Booking en tu web.</span>
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        <span><strong>Botón reservar con comprobador</strong> de fechas y huéspedes.</span>
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        <span><strong>7 idiomas con traducción automática</strong> (ES, EN, IT, FR, DE, NL, PT).</span>
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        <span><strong>SEO avanzado</strong> + Schema.org + sitemap multi-idioma.</span>
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        <span><strong>Soporte prioritario</strong> en menos de 24h y sin marca Roomlyz.</span>
                    </li>
                </ul>

                <div class="upgrade-banner__footer">
                    <div class="upgrade-banner__price">
                        @if($premiumPp)
                            <strong>{{ $fmt($premiumPp['monthly'] ?? 0) }}€</strong>
                            <small>/mes + IVA · sin permanencia</small>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('hotel.billing.checkout') }}" style="display:inline">
                        @csrf
                        <input type="hidden" name="plan" value="premium">
                        <input type="hidden" name="interval" value="{{ $activeInterval }}">
                        <button type="submit" class="upgrade-banner__cta">
                            Pasar a Premium ahora →
                        </button>
                    </form>
                    <span class="upgrade-banner__note">El cambio es inmediato. Stripe ajusta lo ya pagado.</span>
                </div>
            </div>
        @endif

        {{-- ── Listado de facturas (3 últimas) ── --}}
        <div class="panel">
            <div class="panel__head" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.8rem">
                <h2>Tus últimas facturas</h2>
                <a href="{{ route('hotel.invoices.index') }}" class="btn btn--secondary" style="padding:.4rem .8rem;font-size:.85rem">Ver todas →</a>
            </div>
            @if($invoices->isEmpty())
                <p style="margin:.4rem 0 0;color:var(--ink-soft,#6b7785);font-size:.93rem">Aún no tienes facturas. La primera se emite en cuanto se completa el cobro.</p>
            @else
                <table class="table" style="margin-top:.6rem">
                    <thead><tr><th>Número</th><th>Fecha</th><th>Concepto</th><th class="text-right">Total</th><th></th></tr></thead>
                    <tbody>
                        @foreach($invoices as $inv)
                            <tr>
                                <td><strong style="font-family:monospace;color:#0e3a5f">{{ $inv->number }}</strong></td>
                                <td>{{ $inv->issued_at?->format('d/m/Y') ?? '—' }}</td>
                                <td>
                                    @if($inv->concept === 'subscription')
                                        Plan {{ ucfirst($inv->plan) }}
                                    @elseif($inv->concept === 'recovery')
                                        Compra de dominio
                                    @else
                                        {{ ucfirst($inv->concept) }}
                                    @endif
                                </td>
                                <td class="text-right"><strong>{{ number_format($inv->total(), 2, ',', '.') }} €</strong></td>
                                <td class="table__actions">
                                    @if($inv->pdf_path)
                                        <a href="{{ route('hotel.invoices.download', $inv) }}" class="btn btn--secondary" style="padding:.35rem .7rem;font-size:.78rem">⬇ PDF</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        {{-- ── Cancelar suscripción ── --}}
        @if(! $cancelPending)
            <div class="danger-zone" style="margin-top:1.5rem">
                <div class="danger-zone__head">
                    <h2>Cancelar suscripción</h2>
                </div>
                <p class="danger-zone__warn">
                    Al cancelar, tu suscripción se mantendrá activa hasta el final del periodo facturado actual
                    @if($subscription?->current_period_end)
                        (<strong>{{ $subscription->current_period_end->format('d/m/Y') }}</strong>)@endif.
                    Después tu web pasará a modo suspendido. Tu contenido se guarda 90 días por si quieres volver.
                </p>
                <form method="POST" action="{{ route('hotel.billing.cancel') }}" class="danger-zone__form"
                      onsubmit="return confirm('¿Seguro que quieres cancelar la suscripción?');">
                    @csrf
                    <div class="field">
                        <label for="confirmation">Para confirmar, escribe <strong>CANCELAR</strong> en mayúsculas</label>
                        <input id="confirmation" name="confirmation" type="text" required placeholder="CANCELAR" autocomplete="off">
                        @error('confirmation')<span class="field__error">{{ $message }}</span>@enderror
                        @error('cancel')<span class="field__error">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="btn btn--danger">Cancelar al final del periodo</button>
                </form>
            </div>
        @else
            <div class="flash" style="background:#fef6e1;border:1px solid #f5d390;color:#7c5e16;padding:1rem 1.2rem;border-radius:8px;margin-top:1rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.8rem">
                <span>Tu suscripción está pendiente de cancelarse @if($subscription?->current_period_end) el <strong>{{ $subscription->current_period_end->format('d/m/Y') }}</strong>@endif.</span>
                <form method="POST" action="{{ route('hotel.billing.portal') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn--secondary" style="padding:.4rem .8rem;font-size:.85rem">Reactivar</button>
                </form>
            </div>
        @endif

    @else
        {{-- ════════════ MODO "SIN SUSCRIPCIÓN" — cards para elegir ════════════ --}}

        <h2 class="section-title">Elige tu plan</h2>

        <div style="display:flex;justify-content:center;margin:0 0 1.4rem">
            <div class="billing-toggle" data-billing-toggle>
                <button type="button" class="billing-toggle__btn is-active" data-billing-mode="monthly">Mensual</button>
                <button type="button" class="billing-toggle__btn" data-billing-mode="yearly">
                    Anual
                    <span class="billing-toggle__badge">2 meses gratis</span>
                </button>
            </div>
        </div>

        <div class="plan-grid">
            @foreach($plans as $key => $plan)
                @php $pp = $planPricing[$key] ?? ['monthly' => 0, 'yearly' => 0, 'monthly_equivalent' => 0, 'savings' => 0]; @endphp
                <div class="plan-card {{ $plan['highlight'] ? 'plan-card--featured' : '' }}">
                    @if($plan['highlight'])
                        <span class="plan-card__ribbon">Más popular</span>
                    @endif

                    <h3 class="plan-card__name">{{ $plan['name'] }}</h3>
                    <p class="plan-card__tagline">{{ $plan['tagline'] }}</p>

                    <div class="plan-card__price" data-billing-mode="monthly">
                        <span class="plan-card__amount">{{ $fmt($pp['monthly']) }}€</span>
                        <span class="plan-card__period">/mes + IVA</span>
                    </div>
                    <div class="plan-card__price" data-billing-mode="yearly" hidden>
                        <span class="plan-card__amount">{{ $fmt($pp['monthly_equivalent']) }}€</span>
                        <span class="plan-card__period">/mes · facturado anualmente</span>
                        <small class="plan-card__savings">{{ $fmt($pp['yearly']) }}€/año · ahorras {{ $fmt($pp['savings']) }}€</small>
                    </div>

                    <ul class="plan-card__features">
                        @foreach($plan['features'] as $feat)
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                                {{ $feat }}
                            </li>
                        @endforeach
                    </ul>

                    <form method="POST" action="{{ route('hotel.billing.checkout') }}" data-plan-form>
                        @csrf
                        <input type="hidden" name="plan" value="{{ $key }}">
                        <input type="hidden" name="interval" value="monthly" data-billing-interval>
                        <button type="submit" class="plan-card__cta {{ $plan['highlight'] ? 'plan-card__cta--primary' : '' }}">
                            Contratar {{ $plan['name'] }} →
                        </button>
                    </form>
                </div>
            @endforeach

            @if($hotel->recovery_offer_enabled && ! $hotel->recovery_offer_paid_at)
                <div class="plan-card plan-card--oneoff">
                    <span class="plan-card__ribbon plan-card__ribbon--gold">Oferta especial</span>
                    <h3 class="plan-card__name">Recuperar dominio</h3>
                    <p class="plan-card__tagline">Llévate tu dominio en propiedad</p>
                    <div class="plan-card__price">
                        <span class="plan-card__amount">{{ $fmt($planPricing['recovery']['one_time'] ?? 149) }}€</span>
                        <span class="plan-card__period">pago único + IVA</span>
                    </div>
                    <ul class="plan-card__features">
                        <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg> Transferimos el dominio a tu nombre</li>
                        <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg> Sin suscripción ni cuota recurrente</li>
                        <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg> Contacto personalizado por WhatsApp o email</li>
                        <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg> Te guiamos para transferirlo a tu registrador</li>
                    </ul>
                    <form method="POST" action="{{ route('hotel.recovery.checkout') }}">
                        @csrf
                        <button type="submit" class="plan-card__cta plan-card__cta--gold">
                            Pagar {{ $fmt($planPricing['recovery']['one_time'] ?? 149) }}€ ahora →
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <script @nonce>
        (function () {
            var toggle = document.querySelector('[data-billing-toggle]');
            if (!toggle) return;
            toggle.addEventListener('click', function (e) {
                var btn = e.target.closest('[data-billing-mode]');
                if (!btn) return;
                var mode = btn.getAttribute('data-billing-mode');
                toggle.querySelectorAll('.billing-toggle__btn').forEach(function (b) { b.classList.toggle('is-active', b === btn); });
                document.querySelectorAll('.plan-card__price[data-billing-mode]').forEach(function (el) { el.hidden = el.getAttribute('data-billing-mode') !== mode; });
                document.querySelectorAll('[data-billing-interval]').forEach(function (input) { input.value = mode; });
            });
        })();
        </script>
    @endif
@endsection
