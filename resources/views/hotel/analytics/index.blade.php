@extends('hotel.layouts.app', [
    'title' => 'Estadísticas · Roomlyz',
    'currentRoute' => 'analytics',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">Estadísticas</span>
            <h1>Cómo va tu web</h1>
            <p class="topbar__sub">Visitas, conversiones y de dónde llegan tus huéspedes. Sin cookies, RGPD-friendly.</p>
        </div>
        <div class="range-selector">
            @foreach([7, 30, 90, 365] as $r)
                <a href="{{ route('hotel.analytics.index') }}?range={{ $r }}"
                   class="range-selector__btn {{ $range === $r ? 'is-active' : '' }}">
                    {{ __('admin.analytics_range_'.$r) }}
                </a>
            @endforeach
        </div>
    </div>
@endsection

@section('content')
    @php $isBasic = ($hotel->plan_activo ?? null) === 'basic'; @endphp

    <div @class(['analytics-locked-wrap' => $isBasic])>
        @if($isBasic)
            <div class="analytics-locked">
                <div class="analytics-locked__card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="5" y="11" width="14" height="10" rx="2"/>
                        <path d="M8 11V8a4 4 0 0 1 8 0v3"/>
                    </svg>
                    <h2>Estadísticas avanzadas — Premium</h2>
                    <p>Las estadísticas detalladas (visitas, países, clics en Booking, conversión, dispositivos…) están disponibles solo en el plan Premium. Tu plan Basic te da web profesional con un solo clic, pero el análisis profundo necesita el Premium.</p>
                    <a href="{{ route('hotel.billing.index') }}" class="btn btn--primary">Activar Premium</a>
                </div>
            </div>
        @endif

        <div id="analytics-body" data-base-url="{{ route('hotel.analytics.index') }}" @class(['analytics-locked-content' => $isBasic])>
            @include('admin.analytics.partials.detail-body')

            <div style="margin-top:1rem">
                <a href="{{ route('hotel.analytics.export', ['range' => $range]) }}"
                   class="btn btn--secondary" style="padding:0.5rem 0.9rem;font-size:0.85rem">
                    ⬇ Exportar a CSV
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" crossorigin="anonymous"></script>
    @include('admin.analytics.partials.dashboard-js')
@endsection
