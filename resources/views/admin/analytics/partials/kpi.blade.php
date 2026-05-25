@php
    /** @var string $label */
    /** @var int|string $value */
    /** @var array $var */
@endphp
<div class="kpi">
    <span class="kpi__label">{{ $label }}</span>
    <span class="kpi__value">{{ number_format((float) $value, $value < 100 && strpos((string) $value, '.') !== false ? 2 : 0, ',', '.') }}{{ $suffix ?? '' }}</span>
    @if(isset($var))
        <span class="kpi__delta kpi__delta--{{ $var['direction'] }}">
            @if($var['direction'] === 'up')▲@elseif($var['direction'] === 'down')▼@else–@endif
            {{ $var['percent'] }}%
            <small>{{ __('admin.analytics_compare_previous') }}</small>
        </span>
    @endif
</div>
