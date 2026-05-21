@extends('marketing.layouts.app', [
    'title' => __('marketing.pricing_h2').' · Roomlyz',
    'description' => __('marketing.default_description'),
])

@section('content')

    <section class="page-hero">
        <div class="container">
            <span class="eyebrow">{{ __('marketing.pricing_eyebrow') }}</span>
            <h1 class="page-hero__h1">{{ __('marketing.pricing_h2') }}</h1>
            <p class="page-hero__sub">{{ __('marketing.pricing_sub') }}</p>
        </div>
    </section>

    <section class="pricing">
        <div class="container">
            <div class="pricing__grid">
                @foreach($plans as $key => $plan)
                    <article class="plan {{ $key === 'standard' ? 'plan--featured' : '' }}"
                             @if($key === 'standard') data-tag="{{ __('marketing.pricing_recommended') }}" @endif>
                        <div class="plan__top">
                            <span class="plan__name">{{ $plan['name'] }}</span>
                            <p class="plan__subtitle">{{ __('marketing.plan_subtitle_'.$key) }}</p>
                            <div class="plan__price">
                                <strong>{{ $plan['price'] }}€</strong>
                                <span>{{ __('marketing.pricing_per_month') }}</span>
                            </div>
                            <ul class="plan__features">
                                @foreach($plan['features'] as $feature)
                                    <li>{{ __('marketing.plan_feature_'.$feature) }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <a href="{{ \App\Support\LocalizedUrl::to('contact', $currentLocale) }}"
                           class="btn {{ $key === 'standard' ? 'btn--primary' : 'btn--secondary' }} plan__cta">
                            {{ __('marketing.pricing_choose') }}
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @include('marketing.partials.cta-contact', ['variant' => 'dark'])

@endsection
