@extends('emails._layout', [
    'title' => __('emails.domain_published_subject', ['domain' => $domain]),
    'preheader' => __('emails.domain_published_intro'),
])

@section('heading')
{{ __('emails.domain_published_h1') }}
@endsection

@section('content')
<p>{{ __('emails.hello_no_name') }}</p>
<p>{{ __('emails.domain_published_intro') }}</p>

<table cellpadding="0" cellspacing="0" border="0" role="presentation" class="rmlz-box" style="width:100%;margin:18px 0;border-collapse:collapse;background:#f8f9fb;border-radius:8px">
    <tr><td style="padding:14px 16px;color:#6b7785;width:120px">{{ __('emails.domain_published_url_label') }}:</td><td style="padding:14px 16px;font-weight:700"><a href="{{ $siteUrl }}" style="color:#0e3a5f;text-decoration:underline">{{ $siteUrl }}</a></td></tr>
</table>

<p style="margin:22px 0 8px" align="center">
    <a href="{{ $panelUrl }}" class="rmlz-btn" style="display:inline-block;background:#0e3a5f;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:6px;font-weight:600">{{ __('emails.domain_published_panel_cta') }}</a>
</p>

<p style="margin-top:24px;color:#6b7785;font-size:13px">{{ __('emails.domain_published_share') }}</p>
<p style="margin-top:12px;color:#6b7785;font-size:13px">{{ __('emails.domain_published_next_steps') }}</p>
@endsection
