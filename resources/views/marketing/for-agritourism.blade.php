@extends('marketing.layouts.app', [
    'title' => __('marketing.nav_agritourism').' · Roomlyz',
    'description' => __('marketing.default_description'),
])
@section('content')
    <section class="hero">
        <div class="container">
            <span class="eyebrow">{{ __('marketing.nav_agritourism') }}</span>
            <h1>{{ __('marketing.home_h1') }}</h1>
            <p class="sub">{{ __('marketing.home_sub') }}</p>
        </div>
    </section>
@endsection
