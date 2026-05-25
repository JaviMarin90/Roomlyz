@extends('hotel.layouts.app', [
    'title' => 'Suscripción · Roomlyz',
    'currentRoute' => 'billing',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ $hotel->nombre }}</span>
            <h1>Suscripción</h1>
            <p class="topbar__sub">Aquí puedes contratar un plan, gestionar tu tarjeta y descargar facturas.</p>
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

    @if($subscription)
        <div class="panel">
            <div class="panel__head">
                <h2>Tu suscripción</h2>
                <span class="badge badge--{{ $subscription->isActive() ? 'activo' : 'demo' }}">
                    {{ ucfirst($subscription->estado) }}
                </span>
            </div>
            <div class="form-grid">
                <div class="field">
                    <label>Plan</label>
                    <span>
                        {{ config('roomlyz.plans.'.$subscription->plan.'.name') }} ·
                        {{ config('roomlyz.plans.'.$subscription->plan.'.price') }}€/mes
                    </span>
                </div>
                <div class="field">
                    <label>Próximo cobro</label>
                    <span>{{ $subscription->current_period_end?->format('d/m/Y') ?? '—' }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('hotel.billing.portal') }}" style="margin-top:1.5rem">
                @csrf
                <button type="submit" class="btn btn--secondary">
                    Cambiar tarjeta · Cancelar · Ver facturas
                </button>
            </form>
        </div>
    @else
        <div class="panel">
            <div class="panel__head">
                <h2>Aún no tienes plan contratado</h2>
            </div>
            <p class="field__hint" style="margin-bottom:1rem">
                Estás en demo. Cuando estés listo, elige un plan para activar tu web definitiva.
            </p>
            <div class="flash" style="background:#eaf3fb;border:1px solid #b8d6ec;color:#0a4b7c;padding:0.75rem 1rem;border-radius:6px;margin-bottom:1.5rem;font-size:0.9rem">
                <strong>Importante:</strong> en el checkout Stripe te pedirá tu dirección y tu <strong>NIF o CIF</strong>. Lo necesitamos para emitirte la factura. Si eres autónomo introduce tu DNI; si eres empresa, el CIF.
            </div>

            <div class="form-grid">
                @foreach(['basic', 'premium'] as $plan)
                    <div class="form-section" style="margin:0">
                        <h3 style="font-size:1.05rem;letter-spacing:-0.015em;margin-bottom:0.5rem">
                            {{ config('roomlyz.plans.'.$plan.'.name') }}
                        </h3>
                        <p style="font-size:1.5rem;font-weight:700;color:var(--terracotta);margin-bottom:1rem">
                            {{ config('roomlyz.plans.'.$plan.'.price') }}€<span style="color:var(--mute);font-size:0.95rem;font-weight:500">/mes</span>
                        </p>
                        <form method="POST" action="{{ route('hotel.billing.checkout') }}">
                            @csrf
                            <input type="hidden" name="plan" value="{{ $plan }}">
                            <button type="submit" class="btn btn--primary" style="width:100%">
                                Contratar {{ config('roomlyz.plans.'.$plan.'.name') }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="panel" style="margin-top:1.5rem">
        <div class="panel__head">
            <h2>Datos de facturación</h2>
            <a href="{{ route('hotel.billing.profile.edit') }}" class="btn btn--secondary" style="padding:0.4rem 0.8rem;font-size:0.85rem">Editar</a>
        </div>
        @if($hotel->billing_name)
            <p style="margin:0;color:var(--ink-soft);font-size:0.93rem">
                {{ $hotel->billing_name }}<br>
                {{ $hotel->billing_address }}<br>
                {{ $hotel->billing_postal_code }} {{ $hotel->billing_city }} ({{ $hotel->billing_country }})<br>
                @if($hotel->billing_vat)VAT: {{ $hotel->billing_vat }}@endif
            </p>
        @else
            <p style="margin:0;color:var(--ink-mute);font-size:0.93rem">Aún no has rellenado tus datos de facturación. Hazlo para que tus facturas salgan correctamente.</p>
        @endif
    </div>

    @if($subscription && $subscription->estado === 'active' && ! $subscription->canceled_at)
        <div class="danger-zone" style="margin-top:2rem">
            <div class="danger-zone__head">
                <h2>Cancelar suscripción</h2>
            </div>
            <p class="danger-zone__warn">
                Al cancelar, tu suscripción se mantendrá activa hasta el final del periodo facturado actual
                @if($subscription->current_period_end)({{ $subscription->current_period_end->format('d/m/Y') }})@endif.
                Después tu web pasará a modo suspendido. Tu contenido se guarda 90 días por si quieres volver.
            </p>
            <form method="POST" action="{{ route('hotel.billing.cancel') }}" class="danger-zone__form"
                  onsubmit="return confirm('¿Seguro que quieres cancelar la suscripción?');">
                @csrf
                <div class="field">
                    <label for="confirmation">Para confirmar, escribe <strong>CANCELAR</strong></label>
                    <input id="confirmation" name="confirmation" type="text" required placeholder="CANCELAR">
                    @error('confirmation')<span class="field__error">{{ $message }}</span>@enderror
                    @error('cancel')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn--danger">Cancelar al final del periodo</button>
            </form>
        </div>
    @elseif($subscription && $subscription->canceled_at)
        <div class="flash" style="background:#fef6e1;border:1px solid #f5d390;color:#7c5e16;padding:0.8rem 1rem;border-radius:6px;margin-top:1rem">
            Tu suscripción está pendiente de cancelarse @if($subscription->current_period_end) el {{ $subscription->current_period_end->format('d/m/Y') }}@endif.
        </div>
    @endif

    {{-- Otros temas relacionados con tu cuenta de pago --}}
    <div class="panel" style="margin-top:1.5rem">
        <div class="panel__head">
            <h2>Más opciones</h2>
        </div>
        <div class="hub-grid">
            <a href="{{ route('hotel.invoices.index') }}" class="hub-card">
                <div class="hub-card__icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
                <h3>Facturas</h3>
                <p>Descarga tus facturas en PDF.</p>
            </a>
            <a href="{{ route('hotel.domain.show') }}" class="hub-card">
                <div class="hub-card__icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/></svg></div>
                <h3>Comprar dominio</h3>
                <p>Compra un dominio propio para tu web.</p>
            </a>
            @if($hotel->recovery_offer_enabled && ! $hotel->recovery_offer_paid_at)
                <a href="{{ route('hotel.recovery.show') }}" class="hub-card" style="border-color:#d4a017">
                    <div class="hub-card__icon" style="background:#fff7e6;color:#d4a017"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 12a9 9 0 1 0 9-9"/><path d="M3 3v6h6"/></svg></div>
                    <h3>Recuperar dominio</h3>
                    <p>Oferta personal para recuperar tu dominio.</p>
                </a>
            @endif
        </div>
    </div>
@endsection
