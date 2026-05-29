<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            // Habitaciones (versión simple, como entorno/restauración): por idioma,
            // cada una con fotos (1-3, compartidas), título y subtítulo.
            $table->json('rooms_items')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->dropColumn('rooms_items');
        });
    }
};
