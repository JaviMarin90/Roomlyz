<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Dominio propio "objetivo": cuando al crear el hotel se elige publicar la web
 * en el SUBDOMINIO Roomlyz pero el cliente ya tiene (o tendrá) un dominio propio,
 * lo guardamos aquí sin configurarlo todavía. Sirve para mostrarlo en Marketing
 * y para activar la oferta de "recuperar dominio". Cuando se pase a producción,
 * pasará a dominio_custom.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->string('dominio_propio_objetivo', 255)->nullable()->after('dominio_custom');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn('dominio_propio_objetivo');
        });
    }
};
