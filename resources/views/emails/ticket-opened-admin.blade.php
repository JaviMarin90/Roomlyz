@extends('emails._layout', ['title' => 'Nuevo ticket de soporte'])

@section('heading')
🆕 Nuevo ticket de soporte
@endsection

@section('content')
<p>Un propietario acaba de abrir un ticket.</p>

<table cellpadding="0" cellspacing="0" border="0" role="presentation" style="width:100%;margin:18px 0;border-collapse:collapse">
    <tr><td style="padding:6px 0;color:#6b7785;width:120px">Hotel:</td><td style="padding:6px 0;font-weight:600">{{ $ticket->hotel->nombre ?? '—' }}</td></tr>
    <tr><td style="padding:6px 0;color:#6b7785">Propietario:</td><td style="padding:6px 0">{{ $ticket->user->nombre ?? '—' }} ({{ $ticket->user->email ?? '—' }})</td></tr>
    <tr><td style="padding:6px 0;color:#6b7785">Asunto:</td><td style="padding:6px 0;font-weight:600">{{ $ticket->subject }}</td></tr>
</table>

@if($firstMessage)
    <div style="margin:18px 0;padding:14px 16px;background:#f5f6f8;border-left:3px solid #c9a84c;border-radius:4px;white-space:pre-wrap">{{ $firstMessage->body }}</div>
@endif

<p style="margin:24px 0 8px">
    <a href="{{ $adminUrl }}" style="display:inline-block;background:#0e3a5f;color:#ffffff;text-decoration:none;padding:11px 20px;border-radius:6px;font-weight:600">Responder ticket →</a>
</p>
@endsection
