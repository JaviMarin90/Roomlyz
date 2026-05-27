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
            <div class="pricing__bar">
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
        </div>
    </section>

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

    @include('marketing.partials.cta-contact', ['variant' => 'dark'])

@endsection
