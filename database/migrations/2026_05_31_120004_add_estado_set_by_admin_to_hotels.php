<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Flag: el estado del hotel lo ha forzado el admin manualmente.
        // Si esta a true, NO aplicamos la logica automatica de expiracion de
        // demo / suspendido / redirect 301. El admin manda — util para sorteos
        // de webs gratuitas de por vida o casos puntuales.
        Schema::table('hotels', function (Blueprint $table) {
            $table->boolean('estado_set_by_admin')->default(false)->after('estado');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn('estado_set_by_admin');
        });
    }
};
