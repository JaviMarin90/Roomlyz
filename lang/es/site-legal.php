<?php

/**
 * Contenido legal de roomlyz.com (master ES). Los tokens (:company, :legal_id,
 * :address, :email, :domain, :year...) los sustituye PageController con los datos
 * fiscales de /ajustes; si falta alguno se muestra [pendiente].
 *
 * Estructura por pagina:
 *   'title'    => titulo H1
 *   'updated'  => texto de ultima actualizacion
 *   'sections' => [ ['h' => titulo, 'body' => [bloques HTML]] ]
 */

return [

    // ─────────────────────────── AVISO LEGAL ───────────────────────────
    'notice' => [
        'title' => 'Aviso legal',
        'updated' => 'Última actualización: mayo de 2026',
        'sections' => [
            [
                'h' => '1. Datos identificativos',
                'body' => [
                    '<p>En cumplimiento del deber de información recogido en el artículo 10 de la Ley 34/2002, de 11 de julio, de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE), se facilitan los siguientes datos del titular de este sitio web:</p>',
                    '<ul>'
                        .'<li><strong>Titular:</strong> :company</li>'
                        .'<li><strong>NIF/CIF:</strong> :legal_id</li>'
                        .'<li><strong>Domicilio:</strong> :address</li>'
                        .'<li><strong>Correo electrónico:</strong> :email</li>'
                        .'<li><strong>Sitio web:</strong> :domain</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Objeto',
                'body' => [
                    '<p>El presente aviso legal regula el uso del sitio web :domain (en adelante, el "sitio web"), titularidad de :company. La navegación por el sitio web atribuye la condición de usuario e implica la aceptación plena de todas las cláusulas de este aviso legal.</p>',
                    '<p>:company presta a través del sitio web información sobre sus servicios de creación y alojamiento de páginas web profesionales para alojamientos turísticos.</p>',
                ],
            ],
            [
                'h' => '3. Condiciones de uso',
                'body' => [
                    '<p>El usuario se compromete a utilizar el sitio web, sus contenidos y servicios de conformidad con la ley, el presente aviso legal, las buenas costumbres y el orden público. Asimismo, se obliga a no utilizar el sitio web con fines ilícitos o lesivos contra los derechos e intereses de terceros, ni a realizar cualquier acción que pueda dañar, inutilizar o sobrecargar el sitio web, o impedir su normal utilización.</p>',
                ],
            ],
            [
                'h' => '4. Propiedad intelectual e industrial',
                'body' => [
                    '<p>Todos los contenidos del sitio web (textos, fotografías, gráficos, imágenes, iconos, tecnología, software, diseño gráfico y códigos fuente) constituyen una obra cuya propiedad pertenece a :company, sin que puedan entenderse cedidos al usuario ninguno de los derechos de explotación sobre los mismos más allá de lo estrictamente necesario para el correcto uso del sitio web.</p>',
                    '<p>Las marcas, nombres comerciales o signos distintivos son titularidad de :company o de terceros, sin que el acceso al sitio web pueda atribuir ningún derecho sobre ellos.</p>',
                ],
            ],
            [
                'h' => '5. Exclusión de responsabilidad',
                'body' => [
                    '<p>:company no se hace responsable de los daños y perjuicios de cualquier naturaleza que pudieran derivarse de la disponibilidad y continuidad técnica del funcionamiento del sitio web. En todo caso, :company adoptará las medidas necesarias para garantizar la disponibilidad y continuidad de su sitio web.</p>',
                    '<p>:company no garantiza la ausencia de virus ni de otros elementos en el sitio web introducidos por terceros ajenos a la entidad que puedan producir alteraciones en los sistemas del usuario.</p>',
                ],
            ],
            [
                'h' => '6. Enlaces',
                'body' => [
                    '<p>En el caso de que en el sitio web se incluyan enlaces a otros sitios de terceros, :company no ejerce ningún tipo de control sobre dichos sitios y contenidos. En ningún caso :company asumirá responsabilidad alguna por los contenidos de un enlace perteneciente a un sitio web ajeno.</p>',
                ],
            ],
            [
                'h' => '7. Legislación aplicable y jurisdicción',
                'body' => [
                    '<p>La relación entre :company y el usuario se regirá por la normativa española vigente. Para la resolución de cualquier controversia, las partes se someten a los juzgados y tribunales del domicilio del titular, salvo que la normativa de consumo aplicable disponga otra cosa.</p>',
                ],
            ],
        ],
    ],

    // ──────────────────────── POLÍTICA DE PRIVACIDAD ───────────────────
    'privacy' => [
        'title' => 'Política de privacidad',
        'updated' => 'Última actualización: mayo de 2026',
        'sections' => [
            [
                'h' => '1. Responsable del tratamiento',
                'body' => [
                    '<p>El responsable del tratamiento de los datos personales recogidos a través de :domain es:</p>',
                    '<ul>'
                        .'<li><strong>Responsable:</strong> :company</li>'
                        .'<li><strong>NIF/CIF:</strong> :legal_id</li>'
                        .'<li><strong>Domicilio:</strong> :address</li>'
                        .'<li><strong>Correo electrónico:</strong> :email</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Datos que tratamos',
                'body' => [
                    '<p>Tratamos los datos que nos facilitas voluntariamente, principalmente a través del formulario de contacto: nombre, nombre del alojamiento, dirección de correo electrónico y el contenido del mensaje. Si llegas a contratar un servicio, trataremos además los datos de facturación necesarios para emitir la factura correspondiente.</p>',
                    '<p>También podemos tratar datos técnicos de navegación de forma agregada y anónima con fines estadísticos, sin identificarte personalmente.</p>',
                ],
            ],
            [
                'h' => '3. Finalidades y base jurídica',
                'body' => [
                    '<ul>'
                        .'<li><strong>Atender tu solicitud de contacto o de demo</strong> y responder a tus consultas. Base jurídica: tu consentimiento y la aplicación de medidas precontractuales a petición tuya.</li>'
                        .'<li><strong>Gestionar la relación contractual</strong> y la prestación del servicio si contratas un plan. Base jurídica: ejecución del contrato.</li>'
                        .'<li><strong>Cumplir obligaciones legales</strong>, especialmente fiscales y contables. Base jurídica: obligación legal.</li>'
                        .'<li><strong>Elaborar estadísticas anónimas</strong> de uso del sitio. Base jurídica: interés legítimo en mejorar nuestros servicios.</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '4. Plazo de conservación',
                'body' => [
                    '<p>Conservaremos tus datos mientras dure la relación con nosotros y, una vez finalizada, durante los plazos legalmente exigidos para atender posibles responsabilidades (por ejemplo, los plazos previstos en la normativa fiscal y mercantil). Los datos de contacto de solicitudes que no deriven en contratación se conservarán únicamente el tiempo necesario para atender tu petición.</p>',
                ],
            ],
            [
                'h' => '5. Destinatarios y encargados del tratamiento',
                'body' => [
                    '<p>No cedemos tus datos a terceros, salvo obligación legal. Para prestar el servicio nos apoyamos en proveedores que actúan como encargados del tratamiento y que ofrecen garantías adecuadas:</p>',
                    '<ul>'
                        .'<li><strong>Proveedor de alojamiento (hosting):</strong> servidores ubicados en la Unión Europea.</li>'
                        .'<li><strong>Pasarela de pago:</strong> Stripe, para procesar los pagos de las suscripciones de forma segura.</li>'
                        .'<li><strong>Envío de correo electrónico:</strong> Brevo (Sendinblue), para los correos transaccionales.</li>'
                        .'<li><strong>Servicios de traducción automática:</strong> utilizados únicamente para traducir los contenidos de las webs, sin incluir datos personales identificativos.</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '6. Transferencias internacionales',
                'body' => [
                    '<p>Con carácter general, los datos se tratan dentro del Espacio Económico Europeo. Cuando alguno de nuestros proveedores trate datos fuera del EEE, se garantizan mediante los mecanismos previstos por el Reglamento General de Protección de Datos (cláusulas contractuales tipo o decisiones de adecuación de la Comisión Europea).</p>',
                ],
            ],
            [
                'h' => '7. Tus derechos',
                'body' => [
                    '<p>Puedes ejercer en cualquier momento los siguientes derechos escribiendo a :email, indicando el derecho que deseas ejercer:</p>',
                    '<ul>'
                        .'<li>Acceso a tus datos personales.</li>'
                        .'<li>Rectificación de los datos inexactos.</li>'
                        .'<li>Supresión de los datos cuando ya no sean necesarios.</li>'
                        .'<li>Oposición al tratamiento.</li>'
                        .'<li>Limitación del tratamiento en determinadas circunstancias.</li>'
                        .'<li>Portabilidad de los datos a otro responsable.</li>'
                        .'<li>Retirar el consentimiento prestado, sin que ello afecte a la licitud del tratamiento previo.</li>'
                        .'</ul>',
                    '<p>Si consideras que el tratamiento no se ajusta a la normativa, tienes derecho a presentar una reclamación ante la Agencia Española de Protección de Datos (<a href="https://www.aepd.es" target="_blank" rel="noopener">www.aepd.es</a>).</p>',
                ],
            ],
            [
                'h' => '8. Seguridad',
                'body' => [
                    '<p>Aplicamos medidas técnicas y organizativas apropiadas para garantizar un nivel de seguridad adecuado al riesgo, incluyendo el cifrado de las comunicaciones (HTTPS), el control de accesos y la realización de copias de seguridad.</p>',
                ],
            ],
            [
                'h' => '9. Cambios en esta política',
                'body' => [
                    '<p>Podemos actualizar esta política de privacidad para adaptarla a novedades legislativas o a cambios en nuestros servicios. Te recomendamos revisarla periódicamente.</p>',
                ],
            ],
        ],
    ],

    // ───────────────────────── POLÍTICA DE COOKIES ─────────────────────
    'cookies' => [
        'title' => 'Política de cookies',
        'updated' => 'Última actualización: mayo de 2026',
        'sections' => [
            [
                'h' => '1. Qué son las cookies',
                'body' => [
                    '<p>Una cookie es un pequeño archivo de texto que un sitio web guarda en tu dispositivo cuando lo visitas. Sirve para que la web funcione correctamente y, en algunos casos, para recordar tus preferencias o recoger información estadística.</p>',
                ],
            ],
            [
                'h' => '2. Cookies que utilizamos',
                'body' => [
                    '<p>En :domain procuramos usar las mínimas cookies posibles. Concretamente:</p>',
                    '<ul>'
                        .'<li><strong>Cookies técnicas o necesarias:</strong> imprescindibles para el funcionamiento del sitio y la seguridad de la navegación (por ejemplo, la gestión de la sesión y la protección frente a ataques de tipo CSRF). No requieren consentimiento.</li>'
                        .'<li><strong>Cookie de preferencia de idioma:</strong> recuerda el idioma que has elegido para mostrarte la web en él en próximas visitas.</li>'
                        .'<li><strong>Analítica propia y anónima:</strong> medimos las visitas de forma agregada, sin identificarte ni compartir datos con terceros y sin crear perfiles publicitarios.</li>'
                        .'</ul>',
                    '<p>No utilizamos cookies publicitarias ni de seguimiento de terceros invasivas.</p>',
                ],
            ],
            [
                'h' => '3. Cómo gestionar las cookies',
                'body' => [
                    '<p>Puedes permitir, bloquear o eliminar las cookies instaladas en tu dispositivo configurando las opciones del navegador que utilizas. A continuación tienes los enlaces de ayuda de los navegadores más comunes:</p>',
                    '<ul>'
                        .'<li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">Google Chrome</a></li>'
                        .'<li><a href="https://support.mozilla.org/es/kb/Borrar%20cookies" target="_blank" rel="noopener">Mozilla Firefox</a></li>'
                        .'<li><a href="https://support.apple.com/es-es/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a></li>'
                        .'<li><a href="https://support.microsoft.com/es-es/microsoft-edge" target="_blank" rel="noopener">Microsoft Edge</a></li>'
                        .'</ul>',
                    '<p>Ten en cuenta que si desactivas las cookies técnicas, es posible que algunas funciones del sitio no funcionen correctamente.</p>',
                ],
            ],
            [
                'h' => '4. Cambios en la política de cookies',
                'body' => [
                    '<p>Podemos modificar esta política de cookies en función de nuevas exigencias legales o cambios técnicos. Te recomendamos revisarla cada vez que accedas al sitio.</p>',
                ],
            ],
        ],
    ],

];
