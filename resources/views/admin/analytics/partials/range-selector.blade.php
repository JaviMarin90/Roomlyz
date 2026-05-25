@php
    /** @var int $range */
    /** @var string $route */
@endphp
<div class="range-selector">
    @foreach([7, 30, 90, 365] as $r)
        <a href="{{ $route }}?range={{ $r }}"
           class="range-selector__btn {{ $range === $r ? 'is-active' : '' }}">
            {{ __('admin.analytics_range_'.$r) }}
        </a>
    @endforeach
</div>
