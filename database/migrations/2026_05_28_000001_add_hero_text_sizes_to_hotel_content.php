<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tamaño (en px) del título y subtítulo del hero, por idioma.
 * Si quedan a null, la web usa el tamaño por defecto de la plantilla.
 * Es por idioma porque la longitud del texto cambia según la traducción.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->unsignedSmallInteger('hero_title_size')->nullable()->after('hero_titulo');
            $table->unsignedSmallInteger('hero_subtitle_size')->nullable()->after('hero_subtitulo');
        });
    }

    public function down(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->dropColumn(['hero_title_size', 'hero_subtitle_size']);
        });
    }
};
