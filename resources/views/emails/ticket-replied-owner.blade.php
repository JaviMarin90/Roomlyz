@extends('emails._layout', ['title' => 'Han respondido a tu ticket'])

@section('heading')
💬 Han respondido a tu ticket
@endsection

@section('content')
<p>Hola{{ $ticket->user ? ' '.$ticket->user->nombre : '' }},</p>
<p>Hemos respondido a tu ticket de soporte <strong>«{{ $ticket->subject }}»</strong>.</p>

@if($lastMessage)
    <div style="margin:18px 0;padding:14px 16px;background:#f5f6f8;border-left:3px solid #2d6a3f;border-radius:4px;white-space:pre-wrap">{{ $lastMessage->body }}</div>
@endif

<p style="margin:24px 0 8px">
    <a href="{{ $ownerUrl }}" style="display:inline-block;background:#0e3a5f;color:#ffffff;text-decoration:none;padding:11px 20px;border-radius:6px;font-weight:600">Ver respuesta completa →</a>
</p>

<p style="margin-top:24px;color:#6b7785;font-size:13px">
    Si necesitas añadir más información, contesta desde el panel y volveremos a recibir tu mensaje.
</p>
@endsection
