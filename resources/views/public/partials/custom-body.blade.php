{{-- Código personalizado del hotel inyectado antes de </body> (admin → «Head/Body»). --}}
@if(! empty($hotel->custom_body))
    {!! \App\Support\CustomCode::prepare($hotel->custom_body) !!}
@endif
