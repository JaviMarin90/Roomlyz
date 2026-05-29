<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            // Sección "El entorno" (premium): título + subtítulo + hasta 6 elementos
            // (imagen + título + descripción). Texto por idioma; imagen compartida.
            $table->string('entorno_title', 150)->nullable();
            $table->string('entorno_subtitle', 300)->nullable();
            $table->json('entorno_items')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->dropColumn(['entorno_title', 'entorno_subtitle', 'entorno_items']);
        });
    }
};
