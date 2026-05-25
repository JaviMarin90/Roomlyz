@extends('hotel.layouts.app', [
    'title' => 'Comprar dominio · Roomlyz',
    'currentRoute' => 'domain',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('hotel.dashboard') }}" class="topbar__back">← Mi panel</a>
            <h1>Quédate el dominio en propiedad</h1>
            <p class="topbar__sub">Pago único. Sin permanencia. El dominio pasa a tu nombre.</p>
        </div>
    </div>
@endsection

@section('content')
    @if(request('status') === 'success')
        <div class="flash flash--success">¡Pago recibido! Te escribiremos en menos de 24h con las instrucciones para transferir el dominio a tu registrador habitual.</div>
    @endif
    @if(request('status') === 'cancel')
        <div class="flash flash--error">Cancelaste el proceso. La opción sigue disponible cuando quieras.</div>
    @endif

    @if($alreadyPaid)
        <div class="panel">
            <div class="panel__head">
                <h2>Dominio ya pagado</h2>
                <span class="badge badge--activo">Pagado</span>
            </div>
            <p style="margin:0;color:var(--ink-soft)">
                El dominio <strong>{{ $hotel->dominio_demo }}</strong> ya está pagado. Si quieres transferirlo a tu registrador, contacta con nosotros y te enviamos el código de autorización.
            </p>
        </div>
    @else
        <div class="recovery">
            <div class="recovery__header">
                <span class="recovery__eyebrow">Oferta única</span>
                <h2 class="recovery__h2">Compra {{ $hotel->dominio_demo }} y haz que sea tuyo</h2>
                <p class="recovery__lead">
                    Tu dominio está registrado a nombre de Roomlyz para garantizar su disponibilidad mientras eres cliente.
                    Si en algún momento quieres que figure a tu nombre — o llevártelo si cambias de proveedor — puedes comprarlo con un pago único de <strong>{{ $price }}€ (IVA incl.)</strong>.
                </p>
                <div class="recovery__price">
                    <strong>{{ $price }}€</strong>
                    <span>pago único · IVA incluido</span>
                </div>
            </div>

            <div class="recovery__what-includes">
                <h3>Qué incluye</h3>
                <ul>
                    <li><strong>Transferencia a tu registrador.</strong> Te enviamos el código auth para que lo importes a Porkbun, GoDaddy, Internom, Cloudflare o el que uses.</li>
                    <li><strong>Cero permanencia, cero cuotas.</strong> Pago único. Después el dominio es 100% tuyo.</li>
                    <li><strong>Sigues con tu plan de Roomlyz</strong> si quieres — la web sigue funcionando en tu dominio mientras pagues mensualidad.</li>
                    <li><strong>Si cancelas la suscripción</strong> y tienes el dominio, te llevas TODO: dominio + el contenido en zip.</li>
                </ul>
            </div>

            <div class="recovery__action">
                <form method="POST" action="{{ route('hotel.domain.checkout') }}">
                    @csrf
                    <button type="submit" class="btn btn--primary recovery__btn">
                        Comprar mi dominio por {{ $price }}€
                    </button>
                </form>
                <p class="recovery__legal">
                    Pago seguro vía Stripe. Recibirás factura en PDF. Tras el pago te escribimos en menos de 24h con las instrucciones de transferencia.
                </p>
            </div>
        </div>
    @endif
@endsection
