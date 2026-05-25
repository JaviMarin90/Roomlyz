@extends('hotel.layouts.app', [
    'title' => __('panel.notifications').' · Roomlyz',
    'currentRoute' => 'notifications',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ __('panel.your_account') }}</span>
            <h1>{{ __('panel.notifications') }}</h1>
        </div>
        @if($notifications->isNotEmpty())
            <form method="POST" action="{{ route('hotel.notifications.clear') }}" onsubmit="return confirm('{{ __('panel.clear_all_confirm') }}');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn--secondary" style="padding:0.45rem 0.85rem;font-size:0.82rem">{{ __('panel.clear_all') }}</button>
            </form>
        @endif
    </div>
@endsection

@section('content')
    @if($notifications->isEmpty())
        <div class="panel panel--empty">
            <p>{{ __('panel.no_notifications') }}</p>
        </div>
    @else
        <div class="notif-list">
            @foreach($notifications as $n)
                <div class="notif {{ $n->type === 'draft_approved' ? 'notif--success' : ($n->type === 'draft_rejected' ? 'notif--error' : '') }}">
                    <div class="notif__head">
                        <strong>{{ $n->title }}</strong>
                        <span class="notif__date">{{ $n->created_at->diffForHumans() }}</span>
                    </div>
                    @if($n->body)<p class="notif__body">{{ $n->body }}</p>@endif
                </div>
            @endforeach
        </div>
        @if($notifications->hasPages())
            <div class="pagination-wrap">{{ $notifications->links() }}</div>
        @endif
    @endif
@endsection
