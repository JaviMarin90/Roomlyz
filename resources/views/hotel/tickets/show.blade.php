@extends('hotel.layouts.app', ['title' => 'Ticket: '.$ticket->subject, 'currentRoute' => 'tickets'])

@section('topbar')
    <a href="{{ route('hotel.tickets.index') }}" class="topbar__back">← Soporte</a>
    <h1>{{ $ticket->subject }}</h1>
    @php $bc = ['abierto' => '#d92d20', 'resuelto' => '#2d6a3f', 'sin_resolver' => '#6b7785'][$ticket->estado] ?? '#6b7785'; @endphp
    <p class="topbar__sub">
        Estado:
        <span style="background:{{ $bc }}1a;color:{{ $bc }};border-radius:999px;padding:3px 10px;font-weight:600;font-size:.8rem">{{ $ticket->estadoLabel() }}</span>
    </p>
@endsection

@section('content')
    @if(session('flash_success'))<div class="flash flash--success">{{ session('flash_success') }}</div>@endif

    <style>
        .thread{display:flex;flex-direction:column;gap:1rem;margin:1rem 0 1.5rem}
        .msg{padding:14px 18px;border-radius:10px;max-width:82%}
        .msg--owner{background:rgba(201,168,76,0.10);align-self:flex-end;border-right:3px solid #c9a84c}
        .msg--admin{background:rgba(14,58,95,0.06);align-self:flex-start;border-left:3px solid #0e3a5f}
        .msg__head{font-size:.78rem;color:var(--ink-soft,#6b7785);margin-bottom:6px;display:flex;justify-content:space-between;gap:1rem}
        .msg__body{white-space:pre-wrap;line-height:1.55}
    </style>

    <div class="panel">
        <div class="thread">
            @foreach($ticket->messages as $m)
                <div class="msg msg--{{ $m->author_kind }}">
                    <div class="msg__head">
                        <strong>{{ $m->author_kind === 'admin' ? 'Soporte Roomlyz' : $m->author_name }}</strong>
                        <span>{{ $m->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="msg__body">{{ $m->body }}</div>
                </div>
            @endforeach
        </div>

        @if($ticket->estado === 'resuelto')
            <p style="background:rgba(45,106,63,0.08);color:#2d6a3f;padding:10px 14px;border-radius:8px;font-size:.9rem">
                Este ticket está marcado como <strong>resuelto</strong>. Si necesitas algo más, escribe abajo y se reabrirá automáticamente.
            </p>
        @endif

        <form method="POST" action="{{ route('hotel.tickets.reply', $ticket) }}">
            @csrf
            <div class="field">
                <label for="reply-body">Tu respuesta</label>
                <textarea id="reply-body" name="body" rows="5" required maxlength="10000" placeholder="Añade más información o responde a Soporte..."></textarea>
                @error('body')<span class="field__error">{{ $message }}</span>@enderror
            </div>
            <div class="form-footer">
                <button type="submit" class="btn btn--primary">Enviar respuesta</button>
            </div>
        </form>
    </div>
@endsection
