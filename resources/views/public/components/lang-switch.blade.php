@if(count($availableLocales) > 1)
    <div class="lang-switch" role="navigation" aria-label="{{ __('roomlyz.change_language') }}">
        @foreach($availableLocales as $loc)
            <a href="?lang={{ $loc }}" class="{{ $loc === $currentLocale ? 'active' : '' }}">
                {{ strtoupper($loc) }}
            </a>
        @endforeach
    </div>
@endif
