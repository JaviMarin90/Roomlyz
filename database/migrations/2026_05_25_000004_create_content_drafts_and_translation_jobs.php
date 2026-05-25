<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Workflow de aprobación + cola de traducción.
 *
 * content_drafts:
 *   Cuando un propietario edita, en lugar de tocar la fila publicada,
 *   se guarda un "draft" con los cambios propuestos. El admin (Javier)
 *   ve la lista de drafts pendientes en su panel, hace diff visual y
 *   aprueba/rechaza.
 *
 *   subject_type/subject_id: polimórfico (apunta a HotelContent, Room, etc.)
 *   payload_json: snapshot completo del estado propuesto
 *
 * translation_jobs:
 *   Cuando se aprueba un cambio en idioma X, se encolan jobs para
 *   traducir el contenido a los demás idiomas (via OpenAI API).
 *   Procesado por un worker / cron.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_drafts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained('hotels')->cascadeOnDelete();

            // Quién propuso el cambio
            $table->foreignId('proposed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('proposed_by_admin_id')->nullable()->constrained('admins')->nullOnDelete();

            // Tipo de entidad: 'hotel' / 'hotel_content' / 'room' / 'room_translation' / 'amenity'
            $table->string('subject_type', 40);
            // ID de la entidad afectada (null si es 'create')
            $table->unsignedBigInteger('subject_id')->nullable();

            // 'create' / 'update' / 'delete'
            $table->enum('action', ['create', 'update', 'delete'])->default('update');

            // Snapshot completo del estado propuesto (JSON)
            $table->json('payload_json');

            // Snapshot del estado anterior (para mostrar diff)
            $table->json('previous_json')->nullable();

            // Estado workflow
            $table->enum('status', ['pending', 'approved', 'rejected', 'auto_published'])
                ->default('pending')
                ->index();

            // Resolución
            $table->foreignId('reviewed_by_admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('rejection_reason', 500)->nullable();

            $table->timestamps();

            $table->index(['hotel_id', 'status']);
            $table->index(['subject_type', 'subject_id']);
        });

        Schema::create('translation_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained('hotels')->cascadeOnDelete();

            // Origen
            $table->string('source_type', 40);    // 'hotel_content' / 'room_translation' / 'amenity_note'
            $table->unsignedBigInteger('source_id');
            $table->string('source_locale', 5);

            // Destino
            $table->string('target_locale', 5);

            // Campos a traducir (lista de keys o JSON con campos+textos)
            $table->json('fields_json');

            $table->enum('status', ['pending', 'running', 'done', 'failed'])
                ->default('pending')
                ->index();

            $table->unsignedTinyInteger('attempts')->default(0);
            $table->text('last_error')->nullable();
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('translation_jobs');
        Schema::dropIfExists('content_drafts');
    }
};
