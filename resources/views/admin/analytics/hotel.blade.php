@extends('admin.layouts.app', [
    'title' => 'Estadísticas · '.$hotel->nombre,
    'currentRoute' => 'analytics',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.analytics.index') }}" class="topbar__back">← {{ __('admin.nav_analytics') }}</a>
            <h1>{{ $hotel->nombre }}</h1>
            <p class="topbar__sub">{{ $hotel->dominio_custom ?: $hotel->dominio_demo ?? '' }}</p>
        </div>
        @include('admin.analytics.partials.range-selector', [
            'range' => $range,
            'route' => route('admin.analytics.hotel', $hotel),
        ])
    </div>
@endsection

@section('content')
    <div id="analytics-body" data-base-url="{{ route('admin.analytics.hotel', $hotel) }}">
        @include('admin.analytics.partials.detail-body')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" crossorigin="anonymous"></script>
    @include('admin.analytics.partials.dashboard-js')
@endsection
