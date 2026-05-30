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

];
