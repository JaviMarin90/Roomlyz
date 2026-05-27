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
        'offerCount' => 2,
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
                    <a href="{{ $demoHotel['url'] }}" target="_blank" rel="noopener" style="display:block;position:relative">
                        <img src="{{ $demoHotel['image'] }}"
                             alt="{{ $demoHotel['name'] }}" width="600" height="800"
                             loading="eager" fetchpriority="high">
                        <span class="hero__media-tag">
                            {{ __('marketing.hero_demo_label') }} <strong>→ {{ parse_url($demoHotel['url'], PHP_URL_HOST) ?: $demoHotel['url'] }}</strong>
                        </span>
                    </a>
                </figure>
            </div>

            <div class="trust-strip">
                <div class="trust-strip__item">
                    <span class="trust-strip__num">{{ $hotelCount }}</span>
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

    {{-- ============ BANNER WhatsApp multidioma ============ --}}
    @if($whatsapp)
        <section class="wa-banner">
            <div class="container">
                <div class="wa-banner__inner">
                    <div class="wa-banner__icon" aria-hidden="true">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413"/>
                        </svg>
                    </div>
                    <div class="wa-banner__text">
                        <h3>{{ __('marketing.whatsapp_banner_title') }}</h3>
                        <p>{{ __('marketing.whatsapp_banner_text') }}</p>
                    </div>
                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" class="wa-banner__cta">
                        {{ __('marketing.whatsapp_banner_cta') }} →
                    </a>
                </div>
            </div>
        </section>
    @endif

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
                <div class="cost__display" data-badge="{{ __('marketing.audience_amount_badge') }}">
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

    {{-- ============ PATHS (dos caminos según plan, MOFU) — CARD ENTERA CLICABLE ============ --}}
    <section class="paths">
        <div class="container">
            <div class="paths__head">
                <span class="eyebrow">{{ __('marketing.paths_eyebrow') }}</span>
                <h2 class="paths__h2">{{ __('marketing.paths_h2') }}</h2>
            </div>
            <div class="paths__grid">
                <a href="{{ $demoBasicUrl }}" target="_blank" rel="noopener" class="path path--clickable">
                    <header class="path__header">
                        <span class="path__label">{{ __('marketing.paths_a_label') }}</span>
                        <span class="path__price">{{ __('marketing.paths_a_price') }} <small class="path__vat">{{ __('marketing.paths_vat_note') }}</small></span>
                    </header>
                    <h3 class="path__title">{{ __('marketing.paths_a_title') }}</h3>
                    <p class="path__text">{{ __('marketing.paths_a_text') }}</p>
                    <ul class="path__bullets">
                        <li>{{ __('marketing.paths_a_bullet_1') }}</li>
                        <li>{{ __('marketing.paths_a_bullet_2') }}</li>
                        <li>{{ __('marketing.paths_a_bullet_3') }}</li>
                    </ul>
                    <span class="path__cta-btn">{{ __('marketing.paths_a_cta') }} →</span>
                </a>
                <a href="{{ $demoPremiumUrl }}" target="_blank" rel="noopener" class="path path--clickable path--featured">
                    <header class="path__header">
                        <span class="path__label">{{ __('marketing.paths_b_label') }}</span>
                        <span class="path__price">{{ __('marketing.paths_b_price') }} <small class="path__vat">{{ __('marketing.paths_vat_note') }}</small></span>
                    </header>
                    <h3 class="path__title">{{ __('marketing.paths_b_title') }}</h3>
                    <p class="path__text">{{ __('marketing.paths_b_text') }}</p>
                    <ul class="path__bullets">
                        <li>{{ __('marketing.paths_b_bullet_1') }}</li>
                        <li>{{ __('marketing.paths_b_bullet_2') }}</li>
                        <li>{{ __('marketing.paths_b_bullet_3') }}</li>
                        <li>{{ __('marketing.paths_b_bullet_4') }}</li>
                    </ul>
                    <span class="path__cta-btn path__cta-btn--primary">{{ __('marketing.paths_b_cta') }} →</span>
                </a>
            </div>
        </div>
    </section>

    {{-- ============ CASE (Hotel demo configurable) ============ --}}
    <section class="case">
        <div class="container">
            <div class="case__grid">
                <figure class="case__media">
                    <a href="{{ $demoHotel['url'] }}" target="_blank" rel="noopener">
                        <img src="{{ $demoHotel['image'] }}"
                             alt="{{ $demoHotel['name'] }}" loading="lazy" width="600" height="800">
                    </a>
                </figure>
                <div>
                    <span class="eyebrow">{{ __('marketing.case_eyebrow') }}</span>
                    <h2 class="case__h2">{{ $demoHotel['name'] }}</h2>

                    <div class="case__stats">
                        <div class="case__stat">
                            <span class="case__stat-value">{{ $demoHotel['rating'] }}<span class="star"> ★</span></span>
                            <span class="case__stat-label">{{ __('marketing.case_stat_rating') }}</span>
                        </div>
                        <div class="case__stat">
                            <span class="case__stat-value">{{ $demoHotel['rooms'] }}</span>
                            <span class="case__stat-label">{{ __('marketing.case_stat_rooms') }}</span>
                        </div>
                        <div class="case__stat">
                            <span class="case__stat-value">{{ $demoHotel['reviews'] }}</span>
                            <span class="case__stat-label">{{ __('marketing.case_stat_reviews') }}</span>
                        </div>
                    </div>

                    <p class="case__intro">{{ __('marketing.case_intro') }}</p>

                    <blockquote class="case__quote">{{ __('marketing.case_quote') }}</blockquote>
                    <div class="case__attribution">{{ __('marketing.case_attribution') }}</div>

                    <div class="case__urls">
                        <a href="{{ $demoHotel['url'] }}" target="_blank" rel="noopener" class="case__url">
                            <strong>{{ __('marketing.case_url_live_label') }}</strong>
                            <span class="case__url-link">{{ parse_url($demoHotel['url'], PHP_URL_HOST) ?: $demoHotel['url'] }} →</span>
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
                <p class="pricing__taxnote">{{ __('marketing.pricing_tax_note') }}</p>

                <div class="pricing__toggle" role="tablist" aria-label="{{ __('marketing.pricing_toggle_aria') }}" data-pricing-toggle>
                    <button type="button" class="pricing__toggle-btn is-active" data-pricing-mode="monthly" role="tab" aria-selected="true">
                        {{ __('marketing.pricing_toggle_monthly') }}
                    </button>
                    <button type="button" class="pricing__toggle-btn" data-pricing-mode="yearly" role="tab" aria-selected="false">
                        {{ __('marketing.pricing_toggle_yearly') }}
                        <span class="pricing__toggle-badge">{{ __('marketing.pricing_toggle_save_badge') }}</span>
                    </button>
                </div>
            </div>
            <div class="pricing__grid">
                @foreach($plans as $key => $plan)
                    @php
                        $pp = $planPricing[$key] ?? null;
                        $monthly = $pp['monthly'] ?? $plan['price'];
                        $monthlyEq = $pp['monthly_equivalent'] ?? null;
                        $yearly = $pp['yearly'] ?? ($monthly * 10);
                        $savings = $pp['savings'] ?? null;
                        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, ',', '.'), '0'), ',');
                    @endphp
                    <article class="plan {{ $key === 'premium' ? 'plan--featured' : '' }}"
                             @if($key === 'premium') data-tag="{{ __('marketing.pricing_recommended') }}" @endif>
                        <div class="plan__top">
                            <span class="plan__name">{{ $plan['name'] }}</span>
                            <p class="plan__subtitle">{{ __('marketing.plan_subtitle_'.$key) }}</p>

                            <div class="plan__price" data-pricing-mode="monthly">
                                <strong>{{ $fmt($monthly) }}€</strong>
                                <span>{{ __('marketing.pricing_per_month') }}</span>
                                <small class="plan__vat">{{ __('marketing.pricing_vat_note') }}</small>
                            </div>
                            <div class="plan__price" data-pricing-mode="yearly" hidden>
                                <strong>{{ $fmt($monthlyEq ?? $monthly) }}€</strong>
                                <span>{{ __('marketing.pricing_per_month_billed_yearly') }}</span>
                                <small class="plan__vat">{{ __('marketing.pricing_yearly_breakdown', ['yearly' => $fmt($yearly), 'savings' => $fmt($savings)]) }}</small>
                            </div>

                            <ul class="plan__features">
                                @foreach($plan['features'] as $feature)
                                    <li>{{ __('marketing.plan_feature_'.$feature) }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <a href="{{ \App\Support\LocalizedUrl::to('contact', $currentLocale) }}"
                           class="btn {{ $key === 'premium' ? 'btn--primary' : 'btn--secondary' }} plan__cta">
                            {{ __('marketing.pricing_choose') }}
                        </a>
                    </article>
                @endforeach
            </div>

            <script @nonce>
            (function () {
                var toggle = document.querySelector('[data-pricing-toggle]');
                if (!toggle) return;
                toggle.addEventListener('click', function (e) {
                    var btn = e.target.closest('[data-pricing-mode]');
                    if (!btn) return;
                    var mode = btn.getAttribute('data-pricing-mode');
                    toggle.querySelectorAll('.pricing__toggle-btn').forEach(function (b) {
                        var active = b === btn;
                        b.classList.toggle('is-active', active);
                        b.setAttribute('aria-selected', active ? 'true' : 'false');
                    });
                    document.querySelectorAll('.plan__price[data-pricing-mode]').forEach(function (el) {
                        el.hidden = el.getAttribute('data-pricing-mode') !== mode;
                    });
                });
            })();
            </script>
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
    @include('marketing.partials.cta-contact', ['variant' => 'dark'])

@endsection
