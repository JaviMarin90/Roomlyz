<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Configuracion independiente del boton de reserva para la web BASICA.
        // La basica no tiene modal de disponibilidad, asi que aqui solo se guarda
        // un enlace directo (plataforma + URL + texto). Si los basic_* estan
        // vacios, se hereda lo configurado para premium (reservation_*).
        Schema::table('hotels', function (Blueprint $table) {
            $table->string('basic_reservation_platform', 30)->nullable()->after('reservation_button_text');
            $table->string('basic_reservation_url', 500)->nullable()->after('basic_reservation_platform');
            $table->string('basic_reservation_button_text', 80)->nullable()->after('basic_reservation_url');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn(['basic_reservation_platform', 'basic_reservation_url', 'basic_reservation_button_text']);
        });
    }
};
