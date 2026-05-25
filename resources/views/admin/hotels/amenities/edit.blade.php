@extends('admin.layouts.app', [
    'title' => 'Amenities · '.$hotel->nombre,
    'currentRoute' => 'hotels',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.edit', $hotel) }}" class="topbar__back">← {{ $hotel->nombre }}</a>
            <h1>Servicios y equipamiento</h1>
            <p class="topbar__sub">Marca todos los que el alojamiento ofrece. Aparecerán en la sección "Detalles" de la web premium.</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.hotels.amenities.update', $hotel) }}" class="form">
        @csrf
        @method('PUT')

        @foreach($categories as $cat)
            @php
                $items = $amenitiesByCategory[$cat->slug] ?? collect();
                if ($items->isEmpty()) continue;
                $catLabel = $cat->translations->firstWhere('idioma', $locale)?->label
                    ?? $cat->translations->firstWhere('idioma', 'en')?->label
                    ?? $cat->slug;
            @endphp
            <div class="form-section">
                <h2 class="form-section__title">{{ $catLabel }}</h2>
                <div class="amenity-picker">
                    @foreach($items as $amenity)
                        @php
                            $label = $amenity->translations->firstWhere('idioma', $locale)?->label
                                ?? $amenity->translations->firstWhere('idioma', 'en')?->label
                                ?? $amenity->slug;
                            $isSelected = isset($selected[$amenity->id]);
                        @endphp
                        <label class="amenity-pick">
                            <input type="checkbox" name="amenities[]" value="{{ $amenity->id }}" @checked($isSelected)>
                            <span class="amenity-pick__icon" aria-hidden="true">
                                @if($amenity->icon_svg)
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="{{ $amenity->icon_svg }}"/>
                                    </svg>
                                @endif
                            </span>
                            <span class="amenity-pick__label">{{ $label }}</span>
                            <span class="amenity-pick__check">✓</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="form-footer">
            <a href="{{ route('admin.hotels.edit', $hotel) }}" class="btn btn--ghost">Cancelar</a>
            <button type="submit" class="btn btn--primary">Guardar amenities</button>
        </div>
    </form>
@endsection
