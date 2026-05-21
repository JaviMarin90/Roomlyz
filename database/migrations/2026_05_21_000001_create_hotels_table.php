<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('slug', 60)->unique();
            $table->string('nombre', 150);
            $table->text('email_contacto')->nullable(); // encrypted
            $table->text('telefono')->nullable();        // encrypted
            $table->string('dominio_original', 255)->nullable();
            // Dominio donde vive la demo (controlado por Javier — comprado en Porkbun).
            // Las URLs públicas son: basic.{dominio_demo}, standard.{dominio_demo}, premium.{dominio_demo}.
            $table->string('dominio_demo', 255)->nullable()->unique();
            $table->string('dominio_custom', 255)->nullable()->unique();
            $table->enum('plan_activo', ['none', 'basic', 'standard', 'premium'])->default('none');
            $table->enum('estado', ['demo', 'activo', 'suspendido', 'inactivo'])->default('demo');
            $table->string('stripe_customer_id', 60)->nullable()->unique();
            $table->text('notas_internas')->nullable();
            $table->string('idioma_default', 5)->default('it');
            $table->string('pais', 5)->default('IT');
            $table->timestamp('demo_expires_at')->nullable();
            $table->timestamp('gdpr_consent_at')->nullable();
            $table->string('gdpr_consent_ip', 45)->nullable();
            $table->timestamps();

            $table->index('estado');
            $table->index('plan_activo');
            $table->index('demo_expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
