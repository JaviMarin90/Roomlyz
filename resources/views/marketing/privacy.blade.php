@extends('marketing.layouts.app', [
    'title' => __('roomlyz.privacy_policy').' · Roomlyz',
    'description' => __('marketing.default_description'),
])
@section('content')
    <section class="section">
        <div class="container" style="max-width:760px">
            <h1 style="font-size:clamp(2rem,4vw,2.8rem);margin-bottom:1rem">{{ __('roomlyz.privacy_policy') }}</h1>
            <p style="color:var(--color-mute);font-size:0.92rem">{{ date('Y-m-d') }}</p>
            <article style="margin-top:2rem;color:var(--color-mute);line-height:1.75">
                <p>Roomlyz es un servicio operado por Javier Marín. Tratamos los datos de hoteles clientes y usuarios finales conforme al RGPD.</p>
                <h2 style="color:var(--color-ink);margin-top:2rem">Datos que recogemos</h2>
                <ul>
                    <li>Datos de contacto del hotel (nombre, email, teléfono, dirección).</li>
                    <li>Datos de uso de la web pública (analítica anónima).</li>
                    <li>Datos de pago procesados por Stripe (no almacenamos tarjetas).</li>
                </ul>
                <h2 style="color:var(--color-ink);margin-top:2rem">Tus derechos</h2>
                <p>Acceso, rectificación, supresión, portabilidad, oposición y limitación. Para ejercerlos: <a href="mailto:{{ config('roomlyz.superadmin_email') }}" style="color:var(--color-brand)">{{ config('roomlyz.superadmin_email') }}</a>.</p>
                <h2 style="color:var(--color-ink);margin-top:2rem">Encargados de tratamiento</h2>
                <ul>
                    <li>Stripe (pagos)</li>
                    <li>Brevo (email transaccional)</li>
                    <li>Hetzner (alojamiento en la UE)</li>
                </ul>
            </article>
        </div>
    </section>
@endsection
