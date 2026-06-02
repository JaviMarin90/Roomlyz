@extends('admin.layouts.app', [
    'title' => 'Notificaciones · Roomlyz',
    'currentRoute' => 'notifications',
])

@php
    // Icono (emoji) y color del círculo según el tipo de notificación.
    $icons = [
        'subscription_created' => ['e' => '🎉', 'c' => 'ok'],
        'subscription_renewed' => ['e' => '🔁', 'c' => 'info'],
        'subscription_canceled' => ['e' => '⚠️', 'c' => 'warn'],
        'fiscal_updated' => ['e' => '🧾', 'c' => 'info'],
        'demo_expiring' => ['e' => '⏰', 'c' => 'warn'],
    ];
    $iconFor = fn ($t) => $icons[$t] ?? ['e' => '🔔', 'c' => 'mute'];
@endphp

@section('topbar')
    <div class="topbar__row">
        <div>
            <h1>Notificaciones</h1>
            <p class="topbar__sub">Avisos de suscripciones, cancelaciones, renovaciones, datos fiscales y demos a punto de expirar.</p>
        </div>
        @if($unread->isNotEmpty())
            <div class="topbar__actions">
                <form method="POST" action="{{ route('admin.notifications.read_all') }}">
                    @csrf
                    <button type="submit" class="btn btn--secondary">Marcar todas como leídas</button>
                </form>
            </div>
        @endif
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    {{-- ───────── Sin leer ───────── --}}
    <h2 class="notif-group-title">Sin leer @if($unread->isNotEmpty())<span class="notif-count">{{ $unread->count() }}</span>@endif</h2>

    @forelse($unread as $n)
        @php $ic = $iconFor($n->type); @endphp
        <article class="notif notif--unread">
            <span class="notif__icon notif__icon--{{ $ic['c'] }}">{{ $ic['e'] }}</span>
            <div class="notif__main">
                <h3 class="notif__title">{{ $n->title }}</h3>
                @if($n->body)<p class="notif__text">{{ $n->body }}</p>@endif
                <div class="notif__meta">
                    <span>{{ $n->created_at->diffForHumans() }}</span>
                    @if($n->hotel)
                        · <a href="{{ route('admin.hotels.edit', $n->hotel) }}">Ver {{ $n->hotel->nombre }}</a>
                    @endif
                </div>
            </div>
            <div class="notif__actions">
                <form method="POST" action="{{ route('admin.notifications.read', $n) }}">
                    @csrf
                    <button type="submit" class="notif__btn" title="Marcar como leída">✓ Leída</button>
                </form>
                <form method="POST" action="{{ route('admin.notifications.destroy', $n) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="notif__btn notif__btn--del" title="Eliminar" aria-label="Eliminar">✕</button>
                </form>
            </div>
        </article>
    @empty
        <div class="notif-empty">
            <span class="notif-empty__icon">🔔</span>
            <p>No tienes notificaciones sin leer.</p>
        </div>
    @endforelse

    {{-- ───────── Leídas ───────── --}}
    @if($read->isNotEmpty())
        <h2 class="notif-group-title notif-group-title--read">Leídas <small>(se borran solas a los 7 días)</small></h2>
        @foreach($read as $n)
            @php $ic = $iconFor($n->type); @endphp
            <article class="notif notif--read">
                <span class="notif__icon notif__icon--{{ $ic['c'] }}">{{ $ic['e'] }}</span>
                <div class="notif__main">
                    <h3 class="notif__title">{{ $n->title }}</h3>
                    @if($n->body)<p class="notif__text">{{ $n->body }}</p>@endif
                    <div class="notif__meta">
                        <span>{{ $n->created_at->diffForHumans() }}</span>
                        @if($n->hotel)
                            · <a href="{{ route('admin.hotels.edit', $n->hotel) }}">Ver {{ $n->hotel->nombre }}</a>
                        @endif
                    </div>
                </div>
                <div class="notif__actions">
                    <form method="POST" action="{{ route('admin.notifications.destroy', $n) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="notif__btn notif__btn--del" title="Eliminar" aria-label="Eliminar">✕</button>
                    </form>
                </div>
            </article>
        @endforeach
    @endif
@endsection
