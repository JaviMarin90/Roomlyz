@extends('hotel.layouts.app', ['title' => __('panel.tickidx_title'), 'currentRoute' => 'tickets'])

@section('topbar')
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem">
        <div>
            <span class="eyebrow">{{ __('panel.tickidx_eyebrow') }}</span>
            <h1>{{ __('panel.tickidx_heading') }}</h1>
            <p class="topbar__sub">{{ __('panel.tickidx_subtitle') }}</p>
        </div>
        <a href="{{ route('hotel.tickets.create') }}" class="btn btn--primary">{{ __('panel.tickidx_new_ticket') }}</a>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))<div class="flash flash--success">{{ session('flash_success') }}</div>@endif

    @if($tickets->isEmpty())
        <div class="panel panel--empty">
            <p>{{ __('panel.tickidx_empty') }}</p>
            <a href="{{ route('hotel.tickets.create') }}" class="btn btn--primary">{{ __('panel.tickidx_new_ticket') }}</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>{{ __('panel.tickidx_col_subject') }}</th><th>{{ __('panel.tickidx_col_status') }}</th><th>{{ __('panel.tickidx_col_last_activity') }}</th><th class="table__actions" aria-label="{{ __('panel.tickidx_col_actions') }}"></th></tr></thead>
                <tbody>
                    @foreach($tickets as $t)
                        @php $bc = ['abierto' => '#d92d20', 'resuelto' => '#2d6a3f', 'sin_resolver' => '#6b7785'][$t->estado] ?? '#6b7785'; @endphp
                        <tr>
                            <td><a href="{{ route('hotel.tickets.show', $t) }}" class="table__name">{{ $t->subject }}</a></td>
                            <td><span style="background:{{ $bc }}1a;color:{{ $bc }};border-radius:999px;padding:3px 10px;font-weight:600;font-size:.78rem">{{ $t->estadoLabel() }}</span></td>
                            <td>{{ $t->last_message_at?->diffForHumans() ?? '—' }}</td>
                            <td class="table__actions"><a href="{{ route('hotel.tickets.show', $t) }}" class="btn btn--secondary" style="padding:.4rem .8rem;font-size:.8rem">{{ __('panel.tickidx_view') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages())<div class="pagination-wrap">{{ $tickets->links() }}</div>@endif
    @endif
@endsection
