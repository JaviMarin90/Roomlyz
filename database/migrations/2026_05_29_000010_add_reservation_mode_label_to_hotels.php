<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            // Comportamiento del botón de reserva: modal de disponibilidad / Booking directo / WhatsApp
            $table->string('reservation_mode', 20)->default('modal')->after('reservation_url');
            // Texto del botón: reservar / disponibilidad / custom (el texto custom va en reservation_button_text)
            $table->string('reservation_label', 20)->default('disponibilidad')->after('reservation_mode');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn(['reservation_mode', 'reservation_label']);
        });
    }
};
