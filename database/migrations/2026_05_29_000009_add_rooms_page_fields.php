<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Página de Habitaciones (premium):
 *  - room_translations.features : lista de características por habitación e idioma
 *                                 [{icon, text}] (icono común, texto traducido).
 *  - hotels.rooms_hero_image    : imagen de cabecera de la página de habitaciones.
 *  - hotel_content.rooms_title  : título de la página (por defecto "Habitaciones").
 *  - hotel_content.rooms_subtitle : subtítulo del hero (traducible).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('room_translations', function (Blueprint $table) {
            $table->json('features')->nullable()->after('descripcion_html');
        });

        Schema::table('hotels', function (Blueprint $table) {
            $table->string('rooms_hero_image')->nullable()->after('about_image');
        });

        Schema::table('hotel_content', function (Blueprint $table) {
            $table->string('rooms_title', 150)->nullable()->after('contact_title');
            $table->string('rooms_subtitle', 300)->nullable()->after('rooms_title');
        });
    }

    public function down(): void
    {
        Schema::table('room_translations', function (Blueprint $table) {
            $table->dropColumn('features');
        });
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn('rooms_hero_image');
        });
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->dropColumn(['rooms_title', 'rooms_subtitle']);
        });
    }
};
