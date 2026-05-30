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

];
