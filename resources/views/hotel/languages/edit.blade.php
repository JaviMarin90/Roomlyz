@extends('hotel.layouts.app', [
    'title' => __('panel.languages_title').' · Roomlyz',
    'currentRoute' => 'languages',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ __('panel.your_web') }}</span>
            <h1>{{ __('panel.languages_title') }}</h1>
            <p class="topbar__sub">{{ __('panel.languages_sub', ['max' => $maxLangs]) }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="POST" action="{{ route('hotel.languages.update') }}" class="form">
        @csrf
        @method('PUT')

        <div class="form-section">
            <h2 class="form-section__title">{{ __('panel.languages_select') }}</h2>
            <p class="field__hint" style="margin-bottom:1rem">
                {{ __('panel.languages_plan_max', ['max' => $maxLangs, 'plan' => ucfirst($hotel->plan_activo)]) }}
            </p>

            <div class="amenity-picker" id="langPicker">
                @foreach($allLocales as $code => $loc)
                    <label class="amenity-pick">
                        <input type="checkbox" name="languages[]" value="{{ $code }}"
                               @checked(in_array($code, $enabled, true))
                               data-lang-input
                               data-max="{{ $maxLangs }}">
                        <span class="amenity-pick__icon" aria-hidden="true">
                            <img src="/img/flags/{{ $code }}.svg" width="22" height="14" alt="">
                        </span>
                        <span class="amenity-pick__label">{{ $loc['native'] }}</span>
                        <span class="amenity-pick__check">✓</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">{{ __('panel.languages_default') }}</h2>
            <p class="field__hint" style="margin-bottom:0.8rem">{{ __('panel.languages_default_sub') }}</p>
            <div class="field">
                <select name="idioma_default" required>
                    @foreach($allLocales as $code => $loc)
                        <option value="{{ $code }}" @selected($hotel->idioma_default === $code)>{{ $loc['native'] }}</option>
                    @endforeach
                </select>
                @error('idioma_default')<span class="field__error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn--primary">{{ __('panel.send_for_approval') }}</button>
        </div>
    </form>

    <script @nonce>
    // Limita la selección al max permitido por el plan
    (function () {
        var inputs = document.querySelectorAll('[data-lang-input]');
        var max = parseInt(inputs[0]?.dataset.max || '7', 10);
        function refresh() {
            var n = Array.from(inputs).filter(i => i.checked).length;
            inputs.forEach(i => {
                if (! i.checked && n >= max) i.disabled = true;
                else i.disabled = false;
            });
        }
        inputs.forEach(i => i.addEventListener('change', refresh));
        refresh();
    })();
    </script>
@endsection
