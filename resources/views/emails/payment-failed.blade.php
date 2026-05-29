@extends('emails._layout', [
    'title' => __('emails.payment_failed_subject'),
    'preheader' => __('emails.payment_failed_intro'),
])

@section('heading')
{{ __('emails.payment_failed_h1') }}
@endsection

@section('content')
<p>{{ __('emails.hello_no_name') }}</p>
<p>{{ __('emails.payment_failed_intro') }}</p>

<p style="margin:22px 0 8px" align="center">
    <a href="{{ $panelUrl }}" class="rmlz-btn" style="display:inline-block;background:#d92d20;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:6px;font-weight:600">{{ __('emails.payment_failed_update_cta') }}</a>
</p>

<p style="margin-top:24px;color:#6b7785;font-size:13px">{{ __('emails.payment_failed_grace_period') }}</p>
<p style="margin-top:12px;color:#6b7785;font-size:13px">{{ __('emails.payment_failed_help') }}</p>
@endsection
