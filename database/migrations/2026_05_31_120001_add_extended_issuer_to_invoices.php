<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Datos extendidos del emisor en cada factura (snapshot inmutable).
        // Incluye razon social separada del nombre comercial, direccion fiscal
        // detallada, email y el intervalo del plan (mensual/anual) para mostrarlo
        // como "PLAN MENSUAL" o "PLAN ANUAL" en el concepto.
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('issuer_legal_name', 191)->nullable()->after('issuer_name');
            $table->string('issuer_street', 191)->nullable()->after('issuer_address');
            $table->string('issuer_postal_code', 20)->nullable()->after('issuer_street');
            $table->string('issuer_city', 80)->nullable()->after('issuer_postal_code');
            $table->string('issuer_province', 80)->nullable()->after('issuer_city');
            $table->string('issuer_email', 191)->nullable()->after('issuer_province');
            $table->string('plan_interval', 16)->nullable()->after('plan');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'issuer_legal_name', 'issuer_street', 'issuer_postal_code',
                'issuer_city', 'issuer_province', 'issuer_email', 'plan_interval',
            ]);
        });
    }
};
