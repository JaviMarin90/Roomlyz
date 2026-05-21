@extends('marketing.layouts.app', [
    'title' => __('marketing.pricing_h2').' · Roomlyz',
    'description' => __('marketing.default_description'),
])

@section('content')

    <section class="hero" style="padding-block: clamp(3rem,7vh,5rem)">
        <div class="container">
            <span class="eyebrow">{{ __('marketing.pricing_eyebrow') }}</span>
            <h1>{{ __('marketing.pricing_h2') }}</h1>
            <p class="sub">{{ __('marketing.pricing_sub') }}</p>
        </div>
    </section>

    <section class="section" style="padding-top:0">
        <div class="container">
            <div class="pricing-grid">
                @foreach($plans as $key => $plan)
                    <div class="price-card {{ $key === 'standard' ? 'is-featured' : '' }}"
                         @if($key === 'standard') data-tag="{{ __('marketing.pricing_recommended') }}" @endif>
                        <h3>{{ $plan['name'] }}</h3>
                        <div class="amount">
                            <strong>{{ $plan['price'] }}€</strong>
                            <span>/{{ __('marketing.pricing_per_month') }}</span>
                        </div>
                        <ul>
                            @foreach($plan['features'] as $feature)
                                <li>{{ __('marketing.plan_feature_'.$feature) }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ \App\Support\LocalizedUrl::to('contact', $currentLocale) }}"
                           class="btn {{ $key === 'standard' ? 'btn-accent' : 'btn-primary' }}">
                            {{ __('marketing.pricing_choose') }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection
