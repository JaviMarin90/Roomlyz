@extends('hotel.layouts.app', [
    'title' => __('panel.contsetup_page_title'),
    'currentRoute' => 'contents',
])

@php
    $flagSvg = [
        'es' => '<svg viewBox="0 0 3 2" preserveAspectRatio="xMidYMid slice"><rect width="3" height="2" fill="#c60b1e"/><rect y="0.5" width="3" height="1" fill="#ffc400"/></svg>',
        'it' => '<svg viewBox="0 0 3 2" preserveAspectRatio="xMidYMid slice"><rect width="1" height="2" fill="#009246"/><rect x="1" width="1" height="2" fill="#fff"/><rect x="2" width="1" height="2" fill="#ce2b37"/></svg>',
        'fr' => '<svg viewBox="0 0 3 2" preserveAspectRatio="xMidYMid slice"><rect width="1" height="2" fill="#002654"/><rect x="1" width="1" height="2" fill="#fff"/><rect x="2" width="1" height="2" fill="#ed2939"/></svg>',
        'de' => '<svg viewBox="0 0 5 3" preserveAspectRatio="xMidYMid slice"><rect width="5" height="1" fill="#000"/><rect y="1" width="5" height="1" fill="#dd0000"/><rect y="2" width="5" height="1" fill="#ffce00"/></svg>',
        'en' => '<svg viewBox="0 0 60 30" preserveAspectRatio="xMidYMid slice"><clipPath id="t2"><path d="M30,15 h30 v15 z v15 h-30 z h-30 v-15 z v-15 h30 z"/></clipPath><path d="M0,0 v30 h60 v-30 z" fill="#012169"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/><path d="M0,0 L60,30 M60,0 L0,30" clip-path="url(#t2)" stroke="#C8102E" stroke-width="4"/><path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/><path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/></svg>',
    ];
    $currentlySelected = (array) ($hotel->languages_enabled ?? []);
@endphp

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('hotel.dashboard') }}" class="topbar__back">← {{ __('panel.contsetup_back') }}</a>
            <h1>{{ __('panel.contsetup_heading') }}</h1>
            <p class="topbar__sub">
                {{ __('panel.contsetup_sub', ['count' => $maxLanguages]) }}
            </p>
        </div>
    </div>
@endsection

@section('content')
    <form method="POST" action="{{ route('hotel.contents.setup.save') }}" class="lang-setup">
        @csrf

        @if($errors->any())
            <div class="flash flash--error">{{ $errors->first() }}</div>
        @endif

        <p class="lang-setup__hint">
            {!! __('panel.contsetup_hint', ['count' => '<strong>'.$maxLanguages.'</strong>']) !!}
        </p>

        <div class="lang-setup__grid">
            @foreach($locales as $code => $locale)
                <label class="lang-choice {{ in_array($code, $currentlySelected, true) ? 'is-selected' : '' }}">
                    <input type="checkbox" name="languages[]" value="{{ $code }}"
                           @checked(in_array($code, $currentlySelected, true))
                           data-lang-choice>
                    <div class="lang-choice__flag">{!! $flagSvg[$code] ?? '' !!}</div>
                    <div class="lang-choice__info">
                        <strong>{{ $locale['native'] }}</strong>
                        <span>{{ strtoupper($code) }}</span>
                    </div>
                    <svg class="lang-choice__check" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M5 12l5 5L20 7"/>
                    </svg>
                </label>
            @endforeach
        </div>

        <div class="lang-setup__action">
            <span class="lang-setup__counter">
                <span id="lang-count">0</span> {{ __('panel.contsetup_counter', ['max' => $maxLanguages]) }}
            </span>
            <button type="submit" class="btn btn--primary" id="lang-submit" disabled>
                {{ __('panel.contsetup_submit') }}
            </button>
        </div>
    </form>

    <script>
        (function () {
            const max = {{ $maxLanguages }};
            const checkboxes = document.querySelectorAll('input[data-lang-choice]');
            const counter = document.getElementById('lang-count');
            const submit = document.getElementById('lang-submit');

            function refresh() {
                const selected = Array.from(checkboxes).filter(c => c.checked);
                counter.textContent = selected.length;

                checkboxes.forEach(c => {
                    c.closest('.lang-choice').classList.toggle('is-selected', c.checked);
                    // Deshabilita los no seleccionados si llegamos al máximo
                    c.disabled = !c.checked && selected.length >= max;
                });

                submit.disabled = selected.length !== max;
            }

            checkboxes.forEach(c => c.addEventListener('change', refresh));
            refresh();
        })();
    </script>
@endsection
