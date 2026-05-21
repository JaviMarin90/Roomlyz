@extends('marketing.layouts.app', [
    'title' => __('marketing.nav_advantages').' · Roomlyz',
    'description' => __('marketing.why_sub'),
])
@section('content')
    <section class="hero">
        <div class="container">
            <span class="eyebrow">{{ __('marketing.why_eyebrow') }}</span>
            <h1>{{ __('marketing.why_h2') }}</h1>
            <p class="sub">{{ __('marketing.why_sub') }}</p>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="why-grid">
                @for($i = 1; $i <= 4; $i++)
                    <article class="why-card">
                        <div class="icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M20 6L9 17l-5-5"/>
                            </svg>
                        </div>
                        <h2 style="font-size:1.15rem">{{ __('marketing.why_'.$i.'_title') }}</h2>
                        <p>{{ __('marketing.why_'.$i.'_text') }}</p>
                    </article>
                @endfor
            </div>
        </div>
    </section>
@endsection
