@extends('marketing.layouts.app', [
    'title' => __('legal.privacy_title').' · Roomlyz',
    'description' => __('legal.privacy_meta'),
])

@section('content')
    <section class="legal">
        <div class="container">
            <span class="eyebrow">{{ __('marketing.footer_legal') }}</span>
            <h1 class="legal__h1">{{ __('legal.privacy_title') }}</h1>
            <p class="legal__date">{{ __('legal.last_updated') }}: {{ date('d/m/Y') }}</p>

            <article class="legal__body">
                <p class="legal__lead">{{ __('legal.privacy_lead') }}</p>

                <h2>1. {{ __('legal.privacy_h_controller') }}</h2>
                <p>{{ __('legal.privacy_p_controller_1') }}</p>
                <ul>
                    <li><strong>{{ __('legal.terms_owner_label') }}:</strong> Javier Marín Lara</li>
                    <li><strong>{{ __('legal.privacy_nif_label') }}:</strong> 23306390X</li>
                    <li><strong>{{ __('legal.privacy_email_label') }}:</strong> hola@roomlyz.com</li>
                    <li><strong>{{ __('legal.privacy_dpo_label') }}:</strong> hola@roomlyz.com</li>
                </ul>

                <h2>2. {{ __('legal.privacy_h_data') }}</h2>
                <p>{{ __('legal.privacy_p_data_intro') }}</p>

                <h3>2.1. {{ __('legal.privacy_h_data_clients') }}</h3>
                <ul>
                    <li>{{ __('legal.privacy_li_data_clients_1') }}</li>
                    <li>{{ __('legal.privacy_li_data_clients_2') }}</li>
                    <li>{{ __('legal.privacy_li_data_clients_3') }}</li>
                    <li>{{ __('legal.privacy_li_data_clients_4') }}</li>
                    <li>{{ __('legal.privacy_li_data_clients_5') }}</li>
                </ul>

                <h3>2.2. {{ __('legal.privacy_h_data_visitors') }}</h3>
                <ul>
                    <li>{{ __('legal.privacy_li_data_visitors_1') }}</li>
                    <li>{{ __('legal.privacy_li_data_visitors_2') }}</li>
                    <li>{{ __('legal.privacy_li_data_visitors_3') }}</li>
                </ul>

                <h2>3. {{ __('legal.privacy_h_purpose') }}</h2>
                <p>{{ __('legal.privacy_p_purpose_intro') }}</p>
                <ul>
                    <li><strong>{{ __('legal.privacy_purpose_1_title') }}:</strong> {{ __('legal.privacy_purpose_1_text') }}</li>
                    <li><strong>{{ __('legal.privacy_purpose_2_title') }}:</strong> {{ __('legal.privacy_purpose_2_text') }}</li>
                    <li><strong>{{ __('legal.privacy_purpose_3_title') }}:</strong> {{ __('legal.privacy_purpose_3_text') }}</li>
                    <li><strong>{{ __('legal.privacy_purpose_4_title') }}:</strong> {{ __('legal.privacy_purpose_4_text') }}</li>
                </ul>

                <h2>4. {{ __('legal.privacy_h_legal_basis') }}</h2>
                <ul>
                    <li>{{ __('legal.privacy_li_basis_1') }}</li>
                    <li>{{ __('legal.privacy_li_basis_2') }}</li>
                    <li>{{ __('legal.privacy_li_basis_3') }}</li>
                    <li>{{ __('legal.privacy_li_basis_4') }}</li>
                </ul>

                <h2>5. {{ __('legal.privacy_h_retention') }}</h2>
                <p>{{ __('legal.privacy_p_retention_1') }}</p>
                <ul>
                    <li>{{ __('legal.privacy_li_retention_1') }}</li>
                    <li>{{ __('legal.privacy_li_retention_2') }}</li>
                    <li>{{ __('legal.privacy_li_retention_3') }}</li>
                </ul>

                <h2>6. {{ __('legal.privacy_h_processors') }}</h2>
                <p>{{ __('legal.privacy_p_processors_intro') }}</p>
                <ul>
                    <li><strong>Stripe Payments Europe Ltd.</strong> — {{ __('legal.privacy_processor_stripe') }}</li>
                    <li><strong>Brevo SAS</strong> — {{ __('legal.privacy_processor_brevo') }}</li>
                    <li><strong>OpenAI Ireland Ltd.</strong> — {{ __('legal.privacy_processor_openai') }}</li>
                    <li><strong>Hetzner Online GmbH</strong> — {{ __('legal.privacy_processor_hetzner') }}</li>
                    <li><strong>MaxMind GeoLite2</strong> — {{ __('legal.privacy_processor_maxmind') }}</li>
                </ul>

                <h2>7. {{ __('legal.privacy_h_no_sale') }}</h2>
                <p>{{ __('legal.privacy_p_no_sale') }}</p>

                <h2>8. {{ __('legal.privacy_h_transfers') }}</h2>
                <p>{{ __('legal.privacy_p_transfers') }}</p>

                <h2>9. {{ __('legal.privacy_h_rights') }}</h2>
                <p>{{ __('legal.privacy_p_rights_intro') }}</p>
                <ul>
                    <li><strong>{{ __('legal.privacy_right_access') }}</strong></li>
                    <li><strong>{{ __('legal.privacy_right_rectification') }}</strong></li>
                    <li><strong>{{ __('legal.privacy_right_erasure') }}</strong></li>
                    <li><strong>{{ __('legal.privacy_right_portability') }}</strong></li>
                    <li><strong>{{ __('legal.privacy_right_objection') }}</strong></li>
                    <li><strong>{{ __('legal.privacy_right_restriction') }}</strong></li>
                    <li><strong>{{ __('legal.privacy_right_withdraw') }}</strong></li>
                </ul>
                <p>
                    {{ __('legal.privacy_p_rights_how') }}
                    <a href="mailto:hola@roomlyz.com">hola@roomlyz.com</a>.
                </p>
                <p>{{ __('legal.privacy_p_rights_aepd') }}</p>

                <h2>10. {{ __('legal.privacy_h_security') }}</h2>
                <p>{{ __('legal.privacy_p_security_1') }}</p>
                <p>{{ __('legal.privacy_p_security_2') }}</p>

                <h2>11. {{ __('legal.privacy_h_minors') }}</h2>
                <p>{{ __('legal.privacy_p_minors') }}</p>

                <h2>12. {{ __('legal.privacy_h_changes') }}</h2>
                <p>{{ __('legal.privacy_p_changes') }}</p>
            </article>
        </div>
    </section>
@endsection
