<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Mensajes de cada ticket. El autor puede ser el propietario (users) o el admin
        // (admins) — guardamos kind + id + snapshot del nombre para no depender de FK
        // contra dos tablas (mas simple que polymorphic).
        Schema::create('ticket_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->enum('author_kind', ['owner', 'admin']);
            $table->unsignedBigInteger('author_id')->nullable();
            $table->string('author_name', 150);
            $table->text('body');
            $table->timestamps();

            $table->index(['ticket_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_messages');
    }
};
