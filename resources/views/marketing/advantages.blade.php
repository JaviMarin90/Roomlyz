@extends('marketing.layouts.app', [
    'title' => __('marketing.advantages_title'),
    'description' => __('marketing.advantages_description'),
])

@section('content')

    <section class="page-hero">
        <div class="container">
            <span class="eyebrow">{{ __('marketing.advantages_eyebrow') }}</span>
            <h1 class="page-hero__h1">{{ __('marketing.advantages_h1') }}</h1>
            <p class="page-hero__sub">{{ __('marketing.advantages_sub') }}</p>
        </div>
    </section>

    <section class="advantages-list">
        <div class="container">
            <ol class="adv-grid">
                @for($i = 1; $i <= 4; $i++)
                    <li class="adv-item">
                        <span class="adv-item__n">{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="adv-item__body">
                            <h2 class="adv-item__title">{{ __('marketing.advantage_'.$i.'_title') }}</h2>
                            <p class="adv-item__text">{{ __('marketing.advantage_'.$i.'_text') }}</p>
                        </div>
                    </li>
                @endfor
            </ol>
        </div>
    </section>

    @include('marketing.partials.cta-contact', ['variant' => 'dark'])

@endsection
