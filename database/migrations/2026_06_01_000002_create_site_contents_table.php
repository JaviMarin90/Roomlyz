<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * site_contents — textos TRADUCIBLES de la landing roomlyz.com.
 *
 * Una fila por idioma (es/it/fr/de/en/nl/pt). El campo `data` es un mapa plano
 * clave => texto (ej: 'hero.h1' => '...'). La fila 'es' es el master; el resto
 * se rellena con el boton "Traducir todos" (OpenAI) y puede editarse a mano.
 *
 * En publico, si falta una clave en el idioma X se cae a 'es' y, en ultimo
 * termino, al default de config/site-defaults.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_contents', function (Blueprint $table) {
            $table->id();
            $table->string('locale', 5)->unique();
            $table->json('data')->nullable();
            $table->boolean('published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_contents');
    }
};
