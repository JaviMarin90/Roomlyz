@extends('marketing.layouts.app', [
    'title' => __('marketing.for_agritourism_title'),
    'description' => __('marketing.for_agritourism_description'),
])

@section('content')

    <section class="page-hero">
        <div class="container">
            <span class="eyebrow">{{ __('marketing.for_agritourism_eyebrow') }}</span>
            <h1 class="page-hero__h1">{{ __('marketing.for_agritourism_h1') }}</h1>
            <p class="page-hero__sub">{{ __('marketing.for_agritourism_sub') }}</p>
            <div class="page-hero__actions">
                <a href="{{ \App\Support\LocalizedUrl::to('pricing', $currentLocale) }}" class="btn btn--primary">
                    {{ __('marketing.hero_cta_primary') }}
                </a>
                <a href="{{ \App\Support\LocalizedUrl::to('contact', $currentLocale) }}" class="btn btn--link">
                    {{ __('marketing.hero_cta_secondary') }}
                </a>
            </div>
        </div>
    </section>

    <section class="article">
        <div class="container article__grid">
            <div class="article__col">
                <h2 class="article__h2">{{ __('marketing.for_agritourism_block_1_h2') }}</h2>
                <p class="article__p">{{ __('marketing.for_agritourism_block_1_p') }}</p>
            </div>
            <div class="article__col">
                <h2 class="article__h2">{{ __('marketing.for_agritourism_block_2_h2') }}</h2>
                <p class="article__p">{{ __('marketing.for_agritourism_block_2_p') }}</p>
            </div>
        </div>
    </section>

    @include('marketing.partials.case-mini')

    @include('marketing.partials.cta-contact', ['variant' => 'dark'])

@endsection
