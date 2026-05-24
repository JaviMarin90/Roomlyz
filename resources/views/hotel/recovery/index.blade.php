@extends('hotel.layouts.app', [
    'title' => 'Recuperar dominio · Roomlyz',
    'currentRoute' => 'recovery',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('hotel.dashboard') }}" class="topbar__back">← Tu panel</a>
            <h1>Recuperar tu dominio</h1>
            <p class="topbar__sub">Una opción especial para quedarte el dominio sin contratar suscripción.</p>
        </div>
    </div>
@endsection

@section('content')
    @if(request('status') === 'success')
        <div class="flash flash--success">¡Pago recibido! Te escribiremos en menos de 24 horas con las instrucciones para transferir el dominio a tu registrador habitual.</div>
    @endif
    @if(request('status') === 'cancel')
        <div class="flash flash--error">Cancelaste el proceso. La oferta sigue disponible si cambias de opinión.</div>
    @endif

    @if($paid)
        <div class="panel">
            <div class="panel__head">
                <h2>Pago completado</h2>
                <span class="badge badge--activo">Pagado el {{ $hotel->recovery_offer_paid_at->format('d/m/Y') }}</span>
            </div>
            <p class="field__hint">
                Gracias por confiar en nosotros. Te hemos enviado un correo a <strong>{{ $hotel->email_contacto ?? 'tu email' }}</strong>
                con los siguientes pasos para transferir <strong>{{ $hotel->dominio_demo }}</strong> al registrador que prefieras.
                Si en 24h no lo has recibido, escríbenos por WhatsApp.
            </p>
        </div>
    @else
        {{-- Cabecera de la oferta --}}
        <div class="recovery">
            <div class="recovery__header">
                <span class="recovery__eyebrow">Oferta personalizada para tu hotel</span>
                <h2 class="recovery__h2">Quédate {{ $hotel->dominio_demo }} sin contratar suscripción.</h2>
                <p class="recovery__lead">
                    Sabemos que no todos los hoteles necesitan una web mensual. Si solo quieres recuperar tu dominio
                    para gestionarlo tú directamente en tu registrador habitual (Porkbun, Internom, GoDaddy o el que uses),
                    te lo ponemos fácil con un único pago.
                </p>
                <div class="recovery__price">
                    <strong>{{ $price }}€</strong>
                    <span>pago único · IVA incluido</span>
                </div>
            </div>

            <div class="recovery__what-includes">
                <h3>Qué incluye este pago</h3>
                <ul>
                    <li>
                        <strong>Transferencia del dominio a tu registrador.</strong>
                        Te enviamos el código de autorización (auth code) para que lo importes
                        donde tú quieras: Porkbun, GoDaddy, Internom, Cloudflare, el que uses habitualmente.
                    </li>
                    <li>
                        <strong>Cero permanencia, cero suscripción.</strong>
                        Es un pago único. Después, el dominio es 100% tuyo y nosotros desaparecemos.
                    </li>
                    <li>
                        <strong>Custodia segura hasta la transferencia.</strong>
                        Mientras gestionamos el traspaso, tu dominio sigue activo y operativo, sin
                        ventana de caducidad ni riesgo de que vuelva al mercado.
                    </li>
                    <li>
                        <strong>Soporte por WhatsApp durante la transferencia.</strong>
                        Si tu registrador tiene un proceso raro o te pide algo que no entiendes,
                        te acompañamos paso a paso.
                    </li>
                </ul>
            </div>

            {{-- Explicación honesta del precio --}}
            <div class="recovery__why-price">
                <h3>Por qué {{ $price }}€ y no el coste del dominio</h3>
                <p>
                    Un dominio cuesta entre 12 y 15€/año en cualquier registrador. La diferencia
                    cubre el trabajo que ya hicimos antes de que tú llegaras aquí:
                </p>
                <ul>
                    <li>Detectar que <strong>{{ $hotel->dominio_demo }}</strong> había caducado y estaba a punto de caer en manos de revendedores.</li>
                    <li>Registrarlo antes de que lo hiciera otro y custodiarlo.</li>
                    <li>Levantar una landing temporal con tu marca y tus datos de Booking apuntando a tu hotel — para que no perdieras tráfico durante este tiempo.</li>
                    <li>Configurar DNS, SSL, hosting y traducciones para que tu web siguiera funcionando.</li>
                    <li>Gestionar el proceso administrativo de transferencia ahora.</li>
                </ul>
                <p>
                    Para nosotros tampoco es un gran negocio — pero al menos recuperamos las horas
                    invertidas. Y para ti es la garantía de no perder tu marca digital por una
                    factura olvidada.
                </p>
            </div>

            {{-- Comparativa con la suscripción --}}
            <div class="recovery__alt">
                <h3>¿No prefieres mantener la web?</h3>
                <p>
                    Si te llamó la atención la landing que ya tenemos publicada con tus datos,
                    puedes <a href="{{ route('hotel.billing.index') }}">contratar el plan Basic por {{ config('roomlyz.plans.basic.price') }}€/mes</a>
                    y nos encargamos nosotros del mantenimiento, las traducciones y el SEO. Tu web sigue siendo tuya,
                    sin permanencia.
                </p>
            </div>

            {{-- Botón de pago --}}
            <div class="recovery__action">
                <form method="POST" action="{{ route('hotel.recovery.checkout') }}">
                    @csrf
                    <button type="submit" class="btn btn--primary recovery__btn">
                        Recuperar mi dominio por {{ $price }}€
                    </button>
                </form>
                <p class="recovery__legal">
                    Pago seguro vía Stripe. Recibirás factura en PDF. Tras el pago te escribimos en menos
                    de 24h con las instrucciones de transferencia.
                </p>
            </div>
        </div>
    @endif
@endsection
