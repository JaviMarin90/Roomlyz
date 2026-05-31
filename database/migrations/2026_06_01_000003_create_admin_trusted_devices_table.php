<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Dispositivos de confianza para el 2FA del admin.
 *
 * Cuando el admin pasa el 2FA marcando "Recuerdame", se guarda aqui un token
 * (solo su hash sha256) con caducidad. La cookie del navegador lleva el token en
 * claro (cifrada por Laravel). Mientras exista un registro valido y no caducado,
 * no se vuelve a pedir el codigo en ese dispositivo.
 *
 * Es independiente del remember_token de Laravel (mas robusto y revocable).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_trusted_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admins')->cascadeOnDelete();
            $table->string('token_hash', 64)->unique();
            $table->timestamp('expires_at')->index();
            $table->timestamp('last_used_at')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();

            $table->index('admin_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_trusted_devices');
    }
};
