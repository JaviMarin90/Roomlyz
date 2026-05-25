@extends('admin.layouts.app', [
    'title' => 'Habitaciones · '.$hotel->nombre,
    'currentRoute' => 'hotels',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.edit', $hotel) }}" class="topbar__back">← {{ $hotel->nombre }}</a>
            <h1>Habitaciones / Unidades</h1>
            <p class="topbar__sub">{{ $hotel->rooms->count() }} habitación(es)</p>
        </div>
        <a href="{{ route('admin.hotels.rooms.create', $hotel) }}" class="btn btn--primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
            Nueva habitación
        </a>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    @if($hotel->rooms->isEmpty())
        <div class="panel panel--empty">
            <p>Este hotel aún no tiene habitaciones. {{ $hotel->property_type === 'villa' ? 'Para una villa, normalmente basta con UNA "habitación" que represente la villa completa.' : 'Crea habitaciones para que aparezcan en la sección "Las habitaciones" de la web premium.' }}</p>
            <a href="{{ route('admin.hotels.rooms.create', $hotel) }}" class="btn btn--primary">Crear primera habitación</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:60px">Orden</th>
                        <th>Nombre</th>
                        <th>Capacidad</th>
                        <th>Camas</th>
                        <th>Baños</th>
                        <th>m²</th>
                        <th>Fotos</th>
                        <th>Idiomas</th>
                        <th class="table__actions"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hotel->rooms as $room)
                        @php
                            $tr = $room->translations->firstWhere('idioma', $hotel->idioma_default)
                                ?? $room->translations->first();
                            $nLocales = $room->translations->count();
                        @endphp
                        <tr>
                            <td><strong>{{ $room->orden }}</strong></td>
                            <td>
                                <a href="{{ route('admin.hotels.rooms.edit', [$hotel, $room]) }}" class="table__name">
                                    {{ $tr?->nombre ?? '(sin nombre)' }}
                                </a>
                                <span class="table__slug">{{ $room->slug }}</span>
                            </td>
                            <td>{{ $room->capacity ?? '—' }}</td>
                            <td>{{ $room->beds ?? '—' }}</td>
                            <td>{{ $room->bathrooms ?? '—' }}</td>
                            <td>{{ $room->area_m2 ?? '—' }}</td>
                            <td>{{ count((array) $room->photos) }}</td>
                            <td>{{ $nLocales }} / {{ count($locales) }}</td>
                            <td class="table__actions">
                                <a href="{{ route('admin.hotels.rooms.edit', [$hotel, $room]) }}" class="table__btn">
                                    Editar
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
