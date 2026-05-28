<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * - map_embed     : código/URL del mapa que Google Maps da en "Insertar un mapa".
 *                   (El embed sin API key está bloqueado por Google.)
 * - whatsapp_size : tamaño del botón flotante de WhatsApp en píxeles.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->text('map_embed')->nullable()->after('whatsapp');
            $table->unsignedSmallInteger('whatsapp_size')->nullable()->after('map_embed');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn(['map_embed', 'whatsapp_size']);
        });
    }
};
