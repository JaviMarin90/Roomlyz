<?php

/*
|--------------------------------------------------------------------------
| Textos legales públicos del tenant (web del hotel)
|--------------------------------------------------------------------------
|
| Usadas por las páginas /aviso-legal/, /privacidad/, /cookies/.
| Placeholders sustituidos en runtime:
|   :hotel       — nombre del hotel
|   :domain      — dominio (sin https://)
|   :email       — email de contacto
|   :vat         — NIF/CIF/VAT
|   :address     — dirección completa
|   :country     — país
|   :year        — año actual
|   :date        — fecha de última actualización
|
| Si un dato no está disponible se sustituye por «[información no disponible]».
*/

return [
    'back_to_home' => 'Volver al inicio',
    'last_updated' => 'Última actualización: :date',
    'index_aviso' => 'Aviso legal',
    'index_privacy' => 'Privacidad',
    'index_cookies' => 'Cookies',

    // ========================================================================
    // AVISO LEGAL
    // ========================================================================
    'aviso_legal' => [
        'h1' => 'Aviso legal y condiciones de uso',
        'intro' => 'En cumplimiento del deber de información estipulado en el artículo 10 de la Ley 34/2002, de 11 de julio, de Servicios de la Sociedad de la Información y del Comercio Electrónico (LSSI-CE), se ponen a disposición de los usuarios los siguientes datos identificativos del titular del sitio web :domain.',
        'sections' => [
            [
                'h' => '1. Identificación del titular',
                'body' => '<p>El sitio web :domain (en adelante, «el Sitio») es titularidad de:</p>
<ul>
<li><strong>Titular:</strong> :hotel</li>
<li><strong>NIF/CIF:</strong> :vat</li>
<li><strong>Domicilio:</strong> :address</li>
<li><strong>Correo electrónico de contacto:</strong> :email</li>
<li><strong>Sitio web:</strong> :domain</li>
</ul>
<p>Para cualquier comunicación con el titular del Sitio, el usuario puede dirigirse al correo electrónico indicado.</p>',
            ],
            [
                'h' => '2. Objeto y aceptación',
                'body' => '<p>El presente Aviso Legal regula el acceso, la navegación y el uso del Sitio. La utilización del Sitio atribuye la condición de usuario e implica la aceptación plena de todas las disposiciones incluidas en este Aviso Legal en la versión publicada en el momento del acceso.</p>
<p>El titular se reserva el derecho a modificar en cualquier momento y sin previo aviso la presentación, configuración y contenidos del Sitio, así como las condiciones requeridas para su utilización.</p>',
            ],
            [
                'h' => '3. Acceso y uso',
                'body' => '<p>El acceso al Sitio es libre y gratuito. El usuario se compromete a hacer un uso adecuado de los contenidos y servicios ofrecidos a través del Sitio y, con carácter enunciativo pero no limitativo, a no emplearlos para:</p>
<ul>
<li>Incurrir en actividades ilícitas, ilegales o contrarias a la buena fe y al orden público.</li>
<li>Difundir contenidos de carácter racista, xenófobo, pornográfico, ilegal o atentatorios contra los derechos humanos.</li>
<li>Provocar daños en los sistemas físicos y lógicos del Sitio, de sus proveedores o de terceros, introducir o difundir virus informáticos o cualquier otro sistema susceptible de provocar tales daños.</li>
<li>Intentar acceder y, en su caso, utilizar las cuentas de otros usuarios y modificar o manipular sus mensajes.</li>
</ul>',
            ],
            [
                'h' => '4. Propiedad intelectual e industrial',
                'body' => '<p>Todos los contenidos del Sitio (textos, fotografías, gráficos, imágenes, iconos, tecnología, software, así como su diseño gráfico y códigos fuente) son propiedad exclusiva del titular o de terceros que han autorizado su utilización.</p>
<p>Todos los derechos están reservados. En virtud de lo dispuesto en los artículos 8 y 32.1, párrafo segundo, del Texto Refundido de la Ley de Propiedad Intelectual, quedan expresamente prohibidas la reproducción, la distribución y la comunicación pública, incluida su modalidad de puesta a disposición, de la totalidad o parte de los contenidos del Sitio, con fines comerciales, en cualquier soporte y por cualquier medio técnico, sin la autorización del titular.</p>',
            ],
            [
                'h' => '5. Responsabilidad',
                'body' => '<p>El titular no se hace responsable, en ningún caso, de los daños y perjuicios de cualquier naturaleza que pudieran ocasionar, a título enunciativo: errores u omisiones en los contenidos, falta de disponibilidad del Sitio o la transmisión de virus o programas maliciosos en los contenidos, a pesar de haber adoptado todas las medidas tecnológicas necesarias para evitarlo.</p>
<p>La información contenida en el Sitio es la vigente en la fecha de su última actualización. El titular se reserva la facultad de modificar, ampliar o eliminar dicha información en cualquier momento sin previo aviso.</p>',
            ],
            [
                'h' => '6. Enlaces externos y afiliación',
                'body' => '<p>El Sitio puede incluir enlaces a páginas de terceros, especialmente a plataformas de reserva de alojamiento como Booking.com, Airbnb u otras. El titular no asume ninguna responsabilidad sobre el contenido de dichos sitios, ni sobre su funcionamiento técnico, su disponibilidad ni la veracidad de la información que en ellos figure.</p>
<p>Algunos de estos enlaces pueden ser <strong>enlaces de afiliación</strong>: cuando el usuario realiza una reserva tras hacer clic en uno de ellos, el titular puede recibir una comisión por parte de la plataforma, sin que ello suponga ningún coste adicional para el usuario. La gestión de la reserva y el tratamiento de los datos personales del usuario en dichas plataformas se rigen por las condiciones y políticas de privacidad propias de cada una.</p>',
            ],
            [
                'h' => '7. Protección de datos y cookies',
                'body' => '<p>El tratamiento de los datos personales que el titular pueda recoger a través del Sitio se rige por lo establecido en nuestra <a href=":privacy_url">Política de Privacidad</a>.</p>
<p>El uso de cookies y tecnologías similares se rige por nuestra <a href=":cookies_url">Política de Cookies</a>.</p>',
            ],
            [
                'h' => '8. Modificaciones del aviso legal',
                'body' => '<p>El titular se reserva el derecho a efectuar, sin previo aviso, las modificaciones que considere oportunas en el Sitio, pudiendo cambiar, suprimir o añadir tanto los contenidos y servicios prestados como la forma en la que estos aparezcan presentados o localizados.</p>
<p>Toda modificación se publicará en esta misma página, de manera que el usuario pueda consultar su última versión en cualquier momento.</p>',
            ],
            [
                'h' => '9. Legislación aplicable y jurisdicción',
                'body' => '<p>Las presentes condiciones se rigen por la legislación española. Para la resolución de cualquier controversia que pudiera derivarse del acceso al Sitio, el usuario y el titular se someten expresamente a los Juzgados y Tribunales del domicilio del titular, salvo que la ley imponga lo contrario.</p>',
            ],
            [
                'h' => '10. Contacto',
                'body' => '<p>Para cualquier duda o consulta relacionada con el presente Aviso Legal, puede ponerse en contacto con el titular a través del correo electrónico <a href="mailto::email">:email</a>.</p>',
            ],
        ],
    ],

    // ========================================================================
    // POLÍTICA DE PRIVACIDAD
    // ========================================================================
    'privacy' => [
        'h1' => 'Política de privacidad',
        'intro' => 'La presente Política de Privacidad describe cómo :hotel (en adelante, «nosotros» o «el responsable») trata los datos personales de los usuarios del sitio web :domain, en cumplimiento del Reglamento (UE) 2016/679 del Parlamento Europeo y del Consejo, de 27 de abril de 2016 (RGPD) y de la Ley Orgánica 3/2018, de 5 de diciembre, de Protección de Datos Personales y garantía de los derechos digitales (LOPDGDD).',
        'sections' => [
            [
                'h' => '1. Responsable del tratamiento',
                'body' => '<ul>
<li><strong>Responsable:</strong> :hotel</li>
<li><strong>NIF/CIF:</strong> :vat</li>
<li><strong>Domicilio:</strong> :address</li>
<li><strong>Correo electrónico:</strong> :email</li>
<li><strong>Sitio web:</strong> :domain</li>
</ul>',
            ],
            [
                'h' => '2. Datos personales que tratamos',
                'body' => '<p>El sitio web :domain es de carácter informativo y no incluye formularios de registro ni venta directa de servicios. Tratamos las siguientes categorías de datos:</p>
<ul>
<li><strong>Datos de navegación:</strong> dirección IP truncada, navegador, sistema operativo, páginas visitadas y duración de la visita. Se recogen de forma agregada y anónima mediante una herramienta de analítica sin cookies que no identifica a los usuarios.</li>
<li><strong>Datos facilitados voluntariamente por el usuario:</strong> nombre, correo electrónico y mensaje cuando el usuario nos contacta a través del formulario o por correo electrónico.</li>
<li><strong>Datos de reservas:</strong> el alojamiento se reserva habitualmente a través de plataformas externas (Booking.com, Airbnb, etc.). Los datos que el usuario facilite en dichas plataformas son tratados por estas según sus propias políticas de privacidad.</li>
</ul>',
            ],
            [
                'h' => '3. Finalidades del tratamiento',
                'body' => '<p>Los datos personales que recogemos se tratan con las siguientes finalidades:</p>
<ul>
<li>Atender las consultas, peticiones de información y comunicaciones recibidas a través del formulario de contacto o por correo electrónico.</li>
<li>Gestionar la reserva y la estancia del huésped, cuando ésta se realiza directamente con nosotros.</li>
<li>Elaborar estadísticas anónimas de uso del Sitio para mejorar nuestros servicios.</li>
<li>Cumplir con las obligaciones legales aplicables (facturación, fiscalidad, libro registro de viajeros, etc.).</li>
</ul>
<p>No se elaboran perfiles ni se realizan decisiones automatizadas que produzcan efectos jurídicos sobre el usuario.</p>',
            ],
            [
                'h' => '4. Base jurídica del tratamiento',
                'body' => '<ul>
<li><strong>Consentimiento del interesado</strong> (art. 6.1.a RGPD) cuando el usuario nos escribe voluntariamente.</li>
<li><strong>Ejecución de un contrato</strong> (art. 6.1.b RGPD) cuando el usuario reserva una estancia directamente con nosotros.</li>
<li><strong>Interés legítimo</strong> (art. 6.1.f RGPD) para la elaboración de estadísticas anónimas y para garantizar la seguridad del Sitio.</li>
<li><strong>Cumplimiento de una obligación legal</strong> (art. 6.1.c RGPD) para las obligaciones fiscales y administrativas.</li>
</ul>',
            ],
            [
                'h' => '5. Plazo de conservación',
                'body' => '<p>Los datos personales se conservarán durante el tiempo estrictamente necesario para cumplir la finalidad para la que fueron recabados, así como durante el tiempo necesario para atender posibles responsabilidades derivadas del tratamiento.</p>
<ul>
<li>Datos de consulta o contacto: hasta resolver la consulta, y posteriormente durante el plazo legal de prescripción de acciones derivadas (normalmente 3 años).</li>
<li>Datos relacionados con la reserva: durante 6 años por obligaciones fiscales (Ley General Tributaria).</li>
<li>Datos del Libro Registro de Viajeros: durante 3 años (Real Decreto 933/2021).</li>
</ul>',
            ],
            [
                'h' => '6. Destinatarios y cesiones',
                'body' => '<p>No cedemos datos personales a terceros con fines comerciales. Sólo pueden tener acceso a datos personales los siguientes prestadores de servicios que actúan como encargados del tratamiento, debidamente comprometidos con la confidencialidad y la seguridad:</p>
<ul>
<li>Proveedor de alojamiento web y servidor de correo.</li>
<li>Proveedor de la herramienta de analítica web (sin cookies y sin tratamiento de IPs completas).</li>
<li>Gestoría o asesoría fiscal para el cumplimiento de obligaciones contables.</li>
<li>Cuerpos y Fuerzas de Seguridad del Estado para el envío del Libro Registro de Viajeros (sólo en caso de reservas directas).</li>
</ul>
<p>Cuando la reserva se efectúa a través de plataformas externas (Booking.com, Airbnb…), la cesión de datos se rige por las condiciones y políticas de privacidad de dichas plataformas.</p>',
            ],
            [
                'h' => '7. Transferencias internacionales',
                'body' => '<p>Los datos personales se almacenan en servidores ubicados dentro del Espacio Económico Europeo (EEE). En el caso de que algún encargado del tratamiento estuviera ubicado fuera del EEE, se garantizará la existencia de garantías adecuadas conforme al RGPD (cláusulas contractuales tipo aprobadas por la Comisión Europea, decisiones de adecuación, etc.).</p>',
            ],
            [
                'h' => '8. Derechos del interesado',
                'body' => '<p>Cualquier persona tiene derecho a:</p>
<ul>
<li><strong>Acceso:</strong> obtener confirmación de si estamos tratando datos personales que le conciernan.</li>
<li><strong>Rectificación:</strong> solicitar la corrección de los datos inexactos o incompletos.</li>
<li><strong>Supresión («derecho al olvido»):</strong> solicitar la eliminación de sus datos cuando ya no sean necesarios o haya retirado el consentimiento.</li>
<li><strong>Oposición:</strong> oponerse al tratamiento de sus datos por motivos relacionados con su situación particular.</li>
<li><strong>Limitación:</strong> solicitar la limitación del tratamiento en determinados supuestos.</li>
<li><strong>Portabilidad:</strong> recibir sus datos en un formato estructurado, de uso común y lectura mecánica, o solicitar su transmisión a otro responsable.</li>
<li><strong>Retirar el consentimiento</strong> en cualquier momento sin que ello afecte a la licitud del tratamiento previo.</li>
</ul>',
            ],
            [
                'h' => '9. Cómo ejercer tus derechos',
                'body' => '<p>Para ejercer cualquiera de estos derechos puede dirigirse a nosotros por correo electrónico a <a href="mailto::email">:email</a> o por correo postal a la dirección :address, indicando claramente el derecho que desea ejercer y adjuntando una copia de su documento identificativo.</p>
<p>La respuesta a su solicitud se realizará en el plazo máximo de un mes desde su recepción, plazo que podrá prorrogarse otros dos meses en función de la complejidad o el número de solicitudes recibidas.</p>',
            ],
            [
                'h' => '10. Reclamación ante la autoridad de control',
                'body' => '<p>Si considera que el tratamiento de sus datos personales no se ajusta a la normativa o no ha sido atendido en el ejercicio de sus derechos, tiene derecho a presentar una reclamación ante la Agencia Española de Protección de Datos (AEPD):</p>
<ul>
<li>Web: <a href="https://www.aepd.es" target="_blank" rel="noopener">www.aepd.es</a></li>
<li>Dirección: C/ Jorge Juan, 6, 28001 Madrid</li>
<li>Teléfono: 901 100 099 / 912 663 517</li>
</ul>',
            ],
            [
                'h' => '11. Cambios en esta política',
                'body' => '<p>Esta Política de Privacidad puede actualizarse para reflejar cambios legales o operativos. Cuando se produzcan cambios significativos, se informará a los usuarios mediante un aviso destacado en el Sitio.</p>',
            ],
        ],
    ],

    // ========================================================================
    // POLÍTICA DE COOKIES
    // ========================================================================
    'cookies' => [
        'h1' => 'Política de cookies',
        'intro' => 'Esta Política de Cookies explica qué son las cookies, qué tipos utiliza el sitio web :domain y cómo puede gestionarlas, en cumplimiento del artículo 22.2 de la Ley 34/2002 (LSSI-CE) y de las directrices de la Agencia Española de Protección de Datos (AEPD).',
        'sections' => [
            [
                'h' => '1. ¿Qué son las cookies?',
                'body' => '<p>Las cookies son pequeños archivos de texto que los sitios web almacenan en el navegador del usuario cuando éste accede a una página. Permiten reconocer al usuario, recordar sus preferencias y mejorar la experiencia de navegación. También pueden utilizarse para fines analíticos o publicitarios.</p>
<p>Existen otras tecnologías similares (web beacons, píxeles de seguimiento, identificadores de almacenamiento local) que cumplen funciones equivalentes; cuando esta política habla de «cookies» se refiere a todas ellas.</p>',
            ],
            [
                'h' => '2. Tipos de cookies',
                'body' => '<p>Las cookies se clasifican según distintos criterios:</p>
<ul>
<li><strong>Según quién las gestiona:</strong> cookies <em>propias</em> (gestionadas por el titular del sitio) o <em>de terceros</em> (gestionadas por otras entidades).</li>
<li><strong>Según su duración:</strong> cookies <em>de sesión</em> (se eliminan al cerrar el navegador) o <em>persistentes</em> (permanecen un tiempo determinado).</li>
<li><strong>Según su finalidad:</strong> <em>técnicas</em> (necesarias para el funcionamiento del sitio), <em>de personalización</em>, <em>de análisis</em>, <em>publicitarias</em> o <em>de publicidad comportamental</em>.</li>
</ul>',
            ],
            [
                'h' => '3. Cookies que utiliza este sitio',
                'body' => '<p>El sitio :domain <strong>no instala cookies propias</strong>. La medición de visitas se realiza mediante una herramienta de analítica sin cookies que no identifica a los usuarios ni utiliza identificadores persistentes en su dispositivo.</p>
<p>En consecuencia, este Sitio no requiere mostrar un banner de consentimiento de cookies en su carga inicial.</p>',
            ],
            [
                'h' => '4. Cookies de terceros',
                'body' => '<p>Aunque este Sitio no instala cookies propias, pueden cargarse contenidos o servicios de terceros que sí utilizan cookies en sus respectivos dominios. Concretamente:</p>
<ul>
<li><strong>Plataformas de reserva</strong> (Booking.com, Airbnb, etc.): al hacer clic en los botones de reserva, el usuario es dirigido al sitio de la plataforma correspondiente, que puede instalar sus propias cookies. El uso de dichas cookies se rige por las políticas de cookies de cada plataforma.</li>
<li><strong>Mapas y vídeos embebidos</strong> (Google Maps, YouTube, Vimeo): si en alguna página se incrustan mapas o vídeos, dichos servicios pueden instalar cookies al cargar el contenido. Recomendamos revisar las políticas de cookies de los proveedores correspondientes.</li>
</ul>
<p>El titular del Sitio no controla las cookies instaladas por terceros ni el uso que éstos hagan de la información recogida.</p>',
            ],
            [
                'h' => '5. Cómo gestionar las cookies',
                'body' => '<p>El usuario puede permitir, bloquear o eliminar las cookies instaladas en su equipo mediante la configuración de las opciones del navegador. A continuación se enlazan las instrucciones para los principales navegadores:</p>
<ul>
<li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">Google Chrome</a></li>
<li><a href="https://support.mozilla.org/es/kb/Borrar%20cookies" target="_blank" rel="noopener">Mozilla Firefox</a></li>
<li><a href="https://support.apple.com/es-es/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a></li>
<li><a href="https://support.microsoft.com/es-es/microsoft-edge" target="_blank" rel="noopener">Microsoft Edge</a></li>
<li><a href="https://help.opera.com/en/latest/web-preferences/" target="_blank" rel="noopener">Opera</a></li>
</ul>
<p>Tenga en cuenta que la desactivación de cookies puede impedir el funcionamiento óptimo de algunos servicios de terceros.</p>',
            ],
            [
                'h' => '6. Más información',
                'body' => '<p>Si desea obtener más información sobre el uso de cookies y la normativa aplicable, puede consultar la <a href="https://www.aepd.es/sites/default/files/2020-07/guia-cookies.pdf" target="_blank" rel="noopener">Guía sobre el uso de las cookies de la AEPD</a>.</p>
<p>Esta Política de Cookies puede actualizarse para reflejar cambios técnicos o legales. La fecha de la última actualización aparece al final de esta página.</p>',
            ],
        ],
    ],
];
