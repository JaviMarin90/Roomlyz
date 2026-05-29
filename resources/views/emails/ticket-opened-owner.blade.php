@extends('emails._layout', ['title' => 'Hemos recibido tu ticket'])

@section('heading')
✓ Hemos recibido tu ticket
@endsection

@section('content')
<p>Hola{{ $ticket->user ? ' '.$ticket->user->nombre : '' }},</p>
<p>Hemos recibido tu mensaje de soporte y estamos en ello. Te avisaremos por email cuando tengamos respuesta.</p>

<table cellpadding="0" cellspacing="0" border="0" role="presentation" style="width:100%;margin:18px 0;border-collapse:collapse">
    <tr><td style="padding:6px 0;color:#6b7785;width:120px">Asunto:</td><td style="padding:6px 0;font-weight:600">{{ $ticket->subject }}</td></tr>
</table>

<p style="margin:24px 0 8px">
    <a href="{{ $ownerUrl }}" style="display:inline-block;background:#0e3a5f;color:#ffffff;text-decoration:none;padding:11px 20px;border-radius:6px;font-weight:600">Ver mi ticket →</a>
</p>

<p style="margin-top:24px;color:#6b7785;font-size:13px">
    Si necesitas añadir más información, contesta desde el panel y la recibiremos al instante.
</p>
@endsection
