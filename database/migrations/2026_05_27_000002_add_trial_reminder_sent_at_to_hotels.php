<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            // Timestamp del email recordatorio "tu trial termina en 3 días".
            // Permite que el cron diario no lo envíe más de una vez.
            $table->timestamp('trial_reminder_sent_at')->nullable()->after('demo_expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn('trial_reminder_sent_at');
        });
    }
};
