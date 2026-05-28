@extends('admin.layouts.app', [
    'title' => ($isNew ? 'Nueva habitación' : 'Editar habitación').' · '.$hotel->nombre,
    'currentRoute' => 'hotels',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.rooms.index', $hotel) }}" class="topbar__back">← Habitaciones</a>
            <h1>{{ $isNew ? 'Nueva habitación' : 'Editar habitación' }}</h1>
            <p class="topbar__sub">{{ $hotel->nombre }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    @php $iconOptions = \App\Support\Icons::amenityOptions(); @endphp
    <form method="POST"
          action="{{ $isNew ? route('admin.hotels.rooms.store', $hotel) : route('admin.hotels.rooms.update', [$hotel, $room]) }}"
          enctype="multipart/form-data" class="form" data-room-form>
        @csrf
        @if(! $isNew)@method('PUT')@endif

        @include('admin.hotels.rooms._form-body', [
            'room' => $room,
            'translations' => $translations,
            'locales' => $locales,
            'iconOptions' => $iconOptions,
            'uid' => $room->id ?? 'new',
        ])

        <div class="form-footer">
            <a href="{{ route('admin.hotels.rooms.index', $hotel) }}" class="btn btn--ghost">Cancelar</a>
            <button type="submit" class="btn btn--primary">{{ $isNew ? 'Crear habitación' : 'Guardar cambios' }}</button>
        </div>
    </form>

    @if(! $isNew)
        <form method="POST" action="{{ route('admin.hotels.rooms.destroy', [$hotel, $room]) }}"
              onsubmit="return confirm('¿Eliminar esta habitación? Esta acción no se puede deshacer.');"
              class="danger-zone" style="margin-top:2rem">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn--danger">Eliminar habitación</button>
        </form>
    @endif

    @include('admin.hotels.rooms._feats-js')
@endsection
