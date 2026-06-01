@php $isSupport = ($source ?? 'demo') === 'soporte'; @endphp
@extends('emails._layout', ['title' => $isSupport ? 'Nuevo mensaje de contacto' : 'Nueva solicitud de demo', 'preheader' => trim(($alojamiento ?: ($asunto ?? '')).' · '.$nombre, ' ·'), 'locale' => 'es'])

@section('heading')
    {{ $isSupport ? 'Nuevo mensaje de contacto' : 'Nueva solicitud de demo' }}
@endsection

@section('content')
    <p style="margin:0 0 14px">Han rellenado el formulario de <strong>roomlyz.com</strong>:</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin:0 0 18px">
        <tr>
            <td style="padding:10px 0;border-bottom:1px solid #eef1f5;color:#6b7785;font-size:13px;width:140px">Nombre</td>
            <td style="padding:10px 0;border-bottom:1px solid #eef1f5;font-weight:600">{{ $nombre }}</td>
        </tr>
        @if(! empty($asunto))
        <tr>
            <td style="padding:10px 0;border-bottom:1px solid #eef1f5;color:#6b7785;font-size:13px">Asunto</td>
            <td style="padding:10px 0;border-bottom:1px solid #eef1f5;font-weight:600">{{ $asunto }}</td>
        </tr>
        @endif
        @if(! empty($alojamiento))
        <tr>
            <td style="padding:10px 0;border-bottom:1px solid #eef1f5;color:#6b7785;font-size:13px">Alojamiento</td>
            <td style="padding:10px 0;border-bottom:1px solid #eef1f5;font-weight:600">{{ $alojamiento }}</td>
        </tr>
        @endif
        <tr>
            <td style="padding:10px 0;border-bottom:1px solid #eef1f5;color:#6b7785;font-size:13px">Email</td>
            <td style="padding:10px 0;border-bottom:1px solid #eef1f5;font-weight:600"><a href="mailto:{{ $visitorEmail }}" style="color:#0e3a5f">{{ $visitorEmail }}</a></td>
        </tr>
        <tr>
            <td style="padding:10px 0;color:#6b7785;font-size:13px">Idioma</td>
            <td style="padding:10px 0;font-weight:600">{{ strtoupper($locale) }}</td>
        </tr>
    </table>

    @if($mensaje)
        <p style="margin:0 0 6px;color:#6b7785;font-size:13px">Mensaje:</p>
        <div style="background:#f1f3f6;border-radius:10px;padding:16px;white-space:pre-wrap;line-height:1.6">{{ $mensaje }}</div>
    @else
        <p style="margin:0;color:#9aa3b0;font-style:italic">No ha dejado mensaje.</p>
    @endif

    <p style="margin:20px 0 0;font-size:13px;color:#6b7785">Responde directamente a este correo para contestarle.</p>
@endsection
