@extends('hotel.layouts.app', ['title' => __('panel.tickcreate_title'), 'currentRoute' => 'tickets'])

@section('topbar')
    <a href="{{ route('hotel.tickets.index') }}" class="topbar__back">← {{ __('panel.tickcreate_back_support') }}</a>
    <h1>{{ __('panel.tickcreate_heading') }}</h1>
    <p class="topbar__sub">{{ __('panel.tickcreate_subtitle') }}</p>
@endsection

@section('content')
    <form method="POST" action="{{ route('hotel.tickets.store') }}" class="form" novalidate>
        @csrf
        <div class="form-section">
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="subject">{{ __('panel.tickcreate_subject_label') }} <span class="req">*</span></label>
                    <input id="subject" name="subject" type="text" required maxlength="200"
                           value="{{ old('subject') }}"
                           placeholder="{{ __('panel.tickcreate_subject_placeholder') }}">
                    @error('subject')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field field--col-2">
                    <label for="body">{{ __('panel.tickcreate_body_label') }} <span class="req">*</span></label>
                    <textarea id="body" name="body" rows="8" required maxlength="10000"
                              placeholder="{{ __('panel.tickcreate_body_placeholder') }}">{{ old('body') }}</textarea>
                    @error('body')<span class="field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>
        <div class="form-footer">
            <a href="{{ route('hotel.tickets.index') }}" class="btn btn--ghost">{{ __('panel.tickcreate_cancel') }}</a>
            <button type="submit" class="btn btn--primary">{{ __('panel.tickcreate_submit') }}</button>
        </div>
    </form>
@endsection
