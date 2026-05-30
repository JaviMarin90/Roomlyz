@extends('hotel.layouts.app', [
    'title' => 'Suscripción · Roomlyz',
    'currentRoute' => 'billing',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ $hotel->nombre }}</span>
            <h1>Suscripción</h1>
            <p class="topbar__sub">Elige tu plan, gestiona tu tarjeta y descarga tus facturas.</p>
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

    @php
        $activePlan = $subscription?->plan;
        $activeInterval = $subscription?->plan_interval ?? 'monthly';
        $plans = [
            'basic' => [
                'name' => 'Basic',
                'tagline' => 'Web profesional simple y elegante',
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
                'tagline' => 'Todo lo que necesitas para reservas directas',
                'features' => [
                    'Web en tu dominio propio',
                    'Diseño editorial multipágina',
                    '7 idiomas (traducidos por IA)',
                    'Galería de fotos ilimitada',
                    'Habitaciones detalladas',
                    'Amenities completos',
                    'Mapa interactivo + restaurante',
                    'Reseñas de Google integradas',
                    'Enlaces a tus redes sociales',
                    'Estadísticas de visitas y conversión',
                    'SEO avanzado por idioma',
                    'Soporte prioritario',
                ],
                'highlight' => true,
            ],
        ];
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, ',', '.'), '0'), ',');
    @endphp

    {{-- ──────── Plan activo (si lo tiene) ──────── --}}
    @if($subscription)
        <div class="active-plan">
            <div class="active-plan__head">
                <div>
                    <span class="active-plan__eyebrow">Tu plan actual</span>
                    <h2>{{ $plans[$activePlan]['name'] ?? ucfirst($activePlan) }}</h2>
                </div>
                <span class="badge badge--{{ $subscription->isActive() ? 'activo' : 'demo' }}">
                    {{ ucfirst($subscription->estado) }}
                </span>
            </div>
            <div class="active-plan__grid">
                <div>
                    <span class="active-plan__label">{{ $activeInterval === 'yearly' ? 'Cuota anual' : 'Cuota mensual' }}</span>
                    <strong>
                        @if($activeInterval === 'yearly')
                            {{ $fmt($planPricing[$activePlan]['yearly'] ?? 0) }}€<small>/año + IVA</small>
                        @else
                            {{ $fmt($planPricing[$activePlan]['monthly'] ?? 0) }}€<small>/mes + IVA</small>
                        @endif
                    </strong>
                </div>
                <div>
                    <span class="active-plan__label">Próximo cobro</span>
                    <strong>{{ $subscription->current_period_end?->format('d/m/Y') ?? '—' }}</strong>
                </div>
                <div>
                    <span class="active-plan__label">Estado</span>
                    <strong>
                        @if($subscription->canceled_at)
                            ⚠ Pendiente de cancelar
                        @elseif($subscription->isActive())
                            ✓ Activo
                        @else
                            {{ ucfirst($subscription->estado) }}
                        @endif
                    </strong>
                </div>
            </div>
            <form method="POST" action="{{ route('hotel.billing.portal') }}" style="margin-top:1.5rem">
                @csrf
                <button type="submit" class="btn btn--secondary">
                    Cambiar tarjeta o descargar facturas en Stripe
                </button>
            </form>
        </div>
    @endif

    {{-- ──────── Aviso NIF/CIF ──────── --}}
    @if(! $subscription)
        <div class="info-block">
            <strong>Importante:</strong> en el pago Stripe te pedirá tu dirección fiscal y tu <strong>NIF o CIF</strong> para emitir la factura legal. Si eres autónomo introduce tu DNI con letra; si eres empresa, el CIF.
        </div>
    @endif

    {{-- ──────── Cards de planes ──────── --}}
    <h2 class="section-title">
        @if($subscription) Cambiar de plan @else Elige tu plan @endif
    </h2>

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
            @php
                $isCurrent = $activePlan === $key;
                $pp = $planPricing[$key] ?? ['monthly' => 0, 'yearly' => 0, 'monthly_equivalent' => 0, 'savings' => 0];
            @endphp
            <div class="plan-card {{ $plan['highlight'] ? 'plan-card--featured' : '' }} {{ $isCurrent ? 'plan-card--current' : '' }}">
                @if($plan['highlight'])
                    <span class="plan-card__ribbon">Más popular</span>
                @endif
                @if($isCurrent)
                    <span class="plan-card__current-tag">Tu plan actual</span>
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
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M20 6L9 17l-5-5"/>
                            </svg>
                            {{ $feat }}
                        </li>
                    @endforeach
                </ul>

                @if($isCurrent)
                    <button type="button" class="plan-card__cta plan-card__cta--current" disabled>
                        ✓ Plan actual
                    </button>
                @else
                    <form method="POST" action="{{ route('hotel.billing.checkout') }}" data-plan-form>
                        @csrf
                        <input type="hidden" name="plan" value="{{ $key }}">
                        <input type="hidden" name="interval" value="monthly" data-billing-interval>
                        <button type="submit" class="plan-card__cta {{ $plan['highlight'] ? 'plan-card__cta--primary' : '' }}">
                            @if($subscription)
                                Cambiar a {{ $plan['name'] }} →
                            @else
                                Contratar {{ $plan['name'] }} →
                            @endif
                        </button>
                    </form>
                @endif
            </div>
        @endforeach

        {{-- ──────── Card pago único: Recuperar dominio ──────── --}}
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
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        Transferimos el dominio a tu nombre
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        Sin suscripción ni cuota recurrente
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        Contacto personalizado por WhatsApp o email
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        Te guiamos para transferirlo a tu registrador
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        Sin coste anual de mantenimiento
                    </li>
                </ul>

                <form method="POST" action="{{ route('hotel.recovery.checkout') }}">
                    @csrf
                    <button type="submit" class="plan-card__cta plan-card__cta--gold">
                        Pagar {{ $fmt($planPricing['recovery']['one_time'] ?? 149) }}€ ahora →
                    </button>
                </form>
                <p class="plan-card__small">
                    Tras el pago te escribiremos en menos de 24h para coordinar la transferencia.
                </p>
            </div>
        @endif
    </div>

    {{-- ──────── Datos de facturación ──────── --}}
    <div class="panel" style="margin-top:2rem">
        <div class="panel__head">
            <h2>Datos de facturación</h2>
            <a href="{{ route('hotel.billing.profile.edit') }}" class="btn btn--secondary" style="padding:0.4rem 0.8rem;font-size:0.85rem">Editar</a>
        </div>
        @if($hotel->billing_name)
            <p style="margin:0;color:var(--ink-soft);font-size:0.93rem;line-height:1.6">
                <strong>{{ $hotel->billing_name }}</strong><br>
                {{ $hotel->billing_address }}<br>
                {{ $hotel->billing_postal_code }} {{ $hotel->billing_city }} ({{ $hotel->billing_country }})<br>
                @if($hotel->billing_vat)
                    <strong>NIF/CIF:</strong> {{ $hotel->billing_vat }}
                    @if($hotel->billing_vat_vies_valid)
                        <span style="color:#0a8754;font-weight:600">✓ Verificado VIES</span>
                    @endif
                @endif
            </p>
        @else
            <p style="margin:0;color:var(--ink-mute);font-size:0.93rem">
                Aún no has rellenado tus datos de facturación. Stripe los recogerá automáticamente cuando hagas tu primer pago.
            </p>
        @endif
    </div>

    {{-- ──────── Facturas ──────── --}}
    <div class="panel" style="margin-top:1.5rem">
        <div class="panel__head">
            <h2>Facturas</h2>
            <a href="{{ route('hotel.invoices.index') }}" class="btn btn--secondary" style="padding:0.4rem 0.8rem;font-size:0.85rem">Ver todas →</a>
        </div>
        <p class="field__hint" style="margin:0">
            Tus facturas en PDF, con desglose de IVA y tu NIF, listas para descargar.
        </p>
    </div>

    {{-- ──────── Cancelar (solo si suscripción activa y no cancelada) ──────── --}}
    @if($subscription && $subscription->estado === 'active' && ! $subscription->canceled_at)
        <div class="danger-zone" style="margin-top:2rem">
            <div class="danger-zone__head">
                <h2>Cancelar suscripción</h2>
            </div>
            <p class="danger-zone__warn">
                Al cancelar, tu suscripción se mantendrá activa hasta el final del periodo facturado actual
                @if($subscription->current_period_end)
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
    @elseif($subscription && $subscription->canceled_at)
        <div class="flash" style="background:#fef6e1;border:1px solid #f5d390;color:#7c5e16;padding:0.8rem 1rem;border-radius:6px;margin-top:1rem">
            Tu suscripción está pendiente de cancelarse @if($subscription->current_period_end) el <strong>{{ $subscription->current_period_end->format('d/m/Y') }}</strong>@endif.
        </div>
    @endif

    <script @nonce>
    (function () {
        var toggle = document.querySelector('[data-billing-toggle]');
        if (!toggle) return;
        toggle.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-billing-mode]');
            if (!btn) return;
            var mode = btn.getAttribute('data-billing-mode');
            toggle.querySelectorAll('.billing-toggle__btn').forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
            });
            document.querySelectorAll('.plan-card__price[data-billing-mode]').forEach(function (el) {
                el.hidden = el.getAttribute('data-billing-mode') !== mode;
            });
            document.querySelectorAll('[data-billing-interval]').forEach(function (input) {
                input.value = mode;
            });
        });
    })();
    </script>
@endsection
