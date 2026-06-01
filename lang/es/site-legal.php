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

    // ──────────────── TÉRMINOS Y CONDICIONES DEL SERVICIO ───────────────
    'terms' => [
        'title' => 'Términos y condiciones del servicio',
        'updated' => 'Última actualización: junio de 2026',
        'sections' => [
            [
                'h' => '1. Identificación y aceptación',
                'body' => [
                    '<p>Los presentes términos y condiciones (en adelante, los "Términos") regulan la contratación y el uso de los servicios que :company (en adelante, "Roomlyz") presta a través del sitio web :domain. Te recomendamos leerlos con atención antes de contratar.</p>',
                    '<p>La contratación de cualquiera de nuestros planes, así como el uso del panel de cliente, implican la aceptación plena y sin reservas de estos Términos. Si no estás de acuerdo con alguno de ellos, te pedimos que no contrates el servicio.</p>',
                    '<ul>'
                        .'<li><strong>Prestador:</strong> :company</li>'
                        .'<li><strong>NIF/CIF:</strong> :legal_id</li>'
                        .'<li><strong>Domicilio:</strong> :address</li>'
                        .'<li><strong>Correo electrónico:</strong> :email</li>'
                        .'<li><strong>Sitio web:</strong> :domain</li>'
                        .'</ul>',
                ],
            ],
            [
                'h' => '2. Descripción del servicio',
                'body' => [
                    '<p>Roomlyz es un servicio de software como servicio (SaaS) que crea, publica y mantiene páginas web profesionales para alojamientos turísticos —hoteles, villas, apartamentos, casas rurales y similares—. El cliente gestiona los contenidos de su web desde un panel sencillo, sin necesidad de conocimientos técnicos.</p>',
                    '<p>El servicio se ofrece en distintas modalidades o planes, cuyas prestaciones concretas se describen en :domain en el momento de la contratación. Con carácter general:</p>',
                    '<ul>'
                        .'<li><strong>Plan Basic:</strong> web profesional de una sola página, con alojamiento incluido.</li>'
                        .'<li><strong>Plan Premium:</strong> web de varias páginas, multi-idioma, con galería ampliada, habitaciones detalladas, estadísticas y demás prestaciones avanzadas.</li>'
                        .'<li><strong>Demo o prueba gratuita:</strong> acceso temporal al servicio para que el cliente lo valore antes de contratar.</li>'
                        .'</ul>',
                    '<p>El servicio se presta en modalidad de suscripción. El cliente no adquiere el software ni las plantillas, sino el derecho a utilizarlos mientras la suscripción permanezca activa.</p>',
                ],
            ],
            [
                'h' => '3. Proceso de contratación',
                'body' => [
                    '<p>La contratación se realiza a través de :domain o del panel de cliente. El cliente selecciona el plan y el ciclo de facturación (mensual o anual) y completa el pago a través de la pasarela segura de pago.</p>',
                    '<p>Una vez confirmada la contratación, se habilita una cuenta en el panel de cliente y el cliente recibe sus credenciales de acceso. El cliente es responsable de custodiar dichas credenciales y de toda actividad que se realice con ellas, debiendo notificarnos de inmediato cualquier uso no autorizado.</p>',
                ],
            ],
            [
                'h' => '4. Periodo de prueba gratuito',
                'body' => [
                    '<p>Roomlyz puede ofrecer un periodo de prueba gratuito, sin necesidad de aportar tarjeta y sin compromiso de permanencia. Durante ese periodo el cliente dispone de la web publicada a modo de demostración.</p>',
                    '<p>Finalizado el periodo de prueba sin que se contrate un plan, la web pasará a estar suspendida. El periodo de prueba no genera ningún cargo automático.</p>',
                ],
            ],
            [
                'h' => '5. Precios, impuestos y facturación',
                'body' => [
                    '<p>Los precios aplicables son los publicados en :domain en el momento de la contratación. Salvo que se indique lo contrario, los precios se muestran sin IVA; los impuestos aplicables se calculan y añaden en función del país del cliente.</p>',
                    '<p>El cliente puede elegir facturación mensual o anual. En la modalidad anual, el importe correspondiente a los doce meses se abona por anticipado. Las facturas se emiten en formato electrónico y quedan disponibles en el panel de cliente.</p>',
                    '<p>Roomlyz podrá modificar los precios de sus planes. Cualquier cambio se comunicará con una antelación razonable y se aplicará a partir de la siguiente renovación, nunca dentro de un periodo ya facturado.</p>',
                ],
            ],
            [
                'h' => '6. Pago y renovación automática',
                'body' => [
                    '<p>El pago se procesa a través de Stripe, nuestra pasarela de pago, con la tarjeta o medio de pago que el cliente facilite. La suscripción se renueva de forma automática al final de cada periodo (mensual o anual) hasta que el cliente la cancele.</p>',
                    '<p>Si un cobro resulta fallido, se realizarán reintentos. De no regularizarse el pago, Roomlyz podrá suspender el servicio hasta que la deuda quede saldada.</p>',
                ],
            ],
            [
                'h' => '7. Registro y gestión del nombre de dominio',
                'body' => [
                    '<p>Al contratar el plan, Roomlyz gestionará e incluirá el registro del nombre de dominio seleccionado en nombre del cliente. El cliente otorga su consentimiento expreso para que Roomlyz actúe como su representante técnico para dicho registro. El dominio es y será siempre propiedad del cliente.</p>',
                    '<p>El cliente es el único responsable de la elección del nombre de dominio y garantiza que dicho nombre no infringe derechos de marca, nombre comercial ni cualquier otro derecho de terceros. Roomlyz actúa exclusivamente como intermediario técnico para el registro y no asume responsabilidad alguna por la elección del nombre realizada por el cliente.</p>',
                    '<p>Mientras la suscripción permanezca activa, Roomlyz se encargará de la gestión y renovación del dominio. En caso de finalización del servicio, el cliente podrá solicitar la transferencia del dominio a su propia cuenta o registrador, y Roomlyz facilitará dicha transferencia, sin perjuicio de los costes de registro que correspondan.</p>',
                    '<p>Cuando, durante el periodo de prueba o de forma transitoria, la web se publique en un subdominio de :domain (por ejemplo, nombre.:domain), dicho subdominio es titularidad de Roomlyz y se cede únicamente de forma temporal, sin que el cliente adquiera derecho alguno sobre él.</p>',
                ],
            ],
            [
                'h' => '8. Duración, cancelación y suspensión',
                'body' => [
                    '<p>La suscripción tiene duración indefinida y se mantiene vigente hasta que el cliente la cancele. El cliente puede cancelar en cualquier momento desde su panel; la cancelación surte efecto al término del periodo ya abonado, conservando el servicio hasta esa fecha.</p>',
                    '<p>Salvo derecho legal de desistimiento que resulte aplicable, no se reembolsan los importes correspondientes a un periodo ya iniciado. Una vez finalizada la suscripción, la web pasará a estar suspendida y el contenido se conservará durante un plazo de 90 días por si el cliente desea reactivarla.</p>',
                    '<p>Roomlyz podrá suspender o resolver el servicio en caso de impago o de incumplimiento grave de estos Términos por parte del cliente.</p>',
                ],
            ],
            [
                'h' => '9. Obligaciones del cliente y contenidos',
                'body' => [
                    '<p>El cliente se compromete a facilitar información veraz y lícita, y a no publicar a través del servicio contenidos ilícitos, ofensivos, engañosos o que vulneren derechos de terceros. El cliente garantiza que ostenta los derechos necesarios sobre los textos, imágenes y demás materiales que incorpore a su web.</p>',
                    '<p>El cliente es el único responsable de los contenidos de su sitio web. Roomlyz actúa como mero prestador técnico y no revisa los contenidos con carácter previo, si bien podrá retirar aquellos que resulten manifiestamente ilícitos o que le sean requeridos por una autoridad competente.</p>',
                ],
            ],
            [
                'h' => '10. Propiedad intelectual',
                'body' => [
                    '<p>El cliente conserva la titularidad de los contenidos que aporta. Mediante la contratación, el cliente otorga a Roomlyz una licencia no exclusiva para alojar, reproducir y comunicar públicamente dichos contenidos con la única finalidad de prestar el servicio.</p>',
                    '<p>La plataforma, las plantillas, los diseños, el código fuente y la marca Roomlyz son titularidad de :company y están protegidos por la normativa de propiedad intelectual e industrial. La contratación no implica la cesión de ningún derecho sobre ellos más allá del derecho de uso descrito en estos Términos.</p>',
                ],
            ],
            [
                'h' => '11. Protección de datos',
                'body' => [
                    '<p>El tratamiento de los datos personales del cliente se rige por nuestra Política de privacidad. En lo relativo a los datos personales de los visitantes o huéspedes que se traten a través de la web del cliente, Roomlyz actúa como encargado del tratamiento por cuenta del cliente, que es el responsable, tratando dichos datos únicamente conforme a sus instrucciones y a lo previsto en estos Términos.</p>',
                    '<p>Ambas partes se comprometen a cumplir el Reglamento General de Protección de Datos (RGPD) y la demás normativa aplicable.</p>',
                ],
            ],
            [
                'h' => '12. Disponibilidad del servicio y soporte',
                'body' => [
                    '<p>Roomlyz pone los medios razonables para mantener el servicio disponible de forma continua, si bien no garantiza una disponibilidad ininterrumpida. Pueden producirse interrupciones temporales por tareas de mantenimiento, actualizaciones o causas ajenas a nuestro control.</p>',
                    '<p>El soporte se presta por correo electrónico. Los planes Premium disponen de soporte prioritario, con tiempos de respuesta preferentes.</p>',
                ],
            ],
            [
                'h' => '13. Garantías y limitación de responsabilidad',
                'body' => [
                    '<p>El servicio se presta "tal cual", conforme a las prestaciones descritas en cada plan. En la medida permitida por la ley, Roomlyz no será responsable de los daños indirectos, lucro cesante, pérdida de reservas o de ingresos derivados del uso o de la imposibilidad de uso del servicio.</p>',
                    '<p>La responsabilidad total de Roomlyz frente al cliente, por cualquier concepto, quedará limitada al importe efectivamente abonado por el cliente durante los doce meses anteriores al hecho que motive la reclamación. Nada en estos Términos excluye o limita la responsabilidad que no pueda excluirse o limitarse legalmente, ni los derechos que correspondan al cliente como consumidor.</p>',
                ],
            ],
            [
                'h' => '14. Modificación de los términos',
                'body' => [
                    '<p>Roomlyz podrá modificar estos Términos para adaptarlos a cambios legislativos, técnicos o en sus servicios. Las modificaciones sustanciales se comunicarán al cliente con una antelación razonable. El uso continuado del servicio tras la entrada en vigor de los cambios implica su aceptación.</p>',
                ],
            ],
            [
                'h' => '15. Cesión',
                'body' => [
                    '<p>El cliente no podrá ceder su posición contractual ni los derechos derivados de estos Términos sin el consentimiento previo y por escrito de Roomlyz. Roomlyz podrá ceder el contrato a una entidad de su grupo o como consecuencia de una operación societaria, garantizando en todo caso el mantenimiento de las condiciones del servicio.</p>',
                ],
            ],
            [
                'h' => '16. Legislación aplicable y resolución de conflictos',
                'body' => [
                    '<p>Estos Términos se rigen por la legislación española. Para la resolución de cualquier controversia, las partes se someten a los juzgados y tribunales del domicilio de :company, salvo que la normativa de consumo aplicable establezca un fuero distinto.</p>',
                    '<p>Si el cliente actúa como consumidor, dispone además de la plataforma de resolución de litigios en línea de la Comisión Europea, accesible en <a href="https://ec.europa.eu/consumers/odr" target="_blank" rel="noopener">ec.europa.eu/consumers/odr</a>.</p>',
                ],
            ],
            [
                'h' => '17. Contacto',
                'body' => [
                    '<p>Para cualquier duda relativa a estos Términos o al servicio, puedes escribirnos a :email. Estaremos encantados de ayudarte.</p>',
                ],
            ],
        ],
    ],

];
