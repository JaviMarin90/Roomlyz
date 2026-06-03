<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            // Los hoteles nuevos arrancan con "Recomendaciones cercanas" por defecto.
            $table->string('restauracion_type', 20)->default('nearby')->change();
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->string('restauracion_type', 20)->default('none')->change();
        });
    }
};
