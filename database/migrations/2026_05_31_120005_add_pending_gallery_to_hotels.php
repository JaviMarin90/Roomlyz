<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Buffer de galeria pendiente de aprobacion.
        // Cuando el cliente sube/borra/reordena fotos desde su panel, vamos
        // guardando el array en esta columna. Al pulsar "Enviar a revision"
        // se crea un draft hotel_gallery con este contenido. Al aprobarlo,
        // se vuelca a HotelContent::galeria_fotos y se vacia esta columna.
        Schema::table('hotels', function (Blueprint $table) {
            $table->json('pending_gallery')->nullable()->after('expired_redirect_url');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn('pending_gallery');
        });
    }
};
