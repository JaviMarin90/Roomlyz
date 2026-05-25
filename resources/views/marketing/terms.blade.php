@extends('marketing.layouts.app', [
    'title' => __('legal.terms_title').' · Roomlyz',
    'description' => __('legal.terms_meta'),
])

@section('content')
    <section class="legal">
        <div class="container">
            <span class="eyebrow">{{ __('marketing.footer_legal') }}</span>
            <h1 class="legal__h1">{{ __('legal.terms_title') }}</h1>
            <p class="legal__date">{{ __('legal.last_updated') }}: {{ date('d/m/Y') }}</p>

            <article class="legal__body">
                <p class="legal__lead">{{ __('legal.terms_lead') }}</p>

                <h2>1. {{ __('legal.terms_h_identification') }}</h2>
                <p>{{ __('legal.terms_p_identification_1') }}</p>
                <ul>
                    <li><strong>{{ __('legal.terms_owner_label') }}:</strong> Javier Marín Lara</li>
                    <li><strong>{{ __('legal.terms_nif_label') }}:</strong> 23306390X</li>
                    <li><strong>{{ __('legal.terms_address_label') }}:</strong> España</li>
                    <li><strong>{{ __('legal.terms_email_label') }}:</strong> hola@roomlyz.com</li>
                    <li><strong>{{ __('legal.terms_website_label') }}:</strong> https://www.roomlyz.com</li>
                </ul>

                <h2>2. {{ __('legal.terms_h_service') }}</h2>
                <p>{{ __('legal.terms_p_service_1') }}</p>
                <p>{{ __('legal.terms_p_service_2') }}</p>

                <h2>3. {{ __('legal.terms_h_contract') }}</h2>
                <p>{{ __('legal.terms_p_contract_1') }}</p>
                <ul>
                    <li>{{ __('legal.terms_li_contract_1') }}</li>
                    <li>{{ __('legal.terms_li_contract_2') }}</li>
                    <li>{{ __('legal.terms_li_contract_3') }}</li>
                </ul>

                <h2>4. {{ __('legal.terms_h_pricing') }}</h2>
                <p>{{ __('legal.terms_p_pricing_1') }}</p>
                <p>{{ __('legal.terms_p_pricing_2') }}</p>
                <p>{{ __('legal.terms_p_pricing_3') }}</p>

                <h2>5. {{ __('legal.terms_h_billing') }}</h2>
                <p>{{ __('legal.terms_p_billing_1') }}</p>
                <p>{{ __('legal.terms_p_billing_2') }}</p>

                <h2>6. {{ __('legal.terms_h_cancellation') }}</h2>
                <p>{{ __('legal.terms_p_cancellation_1') }}</p>
                <p>{{ __('legal.terms_p_cancellation_2') }}</p>
                <p>{{ __('legal.terms_p_cancellation_3') }}</p>

                <h2>7. {{ __('legal.terms_h_obligations') }}</h2>
                <p>{{ __('legal.terms_p_obligations_1') }}</p>
                <ul>
                    <li>{{ __('legal.terms_li_obligations_1') }}</li>
                    <li>{{ __('legal.terms_li_obligations_2') }}</li>
                    <li>{{ __('legal.terms_li_obligations_3') }}</li>
                    <li>{{ __('legal.terms_li_obligations_4') }}</li>
                    <li>{{ __('legal.terms_li_obligations_5') }}</li>
                </ul>

                <h2>8. {{ __('legal.terms_h_ip') }}</h2>
                <p>{{ __('legal.terms_p_ip_1') }}</p>
                <p>{{ __('legal.terms_p_ip_2') }}</p>

                <h2>9. {{ __('legal.terms_h_liability') }}</h2>
                <p>{{ __('legal.terms_p_liability_1') }}</p>
                <p>{{ __('legal.terms_p_liability_2') }}</p>

                <h2>10. {{ __('legal.terms_h_suspension') }}</h2>
                <p>{{ __('legal.terms_p_suspension_1') }}</p>

                <h2>11. {{ __('legal.terms_h_changes') }}</h2>
                <p>{{ __('legal.terms_p_changes_1') }}</p>

                <h2>12. {{ __('legal.terms_h_law') }}</h2>
                <p>{{ __('legal.terms_p_law_1') }}</p>

                <h2>13. {{ __('legal.terms_h_contact') }}</h2>
                <p>
                    {{ __('legal.terms_p_contact_1') }}
                    <a href="mailto:hola@roomlyz.com">hola@roomlyz.com</a>.
                </p>
            </article>
        </div>
    </section>
@endsection
