<?php

/**
 * Juridische inhoud van roomlyz.com (NL). De tokens (:company, :legal_id,
 * :address, :email, :domain, :year...) worden door PageController vervangen door
 * de fiscale gegevens uit /ajustes; ontbrekende waarden tonen [pendiente].
 */

return [

    'notice' => [
        'title' => 'Juridische informatie',
        'updated' => 'Laatst bijgewerkt: mei 2026',
        'sections' => [
            [
                'h' => '1. Identificatiegegevens',
                'body' => [
                    '<p>Ter naleving van de informatieplicht worden de volgende gegevens van de eigenaar van deze website verstrekt:</p>',
                    '<ul>'
                        .'<li><strong>Eigenaar:</strong> :company</li>'
                        .'<li><strong>Fiscaal nummer:</strong> :legal_id</li>'
                        .'<li><strong>Adres:</strong> :address</li>'
                        .'<li><strong>E-mail:</strong> :email</li>'
                        .'<li><strong>Website:</strong> :domain</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Doel',
                'body' => [
                    '<p>Deze juridische kennisgeving regelt het gebruik van de website :domain (hierna de "website"), eigendom van :company. Door op de website te navigeren verkrijgt u de status van gebruiker en aanvaardt u volledig alle clausules van deze juridische kennisgeving.</p>',
                    '<p>Via de website verstrekt :company informatie over haar diensten voor het maken en hosten van professionele websites voor toeristische accommodaties.</p>',
                ],
            ],
            [
                'h' => '3. Gebruiksvoorwaarden',
                'body' => [
                    '<p>De gebruiker verbindt zich ertoe de website, de inhoud en de diensten te gebruiken in overeenstemming met de wet, deze juridische kennisgeving, de goede zeden en de openbare orde. Hij verbindt zich er eveneens toe de website niet te gebruiken voor onwettige doeleinden of doeleinden die schadelijk zijn voor de rechten en belangen van derden, noch handelingen te verrichten die de website kunnen beschadigen, onbruikbaar maken of overbelasten, of het normale gebruik ervan kunnen belemmeren.</p>',
                ],
            ],
            [
                'h' => '4. Intellectuele en industriële eigendom',
                'body' => [
                    '<p>Alle inhoud van de website (teksten, foto\'s, grafische elementen, afbeeldingen, technologie, software, grafisch ontwerp en broncode) vormt een werk waarvan het eigendom toebehoort aan :company, zonder dat enig exploitatierecht erop geacht wordt aan de gebruiker te zijn overgedragen, behalve voor zover strikt noodzakelijk voor het correcte gebruik van de website.</p>',
                    '<p>Merken, handelsnamen en onderscheidende tekens behoren toe aan :company of aan derden, en toegang tot de website verleent geen enkel recht daarop.</p>',
                ],
            ],
            [
                'h' => '5. Uitsluiting van aansprakelijkheid',
                'body' => [
                    '<p>:company is niet aansprakelijk voor schade van welke aard dan ook die kan voortvloeien uit de technische beschikbaarheid en continuïteit van de werking van de website. :company zal in ieder geval de nodige maatregelen nemen om de beschikbaarheid en continuïteit van haar website te waarborgen.</p>',
                    '<p>:company garandeert niet de afwezigheid van virussen of andere elementen op de website die door buitenstaande derden zijn geïntroduceerd en die wijzigingen in de systemen van de gebruiker kunnen veroorzaken.</p>',
                ],
            ],
            [
                'h' => '6. Links',
                'body' => [
                    '<p>Indien de website links naar andere sites van derden bevat, oefent :company geen enkele controle uit over die sites en inhoud. :company aanvaardt in geen geval enige aansprakelijkheid voor de inhoud van een link die toebehoort aan een externe website.</p>',
                ],
            ],
            [
                'h' => '7. Toepasselijk recht en bevoegde rechter',
                'body' => [
                    '<p>De relatie tussen :company en de gebruiker wordt beheerst door de geldende Spaanse wetgeving. Voor de beslechting van geschillen onderwerpen partijen zich aan de rechtbanken van de woonplaats van de eigenaar, tenzij de toepasselijke consumentenregelgeving anders bepaalt.</p>',
                ],
            ],
        ],
    ],

    'privacy' => [
        'title' => 'Privacybeleid',
        'updated' => 'Laatst bijgewerkt: mei 2026',
        'sections' => [
            [
                'h' => '1. Verwerkingsverantwoordelijke',
                'body' => [
                    '<p>De verantwoordelijke voor de verwerking van de via :domain verzamelde persoonsgegevens is:</p>',
                    '<ul>'
                        .'<li><strong>Verantwoordelijke:</strong> :company</li>'
                        .'<li><strong>Fiscaal nummer:</strong> :legal_id</li>'
                        .'<li><strong>Adres:</strong> :address</li>'
                        .'<li><strong>E-mail:</strong> :email</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Gegevens die wij verwerken',
                'body' => [
                    '<p>Wij verwerken de gegevens die u vrijwillig verstrekt, voornamelijk via het contactformulier: naam, naam van de accommodatie, e-mailadres en de inhoud van het bericht. Als u een dienst afneemt, verwerken wij ook de factuurgegevens die nodig zijn om de bijbehorende factuur op te stellen.</p>',
                    '<p>Wij kunnen ook technische navigatiegegevens op geaggregeerde en anonieme wijze verwerken voor statistische doeleinden, zonder u persoonlijk te identificeren.</p>',
                ],
            ],
            [
                'h' => '3. Doeleinden en rechtsgrond',
                'body' => [
                    '<ul>'
                        .'<li><strong>Uw contact- of demoverzoek behandelen</strong> en uw vragen beantwoorden. Rechtsgrond: uw toestemming en het uitvoeren van precontractuele maatregelen op uw verzoek.</li>'
                        .'<li><strong>De contractuele relatie beheren</strong> en de dienst leveren als u een abonnement afsluit. Rechtsgrond: uitvoering van de overeenkomst.</li>'
                        .'<li><strong>Wettelijke verplichtingen nakomen</strong>, met name fiscale en boekhoudkundige. Rechtsgrond: wettelijke verplichting.</li>'
                        .'<li><strong>Anonieme statistieken opstellen</strong> over het gebruik van de site. Rechtsgrond: gerechtvaardigd belang bij het verbeteren van onze diensten.</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '4. Bewaartermijn',
                'body' => [
                    '<p>Wij bewaren uw gegevens zolang onze relatie duurt en, na afloop daarvan, gedurende de wettelijk vereiste termijnen om eventuele aansprakelijkheden af te handelen (bijvoorbeeld die voorzien in de fiscale en handelsregelgeving). Contactgegevens uit verzoeken die niet tot een overeenkomst leiden, worden alleen bewaard zolang als nodig is om uw verzoek te behandelen.</p>',
                ],
            ],
            [
                'h' => '5. Ontvangers en verwerkers',
                'body' => [
                    '<p>Wij delen uw gegevens niet met derden, behalve bij wettelijke verplichting. Om de dienst te leveren maken wij gebruik van leveranciers die als verwerker optreden en passende waarborgen bieden:</p>',
                    '<ul>'
                        .'<li><strong>Hostingprovider:</strong> servers in de Europese Unie.</li>'
                        .'<li><strong>Betaalprovider:</strong> Stripe, om abonnementsbetalingen veilig te verwerken.</li>'
                        .'<li><strong>E-mailverzending:</strong> Brevo (Sendinblue), voor transactionele e-mails.</li>'
                        .'<li><strong>Automatische vertaaldiensten:</strong> uitsluitend gebruikt om de inhoud van de websites te vertalen, zonder identificerende persoonsgegevens op te nemen.</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '6. Internationale doorgiften',
                'body' => [
                    '<p>In de regel worden de gegevens binnen de Europese Economische Ruimte verwerkt. Wanneer een van onze leveranciers gegevens buiten de EER verwerkt, wordt dit gewaarborgd via de mechanismen voorzien in de Algemene Verordening Gegevensbescherming (modelcontractbepalingen of adequaatheidsbesluiten van de Europese Commissie).</p>',
                ],
            ],
            [
                'h' => '7. Uw rechten',
                'body' => [
                    '<p>U kunt te allen tijde de volgende rechten uitoefenen door te schrijven naar :email, met vermelding van het recht dat u wenst uit te oefenen:</p>',
                    '<ul>'
                        .'<li>Toegang tot uw persoonsgegevens.</li>'
                        .'<li>Rectificatie van onjuiste gegevens.</li>'
                        .'<li>Wissing van gegevens wanneer deze niet langer nodig zijn.</li>'
                        .'<li>Bezwaar tegen de verwerking.</li>'
                        .'<li>Beperking van de verwerking in bepaalde omstandigheden.</li>'
                        .'<li>Overdraagbaarheid van uw gegevens naar een andere verantwoordelijke.</li>'
                        .'<li>Intrekking van de gegeven toestemming, zonder dat dit de rechtmatigheid van de eerdere verwerking aantast.</li>'
                        .'</ul>',
                    '<p>Als u van mening bent dat de verwerking niet in overeenstemming is met de regelgeving, hebt u het recht een klacht in te dienen bij de toezichthoudende autoriteit, in Spanje het Spaanse agentschap voor gegevensbescherming (<a href="https://www.aepd.es" target="_blank" rel="noopener">www.aepd.es</a>).</p>',
                ],
            ],
            [
                'h' => '8. Beveiliging',
                'body' => [
                    '<p>Wij passen passende technische en organisatorische maatregelen toe om een op het risico afgestemd beveiligingsniveau te waarborgen, waaronder versleuteling van de communicatie (HTTPS), toegangscontrole en back-ups.</p>',
                ],
            ],
            [
                'h' => '9. Wijzigingen in dit beleid',
                'body' => [
                    '<p>Wij kunnen dit privacybeleid bijwerken om het aan te passen aan wetswijzigingen of veranderingen in onze diensten. Wij raden u aan het regelmatig te raadplegen.</p>',
                ],
            ],
        ],
    ],

    'cookies' => [
        'title' => 'Cookiebeleid',
        'updated' => 'Laatst bijgewerkt: mei 2026',
        'sections' => [
            [
                'h' => '1. Wat zijn cookies',
                'body' => [
                    '<p>Een cookie is een klein tekstbestand dat een website op uw apparaat opslaat wanneer u die bezoekt. Het zorgt ervoor dat de site correct werkt en kan in sommige gevallen uw voorkeuren onthouden of statistische informatie verzamelen.</p>',
                ],
            ],
            [
                'h' => '2. Cookies die wij gebruiken',
                'body' => [
                    '<p>Op :domain proberen wij zo weinig mogelijk cookies te gebruiken. Concreet:</p>',
                    '<ul>'
                        .'<li><strong>Technische of noodzakelijke cookies:</strong> onmisbaar voor de werking van de site en de veiligheid van het navigeren (bijvoorbeeld het beheer van de sessie en de bescherming tegen CSRF-aanvallen). Ze vereisen geen toestemming.</li>'
                        .'<li><strong>Cookie voor taalvoorkeur:</strong> onthoudt de door u gekozen taal om de site bij volgende bezoeken in die taal te tonen.</li>'
                        .'<li><strong>Eigen, anonieme analyse:</strong> wij meten bezoeken op geaggregeerde wijze, zonder u te identificeren of gegevens met derden te delen en zonder advertentieprofielen aan te maken.</li>'
                        .'</ul>',
                    '<p>Wij gebruiken geen advertentiecookies of opdringerige trackingcookies van derden.</p>',
                ],
            ],
            [
                'h' => '3. Cookies beheren',
                'body' => [
                    '<p>U kunt de op uw apparaat geïnstalleerde cookies toestaan, blokkeren of verwijderen door de opties van de browser die u gebruikt te configureren. Hieronder vindt u de hulplinks van de meest gebruikte browsers:</p>',
                    '<ul>'
                        .'<li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">Google Chrome</a></li>'
                        .'<li><a href="https://support.mozilla.org/nl/kb/cookies-en-websitegegevens-verwijderen-firefox" target="_blank" rel="noopener">Mozilla Firefox</a></li>'
                        .'<li><a href="https://support.apple.com/nl-nl/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a></li>'
                        .'<li><a href="https://support.microsoft.com/nl-nl/microsoft-edge" target="_blank" rel="noopener">Microsoft Edge</a></li>'
                        .'</ul>',
                    '<p>Houd er rekening mee dat als u de technische cookies uitschakelt, sommige functies van de site mogelijk niet correct werken.</p>',
                ],
            ],
            [
                'h' => '4. Wijzigingen in het cookiebeleid',
                'body' => [
                    '<p>Wij kunnen dit cookiebeleid wijzigen op grond van nieuwe wettelijke vereisten of technische veranderingen. Wij raden u aan het te raadplegen telkens wanneer u de site bezoekt.</p>',
                ],
            ],
        ],
    ],

];
