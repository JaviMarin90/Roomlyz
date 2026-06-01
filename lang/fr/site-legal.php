<?php

/**
 * Contenu légal de roomlyz.com (FR). Les jetons (:company, :legal_id, :address,
 * :email, :domain, :year...) sont remplacés par le PageController avec les
 * données fiscales de l'éditeur depuis /ajustes ; à défaut, [pendiente] s'affiche.
 */

return [

    'notice' => [
        'title' => 'Mentions légales',
        'updated' => 'Dernière mise à jour : mai 2026',
        'sections' => [
            [
                'h' => '1. Données d\'identification',
                'body' => [
                    '<p>Conformément à l\'obligation d\'information, les données suivantes du titulaire de ce site web sont fournies :</p>',
                    '<ul>'
                        .'<li><strong>Titulaire :</strong> :company</li>'
                        .'<li><strong>Numéro fiscal :</strong> :legal_id</li>'
                        .'<li><strong>Siège :</strong> :address</li>'
                        .'<li><strong>E-mail :</strong> :email</li>'
                        .'<li><strong>Site web :</strong> :domain</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Objet',
                'body' => [
                    '<p>Les présentes mentions légales régissent l\'utilisation du site web :domain (ci-après, le « site web »), propriété de :company. La navigation sur le site web confère la qualité d\'utilisateur et implique l\'acceptation pleine et entière de toutes les clauses des présentes mentions légales.</p>',
                    '<p>À travers le site web, :company fournit des informations sur ses services de création et d\'hébergement de sites professionnels pour les hébergements touristiques.</p>',
                ],
            ],
            [
                'h' => '3. Conditions d\'utilisation',
                'body' => [
                    '<p>L\'utilisateur s\'engage à utiliser le site web, ses contenus et services conformément à la loi, aux présentes mentions légales, aux bonnes mœurs et à l\'ordre public. Il s\'engage également à ne pas utiliser le site web à des fins illicites ou portant atteinte aux droits et intérêts de tiers, ni à réaliser toute action susceptible d\'endommager, de rendre inutilisable ou de surcharger le site web, ou d\'empêcher son utilisation normale.</p>',
                ],
            ],
            [
                'h' => '4. Propriété intellectuelle et industrielle',
                'body' => [
                    '<p>L\'ensemble des contenus du site web (textes, photographies, graphiques, images, technologie, logiciels, conception graphique et code source) constitue une œuvre dont la propriété appartient à :company, sans qu\'aucun droit d\'exploitation ne puisse être considéré comme cédé à l\'utilisateur au-delà de ce qui est strictement nécessaire à la bonne utilisation du site web.</p>',
                    '<p>Les marques, noms commerciaux et signes distinctifs appartiennent à :company ou à des tiers, et l\'accès au site web ne confère aucun droit sur ceux-ci.</p>',
                ],
            ],
            [
                'h' => '5. Exclusion de responsabilité',
                'body' => [
                    '<p>:company n\'est pas responsable des dommages de quelque nature que ce soit pouvant résulter de la disponibilité et de la continuité technique du fonctionnement du site web. En tout état de cause, :company prendra les mesures nécessaires pour garantir la disponibilité et la continuité de son site web.</p>',
                    '<p>:company ne garantit pas l\'absence de virus ou d\'autres éléments sur le site web introduits par des tiers extérieurs susceptibles de provoquer des altérations dans les systèmes de l\'utilisateur.</p>',
                ],
            ],
            [
                'h' => '6. Liens',
                'body' => [
                    '<p>Lorsque le site web comprend des liens vers d\'autres sites de tiers, :company n\'exerce aucun contrôle sur ces sites et contenus. :company n\'assumera en aucun cas la responsabilité du contenu d\'un lien appartenant à un site web externe.</p>',
                ],
            ],
            [
                'h' => '7. Droit applicable et juridiction',
                'body' => [
                    '<p>La relation entre :company et l\'utilisateur est régie par la législation espagnole en vigueur. Pour la résolution de tout litige, les parties se soumettent aux tribunaux du domicile du titulaire, sauf disposition contraire de la réglementation applicable en matière de consommation.</p>',
                ],
            ],
        ],
    ],

    'privacy' => [
        'title' => 'Politique de confidentialité',
        'updated' => 'Dernière mise à jour : mai 2026',
        'sections' => [
            [
                'h' => '1. Responsable du traitement',
                'body' => [
                    '<p>Le responsable du traitement des données personnelles collectées via :domain est :</p>',
                    '<ul>'
                        .'<li><strong>Responsable :</strong> :company</li>'
                        .'<li><strong>Numéro fiscal :</strong> :legal_id</li>'
                        .'<li><strong>Adresse :</strong> :address</li>'
                        .'<li><strong>E-mail :</strong> :email</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Données que nous traitons',
                'body' => [
                    '<p>Nous traitons les données que vous fournissez volontairement, principalement via le formulaire de contact : nom, nom de l\'hébergement, adresse e-mail et contenu du message. Si vous contractez un service, nous traiterons également les données de facturation nécessaires à l\'émission de la facture correspondante.</p>',
                    '<p>Nous pouvons également traiter des données techniques de navigation de manière agrégée et anonyme à des fins statistiques, sans vous identifier personnellement.</p>',
                ],
            ],
            [
                'h' => '3. Finalités et base juridique',
                'body' => [
                    '<ul>'
                        .'<li><strong>Traiter votre demande de contact ou de démo</strong> et répondre à vos questions. Base juridique : votre consentement et l\'application de mesures précontractuelles à votre demande.</li>'
                        .'<li><strong>Gérer la relation contractuelle</strong> et fournir le service si vous souscrivez une offre. Base juridique : exécution du contrat.</li>'
                        .'<li><strong>Respecter les obligations légales</strong>, notamment fiscales et comptables. Base juridique : obligation légale.</li>'
                        .'<li><strong>Élaborer des statistiques anonymes</strong> sur l\'utilisation du site. Base juridique : intérêt légitime à améliorer nos services.</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '4. Durée de conservation',
                'body' => [
                    '<p>Nous conserverons vos données pendant toute la durée de notre relation et, une fois celle-ci terminée, pendant les délais légalement exigés pour faire face à d\'éventuelles responsabilités (par exemple ceux prévus par la réglementation fiscale et commerciale). Les données de contact des demandes n\'aboutissant pas à un contrat ne seront conservées que le temps nécessaire au traitement de votre demande.</p>',
                ],
            ],
            [
                'h' => '5. Destinataires et sous-traitants',
                'body' => [
                    '<p>Nous ne communiquons pas vos données à des tiers, sauf obligation légale. Pour fournir le service, nous nous appuyons sur des prestataires agissant comme sous-traitants et offrant des garanties adéquates :</p>',
                    '<ul>'
                        .'<li><strong>Hébergeur :</strong> serveurs situés dans l\'Union européenne.</li>'
                        .'<li><strong>Passerelle de paiement :</strong> Stripe, pour traiter en toute sécurité les paiements des abonnements.</li>'
                        .'<li><strong>Envoi d\'e-mails :</strong> Brevo (Sendinblue), pour les e-mails transactionnels.</li>'
                        .'<li><strong>Services de traduction automatique :</strong> utilisés uniquement pour traduire les contenus des sites, sans inclure de données personnelles identifiantes.</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '6. Transferts internationaux',
                'body' => [
                    '<p>En règle générale, les données sont traitées au sein de l\'Espace économique européen. Lorsqu\'un de nos prestataires traite des données hors de l\'EEE, celles-ci sont protégées par les mécanismes prévus par le Règlement général sur la protection des données (clauses contractuelles types ou décisions d\'adéquation de la Commission européenne).</p>',
                ],
            ],
            [
                'h' => '7. Vos droits',
                'body' => [
                    '<p>Vous pouvez exercer à tout moment les droits suivants en écrivant à :email, en indiquant le droit que vous souhaitez exercer :</p>',
                    '<ul>'
                        .'<li>Accès à vos données personnelles.</li>'
                        .'<li>Rectification des données inexactes.</li>'
                        .'<li>Effacement des données lorsqu\'elles ne sont plus nécessaires.</li>'
                        .'<li>Opposition au traitement.</li>'
                        .'<li>Limitation du traitement dans certaines circonstances.</li>'
                        .'<li>Portabilité de vos données vers un autre responsable.</li>'
                        .'<li>Retrait du consentement donné, sans affecter la licéité du traitement antérieur.</li>'
                        .'</ul>',
                    '<p>Si vous estimez que le traitement n\'est pas conforme à la réglementation, vous avez le droit d\'introduire une réclamation auprès de l\'autorité de contrôle, en Espagne l\'Agence espagnole de protection des données (<a href="https://www.aepd.es" target="_blank" rel="noopener">www.aepd.es</a>).</p>',
                ],
            ],
            [
                'h' => '8. Sécurité',
                'body' => [
                    '<p>Nous appliquons des mesures techniques et organisationnelles appropriées pour garantir un niveau de sécurité adapté au risque, notamment le chiffrement des communications (HTTPS), le contrôle des accès et les sauvegardes.</p>',
                ],
            ],
            [
                'h' => '9. Modifications de cette politique',
                'body' => [
                    '<p>Nous pouvons mettre à jour cette politique de confidentialité pour l\'adapter aux évolutions législatives ou aux changements de nos services. Nous vous recommandons de la consulter régulièrement.</p>',
                ],
            ],
        ],
    ],

    'cookies' => [
        'title' => 'Politique de cookies',
        'updated' => 'Dernière mise à jour : mai 2026',
        'sections' => [
            [
                'h' => '1. Que sont les cookies',
                'body' => [
                    '<p>Un cookie est un petit fichier texte qu\'un site web enregistre sur votre appareil lorsque vous le visitez. Il permet au site de fonctionner correctement et, dans certains cas, de mémoriser vos préférences ou de recueillir des informations statistiques.</p>',
                ],
            ],
            [
                'h' => '2. Cookies que nous utilisons',
                'body' => [
                    '<p>Sur :domain, nous essayons d\'utiliser le moins de cookies possible. Concrètement :</p>',
                    '<ul>'
                        .'<li><strong>Cookies techniques ou nécessaires :</strong> indispensables au fonctionnement du site et à la sécurité de la navigation (par exemple la gestion de la session et la protection contre les attaques de type CSRF). Ils ne requièrent pas de consentement.</li>'
                        .'<li><strong>Cookie de préférence de langue :</strong> mémorise la langue que vous avez choisie pour vous afficher le site dans celle-ci lors de vos prochaines visites.</li>'
                        .'<li><strong>Analyse propre et anonyme :</strong> nous mesurons les visites de manière agrégée, sans vous identifier ni partager de données avec des tiers et sans créer de profils publicitaires.</li>'
                        .'</ul>',
                    '<p>Nous n\'utilisons pas de cookies publicitaires ni de cookies de suivi de tiers intrusifs.</p>',
                ],
            ],
            [
                'h' => '3. Comment gérer les cookies',
                'body' => [
                    '<p>Vous pouvez autoriser, bloquer ou supprimer les cookies installés sur votre appareil en configurant les options du navigateur que vous utilisez. Voici les liens d\'aide des navigateurs les plus courants :</p>',
                    '<ul>'
                        .'<li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">Google Chrome</a></li>'
                        .'<li><a href="https://support.mozilla.org/kb/effacer-cookies-donnees-site-firefox" target="_blank" rel="noopener">Mozilla Firefox</a></li>'
                        .'<li><a href="https://support.apple.com/fr-fr/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a></li>'
                        .'<li><a href="https://support.microsoft.com/fr-fr/microsoft-edge" target="_blank" rel="noopener">Microsoft Edge</a></li>'
                        .'</ul>',
                    '<p>Veuillez noter que si vous désactivez les cookies techniques, certaines fonctionnalités du site peuvent ne pas fonctionner correctement.</p>',
                ],
            ],
            [
                'h' => '4. Modifications de la politique de cookies',
                'body' => [
                    '<p>Nous pouvons modifier cette politique de cookies en fonction de nouvelles exigences légales ou de changements techniques. Nous vous recommandons de la consulter à chaque accès au site.</p>',
                ],
            ],
        ],
    ],

    // ──────────────── CONDITIONS GÉNÉRALES DU SERVICE ───────────────────
    'terms' => [
        'title' => 'Conditions générales du service',
        'updated' => 'Dernière mise à jour : juin 2026',
        'sections' => [
            [
                'h' => '1. Identification et acceptation',
                'body' => [
                    '<p>Les présentes conditions générales (ci-après, les « Conditions ») régissent la souscription et l\'utilisation des services que :company (« Roomlyz ») fournit via le site web :domain. Nous vous recommandons de les lire attentivement avant de souscrire.</p>',
                    '<p>La souscription à l\'un de nos forfaits, ainsi que l\'utilisation de l\'espace client, impliquent l\'acceptation pleine et sans réserve des présentes Conditions. Si vous n\'êtes pas d\'accord avec l\'une d\'elles, nous vous prions de ne pas souscrire au service.</p>',
                    '<ul>'
                        .'<li><strong>Prestataire :</strong> :company</li>'
                        .'<li><strong>Numéro fiscal :</strong> :legal_id</li>'
                        .'<li><strong>Siège :</strong> :address</li>'
                        .'<li><strong>E-mail :</strong> :email</li>'
                        .'<li><strong>Site web :</strong> :domain</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Description du service',
                'body' => [
                    '<p>Roomlyz est un service de logiciel en tant que service (SaaS) qui crée, publie et maintient des sites web professionnels pour les hébergements touristiques —hôtels, villas, appartements, gîtes ruraux et similaires. Le client gère le contenu de son site depuis un espace simple, sans connaissances techniques requises.</p>',
                    '<p>Le service est proposé sous différents forfaits, dont les prestations concrètes sont décrites sur :domain au moment de la souscription. De manière générale :</p>',
                    '<ul>'
                        .'<li><strong>Forfait Basic :</strong> site web professionnel d\'une seule page, hébergement inclus.</li>'
                        .'<li><strong>Forfait Premium :</strong> site multipage, multilingue, avec galerie étendue, chambres détaillées, statistiques et autres fonctionnalités avancées.</li>'
                        .'<li><strong>Démo ou essai gratuit :</strong> accès temporaire au service afin que le client puisse l\'évaluer avant de souscrire.</li>'
                        .'</ul>',
                    '<p>Le service est fourni sous forme d\'abonnement. Le client n\'acquiert ni le logiciel ni les modèles, mais le droit de les utiliser tant que l\'abonnement reste actif.</p>',
                ],
            ],
            [
                'h' => '3. Processus de souscription',
                'body' => [
                    '<p>La souscription s\'effectue via :domain ou l\'espace client. Le client sélectionne le forfait et le cycle de facturation (mensuel ou annuel) et finalise le paiement via la passerelle de paiement sécurisée.</p>',
                    '<p>Une fois la souscription confirmée, un compte est activé dans l\'espace client et le client reçoit ses identifiants d\'accès. Le client est responsable de la conservation de ces identifiants et de toute activité réalisée avec eux, et doit nous signaler immédiatement toute utilisation non autorisée.</p>',
                ],
            ],
            [
                'h' => '4. Période d\'essai gratuite',
                'body' => [
                    '<p>Roomlyz peut proposer une période d\'essai gratuite, sans carte requise et sans engagement. Pendant cette période, le client dispose du site publié à titre de démonstration.</p>',
                    '<p>À la fin de la période d\'essai sans souscription d\'un forfait, le site sera suspendu. La période d\'essai ne génère aucun prélèvement automatique.</p>',
                ],
            ],
            [
                'h' => '5. Prix, taxes et facturation',
                'body' => [
                    '<p>Les prix applicables sont ceux publiés sur :domain au moment de la souscription. Sauf indication contraire, les prix sont affichés hors TVA ; les taxes applicables sont calculées et ajoutées en fonction du pays du client.</p>',
                    '<p>Le client peut choisir une facturation mensuelle ou annuelle. Dans la formule annuelle, le montant correspondant aux douze mois est payé d\'avance. Les factures sont émises au format électronique et sont disponibles dans l\'espace client.</p>',
                    '<p>Roomlyz pourra modifier les prix de ses forfaits. Tout changement sera communiqué avec un préavis raisonnable et s\'appliquera à partir du renouvellement suivant, jamais au sein d\'une période déjà facturée.</p>',
                ],
            ],
            [
                'h' => '6. Paiement et renouvellement automatique',
                'body' => [
                    '<p>Le paiement est traité via Stripe, notre passerelle de paiement, avec la carte ou le moyen de paiement fourni par le client. L\'abonnement se renouvelle automatiquement à la fin de chaque période (mensuelle ou annuelle) jusqu\'à ce que le client l\'annule.</p>',
                    '<p>Si un prélèvement échoue, de nouvelles tentatives seront effectuées. À défaut de régularisation du paiement, Roomlyz pourra suspendre le service jusqu\'au règlement de la dette.</p>',
                ],
            ],
            [
                'h' => '7. Enregistrement et gestion du nom de domaine',
                'body' => [
                    '<p>Lors de la souscription du forfait, Roomlyz gérera et inclura l\'enregistrement du nom de domaine sélectionné au nom du client. Le client donne son consentement exprès pour que Roomlyz agisse en tant que son représentant technique pour cet enregistrement. Le domaine est et restera toujours la propriété du client.</p>',
                    '<p>Le client est seul responsable du choix du nom de domaine et garantit que ce nom ne porte atteinte à aucun droit de marque, nom commercial ou autre droit de tiers. Roomlyz agit exclusivement en tant qu\'intermédiaire technique pour l\'enregistrement et n\'assume aucune responsabilité quant au choix du nom effectué par le client.</p>',
                    '<p>Tant que l\'abonnement reste actif, Roomlyz se chargera de la gestion et du renouvellement du domaine. En cas de cessation du service, le client pourra demander le transfert du domaine vers son propre compte ou registraire, et Roomlyz facilitera ce transfert, sans préjudice des coûts d\'enregistrement applicables.</p>',
                    '<p>Lorsque, pendant la période d\'essai ou à titre transitoire, le site est publié sur un sous-domaine de :domain (par exemple, nom.:domain), ce sous-domaine appartient à Roomlyz et n\'est cédé qu\'à titre temporaire, sans que le client n\'acquière aucun droit sur celui-ci.</p>',
                ],
            ],
            [
                'h' => '8. Durée, résiliation et suspension',
                'body' => [
                    '<p>L\'abonnement est à durée indéterminée et reste en vigueur jusqu\'à ce que le client le résilie. Le client peut résilier à tout moment depuis son espace ; la résiliation prend effet à la fin de la période déjà payée, le service étant conservé jusqu\'à cette date.</p>',
                    '<p>Sauf droit légal de rétractation applicable, les montants correspondant à une période déjà entamée ne sont pas remboursés. Une fois l\'abonnement terminé, le site sera suspendu et le contenu sera conservé pendant une période de 90 jours au cas où le client souhaiterait le réactiver.</p>',
                    '<p>Roomlyz pourra suspendre ou résilier le service en cas de non-paiement ou de manquement grave aux présentes Conditions de la part du client.</p>',
                ],
            ],
            [
                'h' => '9. Obligations du client et contenus',
                'body' => [
                    '<p>Le client s\'engage à fournir des informations véridiques et licites et à ne pas publier via le service des contenus illicites, offensants, trompeurs ou portant atteinte aux droits de tiers. Le client garantit qu\'il détient les droits nécessaires sur les textes, images et autres éléments qu\'il intègre à son site.</p>',
                    '<p>Le client est seul responsable des contenus de son site web. Roomlyz agit en tant que simple prestataire technique et n\'examine pas les contenus au préalable, mais pourra retirer ceux qui s\'avèrent manifestement illicites ou dont le retrait est requis par une autorité compétente.</p>',
                ],
            ],
            [
                'h' => '10. Propriété intellectuelle',
                'body' => [
                    '<p>Le client conserve la propriété des contenus qu\'il fournit. Par la souscription, le client accorde à Roomlyz une licence non exclusive pour héberger, reproduire et communiquer au public ces contenus dans le seul but de fournir le service.</p>',
                    '<p>La plateforme, les modèles, les designs, le code source et la marque Roomlyz sont la propriété de :company et sont protégés par la réglementation relative à la propriété intellectuelle et industrielle. La souscription n\'implique la cession d\'aucun droit sur ceux-ci au-delà du droit d\'usage décrit dans les présentes Conditions.</p>',
                ],
            ],
            [
                'h' => '11. Protection des données',
                'body' => [
                    '<p>Le traitement des données personnelles du client est régi par notre Politique de confidentialité. En ce qui concerne les données personnelles des visiteurs ou des hôtes traitées via le site du client, Roomlyz agit en tant que sous-traitant pour le compte du client, qui est le responsable du traitement, en traitant ces données uniquement conformément à ses instructions et aux présentes Conditions.</p>',
                    '<p>Les deux parties s\'engagent à respecter le Règlement général sur la protection des données (RGPD) et les autres réglementations applicables.</p>',
                ],
            ],
            [
                'h' => '12. Disponibilité du service et assistance',
                'body' => [
                    '<p>Roomlyz met en œuvre les moyens raisonnables pour maintenir le service disponible en continu, sans toutefois garantir une disponibilité ininterrompue. Des interruptions temporaires peuvent survenir en raison d\'opérations de maintenance, de mises à jour ou de causes indépendantes de notre volonté.</p>',
                    '<p>L\'assistance est fournie par e-mail. Les forfaits Premium bénéficient d\'une assistance prioritaire, avec des délais de réponse préférentiels.</p>',
                ],
            ],
            [
                'h' => '13. Garanties et limitation de responsabilité',
                'body' => [
                    '<p>Le service est fourni « tel quel », selon les prestations décrites dans chaque forfait. Dans la mesure permise par la loi, Roomlyz ne sera pas responsable des dommages indirects, du manque à gagner, de la perte de réservations ou de revenus découlant de l\'utilisation ou de l\'impossibilité d\'utiliser le service.</p>',
                    '<p>La responsabilité totale de Roomlyz envers le client, à quelque titre que ce soit, sera limitée au montant effectivement payé par le client au cours des douze mois précédant le fait à l\'origine de la réclamation. Rien dans les présentes Conditions n\'exclut ni ne limite la responsabilité qui ne peut être exclue ou limitée par la loi, ni les droits dont bénéficie le client en tant que consommateur.</p>',
                ],
            ],
            [
                'h' => '14. Modification des conditions',
                'body' => [
                    '<p>Roomlyz pourra modifier les présentes Conditions afin de les adapter à des changements législatifs, techniques ou de ses services. Les modifications substantielles seront communiquées au client avec un préavis raisonnable. L\'utilisation continue du service après l\'entrée en vigueur des modifications en implique l\'acceptation.</p>',
                ],
            ],
            [
                'h' => '15. Cession',
                'body' => [
                    '<p>Le client ne pourra céder sa position contractuelle ni les droits découlant des présentes Conditions sans le consentement préalable et écrit de Roomlyz. Roomlyz pourra céder le contrat à une entité de son groupe ou à la suite d\'une opération sociétaire, en garantissant dans tous les cas le maintien des conditions du service.</p>',
                ],
            ],
            [
                'h' => '16. Droit applicable et règlement des litiges',
                'body' => [
                    '<p>Les présentes Conditions sont régies par le droit espagnol. Pour la résolution de tout litige, les parties se soumettent aux tribunaux du siège de :company, sauf si la réglementation de consommation applicable établit une juridiction différente.</p>',
                    '<p>Si le client agit en tant que consommateur, il dispose en outre de la plateforme de règlement en ligne des litiges de la Commission européenne, accessible sur <a href="https://ec.europa.eu/consumers/odr" target="_blank" rel="noopener">ec.europa.eu/consumers/odr</a>.</p>',
                ],
            ],
            [
                'h' => '17. Contact',
                'body' => [
                    '<p>Pour toute question relative aux présentes Conditions ou au service, vous pouvez nous écrire à :email. Nous serons ravis de vous aider.</p>',
                ],
            ],
        ],
    ],

];
