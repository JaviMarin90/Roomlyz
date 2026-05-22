@extends('hotel.layouts.app', [
    'title' => 'Suscripción · Roomlyz',
    'currentRoute' => 'billing',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('hotel.dashboard') }}" class="topbar__back">← Tu panel</a>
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
            <p class="field__hint" style="margin-bottom:1.5rem">
                Estás en demo. Cuando estés listo, elige un plan para activar tu web definitiva.
            </p>

            <div class="form-grid">
                @foreach(['basic', 'standard'] as $plan)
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
@endsection
