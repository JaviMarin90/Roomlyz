<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * CRM mínimo de outreach: trackear en qué fase está cada hotel
 * que se da de alta por captación en frío (email → WhatsApp → demo → cliente).
 *
 * Estos campos son INTERNOS — solo se editan/ven desde el panel admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            // Estado del pipeline comercial
            $table->enum('outreach_status', [
                'sin_contactar',
                'email_enviado',
                'whatsapp_enviado',
                'demo_activa',
                'negociando',
                'cliente',
                'descartado',
            ])->default('sin_contactar')->after('notas_internas');

            // Notas libres del responsable (Javier) sobre el contacto/negociación
            $table->text('outreach_notes')->nullable()->after('outreach_status');

            // Última fecha de interacción (email enviado, WhatsApp respondido, etc.)
            $table->timestamp('last_contact_at')->nullable()->after('outreach_notes');

            // Datos de contacto comercial (separados del email_contacto público del hotel)
            $table->string('contact_email')->nullable()->after('last_contact_at');
            $table->string('contact_phone', 40)->nullable()->after('contact_email');

            $table->index('outreach_status');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropIndex(['outreach_status']);
            $table->dropColumn([
                'outreach_status',
                'outreach_notes',
                'last_contact_at',
                'contact_email',
                'contact_phone',
            ]);
        });
    }
};
