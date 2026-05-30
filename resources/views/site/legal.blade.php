@extends('site.layouts.app')

@section('content')
<section class="legal">
    <div class="wrap wrap--narrow">
        <a href="{{ \App\Support\LocalizedUrl::to('home', $locale) }}" class="legal__back">← {{ $t('nav.cta') }}</a>
        <h1 class="legal__title">{{ $pageData['title'] ?? '' }}</h1>
        @if(!empty($pageData['updated']))
            <p class="legal__updated">{{ $pageData['updated'] }}</p>
        @endif

        @foreach(($pageData['sections'] ?? []) as $sec)
            <div class="legal__sec">
                @if(!empty($sec['h']))<h2>{{ $sec['h'] }}</h2>@endif
                @foreach(($sec['body'] ?? []) as $para)
                    {!! $para !!}
                @endforeach
            </div>
        @endforeach
    </div>
</section>
@endsection
