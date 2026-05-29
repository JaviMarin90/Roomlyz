<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            // Subtítulo de la sección/página de Contacto (por idioma).
            $table->string('contact_subtitle', 300)->nullable()->after('contact_title');
        });
    }

    public function down(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->dropColumn('contact_subtitle');
        });
    }
};
