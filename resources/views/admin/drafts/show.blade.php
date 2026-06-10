@extends('admin.layouts.app', [
    'title' => 'Revisar cambio · '.($draft->hotel->nombre ?? ''),
    'currentRoute' => 'drafts',
])

@php
    $payload = $draft->payload_json ?? [];
    $previous = $draft->previous_json ?? [];
    $locale = $payload['_idioma'] ?? null;
    $plan = $payload['_plan'] ?? null;

    $typeLabel = [
        'hotel_content' => 'Textos de la web',
        'hotel' => 'Datos del hotel',
        'hotel_gallery' => 'Galería',
        'hotel_amenities' => 'Servicios',
        'hotel_restaurant' => 'Restauración',
        'room' => 'Habitación',
    ];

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
        'languages_enabled' => 'Idiomas activos',
        'reservation_platform' => 'Plataforma de reserva',
        'reservation_url' => 'URL de reserva',
        'reservation_button_text' => 'Texto del botón',
        'entorno_items' => 'El entorno',
        'reviews' => 'Opiniones',
        'restaurant' => 'Restauración',
        'restaurant_info' => 'Restauración',
        'restauracion_items' => 'Restauración (items)',
        'restauracion_type' => 'Tipo de restauración',
        'restaurante_galeria' => 'Galería del restaurante',
        'restaurante_horario' => 'Horario del restaurante',
        'restaurante_descripcion' => 'Descripción del restaurante',
        'restaurante_carta_label' => 'Texto del botón de la carta',
        'restaurante_carta_pdf' => 'PDF de la carta',
        'rooms_items' => 'Habitaciones',
        'gallery' => 'Galería',
        'amenities' => 'Servicios',
        'nombre' => 'Nombre',
        'capacity' => 'Capacidad',
        'beds' => 'Camas',
        'bathrooms' => 'Baños',
        'photos' => 'Fotos',
        '_translations' => 'Traducciones',
    ];

    // Construye la URL de una imagen del hotel (handle string|array|otros)
    $imgUrl = function ($val, $hotel) {
        if (! is_string($val) || $val === '') return null;
        if (str_starts_with($val, 'http')) return $val;
        return '/storage/hotels/'.((string) ($hotel?->id ?? '')).'/'.ltrim($val, '/');
    };

    $renderValue = function ($value, string $field) use ($draft, $imgUrl) {
        try {
            if ($value === null || $value === '') {
                return '<em style="color:#94a3b8">vacío</em>';
            }
            if (is_bool($value)) {
                return $value ? '✓ sí' : '— no';
            }
            if (is_array($value)) {
                if ($field === 'gallery' || $field === 'galeria_fotos' || $field === 'photos') {
                    $hotel = $draft->hotel;
                    $html = '<div class="diff-gallery">';
                    foreach ($value as $g) {
                        $path = is_array($g) ? ($g['path'] ?? null) : $g;
                        $src = $imgUrl($path, $hotel);
                        if (! $src) continue;
                        $html .= '<div class="diff-gallery__item"><img src="'.e($src).'" loading="lazy"></div>';
                    }
                    $html .= '</div>';
                    return $html;
                }
                if ($field === 'languages_enabled' || $field === 'amenities') {
                    $html = '<div class="diff-pills">';
                    foreach ($value as $v) {
                        $html .= '<span class="diff-pill">'.e((string) $v).'</span>';
                    }
                    $html .= '</div>';
                    return $html;
                }
                // Items con estructura tipo {title, description, image, rating, ...}
                $html = '<div class="diff-items">';
                foreach ($value as $i => $it) {
                    if (! is_array($it)) {
                        $html .= '<div class="diff-item"><div class="diff-item__body">'.e((string) $it).'</div></div>';
                        continue;
                    }
                    $title = $it['title'] ?? $it['name'] ?? $it['nombre'] ?? null;
                    $desc = $it['description'] ?? $it['text'] ?? $it['descripcion_html'] ?? null;
                    $rating = $it['rating'] ?? null;
                    $image = $it['image'] ?? $it['photo'] ?? null;
                    $tag = $it['tag'] ?? null;
                    $hours = $it['hours'] ?? null;
                    $distance = $it['distance'] ?? null;
                    $photos = $it['photos'] ?? null;

                    $hotel = $draft->hotel;
                    $html .= '<div class="diff-item">';

                    $imgSrc = $imgUrl($image, $hotel);
                    if (! $imgSrc && is_array($photos) && ! empty($photos)) {
                        $firstPhotos = array_values($photos);
                        $first = is_array($firstPhotos[0]) ? ($firstPhotos[0]['path'] ?? null) : $firstPhotos[0];
                        $imgSrc = $imgUrl($first, $hotel);
                    }
                    if ($imgSrc) {
                        $html .= '<img class="diff-item__img" src="'.e($imgSrc).'" loading="lazy">';
                    }

                    $html .= '<div class="diff-item__body">';
                    if ($title && is_scalar($title)) $html .= '<div class="diff-item__title">'.e((string) $title).'</div>';
                    if ($rating && is_numeric($rating)) {
                        $r = max(1, min(5, (int) $rating));
                        $html .= '<div class="diff-item__rating">'.str_repeat('★', $r).str_repeat('☆', 5 - $r).'</div>';
                    }
                    if ($desc !== null && is_scalar($desc) && $desc !== '') {
                        $html .= '<div class="diff-item__desc">'.nl2br(e((string) $desc)).'</div>';
                    }
                    $meta = array_filter(
                        [$tag, $hours, $distance],
                        fn ($v) => $v !== null && $v !== '' && is_scalar($v)
                    );
                    if (! empty($meta)) {
                        $html .= '<div class="diff-item__meta">'.implode(' · ', array_map(fn ($v) => e((string) $v), $meta)).'</div>';
                    }
                    $html .= '</div></div>';
                }
                $html .= '</div>';
                return $html;
            }
            if ($field === 'descripcion' && is_string($value)) {
                return '<div class="diff-html">'.$value.'</div>';
            }
            // Cualquier otro tipo escalar
            if (is_scalar($value)) {
                return nl2br(e((string) $value));
            }
            // Fallback: JSON formateado
            return '<pre style="margin:0;padding:.6rem .8rem;background:#0f172a;color:#e2e8f0;border-radius:6px;font-size:.78rem;overflow:auto">'.e(json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)).'</pre>';
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('drafts.show render error', [
                'field' => $field,
                'message' => $e->getMessage(),
            ]);
            return '<em style="color:#dc2626">No se pudo renderizar el campo «'.e($field).'»: '.e($e->getMessage()).'</em>';
        }
    };

    // _translations y otras claves internas no se muestran como diff.
    $fields = collect($payload)->except(['_idioma', '_plan', '_translations']);
@endphp

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.drafts.index') }}" class="topbar__back">← Cambios pendientes</a>
            <h1 style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap">
                {{ $draft->hotel->nombre ?? 'Hotel' }}
                <span class="draft-pill draft-pill--type">{{ $typeLabel[$draft->subject_type] ?? $draft->subject_type }}</span>
                @if($draft->action === 'create')
                    <span class="draft-pill draft-pill--new">NUEVO</span>
                @endif
                @if($locale)
                    <span class="draft-pill draft-pill--lang">
                        <img src="/img/flags/{{ $locale }}.svg" width="16" height="11" alt="">
                        {{ strtoupper($locale) }}
                    </span>
                @endif
            </h1>
            <p class="topbar__sub">
                @php
                    $owner = $draft->proposedByUser;
                    $ownerEmail = $owner?->email ? ' ('.$owner->email.')' : '';
                @endphp
                Propuesto por <strong>{{ $owner?->nombre ?? 'Sistema' }}</strong>{{ $ownerEmail }}
                · {{ $draft->created_at->diffForHumans() }}
            </p>
        </div>
    </div>
@endsection

@section('content')
    <style>
        /* ===== Diff diseño bonito ===== */
        .draft-pill{display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .6rem;border-radius:99px;font-size:.7rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase}
        .draft-pill--type{background:rgba(14,58,95,.08);color:#0e3a5f}
        .draft-pill--new{background:#dcfce7;color:#166534}
        .draft-pill--lang{background:#fef3c7;color:#92400e}
        .draft-pill--lang img{border-radius:2px;box-shadow:0 1px 2px rgba(0,0,0,.15)}

        .draft-status{margin-bottom:1.4rem;padding:1rem 1.2rem;border-radius:10px;font-size:.92rem;font-weight:500;display:flex;align-items:center;gap:.6rem}
        .draft-status--approved{background:linear-gradient(135deg,#dcfce7,#bbf7d0);color:#166534;border:1px solid #86efac}
        .draft-status--rejected{background:linear-gradient(135deg,#fee2e2,#fecaca);color:#991b1b;border:1px solid #fca5a5}

        .draft-empty{padding:3rem 2rem;background:linear-gradient(135deg,#fafbfc,#f1f5f9);border:2px dashed #cbd5e1;border-radius:14px;text-align:center;color:#64748b;font-size:.95rem}

        .diff-stack{display:flex;flex-direction:column;gap:1rem;margin-bottom:1.5rem}
        .diff-row{background:#fff;border:1px solid #e5e7eb;border-radius:14px;overflow:hidden;transition:box-shadow .15s ease}
        .diff-row.is-changed{box-shadow:0 4px 14px rgba(14,58,95,.06)}
        .diff-row__head{display:flex;align-items:center;gap:.5rem;padding:.85rem 1.1rem;border-bottom:1px solid #f1f5f9;background:#fafbfc}
        .diff-row__head h3{margin:0;font-size:.95rem;font-weight:700;color:#0e3a5f;flex:1}
        .diff-row__badge{background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:99px;font-size:.66rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase}
        .diff-row__badge--same{background:#f1f5f9;color:#94a3b8}

        .diff-cells{display:grid;grid-template-columns:1fr 1fr;gap:0}
        .diff-cell{padding:1rem 1.1rem;font-size:.9rem;color:#1f2937;line-height:1.55;min-height:54px;word-break:break-word}
        .diff-cell--before{background:linear-gradient(135deg,#fef2f2,#fff5f5);border-right:1px solid #f1f5f9;position:relative}
        .diff-cell--after{background:linear-gradient(135deg,#f0fdf4,#f7fef9);position:relative}
        .diff-cell::before{position:absolute;top:.45rem;left:.7rem;font-size:.62rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;opacity:.55}
        .diff-cell--before::before{content:'Antes';color:#991b1b}
        .diff-cell--after::before{content:'Después';color:#166534}
        .diff-cell-content{margin-top:1.1rem}

        .diff-row.is-same .diff-cells{grid-template-columns:1fr}
        .diff-row.is-same .diff-cell{background:#fff}
        .diff-row.is-same .diff-cell::before{content:'Valor actual';color:#94a3b8}

        .diff-html{padding:.7rem .85rem;background:#fff;border-radius:6px;border:1px solid #e5e7eb}
        .diff-html h2,.diff-html h3{margin:.5rem 0 .3rem;color:#0e3a5f}
        .diff-html p{margin:0 0 .6rem}
        .diff-html ul,.diff-html ol{margin:0 0 .6rem;padding-left:1.4rem}

        .diff-pills{display:flex;gap:.35rem;flex-wrap:wrap}
        .diff-pill{background:#fff;border:1px solid #cbd5e1;padding:.2rem .55rem;border-radius:99px;font-size:.78rem;font-weight:600;color:#475569;text-transform:uppercase;letter-spacing:.04em}

        .diff-gallery{display:grid;grid-template-columns:repeat(auto-fill,minmax(80px,1fr));gap:.4rem}
        .diff-gallery__item{aspect-ratio:1;background:#0f172a;border-radius:6px;overflow:hidden}
        .diff-gallery__item img{width:100%;height:100%;object-fit:cover;display:block}

        .diff-items{display:flex;flex-direction:column;gap:.6rem}
        .diff-item{display:flex;gap:.7rem;background:#fff;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden}
        .diff-item__img{width:88px;height:88px;flex:none;object-fit:cover;background:#0f172a}
        .diff-item__body{flex:1;min-width:0;padding:.6rem .8rem}
        .diff-item__title{font-weight:700;color:#0e3a5f;font-size:.88rem;margin-bottom:.15rem}
        .diff-item__rating{color:#f59e0b;font-size:.85rem;margin-bottom:.15rem}
        .diff-item__desc{font-size:.83rem;color:#475569;line-height:1.45}
        .diff-item__meta{margin-top:.3rem;font-size:.72rem;color:#94a3b8;text-transform:uppercase;letter-spacing:.04em;font-weight:600}

        .draft-actions{display:flex;gap:.8rem;flex-wrap:wrap;align-items:center;padding:1.2rem 1.4rem;background:#fff;border:1px solid #e5e7eb;border-radius:14px;margin-top:1.2rem;position:sticky;bottom:1rem;box-shadow:0 6px 22px rgba(14,58,95,.08)}
        .draft-actions .btn{padding:.7rem 1.2rem;font-weight:700}
        .draft-actions__reject-form{flex:1 1 100%;display:none;padding-top:.8rem;border-top:1px solid #f1f5f9}
        .draft-actions__reject-form.is-open{display:block}

        @@media (max-width: 760px) {
            .diff-cells{grid-template-columns:1fr}
            .diff-cell--before{border-right:0;border-bottom:1px solid #f1f5f9}
            .diff-item{flex-direction:column}
            .diff-item__img{width:100%;height:160px}
        }
    </style>

    @php
        // Calculamos el detalle del estado en PHP para evitar anidar @if inline
        // dentro del <span>, que era el origen del error de compilacion.
        $statusDate = $draft->reviewed_at ? ' el '.$draft->reviewed_at->format('d/m/Y H:i') : '';
        $statusReason = $draft->rejection_reason ? ' — motivo: «'.$draft->rejection_reason.'»' : '';
    @endphp

    @if($draft->status === 'approved')
        <div class="draft-status draft-status--approved">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
            <span>Este cambio fue <strong>aprobado</strong>{{ $statusDate }}.</span>
        </div>
    @elseif($draft->status === 'rejected')
        <div class="draft-status draft-status--rejected">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            <span>Este cambio fue <strong>rechazado</strong>{{ $statusDate }}{{ $statusReason }}.</span>
        </div>
    @endif

    @if($fields->isEmpty())
        <div class="draft-empty">
            Este cambio no tiene contenido visible. El payload propuesto está vacío.
        </div>
    @else
        <div class="diff-stack">
            @foreach($fields as $field => $newValue)
                @php
                    $oldValue = $previous[$field] ?? null;
                    if (is_array($newValue) || is_array($oldValue)) {
                        $changed = json_encode($oldValue) !== json_encode($newValue);
                    } else {
                        $changed = trim((string) $oldValue) !== trim((string) $newValue);
                    }
                    $label = $fieldLabel[$field] ?? $field;
                @endphp
                <div class="diff-row {{ $changed ? 'is-changed' : 'is-same' }}">
                    <div class="diff-row__head">
                        <h3>{{ $label }}</h3>
                        @if($changed)
                            <span class="diff-row__badge">Modificado</span>
                        @else
                            <span class="diff-row__badge diff-row__badge--same">Sin cambios</span>
                        @endif
                    </div>
                    <div class="diff-cells">
                        @if($changed)
                            <div class="diff-cell diff-cell--before">
                                <div class="diff-cell-content">{!! $renderValue($oldValue, $field) !!}</div>
                            </div>
                            <div class="diff-cell diff-cell--after">
                                <div class="diff-cell-content">{!! $renderValue($newValue, $field) !!}</div>
                            </div>
                        @else
                            <div class="diff-cell">
                                <div class="diff-cell-content">{!! $renderValue($newValue, $field) !!}</div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if($draft->status === 'pending')
        <div class="draft-actions">
            <form method="POST" action="{{ route('admin.drafts.approve', $draft) }}" style="display:inline">
                @csrf
                <button type="submit" class="btn btn--primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" style="vertical-align:-3px;margin-right:.3rem"><polyline points="20 6 9 17 4 12"/></svg>
                    Aprobar y publicar
                </button>
            </form>

            <button type="button" class="btn btn--danger" id="reject-toggle">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" style="vertical-align:-3px;margin-right:.3rem"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                Rechazar
            </button>

            <form method="POST" action="{{ route('admin.drafts.reject', $draft) }}" class="draft-actions__reject-form" id="reject-form">
                @csrf
                <div class="field">
                    <label for="reason">Motivo del rechazo (opcional, se envía por email al propietario)</label>
                    <input type="text" id="reason" name="reason" maxlength="500" placeholder="Ej: El texto contiene información incorrecta sobre las habitaciones.">
                </div>
                <button type="submit" class="btn btn--danger" style="margin-top:.6rem">Confirmar rechazo</button>
            </form>
        </div>

        <script @nonce>
        (function () {
            var btn = document.getElementById('reject-toggle');
            var form = document.getElementById('reject-form');
            if (! btn || ! form) return;
            btn.addEventListener('click', function () {
                form.classList.add('is-open');
                btn.style.display = 'none';
                var reason = document.getElementById('reason');
                if (reason) reason.focus();
            });
        })();
        </script>
    @endif
@endsection
