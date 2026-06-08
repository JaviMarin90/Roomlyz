<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Favicon propio por hotel (icono de la pestaña del navegador + apple-touch-icon).
 *  - favicon_path: ruta del .ico generado a partir del icono 1:1 subido.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->string('favicon_path', 500)->nullable()->after('logo_width');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn('favicon_path');
        });
    }
};
