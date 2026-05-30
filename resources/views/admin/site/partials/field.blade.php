{{-- Campo de texto generico. Params: $name, $label, $value, $rows?, $hint?, $type?, $maxlength? --}}
<div class="ed-field">
    <div class="ed-field__head">
        <label>{{ $label }}</label>
        @if(!empty($hint))<span class="ed-field__hint">{{ $hint }}</span>@endif
    </div>
    @if(($rows ?? 0) > 0)
        <textarea name="{{ $name }}" rows="{{ $rows }}" @if(!empty($maxlength))maxlength="{{ $maxlength }}"@endif>{{ $value }}</textarea>
    @else
        <input type="{{ $type ?? 'text' }}" name="{{ $name }}" value="{{ $value }}" @if(!empty($maxlength))maxlength="{{ $maxlength }}"@endif>
    @endif
</div>
