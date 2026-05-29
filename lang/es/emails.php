<?php

return [
    // ===== LAYOUT COMÚN (footer legal, URLs, etc.) =====
    'vat_label' => 'NIF/CIF',
    'privacy' => 'Privacidad',
    'terms' => 'Términos',
    'cookies' => 'Cookies',
    'privacy_slug' => 'es/privacidad',
    'terms_slug' => 'es/terminos',
    'cookies_slug' => 'es/cookies',
    'footer_automatic' => 'Este email es automático. Si necesitas ayuda, escríbenos a soporte y te contestamos.',
    'footer_unsub_pre' => '¿No quieres recibir más emails como este?',
    'footer_unsub_link' => 'Gestionar mis preferencias',

    // Frases genéricas reutilizables
    'hello' => 'Hola :name,',
    'hello_no_name' => 'Hola,',
    'thanks_closing' => 'Gracias por confiar en Roomlyz.',
    'need_help' => 'Si tienes cualquier duda, abre un ticket desde el panel y te ayudamos.',
    'team_signature' => 'El equipo de Roomlyz',

    // ===== TRIAL REMINDER (existente, repasado) =====
    'trial_reminder_subject' => 'Tu prueba de Roomlyz termina en :days días',
    'trial_reminder_h1' => 'Tu prueba termina en :days días',
    'trial_reminder_lead' => 'Hola, tu prueba gratis de 14 días para :hotel está a punto de terminar.',
    'trial_reminder_body' => 'Si quieres mantener tu web online sin interrupciones, activa tu plan antes de la fecha límite. Puedes elegir pago mensual o anual (con 2 meses gratis incluidos). Sin permanencia, cancelas cuando quieras.',
    'trial_reminder_cta' => 'Activar mi plan',
    'trial_reminder_footnote' => 'Si no haces nada, tu web pasará a modo suspendido al terminar la prueba. Guardamos tus datos 90 días por si decides volver.',

    // ===== OWNER CREDENTIALS (al crear el hotel) =====
    'owner_credentials_subject' => 'Tu acceso a Roomlyz · :hotel',
    'owner_credentials_h1' => '👋 Bienvenido a Roomlyz',
    'owner_credentials_lead' => 'Tu cuenta para :hotel ya está lista. Estos son tus datos de acceso al panel:',
    'owner_credentials_panel_url_label' => 'URL del panel',
    'owner_credentials_user_label' => 'Usuario',
    'owner_credentials_password_label' => 'Contraseña temporal',
    'owner_credentials_security_note' => 'Por seguridad, te recomendamos cambiar la contraseña la primera vez que entres. Está en Cuenta → Contraseña.',
    'owner_credentials_cta' => 'Entrar al panel →',

    // ===== INVOICE PAID =====
    'invoice_subject_subscription' => 'Suscripción renovada · Factura :number',
    'invoice_subject_one_time' => 'Pago recibido · Factura :number',
    'invoice_h1_thanks' => 'Gracias por confiar en Roomlyz',
    'invoice_subscription_intro' => 'Hemos recibido tu pago de la suscripción :plan correspondiente a :period. Tu web sigue activa y al día.',
    'invoice_recovery_intro' => 'Hemos recibido tu pago por la compra del dominio. Te enviaremos la confirmación de transferencia en cuanto la tengamos.',
    'invoice_generic_intro' => 'Hemos recibido tu pago correctamente.',
    'invoice_number_label' => 'Número de factura',
    'invoice_date_label' => 'Fecha',
    'invoice_amount_label' => 'Importe',
    'invoice_attached_pdf' => '📎 Adjuntamos la factura en PDF para tu contabilidad.',
    'invoice_panel_cta' => 'Ver todas las facturas →',
    'invoice_doubts' => 'Si tienes cualquier duda sobre esta factura, abre un ticket de soporte desde el panel y te ayudamos.',
    'invoice_thanks_final' => '¡Gracias por estar con Roomlyz!',

    // ===== TICKETS · ADMIN =====
    'ticket_admin_subject_opened' => '🆕 Nuevo ticket de soporte: :subject',
    'ticket_admin_h1_opened' => '🆕 Nuevo ticket de soporte',
    'ticket_admin_intro_new' => 'Un propietario acaba de abrir un ticket.',
    'ticket_admin_hotel_label' => 'Hotel',
    'ticket_admin_owner_label' => 'Propietario',
    'ticket_admin_subject_label' => 'Asunto',
    'ticket_admin_cta_reply' => 'Responder ticket →',
    'ticket_admin_subject_reply' => '↩ Nueva respuesta en ticket: :subject',
    'ticket_admin_h1_reply' => '↩ Nueva respuesta del propietario',
    'ticket_admin_intro_reply' => 'El propietario ha añadido una respuesta a un ticket abierto.',
    'ticket_admin_cta_view' => 'Ver ticket completo →',

    // ===== TICKETS · OWNER =====
    'ticket_owner_subject_opened' => '✓ Hemos recibido tu ticket: :subject',
    'ticket_owner_h1_opened' => '✓ Hemos recibido tu ticket',
    'ticket_owner_intro_opened' => 'Hemos recibido tu mensaje de soporte y estamos en ello. Te avisaremos por email cuando tengamos respuesta.',
    'ticket_owner_subject_label' => 'Asunto',
    'ticket_owner_cta_view' => 'Ver mi ticket →',
    'ticket_owner_add_more' => 'Si necesitas añadir más información, contesta desde el panel y la recibiremos al instante.',
    'ticket_owner_subject_replied' => '💬 Han respondido a tu ticket: :subject',
    'ticket_owner_h1_replied' => '💬 Han respondido a tu ticket',
    'ticket_owner_intro_replied' => 'Hemos respondido a tu ticket de soporte «:subject».',

    // ===== PASSWORD RESET =====
    'password_reset_subject' => '🔐 Restablece tu contraseña · Roomlyz',
    'password_reset_h1' => 'Restablece tu contraseña',
    'password_reset_intro' => 'Hemos recibido una petición para restablecer la contraseña de tu cuenta de Roomlyz. Pulsa el botón de abajo para crear una nueva.',
    'password_reset_cta' => 'Restablecer contraseña →',
    'password_reset_expires_in' => 'El enlace caduca en :minutes minutos.',
    'password_reset_security_note' => 'Por seguridad, no compartas este enlace con nadie. Roomlyz nunca te pedirá tu contraseña por email.',
    'password_reset_ignore' => 'Si no fuiste tú quien lo pidió, ignora este email: tu contraseña seguirá igual.',

    // ===== PASSWORD CHANGED (notificación de seguridad) =====
    'password_changed_subject' => '🔒 Tu contraseña se ha cambiado · Roomlyz',
    'password_changed_h1' => 'Contraseña cambiada correctamente',
    'password_changed_intro' => 'Te avisamos de que la contraseña de tu cuenta de Roomlyz se ha cambiado correctamente.',
    'password_changed_ip_label' => 'IP',
    'password_changed_time_label' => 'Fecha y hora',
    'password_changed_not_you' => '¿No fuiste tú? Cambia la contraseña inmediatamente y avísanos en soporte. Es importante.',

    // ===== EMAIL CHANGE REQUEST =====
    'email_change_subject' => '✉ Confirma tu nuevo email · Roomlyz',
    'email_change_h1' => 'Confirma tu nuevo email',
    'email_change_intro' => 'Has pedido cambiar el email de tu cuenta de Roomlyz a esta dirección. Confirma el cambio pulsando el botón:',
    'email_change_cta' => 'Confirmar mi nuevo email →',
    'email_change_expires_in' => 'El enlace caduca en :minutes minutos.',
    'email_change_ignore' => 'Si no has sido tú, ignora este email: tu cuenta no se modificará.',

    // ===== SUBSCRIPTION ACTIVATED (al primer pago / activación) =====
    'subscription_activated_subject' => '🎉 Tu suscripción :plan está activa',
    'subscription_activated_h1' => 'Tu suscripción está activa',
    'subscription_activated_intro' => '¡Bienvenido al plan :plan! Tu web está oficialmente publicada y todas las funciones están desbloqueadas. Adjuntamos tu primera factura.',
    'subscription_activated_panel_cta' => 'Ir a mi panel →',
    'subscription_activated_perks_intro' => 'Esto es lo que tienes ya disponible:',

    // ===== SUBSCRIPTION CANCELED =====
    'subscription_canceled_subject' => 'Cancelación recibida · Roomlyz',
    'subscription_canceled_h1' => 'Hemos recibido tu cancelación',
    'subscription_canceled_intro' => 'Tu suscripción se cancelará el :date. Hasta entonces tu web sigue activa con todas las funciones.',
    'subscription_canceled_reactivate' => 'Si cambias de opinión antes de esa fecha, puedes reactivarla desde el panel sin perder nada.',
    'subscription_canceled_we_keep' => 'Después de la cancelación guardamos tu web y tus datos 90 días por si quieres volver. Pasado ese tiempo, se borran de forma definitiva (RGPD).',
    'subscription_canceled_cta' => 'Reactivar suscripción →',
    'subscription_canceled_feedback' => '¿Algo no fue como esperabas? Contesta a este email y nos lo cuentas: nos ayuda a mejorar.',

    // ===== PAYMENT FAILED =====
    'payment_failed_subject' => '⚠ No pudimos cobrar tu suscripción · Roomlyz',
    'payment_failed_h1' => 'No pudimos cobrar tu suscripción',
    'payment_failed_intro' => 'Hemos intentado cobrar tu suscripción y el cobro no se ha completado. Esto suele ser una tarjeta caducada o un fallo temporal del banco.',
    'payment_failed_update_cta' => 'Actualizar método de pago →',
    'payment_failed_grace_period' => 'Tu web sigue activa de momento. Te volveremos a intentar el cobro en los próximos días. Si en una semana sigue sin completarse, suspenderemos tu web hasta que regularicemos el pago.',
    'payment_failed_help' => 'Si necesitas que te ayudemos con esto, abre un ticket y lo miramos contigo.',

    // ===== DOMAIN PUBLISHED =====
    'domain_published_subject' => '🚀 Tu web está online: :domain',
    'domain_published_h1' => '🚀 Tu web está oficialmente online',
    'domain_published_intro' => '¡Enhorabuena! Tu web profesional está publicada y accesible para tus huéspedes en:',
    'domain_published_url_label' => 'Tu web',
    'domain_published_share' => 'Compártela en tus redes, en la firma de tu email, en tus carteles. Cada visita que llegue por aquí es una reserva potencial sin comisiones.',
    'domain_published_panel_cta' => 'Ir a mi panel →',
    'domain_published_next_steps' => 'Próximos pasos recomendados: revisa tus fotos, confirma los precios y el botón de reserva, y comparte el enlace.',
];
