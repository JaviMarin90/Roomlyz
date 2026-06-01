<?php

/**
 * Rechtliche Inhalte von roomlyz.com (DE). Die Platzhalter (:company, :legal_id,
 * :address, :email, :domain, :year...) werden vom PageController mit den
 * Steuerdaten aus /ajustes ersetzt; fehlende Werte erscheinen als [pendiente].
 */

return [

    'notice' => [
        'title' => 'Impressum',
        'updated' => 'Letzte Aktualisierung: Mai 2026',
        'sections' => [
            [
                'h' => '1. Angaben zum Anbieter',
                'body' => [
                    '<p>In Erfüllung der Informationspflicht werden die folgenden Angaben zum Betreiber dieser Website bereitgestellt:</p>',
                    '<ul>'
                        .'<li><strong>Betreiber:</strong> :company</li>'
                        .'<li><strong>Steuernummer/USt-IdNr.:</strong> :legal_id</li>'
                        .'<li><strong>Anschrift:</strong> :address</li>'
                        .'<li><strong>E-Mail:</strong> :email</li>'
                        .'<li><strong>Website:</strong> :domain</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Gegenstand',
                'body' => [
                    '<p>Dieses Impressum regelt die Nutzung der Website :domain (nachfolgend die „Website"), die im Eigentum von :company steht. Das Aufrufen der Website verleiht den Status eines Nutzers und bedeutet die vollständige Annahme aller Klauseln dieses Impressums.</p>',
                    '<p>Über die Website stellt :company Informationen über ihre Dienstleistungen zur Erstellung und zum Hosting professioneller Websites für Beherbergungsbetriebe bereit.</p>',
                ],
            ],
            [
                'h' => '3. Nutzungsbedingungen',
                'body' => [
                    '<p>Der Nutzer verpflichtet sich, die Website, ihre Inhalte und Dienste im Einklang mit dem Gesetz, diesem Impressum, den guten Sitten und der öffentlichen Ordnung zu nutzen. Er verpflichtet sich außerdem, die Website nicht für rechtswidrige oder die Rechte und Interessen Dritter verletzende Zwecke zu nutzen und keine Handlungen vorzunehmen, die die Website beschädigen, unbrauchbar machen oder überlasten oder ihre normale Nutzung verhindern.</p>',
                ],
            ],
            [
                'h' => '4. Geistiges und gewerbliches Eigentum',
                'body' => [
                    '<p>Sämtliche Inhalte der Website (Texte, Fotografien, Grafiken, Bilder, Technologie, Software, grafische Gestaltung und Quellcode) stellen ein Werk dar, dessen Eigentum :company gehört, ohne dass dem Nutzer Verwertungsrechte daran über das für die ordnungsgemäße Nutzung der Website unbedingt Erforderliche hinaus als übertragen gelten.</p>',
                    '<p>Marken, Handelsnamen und Kennzeichen gehören :company oder Dritten, und der Zugriff auf die Website verleiht keinerlei Rechte daran.</p>',
                ],
            ],
            [
                'h' => '5. Haftungsausschluss',
                'body' => [
                    '<p>:company haftet nicht für Schäden jeglicher Art, die sich aus der technischen Verfügbarkeit und Kontinuität des Betriebs der Website ergeben können. In jedem Fall ergreift :company die erforderlichen Maßnahmen, um die Verfügbarkeit und Kontinuität ihrer Website zu gewährleisten.</p>',
                    '<p>:company garantiert nicht das Fehlen von Viren oder anderen Elementen auf der Website, die von außenstehenden Dritten eingeführt wurden und Veränderungen in den Systemen des Nutzers verursachen können.</p>',
                ],
            ],
            [
                'h' => '6. Links',
                'body' => [
                    '<p>Sofern die Website Links zu anderen Websites Dritter enthält, übt :company keinerlei Kontrolle über diese Websites und Inhalte aus. :company übernimmt in keinem Fall die Haftung für die Inhalte eines Links, der zu einer externen Website gehört.</p>',
                ],
            ],
            [
                'h' => '7. Anwendbares Recht und Gerichtsstand',
                'body' => [
                    '<p>Das Verhältnis zwischen :company und dem Nutzer unterliegt der geltenden spanischen Gesetzgebung. Zur Beilegung etwaiger Streitigkeiten unterwerfen sich die Parteien den Gerichten am Sitz des Betreibers, sofern die anwendbaren Verbraucherschutzvorschriften nichts anderes vorsehen.</p>',
                ],
            ],
        ],
    ],

    'privacy' => [
        'title' => 'Datenschutzerklärung',
        'updated' => 'Letzte Aktualisierung: Mai 2026',
        'sections' => [
            [
                'h' => '1. Verantwortlicher',
                'body' => [
                    '<p>Verantwortlich für die über :domain erhobenen personenbezogenen Daten ist:</p>',
                    '<ul>'
                        .'<li><strong>Verantwortlicher:</strong> :company</li>'
                        .'<li><strong>Steuernummer/USt-IdNr.:</strong> :legal_id</li>'
                        .'<li><strong>Anschrift:</strong> :address</li>'
                        .'<li><strong>E-Mail:</strong> :email</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Welche Daten wir verarbeiten',
                'body' => [
                    '<p>Wir verarbeiten die Daten, die Sie uns freiwillig zur Verfügung stellen, hauptsächlich über das Kontaktformular: Name, Name der Unterkunft, E-Mail-Adresse und den Inhalt der Nachricht. Wenn Sie eine Leistung in Anspruch nehmen, verarbeiten wir außerdem die zur Rechnungsstellung erforderlichen Abrechnungsdaten.</p>',
                    '<p>Wir können außerdem technische Navigationsdaten in aggregierter und anonymer Form zu statistischen Zwecken verarbeiten, ohne Sie persönlich zu identifizieren.</p>',
                ],
            ],
            [
                'h' => '3. Zwecke und Rechtsgrundlage',
                'body' => [
                    '<ul>'
                        .'<li><strong>Bearbeitung Ihrer Kontakt- oder Demo-Anfrage</strong> und Beantwortung Ihrer Fragen. Rechtsgrundlage: Ihre Einwilligung und die Durchführung vorvertraglicher Maßnahmen auf Ihre Anfrage.</li>'
                        .'<li><strong>Verwaltung des Vertragsverhältnisses</strong> und Erbringung der Leistung, wenn Sie einen Tarif abschließen. Rechtsgrundlage: Vertragserfüllung.</li>'
                        .'<li><strong>Erfüllung gesetzlicher Pflichten</strong>, insbesondere steuer- und buchhaltungsrechtlicher. Rechtsgrundlage: rechtliche Verpflichtung.</li>'
                        .'<li><strong>Erstellung anonymer Statistiken</strong> zur Nutzung der Website. Rechtsgrundlage: berechtigtes Interesse an der Verbesserung unserer Dienste.</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '4. Aufbewahrungsdauer',
                'body' => [
                    '<p>Wir bewahren Ihre Daten für die Dauer unserer Beziehung auf und nach deren Ende für die gesetzlich vorgeschriebenen Fristen, um etwaigen Haftungen nachzukommen (z. B. die in den steuer- und handelsrechtlichen Vorschriften vorgesehenen). Kontaktdaten aus Anfragen, die nicht zu einem Vertrag führen, werden nur so lange aufbewahrt, wie es zur Bearbeitung Ihrer Anfrage erforderlich ist.</p>',
                ],
            ],
            [
                'h' => '5. Empfänger und Auftragsverarbeiter',
                'body' => [
                    '<p>Wir geben Ihre Daten nicht an Dritte weiter, außer aufgrund gesetzlicher Verpflichtung. Zur Erbringung der Leistung greifen wir auf Anbieter zurück, die als Auftragsverarbeiter handeln und angemessene Garantien bieten:</p>',
                    '<ul>'
                        .'<li><strong>Hosting-Anbieter:</strong> Server in der Europäischen Union.</li>'
                        .'<li><strong>Zahlungs-Gateway:</strong> Stripe, zur sicheren Verarbeitung der Abonnementzahlungen.</li>'
                        .'<li><strong>E-Mail-Versand:</strong> Brevo (Sendinblue), für transaktionale E-Mails.</li>'
                        .'<li><strong>Automatische Übersetzungsdienste:</strong> ausschließlich zur Übersetzung der Website-Inhalte, ohne identifizierende personenbezogene Daten einzubeziehen.</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '6. Internationale Übermittlungen',
                'body' => [
                    '<p>In der Regel werden die Daten innerhalb des Europäischen Wirtschaftsraums verarbeitet. Sofern einer unserer Anbieter Daten außerhalb des EWR verarbeitet, wird dies durch die in der Datenschutz-Grundverordnung vorgesehenen Mechanismen abgesichert (Standardvertragsklauseln oder Angemessenheitsbeschlüsse der Europäischen Kommission).</p>',
                ],
            ],
            [
                'h' => '7. Ihre Rechte',
                'body' => [
                    '<p>Sie können die folgenden Rechte jederzeit ausüben, indem Sie an :email schreiben und das gewünschte Recht angeben:</p>',
                    '<ul>'
                        .'<li>Auskunft über Ihre personenbezogenen Daten.</li>'
                        .'<li>Berichtigung unrichtiger Daten.</li>'
                        .'<li>Löschung der Daten, wenn sie nicht mehr erforderlich sind.</li>'
                        .'<li>Widerspruch gegen die Verarbeitung.</li>'
                        .'<li>Einschränkung der Verarbeitung unter bestimmten Umständen.</li>'
                        .'<li>Übertragbarkeit Ihrer Daten an einen anderen Verantwortlichen.</li>'
                        .'<li>Widerruf der erteilten Einwilligung, ohne die Rechtmäßigkeit der vorherigen Verarbeitung zu berühren.</li>'
                        .'</ul>',
                    '<p>Wenn Sie der Ansicht sind, dass die Verarbeitung nicht den Vorschriften entspricht, haben Sie das Recht, eine Beschwerde bei der Aufsichtsbehörde einzureichen, in Spanien die spanische Datenschutzbehörde (<a href="https://www.aepd.es" target="_blank" rel="noopener">www.aepd.es</a>).</p>',
                ],
            ],
            [
                'h' => '8. Sicherheit',
                'body' => [
                    '<p>Wir wenden geeignete technische und organisatorische Maßnahmen an, um ein dem Risiko angemessenes Sicherheitsniveau zu gewährleisten, einschließlich der Verschlüsselung der Kommunikation (HTTPS), der Zugriffskontrolle und der Erstellung von Sicherungskopien.</p>',
                ],
            ],
            [
                'h' => '9. Änderungen dieser Erklärung',
                'body' => [
                    '<p>Wir können diese Datenschutzerklärung aktualisieren, um sie an gesetzliche Neuerungen oder Änderungen unserer Dienste anzupassen. Wir empfehlen Ihnen, sie regelmäßig zu überprüfen.</p>',
                ],
            ],
        ],
    ],

    'cookies' => [
        'title' => 'Cookie-Richtlinie',
        'updated' => 'Letzte Aktualisierung: Mai 2026',
        'sections' => [
            [
                'h' => '1. Was Cookies sind',
                'body' => [
                    '<p>Ein Cookie ist eine kleine Textdatei, die eine Website beim Besuch auf Ihrem Gerät speichert. Sie sorgt dafür, dass die Website ordnungsgemäß funktioniert, und kann in einigen Fällen Ihre Einstellungen speichern oder statistische Informationen erfassen.</p>',
                ],
            ],
            [
                'h' => '2. Cookies, die wir verwenden',
                'body' => [
                    '<p>Auf :domain versuchen wir, so wenige Cookies wie möglich zu verwenden. Konkret:</p>',
                    '<ul>'
                        .'<li><strong>Technische oder notwendige Cookies:</strong> unverzichtbar für den Betrieb der Website und die Sicherheit der Navigation (z. B. Sitzungsverwaltung und Schutz vor CSRF-Angriffen). Sie erfordern keine Einwilligung.</li>'
                        .'<li><strong>Cookie zur Sprachpräferenz:</strong> merkt sich die von Ihnen gewählte Sprache, um Ihnen die Website bei künftigen Besuchen in dieser anzuzeigen.</li>'
                        .'<li><strong>Eigene, anonyme Analyse:</strong> wir messen die Besuche in aggregierter Form, ohne Sie zu identifizieren oder Daten an Dritte weiterzugeben und ohne Werbeprofile zu erstellen.</li>'
                        .'</ul>',
                    '<p>Wir verwenden keine Werbe-Cookies oder aufdringlichen Tracking-Cookies von Dritten.</p>',
                ],
            ],
            [
                'h' => '3. Wie Sie Cookies verwalten',
                'body' => [
                    '<p>Sie können die auf Ihrem Gerät installierten Cookies zulassen, blockieren oder löschen, indem Sie die Optionen des von Ihnen verwendeten Browsers konfigurieren. Nachfolgend finden Sie die Hilfe-Links der gängigsten Browser:</p>',
                    '<ul>'
                        .'<li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">Google Chrome</a></li>'
                        .'<li><a href="https://support.mozilla.org/de/kb/cookies-und-website-daten-in-firefox-loschen" target="_blank" rel="noopener">Mozilla Firefox</a></li>'
                        .'<li><a href="https://support.apple.com/de-de/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a></li>'
                        .'<li><a href="https://support.microsoft.com/de-de/microsoft-edge" target="_blank" rel="noopener">Microsoft Edge</a></li>'
                        .'</ul>',
                    '<p>Bitte beachten Sie, dass einige Funktionen der Website möglicherweise nicht korrekt funktionieren, wenn Sie die technischen Cookies deaktivieren.</p>',
                ],
            ],
            [
                'h' => '4. Änderungen der Cookie-Richtlinie',
                'body' => [
                    '<p>Wir können diese Cookie-Richtlinie aufgrund neuer gesetzlicher Anforderungen oder technischer Änderungen anpassen. Wir empfehlen Ihnen, sie bei jedem Zugriff auf die Website zu überprüfen.</p>',
                ],
            ],
        ],
    ],

    // ──────────────── ALLGEMEINE GESCHÄFTSBEDINGUNGEN ───────────────────
    'terms' => [
        'title' => 'Allgemeine Geschäftsbedingungen',
        'updated' => 'Letzte Aktualisierung: Juni 2026',
        'sections' => [
            [
                'h' => '1. Identifikation und Annahme',
                'body' => [
                    '<p>Diese Allgemeinen Geschäftsbedingungen (nachfolgend die „Bedingungen“) regeln den Abschluss und die Nutzung der Dienste, die :company („Roomlyz“) über die Website :domain anbietet. Wir empfehlen Ihnen, sie vor dem Abschluss aufmerksam zu lesen.</p>',
                    '<p>Der Abschluss eines unserer Tarife sowie die Nutzung des Kundenbereichs setzen die vollständige und vorbehaltlose Annahme dieser Bedingungen voraus. Wenn Sie mit einer von ihnen nicht einverstanden sind, bitten wir Sie, den Dienst nicht zu beauftragen.</p>',
                    '<ul>'
                        .'<li><strong>Anbieter:</strong> :company</li>'
                        .'<li><strong>Steuernummer:</strong> :legal_id</li>'
                        .'<li><strong>Sitz:</strong> :address</li>'
                        .'<li><strong>E-Mail:</strong> :email</li>'
                        .'<li><strong>Website:</strong> :domain</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Beschreibung des Dienstes',
                'body' => [
                    '<p>Roomlyz ist ein Software-as-a-Service (SaaS), der professionelle Websites für Beherbergungsbetriebe —Hotels, Villen, Apartments, Landhäuser und Ähnliches— erstellt, veröffentlicht und pflegt. Der Kunde verwaltet die Inhalte seiner Website über einen einfachen Bereich, ohne technische Kenntnisse zu benötigen.</p>',
                    '<p>Der Dienst wird in verschiedenen Tarifen angeboten, deren konkrete Leistungen zum Zeitpunkt des Abschlusses auf :domain beschrieben sind. Allgemein gilt:</p>',
                    '<ul>'
                        .'<li><strong>Tarif Basic:</strong> professionelle Website mit einer einzigen Seite, Hosting inklusive.</li>'
                        .'<li><strong>Tarif Premium:</strong> mehrseitige, mehrsprachige Website mit erweiterter Galerie, detaillierten Zimmern, Statistiken und weiteren erweiterten Funktionen.</li>'
                        .'<li><strong>Demo oder kostenlose Testphase:</strong> vorübergehender Zugang zum Dienst, damit der Kunde ihn vor dem Abschluss bewerten kann.</li>'
                        .'</ul>',
                    '<p>Der Dienst wird im Abonnement bereitgestellt. Der Kunde erwirbt weder die Software noch die Vorlagen, sondern das Recht, sie zu nutzen, solange das Abonnement aktiv bleibt.</p>',
                ],
            ],
            [
                'h' => '3. Abschlussprozess',
                'body' => [
                    '<p>Der Abschluss erfolgt über :domain oder den Kundenbereich. Der Kunde wählt den Tarif und den Abrechnungszeitraum (monatlich oder jährlich) und schließt die Zahlung über das sichere Zahlungsgateway ab.</p>',
                    '<p>Sobald der Abschluss bestätigt ist, wird ein Konto im Kundenbereich freigeschaltet und der Kunde erhält seine Zugangsdaten. Der Kunde ist für die Verwahrung dieser Zugangsdaten und für jede damit durchgeführte Aktivität verantwortlich und muss uns jede unbefugte Nutzung unverzüglich melden.</p>',
                ],
            ],
            [
                'h' => '4. Kostenlose Testphase',
                'body' => [
                    '<p>Roomlyz kann eine kostenlose Testphase anbieten, ohne dass eine Karte erforderlich ist und ohne Bindung. Während dieses Zeitraums verfügt der Kunde über die zu Demonstrationszwecken veröffentlichte Website.</p>',
                    '<p>Endet die Testphase, ohne dass ein Tarif abgeschlossen wird, wird die Website ausgesetzt. Die Testphase löst keine automatische Belastung aus.</p>',
                ],
            ],
            [
                'h' => '5. Preise, Steuern und Abrechnung',
                'body' => [
                    '<p>Es gelten die zum Zeitpunkt des Abschlusses auf :domain veröffentlichten Preise. Sofern nicht anders angegeben, werden die Preise ohne Mehrwertsteuer angezeigt; die anwendbaren Steuern werden je nach Land des Kunden berechnet und hinzugefügt.</p>',
                    '<p>Der Kunde kann zwischen monatlicher und jährlicher Abrechnung wählen. Bei der jährlichen Variante wird der den zwölf Monaten entsprechende Betrag im Voraus bezahlt. Die Rechnungen werden elektronisch ausgestellt und stehen im Kundenbereich zur Verfügung.</p>',
                    '<p>Roomlyz kann die Preise seiner Tarife ändern. Jede Änderung wird mit angemessener Vorankündigung mitgeteilt und gilt ab der nächsten Verlängerung, niemals innerhalb eines bereits abgerechneten Zeitraums.</p>',
                ],
            ],
            [
                'h' => '6. Zahlung und automatische Verlängerung',
                'body' => [
                    '<p>Die Zahlung wird über Stripe, unser Zahlungsgateway, mit der vom Kunden angegebenen Karte oder Zahlungsart abgewickelt. Das Abonnement verlängert sich am Ende jedes Zeitraums (monatlich oder jährlich) automatisch, bis der Kunde es kündigt.</p>',
                    '<p>Schlägt eine Abbuchung fehl, werden weitere Versuche unternommen. Wird die Zahlung nicht ausgeglichen, kann Roomlyz den Dienst aussetzen, bis die Schuld beglichen ist.</p>',
                ],
            ],
            [
                'h' => '7. Registrierung und Verwaltung des Domainnamens',
                'body' => [
                    '<p>Beim Abschluss des Tarifs verwaltet und veranlasst Roomlyz die Registrierung des ausgewählten Domainnamens im Namen des Kunden. Der Kunde erteilt seine ausdrückliche Einwilligung, dass Roomlyz als sein technischer Vertreter für diese Registrierung handelt. Die Domain ist und bleibt stets Eigentum des Kunden.</p>',
                    '<p>Der Kunde ist allein für die Wahl des Domainnamens verantwortlich und gewährleistet, dass dieser Name keine Marken-, Handelsnamen- oder sonstigen Rechte Dritter verletzt. Roomlyz handelt ausschließlich als technischer Vermittler für die Registrierung und übernimmt keinerlei Haftung für die vom Kunden getroffene Namenswahl.</p>',
                    '<p>Solange das Abonnement aktiv bleibt, übernimmt Roomlyz die Verwaltung und Verlängerung der Domain. Bei Beendigung des Dienstes kann der Kunde die Übertragung der Domain auf sein eigenes Konto oder seinen eigenen Registrar verlangen, und Roomlyz wird diese Übertragung erleichtern, unbeschadet der anfallenden Registrierungskosten.</p>',
                    '<p>Wird die Website während der Testphase oder vorübergehend auf einer Subdomain von :domain veröffentlicht (zum Beispiel name.:domain), gehört diese Subdomain Roomlyz und wird nur vorübergehend überlassen, ohne dass der Kunde ein Recht daran erwirbt.</p>',
                ],
            ],
            [
                'h' => '8. Laufzeit, Kündigung und Aussetzung',
                'body' => [
                    '<p>Das Abonnement hat eine unbefristete Laufzeit und bleibt in Kraft, bis der Kunde es kündigt. Der Kunde kann jederzeit über seinen Bereich kündigen; die Kündigung wird zum Ende des bereits bezahlten Zeitraums wirksam, wobei der Dienst bis zu diesem Datum erhalten bleibt.</p>',
                    '<p>Vorbehaltlich eines gegebenenfalls anwendbaren gesetzlichen Widerrufsrechts werden Beträge für einen bereits begonnenen Zeitraum nicht erstattet. Nach Beendigung des Abonnements wird die Website ausgesetzt und die Inhalte werden für einen Zeitraum von 90 Tagen aufbewahrt, falls der Kunde sie reaktivieren möchte.</p>',
                    '<p>Roomlyz kann den Dienst bei Nichtzahlung oder bei schwerwiegendem Verstoß des Kunden gegen diese Bedingungen aussetzen oder beenden.</p>',
                ],
            ],
            [
                'h' => '9. Pflichten des Kunden und Inhalte',
                'body' => [
                    '<p>Der Kunde verpflichtet sich, wahrheitsgemäße und rechtmäßige Informationen bereitzustellen und über den Dienst keine rechtswidrigen, beleidigenden, irreführenden Inhalte oder Inhalte zu veröffentlichen, die Rechte Dritter verletzen. Der Kunde gewährleistet, dass er über die erforderlichen Rechte an den Texten, Bildern und sonstigen Materialien verfügt, die er in seine Website einbindet.</p>',
                    '<p>Der Kunde ist allein für die Inhalte seiner Website verantwortlich. Roomlyz handelt als bloßer technischer Anbieter und prüft die Inhalte nicht vorab, kann jedoch solche entfernen, die offensichtlich rechtswidrig sind oder deren Entfernung von einer zuständigen Behörde verlangt wird.</p>',
                ],
            ],
            [
                'h' => '10. Geistiges Eigentum',
                'body' => [
                    '<p>Der Kunde behält das Eigentum an den von ihm bereitgestellten Inhalten. Mit dem Abschluss gewährt der Kunde Roomlyz eine nicht ausschließliche Lizenz, diese Inhalte ausschließlich zum Zweck der Erbringung des Dienstes zu hosten, zu vervielfältigen und öffentlich wiederzugeben.</p>',
                    '<p>Die Plattform, die Vorlagen, die Designs, der Quellcode und die Marke Roomlyz sind Eigentum von :company und durch die Vorschriften zum geistigen und gewerblichen Eigentum geschützt. Der Abschluss bedeutet keine Übertragung von Rechten an ihnen, die über das in diesen Bedingungen beschriebene Nutzungsrecht hinausgeht.</p>',
                ],
            ],
            [
                'h' => '11. Datenschutz',
                'body' => [
                    '<p>Die Verarbeitung der personenbezogenen Daten des Kunden richtet sich nach unserer Datenschutzerklärung. Hinsichtlich der personenbezogenen Daten der Besucher oder Gäste, die über die Website des Kunden verarbeitet werden, handelt Roomlyz als Auftragsverarbeiter im Auftrag des Kunden, der der Verantwortliche ist, und verarbeitet diese Daten ausschließlich gemäß seinen Weisungen und diesen Bedingungen.</p>',
                    '<p>Beide Parteien verpflichten sich, die Datenschutz-Grundverordnung (DSGVO) und die übrigen geltenden Vorschriften einzuhalten.</p>',
                ],
            ],
            [
                'h' => '12. Verfügbarkeit des Dienstes und Support',
                'body' => [
                    '<p>Roomlyz setzt angemessene Mittel ein, um den Dienst dauerhaft verfügbar zu halten, garantiert jedoch keine unterbrechungsfreie Verfügbarkeit. Aufgrund von Wartungsarbeiten, Aktualisierungen oder Ursachen außerhalb unseres Einflussbereichs kann es zu vorübergehenden Unterbrechungen kommen.</p>',
                    '<p>Der Support wird per E-Mail geleistet. Premium-Tarife verfügen über vorrangigen Support mit bevorzugten Reaktionszeiten.</p>',
                ],
            ],
            [
                'h' => '13. Gewährleistung und Haftungsbeschränkung',
                'body' => [
                    '<p>Der Dienst wird „wie besehen“ entsprechend den in jedem Tarif beschriebenen Leistungen bereitgestellt. Soweit gesetzlich zulässig, haftet Roomlyz nicht für mittelbare Schäden, entgangenen Gewinn, entgangene Buchungen oder Einnahmen, die aus der Nutzung oder der Unmöglichkeit der Nutzung des Dienstes entstehen.</p>',
                    '<p>Die Gesamthaftung von Roomlyz gegenüber dem Kunden ist aus welchem Rechtsgrund auch immer auf den Betrag begrenzt, den der Kunde in den zwölf Monaten vor dem haftungsauslösenden Ereignis tatsächlich gezahlt hat. Nichts in diesen Bedingungen schließt die Haftung aus oder beschränkt sie, die gesetzlich nicht ausgeschlossen oder beschränkt werden kann, noch die Rechte, die dem Kunden als Verbraucher zustehen.</p>',
                ],
            ],
            [
                'h' => '14. Änderung der Bedingungen',
                'body' => [
                    '<p>Roomlyz kann diese Bedingungen ändern, um sie an gesetzliche oder technische Änderungen oder Änderungen seiner Dienste anzupassen. Wesentliche Änderungen werden dem Kunden mit angemessener Vorankündigung mitgeteilt. Die fortgesetzte Nutzung des Dienstes nach Inkrafttreten der Änderungen gilt als deren Annahme.</p>',
                ],
            ],
            [
                'h' => '15. Abtretung',
                'body' => [
                    '<p>Der Kunde darf seine Vertragsstellung oder die sich aus diesen Bedingungen ergebenden Rechte nicht ohne die vorherige schriftliche Zustimmung von Roomlyz abtreten. Roomlyz kann den Vertrag an ein Unternehmen seiner Gruppe oder infolge einer gesellschaftsrechtlichen Transaktion abtreten und gewährleistet dabei in jedem Fall die Aufrechterhaltung der Dienstbedingungen.</p>',
                ],
            ],
            [
                'h' => '16. Anwendbares Recht und Streitbeilegung',
                'body' => [
                    '<p>Diese Bedingungen unterliegen dem spanischen Recht. Für die Beilegung von Streitigkeiten unterwerfen sich die Parteien den Gerichten am Sitz von :company, sofern die anwendbaren Verbrauchervorschriften keinen anderen Gerichtsstand vorsehen.</p>',
                    '<p>Handelt der Kunde als Verbraucher, steht ihm zudem die Plattform zur Online-Streitbeilegung der Europäischen Kommission zur Verfügung, erreichbar unter <a href="https://ec.europa.eu/consumers/odr" target="_blank" rel="noopener">ec.europa.eu/consumers/odr</a>.</p>',
                ],
            ],
            [
                'h' => '17. Kontakt',
                'body' => [
                    '<p>Bei Fragen zu diesen Bedingungen oder zum Dienst können Sie uns unter :email schreiben. Wir helfen Ihnen gerne weiter.</p>',
                ],
            ],
        ],
    ],

];
