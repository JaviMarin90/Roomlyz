<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sistema de analytics propio "Roomlyz Stats".
 *
 * - analytics_events: cada visita / clic. NO se guarda IP cruda.
 *   visitor_hash = sha256(ip + ua + day + APP_KEY) → irreversible y rota cada día,
 *   pero permite agrupar visitas del mismo navegador en el mismo día (uniques).
 *
 * - analytics_daily_stats: agregados pre-calculados por día y por hotel
 *   (se rellena con el comando analytics:aggregate cada noche).
 *   Acelera enormemente los queries del dashboard al evitar GROUP BY sobre
 *   millones de filas de events.
 *
 * hotel_id NULL = analytics de la web pública de Roomlyz (www.roomlyz.com).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analytics_events', function (Blueprint $table) {
            $table->id();

            // hotel_id NULL = evento en la propia marketing site roomlyz.com
            $table->foreignId('hotel_id')->nullable()->constrained('hotels')->cascadeOnDelete();

            $table->enum('event_type', [
                'pageview',
                'booking_click',
                'phone_click',
                'email_click',
                'whatsapp_click',
            ]);

            // Página: path normalizado, sin query string
            $table->string('path', 191)->nullable();
            $table->string('locale', 5)->nullable();
            $table->enum('plan', ['basic', 'premium'])->nullable();

            // Geolocalización (de GeoIP, NUNCA la IP cruda)
            $table->string('country_code', 2)->nullable();
            $table->string('city', 80)->nullable();

            // Referrer: solo el host (no la URL completa, por privacy + tamaño)
            $table->string('referrer_host', 191)->nullable();
            $table->enum('referrer_type', ['direct', 'search', 'social', 'other'])->nullable();

            // User agent parseado (no se guarda el UA completo, solo categorías)
            $table->enum('device_type', ['mobile', 'desktop', 'tablet', 'bot', 'unknown'])->default('unknown');
            $table->string('browser', 30)->nullable();
            $table->string('os', 30)->nullable();

            // Hash irreversible del visitante (rota cada día)
            $table->string('visitor_hash', 64)->index();

            $table->timestamp('created_at')->useCurrent();

            // Índices para los queries más frecuentes del dashboard
            $table->index(['hotel_id', 'created_at']);
            $table->index(['event_type', 'created_at']);
            $table->index(['country_code', 'created_at']);
        });

        Schema::create('analytics_daily_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->nullable()->constrained('hotels')->cascadeOnDelete();
            $table->date('date');

            // Contadores agregados del día
            $table->unsignedInteger('pageviews')->default(0);
            $table->unsignedInteger('uniques')->default(0);
            $table->unsignedInteger('booking_clicks')->default(0);
            $table->unsignedInteger('phone_clicks')->default(0);
            $table->unsignedInteger('email_clicks')->default(0);
            $table->unsignedInteger('whatsapp_clicks')->default(0);

            $table->timestamps();

            $table->unique(['hotel_id', 'date']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_daily_stats');
        Schema::dropIfExists('analytics_events');
    }
};
