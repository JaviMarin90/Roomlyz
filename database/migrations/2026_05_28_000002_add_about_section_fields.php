<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sección "Acerca de este espacio" de la web básica:
 *  - hotel_content.about_title : título de la sección, traducible por idioma.
 *  - hotels.about_image        : imagen lateral (entorno/alojamiento), una para toda la web.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->string('about_title', 150)->nullable()->after('descripcion');
        });

        Schema::table('hotels', function (Blueprint $table) {
            $table->string('about_image', 500)->nullable()->after('nav_house_label');
        });
    }

    public function down(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->dropColumn('about_title');
        });
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn('about_image');
        });
    }
};
