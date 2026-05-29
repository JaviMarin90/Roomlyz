{{-- Botón de reserva configurable.
     Params: $reserve (array de Hotel::reservationData), $reserveText, $ctaClass, $ctaStyle ('header'|'hero').
     - mode 'modal'    → <button> que abre el formulario de disponibilidad
     - mode 'whatsapp' → enlace a wa.me
     - mode 'booking'  → enlace directo a la plataforma --}}
@php
    $r = $reserve ?? [];
    $mode = $r['mode'] ?? 'booking';
    $txt = $reserveText ?? ($r['text'] ?? 'Reservar');
    $cls = $ctaClass ?? 'b-btn b-btn--book';
    $sty = $ctaStyle ?? 'hero';
    $isWa = ($mode === 'whatsapp');
    $isModal = false;
    $href = null;
    if ($mode === 'modal') {
        $isModal = ! empty($r['bookingBase']);
        if (! $isModal) { $href = $r['url'] ?? null; }   // sin base de Booking: enlazamos directo
    } elseif ($isWa) {
        $href = $r['whatsapp'] ?? null;
    } else {
        $href = $r['url'] ?? null;
    }
    $show = $isModal || ! empty($href);
    $iconSvg = $isWa
        ? '<svg class="b-btn--book__icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.8 14.16c-.24.68-1.42 1.31-1.96 1.36-.5.05-1.13.21-3.66-.78-3.07-1.21-5.04-4.34-5.19-4.54-.15-.2-1.24-1.65-1.24-3.15 0-1.5.79-2.24 1.07-2.54.28-.3.61-.38.81-.38.2 0 .4 0 .58.01.19.01.44-.07.69.53.24.59.83 2.04.9 2.19.07.15.12.32.02.52-.1.2-.15.32-.3.49-.15.17-.31.38-.45.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.02 1.12.99 2.07 1.3 2.36 1.45.29.15.46.13.63-.08.17-.2.73-.85.92-1.14.19-.29.39-.24.65-.15.27.1 1.71.81 2 .96.29.15.49.22.56.34.07.12.07.71-.17 1.39z"/></svg>'
        : '<svg class="b-btn--book__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="17" rx="2"/><path d="M16 2.5v4M8 2.5v4M3 9.5h18"/></svg>';
@endphp
@if($show)
    @if($sty === 'header')
        @if($isModal)
            <button type="button" class="{{ $cls }}" data-availability-open data-track="booking_click"><span class="b-btn--book__text">{{ $txt }}</span>{!! $iconSvg !!}</button>
        @else
            <a href="{{ $href }}" target="_blank" rel="nofollow noopener" data-track="booking_click" class="{{ $cls }}"><span class="b-btn--book__text">{{ $txt }}</span>{!! $iconSvg !!}</a>
        @endif
    @else
        @if($isModal)
            <button type="button" class="{{ $cls }}" data-availability-open data-track="booking_click">{{ $txt }}</button>
        @else
            <a href="{{ $href }}" target="_blank" rel="nofollow noopener" data-track="booking_click" class="{{ $cls }}">{{ $txt }}</a>
        @endif
    @endif
@endif
