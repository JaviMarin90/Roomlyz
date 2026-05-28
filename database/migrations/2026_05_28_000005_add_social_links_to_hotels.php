<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Redes sociales del hotel para la sub-cabecera de la web Premium.
 * Cada una es una URL; si está vacía, no se muestra.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->string('social_facebook', 500)->nullable()->after('about_image');
            $table->string('social_instagram', 500)->nullable()->after('social_facebook');
            $table->string('social_x', 500)->nullable()->after('social_instagram');
            $table->string('social_tiktok', 500)->nullable()->after('social_x');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn(['social_facebook', 'social_instagram', 'social_x', 'social_tiktok']);
        });
    }
};
