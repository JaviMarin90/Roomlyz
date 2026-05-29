@php
    $isSubscription = $invoice->concept === 'subscription';
    $subjectTitle = $isSubscription
        ? __('emails.invoice_subject_subscription', ['number' => $invoice->number])
        : __('emails.invoice_subject_one_time', ['number' => $invoice->number]);
@endphp
@extends('emails._layout', [
    'title' => $subjectTitle,
    'preheader' => __('emails.invoice_attached_pdf'),
])

@section('heading')
{{ __('emails.invoice_h1_thanks') }}
@endsection

@section('content')
<p>{{ $invoice->billing_name ? __('emails.hello', ['name' => $invoice->billing_name]) : __('emails.hello_no_name') }}</p>

@if($invoice->concept === 'subscription')
    <p>{{ __('emails.invoice_subscription_intro', ['plan' => ucfirst($invoice->plan), 'period' => $invoice->period_label]) }}</p>
@elseif($invoice->concept === 'recovery')
    <p>{{ __('emails.invoice_recovery_intro') }}</p>
@else
    <p>{{ __('emails.invoice_generic_intro') }}</p>
@endif

<table cellpadding="0" cellspacing="0" border="0" role="presentation" class="rmlz-box" style="width:100%;margin:22px 0;border-collapse:collapse;background:#f8f9fb;border-radius:8px">
    <tr><td style="padding:10px 14px;color:#6b7785;width:160px">{{ __('emails.invoice_number_label') }}:</td><td style="padding:10px 14px;font-family:monospace;font-weight:700;color:#0e3a5f">{{ $invoice->number }}</td></tr>
    <tr><td style="padding:10px 14px;color:#6b7785">{{ __('emails.invoice_date_label') }}:</td><td style="padding:10px 14px">{{ $invoice->issued_at->format('d/m/Y') }}</td></tr>
    <tr><td style="padding:10px 14px;color:#6b7785">{{ __('emails.invoice_amount_label') }}:</td><td style="padding:10px 14px;font-weight:700">{{ number_format($invoice->total(), 2, ',', '.') }} €</td></tr>
</table>

<p>{{ __('emails.invoice_attached_pdf') }}</p>

<p style="margin:18px 0 6px" align="center">
    <a href="https://panel.{{ config('roomlyz.base_domain', 'roomlyz.com') }}/facturas" class="rmlz-btn" style="display:inline-block;background:#0e3a5f;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:6px;font-weight:600">{{ __('emails.invoice_panel_cta') }}</a>
</p>

<p style="margin-top:24px;color:#6b7785;font-size:13px">{{ __('emails.invoice_doubts') }}</p>
<p style="margin-top:10px">{{ __('emails.invoice_thanks_final') }}</p>
@endsection
