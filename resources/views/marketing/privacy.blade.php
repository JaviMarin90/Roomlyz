<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Política de privacidad · Roomlyz</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
</head>
<body style="font-family:var(--font-sans);max-width:760px;margin:4rem auto;padding:0 2rem;color:#222;line-height:1.7">
    <h1>Política de privacidad</h1>
    <p><strong>Última actualización:</strong> {{ date('Y-m-d') }}</p>
    <p>Roomlyz es un servicio operado por Javier Marín. Tratamos los datos de hoteles clientes y usuarios finales conforme al RGPD.</p>

    <h2>Datos que recogemos</h2>
    <ul>
        <li>Datos de contacto del hotel (nombre, email, teléfono, dirección).</li>
        <li>Datos de uso de la web pública (analítica anónima).</li>
        <li>Datos de pago procesados por Stripe (no almacenamos tarjetas).</li>
    </ul>

    <h2>Tus derechos</h2>
    <p>Acceso, rectificación, supresión, portabilidad, oposición y limitación. Para ejercerlos: <a href="mailto:javier@roomlyz.com">javier@roomlyz.com</a>.</p>

    <h2>Encargados</h2>
    <ul>
        <li>Stripe (pagos)</li>
        <li>Brevo (email transaccional)</li>
        <li>Cloudflare (DNS / CDN)</li>
        <li>Hetzner (alojamiento UE)</li>
    </ul>

    <p style="margin-top:3rem"><a href="/">← Volver</a></p>
</body>
</html>
