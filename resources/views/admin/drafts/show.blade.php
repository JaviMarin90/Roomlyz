@extends('admin.layouts.app', [
    'title' => 'Revisar cambio · '.($draft->hotel->nombre ?? ''),
    'currentRoute' => 'drafts',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.drafts.index') }}" class="topbar__back">← Cambios pendientes</a>
            <h1>{{ $draft->hotel->nombre ?? 'Hotel' }}</h1>
            <p class="topbar__sub">
                Propuesto por <strong>{{ $draft->proposedByUser->nombre ?? 'Sistema' }}</strong>
                ({{ $draft->proposedByUser->email ?? '—' }}) · {{ $draft->created_at->diffForHumans() }}
            </p>
        </div>
    </div>
@endsection

@section('content')
    @php
        $payload = $draft->payload_json ?? [];
        $previous = $draft->previous_json ?? [];
        $locale = $payload['_idioma'] ?? null;
        $plan = $payload['_plan'] ?? null;
        $fields = collect($payload)->except(['_idioma', '_plan']);
    @endphp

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
                <span>{{ $draft->action }}</span>
            </div>
        </div>
    </div>

    <h2 style="margin-bottom:1rem;font-size:1.1rem">Comparativa de cambios</h2>

    <div class="diff-grid">
        <div class="diff-col diff-col--before">
            <h3>Antes</h3>
        </div>
        <div class="diff-col diff-col--after">
            <h3>Después</h3>
        </div>

        @foreach($fields as $field => $newValue)
            @php
                $oldValue = $previous[$field] ?? null;
                $changed = trim((string) $oldValue) !== trim((string) $newValue);
                $label = match ($field) {
                    'hero_titulo' => 'Título',
                    'hero_subtitulo' => 'Subtítulo',
                    'descripcion' => 'Descripción',
                    'meta_title' => 'Meta título',
                    'meta_description' => 'Meta description',
                    default => $field,
                };
                $isHtml = $field === 'descripcion';
            @endphp
            <div class="diff-row diff-row--full">
                <span class="diff-label">{{ $label }}</span>
                @if($changed)<span class="diff-badge diff-badge--changed">Modificado</span>@endif
            </div>
            <div class="diff-col diff-cell @if($changed) diff-cell--old @endif">
                @if($oldValue)
                    @if($isHtml){!! e($oldValue) !!}@else{{ $oldValue }}@endif
                @else
                    <em style="color:var(--ink-mute)">(vacío)</em>
                @endif
            </div>
            <div class="diff-col diff-cell @if($changed) diff-cell--new @endif">
                @if($newValue)
                    @if($isHtml){!! $newValue !!}@else{{ $newValue }}@endif
                @else
                    <em style="color:var(--ink-mute)">(vacío)</em>
                @endif
            </div>
        @endforeach
    </div>

    @if($draft->status === 'pending')
        <div class="draft-actions">
            <form method="POST" action="{{ route('admin.drafts.approve', $draft) }}" style="display:inline">
                @csrf
                <button type="submit" class="btn btn--primary">✓ Aprobar y publicar</button>
            </form>

            <button type="button" class="btn btn--danger" onclick="document.getElementById('reject-form').style.display='block';this.style.display='none'">
                ✗ Rechazar
            </button>

            <form method="POST" action="{{ route('admin.drafts.reject', $draft) }}" id="reject-form" style="display:none;margin-top:1rem">
                @csrf
                <div class="field">
                    <label for="reason">Motivo (opcional)</label>
                    <input type="text" id="reason" name="reason" maxlength="500" placeholder="Ej: Texto contiene información incorrecta">
                </div>
                <button type="submit" class="btn btn--danger">Confirmar rechazo</button>
            </form>
        </div>
    @endif
@endsection
