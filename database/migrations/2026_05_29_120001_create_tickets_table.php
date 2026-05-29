<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cabecera del ticket: a quien pertenece, asunto, estado y momento del ultimo mensaje
        // (para ordenar el listado por actividad reciente).
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('hotel_id')->constrained('hotels')->cascadeOnDelete();
            // user_id opcional: si el usuario es borrado por GDPR, el ticket queda huerfano
            // (no se borra) y mantenemos el historico.
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('subject', 200);
            $table->enum('estado', ['abierto', 'resuelto', 'sin_resolver'])->default('abierto')->index();
            $table->timestamp('last_message_at')->nullable()->index();
            $table->timestamps();

            $table->index(['hotel_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
