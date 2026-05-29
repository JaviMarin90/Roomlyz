@extends('emails._layout', [
    'title' => __('emails.ticket_owner_subject_opened', ['subject' => $ticket->subject]),
    'preheader' => __('emails.ticket_owner_intro_opened'),
])

@section('heading')
{{ __('emails.ticket_owner_h1_opened') }}
@endsection

@section('content')
<p>{{ $ticket->user ? __('emails.hello', ['name' => $ticket->user->nombre]) : __('emails.hello_no_name') }}</p>
<p>{{ __('emails.ticket_owner_intro_opened') }}</p>

<table cellpadding="0" cellspacing="0" border="0" role="presentation" style="width:100%;margin:18px 0;border-collapse:collapse">
    <tr><td style="padding:6px 0;color:#6b7785;width:130px">{{ __('emails.ticket_owner_subject_label') }}:</td><td style="padding:6px 0;font-weight:600">{{ $ticket->subject }}</td></tr>
</table>

<p style="margin:24px 0 8px" align="center">
    <a href="{{ $ownerUrl }}" class="rmlz-btn" style="display:inline-block;background:#0e3a5f;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:6px;font-weight:600">{{ __('emails.ticket_owner_cta_view') }}</a>
</p>

<p style="margin-top:24px;color:#6b7785;font-size:13px">{{ __('emails.ticket_owner_add_more') }}</p>
@endsection
