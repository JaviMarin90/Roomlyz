<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Texto del botón de reserva traducible por idioma.
 *
 * La plataforma y la URL de reserva siguen en `hotels` (no cambian por idioma),
 * pero el TEXTO del botón ("Reservar en Booking", "Prenota su Booking"…) se
 * guarda por idioma en hotel_content para poder traducirlo a los 7.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->string('reservation_button_text', 80)->nullable()->after('booking_url');
        });
    }

    public function down(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->dropColumn('reservation_button_text');
        });
    }
};
