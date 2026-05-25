@extends('admin.layouts.app', [
    'title' => __('admin.hotel_edit_title'),
    'currentRoute' => 'hotels',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.index') }}" class="topbar__back">← {{ __('admin.nav_hotels') }}</a>
            <h1>{{ __('admin.hotel_edit_h1', ['name' => $hotel->nombre]) }}</h1>
            <p class="topbar__sub">{{ __('admin.hotel_edit_sub') }}</p>
        </div>
        <div class="topbar__actions" style="display:flex;gap:0.5rem">
            <a href="{{ route('admin.hotels.rooms.index', $hotel) }}" class="btn btn--secondary">Habitaciones</a>
            <a href="{{ route('admin.hotels.amenities.edit', $hotel) }}" class="btn btn--secondary">Amenities</a>
            @if(Route::has('admin.hotels.contents.index'))
                <a href="{{ route('admin.hotels.contents.index', $hotel) }}" class="btn btn--secondary">
                    {{ __('admin.hotel_btn_edit_content') }}
                </a>
            @endif
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.hotels.update', $hotel) }}" class="form" novalidate>
        @csrf
        @method('PUT')

        @include('admin.hotels.partials.form-fields')

        <div class="form-footer">
            <a href="{{ route('admin.hotels.index') }}" class="btn btn--ghost">
                {{ __('admin.hotel_btn_cancel') }}
            </a>
            <button type="submit" class="btn btn--primary">
                {{ __('admin.hotel_btn_save') }}
            </button>
        </div>
    </form>

    {{-- Publicación --}}
    @php
        $publishDomain = $hotel->dominio_custom ?: $hotel->dominio_demo;
    @endphp
    <div class="publish-zone">
        <div class="publish-zone__head">
            <h2>{{ __('admin.publish_section_title') }}</h2>
            <p>{{ __('admin.publish_section_sub') }}</p>
        </div>

        @if($errors->has('publish'))
            <div class="flash flash--error">{{ $errors->first('publish') }}</div>
        @endif

        @if(! $publishDomain)
            <div class="flash flash--error">{{ __('admin.publish_no_domain') }}</div>
        @else
            <div class="publish-zone__target">
                <span class="field__hint">{{ __('admin.publish_target_domain') }}</span>
                <ul>
                    <li>https://{{ $publishDomain }}</li>
                    <li>https://www.{{ $publishDomain }} (redirige al apex)</li>
                </ul>
            </div>

            <div class="publish-zone__checks">
                <strong>{{ __('admin.publish_preconditions') }}</strong>
                <ol>
                    <li>{{ __('admin.publish_pre_1', [
                        'domain' => $publishDomain,
                    ]) }}</li>
                    <li>{{ __('admin.publish_pre_2') }}</li>
                    <li>{{ __('admin.publish_pre_3') }}</li>
                </ol>
            </div>

            <form method="POST" action="{{ route('admin.hotels.publish', $hotel) }}"
                  class="publish-zone__form"
                  onsubmit="return confirm('Esto va a tocar Nginx en producción y emitir SSL. ¿Continuar?');">
                @csrf
                <div class="field">
                    <label for="publish_confirmation">
                        {{ __('admin.publish_confirm_label', ['slug' => $hotel->slug]) }}
                    </label>
                    <input id="publish_confirmation" name="confirmation" type="text" required autocomplete="off">
                    @error('confirmation')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn--primary">
                    {{ __('admin.publish_btn') }}
                </button>
            </form>
        @endif
    </div>

    {{-- Zona peligrosa --}}
    <div class="danger-zone">
        <div class="danger-zone__head">
            <h2>{{ __('admin.hotel_section_danger') }}</h2>
        </div>
        <p class="danger-zone__warn">{{ __('admin.hotel_delete_warning') }}</p>

        <form method="POST" action="{{ route('admin.hotels.destroy', $hotel) }}" class="danger-zone__form"
              onsubmit="return confirm('¿Eliminar el hotel {{ $hotel->nombre }}? Esta acción no se puede deshacer.');">
            @csrf
            @method('DELETE')
            <div class="field">
                <label for="confirmation">
                    {{ __('admin.hotel_delete_confirm_label', ['slug' => $hotel->slug]) }}
                </label>
                <input id="confirmation" name="confirmation" type="text" required autocomplete="off"
                       placeholder="{{ __('admin.hotel_delete_confirm_placeholder') }}">
                @error('confirmation')<span class="field__error">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="btn btn--danger">
                {{ __('admin.hotel_btn_delete') }}
            </button>
        </form>
    </div>
@endsection
