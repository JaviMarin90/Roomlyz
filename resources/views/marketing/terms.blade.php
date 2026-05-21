@extends('marketing.layouts.app', [
    'title' => __('roomlyz.terms').' · Roomlyz',
    'description' => __('marketing.default_description'),
])
@section('content')
    <section class="section">
        <div class="container" style="max-width:760px">
            <h1 style="font-size:clamp(2rem,4vw,2.8rem);margin-bottom:1rem">{{ __('roomlyz.terms') }}</h1>
            <p style="color:var(--color-mute);font-size:0.92rem">{{ date('Y-m-d') }}</p>
            <article style="margin-top:2rem;color:var(--color-mute);line-height:1.75">
                <p>Al contratar Roomlyz aceptas el servicio en su modalidad de suscripción mensual gestionada por Stripe.</p>
                <h2 style="color:var(--color-ink);margin-top:2rem">Servicio</h2>
                <p>Roomlyz proporciona alojamiento, dominio (subdominio en *.roomlyz.com o dominio propio en planes Premium) y panel de gestión para hoteles, B&B y casas rurales.</p>
                <h2 style="color:var(--color-ink);margin-top:2rem">Pagos y cancelación</h2>
                <p>Cobro mensual recurrente vía Stripe. Puedes cancelar en cualquier momento desde el panel del cliente. La cancelación tiene efecto al final del periodo en curso.</p>
                <h2 style="color:var(--color-ink);margin-top:2rem">Limitaciones</h2>
                <p>No se permite contenido ilegal, fraudulento ni que infrinja derechos de terceros.</p>
            </article>
        </div>
    </section>
@endsection
