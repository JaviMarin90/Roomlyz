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
        'reminder' => ['e' => '📌', 'c' => 'info'],
    ];
    $iconFor = fn ($t) => $icons[$t] ?? ['e' => '🔔', 'c' => 'mute'];
@endphp

@section('topbar')
    <div class="topbar__row">
        <div>
            <h1>Notificaciones</h1>
            <p class="topbar__sub">Avisos de suscripciones, cancelaciones, renovaciones, datos fiscales, demos a punto de expirar y tus recordatorios.</p>
        </div>
        <div class="topbar__actions">
            <a href="{{ route('admin.notifications.create') }}" class="btn btn--primary">+ Crear notificación</a>
            @if($unread->isNotEmpty())
                <form method="POST" action="{{ route('admin.notifications.read_all') }}">
                    @csrf
                    <button type="submit" class="btn btn--secondary">Marcar todas como leídas</button>
                </form>
            @endif
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    {{-- ───────── Pestañas ───────── --}}
    <div class="notif-tabs" role="tablist">
        <button type="button" class="notif-tab is-active" data-tab="unread">
            Sin leer @if($unread->isNotEmpty())<span class="notif-count">{{ $unread->count() }}</span>@endif
        </button>
        <button type="button" class="notif-tab" data-tab="read">Leídas</button>
        <button type="button" class="notif-tab" data-tab="scheduled">
            Programadas @if($scheduled->isNotEmpty())<span class="notif-count">{{ $scheduled->count() }}</span>@endif
        </button>
    </div>

    {{-- ───────── Sin leer ───────── --}}
    <div class="notif-panel" data-panel="unread">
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
    </div>

    {{-- ───────── Leídas ───────── --}}
    <div class="notif-panel" data-panel="read" hidden>
        @forelse($read as $n)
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
        @empty
            <div class="notif-empty">
                <span class="notif-empty__icon">📭</span>
                <p>Aún no hay notificaciones leídas.</p>
            </div>
        @endforelse
        @if($read->isNotEmpty())
            <p class="notif__text" style="text-align:center;margin-top:1rem">Las leídas se borran solas a los 7 días.</p>
        @endif
    </div>

    {{-- ───────── Programadas ───────── --}}
    <div class="notif-panel" data-panel="scheduled" hidden>
        @forelse($scheduled as $n)
            @php $ic = $iconFor($n->type); @endphp
            <article class="notif notif--scheduled">
                <span class="notif__icon notif__icon--{{ $ic['c'] }}">{{ $ic['e'] }}</span>
                <div class="notif__main">
                    <h3 class="notif__title">{{ $n->title }}</h3>
                    @if($n->body)<p class="notif__text">{{ $n->body }}</p>@endif
                    <div class="notif__meta">
                        <span>⏰ Salta el {{ $n->scheduled_for->format('d/m/Y') }} a las {{ $n->scheduled_for->format('H:i') }} ({{ $n->scheduled_for->diffForHumans() }})</span>
                        @if($n->hotel)
                            · <a href="{{ route('admin.hotels.edit', $n->hotel) }}">Ver {{ $n->hotel->nombre }}</a>
                        @endif
                    </div>
                </div>
                <div class="notif__actions">
                    <a href="{{ route('admin.notifications.edit', $n) }}" class="notif__btn" title="Editar">✎ Editar</a>
                    <form method="POST" action="{{ route('admin.notifications.destroy', $n) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="notif__btn notif__btn--del" title="Eliminar" aria-label="Eliminar">✕</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="notif-empty">
                <span class="notif-empty__icon">📌</span>
                <p>No tienes recordatorios programados. Crea uno con «+ Crear notificación».</p>
            </div>
        @endforelse
    </div>

    <script @nonce>
        (function () {
            const tabs = document.querySelectorAll('.notif-tab');
            const panels = document.querySelectorAll('.notif-panel');
            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const target = tab.dataset.tab;
                    tabs.forEach((t) => t.classList.toggle('is-active', t === tab));
                    panels.forEach((p) => { p.hidden = (p.dataset.panel !== target); });
                });
            });
        })();
    </script>
@endsection
