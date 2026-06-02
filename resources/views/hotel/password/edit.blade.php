@extends('hotel.layouts.app', [
    'title' => __('panel.pwd_page_title'),
    'currentRoute' => 'password',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ __('panel.pwd_eyebrow') }}</span>
            <h1>{{ __('panel.pwd_heading') }}</h1>
            <p class="topbar__sub">{{ __('panel.pwd_subtitle') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="POST" action="{{ route('hotel.password.update') }}" class="form">
        @csrf
        @method('PUT')

        <div class="form-section">
            <h2 class="form-section__title">{{ __('panel.pwd_heading') }}</h2>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="current_password">{{ __('panel.pwd_current_label') }}</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password">
                    @error('current_password')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="password">{{ __('panel.pwd_new_label') }}</label>
                    <input id="password" name="password" type="password" required minlength="10" autocomplete="new-password">
                    <span class="field__hint">{{ __('panel.pwd_min_hint') }}</span>
                    @error('password')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="password_confirmation">{{ __('panel.pwd_confirm_label') }}</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="10" autocomplete="new-password">
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn--primary">{{ __('panel.pwd_submit_btn') }}</button>
        </div>
    </form>
@endsection
