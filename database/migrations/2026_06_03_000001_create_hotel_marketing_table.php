<?php

use App\Models\Hotel;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Datos de la seccion "Marketing" de cada hotel (embudo de outreach).
     * Una fila por hotel. Todo lo editable se guarda aqui SIN tocar los datos
     * reales del hotel ni su web publica.
     */
    public function up(): void
    {
        Schema::create('hotel_marketing', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Hotel::class)->unique()->constrained()->cascadeOnDelete();

            // Idiomas de los mensajes (entrada = en el que escribimos; salida = adaptacion).
            $table->string('input_lang', 5)->default('es');
            $table->string('output_lang', 5)->nullable();

            // Campos editables de la cabecera (nombre, ciudad, telefono, email,
            // dominio, red de reservas, valoraciones, comentario). Copia de marketing.
            $table->json('fields')->nullable();

            // Estado de cada paso del embudo: { saludo: {left, right, status, sent_at, answered_at}, gancho: {...} }
            $table->json('steps')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotel_marketing');
    }
};
