<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Reseñas de la web Premium.
 *
 * hotels (config global, no traducible):
 *  - reviews_source : fuente que se muestra (none / booking / google).
 *  - reviews_rating : media de puntuación (ej. 4.8).
 *  - reviews_count  : nº de valoraciones (ej. 124).
 *
 * hotel_content (traducible por idioma):
 *  - reviews_title  : título de la sección (por defecto "Reseñas").
 *  - reviews        : array de hasta 9 reseñas [{photo, name, date, rating, text}].
 *                     foto/nombre/fecha/valoración son comunes; el texto se traduce.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->enum('reviews_source', ['none', 'booking', 'google'])->default('none')->after('social_tiktok');
            $table->decimal('reviews_rating', 2, 1)->nullable()->after('reviews_source');
            $table->unsignedInteger('reviews_count')->nullable()->after('reviews_rating');
        });

        Schema::table('hotel_content', function (Blueprint $table) {
            $table->string('reviews_title', 150)->nullable()->after('faq_title');
            $table->json('reviews')->nullable()->after('reviews_title');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn(['reviews_source', 'reviews_rating', 'reviews_count']);
        });
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->dropColumn(['reviews_title', 'reviews']);
        });
    }
};
