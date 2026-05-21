@extends('admin.layouts.app', [
    'title' => __('admin.dashboard_title'),
    'currentRoute' => 'dashboard',
])

@php
    $admin = auth('admin')->user();
@endphp

@section('topbar')
    <span class="eyebrow">{{ __('admin.nav_dashboard') }}</span>
    <h1>{{ __('admin.dashboard_welcome', ['name' => $admin?->nombre ?? '']) }}</h1>
    <p class="topbar__sub">{{ __('admin.dashboard_subtitle') }}</p>
@endsection

@section('content')

    {{-- KPI cards --}}
    <div class="kpis">
        <div class="kpi">
            <span class="kpi__label">{{ __('admin.kpi_hotels_total') }}</span>
            <span class="kpi__value">{{ $kpis['hotels_total'] }}</span>
        </div>
        <div class="kpi">
            <span class="kpi__label">{{ __('admin.kpi_hotels_active') }}</span>
            <span class="kpi__value"><strong>{{ $kpis['hotels_active'] }}</strong></span>
        </div>
        <div class="kpi">
            <span class="kpi__label">{{ __('admin.kpi_hotels_demo') }}</span>
            <span class="kpi__value">{{ $kpis['hotels_demo'] }}</span>
        </div>
        <div class="kpi">
            <span class="kpi__label">{{ __('admin.kpi_demos_expiring') }}</span>
            <span class="kpi__value">{{ $kpis['demos_expiring'] }}</span>
            <span class="kpi__hint">Próximos 7 días</span>
        </div>
        <div class="kpi">
            <span class="kpi__label">{{ __('admin.kpi_mrr') }}</span>
            <span class="kpi__value">{{ number_format($kpis['mrr'], 0, ',', '.') }}€</span>
        </div>
    </div>

    {{-- Acciones rápidas --}}
    <div class="panel">
        <div class="panel__head">
            <h2>{{ __('admin.quick_actions') }}</h2>
        </div>
        <div class="quick-actions">
            <a href="{{ route('admin.hotels.create') }}" class="quick-action">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                {{ __('admin.quick_add_hotel') }}
            </a>
            <a href="{{ route('admin.hotels.index') }}" class="quick-action">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 21V8l9-5 9 5v13"/><path d="M9 21V12h6v9"/>
                </svg>
                {{ __('admin.quick_view_hotels') }}
            </a>
            <a href="#" class="quick-action" aria-disabled="true" style="opacity:0.5;cursor:not-allowed">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                </svg>
                {{ __('admin.quick_audit') }}
            </a>
        </div>
    </div>

    {{-- Audit reciente --}}
    <div class="panel">
        <div class="panel__head">
            <h2>{{ __('admin.recent_actions') }}</h2>
        </div>
        @if($recent->count() === 0)
            <p class="audit-empty">{{ __('admin.recent_actions_empty') }}</p>
        @else
            <ul class="audit-list">
                @foreach($recent as $entry)
                    <li>
                        <span class="audit-action">{{ $entry->accion }}</span>
                        <span class="audit-meta">
                            {{ $entry->user_type }}{{ $entry->ip ? ' · '.$entry->ip : '' }}
                        </span>
                        <span class="audit-date">{{ $entry->created_at?->diffForHumans() }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

@endsection
