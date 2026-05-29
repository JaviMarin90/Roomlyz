@extends('emails._layout', [
    'title' => __('emails.subscription_canceled_subject'),
    'preheader' => __('emails.subscription_canceled_intro', ['date' => $effectiveDate]),
])

@section('heading')
{{ __('emails.subscription_canceled_h1') }}
@endsection

@section('content')
<p>{{ __('emails.hello_no_name') }}</p>
<p>{{ __('emails.subscription_canceled_intro', ['date' => $effectiveDate]) }}</p>
<p>{{ __('emails.subscription_canceled_reactivate') }}</p>

<p style="margin:22px 0 8px" align="center">
    <a href="{{ $panelUrl }}" class="rmlz-btn" style="display:inline-block;background:#0e3a5f;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:6px;font-weight:600">{{ __('emails.subscription_canceled_cta') }}</a>
</p>

<p style="margin-top:24px;color:#6b7785;font-size:13px">{{ __('emails.subscription_canceled_we_keep') }}</p>
<p style="margin-top:12px;color:#6b7785;font-size:13px">{{ __('emails.subscription_canceled_feedback') }}</p>
@endsection
