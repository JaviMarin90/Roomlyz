@extends('admin.layouts.app', [
    'title' => 'Cambios pendientes · Roomlyz',
    'currentRoute' => 'drafts',
])

@php
    // Etiqueta amistosa por tipo de subject — el cliente no debe ver tecnicismos.
    $typeLabel = [
        'hotel_content' => 'Textos de la web',
        'hotel' => 'Datos del hotel',
        'hotel_gallery' => 'Galería',
        'hotel_amenities' => 'Servicios',
        'hotel_restaurant' => 'Restauración',
        'room' => 'Habitación',
    ];
@endphp

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">Aprobación</span>
            <h1>Cambios pendientes</h1>
            <p class="topbar__sub">{{ $pendingCount }} pendiente(s) · revisa, aprueba o rechaza los cambios propuestos por los propietarios.</p>
        </div>
        <div class="drafts-filter">
            <a href="?status=pending" class="btn {{ $status === 'pending' ? 'btn--primary' : 'btn--secondary' }}" style="padding:0.45rem 0.85rem;font-size:0.82rem">Pendientes ({{ $pendingCount }})</a>
            <a href="?status=approved" class="btn {{ $status === 'approved' ? 'btn--primary' : 'btn--secondary' }}" style="padding:0.45rem 0.85rem;font-size:0.82rem">Aprobados</a>
            <a href="?status=rejected" class="btn {{ $status === 'rejected' ? 'btn--primary' : 'btn--secondary' }}" style="padding:0.45rem 0.85rem;font-size:0.82rem">Rechazados</a>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    @if($grouped->isEmpty())
        <div class="panel panel--empty">
            <p>No hay cambios {{ $status === 'pending' ? 'pendientes de revisión' : ($status === 'approved' ? 'aprobados' : 'rechazados') }}.</p>
        </div>
    @else
        {{-- Agrupado por hotel. Cada bloque puede aprobarse de golpe con un boton "Aprobar todo". --}}
        <div class="drafts-groups" style="display:flex;flex-direction:column;gap:1.5rem">
            @foreach($grouped as $g)
                @php
                    $hotel = $g['hotel'];
                    // Defensa: si el hotel se borro, evitamos romper la vista.
                    if (! $hotel) { continue; }
                @endphp
                <div class="panel" style="padding:0">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:1rem 1.25rem;border-bottom:1px solid var(--border,#e5e7eb);background:#fafbfc">
                        <div>
                            <div style="font-size:.95rem;font-weight:700;color:var(--ink,#0f172a)">
                                {{ $hotel->nombre ?? '—' }}
                                <span style="background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:99px;font-size:.72rem;font-weight:600;margin-left:.4rem">
                                    {{ $g['count'] }} cambio(s)
                                </span>
                            </div>
                            <div style="font-size:.78rem;color:var(--ink-mute,#64748b);margin-top:2px">
                                {{ $hotel->dominio_custom ?: ($hotel->dominio_demo ?? '—') }} ·
                                último: {{ optional($g['latest_at'])->diffForHumans() ?? '—' }}
                            </div>
                        </div>
                        @if($status === 'pending' && $g['count'] > 1)
                            <form method="POST" action="{{ route('admin.drafts.approve-all-hotel', $hotel) }}"
                                  data-confirm="¿Aprobar los {{ $g['count'] }} cambios pendientes de {{ addslashes($hotel->nombre ?? '') }}?">
                                @csrf
                                <button type="submit" class="btn btn--primary" style="padding:.5rem 1rem;font-size:.85rem">
                                    ✓ Aprobar todo ({{ $g['count'] }})
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="table-wrap" style="border:none">
                        <table class="table" style="margin:0">
                            <thead>
                                <tr>
                                    <th>Cambio</th>
                                    <th>Idioma / Plan</th>
                                    <th>Propuesto por</th>
                                    <th>Fecha</th>
                                    <th class="table__actions"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($g['items'] as $d)
                                    @php
                                        $payload = $d->payload_json ?? [];
                                        $locale = $payload['_idioma'] ?? null;
                                        $plan = $payload['_plan'] ?? null;
                                        $label = $typeLabel[$d->subject_type] ?? $d->subject_type;
                                    @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.drafts.show', $d) }}" class="table__name">{{ $label }}</a>
                                            @if($d->action === 'create')
                                                <span style="background:#dcfce7;color:#166534;padding:1px 6px;border-radius:4px;font-size:.7rem;font-weight:600;margin-left:.3rem">NUEVO</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($locale)
                                                <img src="/img/flags/{{ $locale }}.svg" width="20" height="14" alt="" style="vertical-align:middle;margin-right:4px"> {{ strtoupper($locale) }}
                                            @endif
                                            @if($plan) <small style="color:var(--ink-mute);margin-left:.4rem">{{ $plan }}</small>@endif
                                        </td>
                                        <td>{{ $d->proposedByUser?->nombre ?? 'Sistema' }}</td>
                                        <td class="table__date">{{ $d->created_at->diffForHumans() }}</td>
                                        <td class="table__actions">
                                            <a href="{{ route('admin.drafts.show', $d) }}" class="btn btn--secondary" style="padding:.4rem .8rem;font-size:.8rem">Revisar →</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- CSP bloquea onsubmit inline; emulamos confirm() con data-confirm + listener nonce. --}}
    <script @nonce>
    document.querySelectorAll('form[data-confirm]').forEach(function (f) {
        f.addEventListener('submit', function (e) {
            var msg = f.getAttribute('data-confirm');
            if (msg && ! confirm(msg)) e.preventDefault();
        });
    });
    </script>
@endsection
