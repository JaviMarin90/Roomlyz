@extends('hotel.layouts.app', [
    'title' => 'Habitaciones · Roomlyz',
    'currentRoute' => 'rooms',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">Tu web</span>
            <h1>Habitaciones</h1>
            <p class="topbar__sub">{{ $hotel->rooms->count() }} habitación(es). Tus cambios pasan por revisión antes de publicarse.</p>
        </div>
        <a href="{{ route('hotel.rooms.create') }}" class="btn btn--primary">+ Nueva habitación</a>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif
    @if($pendingCount > 0)
        <div class="flash" style="background:#fef6e1;border:1px solid #f5d390;color:#7c5e16;padding:0.8rem 1rem;border-radius:8px;margin-bottom:1rem">
            Tienes <strong>{{ $pendingCount }}</strong> cambio{{ $pendingCount > 1 ? 's' : '' }} pendiente{{ $pendingCount > 1 ? 's' : '' }} de revisión.
        </div>
    @endif

    @if($hotel->rooms->isEmpty())
        <div class="panel panel--empty">
            <p>Aún no tienes habitaciones añadidas. Para una villa o casa rural, normalmente basta con UNA habitación que represente el alojamiento entero.</p>
            <a href="{{ route('hotel.rooms.create') }}" class="btn btn--primary">Añadir primera habitación</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Huéspedes</th>
                        <th>Camas</th>
                        <th>Baños</th>
                        <th>m²</th>
                        <th class="table__actions"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hotel->rooms as $room)
                        @php
                            $tr = $room->translations->firstWhere('idioma', $hotel->idioma_default ?? 'es')
                                ?? $room->translations->first();
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('hotel.rooms.edit', $room) }}" class="table__name">{{ $tr?->nombre ?? '(sin nombre)' }}</a>
                                <span class="table__slug">{{ $room->slug }}</span>
                            </td>
                            <td>{{ $room->capacity ?? '—' }}</td>
                            <td>{{ $room->beds ?? '—' }}</td>
                            <td>{{ $room->bathrooms ?? '—' }}</td>
                            <td>{{ $room->area_m2 ?? '—' }}</td>
                            <td class="table__actions">
                                <a href="{{ route('hotel.rooms.edit', $room) }}" class="btn btn--secondary" style="padding:0.4rem 0.8rem;font-size:0.8rem">Editar</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
