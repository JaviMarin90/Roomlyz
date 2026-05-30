<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // URL opcional a la que redirige TODO el tráfico al dominio del hotel
        // cuando la demo expira sin contratar plan (o el hotel se pone en
        // estado inactivo/suspendido). Si esta vacia, no se redirige y se
        // muestra el placeholder de "no publicado".
        Schema::table('hotels', function (Blueprint $table) {
            $table->string('expired_redirect_url', 500)->nullable()->after('dominio_custom');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn('expired_redirect_url');
        });
    }
};
