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

    // ──────────────── ALGEMENE VOORWAARDEN VAN DE DIENST ────────────────
    'terms' => [
        'title' => 'Algemene voorwaarden van de dienst',
        'updated' => 'Laatst bijgewerkt: juni 2026',
        'sections' => [
            [
                'h' => '1. Identificatie en aanvaarding',
                'body' => [
                    '<p>Deze algemene voorwaarden (hierna de "Voorwaarden") regelen het afsluiten en het gebruik van de diensten die :company ("Roomlyz") aanbiedt via de website :domain. Wij raden u aan ze aandachtig te lezen voordat u afsluit.</p>',
                    '<p>Het afsluiten van een van onze abonnementen, evenals het gebruik van het klantenpaneel, houdt de volledige en onvoorwaardelijke aanvaarding van deze Voorwaarden in. Als u het met een ervan niet eens bent, verzoeken wij u de dienst niet af te sluiten.</p>',
                    '<ul>'
                        .'<li><strong>Aanbieder:</strong> :company</li>'
                        .'<li><strong>Fiscaal nummer:</strong> :legal_id</li>'
                        .'<li><strong>Vestiging:</strong> :address</li>'
                        .'<li><strong>E-mail:</strong> :email</li>'
                        .'<li><strong>Website:</strong> :domain</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Beschrijving van de dienst',
                'body' => [
                    '<p>Roomlyz is een software-as-a-service (SaaS) die professionele websites voor toeristische accommodaties —hotels, villa\'s, appartementen, landhuizen en dergelijke— maakt, publiceert en onderhoudt. De klant beheert de inhoud van zijn website vanuit een eenvoudig paneel, zonder technische kennis.</p>',
                    '<p>De dienst wordt aangeboden in verschillende abonnementen, waarvan de concrete prestaties op het moment van afsluiten op :domain worden beschreven. In het algemeen:</p>',
                    '<ul>'
                        .'<li><strong>Basic-abonnement:</strong> professionele website van één pagina, hosting inbegrepen.</li>'
                        .'<li><strong>Premium-abonnement:</strong> meerdere pagina\'s, meertalig, met uitgebreide galerij, gedetailleerde kamers, statistieken en andere geavanceerde functies.</li>'
                        .'<li><strong>Demo of gratis proefperiode:</strong> tijdelijke toegang tot de dienst zodat de klant deze kan beoordelen voordat hij afsluit.</li>'
                        .'</ul>',
                    '<p>De dienst wordt aangeboden op abonnementsbasis. De klant verwerft niet de software of de sjablonen, maar het recht om deze te gebruiken zolang het abonnement actief blijft.</p>',
                ],
            ],
            [
                'h' => '3. Afsluitproces',
                'body' => [
                    '<p>Het afsluiten gebeurt via :domain of het klantenpaneel. De klant kiest het abonnement en de facturatiecyclus (maandelijks of jaarlijks) en voltooit de betaling via de beveiligde betaalgateway.</p>',
                    '<p>Zodra het afsluiten is bevestigd, wordt een account in het klantenpaneel geactiveerd en ontvangt de klant zijn toegangsgegevens. De klant is verantwoordelijk voor het bewaren van deze gegevens en voor alle activiteit die ermee wordt verricht, en dient ons onmiddellijk op de hoogte te stellen van elk ongeoorloofd gebruik.</p>',
                ],
            ],
            [
                'h' => '4. Gratis proefperiode',
                'body' => [
                    '<p>Roomlyz kan een gratis proefperiode aanbieden, zonder dat een kaart vereist is en zonder verplichting. Tijdens die periode beschikt de klant over de website die als demonstratie is gepubliceerd.</p>',
                    '<p>Als de proefperiode eindigt zonder dat een abonnement wordt afgesloten, wordt de website opgeschort. De proefperiode genereert geen automatische afschrijving.</p>',
                ],
            ],
            [
                'h' => '5. Prijzen, belastingen en facturatie',
                'body' => [
                    '<p>De van toepassing zijnde prijzen zijn die welke op het moment van afsluiten op :domain zijn gepubliceerd. Tenzij anders aangegeven, worden de prijzen exclusief btw weergegeven; de van toepassing zijnde belastingen worden berekend en toegevoegd op basis van het land van de klant.</p>',
                    '<p>De klant kan kiezen voor maandelijkse of jaarlijkse facturatie. Bij de jaarlijkse optie wordt het bedrag voor de twaalf maanden vooraf betaald. Facturen worden elektronisch uitgereikt en zijn beschikbaar in het klantenpaneel.</p>',
                    '<p>Roomlyz kan de prijzen van haar abonnementen wijzigen. Elke wijziging wordt met een redelijke termijn meegedeeld en is van toepassing vanaf de volgende verlenging, nooit binnen een reeds gefactureerde periode.</p>',
                ],
            ],
            [
                'h' => '6. Betaling en automatische verlenging',
                'body' => [
                    '<p>De betaling wordt verwerkt via Stripe, onze betaalgateway, met de kaart of het betaalmiddel dat de klant verstrekt. Het abonnement wordt aan het einde van elke periode (maandelijks of jaarlijks) automatisch verlengd totdat de klant het opzegt.</p>',
                    '<p>Als een afschrijving mislukt, worden nieuwe pogingen ondernomen. Als de betaling niet wordt voldaan, kan Roomlyz de dienst opschorten totdat de schuld is voldaan.</p>',
                ],
            ],
            [
                'h' => '7. Registratie en beheer van de domeinnaam',
                'body' => [
                    '<p>Bij het afsluiten van het abonnement beheert en verzorgt Roomlyz de registratie van de geselecteerde domeinnaam namens de klant. De klant verleent zijn uitdrukkelijke toestemming opdat Roomlyz optreedt als zijn technische vertegenwoordiger voor die registratie. Het domein is en zal altijd eigendom van de klant zijn.</p>',
                    '<p>De klant is als enige verantwoordelijk voor de keuze van de domeinnaam en garandeert dat deze naam geen merk-, handelsnaam- of andere rechten van derden schendt. Roomlyz treedt uitsluitend op als technische tussenpersoon voor de registratie en aanvaardt geen enkele aansprakelijkheid voor de door de klant gemaakte naamkeuze.</p>',
                    '<p>Zolang het abonnement actief blijft, verzorgt Roomlyz het beheer en de verlenging van het domein. Bij beëindiging van de dienst kan de klant verzoeken om de overdracht van het domein naar zijn eigen account of registrar, en Roomlyz zal deze overdracht faciliteren, onverminderd de toepasselijke registratiekosten.</p>',
                    '<p>Wanneer de website tijdens de proefperiode of tijdelijk wordt gepubliceerd op een subdomein van :domain (bijvoorbeeld naam.:domain), behoort dat subdomein toe aan Roomlyz en wordt het slechts tijdelijk ter beschikking gesteld, zonder dat de klant er enig recht op verwerft.</p>',
                ],
            ],
            [
                'h' => '8. Looptijd, opzegging en opschorting',
                'body' => [
                    '<p>Het abonnement heeft een onbepaalde looptijd en blijft van kracht totdat de klant het opzegt. De klant kan op elk moment opzeggen vanuit zijn paneel; de opzegging wordt van kracht aan het einde van de reeds betaalde periode, waarbij de dienst tot die datum behouden blijft.</p>',
                    '<p>Behoudens een eventueel toepasselijk wettelijk herroepingsrecht worden bedragen voor een reeds begonnen periode niet terugbetaald. Zodra het abonnement eindigt, wordt de website opgeschort en wordt de inhoud gedurende een periode van 90 dagen bewaard voor het geval de klant deze wenst te reactiveren.</p>',
                    '<p>Roomlyz kan de dienst opschorten of beëindigen in geval van niet-betaling of ernstige niet-nakoming van deze Voorwaarden door de klant.</p>',
                ],
            ],
            [
                'h' => '9. Verplichtingen van de klant en inhoud',
                'body' => [
                    '<p>De klant verbindt zich ertoe waarheidsgetrouwe en rechtmatige informatie te verstrekken en via de dienst geen onrechtmatige, beledigende, misleidende inhoud of inhoud die rechten van derden schendt te publiceren. De klant garandeert dat hij over de nodige rechten beschikt op de teksten, afbeeldingen en overige materialen die hij in zijn website opneemt.</p>',
                    '<p>De klant is als enige verantwoordelijk voor de inhoud van zijn website. Roomlyz treedt op als louter technische aanbieder en beoordeelt de inhoud niet vooraf, maar kan inhoud verwijderen die kennelijk onrechtmatig is of waarvan de verwijdering door een bevoegde autoriteit wordt verlangd.</p>',
                ],
            ],
            [
                'h' => '10. Intellectuele eigendom',
                'body' => [
                    '<p>De klant behoudt de eigendom van de inhoud die hij verstrekt. Door het afsluiten verleent de klant Roomlyz een niet-exclusieve licentie om die inhoud te hosten, te reproduceren en openbaar te maken met als enig doel het leveren van de dienst.</p>',
                    '<p>Het platform, de sjablonen, de ontwerpen, de broncode en het merk Roomlyz zijn eigendom van :company en worden beschermd door de regelgeving inzake intellectuele en industriële eigendom. Het afsluiten houdt geen overdracht in van enig recht daarop dat verder gaat dan het in deze Voorwaarden beschreven gebruiksrecht.</p>',
                ],
            ],
            [
                'h' => '11. Gegevensbescherming',
                'body' => [
                    '<p>De verwerking van de persoonsgegevens van de klant valt onder ons Privacybeleid. Wat betreft de persoonsgegevens van bezoekers of gasten die via de website van de klant worden verwerkt, treedt Roomlyz op als verwerker namens de klant, die de verwerkingsverantwoordelijke is, en verwerkt zij deze gegevens uitsluitend volgens zijn instructies en deze Voorwaarden.</p>',
                    '<p>Beide partijen verbinden zich ertoe de Algemene Verordening Gegevensbescherming (AVG) en de overige toepasselijke regelgeving na te leven.</p>',
                ],
            ],
            [
                'h' => '12. Beschikbaarheid van de dienst en ondersteuning',
                'body' => [
                    '<p>Roomlyz zet redelijke middelen in om de dienst continu beschikbaar te houden, maar garandeert geen ononderbroken beschikbaarheid. Er kunnen zich tijdelijke onderbrekingen voordoen door onderhoud, updates of oorzaken buiten onze wil.</p>',
                    '<p>De ondersteuning wordt per e-mail geleverd. Premium-abonnementen beschikken over prioritaire ondersteuning met voorkeursresponstijden.</p>',
                ],
            ],
            [
                'h' => '13. Garanties en beperking van aansprakelijkheid',
                'body' => [
                    '<p>De dienst wordt geleverd "zoals deze is", volgens de prestaties die in elk abonnement worden beschreven. Voor zover wettelijk toegestaan, is Roomlyz niet aansprakelijk voor indirecte schade, winstderving, gemiste boekingen of inkomsten die voortvloeien uit het gebruik of de onmogelijkheid van gebruik van de dienst.</p>',
                    '<p>De totale aansprakelijkheid van Roomlyz jegens de klant is, op welke grond dan ook, beperkt tot het bedrag dat de klant daadwerkelijk heeft betaald gedurende de twaalf maanden voorafgaand aan het feit dat aanleiding geeft tot de vordering. Niets in deze Voorwaarden sluit aansprakelijkheid uit of beperkt deze die wettelijk niet kan worden uitgesloten of beperkt, noch de rechten die de klant als consument toekomen.</p>',
                ],
            ],
            [
                'h' => '14. Wijziging van de voorwaarden',
                'body' => [
                    '<p>Roomlyz kan deze Voorwaarden wijzigen om ze aan te passen aan wettelijke of technische veranderingen of veranderingen in haar diensten. Wezenlijke wijzigingen worden de klant met een redelijke termijn meegedeeld. Voortgezet gebruik van de dienst nadat de wijzigingen in werking zijn getreden, houdt de aanvaarding ervan in.</p>',
                ],
            ],
            [
                'h' => '15. Overdracht',
                'body' => [
                    '<p>De klant mag zijn contractuele positie of de uit deze Voorwaarden voortvloeiende rechten niet overdragen zonder voorafgaande schriftelijke toestemming van Roomlyz. Roomlyz mag het contract overdragen aan een entiteit van haar groep of als gevolg van een vennootschappelijke transactie, waarbij in elk geval het behoud van de dienstvoorwaarden wordt gewaarborgd.</p>',
                ],
            ],
            [
                'h' => '16. Toepasselijk recht en geschillenbeslechting',
                'body' => [
                    '<p>Deze Voorwaarden worden beheerst door het Spaanse recht. Voor de beslechting van geschillen onderwerpen de partijen zich aan de rechtbanken van de vestigingsplaats van :company, tenzij de toepasselijke consumentenregelgeving een andere bevoegde rechter vaststelt.</p>',
                    '<p>Als de klant als consument handelt, beschikt hij bovendien over het platform voor onlinegeschillenbeslechting van de Europese Commissie, bereikbaar op <a href="https://ec.europa.eu/consumers/odr" target="_blank" rel="noopener">ec.europa.eu/consumers/odr</a>.</p>',
                ],
            ],
            [
                'h' => '17. Contact',
                'body' => [
                    '<p>Voor vragen over deze Voorwaarden of de dienst kunt u ons schrijven op :email. Wij helpen u graag verder.</p>',
                ],
            ],
        ],
    ],

];
