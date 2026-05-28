<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ensancha meta_title y meta_description: las traducciones (sobre todo a alemán)
 * a veces se pasan un poco del límite recomendado de SEO. Damos margen para que
 * no falle al guardar; el objetivo recomendado (55 / 150) lo marca el prompt.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->string('meta_title', 120)->nullable()->change();
            $table->string('meta_description', 255)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->string('meta_title', 70)->nullable()->change();
            $table->string('meta_description', 160)->nullable()->change();
        });
    }
};
