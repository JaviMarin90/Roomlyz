<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Teléfono de WhatsApp del hotel (cifrado, como el resto de teléfonos).
 * Si está vacío, no se muestra el botón flotante de WhatsApp en la web.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->text('whatsapp')->nullable()->after('reviews_count');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn('whatsapp');
        });
    }
};
