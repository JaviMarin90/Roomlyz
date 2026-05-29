@extends('admin.layouts.app', ['title' => 'Ticket: '.$ticket->subject, 'currentRoute' => 'tickets'])

@section('topbar')
    <a href="{{ route('admin.tickets.index') }}" class="topbar__back">← Tickets de soporte</a>
    <h1>{{ $ticket->subject }}</h1>
    <p class="topbar__sub">
        Hotel: <strong>{{ $ticket->hotel->nombre ?? '—' }}</strong>
        · {{ $ticket->user->nombre ?? '—' }} ({{ $ticket->user->email ?? '' }})
    </p>
@endsection

@section('content')
    @if(session('flash_success'))<div class="flash flash--success">{{ session('flash_success') }}</div>@endif

    <style>
        .thread{display:flex;flex-direction:column;gap:1rem;margin:1rem 0 1.5rem}
        .msg{padding:14px 18px;border-radius:10px;max-width:82%}
        .msg--owner{background:#f1f3f6;align-self:flex-start;border-left:3px solid #c9a84c}
        .msg--admin{background:rgba(14,58,95,0.06);align-self:flex-end;border-right:3px solid #0e3a5f}
        .msg__head{font-size:.78rem;color:var(--ink-soft,#6b7785);margin-bottom:6px;display:flex;justify-content:space-between;gap:1rem}
        .msg__body{white-space:pre-wrap;line-height:1.55}
    </style>

    <div class="panel">
        <div class="panel__head" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap">
            <h2 style="margin:0">Conversación</h2>
            <form method="POST" action="{{ route('admin.tickets.status', $ticket) }}" style="display:flex;gap:.5rem;align-items:center">
                @csrf
                <select name="estado" style="padding:.4rem .6rem;border:1px solid #d4d8de;border-radius:6px">
                    @foreach(\App\Models\Ticket::ESTADO_LABELS as $val => $lbl)
                        <option value="{{ $val }}" @selected($ticket->estado === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn--secondary" style="padding:.45rem .85rem;font-size:.85rem">Cambiar estado</button>
            </form>
        </div>

        <div class="thread">
            @foreach($ticket->messages as $m)
                <div class="msg msg--{{ $m->author_kind }}">
                    <div class="msg__head">
                        <strong>{{ $m->author_name }}</strong>
                        <span>{{ $m->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="msg__body">{{ $m->body }}</div>
                </div>
            @endforeach
        </div>

        <form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}">
            @csrf
            <div class="field">
                <label for="reply-body">Tu respuesta</label>
                <textarea id="reply-body" name="body" rows="5" required maxlength="10000" placeholder="Escribe la respuesta para el propietario..."></textarea>
                @error('body')<span class="field__error">{{ $message }}</span>@enderror
            </div>
            <div class="form-footer" style="display:flex;gap:.6rem;align-items:center;justify-content:space-between;flex-wrap:wrap">
                <label style="display:flex;align-items:center;gap:.5rem;font-size:.9rem">
                    Al enviar, marcar como:
                    <select name="estado" style="padding:.4rem .6rem;border:1px solid #d4d8de;border-radius:6px">
                        <option value="">— mantener {{ $ticket->estadoLabel() }} —</option>
                        @foreach(\App\Models\Ticket::ESTADO_LABELS as $val => $lbl)
                            <option value="{{ $val }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="btn btn--primary">Enviar respuesta</button>
            </div>
        </form>
    </div>
@endsection
