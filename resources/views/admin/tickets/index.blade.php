@extends('admin.layouts.app', ['title' => 'Tickets de soporte', 'currentRoute' => 'tickets'])

@section('topbar')
    <span class="eyebrow">Soporte</span>
    <h1>Tickets de soporte</h1>
    <p class="topbar__sub">Mensajes de los propietarios. Responde y marca como resuelto o sin resolver.</p>
@endsection

@section('content')
    @if(session('flash_success'))<div class="flash flash--success">{{ session('flash_success') }}</div>@endif

    <form method="GET" action="{{ route('admin.tickets.index') }}" class="filters">
        <div class="filters__search">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Buscar por asunto..." autocomplete="off">
        </div>
        <div class="filters__group">
            <label for="f-estado">Estado</label>
            <select name="estado" id="f-estado">
                <option value="">Todos</option>
                @foreach(\App\Models\Ticket::ESTADO_LABELS as $val => $lbl)
                    <option value="{{ $val }}" @selected($filters['estado'] === $val)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn--secondary">Filtrar</button>
        @if($filters['q'] || $filters['estado'])<a href="{{ route('admin.tickets.index') }}" class="filters__clear">Limpiar</a>@endif
    </form>

    @if($tickets->isEmpty())
        <div class="panel panel--empty"><p>No hay tickets que mostrar.</p></div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr>
                    <th>Asunto</th><th>Hotel</th><th>Estado</th><th>Última actividad</th>
                    <th class="table__actions" aria-label="acciones"></th>
                </tr></thead>
                <tbody>
                    @foreach($tickets as $t)
                        @php $bc = ['abierto' => '#d92d20', 'resuelto' => '#2d6a3f', 'sin_resolver' => '#6b7785'][$t->estado] ?? '#6b7785'; @endphp
                        <tr>
                            <td>
                                <a href="{{ route('admin.tickets.show', $t) }}" class="table__name">{{ $t->subject }}</a>
                                <small style="display:block;color:var(--ink-soft);margin-top:2px">{{ $t->user->nombre ?? '—' }} · {{ $t->user->email ?? '' }}</small>
                            </td>
                            <td>{{ $t->hotel->nombre ?? '—' }}</td>
                            <td><span style="background:{{ $bc }}1a;color:{{ $bc }};border-radius:999px;padding:3px 10px;font-weight:600;font-size:.78rem">{{ $t->estadoLabel() }}</span></td>
                            <td>{{ $t->last_message_at?->diffForHumans() ?? '—' }}</td>
                            <td class="table__actions">
                                <a href="{{ route('admin.tickets.show', $t) }}" class="btn btn--secondary" style="padding:0.4rem 0.8rem;font-size:0.8rem">Abrir →</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages())<div class="pagination-wrap">{{ $tickets->links() }}</div>@endif
    @endif
@endsection
