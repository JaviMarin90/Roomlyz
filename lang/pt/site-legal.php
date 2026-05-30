<?php

/**
 * Conteúdo legal de roomlyz.com (PT). Os tokens (:company, :legal_id, :address,
 * :email, :domain, :year...) são substituídos pelo PageController com os dados
 * fiscais do emitente de /ajustes; se faltarem, mostra-se [pendiente].
 */

return [

    'notice' => [
        'title' => 'Aviso legal',
        'updated' => 'Última atualização: maio de 2026',
        'sections' => [
            [
                'h' => '1. Dados identificativos',
                'body' => [
                    '<p>Em cumprimento do dever de informação, são facultados os seguintes dados do titular deste site:</p>',
                    '<ul>'
                        .'<li><strong>Titular:</strong> :company</li>'
                        .'<li><strong>NIF/NIPC:</strong> :legal_id</li>'
                        .'<li><strong>Morada:</strong> :address</li>'
                        .'<li><strong>Email:</strong> :email</li>'
                        .'<li><strong>Site:</strong> :domain</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Objeto',
                'body' => [
                    '<p>O presente aviso legal regula a utilização do site :domain (doravante, o "site"), propriedade de :company. A navegação no site atribui a condição de utilizador e implica a aceitação plena de todas as cláusulas deste aviso legal.</p>',
                    '<p>Através do site, a :company presta informações sobre os seus serviços de criação e alojamento de sites profissionais para empreendimentos turísticos.</p>',
                ],
            ],
            [
                'h' => '3. Condições de utilização',
                'body' => [
                    '<p>O utilizador compromete-se a utilizar o site, os seus conteúdos e serviços em conformidade com a lei, o presente aviso legal, os bons costumes e a ordem pública. Compromete-se igualmente a não utilizar o site para fins ilícitos ou lesivos dos direitos e interesses de terceiros, nem a realizar qualquer ação que possa danificar, inutilizar ou sobrecarregar o site, ou impedir a sua utilização normal.</p>',
                ],
            ],
            [
                'h' => '4. Propriedade intelectual e industrial',
                'body' => [
                    '<p>Todos os conteúdos do site (textos, fotografias, gráficos, imagens, tecnologia, software, design gráfico e código-fonte) constituem uma obra cuja propriedade pertence à :company, sem que se possam considerar cedidos ao utilizador quaisquer direitos de exploração para além do estritamente necessário à correta utilização do site.</p>',
                    '<p>As marcas, nomes comerciais e sinais distintivos pertencem à :company ou a terceiros, e o acesso ao site não atribui qualquer direito sobre os mesmos.</p>',
                ],
            ],
            [
                'h' => '5. Exclusão de responsabilidade',
                'body' => [
                    '<p>A :company não se responsabiliza pelos danos de qualquer natureza que possam resultar da disponibilidade e continuidade técnica do funcionamento do site. Em todo o caso, a :company adotará as medidas necessárias para garantir a disponibilidade e a continuidade do seu site.</p>',
                    '<p>A :company não garante a ausência de vírus ou de outros elementos no site introduzidos por terceiros alheios que possam produzir alterações nos sistemas do utilizador.</p>',
                ],
            ],
            [
                'h' => '6. Ligações',
                'body' => [
                    '<p>Caso o site inclua ligações para outros sites de terceiros, a :company não exerce qualquer controlo sobre esses sites e conteúdos. Em nenhum caso a :company assumirá responsabilidade pelos conteúdos de uma ligação pertencente a um site externo.</p>',
                ],
            ],
            [
                'h' => '7. Legislação aplicável e foro competente',
                'body' => [
                    '<p>A relação entre a :company e o utilizador rege-se pela legislação espanhola em vigor. Para a resolução de qualquer litígio, as partes submetem-se aos tribunais do domicílio do titular, salvo se a regulamentação aplicável em matéria de consumo dispuser de outra forma.</p>',
                ],
            ],
        ],
    ],

    'privacy' => [
        'title' => 'Política de privacidade',
        'updated' => 'Última atualização: maio de 2026',
        'sections' => [
            [
                'h' => '1. Responsável pelo tratamento',
                'body' => [
                    '<p>O responsável pelo tratamento dos dados pessoais recolhidos através de :domain é:</p>',
                    '<ul>'
                        .'<li><strong>Responsável:</strong> :company</li>'
                        .'<li><strong>NIF/NIPC:</strong> :legal_id</li>'
                        .'<li><strong>Morada:</strong> :address</li>'
                        .'<li><strong>Email:</strong> :email</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Dados que tratamos',
                'body' => [
                    '<p>Tratamos os dados que nos facultas voluntariamente, principalmente através do formulário de contacto: nome, nome do alojamento, endereço de email e o conteúdo da mensagem. Se vieres a contratar um serviço, trataremos ainda os dados de faturação necessários para emitir a respetiva fatura.</p>',
                    '<p>Podemos também tratar dados técnicos de navegação de forma agregada e anónima para fins estatísticos, sem te identificar pessoalmente.</p>',
                ],
            ],
            [
                'h' => '3. Finalidades e base jurídica',
                'body' => [
                    '<ul>'
                        .'<li><strong>Atender o teu pedido de contacto ou de demo</strong> e responder às tuas questões. Base jurídica: o teu consentimento e a aplicação de medidas pré-contratuais a teu pedido.</li>'
                        .'<li><strong>Gerir a relação contratual</strong> e prestar o serviço caso contrates um plano. Base jurídica: execução do contrato.</li>'
                        .'<li><strong>Cumprir obrigações legais</strong>, em especial fiscais e contabilísticas. Base jurídica: obrigação legal.</li>'
                        .'<li><strong>Elaborar estatísticas anónimas</strong> sobre a utilização do site. Base jurídica: interesse legítimo em melhorar os nossos serviços.</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '4. Prazo de conservação',
                'body' => [
                    '<p>Conservaremos os teus dados enquanto durar a relação e, uma vez terminada, durante os prazos legalmente exigidos para fazer face a eventuais responsabilidades (por exemplo, os previstos na regulamentação fiscal e comercial). Os dados de contacto de pedidos que não deem origem a um contrato serão conservados apenas pelo tempo necessário para atender o teu pedido.</p>',
                ],
            ],
            [
                'h' => '5. Destinatários e subcontratantes',
                'body' => [
                    '<p>Não cedemos os teus dados a terceiros, salvo obrigação legal. Para prestar o serviço apoiamo-nos em fornecedores que atuam como subcontratantes e que oferecem garantias adequadas:</p>',
                    '<ul>'
                        .'<li><strong>Fornecedor de alojamento (hosting):</strong> servidores localizados na União Europeia.</li>'
                        .'<li><strong>Gateway de pagamento:</strong> Stripe, para processar de forma segura os pagamentos das subscrições.</li>'
                        .'<li><strong>Envio de email:</strong> Brevo (Sendinblue), para os emails transacionais.</li>'
                        .'<li><strong>Serviços de tradução automática:</strong> utilizados unicamente para traduzir os conteúdos dos sites, sem incluir dados pessoais identificativos.</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '6. Transferências internacionais',
                'body' => [
                    '<p>Em geral, os dados são tratados dentro do Espaço Económico Europeu. Quando algum dos nossos fornecedores trata dados fora do EEE, tal é garantido através dos mecanismos previstos no Regulamento Geral sobre a Proteção de Dados (cláusulas contratuais-tipo ou decisões de adequação da Comissão Europeia).</p>',
                ],
            ],
            [
                'h' => '7. Os teus direitos',
                'body' => [
                    '<p>Podes exercer a qualquer momento os seguintes direitos escrevendo para :email, indicando o direito que pretendes exercer:</p>',
                    '<ul>'
                        .'<li>Acesso aos teus dados pessoais.</li>'
                        .'<li>Retificação dos dados inexatos.</li>'
                        .'<li>Apagamento dos dados quando já não forem necessários.</li>'
                        .'<li>Oposição ao tratamento.</li>'
                        .'<li>Limitação do tratamento em determinadas circunstâncias.</li>'
                        .'<li>Portabilidade dos dados para outro responsável.</li>'
                        .'<li>Retirada do consentimento prestado, sem afetar a licitude do tratamento anterior.</li>'
                        .'</ul>',
                    '<p>Se considerares que o tratamento não está em conformidade com a regulamentação, tens o direito de apresentar reclamação à autoridade de controlo, em Espanha a Agência Espanhola de Proteção de Dados (<a href="https://www.aepd.es" target="_blank" rel="noopener">www.aepd.es</a>).</p>',
                ],
            ],
            [
                'h' => '8. Segurança',
                'body' => [
                    '<p>Aplicamos medidas técnicas e organizativas adequadas para garantir um nível de segurança apropriado ao risco, incluindo a cifragem das comunicações (HTTPS), o controlo de acessos e a realização de cópias de segurança.</p>',
                ],
            ],
            [
                'h' => '9. Alterações a esta política',
                'body' => [
                    '<p>Podemos atualizar esta política de privacidade para a adaptar a novidades legislativas ou a alterações nos nossos serviços. Recomendamos que a consultes periodicamente.</p>',
                ],
            ],
        ],
    ],

    'cookies' => [
        'title' => 'Política de cookies',
        'updated' => 'Última atualização: maio de 2026',
        'sections' => [
            [
                'h' => '1. O que são cookies',
                'body' => [
                    '<p>Um cookie é um pequeno ficheiro de texto que um site guarda no teu dispositivo quando o visitas. Serve para que o site funcione corretamente e, em alguns casos, para recordar as tuas preferências ou recolher informação estatística.</p>',
                ],
            ],
            [
                'h' => '2. Cookies que utilizamos',
                'body' => [
                    '<p>Em :domain procuramos usar o mínimo de cookies possível. Concretamente:</p>',
                    '<ul>'
                        .'<li><strong>Cookies técnicos ou necessários:</strong> imprescindíveis para o funcionamento do site e a segurança da navegação (por exemplo, a gestão da sessão e a proteção contra ataques do tipo CSRF). Não requerem consentimento.</li>'
                        .'<li><strong>Cookie de preferência de idioma:</strong> recorda o idioma que escolheste para te mostrar o site nele nas próximas visitas.</li>'
                        .'<li><strong>Análise própria e anónima:</strong> medimos as visitas de forma agregada, sem te identificar nem partilhar dados com terceiros e sem criar perfis publicitários.</li>'
                        .'</ul>',
                    '<p>Não utilizamos cookies publicitários nem cookies de rastreio de terceiros invasivos.</p>',
                ],
            ],
            [
                'h' => '3. Como gerir os cookies',
                'body' => [
                    '<p>Podes permitir, bloquear ou eliminar os cookies instalados no teu dispositivo configurando as opções do navegador que utilizas. Em seguida, os links de ajuda dos navegadores mais comuns:</p>',
                    '<ul>'
                        .'<li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">Google Chrome</a></li>'
                        .'<li><a href="https://support.mozilla.org/pt-PT/kb/eliminar-cookies-dados-sites-firefox" target="_blank" rel="noopener">Mozilla Firefox</a></li>'
                        .'<li><a href="https://support.apple.com/pt-pt/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a></li>'
                        .'<li><a href="https://support.microsoft.com/pt-pt/microsoft-edge" target="_blank" rel="noopener">Microsoft Edge</a></li>'
                        .'</ul>',
                    '<p>Tem em conta que, se desativares os cookies técnicos, é possível que algumas funções do site não funcionem corretamente.</p>',
                ],
            ],
            [
                'h' => '4. Alterações à política de cookies',
                'body' => [
                    '<p>Podemos alterar esta política de cookies em função de novas exigências legais ou alterações técnicas. Recomendamos que a consultes sempre que acederes ao site.</p>',
                ],
            ],
        ],
    ],

];
