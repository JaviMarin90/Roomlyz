<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tablas para habitaciones (hoteles) / unidades (villas y rurales).
 *
 * Un hotel puede tener N rooms (habitación doble, triple, suite, etc.).
 * Una villa puede tener 1 sola room (la propia villa). Una casa rural
 * puede tener N (varias casas/apartamentos en la finca).
 *
 * rooms: campos físicos del alojamiento (números, fotos, URL booking propia).
 * room_translations: textos traducibles (nombre, descripción HTML) por idioma.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained('hotels')->cascadeOnDelete();

            $table->string('slug', 80);
            $table->unsignedTinyInteger('orden')->default(0);

            // Físicos
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->unsignedSmallInteger('beds')->nullable();
            $table->unsignedSmallInteger('bathrooms')->nullable();
            $table->unsignedInteger('area_m2')->nullable();

            // Fotos: array de paths/URLs igual que hotel_content.galeria_fotos
            $table->json('photos')->nullable();

            // Reserva específica de esta habitación (opcional; si null usa la del hotel)
            $table->string('reservation_url', 500)->nullable();

            $table->boolean('publicado')->default(true);

            $table->timestamps();

            $table->unique(['hotel_id', 'slug']);
        });

        Schema::create('room_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->string('idioma', 5);

            $table->string('nombre', 150);
            $table->string('subtitulo', 200)->nullable();
            $table->longText('descripcion_html')->nullable();
            $table->string('meta_title', 200)->nullable();
            $table->string('meta_description', 300)->nullable();

            $table->timestamps();

            $table->unique(['room_id', 'idioma']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_translations');
        Schema::dropIfExists('rooms');
    }
};
