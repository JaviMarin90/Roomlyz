@extends('hotel.layouts.app', [
    'title' => 'Dashboard · Roomlyz',
    'currentRoute' => 'dashboard',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">Bienvenido</span>
            <h1>Hola, {{ $user->nombre }}</h1>
            <p class="topbar__sub">Esto es lo que ha pasado en {{ $hotel->nombre }} en los últimos 30 días.</p>
        </div>
        @if($publishDomain)
            <a href="https://{{ $publishDomain }}" target="_blank" rel="noopener" class="btn btn--secondary">
                Ver mi web →
            </a>
        @endif
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    @if($hotel->inTrial())
        @php $daysLeft = $hotel->trialDaysLeft(); @endphp
        <div class="trial-banner">
            <div class="trial-banner__icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                </svg>
            </div>
            <div class="trial-banner__text">
                <strong>
                    @if($daysLeft === 0)
                        Tu prueba gratuita termina hoy
                    @elseif($daysLeft === 1)
                        Te queda 1 día de prueba gratuita
                    @else
                        Te quedan {{ $daysLeft }} días de prueba gratuita
                    @endif
                </strong>
                <span>Tu web está activa sin coste. Activa la suscripción para que siga online cuando termine la prueba.</span>
            </div>
            <a href="{{ route('hotel.billing.index') }}" class="trial-banner__cta">Activar suscripción →</a>
        </div>
    @endif

    {{-- KPIs últimos 30 días --}}
    @php
        // variation() devuelve ['percent' => X, 'direction' => 'up'|'down'|'flat']
        $deltaArrow = fn ($v) => $v['direction'] === 'up' ? '↑' : ($v['direction'] === 'down' ? '↓' : '·');
        $deltaClass = fn ($v) => $v['direction'] === 'up' ? 'is-up' : ($v['direction'] === 'down' ? 'is-down' : '');
    @endphp
    <div class="kpi-grid">
        <div class="kpi-card">
            <span class="kpi-card__label">Visitas</span>
            <span class="kpi-card__value">{{ number_format($totals['pageviews'], 0, ',', '.') }}</span>
            <span class="kpi-card__delta {{ $deltaClass($varPageviews) }}">
                {{ $deltaArrow($varPageviews) }} {{ $varPageviews['percent'] }}% vs 30 días anteriores
            </span>
        </div>
        <div class="kpi-card">
            <span class="kpi-card__label">Visitantes únicos</span>
            <span class="kpi-card__value">{{ number_format($totals['uniques'], 0, ',', '.') }}</span>
            <span class="kpi-card__delta {{ $deltaClass($varUniques) }}">
                {{ $deltaArrow($varUniques) }} {{ $varUniques['percent'] }}%
            </span>
        </div>
        <div class="kpi-card">
            <span class="kpi-card__label">Clics en "Reservar"</span>
            <span class="kpi-card__value">{{ number_format($totals['booking_clicks'], 0, ',', '.') }}</span>
            <span class="kpi-card__delta {{ $deltaClass($varBooking) }}">
                {{ $deltaArrow($varBooking) }} {{ $varBooking['percent'] }}%
            </span>
        </div>
        <div class="kpi-card">
            <span class="kpi-card__label">Conversión</span>
            <span class="kpi-card__value">{{ $conversion }}%</span>
            <span class="kpi-card__delta">de visitas a clic en reservar</span>
        </div>
    </div>

    <div class="dash-cols">
        {{-- Estado del hotel --}}
        <div class="panel">
            <div class="panel__head">
                <h2>Tu hotel</h2>
                <span class="badge badge--{{ $hotel->estado }}">{{ __('admin.hotel_status_'.$hotel->estado) }}</span>
            </div>
            <ul class="dash-list">
                <li>
                    <span class="dash-list__label">Plan</span>
                    <span>
                        @if($hotel->plan_activo === 'none')
                            @if($hotel->inTrial())
                                Prueba — {{ $hotel->trialDaysLeft() }} días restantes
                            @else
                                Sin plan activo
                            @endif
                        @else
                            {{ config('roomlyz.plans.'.$hotel->plan_activo.'.name') }} · {{ config('roomlyz.plans.'.$hotel->plan_activo.'.price') }}€/mes
                        @endif
                    </span>
                </li>
                <li>
                    <span class="dash-list__label">Dominio</span>
                    <span>{{ $publishDomain ?: 'Sin asignar' }}</span>
                </li>
                @if($subscription && $subscription->current_period_end)
                    <li>
                        <span class="dash-list__label">Próxima renovación</span>
                        <span>{{ $subscription->current_period_end->format('d/m/Y') }}</span>
                    </li>
                @endif
                <li>
                    <span class="dash-list__label">Idiomas activos</span>
                    <span>{{ is_array($hotel->languages_enabled) ? strtoupper(implode(', ', $hotel->languages_enabled)) : strtoupper($hotel->idioma_default ?? 'ES') }}</span>
                </li>
            </ul>
        </div>

        {{-- Top países --}}
        <div class="panel">
            <div class="panel__head">
                <h2>De dónde vienen tus visitas</h2>
                <a href="{{ route('hotel.analytics.index') }}">Ver todo →</a>
            </div>
            @if(count($topCountries) === 0)
                <p class="field__hint">Aún no hay datos suficientes. Vuelve en unos días.</p>
            @else
                <ul class="dash-list">
                    @foreach($topCountries as $c)
                        <li>
                            <span class="dash-list__label">{{ $c->country ?: 'Desconocido' }}</span>
                            <span><strong>{{ number_format($c->views, 0, ',', '.') }}</strong> visitas</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    {{-- Accesos rápidos --}}
    <div class="panel" style="margin-top:1.5rem">
        <div class="panel__head">
            <h2>Accesos rápidos</h2>
        </div>
        <div class="hub-grid">
            <a href="{{ route('hotel.editor.show') }}" class="hub-card">
                <div class="hub-card__icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 4h16v16H4z"/><path d="M4 9h16M9 4v16"/></svg></div>
                <h3>Editar textos</h3>
                <p>Cambia título, descripción y traducciones.</p>
            </a>
            <a href="{{ route('hotel.gallery.edit') }}" class="hub-card">
                <div class="hub-card__icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="M21 15l-5-5L5 21"/></svg></div>
                <h3>Subir fotos</h3>
                <p>Añade nuevas imágenes a tu galería.</p>
            </a>
            <a href="{{ route('hotel.analytics.index') }}" class="hub-card">
                <div class="hub-card__icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-5"/></svg></div>
                <h3>Estadísticas detalladas</h3>
                <p>Visitas por día, países, conversión.</p>
            </a>
        </div>
    </div>
@endsection
