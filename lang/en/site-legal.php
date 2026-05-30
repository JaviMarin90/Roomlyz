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

];
