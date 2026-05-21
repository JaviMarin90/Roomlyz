@extends('marketing.layouts.app', [
    'title' => __('marketing.contact_title'),
    'description' => __('marketing.contact_description'),
])

@section('content')

    @include('marketing.partials.cta-contact', [
        'variant' => 'light',
        'eyebrow' => __('marketing.contact_eyebrow'),
        'title' => __('marketing.contact_h1'),
        'subtitle' => __('marketing.contact_sub'),
    ])

@endsection
