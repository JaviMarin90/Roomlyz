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

    // ──────────────── TERMOS E CONDIÇÕES DO SERVIÇO ─────────────────────
    'terms' => [
        'title' => 'Termos e condições do serviço',
        'updated' => 'Última atualização: junho de 2026',
        'sections' => [
            [
                'h' => '1. Identificação e aceitação',
                'body' => [
                    '<p>Os presentes termos e condições (doravante, os "Termos") regulam a contratação e a utilização dos serviços que a :company ("Roomlyz") presta através do sítio web :domain. Recomendamos que os leias com atenção antes de contratar.</p>',
                    '<p>A contratação de qualquer um dos nossos planos, bem como a utilização do painel de cliente, implicam a aceitação plena e sem reservas destes Termos. Se não concordares com algum deles, pedimos-te que não contrates o serviço.</p>',
                    '<ul>'
                        .'<li><strong>Prestador:</strong> :company</li>'
                        .'<li><strong>Número fiscal:</strong> :legal_id</li>'
                        .'<li><strong>Sede:</strong> :address</li>'
                        .'<li><strong>Correio eletrónico:</strong> :email</li>'
                        .'<li><strong>Sítio web:</strong> :domain</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Descrição do serviço',
                'body' => [
                    '<p>A Roomlyz é um serviço de software como serviço (SaaS) que cria, publica e mantém sítios web profissionais para alojamentos turísticos —hotéis, vilas, apartamentos, casas de campo e similares. O cliente gere os conteúdos do seu sítio a partir de um painel simples, sem necessidade de conhecimentos técnicos.</p>',
                    '<p>O serviço é oferecido em diferentes planos, cujas prestações concretas são descritas em :domain no momento da contratação. De um modo geral:</p>',
                    '<ul>'
                        .'<li><strong>Plano Basic:</strong> sítio web profissional de uma só página, alojamento incluído.</li>'
                        .'<li><strong>Plano Premium:</strong> sítio de várias páginas, multilíngue, com galeria ampliada, quartos detalhados, estatísticas e outras funcionalidades avançadas.</li>'
                        .'<li><strong>Demo ou período de teste gratuito:</strong> acesso temporário ao serviço para que o cliente o avalie antes de contratar.</li>'
                        .'</ul>',
                    '<p>O serviço é prestado em regime de subscrição. O cliente não adquire o software nem os modelos, mas sim o direito de os utilizar enquanto a subscrição permanecer ativa.</p>',
                ],
            ],
            [
                'h' => '3. Processo de contratação',
                'body' => [
                    '<p>A contratação é efetuada através de :domain ou do painel de cliente. O cliente seleciona o plano e o ciclo de faturação (mensal ou anual) e conclui o pagamento através da plataforma de pagamento segura.</p>',
                    '<p>Uma vez confirmada a contratação, é ativada uma conta no painel de cliente e o cliente recebe as suas credenciais de acesso. O cliente é responsável pela guarda dessas credenciais e por toda a atividade realizada com elas, devendo notificar-nos de imediato de qualquer utilização não autorizada.</p>',
                ],
            ],
            [
                'h' => '4. Período de teste gratuito',
                'body' => [
                    '<p>A Roomlyz pode oferecer um período de teste gratuito, sem necessidade de cartão e sem compromisso de permanência. Durante esse período, o cliente dispõe do sítio publicado a título de demonstração.</p>',
                    '<p>Terminado o período de teste sem que seja contratado um plano, o sítio passará a estar suspenso. O período de teste não gera qualquer cobrança automática.</p>',
                ],
            ],
            [
                'h' => '5. Preços, impostos e faturação',
                'body' => [
                    '<p>Os preços aplicáveis são os publicados em :domain no momento da contratação. Salvo indicação em contrário, os preços são apresentados sem IVA; os impostos aplicáveis são calculados e adicionados em função do país do cliente.</p>',
                    '<p>O cliente pode escolher faturação mensal ou anual. Na modalidade anual, o montante correspondente aos doze meses é pago antecipadamente. As faturas são emitidas em formato eletrónico e ficam disponíveis no painel de cliente.</p>',
                    '<p>A Roomlyz poderá alterar os preços dos seus planos. Qualquer alteração será comunicada com uma antecedência razoável e aplicar-se-á a partir da renovação seguinte, nunca dentro de um período já faturado.</p>',
                ],
            ],
            [
                'h' => '6. Pagamento e renovação automática',
                'body' => [
                    '<p>O pagamento é processado através da Stripe, a nossa plataforma de pagamento, com o cartão ou meio de pagamento que o cliente fornecer. A subscrição renova-se automaticamente no final de cada período (mensal ou anual) até que o cliente a cancele.</p>',
                    '<p>Se uma cobrança falhar, serão efetuadas novas tentativas. Não sendo regularizado o pagamento, a Roomlyz poderá suspender o serviço até que a dívida seja liquidada.</p>',
                ],
            ],
            [
                'h' => '7. Registo e gestão do nome de domínio',
                'body' => [
                    '<p>Ao contratar o plano, a Roomlyz gerirá e incluirá o registo do nome de domínio selecionado em nome do cliente. O cliente concede o seu consentimento expresso para que a Roomlyz atue como o seu representante técnico para esse registo. O domínio é e será sempre propriedade do cliente.</p>',
                    '<p>O cliente é o único responsável pela escolha do nome de domínio e garante que esse nome não infringe direitos de marca, nome comercial ou qualquer outro direito de terceiros. A Roomlyz atua exclusivamente como intermediário técnico para o registo e não assume qualquer responsabilidade pela escolha do nome efetuada pelo cliente.</p>',
                    '<p>Enquanto a subscrição permanecer ativa, a Roomlyz encarregar-se-á da gestão e renovação do domínio. Em caso de cessação do serviço, o cliente poderá solicitar a transferência do domínio para a sua própria conta ou registador, e a Roomlyz facilitará essa transferência, sem prejuízo dos custos de registo aplicáveis.</p>',
                    '<p>Quando, durante o período de teste ou de forma transitória, o sítio for publicado num subdomínio de :domain (por exemplo, nome.:domain), esse subdomínio é titularidade da Roomlyz e é cedido apenas de forma temporária, sem que o cliente adquira qualquer direito sobre ele.</p>',
                ],
            ],
            [
                'h' => '8. Duração, cancelamento e suspensão',
                'body' => [
                    '<p>A subscrição tem duração indeterminada e mantém-se em vigor até que o cliente a cancele. O cliente pode cancelar a qualquer momento a partir do seu painel; o cancelamento produz efeitos no final do período já pago, mantendo-se o serviço até essa data.</p>',
                    '<p>Salvo direito legal de livre resolução que seja aplicável, não são reembolsados os montantes correspondentes a um período já iniciado. Uma vez terminada a subscrição, o sítio passará a estar suspenso e os conteúdos serão conservados durante um prazo de 90 dias, caso o cliente pretenda reativá-lo.</p>',
                    '<p>A Roomlyz poderá suspender ou resolver o serviço em caso de falta de pagamento ou de incumprimento grave destes Termos por parte do cliente.</p>',
                ],
            ],
            [
                'h' => '9. Obrigações do cliente e conteúdos',
                'body' => [
                    '<p>O cliente compromete-se a fornecer informações verídicas e lícitas e a não publicar através do serviço conteúdos ilícitos, ofensivos, enganosos ou que violem direitos de terceiros. O cliente garante que detém os direitos necessários sobre os textos, imagens e demais materiais que incorpora no seu sítio.</p>',
                    '<p>O cliente é o único responsável pelos conteúdos do seu sítio web. A Roomlyz atua como mero prestador técnico e não revê os conteúdos previamente, podendo, contudo, retirar aqueles que sejam manifestamente ilícitos ou cuja remoção lhe seja exigida por uma autoridade competente.</p>',
                ],
            ],
            [
                'h' => '10. Propriedade intelectual',
                'body' => [
                    '<p>O cliente conserva a titularidade dos conteúdos que fornece. Mediante a contratação, o cliente concede à Roomlyz uma licença não exclusiva para alojar, reproduzir e comunicar publicamente esses conteúdos com a única finalidade de prestar o serviço.</p>',
                    '<p>A plataforma, os modelos, os designs, o código-fonte e a marca Roomlyz são titularidade da :company e estão protegidos pela legislação de propriedade intelectual e industrial. A contratação não implica a cessão de qualquer direito sobre eles para além do direito de utilização descrito nestes Termos.</p>',
                ],
            ],
            [
                'h' => '11. Proteção de dados',
                'body' => [
                    '<p>O tratamento dos dados pessoais do cliente rege-se pela nossa Política de privacidade. Quanto aos dados pessoais dos visitantes ou hóspedes tratados através do sítio do cliente, a Roomlyz atua como subcontratante por conta do cliente, que é o responsável pelo tratamento, tratando esses dados unicamente de acordo com as suas instruções e o previsto nestes Termos.</p>',
                    '<p>Ambas as partes comprometem-se a cumprir o Regulamento Geral sobre a Proteção de Dados (RGPD) e a demais legislação aplicável.</p>',
                ],
            ],
            [
                'h' => '12. Disponibilidade do serviço e apoio',
                'body' => [
                    '<p>A Roomlyz emprega os meios razoáveis para manter o serviço disponível de forma contínua, embora não garanta uma disponibilidade ininterrupta. Podem ocorrer interrupções temporárias por tarefas de manutenção, atualizações ou causas alheias à nossa vontade.</p>',
                    '<p>O apoio é prestado por correio eletrónico. Os planos Premium dispõem de apoio prioritário, com tempos de resposta preferenciais.</p>',
                ],
            ],
            [
                'h' => '13. Garantias e limitação de responsabilidade',
                'body' => [
                    '<p>O serviço é prestado "tal como está", de acordo com as prestações descritas em cada plano. Na medida do permitido por lei, a Roomlyz não será responsável por danos indiretos, lucros cessantes, perda de reservas ou de receitas decorrentes da utilização ou da impossibilidade de utilização do serviço.</p>',
                    '<p>A responsabilidade total da Roomlyz perante o cliente, a qualquer título, ficará limitada ao montante efetivamente pago pelo cliente durante os doze meses anteriores ao facto que origina a reclamação. Nada nestes Termos exclui ou limita a responsabilidade que não possa ser excluída ou limitada por lei, nem os direitos que assistem ao cliente enquanto consumidor.</p>',
                ],
            ],
            [
                'h' => '14. Alteração dos termos',
                'body' => [
                    '<p>A Roomlyz poderá alterar estes Termos para os adaptar a alterações legislativas, técnicas ou dos seus serviços. As alterações substanciais serão comunicadas ao cliente com uma antecedência razoável. A utilização continuada do serviço após a entrada em vigor das alterações implica a sua aceitação.</p>',
                ],
            ],
            [
                'h' => '15. Cessão',
                'body' => [
                    '<p>O cliente não poderá ceder a sua posição contratual nem os direitos decorrentes destes Termos sem o consentimento prévio e por escrito da Roomlyz. A Roomlyz poderá ceder o contrato a uma entidade do seu grupo ou em consequência de uma operação societária, garantindo em todo o caso a manutenção das condições do serviço.</p>',
                ],
            ],
            [
                'h' => '16. Legislação aplicável e resolução de litígios',
                'body' => [
                    '<p>Estes Termos regem-se pela legislação espanhola. Para a resolução de qualquer litígio, as partes submetem-se aos tribunais da sede da :company, salvo se a legislação de consumo aplicável estabelecer um foro diferente.</p>',
                    '<p>Se o cliente atuar como consumidor, dispõe ainda da plataforma de resolução de litígios em linha da Comissão Europeia, acessível em <a href="https://ec.europa.eu/consumers/odr" target="_blank" rel="noopener">ec.europa.eu/consumers/odr</a>.</p>',
                ],
            ],
            [
                'h' => '17. Contacto',
                'body' => [
                    '<p>Para qualquer questão relativa a estes Termos ou ao serviço, podes escrever-nos para :email. Teremos todo o gosto em ajudar-te.</p>',
                ],
            ],
        ],
    ],

];
