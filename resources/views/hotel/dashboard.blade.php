@extends('hotel.layouts.app', [
    'title' => __('panel.dash_page_title'),
    'currentRoute' => 'dashboard',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ __('panel.dash_welcome') }}</span>
            <h1>{{ __('panel.dash_hello', ['name' => $user->nombre]) }}</h1>
            <p class="topbar__sub">{{ __('panel.dash_intro', ['hotel' => $hotel->nombre]) }}</p>
        </div>
        @if($publishDomain)
            <a href="https://{{ $publishDomain }}" target="_blank" rel="noopener" class="btn btn--secondary">
                {{ __('panel.dash_view_my_site') }} →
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
                        {{ __('panel.dash_trial_ends_today') }}
                    @elseif($daysLeft === 1)
                        {{ __('panel.dash_trial_one_day') }}
                    @else
                        {{ __('panel.dash_trial_days_left', ['days' => $daysLeft]) }}
                    @endif
                </strong>
                <span>{{ __('panel.dash_trial_text') }}</span>
            </div>
            <a href="{{ route('hotel.billing.index') }}" class="trial-banner__cta">{{ __('panel.dash_activate_subscription') }} →</a>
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
            <span class="kpi-card__label">{{ __('panel.dash_kpi_visits') }}</span>
            <span class="kpi-card__value">{{ number_format($totals['pageviews'], 0, ',', '.') }}</span>
            <span class="kpi-card__delta {{ $deltaClass($varPageviews) }}">
                {{ $deltaArrow($varPageviews) }} {{ $varPageviews['percent'] }}% {{ __('panel.dash_vs_previous_30') }}
            </span>
        </div>
        <div class="kpi-card">
            <span class="kpi-card__label">{{ __('panel.dash_kpi_unique_visitors') }}</span>
            <span class="kpi-card__value">{{ number_format($totals['uniques'], 0, ',', '.') }}</span>
            <span class="kpi-card__delta {{ $deltaClass($varUniques) }}">
                {{ $deltaArrow($varUniques) }} {{ $varUniques['percent'] }}%
            </span>
        </div>
        <div class="kpi-card">
            <span class="kpi-card__label">{{ __('panel.dash_kpi_booking_clicks') }}</span>
            <span class="kpi-card__value">{{ number_format($totals['booking_clicks'], 0, ',', '.') }}</span>
            <span class="kpi-card__delta {{ $deltaClass($varBooking) }}">
                {{ $deltaArrow($varBooking) }} {{ $varBooking['percent'] }}%
            </span>
        </div>
        <div class="kpi-card">
            <span class="kpi-card__label">{{ __('panel.dash_kpi_conversion') }}</span>
            <span class="kpi-card__value">{{ $conversion }}%</span>
            <span class="kpi-card__delta">{{ __('panel.dash_conversion_hint') }}</span>
        </div>
    </div>

    <div class="dash-cols">
        {{-- Estado del hotel --}}
        <div class="panel">
            <div class="panel__head">
                <h2>{{ __('panel.dash_your_hotel') }}</h2>
                <span class="badge badge--{{ $hotel->estado }}">{{ __('admin.hotel_status_'.$hotel->estado) }}</span>
            </div>
            <ul class="dash-list">
                <li>
                    <span class="dash-list__label">{{ __('panel.dash_plan_label') }}</span>
                    <span>
                        @if($hotel->plan_activo === 'none')
                            @if($hotel->inTrial())
                                {{ __('panel.dash_plan_trial', ['days' => $hotel->trialDaysLeft()]) }}
                            @else
                                {{ __('panel.dash_plan_none') }}
                            @endif
                        @else
                            {{ (int) config('roomlyz.plans.premium.price', 29) }}€/{{ __('panel.dash_per_month') }}
                        @endif
                    </span>
                </li>
                <li>
                    <span class="dash-list__label">{{ __('panel.dash_domain_label') }}</span>
                    <span>{{ $publishDomain ?: __('panel.dash_domain_unassigned') }}</span>
                </li>
                @if($subscription && $subscription->current_period_end)
                    <li>
                        <span class="dash-list__label">{{ __('panel.dash_next_renewal') }}</span>
                        <span>{{ $subscription->current_period_end->format('d/m/Y') }}</span>
                    </li>
                @endif
            </ul>
        </div>

        {{-- Top países --}}
        <div class="panel">
            <div class="panel__head">
                <h2>{{ __('panel.dash_countries_title') }}</h2>
                <a href="{{ route('hotel.analytics.index') }}">{{ __('panel.dash_see_all') }} →</a>
            </div>
            @if(count($topCountries) === 0)
                <p class="field__hint">{{ __('panel.dash_no_data_yet') }}</p>
            @else
                <ul class="dash-list">
                    @foreach($topCountries as $c)
                        <li>
                            <span class="dash-list__label">{{ $c->country ?: __('panel.dash_country_unknown') }}</span>
                            <span><strong>{{ number_format($c->views, 0, ',', '.') }}</strong> {{ __('panel.dash_kpi_visits_lower') }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    {{-- Accesos rápidos --}}
    <div class="panel" style="margin-top:1.5rem">
        <div class="panel__head">
            <h2>{{ __('panel.dash_quick_links') }}</h2>
        </div>
        <div class="hub-grid">
            <a href="{{ route('hotel.mi-web') }}" class="hub-card">
                <div class="hub-card__icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg></div>
                <h3>{{ __('panel.dash_link_edit_web') }}</h3>
                <p>{{ __('panel.dash_link_edit_web_desc') }}</p>
            </a>
            <a href="{{ route('hotel.analytics.index') }}" class="hub-card">
                <div class="hub-card__icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-5"/></svg></div>
                <h3>{{ __('panel.dash_link_detailed_stats') }}</h3>
                <p>{{ __('panel.dash_link_detailed_stats_desc') }}</p>
            </a>
            <a href="{{ route('hotel.billing.index') }}" class="hub-card">
                <div class="hub-card__icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg></div>
                <h3>{{ __('panel.dash_link_subscription') }}</h3>
                <p>{{ __('panel.dash_link_subscription_desc') }}</p>
            </a>
            <a href="{{ route('hotel.tickets.index') }}" class="hub-card">
                <div class="hub-card__icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
                <h3>{{ __('panel.dash_link_support') }}</h3>
                <p>{{ __('panel.dash_link_support_desc') }}</p>
            </a>
        </div>
    </div>
@endsection
