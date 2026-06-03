<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Recordatorios programados del panel superadmin: una notificación con
 * scheduled_for en el futuro permanece en "Programadas" y salta a "Sin leer"
 * en cuanto llega su fecha/hora (scheduled_for <= now()).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_notifications', function (Blueprint $table) {
            $table->timestamp('scheduled_for')->nullable()->index()->after('read_at');
        });
    }

    public function down(): void
    {
        Schema::table('admin_notifications', function (Blueprint $table) {
            $table->dropColumn('scheduled_for');
        });
    }
};
