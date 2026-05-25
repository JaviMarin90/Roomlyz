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
    <div id="analytics-body" data-base-url="{{ route('hotel.analytics.index') }}">
        @include('admin.analytics.partials.detail-body')

        <div style="margin-top:1rem">
            <a href="{{ route('hotel.analytics.export', ['range' => $range]) }}"
               class="btn btn--secondary" style="padding:0.5rem 0.9rem;font-size:0.85rem">
                ⬇ Exportar a CSV
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" crossorigin="anonymous"></script>
    @include('admin.analytics.partials.dashboard-js')
@endsection
