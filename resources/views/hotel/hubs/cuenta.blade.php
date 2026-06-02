@extends('hotel.layouts.app', [
    'title' => __('panel.cuenta_title'),
    'currentRoute' => 'cuenta',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ $user->nombre }}</span>
            <h1>{{ __('panel.cuenta_heading') }}</h1>
            <p class="topbar__sub">{{ __('panel.cuenta_subtitle') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <div class="hub-grid">
        <a href="{{ route('hotel.profile.edit') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>
                </svg>
            </div>
            <h3>{{ __('panel.cuenta_profile_title') }}</h3>
            <p>{{ __('panel.cuenta_profile_desc') }}</p>
            <span class="hub-card__meta">{{ $user->email }}</span>
        </a>

        <a href="{{ route('hotel.password.edit') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </div>
            <h3>{{ __('panel.cuenta_password_title') }}</h3>
            <p>{{ __('panel.cuenta_password_desc') }}</p>
        </a>

        <a href="{{ route('hotel.2fa.show') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
            </div>
            <h3>{{ __('panel.cuenta_2fa_title') }}</h3>
            <p>{{ __('panel.cuenta_2fa_desc') }}</p>
            <span class="hub-card__meta">
                @if($user->two_factor_enabled)
                    <span style="color:#0a8754;font-weight:700">{{ __('panel.cuenta_2fa_enabled') }}</span>
                @else
                    {{ __('panel.cuenta_2fa_disabled') }}
                @endif
            </span>
        </a>

        <a href="{{ route('hotel.notifications.index') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10 21a2 2 0 0 0 4 0"/>
                </svg>
            </div>
            <h3>{{ __('panel.cuenta_notifications_title') }}</h3>
            <p>{{ __('panel.cuenta_notifications_desc') }}</p>
            <span class="hub-card__meta">
                @if($unread > 0)
                    <span style="color:#0071c2;font-weight:700">{{ __('panel.cuenta_notifications_unread', ['count' => $unread]) }}</span>
                @else
                    {{ __('panel.cuenta_notifications_uptodate') }}
                @endif
            </span>
        </a>

        <a href="{{ route('hotel.gdpr.show') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                </svg>
            </div>
            <h3>{{ __('panel.cuenta_gdpr_title') }}</h3>
            <p>{{ __('panel.cuenta_gdpr_desc') }}</p>
        </a>
    </div>
@endsection
