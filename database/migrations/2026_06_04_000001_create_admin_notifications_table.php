<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Notificaciones internas del panel superadmin (Javier): suscripciones,
 * cancelaciones, renovaciones, cambios fiscales, demos a punto de expirar...
 * Las leídas se purgan automáticamente a los 7 días.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('type', 50)->index();             // subscription_created, demo_expiring, ...
            $table->string('title');
            $table->text('body')->nullable();
            $table->foreignId('hotel_id')->nullable()->constrained('hotels')->nullOnDelete();
            $table->json('data')->nullable();                // contexto extra (plan, importe, etc.)
            $table->string('dedupe_key')->nullable()->index(); // evita duplicar la misma notificación
            $table->timestamp('read_at')->nullable()->index();
            $table->timestamps();

            $table->index(['read_at', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_notifications');
    }
};
