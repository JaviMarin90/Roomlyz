<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Telefono de contacto del propietario (no del hotel). Lo usamos
        // nosotros (admin) para contactar con el cliente si hace falta.
        Schema::table('users', function (Blueprint $table) {
            $table->string('telefono', 40)->nullable()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('telefono');
        });
    }
};
