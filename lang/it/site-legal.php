<?php

/**
 * Contenuto legale di roomlyz.com (IT). I token (:company, :legal_id, :address,
 * :email, :domain, :year...) vengono sostituiti dal PageController con i dati
 * fiscali dell'emittente da /ajustes; se mancano si mostra [pendiente].
 */

return [

    'notice' => [
        'title' => 'Note legali',
        'updated' => 'Ultimo aggiornamento: maggio 2026',
        'sections' => [
            [
                'h' => '1. Dati identificativi',
                'body' => [
                    '<p>In ottemperanza all\'obbligo di informazione, si forniscono i seguenti dati del titolare di questo sito web:</p>',
                    '<ul>'
                        .'<li><strong>Titolare:</strong> :company</li>'
                        .'<li><strong>Codice fiscale/P. IVA:</strong> :legal_id</li>'
                        .'<li><strong>Sede:</strong> :address</li>'
                        .'<li><strong>Email:</strong> :email</li>'
                        .'<li><strong>Sito web:</strong> :domain</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Oggetto',
                'body' => [
                    '<p>Le presenti note legali disciplinano l\'uso del sito web :domain (di seguito, il "sito web"), di proprietà di :company. La navigazione sul sito web attribuisce la qualità di utente e implica la piena accettazione di tutte le clausole delle presenti note legali.</p>',
                    '<p>Attraverso il sito web, :company fornisce informazioni sui propri servizi di creazione e hosting di siti professionali per strutture ricettive.</p>',
                ],
            ],
            [
                'h' => '3. Condizioni d\'uso',
                'body' => [
                    '<p>L\'utente si impegna a utilizzare il sito web, i suoi contenuti e servizi in conformità alla legge, alle presenti note legali, al buon costume e all\'ordine pubblico. Si impegna inoltre a non utilizzare il sito web per finalità illecite o lesive dei diritti e degli interessi di terzi, né a compiere azioni che possano danneggiare, rendere inutilizzabile o sovraccaricare il sito web o impedirne il normale utilizzo.</p>',
                ],
            ],
            [
                'h' => '4. Proprietà intellettuale e industriale',
                'body' => [
                    '<p>Tutti i contenuti del sito web (testi, fotografie, grafica, immagini, tecnologia, software, design grafico e codice sorgente) costituiscono un\'opera la cui proprietà appartiene a :company, senza che si possano intendere ceduti all\'utente i diritti di sfruttamento oltre quanto strettamente necessario al corretto uso del sito web.</p>',
                    '<p>Marchi, nomi commerciali e segni distintivi appartengono a :company o a terzi, e l\'accesso al sito web non attribuisce alcun diritto su di essi.</p>',
                ],
            ],
            [
                'h' => '5. Esclusione di responsabilità',
                'body' => [
                    '<p>:company non è responsabile dei danni di qualsiasi natura che possano derivare dalla disponibilità e continuità tecnica del funzionamento del sito web. In ogni caso, :company adotterà le misure necessarie per garantire la disponibilità e la continuità del proprio sito web.</p>',
                    '<p>:company non garantisce l\'assenza di virus o altri elementi sul sito web introdotti da terzi estranei che possano produrre alterazioni nei sistemi dell\'utente.</p>',
                ],
            ],
            [
                'h' => '6. Collegamenti',
                'body' => [
                    '<p>Qualora il sito web includa collegamenti ad altri siti di terzi, :company non esercita alcun controllo su tali siti e contenuti. In nessun caso :company si assumerà responsabilità per i contenuti di un collegamento appartenente a un sito web esterno.</p>',
                ],
            ],
            [
                'h' => '7. Legge applicabile e foro competente',
                'body' => [
                    '<p>Il rapporto tra :company e l\'utente è regolato dalla normativa spagnola vigente. Per la risoluzione di qualsiasi controversia, le parti si sottomettono ai tribunali del domicilio del titolare, salvo che la normativa applicabile in materia di consumo disponga diversamente.</p>',
                ],
            ],
        ],
    ],

    'privacy' => [
        'title' => 'Informativa sulla privacy',
        'updated' => 'Ultimo aggiornamento: maggio 2026',
        'sections' => [
            [
                'h' => '1. Titolare del trattamento',
                'body' => [
                    '<p>Il titolare del trattamento dei dati personali raccolti tramite :domain è:</p>',
                    '<ul>'
                        .'<li><strong>Titolare:</strong> :company</li>'
                        .'<li><strong>Codice fiscale/P. IVA:</strong> :legal_id</li>'
                        .'<li><strong>Sede:</strong> :address</li>'
                        .'<li><strong>Email:</strong> :email</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Dati che trattiamo',
                'body' => [
                    '<p>Trattiamo i dati che ci fornisci volontariamente, principalmente tramite il modulo di contatto: nome, nome della struttura, indirizzo email e contenuto del messaggio. Se decidi di contrattare un servizio, tratteremo inoltre i dati di fatturazione necessari per emettere la relativa fattura.</p>',
                    '<p>Possiamo inoltre trattare dati tecnici di navigazione in forma aggregata e anonima a fini statistici, senza identificarti personalmente.</p>',
                ],
            ],
            [
                'h' => '3. Finalità e base giuridica',
                'body' => [
                    '<ul>'
                        .'<li><strong>Gestire la tua richiesta di contatto o di demo</strong> e rispondere alle tue domande. Base giuridica: il tuo consenso e l\'applicazione di misure precontrattuali su tua richiesta.</li>'
                        .'<li><strong>Gestire il rapporto contrattuale</strong> e fornire il servizio se contratti un piano. Base giuridica: esecuzione del contratto.</li>'
                        .'<li><strong>Adempiere agli obblighi di legge</strong>, in particolare fiscali e contabili. Base giuridica: obbligo legale.</li>'
                        .'<li><strong>Elaborare statistiche anonime</strong> sull\'uso del sito. Base giuridica: legittimo interesse a migliorare i nostri servizi.</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '4. Periodo di conservazione',
                'body' => [
                    '<p>Conserveremo i tuoi dati per la durata del rapporto e, una volta concluso, per i periodi previsti dalla legge per far fronte a eventuali responsabilità (ad esempio quelli stabiliti dalla normativa fiscale e commerciale). I dati di contatto delle richieste che non si traducono in un contratto saranno conservati solo per il tempo necessario a gestire la tua richiesta.</p>',
                ],
            ],
            [
                'h' => '5. Destinatari e responsabili del trattamento',
                'body' => [
                    '<p>Non comunichiamo i tuoi dati a terzi, salvo obbligo di legge. Per fornire il servizio ci avvaliamo di fornitori che agiscono come responsabili del trattamento e che offrono garanzie adeguate:</p>',
                    '<ul>'
                        .'<li><strong>Fornitore di hosting:</strong> server situati nell\'Unione Europea.</li>'
                        .'<li><strong>Gateway di pagamento:</strong> Stripe, per elaborare in sicurezza i pagamenti degli abbonamenti.</li>'
                        .'<li><strong>Invio di email:</strong> Brevo (Sendinblue), per le email transazionali.</li>'
                        .'<li><strong>Servizi di traduzione automatica:</strong> utilizzati esclusivamente per tradurre i contenuti dei siti, senza includere dati personali identificativi.</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '6. Trasferimenti internazionali',
                'body' => [
                    '<p>In generale, i dati sono trattati all\'interno dello Spazio Economico Europeo. Qualora uno dei nostri fornitori tratti dati al di fuori del SEE, ciò è garantito mediante i meccanismi previsti dal Regolamento Generale sulla Protezione dei Dati (clausole contrattuali tipo o decisioni di adeguatezza della Commissione Europea).</p>',
                ],
            ],
            [
                'h' => '7. I tuoi diritti',
                'body' => [
                    '<p>Puoi esercitare in qualsiasi momento i seguenti diritti scrivendo a :email, indicando il diritto che desideri esercitare:</p>',
                    '<ul>'
                        .'<li>Accesso ai tuoi dati personali.</li>'
                        .'<li>Rettifica dei dati inesatti.</li>'
                        .'<li>Cancellazione dei dati quando non più necessari.</li>'
                        .'<li>Opposizione al trattamento.</li>'
                        .'<li>Limitazione del trattamento in determinate circostanze.</li>'
                        .'<li>Portabilità dei dati verso un altro titolare.</li>'
                        .'<li>Revoca del consenso prestato, senza pregiudicare la liceità del trattamento precedente.</li>'
                        .'</ul>',
                    '<p>Se ritieni che il trattamento non sia conforme alla normativa, hai il diritto di presentare un reclamo all\'autorità di controllo, in Spagna l\'Agenzia spagnola per la protezione dei dati (<a href="https://www.aepd.es" target="_blank" rel="noopener">www.aepd.es</a>).</p>',
                ],
            ],
            [
                'h' => '8. Sicurezza',
                'body' => [
                    '<p>Applichiamo misure tecniche e organizzative adeguate per garantire un livello di sicurezza appropriato al rischio, tra cui la cifratura delle comunicazioni (HTTPS), il controllo degli accessi e i backup.</p>',
                ],
            ],
            [
                'h' => '9. Modifiche alla presente informativa',
                'body' => [
                    '<p>Possiamo aggiornare la presente informativa sulla privacy per adeguarla a novità legislative o a cambiamenti nei nostri servizi. Ti consigliamo di consultarla periodicamente.</p>',
                ],
            ],
        ],
    ],

    'cookies' => [
        'title' => 'Informativa sui cookie',
        'updated' => 'Ultimo aggiornamento: maggio 2026',
        'sections' => [
            [
                'h' => '1. Cosa sono i cookie',
                'body' => [
                    '<p>Un cookie è un piccolo file di testo che un sito web salva sul tuo dispositivo quando lo visiti. Serve a far funzionare correttamente il sito e, in alcuni casi, a ricordare le tue preferenze o a raccogliere informazioni statistiche.</p>',
                ],
            ],
            [
                'h' => '2. Cookie che utilizziamo',
                'body' => [
                    '<p>Su :domain cerchiamo di usare il minor numero possibile di cookie. In particolare:</p>',
                    '<ul>'
                        .'<li><strong>Cookie tecnici o necessari:</strong> indispensabili per il funzionamento del sito e la sicurezza della navigazione (ad esempio la gestione della sessione e la protezione dagli attacchi di tipo CSRF). Non richiedono consenso.</li>'
                        .'<li><strong>Cookie di preferenza della lingua:</strong> ricorda la lingua scelta per mostrarti il sito in essa nelle visite successive.</li>'
                        .'<li><strong>Analisi propria e anonima:</strong> misuriamo le visite in forma aggregata, senza identificarti né condividere dati con terzi e senza creare profili pubblicitari.</li>'
                        .'</ul>',
                    '<p>Non utilizziamo cookie pubblicitari né cookie di tracciamento di terzi invasivi.</p>',
                ],
            ],
            [
                'h' => '3. Come gestire i cookie',
                'body' => [
                    '<p>Puoi consentire, bloccare o eliminare i cookie installati sul tuo dispositivo configurando le opzioni del browser che utilizzi. Di seguito i link di aiuto dei browser più comuni:</p>',
                    '<ul>'
                        .'<li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">Google Chrome</a></li>'
                        .'<li><a href="https://support.mozilla.org/kb/clear-cookies-and-site-data-firefox" target="_blank" rel="noopener">Mozilla Firefox</a></li>'
                        .'<li><a href="https://support.apple.com/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a></li>'
                        .'<li><a href="https://support.microsoft.com/microsoft-edge" target="_blank" rel="noopener">Microsoft Edge</a></li>'
                        .'</ul>',
                    '<p>Tieni presente che se disabiliti i cookie tecnici, alcune funzioni del sito potrebbero non funzionare correttamente.</p>',
                ],
            ],
            [
                'h' => '4. Modifiche alla politica sui cookie',
                'body' => [
                    '<p>Possiamo modificare la presente politica sui cookie in base a nuove esigenze legali o cambiamenti tecnici. Ti consigliamo di consultarla ogni volta che accedi al sito.</p>',
                ],
            ],
        ],
    ],

    // ──────────────── TERMINI E CONDIZIONI DEL SERVIZIO ─────────────────
    'terms' => [
        'title' => 'Termini e condizioni del servizio',
        'updated' => 'Ultimo aggiornamento: giugno 2026',
        'sections' => [
            [
                'h' => '1. Identificazione e accettazione',
                'body' => [
                    '<p>I presenti termini e condizioni (di seguito, i "Termini") disciplinano la sottoscrizione e l\'uso dei servizi che :company ("Roomlyz") fornisce tramite il sito web :domain. Ti consigliamo di leggerli con attenzione prima di sottoscrivere.</p>',
                    '<p>La sottoscrizione di uno qualsiasi dei nostri piani, così come l\'uso del pannello cliente, comportano l\'accettazione piena e senza riserve dei presenti Termini. Se non sei d\'accordo con qualcuno di essi, ti preghiamo di non sottoscrivere il servizio.</p>',
                    '<ul>'
                        .'<li><strong>Fornitore:</strong> :company</li>'
                        .'<li><strong>Partita IVA / Codice fiscale:</strong> :legal_id</li>'
                        .'<li><strong>Sede:</strong> :address</li>'
                        .'<li><strong>Email:</strong> :email</li>'
                        .'<li><strong>Sito web:</strong> :domain</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Descrizione del servizio',
                'body' => [
                    '<p>Roomlyz è un servizio software-as-a-service (SaaS) che crea, pubblica e mantiene siti web professionali per strutture ricettive —hotel, ville, appartamenti, agriturismi e simili. Il cliente gestisce i contenuti del proprio sito da un pannello semplice, senza necessità di conoscenze tecniche.</p>',
                    '<p>Il servizio è offerto in diversi piani, le cui prestazioni specifiche sono descritte su :domain al momento della sottoscrizione. In linea generale:</p>',
                    '<ul>'
                        .'<li><strong>Piano Basic:</strong> sito web professionale di una sola pagina, hosting incluso.</li>'
                        .'<li><strong>Piano Premium:</strong> sito multipagina, multilingua, con galleria ampliata, camere dettagliate, statistiche e altre funzionalità avanzate.</li>'
                        .'<li><strong>Demo o prova gratuita:</strong> accesso temporaneo al servizio affinché il cliente possa valutarlo prima di sottoscrivere.</li>'
                        .'</ul>',
                    '<p>Il servizio è fornito in modalità di abbonamento. Il cliente non acquista il software né i modelli, bensì il diritto di utilizzarli finché l\'abbonamento rimane attivo.</p>',
                ],
            ],
            [
                'h' => '3. Processo di sottoscrizione',
                'body' => [
                    '<p>La sottoscrizione avviene tramite :domain o il pannello cliente. Il cliente seleziona il piano e il ciclo di fatturazione (mensile o annuale) e completa il pagamento tramite il gateway di pagamento sicuro.</p>',
                    '<p>Una volta confermata la sottoscrizione, viene abilitato un account nel pannello cliente e il cliente riceve le proprie credenziali di accesso. Il cliente è responsabile della custodia di tali credenziali e di ogni attività svolta con esse, ed è tenuto a comunicarci immediatamente qualsiasi uso non autorizzato.</p>',
                ],
            ],
            [
                'h' => '4. Periodo di prova gratuito',
                'body' => [
                    '<p>Roomlyz può offrire un periodo di prova gratuito, senza necessità di carta e senza vincoli di permanenza. Durante tale periodo il cliente dispone del sito pubblicato a titolo dimostrativo.</p>',
                    '<p>Terminato il periodo di prova senza la sottoscrizione di un piano, il sito verrà sospeso. Il periodo di prova non genera alcun addebito automatico.</p>',
                ],
            ],
            [
                'h' => '5. Prezzi, imposte e fatturazione',
                'body' => [
                    '<p>I prezzi applicabili sono quelli pubblicati su :domain al momento della sottoscrizione. Salvo diversa indicazione, i prezzi sono mostrati IVA esclusa; le imposte applicabili vengono calcolate e aggiunte in base al paese del cliente.</p>',
                    '<p>Il cliente può scegliere la fatturazione mensile o annuale. Nella modalità annuale, l\'importo corrispondente ai dodici mesi viene pagato in anticipo. Le fatture vengono emesse in formato elettronico e sono disponibili nel pannello cliente.</p>',
                    '<p>Roomlyz potrà modificare i prezzi dei propri piani. Qualsiasi modifica sarà comunicata con un preavviso ragionevole e si applicherà a partire dal rinnovo successivo, mai entro un periodo già fatturato.</p>',
                ],
            ],
            [
                'h' => '6. Pagamento e rinnovo automatico',
                'body' => [
                    '<p>Il pagamento viene elaborato tramite Stripe, il nostro gateway di pagamento, con la carta o il metodo di pagamento fornito dal cliente. L\'abbonamento si rinnova automaticamente al termine di ogni periodo (mensile o annuale) finché il cliente non lo cancella.</p>',
                    '<p>Se un addebito non va a buon fine, verranno effettuati nuovi tentativi. In mancanza di regolarizzazione del pagamento, Roomlyz potrà sospendere il servizio fino al saldo del debito.</p>',
                ],
            ],
            [
                'h' => '7. Registrazione e gestione del nome a dominio',
                'body' => [
                    '<p>Al momento della sottoscrizione del piano, Roomlyz gestirà e includerà la registrazione del nome a dominio selezionato per conto del cliente. Il cliente concede il proprio consenso espresso affinché Roomlyz agisca come suo rappresentante tecnico per tale registrazione. Il dominio è e sarà sempre di proprietà del cliente.</p>',
                    '<p>Il cliente è l\'unico responsabile della scelta del nome a dominio e garantisce che tale nome non viola diritti di marchio, denominazione commerciale o qualsiasi altro diritto di terzi. Roomlyz agisce esclusivamente come intermediario tecnico per la registrazione e non si assume alcuna responsabilità per la scelta del nome effettuata dal cliente.</p>',
                    '<p>Finché l\'abbonamento rimane attivo, Roomlyz si occuperà della gestione e del rinnovo del dominio. In caso di cessazione del servizio, il cliente potrà richiedere il trasferimento del dominio al proprio account o registrar, e Roomlyz agevolerà tale trasferimento, fatti salvi i costi di registrazione applicabili.</p>',
                    '<p>Quando, durante il periodo di prova o in via transitoria, il sito venga pubblicato su un sottodominio di :domain (ad esempio, nome.:domain), tale sottodominio è di titolarità di Roomlyz ed è concesso unicamente in via temporanea, senza che il cliente acquisisca alcun diritto su di esso.</p>',
                ],
            ],
            [
                'h' => '8. Durata, cancellazione e sospensione',
                'body' => [
                    '<p>L\'abbonamento ha durata indeterminata e resta in vigore finché il cliente non lo cancella. Il cliente può cancellare in qualsiasi momento dal proprio pannello; la cancellazione ha effetto al termine del periodo già pagato, mantenendo il servizio fino a tale data.</p>',
                    '<p>Salvo il diritto legale di recesso eventualmente applicabile, non vengono rimborsati gli importi relativi a un periodo già iniziato. Una volta terminato l\'abbonamento, il sito verrà sospeso e i contenuti saranno conservati per un periodo di 90 giorni nel caso in cui il cliente desideri riattivarlo.</p>',
                    '<p>Roomlyz potrà sospendere o risolvere il servizio in caso di mancato pagamento o di grave inadempimento dei presenti Termini da parte del cliente.</p>',
                ],
            ],
            [
                'h' => '9. Obblighi del cliente e contenuti',
                'body' => [
                    '<p>Il cliente si impegna a fornire informazioni veritiere e lecite e a non pubblicare tramite il servizio contenuti illeciti, offensivi, ingannevoli o che violino diritti di terzi. Il cliente garantisce di disporre dei diritti necessari sui testi, sulle immagini e sugli altri materiali che inserisce nel proprio sito.</p>',
                    '<p>Il cliente è l\'unico responsabile dei contenuti del proprio sito web. Roomlyz agisce come mero fornitore tecnico e non esamina i contenuti in via preventiva, pur potendo rimuovere quelli manifestamente illeciti o la cui rimozione sia richiesta da un\'autorità competente.</p>',
                ],
            ],
            [
                'h' => '10. Proprietà intellettuale',
                'body' => [
                    '<p>Il cliente conserva la titolarità dei contenuti che fornisce. Con la sottoscrizione, il cliente concede a Roomlyz una licenza non esclusiva per ospitare, riprodurre e comunicare al pubblico tali contenuti al solo scopo di fornire il servizio.</p>',
                    '<p>La piattaforma, i modelli, i design, il codice sorgente e il marchio Roomlyz sono di titolarità di :company e sono protetti dalla normativa sulla proprietà intellettuale e industriale. La sottoscrizione non comporta la cessione di alcun diritto su di essi oltre al diritto d\'uso descritto nei presenti Termini.</p>',
                ],
            ],
            [
                'h' => '11. Protezione dei dati',
                'body' => [
                    '<p>Il trattamento dei dati personali del cliente è disciplinato dalla nostra Informativa sulla privacy. Per quanto riguarda i dati personali dei visitatori o degli ospiti trattati tramite il sito del cliente, Roomlyz agisce come responsabile del trattamento per conto del cliente, che è il titolare, trattando tali dati unicamente secondo le sue istruzioni e quanto previsto dai presenti Termini.</p>',
                    '<p>Entrambe le parti si impegnano a rispettare il Regolamento generale sulla protezione dei dati (GDPR) e le altre normative applicabili.</p>',
                ],
            ],
            [
                'h' => '12. Disponibilità del servizio e assistenza',
                'body' => [
                    '<p>Roomlyz adotta i mezzi ragionevoli per mantenere il servizio disponibile in modo continuo, pur non garantendo una disponibilità ininterrotta. Possono verificarsi interruzioni temporanee per attività di manutenzione, aggiornamenti o cause non dipendenti dalla nostra volontà.</p>',
                    '<p>L\'assistenza è fornita via email. I piani Premium dispongono di assistenza prioritaria, con tempi di risposta preferenziali.</p>',
                ],
            ],
            [
                'h' => '13. Garanzie e limitazione di responsabilità',
                'body' => [
                    '<p>Il servizio è fornito "così com\'è", in base alle prestazioni descritte in ciascun piano. Nei limiti consentiti dalla legge, Roomlyz non sarà responsabile per danni indiretti, lucro cessante, perdita di prenotazioni o di ricavi derivanti dall\'uso o dall\'impossibilità di uso del servizio.</p>',
                    '<p>La responsabilità complessiva di Roomlyz nei confronti del cliente, a qualsiasi titolo, sarà limitata all\'importo effettivamente pagato dal cliente nei dodici mesi precedenti l\'evento che dà origine alla richiesta. Nulla nei presenti Termini esclude o limita la responsabilità che non possa essere esclusa o limitata per legge, né i diritti spettanti al cliente in qualità di consumatore.</p>',
                ],
            ],
            [
                'h' => '14. Modifica dei termini',
                'body' => [
                    '<p>Roomlyz potrà modificare i presenti Termini per adeguarli a cambiamenti legislativi, tecnici o dei propri servizi. Le modifiche sostanziali saranno comunicate al cliente con un preavviso ragionevole. L\'uso continuato del servizio dopo l\'entrata in vigore delle modifiche ne comporta l\'accettazione.</p>',
                ],
            ],
            [
                'h' => '15. Cessione',
                'body' => [
                    '<p>Il cliente non potrà cedere la propria posizione contrattuale né i diritti derivanti dai presenti Termini senza il previo consenso scritto di Roomlyz. Roomlyz potrà cedere il contratto a una società del proprio gruppo o in conseguenza di un\'operazione societaria, garantendo in ogni caso il mantenimento delle condizioni del servizio.</p>',
                ],
            ],
            [
                'h' => '16. Legge applicabile e risoluzione delle controversie',
                'body' => [
                    '<p>I presenti Termini sono disciplinati dalla legge spagnola. Per la risoluzione di qualsiasi controversia, le parti si sottomettono ai tribunali della sede di :company, salvo che la normativa di consumo applicabile stabilisca un foro diverso.</p>',
                    '<p>Se il cliente agisce in qualità di consumatore, dispone inoltre della piattaforma di risoluzione delle controversie online della Commissione Europea, accessibile su <a href="https://ec.europa.eu/consumers/odr" target="_blank" rel="noopener">ec.europa.eu/consumers/odr</a>.</p>',
                ],
            ],
            [
                'h' => '17. Contatto',
                'body' => [
                    '<p>Per qualsiasi domanda relativa ai presenti Termini o al servizio, puoi scriverci a :email. Saremo lieti di aiutarti.</p>',
                ],
            ],
        ],
    ],

];
