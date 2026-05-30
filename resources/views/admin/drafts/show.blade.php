@extends('admin.layouts.app', [
    'title' => 'Revisar cambio · '.($draft->hotel->nombre ?? ''),
    'currentRoute' => 'drafts',
])

@php
    $payload = $draft->payload_json ?? [];
    $previous = $draft->previous_json ?? [];
    $locale = $payload['_idioma'] ?? null;
    $plan = $payload['_plan'] ?? null;

    // Etiqueta amigable por tipo de cambio
    $typeLabel = [
        'hotel_content' => 'Textos de la web',
        'hotel' => 'Datos del hotel',
        'hotel_gallery' => 'Galería',
        'hotel_amenities' => 'Servicios',
        'hotel_restaurant' => 'Restauración',
        'room' => 'Habitación',
    ];

    // Etiqueta amigable por campo
    $fieldLabel = [
        'hero_titulo' => 'Título principal',
        'hero_subtitulo' => 'Subtítulo',
        'descripcion' => 'Descripción',
        'meta_title' => 'Meta título',
        'meta_description' => 'Meta description',
        'telefono' => 'Teléfono',
        'email_contacto' => 'Email de contacto',
        'whatsapp' => 'WhatsApp',
        'social_facebook' => 'Facebook',
        'social_instagram' => 'Instagram',
        'social_x' => 'X / Twitter',
        'social_tiktok' => 'TikTok',
        'idioma_default' => 'Idioma por defecto',
        'reservation_platform' => 'Plataforma de reserva',
        'reservation_url' => 'URL de reserva',
        'reservation_button_text' => 'Texto botón reserva',
        'entorno_items' => 'El entorno',
        'reviews' => 'Opiniones',
        'restaurant_info' => 'Restauración',
        'gallery' => 'Galería',
        'amenities' => 'Servicios',
    ];

    // Helper para renderizar un valor de forma segura ante arrays y null
    $renderValue = function ($value, string $field) use ($draft) {
        if ($value === null || $value === '') {
            return '<em style="color:var(--ink-mute,#94a3b8)">(vacío)</em>';
        }
        // Arrays: lista o tarjetas según el campo
        if (is_array($value)) {
            // Galería: thumbnails
            if ($field === 'gallery' || $field === 'galeria_fotos') {
                $hotel = $draft->hotel;
                $hotelSlug = $hotel?->slug ?? '';
                $html = '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(110px,1fr));gap:.4rem">';
                foreach ($value as $g) {
                    $path = is_array($g) ? ($g['path'] ?? null) : $g;
                    if (! $path) continue;
                    $src = str_starts_with($path, 'http')
                        ? $path
                        : '/storage/hotels/'.($hotel?->id ?? '').'/'.ltrim($path, '/');
                    $html .= '<div style="aspect-ratio:1;background:#0f172a;border-radius:6px;overflow:hidden"><img src="'.e($src).'" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block"></div>';
                }
                $html .= '</div>';
                return $html;
            }
            // Items genéricos (entorno, reviews, etc.) — tarjetas
            $html = '<div style="display:flex;flex-direction:column;gap:.5rem">';
            foreach ($value as $i => $it) {
                if (! is_array($it)) {
                    $html .= '<div style="padding:.5rem .7rem;background:#f8fafc;border-radius:4px;font-size:.85rem">'.e((string) $it).'</div>';
                    continue;
                }
                $title = $it['title'] ?? $it['name'] ?? null;
                $desc = $it['description'] ?? $it['text'] ?? null;
                $rating = $it['rating'] ?? null;
                $html .= '<div style="padding:.6rem .8rem;background:#f8fafc;border-left:3px solid #c9a84c;border-radius:4px">';
                if ($title) {
                    $html .= '<strong style="font-size:.88rem">'.e($title).'</strong>';
                }
                if ($rating) {
                    $html .= ' <span style="color:#f59e0b;font-size:.85rem">'.str_repeat('★', (int) $rating).str_repeat('☆', 5 - (int) $rating).'</span>';
                }
                if ($desc) {
                    $html .= '<div style="margin-top:.2rem;font-size:.85rem;color:#475569">'.nl2br(e($desc)).'</div>';
                }
                $html .= '</div>';
            }
            $html .= '</div>';
            return $html;
        }
        // String: si parece HTML (campo descripcion) lo renderizamos
        if ($field === 'descripcion' && is_string($value)) {
            return '<div style="padding:.6rem .8rem;background:#f8fafc;border-radius:4px;font-size:.88rem;line-height:1.5">'.$value.'</div>';
        }
        // String normal
        return nl2br(e((string) $value));
    };

    // Campos visibles: excluimos las claves técnicas _plan, _idioma y campos internos.
    $fields = collect($payload)->except(['_idioma', '_plan', '_translations']);
@endphp

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.drafts.index') }}" class="topbar__back">← Cambios pendientes</a>
            <h1>{{ $draft->hotel->nombre ?? 'Hotel' }}</h1>
            <p class="topbar__sub">
                {{ $typeLabel[$draft->subject_type] ?? $draft->subject_type }} ·
                propuesto por <strong>{{ $draft->proposedByUser?->nombre ?? 'Sistema' }}</strong>
                ({{ $draft->proposedByUser?->email ?? '—' }}) · {{ $draft->created_at->diffForHumans() }}
            </p>
        </div>
    </div>
@endsection

@section('content')
    @if($draft->status !== 'pending')
        <div class="flash flash--{{ $draft->status === 'approved' ? 'success' : 'error' }}">
            Este cambio ya fue <strong>{{ $draft->status === 'approved' ? 'aprobado' : 'rechazado' }}</strong>
            @if($draft->reviewed_at) el {{ $draft->reviewed_at->format('d/m/Y H:i') }} @endif
            @if($draft->rejection_reason) — motivo: "{{ $draft->rejection_reason }}" @endif
        </div>
    @endif

    <div class="panel" style="margin-bottom:1rem">
        <div class="form-grid">
            @if($locale)
                <div class="field">
                    <label>Idioma</label>
                    <span><img src="/img/flags/{{ $locale }}.svg" width="22" height="14" alt="" style="vertical-align:middle;margin-right:6px"> {{ config('roomlyz.locales.'.$locale.'.native') ?? $locale }}</span>
                </div>
            @endif
            @if($plan)
                <div class="field">
                    <label>Plan</label>
                    <span>{{ ucfirst($plan) }}</span>
                </div>
            @endif
            <div class="field">
                <label>Tipo de cambio</label>
                <span>{{ $draft->action === 'create' ? 'Nuevo' : 'Modificación' }}</span>
            </div>
        </div>
    </div>

    <h2 style="margin-bottom:1rem;font-size:1.1rem">Comparativa de cambios</h2>

    <style>
        .diff-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
        .diff-block{grid-column:1/-1;display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem}
        .diff-label{grid-column:1/-1;font-weight:600;color:var(--ink,#0f172a);padding:.4rem 0;border-bottom:1px solid var(--line,#e6e9ef);margin-bottom:.4rem;display:flex;justify-content:space-between;align-items:center}
        .diff-badge{background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:99px;font-size:.7rem;font-weight:600}
        .diff-cell{padding:.7rem .85rem;background:#fff;border:1px solid var(--line,#e6e9ef);border-radius:6px;min-height:48px;word-break:break-word}
        .diff-cell--old{background:#fef2f2;border-color:#fecaca}
        .diff-cell--new{background:#f0fdf4;border-color:#bbf7d0}
        .diff-col-head{font-size:.78rem;color:var(--ink-mute,#64748b);font-weight:600;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.3rem}
        @media (max-width: 760px) {
            .diff-grid,.diff-block{grid-template-columns:1fr}
        }
    </style>

    <div class="diff-grid">
        <div><div class="diff-col-head">Antes</div></div>
        <div><div class="diff-col-head">Después</div></div>

        @if($fields->isEmpty())
            <div style="grid-column:1/-1;padding:1.2rem;background:#fafbfc;border-radius:8px;color:var(--ink-mute,#64748b);text-align:center">
                Este cambio no tiene contenido visible (payload vacío).
            </div>
        @endif

        @foreach($fields as $field => $newValue)
            @php
                $oldValue = $previous[$field] ?? null;
                // Comparar de forma robusta (json para arrays, trim para strings)
                if (is_array($newValue) || is_array($oldValue)) {
                    $changed = json_encode($oldValue) !== json_encode($newValue);
                } else {
                    $changed = trim((string) $oldValue) !== trim((string) $newValue);
                }
                $label = $fieldLabel[$field] ?? $field;
            @endphp
            <div class="diff-block">
                <div class="diff-label">
                    <span>{{ $label }}</span>
                    @if($changed)<span class="diff-badge">Modificado</span>@endif
                </div>
                <div class="diff-cell {{ $changed ? 'diff-cell--old' : '' }}">
                    {!! $renderValue($oldValue, $field) !!}
                </div>
                <div class="diff-cell {{ $changed ? 'diff-cell--new' : '' }}">
                    {!! $renderValue($newValue, $field) !!}
                </div>
            </div>
        @endforeach
    </div>

    @if($draft->status === 'pending')
        <div class="draft-actions" style="margin-top:1.5rem;display:flex;gap:.8rem;flex-wrap:wrap;align-items:center">
            <form method="POST" action="{{ route('admin.drafts.approve', $draft) }}" style="display:inline">
                @csrf
                <button type="submit" class="btn btn--primary">✓ Aprobar y publicar</button>
            </form>

            <button type="button" class="btn btn--danger" id="reject-toggle">
                ✗ Rechazar
            </button>

            <form method="POST" action="{{ route('admin.drafts.reject', $draft) }}" id="reject-form" style="display:none;margin-top:1rem;width:100%">
                @csrf
                <div class="field">
                    <label for="reason">Motivo (opcional)</label>
                    <input type="text" id="reason" name="reason" maxlength="500" placeholder="Ej: Texto contiene información incorrecta">
                </div>
                <button type="submit" class="btn btn--danger" style="margin-top:.5rem">Confirmar rechazo</button>
            </form>
        </div>

        {{-- CSP bloquea handlers inline (onclick=…). Movemos al script con nonce. --}}
        <script @nonce>
        (function () {
            var btn = document.getElementById('reject-toggle');
            var form = document.getElementById('reject-form');
            if (! btn || ! form) return;
            btn.addEventListener('click', function () {
                form.style.display = 'block';
                btn.style.display = 'none';
                var reason = document.getElementById('reason');
                if (reason) reason.focus();
            });
        })();
        </script>
    @endif
@endsection
