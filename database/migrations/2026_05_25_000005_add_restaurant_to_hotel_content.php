<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Info de restaurante por idioma (texto + opciones servicio).
 *
 * restaurant_info JSON ejemplo:
 * {
 *   "enabled": true,
 *   "name": "Restaurante La Terraza",
 *   "description_html": "<p>...</p>",
 *   "services": ["breakfast", "lunch", "dinner"],
 *   "schedule": "Desayuno 8-10h · Cena 20-22h",
 *   "photos": ["..."]
 * }
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->json('restaurant_info')->nullable()->after('schema_markup');
        });
    }

    public function down(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->dropColumn('restaurant_info');
        });
    }
};
