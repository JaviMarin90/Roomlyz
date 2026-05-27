<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Campos para la plantilla BÁSICA (landing de una sola página).
 *
 * hotels (branding del header, independiente del idioma):
 *  - logo_type:        'icon' (icono SVG + texto) o 'image' (logo subido)
 *  - logo_path:        ruta del logo subido (webp optimizado)
 *  - logo_width:       ancho del logo en px (40-240)
 *  - logo_icon:        clave del icono SVG predefinido (si logo_type = icon)
 *  - logo_icon_color:  color del icono (hex)
 *  - logo_text_color:  color del nombre del hotel en el header (hex)
 *  - nav_house_label:  clave de la etiqueta del nav equivalente a "La casa"
 *                      (la_casa / el_apartamento / el_hotel / la_casa_rural / el_alojamiento)
 *
 * hotel_content (contenido traducible, por plan + idioma):
 *  - hero_features:    array [{icon, text}] — 3 a 5 destacados del hero
 *  - features:         array [{icon, text}] — 4 a 8 características en tarjetas
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->enum('logo_type', ['icon', 'image'])->default('icon')->after('property_type');
            $table->string('logo_path', 500)->nullable()->after('logo_type');
            $table->unsignedSmallInteger('logo_width')->nullable()->after('logo_path');
            $table->string('logo_icon', 40)->nullable()->after('logo_width');
            $table->string('logo_icon_color', 9)->nullable()->after('logo_icon');
            $table->string('logo_text_color', 9)->nullable()->after('logo_icon_color');
            $table->string('nav_house_label', 40)->nullable()->after('logo_text_color');
        });

        Schema::table('hotel_content', function (Blueprint $table) {
            $table->json('hero_features')->nullable()->after('hero_subtitulo');
            $table->json('features')->nullable()->after('servicios');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn([
                'logo_type',
                'logo_path',
                'logo_width',
                'logo_icon',
                'logo_icon_color',
                'logo_text_color',
                'nav_house_label',
            ]);
        });

        Schema::table('hotel_content', function (Blueprint $table) {
            $table->dropColumn(['hero_features', 'features']);
        });
    }
};
