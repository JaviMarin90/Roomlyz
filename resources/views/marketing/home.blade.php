@extends('marketing.layouts.app', [
    'title' => __('marketing.home_title'),
    'description' => __('marketing.home_description'),
])

@push('schema')
<script type="application/ld+json" @nonce>
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'SoftwareApplication',
    'name' => 'Roomlyz',
    'applicationCategory' => 'BusinessApplication',
    'operatingSystem' => 'Web',
    'offers' => [
        '@type' => 'AggregateOffer',
        'lowPrice' => config('roomlyz.plans.basic.price'),
        'highPrice' => config('roomlyz.plans.premium.price'),
        'priceCurrency' => 'EUR',
        'offerCount' => 3,
    ],
    'aggregateRating' => [
        '@type' => 'AggregateRating',
        'ratingValue' => '4.8',
        'reviewCount' => '23',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')

    {{-- HERO ------------------------------------------------ --}}
    <section class="hero">
        <div class="container">
            <span class="eyebrow">{{ __('marketing.home_eyebrow') }}</span>
            <h1>{!! __('marketing.home_h1') !!}</h1>
            <p class="sub">{{ __('marketing.home_sub') }}</p>
            <div class="actions">
                <a href="{{ \App\Support\LocalizedUrl::to('pricing', $currentLocale) }}" class="btn btn-primary">
                    {{ __('marketing.home_cta_primary') }}
                </a>
                <a href="https://basic.acquazzurraholidays.com" target="_blank" rel="noopener" class="btn btn-ghost">
                    {{ __('marketing.home_cta_secondary') }}
                </a>
            </div>
            <div class="trust">
                <span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
                    {{ __('marketing.trust_1') }}
                </span>
                <span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
                    {{ __('marketing.trust_2') }}
                </span>
                <span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
                    {{ __('marketing.trust_3') }}
                </span>
            </div>
        </div>
    </section>

    {{-- WHY (4 ventajas) ------------------------------------ --}}
    <section class="section">
        <div class="container">
            <div class="section__head">
                <span class="eyebrow">{{ __('marketing.why_eyebrow') }}</span>
                <h2>{{ __('marketing.why_h2') }}</h2>
                <p>{{ __('marketing.why_sub') }}</p>
            </div>
            <div class="why-grid">
                <article class="why-card">
                    <div class="icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-5"/>
                        </svg>
                    </div>
                    <h3>{{ __('marketing.why_1_title') }}</h3>
                    <p>{{ __('marketing.why_1_text') }}</p>
                </article>
                <article class="why-card">
                    <div class="icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                        </svg>
                    </div>
                    <h3>{{ __('marketing.why_2_title') }}</h3>
                    <p>{{ __('marketing.why_2_text') }}</p>
                </article>
                <article class="why-card">
                    <div class="icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>
                        </svg>
                    </div>
                    <h3>{{ __('marketing.why_3_title') }}</h3>
                    <p>{{ __('marketing.why_3_text') }}</p>
                </article>
                <article class="why-card">
                    <div class="icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 2l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7z"/>
                        </svg>
                    </div>
                    <h3>{{ __('marketing.why_4_title') }}</h3>
                    <p>{{ __('marketing.why_4_text') }}</p>
                </article>
            </div>
        </div>
    </section>

    {{-- PRICING --------------------------------------------- --}}
    <section id="pricing" class="section section--surface">
        <div class="container">
            <div class="section__head">
                <span class="eyebrow">{{ __('marketing.pricing_eyebrow') }}</span>
                <h2>{{ __('marketing.pricing_h2') }}</h2>
                <p>{{ __('marketing.pricing_sub') }}</p>
            </div>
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

    {{-- CASO ACQUAZZURRA ------------------------------------ --}}
    <section class="section">
        <div class="container">
            <div class="case">
                <div class="case__media">
                    <img src="https://images.unsplash.com/photo-1602002418082-a4443e081dd1?w=1200&q=85&auto=format"
                         alt="Acquazzurra Guest House, Tortolì, Sardegna" loading="lazy">
                </div>
                <div class="case__text">
                    <span class="eyebrow">{{ __('marketing.case_eyebrow') }}</span>
                    <h2>{{ __('marketing.case_h2') }}</h2>
                    <p>{{ __('marketing.case_p1') }}</p>
                    <p>{{ __('marketing.case_p2') }}</p>
                    <div class="case__urls">
                        <a href="https://basic.acquazzurraholidays.com" target="_blank" rel="noopener">→ basic.acquazzurraholidays.com</a>
                        <a href="https://standard.acquazzurraholidays.com" target="_blank" rel="noopener">→ standard.acquazzurraholidays.com</a>
                        <a href="https://premium.acquazzurraholidays.com" target="_blank" rel="noopener">→ premium.acquazzurraholidays.com</a>
                    </div>
                    <a href="https://standard.acquazzurraholidays.com" target="_blank" rel="noopener" class="btn btn-primary">
                        {{ __('marketing.case_cta') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ -------------------------------------------------- --}}
    <section class="section section--surface">
        <div class="container">
            <div class="section__head">
                <span class="eyebrow">{{ __('marketing.faq_eyebrow') }}</span>
                <h2>{{ __('marketing.faq_h2') }}</h2>
            </div>
            <div class="faq">
                @for($i = 1; $i <= 6; $i++)
                    <details>
                        <summary>{{ __('marketing.faq_'.$i.'_q') }}</summary>
                        <p>{{ __('marketing.faq_'.$i.'_a') }}</p>
                    </details>
                @endfor
            </div>
        </div>
    </section>

    {{-- FINAL CTA ------------------------------------------- --}}
    <section class="final-cta">
        <div class="container">
            <h2>{{ __('marketing.final_h2') }}</h2>
            <p>{{ __('marketing.final_sub') }}</p>
            <a href="{{ \App\Support\LocalizedUrl::to('contact', $currentLocale) }}" class="btn btn-accent">
                {{ __('marketing.final_cta') }}
            </a>
        </div>
    </section>

@endsection
