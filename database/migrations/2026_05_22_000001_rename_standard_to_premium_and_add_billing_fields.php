<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1a) Limpieza previa: si en hotel_content ya existe (hotel_id, plan='premium', idioma)
        //     y también la versión con plan='standard', borramos la 'standard' para no chocar con
        //     el índice único al renombrar. Esto pasa cuando el seeder se corrió DESPUÉS de cambiar
        //     el código de 'standard' a 'premium': quedan filas duplicadas conviviendo.
        DB::statement("
            DELETE s FROM hotel_content s
            INNER JOIN hotel_content p
                ON p.hotel_id = s.hotel_id
                AND p.idioma  = s.idioma
                AND p.plan    = 'premium'
            WHERE s.plan = 'standard'
        ");

        // 1b) Renombrar el resto: contenido 'standard' → 'premium'
        DB::table('hotel_content')->where('plan', 'standard')->update(['plan' => 'premium']);
        DB::table('hotels')->where('plan_activo', 'standard')->update(['plan_activo' => 'premium']);
        DB::table('subscriptions')->where('plan', 'standard')->update(['plan' => 'premium']);

        // 2) Campos nuevos en la tabla hotels:
        //    - recovery_offer_enabled: flag para mostrar la oferta "Recuperar dominio"
        //    - recovery_offer_paid: marca si ya pagó la recuperación
        //    - languages_enabled: array de locales activos para este hotel (limitado por plan)
        //    - billing_address / billing_city / billing_postal_code / billing_country / billing_vat:
        //      datos de facturación del cliente. billing_vat se usa para validación VIES.
        Schema::table('hotels', function (Blueprint $table) {
            $table->boolean('recovery_offer_enabled')->default(false)->after('demo_expires_at');
            $table->timestamp('recovery_offer_paid_at')->nullable()->after('recovery_offer_enabled');
            $table->json('languages_enabled')->nullable()->after('idioma_default');

            // Datos de facturación del cliente
            $table->text('billing_name')->nullable()->after('notas_internas');         // encrypted
            $table->text('billing_address')->nullable()->after('billing_name');         // encrypted
            $table->string('billing_city', 100)->nullable()->after('billing_address');
            $table->string('billing_postal_code', 20)->nullable()->after('billing_city');
            $table->string('billing_country', 2)->nullable()->after('billing_postal_code');
            $table->string('billing_vat', 32)->nullable()->after('billing_country');    // VAT number (ESB12345678, IT12345678901…)
            $table->boolean('billing_vat_vies_valid')->default(false)->after('billing_vat');
            $table->timestamp('billing_vat_checked_at')->nullable()->after('billing_vat_vies_valid');

            $table->index('recovery_offer_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropIndex(['recovery_offer_enabled']);
            $table->dropColumn([
                'recovery_offer_enabled',
                'recovery_offer_paid_at',
                'languages_enabled',
                'billing_name',
                'billing_address',
                'billing_city',
                'billing_postal_code',
                'billing_country',
                'billing_vat',
                'billing_vat_vies_valid',
                'billing_vat_checked_at',
            ]);
        });
    }
};
