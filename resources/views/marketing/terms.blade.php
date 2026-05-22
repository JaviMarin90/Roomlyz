@extends('marketing.layouts.app', [
    'title' => __('roomlyz.terms').' · Roomlyz',
    'description' => __('marketing.default_description'),
])

@section('content')
    <section class="legal">
        <div class="container">
            <span class="eyebrow">{{ __('marketing.footer_legal') }}</span>
            <h1 class="legal__h1">{{ __('roomlyz.terms') }}</h1>
            <p class="legal__date">Última actualización: {{ date('Y-m-d') }}</p>
            <article class="legal__body">
                <p>Al contratar Roomlyz aceptas el servicio en su modalidad de suscripción mensual gestionada por Stripe.</p>
                <h2>Servicio</h2>
                <p>Roomlyz proporciona alojamiento web, dominio propio y panel de gestión para hoteles, B&B y casas rurales. El motor de reservas lo aporta el canal elegido por el cliente (Booking u otros), no Roomlyz.</p>
                <h2>Pagos y cancelación</h2>
                <p>Cobro mensual recurrente vía Stripe. Puedes cancelar en cualquier momento desde el panel del cliente. La cancelación tiene efecto al final del periodo en curso.</p>
                <h2>Limitaciones</h2>
                <p>No se permite contenido ilegal, fraudulento ni que infrinja derechos de terceros.</p>
            </article>
        </div>
    </section>
@endsection
