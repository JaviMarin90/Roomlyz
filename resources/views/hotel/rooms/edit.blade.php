@extends('hotel.layouts.app', [
    'title' => ($isNew ? __('panel.roomsedit_title_new') : __('panel.roomsedit_title_edit')).' · Roomlyz',
    'currentRoute' => 'rooms',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('hotel.rooms.index') }}" class="topbar__back">← {{ __('panel.roomsedit_back') }}</a>
            <h1>{{ $isNew ? __('panel.roomsedit_title_new') : __('panel.roomsedit_title_edit') }}</h1>
            <p class="topbar__sub">{{ __('panel.roomsedit_topbar_sub') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @php $localeMeta = config('roomlyz.locales'); @endphp

    <form method="POST"
          action="{{ $isNew ? route('hotel.rooms.store') : route('hotel.rooms.update', $room) }}"
          class="form">
        @csrf
        @if(! $isNew)@method('PUT')@endif

        <div class="form-section">
            <h2 class="form-section__title">{{ __('panel.roomsedit_section_data') }}</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="slug">{{ __('panel.roomsedit_slug_label') }} <span class="req">*</span></label>
                    <input id="slug" name="slug" type="text" required maxlength="80"
                           pattern="^[a-z0-9]+(-[a-z0-9]+)*$"
                           value="{{ old('slug', $room->slug ?? '') }}">
                    <span class="field__hint">{{ __('panel.roomsedit_slug_hint') }}</span>
                </div>
                <div class="field">
                    <label for="orden">{{ __('panel.roomsedit_order') }}</label>
                    <input id="orden" name="orden" type="number" min="0" max="255"
                           value="{{ old('orden', $room->orden) }}">
                </div>
                <div class="field">
                    <label for="capacity">{{ __('panel.roomsedit_guests') }}</label>
                    <input id="capacity" name="capacity" type="number" min="0" max="50"
                           value="{{ old('capacity', $room->capacity) }}">
                </div>
                <div class="field">
                    <label for="beds">{{ __('panel.roomsedit_beds') }}</label>
                    <input id="beds" name="beds" type="number" min="0" max="50"
                           value="{{ old('beds', $room->beds) }}">
                </div>
                <div class="field">
                    <label for="bathrooms">{{ __('panel.roomsedit_bathrooms') }}</label>
                    <input id="bathrooms" name="bathrooms" type="number" min="0" max="50"
                           value="{{ old('bathrooms', $room->bathrooms) }}">
                </div>
                <div class="field">
                    <label for="area_m2">m²</label>
                    <input id="area_m2" name="area_m2" type="number" min="0" max="10000"
                           value="{{ old('area_m2', $room->area_m2) }}">
                </div>
            </div>
        </div>

        <div class="editor-card">
            <div class="editor-card__head">
                <h2>{{ __('panel.roomsedit_texts_by_language') }}</h2>
            </div>
            <nav class="editor-tabs" role="tablist">
                @foreach($enabled as $loc)
                    <button type="button" role="tab"
                            class="editor-tab {{ $loop->first ? 'is-active' : '' }}"
                            data-tab="r{{ $loc }}">
                        <img src="/img/flags/{{ $loc }}.svg" alt="" width="22" height="14">
                        <span>{{ $localeMeta[$loc]['native'] ?? strtoupper($loc) }}</span>
                    </button>
                @endforeach
            </nav>

            @foreach($enabled as $loc)
                @php $tr = $translations[$loc] ?? null; @endphp
                <div class="editor-panel {{ $loop->first ? 'is-active' : '' }}" data-panel="r{{ $loc }}">
                    <div class="ed-field">
                        <div class="ed-field__head"><label>{{ __('panel.roomsedit_name') }}</label></div>
                        <input type="text" name="t[{{ $loc }}][nombre]" maxlength="150"
                               value="{{ old('t.'.$loc.'.nombre', $tr?->nombre) }}">
                    </div>
                    <div class="ed-field">
                        <div class="ed-field__head"><label>{{ __('panel.roomsedit_subtitle') }}</label></div>
                        <input type="text" name="t[{{ $loc }}][subtitulo]" maxlength="200"
                               value="{{ old('t.'.$loc.'.subtitulo', $tr?->subtitulo) }}">
                    </div>
                    <div class="ed-field">
                        <div class="ed-field__head"><label>{{ __('panel.roomsedit_description_html') }}</label></div>
                        <textarea name="t[{{ $loc }}][descripcion_html]" rows="6" maxlength="20000">{{ old('t.'.$loc.'.descripcion_html', $tr?->descripcion_html) }}</textarea>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="form-footer">
            <a href="{{ route('hotel.rooms.index') }}" class="btn btn--ghost">{{ __('panel.roomsedit_cancel') }}</a>
            <button type="submit" class="btn btn--primary">{{ __('panel.roomsedit_submit_approval') }}</button>
        </div>
    </form>

    <script @nonce>
    document.querySelectorAll('.editor-tab').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var tab = btn.dataset.tab;
            document.querySelectorAll('.editor-tab').forEach(function (b) { b.classList.toggle('is-active', b.dataset.tab === tab); });
            document.querySelectorAll('.editor-panel').forEach(function (p) { p.classList.toggle('is-active', p.dataset.panel === tab); });
        });
    });
    </script>
@endsection
