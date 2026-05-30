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

];
