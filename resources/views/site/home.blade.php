@extends('site.layouts.app')

@php
    $money = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, ',', '.'), '0'), ',');
    $check = '<svg class="ic-check" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>';
    $saveBadge = str_replace(':pct', $savingsPct, $t('pricing.yearly_save'));
    // Las características de los planes son FIJAS: salen de los textos por defecto
    // (config/site-defaults.php), bien traducidos, y NO se editan desde el panel
    // (así no las pisa nada que se hubiera guardado antes en la base de datos).
    $featLocale = (array) config("site-defaults.texts.$locale", []);
    $featEs = (array) config('site-defaults.texts.es', []);
    $featDefault = fn ($key) => $featLocale[$key] ?? ($featEs[$key] ?? '');
    $basicFeats = array_values(array_filter(array_map(fn ($i) => $featDefault("pricing.basic.feat$i"), range(1, 8))));
    $premiumFeats = array_values(array_filter(array_map(fn ($i) => $featDefault("pricing.premium.feat$i"), range(1, 12))));
    $trustLogos = (array) $c('hero.trust_logos', []);
@endphp

@section('content')

{{-- Datos estructurados FAQPage (preguntas frecuentes de la home) --}}
@push('schema')
    @php
        $faqLd = [];
        foreach (range(1, 10) as $i) {
            $fq = trim((string) $t("faq.q{$i}"));
            $fa = trim(strip_tags((string) $t("faq.a{$i}")));
            if ($fq === '' || $fa === '') { continue; }
            $faqLd[] = ['@type' => 'Question', 'name' => $fq, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $fa]];
        }
    @endphp
    @if($faqLd)
        <script type="application/ld+json" @nonce>
        {!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqLd], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endif
@endpush

{{-- ═══════════ HERO ═══════════ --}}
<section class="hero">
    <div class="wrap hero__grid">
        <div class="hero__copy">
            <h1 class="hero__h1" style="font-size:{{ (int) $c('hero.title_size', 54) }}px">{{ $t('hero.h1') }}</h1>
            <p class="hero__sub" style="font-size:{{ (int) $c('hero.subtitle_size', 19) }}px">{{ $t('hero.subtitle') }}</p>
            <div class="hero__cta">
                <a href="#probar" class="btn-gold btn-lg">{{ $t('hero.btn_try') }}</a>
                <a href="#planes" class="btn-line btn-lg">{{ $t('hero.btn_plans') }}</a>
            </div>
            <ul class="hero__perks">
                @foreach(['hero.perk1','hero.perk2','hero.perk3'] as $p)
                    @if(trim((string) $t($p)) !== '')<li>{!! $check !!} {{ $t($p) }}</li>@endif
                @endforeach
            </ul>
        </div>
        <div class="hero__media">
            @if($c('hero.image'))
                <img src="{{ $c('hero.image') }}" alt="Ejemplo de web Roomlyz" loading="eager" fetchpriority="high" decoding="async">
            @else
                <div class="ph ph--wide"><span>Sube aquí una captura de una web tuya</span></div>
            @endif
        </div>
    </div>

    <div class="wrap hero__trust">
        @if(count($trustLogos))
            <div class="hero__logos">
                @foreach($trustLogos as $logo)
                    <img src="{{ $logo }}" alt="" loading="lazy">
                @endforeach
            </div>
        @endif
        <p class="hero__trusttext">{{ $t('hero.trust_text') }}</p>
    </div>
</section>

{{-- ═══════════ QUÉ RESUELVES ═══════════ --}}
<section class="sec sec--alt">
    <div class="wrap">
        <div class="sec__head">
            <h2 class="sec__title">{{ $t('solve.title') }}</h2>
            <p class="sec__sub">{{ $t('solve.subtitle') }}</p>
        </div>
        <div class="solve__grid">
            @foreach([1,2,3,4] as $i)
                <article class="solve__card">
                    <span class="solve__n">{{ $i }}</span>
                    <h3>{{ $t("solve.i{$i}.title") }}</h3>
                    <p>{{ $t("solve.i{$i}.text") }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════ CÓMO FUNCIONA ═══════════ --}}
<section class="sec" id="como-funciona">
    <div class="wrap">
        <div class="sec__head">
            <h2 class="sec__title">{{ $t('how.title') }}</h2>
            <p class="sec__sub">{{ $t('how.subtitle') }}</p>
        </div>
        <div class="how__steps">
            @foreach([1,2,3] as $i)
                <div class="how__step">
                    <span class="how__n">{{ $i }}</span>
                    <h3>{{ $t("how.step{$i}.title") }}</h3>
                    <p>{{ $t("how.step{$i}.text") }}</p>
                </div>
            @endforeach
        </div>
        <div class="how__highlight">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l2.4 7.4H22l-6 4.6 2.3 7.4-6.3-4.6L5.7 21.4 8 14 2 9.4h7.6z"/></svg>
            <span>{{ $t('how.highlight') }}</span>
        </div>
    </div>
</section>

{{-- ═══════════ SEO ═══════════ --}}
<section class="sec sec--alt seo">
    <div class="wrap seo__grid">
        <div class="seo__media">
            @if($c('seo.image'))
                <img src="{{ $c('seo.image') }}" alt="Estadísticas Roomlyz" loading="lazy">
            @else
                <div class="ph ph--wide"><span>Sube una captura de las estadísticas</span></div>
            @endif
        </div>
        <div class="seo__copy">
            <h2 class="sec__title">{{ $t('seo.title') }}</h2>
            <p class="seo__intro">{{ $t('seo.intro') }}</p>
            <ul class="seo__points">
                @foreach(['seo.point1','seo.point2','seo.point3','seo.point4'] as $pt)
                    @if(trim((string) $t($pt)) !== '')<li>{!! $check !!} {{ $t($pt) }}</li>@endif
                @endforeach
            </ul>
            <p class="seo__foot">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                {{ $t('seo.footnote') }}
            </p>
        </div>
    </div>
</section>

{{-- ═══════════ PLANES Y PRECIOS ═══════════ --}}
<section class="sec pricing is-yearly" id="planes" data-pricing>
    <div class="wrap">
        <div class="sec__head">
            <h2 class="sec__title">{{ $t('pricing.title') }}</h2>
            <p class="sec__sub">{{ $t('pricing.subtitle') }}</p>
        </div>

        <div class="pricing__toggle">
            <span class="pricing__toglabel" data-tog="monthly">{{ $t('pricing.monthly') }}</span>
            <button type="button" class="switch" id="price-switch" role="switch" aria-checked="true" aria-label="{{ $t('pricing.yearly') }}"><span class="switch__dot"></span></button>
            <span class="pricing__toglabel is-on" data-tog="yearly">{{ $t('pricing.yearly') }} <em class="pricing__save">{{ $saveBadge }}</em></span>
        </div>

        <div class="pricing__cards">
            {{-- Basic --}}
            <article class="plan">
                <h3 class="plan__name">{{ $t('pricing.basic.name') }}</h3>
                <p class="plan__tag">{{ $t('pricing.basic.tagline') }}</p>
                <div class="plan__price">
                    <span class="plan__amt price--monthly">{{ $money($planPricing['basic']['monthly']) }}<i>€</i><small>{{ $t('pricing.per_month') }}</small></span>
                    <span class="plan__amt price--yearly">{{ $money($planPricing['basic']['monthly_equivalent']) }}<i>€</i><small>{{ $t('pricing.per_month') }}</small></span>
                </div>
                <p class="plan__note price--yearly">{{ $t('pricing.billed_yearly') }} · {{ $money($planPricing['basic']['yearly']) }}€</p>
                <p class="plan__note price--monthly">&nbsp;</p>
                <a href="#probar" class="btn-line plan__btn">{{ $t('pricing.btn') }}</a>
                <ul class="plan__feats">
                    @foreach($basicFeats as $feat)<li>{!! $check !!} {{ $feat }}</li>@endforeach
                </ul>
            </article>

            {{-- Premium --}}
            <article class="plan plan--pop">
                <span class="plan__badge">{{ $t('pricing.popular') }}</span>
                <h3 class="plan__name">{{ $t('pricing.premium.name') }}</h3>
                <p class="plan__tag">{{ $t('pricing.premium.tagline') }}</p>
                <div class="plan__price">
                    <span class="plan__amt price--monthly">{{ $money($planPricing['premium']['monthly']) }}<i>€</i><small>{{ $t('pricing.per_month') }}</small></span>
                    <span class="plan__amt price--yearly">{{ $money($planPricing['premium']['monthly_equivalent']) }}<i>€</i><small>{{ $t('pricing.per_month') }}</small></span>
                </div>
                <p class="plan__note price--yearly">{{ $t('pricing.billed_yearly') }} · {{ $money($planPricing['premium']['yearly']) }}€</p>
                <p class="plan__note price--monthly">&nbsp;</p>
                <a href="#probar" class="btn-gold plan__btn">{{ $t('pricing.btn') }}</a>
                <ul class="plan__feats">
                    @foreach($premiumFeats as $feat)<li>{!! $check !!} {{ $feat }}</li>@endforeach
                </ul>
            </article>
        </div>
        <p class="pricing__vat">{{ $t('pricing.vat_note') }}</p>
    </div>
</section>

{{-- ═══════════ CARACTERÍSTICAS ═══════════ --}}
<section class="sec sec--alt" id="caracteristicas">
    <div class="wrap">
        <div class="sec__head">
            <h2 class="sec__title">{{ $t('features.title') }}</h2>
            <p class="sec__sub">{{ $t('features.subtitle') }}</p>
        </div>
        <div class="feats">
            @foreach([1,2,3,4] as $i)
                <div class="feat {{ $i % 2 === 0 ? 'feat--rev' : '' }}">
                    <div class="feat__media">
                        @if($c("features.f{$i}.image"))
                            <img src="{{ $c("features.f{$i}.image") }}" alt="{{ $t("features.f{$i}.title") }}" loading="lazy">
                        @else
                            <div class="ph"><span>Imagen característica {{ $i }}</span></div>
                        @endif
                    </div>
                    <div class="feat__copy">
                        <h3>{{ $t("features.f{$i}.title") }}</h3>
                        <p>{{ $t("features.f{$i}.text") }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════ EJEMPLOS ═══════════ --}}
<section class="sec" id="ejemplos">
    <div class="wrap">
        <div class="sec__head">
            <h2 class="sec__title">{{ $t('examples.title') }}</h2>
            <p class="sec__sub">{{ $t('examples.subtitle') }}</p>
        </div>
        <div class="examples">
            @foreach(['basic' => 'btn-line', 'premium' => 'btn-gold'] as $k => $btn)
                <article class="example {{ $k === 'premium' ? 'example--pop' : '' }}">
                    @if($k === 'premium')<span class="example__tag">{{ $t('pricing.popular') }}</span>@endif
                    <div class="example__body">
                        <h3>{{ $t("examples.{$k}.title") }}</h3>
                        <p>{{ $t("examples.{$k}.text") }}</p>
                        <a href="{{ $c("examples.{$k}.url", '#') }}" target="_blank" rel="noopener" class="{{ $btn }} example__btn">{{ $t("examples.{$k}.btn") }}</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════ OPINIONES ═══════════ --}}
<section class="sec sec--alt" id="opiniones">
    <div class="wrap">
        <div class="sec__head">
            <h2 class="sec__title">{{ $t('reviews.title') }}</h2>
            <p class="sec__sub">{{ $t('reviews.subtitle') }}</p>
        </div>
        <div class="reviews">
            @foreach([1,2,3] as $i)
                @php $name = $t("reviews.r{$i}.name"); @endphp
                <article class="review">
                    <div class="review__top">
                        @if($c("reviews.r{$i}.photo"))
                            <img class="review__ph" src="{{ $c("reviews.r{$i}.photo") }}" alt="{{ $name }}" loading="lazy">
                        @else
                            <span class="review__ph review__ph--ini">{{ mb_strtoupper(mb_substr($name, 0, 1)) }}</span>
                        @endif
                        <div class="review__who">
                            <strong>{{ $name }}</strong>
                            <span>{{ $t("reviews.r{$i}.place") }}</span>
                        </div>
                    </div>
                    <div class="stars" aria-label="5 de 5">
                        @for($s = 0; $s < 5; $s++)<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.26L21.5 9.2l-4.75 4.64L17.9 21 12 17.27 6.1 21l1.15-7.16L2.5 9.2l6.6-.94z"/></svg>@endfor
                    </div>
                    <p class="review__text">{{ $t("reviews.r{$i}.text") }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════ FAQ ═══════════ --}}
<section class="sec" id="faq">
    <div class="wrap wrap--narrow">
        <div class="sec__head">
            <h2 class="sec__title">{{ $t('faq.title') }}</h2>
            <p class="sec__sub">{{ $t('faq.subtitle') }}</p>
        </div>
        <div class="faq" data-faq>
            @foreach(range(1,10) as $i)
                @if(trim((string) $t("faq.q{$i}")) !== '')
                    <details class="faq__item">
                        <summary>
                            <span>{{ $t("faq.q{$i}") }}</span>
                            <span class="faq__plus" aria-hidden="true"></span>
                        </summary>
                        <div class="faq__a">{{ $t("faq.a{$i}") }}</div>
                    </details>
                @endif
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════ CONTACTO Y PRUEBA ═══════════ --}}
<section class="sec sec--alt contact" id="probar">
    <span class="anchor" id="contacto"></span>
    <div class="wrap">
        <div class="sec__head">
            <h2 class="sec__title">{{ $t('contact.title') }}</h2>
            <p class="sec__sub">{{ $t('contact.subtitle') }}</p>
        </div>

        @if(request('ok'))
            <div class="contact__ok">{{ $t('contact.success') }}</div>
        @endif

        <div class="contact__grid">
            <form class="contact__form" method="POST" action="{{ route('contact.send') }}">
                @csrf
                <input type="hidden" name="locale" value="{{ $locale }}">
                <input type="text" name="website" tabindex="-1" autocomplete="off" class="hp" aria-hidden="true">

                <div class="fld">
                    <label for="c-name">{{ $t('contact.form.name') }}</label>
                    <input id="c-name" type="text" name="nombre" value="{{ old('nombre') }}" required maxlength="120">
                    @error('nombre')<span class="fld__err">{{ $message }}</span>@enderror
                </div>
                <div class="fld">
                    <label for="c-place">{{ $t('contact.form.place') }}</label>
                    <input id="c-place" type="text" name="alojamiento" value="{{ old('alojamiento') }}" required maxlength="120">
                    @error('alojamiento')<span class="fld__err">{{ $message }}</span>@enderror
                </div>
                <div class="fld">
                    <label for="c-email">{{ $t('contact.form.email') }}</label>
                    <input id="c-email" type="email" name="email" value="{{ old('email') }}" required maxlength="191">
                    @error('email')<span class="fld__err">{{ $message }}</span>@enderror
                </div>
                <div class="fld">
                    <label for="c-msg">{{ $t('contact.form.message') }}</label>
                    <textarea id="c-msg" name="mensaje" rows="4" maxlength="2000">{{ old('mensaje') }}</textarea>
                </div>
                <label class="fld__check">
                    <input type="checkbox" name="gdpr" value="1" required>
                    <span>{{ $t('contact.form.gdpr') }} <a href="{{ \App\Support\LocalizedUrl::to('privacy', $locale) }}" target="_blank" rel="noopener">{{ $t('legal.privacy.title') }}</a></span>
                </label>
                @error('gdpr')<span class="fld__err">{{ $message }}</span>@enderror
                <button type="submit" class="btn-gold btn-lg contact__submit">{{ $t('contact.form.submit') }}</button>
            </form>

            <aside class="contact__side">
                @if($whatsapp)
                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" class="contact__channel contact__channel--wa">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M.06 24l1.68-6.13A11.86 11.86 0 0 1 .16 11.9C.16 5.33 5.5 0 12.07 0a11.82 11.82 0 0 1 8.41 3.49 11.8 11.8 0 0 1 3.48 8.4c0 6.56-5.34 11.9-11.9 11.9a11.9 11.9 0 0 1-5.69-1.45L.06 24zm6.6-3.8c1.68.99 3.28 1.58 5.4 1.58 5.45 0 9.9-4.43 9.9-9.88a9.82 9.82 0 0 0-2.9-7A9.8 9.8 0 0 0 12.07 2c-5.46 0-9.9 4.44-9.9 9.9 0 2.22.65 3.88 1.74 5.62l-1 3.64 3.75-.96zm11.39-5.46c-.07-.12-.27-.2-.57-.35-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.39-1.47-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.21-.24-.58-.49-.5-.67-.51l-.57-.01c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.18-1.41z"/></svg>
                        {{ $t('contact.whatsapp_label') }}
                    </a>
                @endif
                <a href="mailto:{{ $contactEmail }}" class="contact__channel contact__channel--mail">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 6 10 7L22 6"/></svg>
                    {{ $t('contact.email_label') }}
                </a>
            </aside>
        </div>
    </div>
</section>

{{-- ═══════════ BANNER PREFOOTER ═══════════ --}}
<section class="prefooter @if($c('prefooter.image')) has-img @endif" @if($c('prefooter.image')) style="background-image:linear-gradient(rgba(14,58,95,.78),rgba(14,58,95,.78)),url('{{ $c('prefooter.image') }}')" @endif>
    <div class="wrap prefooter__inner">
        <h2 class="prefooter__title">{{ $t('prefooter.title') }}</h2>
        <p class="prefooter__text">{{ $t('prefooter.text') }}</p>
        <a href="#probar" class="btn-gold btn-lg">{{ $t('prefooter.btn') }}</a>
    </div>
</section>

@endsection
