@extends('emails._layout', ['title' => 'Factura '.$invoice->number])

@section('heading')
✓ Gracias por confiar en Roomlyz
@endsection

@section('content')
<p>Hola{{ $invoice->billing_name ? ' '.$invoice->billing_name : '' }},</p>

@if($invoice->concept === 'subscription')
    <p>Hemos recibido tu pago de la suscripción <strong>{{ ucfirst($invoice->plan) }}</strong> correspondiente a <strong>{{ $invoice->period_label }}</strong>. Tu web sigue activa y al día.</p>
@elseif($invoice->concept === 'recovery')
    <p>Hemos recibido tu pago por la compra del dominio. Te enviaremos la confirmación de transferencia en cuanto la tengamos.</p>
@else
    <p>Hemos recibido tu pago correctamente.</p>
@endif

<table cellpadding="0" cellspacing="0" border="0" role="presentation" style="width:100%;margin:22px 0;border-collapse:collapse;background:#f8f9fb;border-radius:8px">
    <tr><td style="padding:10px 14px;color:#6b7785;width:140px">Número de factura:</td><td style="padding:10px 14px;font-family:monospace;font-weight:700;color:#0e3a5f">{{ $invoice->number }}</td></tr>
    <tr><td style="padding:10px 14px;color:#6b7785">Fecha:</td><td style="padding:10px 14px">{{ $invoice->issued_at->format('d/m/Y') }}</td></tr>
    <tr><td style="padding:10px 14px;color:#6b7785">Importe:</td><td style="padding:10px 14px;font-weight:700">{{ number_format($invoice->total(), 2, ',', '.') }} €</td></tr>
</table>

<p>📎 Adjuntamos la <strong>factura en PDF</strong> para tu contabilidad. También puedes descargarla en cualquier momento desde el panel:</p>

<p style="margin:18px 0 6px">
    <a href="https://panel.{{ config('roomlyz.base_domain', 'roomlyz.com') }}/facturas" style="display:inline-block;background:#0e3a5f;color:#ffffff;text-decoration:none;padding:11px 20px;border-radius:6px;font-weight:600">Ver todas las facturas →</a>
</p>

<p style="margin-top:24px;color:#6b7785;font-size:13px">
    Si tienes cualquier duda sobre esta factura, abre un ticket de soporte desde el panel y te ayudamos.
</p>

<p style="margin-top:10px">¡Gracias por estar con Roomlyz!</p>
@endsection
