@extends('emails._layout', [
    'title' => 'Cambio pendiente de revisión · Roomlyz',
    'preheader' => 'Un cliente ha enviado cambios en su web para que los revises.',
    'locale' => 'es',
])

@php
    // Etiquetas amistosas del tipo de cambio
    $typeLabel = [
        'hotel_content' => 'Textos de la web',
        'hotel' => 'Datos del hotel',
        'hotel_gallery' => 'Galería de fotos',
        'hotel_amenities' => 'Servicios',
        'hotel_restaurant' => 'Restauración',
        'room' => 'Habitación',
    ];
    $payload = $draft->payload_json ?? [];
    $label = $typeLabel[$draft->subject_type] ?? $draft->subject_type;
    $locale = $payload['_idioma'] ?? null;
    $plan = $payload['_plan'] ?? null;
    $hotel = $draft->hotel;
    $owner = $draft->proposedByUser;
@endphp

@section('heading')
Cambio pendiente de revisión
@endsection

@section('content')
<p style="margin:0 0 14px">
    <strong>{{ $owner->nombre ?? '—' }}</strong> ({{ $owner->email ?? '—' }}) ha propuesto un cambio en
    <strong>{{ $hotel->nombre ?? '—' }}</strong>.
</p>

<table cellpadding="0" cellspacing="0" border="0" role="presentation" style="width:100%;margin:18px 0;border-collapse:collapse">
    <tr>
        <td style="padding:8px 0;color:#6b7785;width:160px">Hotel:</td>
        <td style="padding:8px 0;font-weight:600">{{ $hotel->nombre ?? '—' }}</td>
    </tr>
    <tr>
        <td style="padding:8px 0;color:#6b7785">Dominio:</td>
        <td style="padding:8px 0">{{ $hotel->dominio_custom ?: $hotel->dominio_demo ?? '—' }}</td>
    </tr>
    <tr>
        <td style="padding:8px 0;color:#6b7785">Tipo de cambio:</td>
        <td style="padding:8px 0;font-weight:600">{{ $label }}</td>
    </tr>
    @if($locale || $plan)
    <tr>
        <td style="padding:8px 0;color:#6b7785">Idioma / plan:</td>
        <td style="padding:8px 0">
            @if($locale)<strong>{{ strtoupper($locale) }}</strong>@endif
            @if($plan) · {{ $plan }}@endif
        </td>
    </tr>
    @endif
    <tr>
        <td style="padding:8px 0;color:#6b7785">Acción:</td>
        <td style="padding:8px 0">{{ $draft->action === 'create' ? 'Nuevo elemento' : 'Modificación' }}</td>
    </tr>
</table>

@if($hotelPendingCount > 1)
    <div class="rmlz-box" style="margin:18px 0;padding:14px 16px;background:#fef3c7;border-left:3px solid #f59e0b;border-radius:4px">
        <strong style="color:#92400e">{{ $hotelPendingCount }} cambios pendientes</strong> de este hotel.
        Puedes aprobarlos todos a la vez desde el listado.
    </div>
@endif

<p style="margin:26px 0 8px" align="center">
    <a href="{{ $reviewOneUrl }}" class="rmlz-btn"
       style="display:inline-block;background:#0e3a5f;color:#ffffff;text-decoration:none;padding:12px 24px;border-radius:6px;font-weight:600">
        Revisar este cambio →
    </a>
</p>

<p style="margin:18px 0 0;text-align:center;font-size:13px">
    <a href="{{ $reviewUrl }}" style="color:#0e3a5f;text-decoration:underline">Ver todos los cambios pendientes</a>
</p>
@endsection
