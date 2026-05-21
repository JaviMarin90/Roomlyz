@extends('marketing.layouts.app', [
    'title' => __('roomlyz.privacy_policy').' · Roomlyz',
    'description' => __('marketing.default_description'),
])

@section('content')
    <section class="legal">
        <div class="container">
            <span class="eyebrow">{{ __('marketing.footer_legal') }}</span>
            <h1 class="legal__h1">{{ __('roomlyz.privacy_policy') }}</h1>
            <p class="legal__date">Última actualización: {{ date('Y-m-d') }}</p>
            <article class="legal__body">
                <p>Roomlyz es un servicio operado por Javier Marín. Tratamos los datos de hoteles clientes y usuarios finales conforme al RGPD.</p>
                <h2>Datos que recogemos</h2>
                <ul>
                    <li>Datos de contacto del hotel (nombre, email, teléfono, dirección).</li>
                    <li>Datos de uso de la web pública (analítica anónima).</li>
                    <li>Datos de pago procesados por Stripe (no almacenamos tarjetas).</li>
                </ul>
                <h2>Tus derechos</h2>
                <p>Acceso, rectificación, supresión, portabilidad, oposición y limitación. Para ejercerlos, contáctanos desde la <a href="{{ \App\Support\LocalizedUrl::to('contact', $currentLocale) }}">página de contacto</a>.</p>
                <h2>Encargados de tratamiento</h2>
                <ul>
                    <li>Stripe (pagos)</li>
                    <li>Brevo (email transaccional)</li>
                    <li>Hetzner (alojamiento en la UE)</li>
                </ul>
            </article>
        </div>
    </section>
@endsection
