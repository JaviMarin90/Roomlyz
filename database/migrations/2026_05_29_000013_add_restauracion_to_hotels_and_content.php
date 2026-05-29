<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            // Tipo de restauración: none|breakfast|restaurant|kitchen|nearby (define si se muestra la página).
            $table->string('restauracion_type', 20)->default('none');
        });
        Schema::table('hotel_content', function (Blueprint $table) {
            // Página "Restauración" (premium): título + subtítulo + elementos (imagen + título + descripción + extras).
            $table->string('restauracion_title', 150)->nullable();
            $table->string('restauracion_subtitle', 300)->nullable();
            $table->json('restauracion_items')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn('restauracion_type');
        });
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->dropColumn(['restauracion_title', 'restauracion_subtitle', 'restauracion_items']);
        });
    }
};
