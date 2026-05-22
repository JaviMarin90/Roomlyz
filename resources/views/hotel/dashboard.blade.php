@extends('hotel.layouts.app', [
    'title' => 'Tu hotel · Roomlyz',
    'currentRoute' => 'dashboard',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">Mi panel</span>
            <h1>Hola, {{ $user->nombre }}</h1>
            <p class="topbar__sub">Estado de tu web y enlaces a tus versiones públicas.</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    {{-- Oferta especial "Recuperar dominio" (solo si admin la habilitó) --}}
    @if($hotel->recovery_offer_enabled && ! $hotel->recovery_offer_paid_at)
        <a href="{{ route('hotel.recovery.show') }}" class="recovery-banner">
            <div class="recovery-banner__icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 12a9 9 0 1 0 9-9"/><path d="M3 3v6h6"/>
                </svg>
            </div>
            <div class="recovery-banner__text">
                <strong>Oferta personal: recupera tu dominio por {{ (int) config('roomlyz.recovery_plan.price') }}€</strong>
                <span>Pago único, sin suscripción. Te transferimos el dominio a tu registrador habitual.</span>
            </div>
            <span class="recovery-banner__cta">Ver detalles →</span>
        </a>
    @endif

    {{-- Estado del hotel --}}
    <div class="panel">
        <div class="panel__head">
            <h2>{{ $hotel->nombre }}</h2>
            <span class="badge badge--{{ $hotel->estado }}">
                {{ __('admin.hotel_status_'.$hotel->estado) }}
            </span>
        </div>
        <div class="form-grid">
            <div class="field">
                <label>Plan contratado</label>
                <span>
                    @if($hotel->plan_activo === 'none')
                        Sin plan activo (demo)
                    @else
                        {{ config('roomlyz.plans.'.$hotel->plan_activo.'.name') }} · {{ config('roomlyz.plans.'.$hotel->plan_activo.'.price') }}€/mes
                    @endif
                </span>
            </div>
            <div class="field">
                <label>Dominio de tu web</label>
                <span>{{ $publishDomain ?: 'Aún sin asignar' }}</span>
            </div>
        </div>
    </div>

    @if($publishDomain)
        <div class="panel">
            <div class="panel__head">
                <h2>Tu web pública</h2>
            </div>
            <a href="https://{{ $publishDomain }}" target="_blank" rel="noopener" class="quick-action">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/></svg>
                https://{{ $publishDomain }}
            </a>
        </div>
    @endif

    <div class="panel">
        <div class="panel__head">
            <h2>Edita tu contenido</h2>
            <a href="{{ route('hotel.contents.index') }}">Ir al editor →</a>
        </div>
        <p class="field__hint">
            Cambia el texto principal, sube fotos nuevas, ajusta los servicios o actualiza tus datos cuando quieras. Los cambios aparecen en tu web automáticamente.
        </p>
    </div>
@endsection
