@extends('marketing.layouts.app', [
    'title' => __('marketing.nav_contact').' · Roomlyz',
    'description' => __('marketing.final_sub'),
])
@section('content')
    <section class="hero">
        <div class="container">
            <span class="eyebrow">{{ __('marketing.nav_contact') }}</span>
            <h1>{{ __('marketing.final_h2') }}</h1>
            <p class="sub">{{ __('marketing.final_sub') }}</p>
            <div class="actions">
                <a href="mailto:{{ config('roomlyz.superadmin_email') }}?subject=Roomlyz · Demo gratis"
                   class="btn btn-primary">
                    {{ __('marketing.final_cta') }}
                </a>
            </div>
            <p style="margin-top:2rem;font-size:0.92rem;color:var(--color-mute)">
                {{ config('roomlyz.superadmin_email') }}
            </p>
        </div>
    </section>
@endsection
