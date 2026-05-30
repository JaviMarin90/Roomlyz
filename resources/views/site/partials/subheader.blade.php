@if($c('subheader.enabled', true) && trim((string) $t('subheader.text')) !== '')
    @php
        $star = '<svg class="subbar__star" width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.9 6.26L21.5 9.2l-4.75 4.64L17.9 21 12 17.27 6.1 21l1.15-7.16L2.5 9.2l6.6-.94z"/></svg>';
    @endphp
    <div class="subbar" style="background:{{ $c('subheader.color', '#003580') }};color:{{ $c('subheader.text_color', '#ffffff') }}">
        <div class="subbar__inner">
            {!! $star !!}
            <span class="subbar__text">{{ $t('subheader.text') }}</span>
            {!! $star !!}
        </div>
    </div>
@endif
