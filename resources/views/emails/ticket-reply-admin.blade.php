@extends('emails._layout', [
    'title' => __('emails.ticket_admin_subject_reply', ['subject' => $ticket->subject]),
    'preheader' => __('emails.ticket_admin_intro_reply'),
])

@section('heading')
{{ __('emails.ticket_admin_h1_reply') }}
@endsection

@section('content')
<p>{{ __('emails.ticket_admin_intro_reply') }}</p>

<table cellpadding="0" cellspacing="0" border="0" role="presentation" style="width:100%;margin:18px 0;border-collapse:collapse">
    <tr><td style="padding:6px 0;color:#6b7785;width:130px">{{ __('emails.ticket_admin_hotel_label') }}:</td><td style="padding:6px 0;font-weight:600">{{ $ticket->hotel->nombre ?? '—' }}</td></tr>
    <tr><td style="padding:6px 0;color:#6b7785">{{ __('emails.ticket_admin_subject_label') }}:</td><td style="padding:6px 0">{{ $ticket->subject }}</td></tr>
</table>

@if($lastMessage)
    <div class="rmlz-box" style="margin:18px 0;padding:14px 16px;background:#f5f6f8;border-left:3px solid #c9a84c;border-radius:4px;white-space:pre-wrap">{{ $lastMessage->body }}</div>
@endif

<p style="margin:24px 0 8px" align="center">
    <a href="{{ $adminUrl }}" class="rmlz-btn" style="display:inline-block;background:#0e3a5f;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:6px;font-weight:600">{{ __('emails.ticket_admin_cta_view') }}</a>
</p>
@endsection
