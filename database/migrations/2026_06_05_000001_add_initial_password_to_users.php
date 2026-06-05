<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Guarda la contraseña inicial del propietario CIFRADA (cast 'encrypted' en el
 * modelo, AES con APP_KEY) para poder mostrarla en los mensajes de marketing con
 * el placeholder [PASSWORD]. Se borra cuando el cliente cambia su contraseña.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('initial_password')->nullable()->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('initial_password');
        });
    }
};
