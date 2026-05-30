@extends('emails._layout', [
    'title' => $decision === 'approved' ? 'Tu cambio se ha publicado' : 'Tu cambio no se ha publicado',
    'preheader' => $decision === 'approved'
        ? 'Tu cambio ya está online.'
        : 'Hemos revisado tu propuesta y no la hemos publicado.',
    'locale' => $locale ?? 'es',
])

@php
    $approved = $decision === 'approved';
    $hotelName = $draft->hotel?->nombre ?? '—';
    // Traducciones en los 5 idiomas que soporta el panel (es, en, de, fr, it).
    // Para nl, pt usamos en como fallback.
    $T = [
        'es' => [
            'h_ok' => '¡Tu cambio se ha publicado!',
            'h_ko' => 'Tu cambio no se ha publicado',
            'p_ok' => 'El cambio que propusiste en <strong>:hotel</strong> ya está online en tu web.',
            'p_ok_auto' => 'Si está activada la traducción automática, los demás idiomas se generarán en los próximos minutos.',
            'p_ko' => 'Hemos revisado tu propuesta en <strong>:hotel</strong> y no la hemos podido aplicar.',
            'reason_lbl' => 'Motivo',
            'p_ko_action' => 'Puedes volver a editarla y enviar una nueva propuesta cuando quieras.',
            'btn' => 'Ir a Mi web',
        ],
        'en' => [
            'h_ok' => 'Your change is now live!',
            'h_ko' => 'Your change wasn\'t published',
            'p_ok' => 'The change you proposed at <strong>:hotel</strong> is now live on your website.',
            'p_ok_auto' => 'If auto-translation is enabled, the other languages will be generated in the next minutes.',
            'p_ko' => 'We reviewed your proposal for <strong>:hotel</strong> and couldn\'t apply it as is.',
            'reason_lbl' => 'Reason',
            'p_ko_action' => 'You can edit it and send a new proposal any time.',
            'btn' => 'Go to My website',
        ],
        'de' => [
            'h_ok' => 'Ihre Änderung ist online!',
            'h_ko' => 'Ihre Änderung wurde nicht veröffentlicht',
            'p_ok' => 'Die Änderung, die Sie für <strong>:hotel</strong> vorgeschlagen haben, ist jetzt online.',
            'p_ok_auto' => 'Wenn die automatische Übersetzung aktiviert ist, werden die anderen Sprachen in Kürze generiert.',
            'p_ko' => 'Wir haben Ihren Vorschlag für <strong>:hotel</strong> geprüft und konnten ihn so nicht anwenden.',
            'reason_lbl' => 'Grund',
            'p_ko_action' => 'Sie können ihn bearbeiten und jederzeit einen neuen Vorschlag senden.',
            'btn' => 'Zu meiner Website',
        ],
        'fr' => [
            'h_ok' => 'Votre modification est en ligne !',
            'h_ko' => 'Votre modification n\'a pas été publiée',
            'p_ok' => 'La modification que vous avez proposée pour <strong>:hotel</strong> est désormais en ligne.',
            'p_ok_auto' => 'Si la traduction automatique est activée, les autres langues seront générées dans les minutes qui suivent.',
            'p_ko' => 'Nous avons examiné votre proposition pour <strong>:hotel</strong> et n\'avons pas pu l\'appliquer telle quelle.',
            'reason_lbl' => 'Motif',
            'p_ko_action' => 'Vous pouvez la modifier et envoyer une nouvelle proposition à tout moment.',
            'btn' => 'Aller à Mon site',
        ],
        'it' => [
            'h_ok' => 'La tua modifica è online!',
            'h_ko' => 'La tua modifica non è stata pubblicata',
            'p_ok' => 'La modifica che hai proposto per <strong>:hotel</strong> è ora online sul tuo sito.',
            'p_ok_auto' => 'Se la traduzione automatica è attiva, le altre lingue verranno generate nei prossimi minuti.',
            'p_ko' => 'Abbiamo esaminato la tua proposta per <strong>:hotel</strong> e non abbiamo potuto applicarla così com\'era.',
            'reason_lbl' => 'Motivo',
            'p_ko_action' => 'Puoi modificarla e inviare una nuova proposta in qualsiasi momento.',
            'btn' => 'Vai al mio sito',
        ],
    ];
    $L = $T[$locale ?? 'es'] ?? $T['es'];
@endphp

@section('heading')
{{ $approved ? $L['h_ok'] : $L['h_ko'] }}
@endsection

@section('content')
@if($approved)
    <p style="margin:0 0 14px">{!! str_replace(':hotel', e($hotelName), $L['p_ok']) !!}</p>
    <p style="margin:0 0 18px;color:#475569;font-size:14px">{{ $L['p_ok_auto'] }}</p>
@else
    <p style="margin:0 0 14px">{!! str_replace(':hotel', e($hotelName), $L['p_ko']) !!}</p>
    @if($reason)
        <div class="rmlz-box" style="margin:14px 0;padding:14px 16px;background:#f5f6f8;border-left:3px solid #c9a84c;border-radius:4px">
            <strong>{{ $L['reason_lbl'] }}:</strong> {{ $reason }}
        </div>
    @endif
    <p style="margin:14px 0 0;color:#475569;font-size:14px">{{ $L['p_ko_action'] }}</p>
@endif

<p style="margin:28px 0 8px" align="center">
    <a href="{{ $panelUrl }}" class="rmlz-btn"
       style="display:inline-block;background:{{ $approved ? '#0e3a5f' : '#475569' }};color:#ffffff;text-decoration:none;padding:12px 24px;border-radius:6px;font-weight:600">
        {{ $L['btn'] }} →
    </a>
</p>
@endsection
