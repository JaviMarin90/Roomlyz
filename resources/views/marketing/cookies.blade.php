@extends('marketing.layouts.app', [
    'title' => __('legal.cookies_title').' · Roomlyz',
    'description' => __('legal.cookies_meta'),
])

@section('content')
    <section class="legal">
        <div class="container">
            <span class="eyebrow">{{ __('marketing.footer_legal') }}</span>
            <h1 class="legal__h1">{{ __('legal.cookies_title') }}</h1>
            <p class="legal__date">{{ __('legal.last_updated') }}: {{ date('d/m/Y') }}</p>

            <article class="legal__body">
                <p class="legal__lead">{{ __('legal.cookies_lead') }}</p>

                <h2>1. {{ __('legal.cookies_h_what') }}</h2>
                <p>{{ __('legal.cookies_p_what') }}</p>

                <h2>2. {{ __('legal.cookies_h_use') }}</h2>
                <p>{{ __('legal.cookies_p_use_1') }}</p>
                <p>{{ __('legal.cookies_p_use_2') }}</p>

                <h2>3. {{ __('legal.cookies_h_types') }}</h2>

                <h3>3.1. {{ __('legal.cookies_h_essential') }}</h3>
                <p>{{ __('legal.cookies_p_essential_intro') }}</p>
                <div class="legal__table">
                    <table>
                        <thead>
                            <tr>
                                <th>Cookie</th>
                                <th>{{ __('legal.cookies_th_purpose') }}</th>
                                <th>{{ __('legal.cookies_th_duration') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td><code>roomlyz_session</code></td><td>{{ __('legal.cookies_cookie_session') }}</td><td>2 {{ __('legal.cookies_hours') }}</td></tr>
                            <tr><td><code>XSRF-TOKEN</code></td><td>{{ __('legal.cookies_cookie_csrf') }}</td><td>2 {{ __('legal.cookies_hours') }}</td></tr>
                            <tr><td><code>roomlyz_cookie_consent_v2</code></td><td>{{ __('legal.cookies_cookie_consent') }}</td><td>12 {{ __('legal.cookies_months') }}</td></tr>
                            <tr><td><code>roomlyz_locale</code></td><td>{{ __('legal.cookies_cookie_locale') }}</td><td>12 {{ __('legal.cookies_months') }}</td></tr>
                        </tbody>
                    </table>
                </div>

                <h3>3.2. {{ __('legal.cookies_h_analytics') }}</h3>
                <p>{{ __('legal.cookies_p_analytics_intro') }}</p>
                <p>{{ __('legal.cookies_p_analytics_detail') }}</p>
                <ul>
                    <li>{{ __('legal.cookies_li_analytics_1') }}</li>
                    <li>{{ __('legal.cookies_li_analytics_2') }}</li>
                    <li>{{ __('legal.cookies_li_analytics_3') }}</li>
                    <li>{{ __('legal.cookies_li_analytics_4') }}</li>
                </ul>

                <h3>3.3. {{ __('legal.cookies_h_thirdparty') }}</h3>
                <p>{{ __('legal.cookies_p_thirdparty') }}</p>

                <h2>4. {{ __('legal.cookies_h_consent') }}</h2>
                <p>{{ __('legal.cookies_p_consent_1') }}</p>
                <p>{{ __('legal.cookies_p_consent_2') }}</p>

                <h2>5. {{ __('legal.cookies_h_manage') }}</h2>
                <p>{{ __('legal.cookies_p_manage_1') }}</p>
                <ul>
                    <li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">Google Chrome</a></li>
                    <li><a href="https://support.mozilla.org/kb/cookies-information-websites-store-on-your-computer" target="_blank" rel="noopener">Mozilla Firefox</a></li>
                    <li><a href="https://support.apple.com/guide/safari/manage-cookies-sfri11471/mac" target="_blank" rel="noopener">Safari</a></li>
                    <li><a href="https://support.microsoft.com/microsoft-edge" target="_blank" rel="noopener">Microsoft Edge</a></li>
                </ul>

                <h2>6. {{ __('legal.cookies_h_changes') }}</h2>
                <p>{{ __('legal.cookies_p_changes') }}</p>

                <h2>7. {{ __('legal.cookies_h_contact') }}</h2>
                <p>
                    {{ __('legal.cookies_p_contact') }}
                    <a href="mailto:hola@roomlyz.com">hola@roomlyz.com</a>.
                </p>
            </article>
        </div>
    </section>
@endsection
