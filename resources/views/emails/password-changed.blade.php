@extends('emails._layout', [
    'title' => __('emails.password_changed_subject'),
    'preheader' => __('emails.password_changed_intro'),
])

@section('heading')
{{ __('emails.password_changed_h1') }}
@endsection

@section('content')
<p>{{ $user->nombre ? __('emails.hello', ['name' => $user->nombre]) : __('emails.hello_no_name') }}</p>
<p>{{ __('emails.password_changed_intro') }}</p>

<table cellpadding="0" cellspacing="0" border="0" role="presentation" class="rmlz-box" style="width:100%;margin:18px 0;border-collapse:collapse;background:#f8f9fb;border-radius:8px">
    <tr><td style="padding:10px 14px;color:#6b7785;width:140px">{{ __('emails.password_changed_time_label') }}:</td><td style="padding:10px 14px">{{ $when }}</td></tr>
    <tr><td style="padding:10px 14px;color:#6b7785">{{ __('emails.password_changed_ip_label') }}:</td><td style="padding:10px 14px;font-family:monospace">{{ $ip }}</td></tr>
</table>

<p style="margin-top:18px;padding:12px 14px;background:rgba(217,45,32,0.06);border-left:3px solid #d92d20;border-radius:4px;color:#7a1d12">
    <strong>{{ __('emails.password_changed_not_you') }}</strong>
</p>
@endsection
