<?php

/**
 * Valores por defecto de la landing roomlyz.com.
 *
 *  - 'texts'  → textos TRADUCIBLES (master ES). Si una clave no esta guardada en
 *               site_contents, se usa este valor. Claves PLANAS con punto.
 *  - 'config' → ajustes NO traducibles (colores, imagenes, codigo, redes...).
 *
 * Editable todo desde el panel admin (seccion "Web Roomlyz.com"). Estos valores
 * son solo el punto de partida para que la web funcione recien instalada.
 */

return [

    'texts' => [

        // ── Sub-cabecera azul ──────────────────────────────────────────────
        'subheader.text' => 'Demo lista en 24 horas · Sin tarjeta · Sin permanencia',

        // ── Menu / navegacion ──────────────────────────────────────────────
        'nav.how'      => 'Cómo funciona',
        'nav.pricing'  => 'Planes y precios',
        'nav.features' => 'Características',
        'nav.examples' => 'Ejemplos',
        'nav.reviews'  => 'Opiniones',
        'nav.faq'      => 'FAQ',
        'nav.cta'      => 'Probar gratis 14 días',

        // ── Hero ───────────────────────────────────────────────────────────
        'hero.h1'         => 'La web profesional de tu alojamiento, lista en 24 horas',
        'hero.subtitle'   => 'Una página rápida, en 7 idiomas y con tu propio dominio, para que te encuentren en Google y contacten contigo. Sin saber de tecnología y sin mover un dedo: la montamos nosotros.',
        'hero.btn_try'    => 'Probar gratis 14 días',
        'hero.btn_plans'  => 'Ver planes',
        'hero.perk1'      => 'Sin tarjeta',
        'hero.perk2'      => 'Cancela cuando quieras',
        'hero.perk3'      => 'Servidores en Europa',
        'hero.trust_text' => 'Pensado para hoteles independientes, B&B, villas, casas rurales y apartamentos turísticos.',

        // ── Que resuelves con Roomlyz ──────────────────────────────────────
        'solve.title'    => 'Qué resuelves con Roomlyz',
        'solve.subtitle' => 'Los problemas de siempre de un alojamiento independiente, resueltos en una sola web.',
        'solve.i1.title' => 'No apareces en Google',
        'solve.i1.text'  => 'Tu alojamiento existe, pero nadie lo encuentra cuando buscan dónde dormir en tu zona. Roomlyz nace optimizada para SEO: estructura, velocidad y datos correctos desde el primer día.',
        'solve.i2.title' => 'Dependes solo de los portales',
        'solve.i2.text'  => 'Cuando tu única presencia está en un portal, juegas en su terreno. Con una web propia das una imagen seria y tienes un sitio que es tuyo, con tu dominio y tu marca.',
        'solve.i3.title' => 'Tu web actual está anticuada',
        'solve.i3.text'  => 'Webs lentas, que no se ven bien en el móvil o que parecen de hace diez años. La tuya carga al instante, se adapta a cualquier pantalla y transmite confianza.',
        'solve.i4.title' => 'No tienes tiempo para pelearte con la tecnología',
        'solve.i4.text'  => 'Tú nos cuentas cómo es tu alojamiento y nosotros lo montamos. Después editas textos y fotos desde un panel sencillo, sin tocar una sola línea de código.',

        // ── Como funciona ──────────────────────────────────────────────────
        'how.title'       => 'Cómo funciona',
        'how.subtitle'    => 'De no tener web a tenerla publicada en tres pasos.',
        'how.step1.title' => 'Nos cuentas cómo es tu alojamiento',
        'how.step1.text'  => 'Rellenas un formulario breve: nombre, tipo de alojamiento, fotos y cuatro datos básicos. Cinco minutos y listo.',
        'how.step2.title' => 'Te montamos la demo',
        'how.step2.text'  => 'En 24 horas laborables tienes tu web montada y publicada como demo. La revisas con calma y nos dices qué cambiarías.',
        'how.step3.title' => 'Si te gusta, activas tu plan',
        'how.step3.text'  => 'Eliges plan, conectas tu dominio y tu web queda online de forma definitiva. Si no te convence, no pagas nada.',
        'how.highlight'   => 'La prueba dura 14 días y no te pedimos ninguna tarjeta.',

        // ── SEO avanzado ───────────────────────────────────────────────────
        'seo.title'    => 'SEO avanzado y resultados reales',
        'seo.intro'    => 'Tu web preparada para Google desde el primer día. Más visibilidad, más tráfico cualificado y más gente que llega directa a ti.',
        'seo.point1'   => 'Hreflang, sitemap y Schema.org de alojamiento',
        'seo.point2'   => 'Canonical, robots.txt y optimización de velocidad',
        'seo.point3'   => 'RGPD por defecto: analítica propia y anónima',
        'seo.point4'   => 'Sin banners de cookies invasivos',
        'seo.footnote' => 'Alojado en servidores europeos de alto rendimiento.',

        // ── Planes y precios ───────────────────────────────────────────────
        'pricing.title'         => 'Planes y precios',
        'pricing.subtitle'      => 'Sin permanencia y sin letra pequeña. Cambia o cancela cuando quieras.',
        'pricing.monthly'       => 'Mensual',
        'pricing.yearly'        => 'Anual',
        'pricing.yearly_save'   => 'Ahorra :pct%',
        'pricing.popular'       => 'MÁS POPULAR',
        'pricing.vat_note'      => 'Precios + IVA',
        'pricing.per_month'     => '/mes',
        'pricing.billed_yearly' => 'facturado anualmente',
        'pricing.btn'           => 'Probar 14 días gratis',

        'pricing.basic.name'    => 'Basic',
        'pricing.basic.tagline' => 'Para empezar a tener presencia profesional online.',
        'pricing.basic.feat1'   => 'Landing de una página',
        'pricing.basic.feat2'   => 'Tu propio dominio',
        'pricing.basic.feat3'   => 'Hasta 2 idiomas',
        'pricing.basic.feat4'   => 'Galería de fotos',
        'pricing.basic.feat5'   => 'Botón de contacto y tus datos',
        'pricing.basic.feat6'   => 'SEO básico y 100% adaptable al móvil',

        'pricing.premium.name'    => 'Premium',
        'pricing.premium.tagline' => 'La web completa para destacar de verdad.',
        'pricing.premium.feat1'   => 'Web multipágina (Inicio, La casa, Restauración, Contacto)',
        'pricing.premium.feat2'   => '7 idiomas con traducción automática',
        'pricing.premium.feat3'   => 'Habitaciones detalladas y galería de 100 fotos',
        'pricing.premium.feat4'   => 'Estadísticas de visitas en tiempo real',
        'pricing.premium.feat5'   => 'SEO avanzado, datos Schema y mapa',
        'pricing.premium.feat6'   => 'Formulario de contacto y redes sociales',
        'pricing.premium.feat7'   => 'Soporte prioritario · Sin marca Roomlyz',

        // ── Caracteristicas (4, alternadas) ────────────────────────────────
        'features.title'    => 'Todo lo que incluye tu web',
        'features.subtitle' => 'Detalles que marcan la diferencia entre una web cualquiera y una que trabaja para ti.',
        'features.f1.title' => 'Hasta 7 idiomas con un clic',
        'features.f1.text'  => 'Escribes una vez en tu idioma y Roomlyz traduce automáticamente al resto. Tus huéspedes extranjeros leen tu web en el suyo, sin que tú hagas nada.',
        'features.f2.title' => 'Web lista en tu dominio',
        'features.f2.text'  => 'Nos encargamos del montaje, del dominio y del certificado de seguridad. En 24 horas laborables tu web está publicada y funcionando.',
        'features.f3.title' => 'Panel sencillo y soporte real',
        'features.f3.text'  => 'Editas textos, fotos, habitaciones y precios desde un panel pensado para personas, no para informáticos. Y si te atascas, te responde alguien de verdad.',
        'features.f4.title' => 'Estadísticas que entiendes',
        'features.f4.text'  => 'Mira cuántas visitas recibes, desde qué países y con qué dispositivo. Datos claros, sin gráficas imposibles y respetando la privacidad de tus visitantes.',

        // ── Ejemplos de webs ───────────────────────────────────────────────
        'examples.title'         => 'Ejemplos de webs Roomlyz',
        'examples.subtitle'      => 'Dos formas de tener presencia online. Míralas por dentro.',
        'examples.basic.title'   => 'Plan Basic',
        'examples.basic.text'    => 'Una landing limpia y directa con todo lo esencial: fotos, descripción, datos de contacto y tu dominio.',
        'examples.basic.btn'     => 'Ver demo básica',
        'examples.premium.title' => 'Plan Premium',
        'examples.premium.text'  => 'Una web completa con varias páginas, habitaciones, galería amplia, idiomas y estadísticas.',
        'examples.premium.btn'   => 'Ver demo premium',

        // ── Opiniones (3) ──────────────────────────────────────────────────
        'reviews.title'    => 'Lo que dicen nuestros clientes',
        'reviews.subtitle' => 'Alojamientos como el tuyo que ya tienen su web con Roomlyz.',
        'reviews.r1.name'  => 'Marta López',
        'reviews.r1.place' => 'Casa rural La Encina',
        'reviews.r1.text'  => 'Tenía una web vieja que no se veía bien en el móvil. En un par de días tenía otra nueva, rápida y en varios idiomas. El cambio se nota.',
        'reviews.r2.name'  => 'Giovanni Rinaldi',
        'reviews.r2.place' => 'Villa Mare Blu',
        'reviews.r2.text'  => 'Lo mejor es que no tuve que pelearme con nada técnico. Les pasé las fotos y los textos y en dos días ya estaba todo online. Muy cómodo.',
        'reviews.r3.name'  => 'Sophie Martin',
        'reviews.r3.place' => 'Hôtel du Jardin',
        'reviews.r3.text'  => 'Por fin una web clara, rápida y en varios idiomas. Mis clientes extranjeros lo agradecen muchísimo y la imagen que damos ahora es otra.',

        // ── FAQ (10) ───────────────────────────────────────────────────────
        'faq.title'    => 'Preguntas frecuentes',
        'faq.subtitle' => 'Todo lo que sueles preguntarte antes de dar el paso.',
        'faq.q1'       => '¿Qué es exactamente Roomlyz?',
        'faq.a1'       => 'Roomlyz crea y aloja webs profesionales para alojamientos: hoteles independientes, B&B, villas, casas rurales y apartamentos turísticos. Te montamos la web, la publicamos en tu propio dominio y tú la gestionas desde un panel sencillo, sin saber de programación.',
        'faq.q2'       => '¿Tengo que saber de tecnología o de diseño?',
        'faq.a2'       => 'No. Tú nos cuentas cómo es tu alojamiento y nos pasas las fotos; del resto nos encargamos nosotros. Después, si quieres cambiar un texto o una foto, lo haces desde un panel muy fácil, parecido a rellenar un formulario.',
        'faq.q3'       => '¿Cuánto tarda en estar lista mi web?',
        'faq.a3'       => 'Montamos tu demo en 24 horas laborables desde que recibimos tu información. La revisas, nos dices qué ajustar y, cuando te guste, la dejamos publicada de forma definitiva en tu dominio.',
        'faq.q4'       => '¿Necesito poner una tarjeta para probar?',
        'faq.a4'       => 'No. La prueba dura 14 días y no te pedimos ningún dato de pago. Solo introduces tus datos si decides activar un plan al terminar la prueba. Si no sigues, no pagas nada.',
        'faq.q5'       => '¿Puedo usar mi propio dominio?',
        'faq.a5'       => 'Sí. Si ya tienes un dominio, lo conectamos. Y si todavía no tienes, te ayudamos a conseguir uno. Tu web vive en tu dominio, no en una dirección de Roomlyz.',
        'faq.q6'       => '¿En qué idiomas puede estar mi web?',
        'faq.a6'       => 'En el plan Premium, hasta 7 idiomas (español, inglés, italiano, francés, alemán, neerlandés y portugués) con traducción automática: tú escribes en tu idioma y la web se traduce sola. El plan Basic incluye hasta 2 idiomas.',
        'faq.q7'       => '¿Qué diferencia hay entre el plan Basic y el Premium?',
        'faq.a7'       => 'El Basic es una landing de una sola página con lo esencial: fotos, descripción, contacto y tu dominio. El Premium es una web completa de varias páginas, con habitaciones detalladas, galería amplia, 7 idiomas, estadísticas y soporte prioritario. Más arriba puedes ver una demo de cada uno.',
        'faq.q8'       => '¿Hay permanencia? ¿Puedo cancelar cuando quiera?',
        'faq.a8'       => 'No hay permanencia. Puedes cambiar de plan o cancelar cuando quieras desde tu panel. Si cancelas, tu web sigue publicada hasta el final del periodo que ya tengas pagado.',
        'faq.q9'       => '¿Roomlyz gestiona las reservas o los cobros de mis huéspedes?',
        'faq.a9'       => 'Roomlyz es tu web: tu escaparate online para que te encuentren, vean tu alojamiento y contacten contigo. La forma en que gestionas las reservas y los cobros sigue siendo tuya, igual que hasta ahora.',
        'faq.q10'      => '¿Cómo os pago y qué incluye el precio?',
        'faq.a10'      => 'El pago es mensual o anual, con tarjeta y de forma segura. El precio incluye el alojamiento de la web, el certificado de seguridad, las actualizaciones y el soporte. No hay costes ocultos ni sorpresas.',

        // ── Contacto ───────────────────────────────────────────────────────
        'contact.title'          => 'Hablemos de tu alojamiento',
        'contact.subtitle'       => 'Cuéntanos cómo es y te preparamos una demo gratuita. Escríbenos en el idioma que quieras: nosotros nos adaptamos.',
        'contact.form.name'      => 'Tu nombre',
        'contact.form.place'     => 'Nombre del alojamiento',
        'contact.form.email'     => 'Tu email',
        'contact.form.message'   => 'Cuéntanos un poco sobre tu alojamiento (opcional)',
        'contact.form.gdpr'      => 'He leído y acepto la política de privacidad.',
        'contact.form.submit'    => 'Enviar y pedir mi demo',
        'contact.whatsapp_label' => 'Escríbenos por WhatsApp',
        'contact.email_label'    => 'Mándanos un email',
        'contact.success'        => '¡Gracias! Hemos recibido tu mensaje y te responderemos muy pronto.',

        // ── Banner prefooter ───────────────────────────────────────────────
        'prefooter.title' => 'Prueba Roomlyz gratis 14 días, sin tarjeta',
        'prefooter.text'  => 'Si te gusta, activas tu plan. Si no, no pagas nada. Sin facturas, sin compromisos y sin permanencia.',
        'prefooter.btn'   => 'Quiero probar gratis 14 días',

        // ── Footer ─────────────────────────────────────────────────────────
        'footer.tagline'      => 'Webs profesionales para alojamientos que quieren dar una imagen a la altura.',
        'footer.made_in'      => 'Hecho en España',
        'footer.col_product'  => 'Producto',
        'footer.col_resources'=> 'Recursos',
        'footer.col_legal'    => 'Legal',
        'footer.col_access'   => 'Acceso',
        'footer.access_panel' => 'Acceso panel cliente',
        'footer.need_help'    => '¿Necesitas ayuda?',
        'footer.copyright'    => '© :year Roomlyz. Todos los derechos reservados.',

        // ── Meta SEO ───────────────────────────────────────────────────────
        'meta.title'       => 'Roomlyz · Webs profesionales para alojamientos en 24 horas',
        'meta.description' => 'Creamos la web de tu hotel, B&B, villa, casa rural o apartamento turístico. Rápida, en 7 idiomas, con tu dominio y optimizada para Google. Demo gratis en 24 horas, sin tarjeta.',

        // ── Paginas legales (titulos; el cuerpo va en lang/{locale}/site-legal.php) ──
        'legal.notice.title'  => 'Aviso legal',
        'legal.privacy.title' => 'Política de privacidad',
        'legal.cookies.title' => 'Política de cookies',
    ],

    'config' => [

        // Sub-cabecera
        'subheader.enabled'    => true,
        'subheader.color'      => '#003580', // azul Booking
        'subheader.text_color' => '#ffffff',

        // Marca / iconos (rutas relativas en /uploads/site; null = usa fallback)
        'logo'      => null,
        'favicon'   => null,
        'icon_180'  => null,
        'icon_192'  => null,
        'icon_512'  => null,

        // Codigo inyectado
        'head_code' => '',
        'body_code' => '',

        // Hero
        'hero.image'          => null,
        'hero.title_size'     => 54,
        'hero.subtitle_size'  => 19,
        'hero.trust_logos'    => [], // array de rutas de imagenes (Booking, Airbnb, Google...)

        // SEO (imagen de estadisticas)
        'seo.image' => null,

        // Caracteristicas (imagenes de las 4)
        'features.f1.image' => null,
        'features.f2.image' => null,
        'features.f3.image' => null,
        'features.f4.image' => null,

        // Ejemplos
        'examples.basic.image'   => null,
        'examples.basic.url'     => '#',
        'examples.premium.image' => null,
        'examples.premium.url'   => '#',

        // Opiniones (fotos)
        'reviews.r1.photo' => null,
        'reviews.r2.photo' => null,
        'reviews.r3.photo' => null,

        // Banner prefooter
        'prefooter.image' => null,

        // Contacto
        'contact.whatsapp' => '', // numero internacional sin "+"
        'contact.email'    => '', // vacio = support@roomlyz.com

        // Redes sociales (vacio = no se muestra)
        'social.instagram' => '',
        'social.facebook'  => '',
        'social.x'         => '',
        'social.tiktok'    => '',
        'social.linkedin'  => '',

        // Meta / Open Graph
        'meta.og_image' => null,
    ],
];
