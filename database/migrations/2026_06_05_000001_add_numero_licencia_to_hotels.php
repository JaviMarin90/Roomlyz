<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Número de licencia turística del alojamiento (opcional). Se muestra en el
 * footer de la web pública (básica y premium) cuando está relleno.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->string('numero_licencia', 60)->nullable()->after('dominio_custom');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn('numero_licencia');
        });
    }
};
