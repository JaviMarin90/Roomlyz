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
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
<script type="application/ld+json" @nonce>
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => collect(range(1, 7))->map(fn ($i) => [
        '@type' => 'Question',
        'name' => __('marketing.faq_'.$i.'_q'),
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => __('marketing.faq_'.$i.'_a'),
        ],
    ])->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')

    {{-- ============ HERO (TOFU) ============ --}}
    <section class="hero">
        <div class="container">
            <div class="hero__grid">
                <div class="hero__copy">
                    <span class="eyebrow">{{ __('marketing.hero_eyebrow') }}</span>
                    <h1 class="hero__h1">{{ __('marketing.hero_h1') }}</h1>
                    <p class="hero__sub">{{ __('marketing.hero_sub') }}</p>
                    <div class="hero__actions">
                        <a href="{{ \App\Support\LocalizedUrl::to('pricing', $currentLocale) }}" class="btn btn--primary">
                            {{ __('marketing.hero_cta_primary') }}
                        </a>
                        <a href="{{ \App\Support\LocalizedUrl::to('contact', $currentLocale) }}" class="btn btn--link">
                            {{ __('marketing.hero_cta_secondary') }}
                        </a>
                    </div>
                </div>
                <figure class="hero__media">
                    <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=1200&q=85&auto=format"
                         alt="{{ __('marketing.hero_image_alt') }}" width="600" height="800"
                         loading="eager" fetchpriority="high">
                    <span class="hero__media-tag">
                        Demo en vivo <strong>→ standard.acquazzurraholidays.com</strong>
                    </span>
                </figure>
            </div>

            <div class="trust-strip">
                <div class="trust-strip__item">
                    <span class="trust-strip__num">{{ __('marketing.trust_value_1') }}</span>
                    <span class="trust-strip__label">{{ __('marketing.trust_label_1') }}</span>
                </div>
                <div class="trust-strip__item">
                    <span class="trust-strip__num">{{ __('marketing.trust_value_2') }}</span>
                    <span class="trust-strip__label">{{ __('marketing.trust_label_2') }}</span>
                </div>
                <div class="trust-strip__item">
                    <span class="trust-strip__num">{{ __('marketing.trust_value_3') }}</span>
                    <span class="trust-strip__label">{{ __('marketing.trust_label_3') }}</span>
                </div>
                <div class="trust-strip__item">
                    <span class="trust-strip__num">{{ __('marketing.trust_value_4') }}</span>
                    <span class="trust-strip__label">{{ __('marketing.trust_label_4') }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ AUDIENCE (visitas perdidas, MOFU) ============ --}}
    <section class="cost">
        <div class="container">
            <div class="cost__grid">
                <div class="cost__text">
                    <span class="eyebrow">{{ __('marketing.audience_eyebrow') }}</span>
                    <h2 class="cost__h2">{{ __('marketing.audience_h2') }}</h2>
                    <div class="cost__breakdown">
                        <div class="cost__line">
                            <strong>{{ __('marketing.audience_line_1_label') }}</strong>
                            <span class="cost__total">{{ __('marketing.audience_line_1_value') }}</span>
                        </div>
                        <div class="cost__line">
                            <strong>{{ __('marketing.audience_line_2_label') }}</strong>
                            <span>{{ __('marketing.audience_line_2_value') }}</span>
                        </div>
                        <div class="cost__line">
                            <strong>{{ __('marketing.audience_line_3_label') }}</strong>
                            <span>{{ __('marketing.audience_line_3_value') }}</span>
                        </div>
                    </div>
                </div>
                <div class="cost__display" data-badge="Dato del sector">
                    <div class="cost__amount">{{ __('marketing.audience_amount') }}</div>
                    <div class="cost__amount-bar" aria-hidden="true"></div>
                    <span class="cost__amount-label">{{ __('marketing.audience_amount_label') }}</span>
                    <span class="cost__amount-note">{{ __('marketing.audience_amount_note') }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ HOW (3 pasos, MOFU) ============ --}}
    <section class="how">
        <div class="container">
            <div class="how__head">
                <span class="eyebrow">{{ __('marketing.how_eyebrow') }}</span>
                <h2 class="how__h2">{{ __('marketing.how_h2') }}</h2>
            </div>
            <div class="how__steps">
                <article class="how__step">
                    <span class="how__step-n">01</span>
                    <span class="how__step-tag">{{ __('marketing.how_step_1_n') }}</span>
                    <h3 class="how__step-title">{{ __('marketing.how_step_1_title') }}</h3>
                    <p class="how__step-text">{{ __('marketing.how_step_1_text') }}</p>
                </article>
                <article class="how__step">
                    <span class="how__step-n">02</span>
                    <span class="how__step-tag">{{ __('marketing.how_step_2_n') }}</span>
                    <h3 class="how__step-title">{{ __('marketing.how_step_2_title') }}</h3>
                    <p class="how__step-text">{{ __('marketing.how_step_2_text') }}</p>
                </article>
                <article class="how__step">
                    <span class="how__step-n">03</span>
                    <span class="how__step-tag">{{ __('marketing.how_step_3_n') }}</span>
                    <h3 class="how__step-title">{{ __('marketing.how_step_3_title') }}</h3>
                    <p class="how__step-text">{{ __('marketing.how_step_3_text') }}</p>
                </article>
            </div>
        </div>
    </section>

    {{-- ============ PATHS (dos caminos según plan, MOFU) ============ --}}
    <section class="paths">
        <div class="container">
            <div class="paths__head">
                <span class="eyebrow">{{ __('marketing.paths_eyebrow') }}</span>
                <h2 class="paths__h2">{{ __('marketing.paths_h2') }}</h2>
            </div>
            <div class="paths__grid">
                <article class="path">
                    <header class="path__header">
                        <span class="path__label">{{ __('marketing.paths_a_label') }}</span>
                        <span class="path__price">{{ __('marketing.paths_a_price') }}</span>
                    </header>
                    <h3 class="path__title">{{ __('marketing.paths_a_title') }}</h3>
                    <p class="path__text">{{ __('marketing.paths_a_text') }}</p>
                    <ul class="path__bullets">
                        <li>{{ __('marketing.paths_a_bullet_1') }}</li>
                        <li>{{ __('marketing.paths_a_bullet_2') }}</li>
                        <li>{{ __('marketing.paths_a_bullet_3') }}</li>
                    </ul>
                    <a href="#pricing" class="btn btn--link">{{ __('marketing.paths_a_cta') }}</a>
                </article>
                <article class="path path--featured">
                    <header class="path__header">
                        <span class="path__label">{{ __('marketing.paths_b_label') }}</span>
                        <span class="path__price">{{ __('marketing.paths_b_price') }}</span>
                    </header>
                    <h3 class="path__title">{{ __('marketing.paths_b_title') }}</h3>
                    <p class="path__text">{{ __('marketing.paths_b_text') }}</p>
                    <ul class="path__bullets">
                        <li>{{ __('marketing.paths_b_bullet_1') }}</li>
                        <li>{{ __('marketing.paths_b_bullet_2') }}</li>
                        <li>{{ __('marketing.paths_b_bullet_3') }}</li>
                    </ul>
                    <a href="#pricing" class="btn btn--link">{{ __('marketing.paths_b_cta') }}</a>
                </article>
            </div>
        </div>
    </section>

    {{-- ============ CASE (Acquazzurra, MOFU) ============ --}}
    <section class="case">
        <div class="container">
            <div class="case__grid">
                <figure class="case__media">
                    <img src="https://images.unsplash.com/photo-1602002418082-a4443e081dd1?w=1200&q=85&auto=format"
                         alt="Acquazzurra Guest House, Tortolì" loading="lazy" width="600" height="800">
                </figure>
                <div>
                    <span class="eyebrow">{{ __('marketing.case_eyebrow') }}</span>
                    <h2 class="case__h2">{{ __('marketing.case_h2') }}</h2>

                    <div class="case__stats">
                        <div class="case__stat">
                            <span class="case__stat-value">8.8<span class="star"> ★</span></span>
                            <span class="case__stat-label">Valoración Booking</span>
                        </div>
                        <div class="case__stat">
                            <span class="case__stat-value">5</span>
                            <span class="case__stat-label">Habitaciones</span>
                        </div>
                        <div class="case__stat">
                            <span class="case__stat-value">93</span>
                            <span class="case__stat-label">Reseñas verificadas</span>
                        </div>
                    </div>

                    <p class="case__intro">{{ __('marketing.case_intro') }}</p>

                    <blockquote class="case__quote">{{ __('marketing.case_quote') }}</blockquote>
                    <div class="case__attribution">{{ __('marketing.case_attribution') }}</div>

                    <div class="case__urls">
                        <a href="https://basic.acquazzurraholidays.com" target="_blank" rel="noopener" class="case__url">
                            <strong>{{ __('marketing.case_url_basic_label') }}</strong>
                            <span class="case__url-link">{{ __('marketing.case_url_basic_domain') }} →</span>
                        </a>
                        <a href="https://standard.acquazzurraholidays.com" target="_blank" rel="noopener" class="case__url">
                            <strong>{{ __('marketing.case_url_standard_label') }}</strong>
                            <span class="case__url-link">{{ __('marketing.case_url_standard_domain') }} →</span>
                        </a>
                        <a href="https://premium.acquazzurraholidays.com" target="_blank" rel="noopener" class="case__url">
                            <strong>{{ __('marketing.case_url_premium_label') }}</strong>
                            <span class="case__url-link">{{ __('marketing.case_url_premium_domain') }} →</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ PRICING (MOFU → BOFU) ============ --}}
    <section class="pricing" id="pricing">
        <div class="container">
            <div class="pricing__head">
                <span class="eyebrow">{{ __('marketing.pricing_eyebrow') }}</span>
                <h2 class="pricing__h2">{{ __('marketing.pricing_h2') }}</h2>
                <p class="pricing__sub">{{ __('marketing.pricing_sub') }}</p>
            </div>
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

    {{-- ============ FAQ (BOFU — objeciones) ============ --}}
    <section class="faq">
        <div class="container">
            <div class="faq__head">
                <span class="eyebrow">{{ __('marketing.faq_eyebrow') }}</span>
                <h2 class="faq__h2">{{ __('marketing.faq_h2') }}</h2>
            </div>
            <div class="faq__list">
                @for($i = 1; $i <= 7; $i++)
                    <details class="faq__item">
                        <summary>
                            <span>{{ __('marketing.faq_'.$i.'_q') }}</span>
                            <span class="faq__icon" aria-hidden="true"></span>
                        </summary>
                        <div class="faq__answer">{{ __('marketing.faq_'.$i.'_a') }}</div>
                    </details>
                @endfor
            </div>
        </div>
    </section>

    {{-- ============ FINAL CTA (BOFU — cierre) ============ --}}
    <section class="final">
        <div class="container">
            <div class="final__grid">
                <div>
                    <span class="eyebrow">{{ __('marketing.final_eyebrow') }}</span>
                    <h2 class="final__h2">{{ __('marketing.final_h2') }}</h2>
                    <p class="final__sub">{{ __('marketing.final_sub') }}</p>
                </div>
                <a href="mailto:{{ __('marketing.final_email') }}?subject=Roomlyz · Demo gratuita"
                   class="final__email">
                    {{ __('marketing.final_email') }}
                </a>
            </div>
        </div>
    </section>

@endsection
