@extends('emails._layout', [
    'title' => __('emails.ticket_owner_subject_replied', ['subject' => $ticket->subject]),
    'preheader' => __('emails.ticket_owner_intro_replied', ['subject' => $ticket->subject]),
])

@section('heading')
{{ __('emails.ticket_owner_h1_replied') }}
@endsection

@section('content')
<p>{{ $ticket->user ? __('emails.hello', ['name' => $ticket->user->nombre]) : __('emails.hello_no_name') }}</p>
<p>{!! __('emails.ticket_owner_intro_replied', ['subject' => '<strong>'.e($ticket->subject).'</strong>']) !!}</p>

@if($lastMessage)
    <div class="rmlz-box" style="margin:18px 0;padding:14px 16px;background:#f5f6f8;border-left:3px solid #2d6a3f;border-radius:4px;white-space:pre-wrap">{{ $lastMessage->body }}</div>
@endif

<p style="margin:24px 0 8px" align="center">
    <a href="{{ $ownerUrl }}" class="rmlz-btn" style="display:inline-block;background:#0e3a5f;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:6px;font-weight:600">{{ __('emails.ticket_owner_cta_view') }}</a>
</p>

<p style="margin-top:24px;color:#6b7785;font-size:13px">{{ __('emails.ticket_owner_add_more') }}</p>
@endsection
