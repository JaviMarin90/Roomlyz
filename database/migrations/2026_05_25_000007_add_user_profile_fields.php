<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Cambio email pendiente de verificación
            $table->string('pending_email', 191)->nullable()->after('email');
            $table->string('email_change_token', 191)->nullable()->after('pending_email');
            $table->timestamp('email_change_sent_at')->nullable()->after('email_change_token');

            // Borrado lógico solicitado por el usuario (GDPR)
            $table->timestamp('deletion_requested_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['pending_email', 'email_change_token', 'email_change_sent_at', 'deletion_requested_at']);
        });
    }
};
