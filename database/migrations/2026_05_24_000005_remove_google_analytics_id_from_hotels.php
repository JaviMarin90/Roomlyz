<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Quitamos Google Analytics ID (de hoteles y de settings globales).
 * Roomlyz tiene su propio sistema de analytics interno (tablas analytics_*).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            if (Schema::hasColumn('hotels', 'google_analytics_id')) {
                $table->dropColumn('google_analytics_id');
            }
        });

        // Limpiar el setting global si existe
        DB::table('settings')->where('key', 'google_analytics_id')->delete();
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            if (! Schema::hasColumn('hotels', 'google_analytics_id')) {
                $table->string('google_analytics_id', 40)->nullable()->after('contact_phone');
            }
        });
    }
};
