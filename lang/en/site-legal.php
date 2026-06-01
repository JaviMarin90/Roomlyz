<?php

/**
 * Legal content for roomlyz.com (EN). Tokens (:company, :legal_id, :address,
 * :email, :domain, :year...) are replaced by PageController with the issuer's
 * tax data from /ajustes; missing values show as [pendiente].
 */

return [

    'notice' => [
        'title' => 'Legal notice',
        'updated' => 'Last updated: May 2026',
        'sections' => [
            [
                'h' => '1. Identification details',
                'body' => [
                    '<p>In compliance with the duty to provide information, the following details of the owner of this website are provided:</p>',
                    '<ul>'
                        .'<li><strong>Owner:</strong> :company</li>'
                        .'<li><strong>Tax ID:</strong> :legal_id</li>'
                        .'<li><strong>Registered address:</strong> :address</li>'
                        .'<li><strong>Email:</strong> :email</li>'
                        .'<li><strong>Website:</strong> :domain</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Purpose',
                'body' => [
                    '<p>This legal notice governs the use of the website :domain (hereinafter, the "website"), owned by :company. Browsing the website grants the status of user and implies full acceptance of all the clauses of this legal notice.</p>',
                    '<p>Through the website, :company provides information about its services for creating and hosting professional websites for tourist accommodation.</p>',
                ],
            ],
            [
                'h' => '3. Conditions of use',
                'body' => [
                    '<p>The user undertakes to use the website, its content and services in accordance with the law, this legal notice, good practice and public order. The user also undertakes not to use the website for unlawful purposes or purposes harmful to the rights and interests of third parties, nor to carry out any action that may damage, disable or overload the website or prevent its normal use.</p>',
                ],
            ],
            [
                'h' => '4. Intellectual and industrial property',
                'body' => [
                    '<p>All the content on the website (texts, photographs, graphics, images, technology, software, graphic design and source code) is a work whose ownership belongs to :company, and none of the exploitation rights over it shall be deemed transferred to the user beyond what is strictly necessary for the correct use of the website.</p>',
                    '<p>Trademarks, trade names and distinctive signs are owned by :company or by third parties, and access to the website does not grant any right over them.</p>',
                ],
            ],
            [
                'h' => '5. Disclaimer of liability',
                'body' => [
                    '<p>:company shall not be liable for any damages of any kind that may arise from the technical availability and continuity of the website. In any case, :company will take the necessary measures to ensure the availability and continuity of its website.</p>',
                    '<p>:company does not guarantee the absence of viruses or other elements on the website introduced by third parties beyond its control that may cause alterations to the user\'s systems.</p>',
                ],
            ],
            [
                'h' => '6. Links',
                'body' => [
                    '<p>Where the website includes links to other third-party sites, :company exercises no control over such sites and content. :company shall under no circumstances assume any liability for the content of a link belonging to an external website.</p>',
                ],
            ],
            [
                'h' => '7. Applicable law and jurisdiction',
                'body' => [
                    '<p>The relationship between :company and the user shall be governed by the applicable Spanish legislation. For the resolution of any dispute, the parties submit to the courts of the owner\'s domicile, unless the applicable consumer regulations provide otherwise.</p>',
                ],
            ],
        ],
    ],

    'privacy' => [
        'title' => 'Privacy policy',
        'updated' => 'Last updated: May 2026',
        'sections' => [
            [
                'h' => '1. Data controller',
                'body' => [
                    '<p>The controller of the personal data collected through :domain is:</p>',
                    '<ul>'
                        .'<li><strong>Controller:</strong> :company</li>'
                        .'<li><strong>Tax ID:</strong> :legal_id</li>'
                        .'<li><strong>Address:</strong> :address</li>'
                        .'<li><strong>Email:</strong> :email</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Data we process',
                'body' => [
                    '<p>We process the data you voluntarily provide, mainly through the contact form: name, name of the accommodation, email address and the content of the message. If you go on to contract a service, we will also process the billing data needed to issue the corresponding invoice.</p>',
                    '<p>We may also process technical browsing data in an aggregated and anonymous way for statistical purposes, without identifying you personally.</p>',
                ],
            ],
            [
                'h' => '3. Purposes and legal basis',
                'body' => [
                    '<ul>'
                        .'<li><strong>To handle your contact or demo request</strong> and answer your enquiries. Legal basis: your consent and the application of pre-contractual measures at your request.</li>'
                        .'<li><strong>To manage the contractual relationship</strong> and provide the service if you contract a plan. Legal basis: performance of the contract.</li>'
                        .'<li><strong>To comply with legal obligations</strong>, particularly tax and accounting ones. Legal basis: legal obligation.</li>'
                        .'<li><strong>To produce anonymous statistics</strong> on the use of the site. Legal basis: legitimate interest in improving our services.</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '4. Retention period',
                'body' => [
                    '<p>We will keep your data for as long as our relationship lasts and, once it ends, for the periods legally required to address possible liabilities (for example, those set out in tax and commercial regulations). Contact data from requests that do not lead to a contract will be kept only for as long as necessary to handle your request.</p>',
                ],
            ],
            [
                'h' => '5. Recipients and processors',
                'body' => [
                    '<p>We do not share your data with third parties, except where legally required. To provide the service we rely on providers acting as processors that offer adequate guarantees:</p>',
                    '<ul>'
                        .'<li><strong>Hosting provider:</strong> servers located in the European Union.</li>'
                        .'<li><strong>Payment gateway:</strong> Stripe, to securely process subscription payments.</li>'
                        .'<li><strong>Email delivery:</strong> Brevo (Sendinblue), for transactional emails.</li>'
                        .'<li><strong>Automatic translation services:</strong> used solely to translate website content, without including identifying personal data.</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '6. International transfers',
                'body' => [
                    '<p>As a general rule, data is processed within the European Economic Area. Where any of our providers process data outside the EEA, it is safeguarded by the mechanisms set out in the General Data Protection Regulation (standard contractual clauses or adequacy decisions of the European Commission).</p>',
                ],
            ],
            [
                'h' => '7. Your rights',
                'body' => [
                    '<p>You may exercise the following rights at any time by writing to :email, indicating the right you wish to exercise:</p>',
                    '<ul>'
                        .'<li>Access to your personal data.</li>'
                        .'<li>Rectification of inaccurate data.</li>'
                        .'<li>Erasure of data when no longer necessary.</li>'
                        .'<li>Objection to processing.</li>'
                        .'<li>Restriction of processing in certain circumstances.</li>'
                        .'<li>Portability of your data to another controller.</li>'
                        .'<li>Withdrawal of consent given, without affecting the lawfulness of prior processing.</li>'
                        .'</ul>',
                    '<p>If you believe that the processing does not comply with the regulations, you have the right to lodge a complaint with the supervisory authority, in Spain the Spanish Data Protection Agency (<a href="https://www.aepd.es" target="_blank" rel="noopener">www.aepd.es</a>).</p>',
                ],
            ],
            [
                'h' => '8. Security',
                'body' => [
                    '<p>We apply appropriate technical and organisational measures to ensure a level of security appropriate to the risk, including encryption of communications (HTTPS), access control and backups.</p>',
                ],
            ],
            [
                'h' => '9. Changes to this policy',
                'body' => [
                    '<p>We may update this privacy policy to adapt it to legislative developments or changes in our services. We recommend you review it periodically.</p>',
                ],
            ],
        ],
    ],

    'cookies' => [
        'title' => 'Cookie policy',
        'updated' => 'Last updated: May 2026',
        'sections' => [
            [
                'h' => '1. What cookies are',
                'body' => [
                    '<p>A cookie is a small text file that a website stores on your device when you visit it. It helps the site work correctly and, in some cases, remember your preferences or collect statistical information.</p>',
                ],
            ],
            [
                'h' => '2. Cookies we use',
                'body' => [
                    '<p>On :domain we try to use as few cookies as possible. Specifically:</p>',
                    '<ul>'
                        .'<li><strong>Technical or necessary cookies:</strong> essential for the operation of the site and the security of browsing (for example, session management and protection against CSRF attacks). They do not require consent.</li>'
                        .'<li><strong>Language preference cookie:</strong> remembers the language you have chosen so the site shows in it on future visits.</li>'
                        .'<li><strong>Our own anonymous analytics:</strong> we measure visits in an aggregated way, without identifying you or sharing data with third parties and without creating advertising profiles.</li>'
                        .'</ul>',
                    '<p>We do not use advertising cookies or intrusive third-party tracking cookies.</p>',
                ],
            ],
            [
                'h' => '3. How to manage cookies',
                'body' => [
                    '<p>You can allow, block or delete the cookies installed on your device by configuring the options of the browser you use. Below are the help links for the most common browsers:</p>',
                    '<ul>'
                        .'<li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">Google Chrome</a></li>'
                        .'<li><a href="https://support.mozilla.org/kb/clear-cookies-and-site-data-firefox" target="_blank" rel="noopener">Mozilla Firefox</a></li>'
                        .'<li><a href="https://support.apple.com/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a></li>'
                        .'<li><a href="https://support.microsoft.com/microsoft-edge" target="_blank" rel="noopener">Microsoft Edge</a></li>'
                        .'</ul>',
                    '<p>Please note that if you disable the technical cookies, some features of the site may not work correctly.</p>',
                ],
            ],
            [
                'h' => '4. Changes to the cookie policy',
                'body' => [
                    '<p>We may modify this cookie policy in response to new legal requirements or technical changes. We recommend you review it each time you access the site.</p>',
                ],
            ],
        ],
    ],

    // ──────────────────── TERMS AND CONDITIONS OF SERVICE ───────────────
    'terms' => [
        'title' => 'Terms and conditions of service',
        'updated' => 'Last updated: June 2026',
        'sections' => [
            [
                'h' => '1. Identification and acceptance',
                'body' => [
                    '<p>These terms and conditions (the "Terms") govern the contracting and use of the services that :company ("Roomlyz") provides through the website :domain. We recommend reading them carefully before subscribing.</p>',
                    '<p>Subscribing to any of our plans, as well as using the client panel, implies full and unreserved acceptance of these Terms. If you do not agree with any of them, please do not contract the service.</p>',
                    '<ul>'
                        .'<li><strong>Provider:</strong> :company</li>'
                        .'<li><strong>Tax ID:</strong> :legal_id</li>'
                        .'<li><strong>Registered address:</strong> :address</li>'
                        .'<li><strong>Email:</strong> :email</li>'
                        .'<li><strong>Website:</strong> :domain</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Description of the service',
                'body' => [
                    '<p>Roomlyz is a software-as-a-service (SaaS) that creates, publishes and maintains professional websites for tourist accommodations —hotels, villas, apartments, country houses and similar. The client manages the content of their website from a simple panel, with no technical knowledge required.</p>',
                    '<p>The service is offered in different plans, whose specific features are described on :domain at the time of contracting. In general terms:</p>',
                    '<ul>'
                        .'<li><strong>Basic plan:</strong> a professional single-page website, hosting included.</li>'
                        .'<li><strong>Premium plan:</strong> a multi-page, multi-language website with extended gallery, detailed rooms, statistics and other advanced features.</li>'
                        .'<li><strong>Demo or free trial:</strong> temporary access to the service so the client can evaluate it before subscribing.</li>'
                        .'</ul>',
                    '<p>The service is provided on a subscription basis. The client does not acquire the software or the templates, but the right to use them for as long as the subscription remains active.</p>',
                ],
            ],
            [
                'h' => '3. Contracting process',
                'body' => [
                    '<p>Contracting takes place through :domain or the client panel. The client selects the plan and billing cycle (monthly or annual) and completes payment through the secure payment gateway.</p>',
                    '<p>Once the contract is confirmed, an account is enabled in the client panel and the client receives their access credentials. The client is responsible for safeguarding those credentials and for all activity carried out with them, and must notify us immediately of any unauthorised use.</p>',
                ],
            ],
            [
                'h' => '4. Free trial period',
                'body' => [
                    '<p>Roomlyz may offer a free trial period, with no card required and no commitment. During that period the client has the website published as a demonstration.</p>',
                    '<p>Once the trial period ends without a plan being contracted, the website will be suspended. The trial period does not generate any automatic charge.</p>',
                ],
            ],
            [
                'h' => '5. Prices, taxes and billing',
                'body' => [
                    '<p>The applicable prices are those published on :domain at the time of contracting. Unless otherwise stated, prices are shown excluding VAT; applicable taxes are calculated and added based on the client\'s country.</p>',
                    '<p>The client may choose monthly or annual billing. Under the annual option, the amount corresponding to the twelve months is paid in advance. Invoices are issued electronically and are available in the client panel.</p>',
                    '<p>Roomlyz may modify the prices of its plans. Any change will be communicated with reasonable notice and will apply from the next renewal, never within a period already billed.</p>',
                ],
            ],
            [
                'h' => '6. Payment and automatic renewal',
                'body' => [
                    '<p>Payment is processed through Stripe, our payment gateway, with the card or payment method provided by the client. The subscription renews automatically at the end of each period (monthly or annual) until the client cancels it.</p>',
                    '<p>If a charge fails, retries will be made. If payment is not settled, Roomlyz may suspend the service until the debt is paid.</p>',
                ],
            ],
            [
                'h' => '7. Domain name registration and management',
                'body' => [
                    '<p>Upon contracting the plan, Roomlyz will manage and include the registration of the selected domain name on behalf of the client. The client grants their express consent for Roomlyz to act as their technical representative for such registration. The domain is and will always be the property of the client.</p>',
                    '<p>The client is solely responsible for the choice of the domain name and warrants that such name does not infringe any trademark, trade name or other third-party rights. Roomlyz acts exclusively as a technical intermediary for the registration and assumes no liability for the name chosen by the client.</p>',
                    '<p>While the subscription remains active, Roomlyz will handle the management and renewal of the domain. Upon termination of the service, the client may request the transfer of the domain to their own account or registrar, and Roomlyz will facilitate such transfer, without prejudice to any applicable registration costs.</p>',
                    '<p>Where, during the trial period or on a transitional basis, the website is published on a subdomain of :domain (for example, name.:domain), such subdomain belongs to Roomlyz and is provided only temporarily, without the client acquiring any right over it.</p>',
                ],
            ],
            [
                'h' => '8. Term, cancellation and suspension',
                'body' => [
                    '<p>The subscription has an indefinite term and remains in force until the client cancels it. The client may cancel at any time from their panel; cancellation takes effect at the end of the period already paid, keeping the service until that date.</p>',
                    '<p>Except for any applicable legal right of withdrawal, amounts corresponding to a period already started are not refunded. Once the subscription ends, the website will be suspended and the content will be kept for a period of 90 days in case the client wishes to reactivate it.</p>',
                    '<p>Roomlyz may suspend or terminate the service in the event of non-payment or serious breach of these Terms by the client.</p>',
                ],
            ],
            [
                'h' => '9. Client obligations and content',
                'body' => [
                    '<p>The client undertakes to provide truthful and lawful information, and not to publish through the service any unlawful, offensive, misleading content or content that infringes third-party rights. The client warrants that they hold the necessary rights over the texts, images and other materials added to their website.</p>',
                    '<p>The client is solely responsible for the content of their website. Roomlyz acts as a mere technical provider and does not review content in advance, although it may remove content that is manifestly unlawful or that is required to be removed by a competent authority.</p>',
                ],
            ],
            [
                'h' => '10. Intellectual property',
                'body' => [
                    '<p>The client retains ownership of the content they provide. By contracting, the client grants Roomlyz a non-exclusive licence to host, reproduce and publicly communicate such content for the sole purpose of providing the service.</p>',
                    '<p>The platform, templates, designs, source code and the Roomlyz brand are owned by :company and are protected by intellectual and industrial property regulations. Contracting does not imply the transfer of any right over them beyond the right of use described in these Terms.</p>',
                ],
            ],
            [
                'h' => '11. Data protection',
                'body' => [
                    '<p>The processing of the client\'s personal data is governed by our Privacy Policy. As regards the personal data of visitors or guests processed through the client\'s website, Roomlyz acts as a data processor on behalf of the client, who is the data controller, processing such data solely in accordance with their instructions and these Terms.</p>',
                    '<p>Both parties undertake to comply with the General Data Protection Regulation (GDPR) and other applicable regulations.</p>',
                ],
            ],
            [
                'h' => '12. Service availability and support',
                'body' => [
                    '<p>Roomlyz uses reasonable means to keep the service continuously available, although it does not guarantee uninterrupted availability. Temporary interruptions may occur due to maintenance, updates or causes beyond our control.</p>',
                    '<p>Support is provided by email. Premium plans include priority support with preferential response times.</p>',
                ],
            ],
            [
                'h' => '13. Warranties and limitation of liability',
                'body' => [
                    '<p>The service is provided "as is", according to the features described in each plan. To the extent permitted by law, Roomlyz will not be liable for indirect damages, loss of profit, lost bookings or lost revenue arising from the use of, or inability to use, the service.</p>',
                    '<p>Roomlyz\'s total liability towards the client, on any grounds, will be limited to the amount actually paid by the client during the twelve months prior to the event giving rise to the claim. Nothing in these Terms excludes or limits liability that cannot be excluded or limited by law, nor the rights to which the client is entitled as a consumer.</p>',
                ],
            ],
            [
                'h' => '14. Changes to the terms',
                'body' => [
                    '<p>Roomlyz may modify these Terms to adapt them to legislative or technical changes or changes to its services. Substantial modifications will be communicated to the client with reasonable notice. Continued use of the service after the changes take effect implies acceptance of them.</p>',
                ],
            ],
            [
                'h' => '15. Assignment',
                'body' => [
                    '<p>The client may not assign their contractual position or the rights arising from these Terms without the prior written consent of Roomlyz. Roomlyz may assign the contract to a group entity or as a result of a corporate transaction, in any case ensuring that the service conditions are maintained.</p>',
                ],
            ],
            [
                'h' => '16. Governing law and dispute resolution',
                'body' => [
                    '<p>These Terms are governed by Spanish law. For the resolution of any dispute, the parties submit to the courts of :company\'s registered address, unless the applicable consumer regulations establish a different jurisdiction.</p>',
                    '<p>If the client acts as a consumer, they also have access to the European Commission\'s online dispute resolution platform, available at <a href="https://ec.europa.eu/consumers/odr" target="_blank" rel="noopener">ec.europa.eu/consumers/odr</a>.</p>',
                ],
            ],
            [
                'h' => '17. Contact',
                'body' => [
                    '<p>For any questions regarding these Terms or the service, you can write to us at :email. We will be glad to help.</p>',
                ],
            ],
        ],
    ],

];
