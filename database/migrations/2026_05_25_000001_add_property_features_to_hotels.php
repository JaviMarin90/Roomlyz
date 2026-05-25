<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Añade campos avanzados al modelo Hotel:
 *  - property_type: hotel / villa / apartment / rural (la plantilla se adapta)
 *  - reservation_*: plataforma + URL + texto del botón. El AID se aplica
 *    solo si platform = booking (otras plataformas no tienen affiliate code).
 *  - google_place_id: para integrar reseñas Google
 *  - capacity / bedrooms / beds / bathrooms: relevantes para villas/casas rurales
 *    (en hoteles estos campos son por habitación, ver tabla rooms).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->enum('property_type', ['hotel', 'villa', 'apartment', 'rural'])
                ->default('hotel')
                ->after('nombre');

            // Botón Reservar configurable
            $table->enum('reservation_platform', ['booking', 'airbnb', 'hotelescom', 'expedia', 'vrbo', 'direct', 'other'])
                ->nullable()
                ->after('booking_affiliate_id');
            $table->string('reservation_url', 500)->nullable()->after('reservation_platform');
            $table->string('reservation_button_text', 80)->nullable()->after('reservation_url');

            // Google Places (para reseñas)
            $table->string('google_place_id', 191)->nullable()->after('reservation_button_text');

            // Datos generales del alojamiento (villas / apartamentos)
            $table->unsignedSmallInteger('capacity')->nullable()->after('google_place_id');
            $table->unsignedSmallInteger('bedrooms')->nullable()->after('capacity');
            $table->unsignedSmallInteger('beds')->nullable()->after('bedrooms');
            $table->unsignedSmallInteger('bathrooms')->nullable()->after('beds');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn([
                'property_type',
                'reservation_platform',
                'reservation_url',
                'reservation_button_text',
                'google_place_id',
                'capacity',
                'bedrooms',
                'beds',
                'bathrooms',
            ]);
        });
    }
};
