<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Compartidos entre idiomas (la galería y el horario no se traducen).
        Schema::table('hotels', function (Blueprint $table) {
            // Galería del restaurante propio: hasta 7 fotos; la [0] es la principal.
            $table->json('restaurante_galeria')->nullable();
            // Horario semanal del restaurante: por día → cerrado o 1-2 franjas.
            $table->json('restaurante_horario')->nullable();
        });

        // Por idioma (traducibles): descripción, texto del botón y PDF de la carta.
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->text('restaurante_descripcion')->nullable();
            $table->string('restaurante_carta_label', 120)->nullable();
            $table->string('restaurante_carta_pdf', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn(['restaurante_galeria', 'restaurante_horario']);
        });
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->dropColumn(['restaurante_descripcion', 'restaurante_carta_label', 'restaurante_carta_pdf']);
        });
    }
};
