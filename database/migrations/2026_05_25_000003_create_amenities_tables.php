<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Catálogo maestro de amenities (servicios) inspirado en Airbnb.
 *
 * amenities: catálogo cerrado mantenido por nosotros, con icono SVG inline
 *   y categoría (vistas, baño, cocina, exterior, seguridad, etc).
 *   Los labels se traducen a los 5 idiomas en amenity_translations.
 *
 * hotel_amenity: pivot many-to-many. Permite añadir 'nota' libre del hotel
 *   (ej: 'Disponible mayo-septiembre' en la piscina).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amenities', function (Blueprint $table) {
            $table->id();

            // Slug único por amenity: 'wifi', 'private_pool', 'air_conditioning', etc.
            $table->string('slug', 80)->unique();

            // Categoría (slug): 'views', 'bathroom', 'bedroom', 'kitchen', 'outdoor', 'safety', etc.
            $table->string('category', 40)->index();

            // Icono SVG inline (path d="..." simplificado, se inyecta en <svg>)
            $table->text('icon_svg')->nullable();

            // Orden dentro de la categoría
            $table->unsignedSmallInteger('orden')->default(0);

            $table->boolean('activo')->default(true);

            $table->timestamps();
        });

        Schema::create('amenity_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('amenity_id')->constrained('amenities')->cascadeOnDelete();
            $table->string('idioma', 5);

            $table->string('label', 150);

            $table->unique(['amenity_id', 'idioma']);
        });

        Schema::create('amenity_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40)->unique();
            $table->unsignedSmallInteger('orden')->default(0);
            $table->text('icon_svg')->nullable();
        });

        Schema::create('amenity_category_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('amenity_category_id')->constrained('amenity_categories')->cascadeOnDelete();
            $table->string('idioma', 5);
            $table->string('label', 100);

            $table->unique(['amenity_category_id', 'idioma']);
        });

        Schema::create('hotel_amenity', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained('hotels')->cascadeOnDelete();
            $table->foreignId('amenity_id')->constrained('amenities')->cascadeOnDelete();

            // Nota libre del hotel: 'Disponible mayo-septiembre', 'Solo bajo solicitud'…
            // Se guarda traducida en hotel_amenity_notes (idiomas separados).
            $table->boolean('disponible')->default(true); // false = "NO incluido" (como Airbnb)

            $table->unsignedSmallInteger('orden')->default(0);

            $table->timestamps();

            $table->unique(['hotel_id', 'amenity_id']);
        });

        Schema::create('hotel_amenity_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_amenity_id')->constrained('hotel_amenity')->cascadeOnDelete();
            $table->string('idioma', 5);
            $table->string('nota', 300)->nullable();

            $table->unique(['hotel_amenity_id', 'idioma']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotel_amenity_notes');
        Schema::dropIfExists('hotel_amenity');
        Schema::dropIfExists('amenity_category_translations');
        Schema::dropIfExists('amenity_categories');
        Schema::dropIfExists('amenity_translations');
        Schema::dropIfExists('amenities');
    }
};
