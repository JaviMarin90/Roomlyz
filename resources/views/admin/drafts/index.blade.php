@extends('admin.layouts.app', [
    'title' => 'Cambios pendientes · Roomlyz',
    'currentRoute' => 'drafts',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">Aprobación</span>
            <h1>Cambios pendientes</h1>
            <p class="topbar__sub">{{ $pendingCount }} pendientes · revisa, aprueba o rechaza los cambios propuestos por los propietarios de cada hotel.</p>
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

    @if($drafts->isEmpty())
        <div class="panel panel--empty">
            <p>No hay cambios {{ $status === 'pending' ? 'pendientes de revisión' : ($status === 'approved' ? 'aprobados' : 'rechazados') }}.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Hotel</th>
                        <th>Tipo</th>
                        <th>Idioma</th>
                        <th>Propuesto por</th>
                        <th>Fecha</th>
                        <th class="table__actions"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($drafts as $d)
                        @php
                            $payload = $d->payload_json ?? [];
                            $locale = $payload['_idioma'] ?? '—';
                            $plan = $payload['_plan'] ?? '—';
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('admin.drafts.show', $d) }}" class="table__name">{{ $d->hotel->nombre ?? '—' }}</a>
                                <span class="table__slug">{{ $d->hotel->dominio_custom ?: $d->hotel->dominio_demo ?? '' }}</span>
                            </td>
                            <td>
                                <span class="badge badge--plan">{{ $d->subject_type }}</span>
                                @if($plan) <small style="color:var(--ink-mute)">{{ $plan }}</small>@endif
                            </td>
                            <td>
                                @if($locale !== '—')
                                    <img src="/img/flags/{{ $locale }}.svg" width="20" height="14" alt="" style="vertical-align:middle;margin-right:4px"> {{ strtoupper($locale) }}
                                @endif
                            </td>
                            <td>{{ $d->proposedByUser->nombre ?? 'Sistema' }}</td>
                            <td class="table__date">{{ $d->created_at->diffForHumans() }}</td>
                            <td class="table__actions">
                                <a href="{{ route('admin.drafts.show', $d) }}" class="btn btn--secondary" style="padding:0.4rem 0.8rem;font-size:0.8rem">Revisar →</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($drafts->hasPages())
            <div class="pagination-wrap">{{ $drafts->links() }}</div>
        @endif
    @endif
@endsection
