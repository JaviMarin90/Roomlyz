<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotel_content', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained('hotels')->cascadeOnDelete();
            $table->enum('plan', ['basic', 'standard', 'premium']);
            $table->string('idioma', 5);
            $table->string('hero_titulo', 200);
            $table->string('hero_subtitulo', 300)->nullable();
            $table->text('descripcion')->nullable();
            $table->string('booking_url', 500)->nullable();
            $table->json('servicios')->nullable();
            $table->json('galeria_fotos')->nullable();
            $table->string('color_primario', 7)->default('#1a3c5e');
            $table->string('color_acento', 7)->default('#c9a84c');
            $table->string('meta_title', 70)->nullable();
            $table->string('meta_description', 160)->nullable();
            $table->json('schema_markup')->nullable();
            $table->string('direccion', 255)->nullable();
            $table->string('ciudad', 100)->nullable();
            $table->string('codigo_postal', 20)->nullable();
            $table->decimal('latitud', 10, 7)->nullable();
            $table->decimal('longitud', 10, 7)->nullable();
            $table->boolean('publicado')->default(false);
            $table->timestamps();

            $table->unique(['hotel_id', 'plan', 'idioma']);
            $table->index('publicado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotel_content');
    }
};
