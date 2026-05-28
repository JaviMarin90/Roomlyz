<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Secciones nuevas de la web básica, traducibles por idioma:
 *  - services_title : título de la sección de características/servicios.
 *  - faq            : preguntas frecuentes [{q, a}] (hasta 10).
 *  - faq_title      : título de la sección de preguntas frecuentes.
 *  - contact_title  : título de la sección de contacto.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->string('services_title', 150)->nullable()->after('features');
            $table->json('faq')->nullable()->after('services_title');
            $table->string('faq_title', 150)->nullable()->after('faq');
            $table->string('contact_title', 150)->nullable()->after('faq_title');
        });
    }

    public function down(): void
    {
        Schema::table('hotel_content', function (Blueprint $table) {
            $table->dropColumn(['services_title', 'faq', 'faq_title', 'contact_title']);
        });
    }
};
