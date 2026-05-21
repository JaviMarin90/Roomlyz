@extends('marketing.layouts.app', [
    'title' => __('marketing.nav_hotels').' · Roomlyz',
    'description' => __('marketing.default_description'),
])

@section('content')
    <section class="hero">
        <div class="container">
            <span class="eyebrow">{{ __('marketing.nav_hotels') }}</span>
            <h1>{{ __('marketing.home_h1') }}</h1>
            <p class="sub">{{ __('marketing.home_sub') }}</p>
            <div class="actions">
                <a href="{{ \App\Support\LocalizedUrl::to('contact', $currentLocale) }}" class="btn btn-primary">
                    {{ __('marketing.final_cta') }}
                </a>
            </div>
        </div>
    </section>
@endsection
