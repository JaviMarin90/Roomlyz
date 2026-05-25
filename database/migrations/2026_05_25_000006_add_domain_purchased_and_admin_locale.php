<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            // Pago único "Comprar dominio" — flag + fecha.
            // Diferente de recovery_offer_paid_at (que es para casos donde el dominio se le transfiere).
            $table->timestamp('domain_purchased_at')->nullable()->after('recovery_offer_paid_at');
            $table->string('domain_purchase_stripe_session', 191)->nullable()->after('domain_purchased_at');
        });

        Schema::table('admins', function (Blueprint $table) {
            // Idioma del panel admin (ES por defecto).
            $table->string('idioma_panel', 5)->default('es')->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn(['domain_purchased_at', 'domain_purchase_stripe_session']);
        });
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn('idioma_panel');
        });
    }
};
