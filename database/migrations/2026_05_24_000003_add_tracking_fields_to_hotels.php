<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tracking opcional por hotel: si está rellenado, sobreescribe el valor global
 * configurado en /ajustes. Si está vacío, se hereda el global.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->string('google_analytics_id', 40)->nullable()->after('contact_phone');
            $table->string('booking_affiliate_id', 40)->nullable()->after('google_analytics_id');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn(['google_analytics_id', 'booking_affiliate_id']);
        });
    }
};
