<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * site_config — configuracion NO traducible de la landing roomlyz.com.
 *
 * Una sola fila (id=1). Guarda en un JSON flexible: logo, favicon, iconos,
 * codigo head/body, imagenes (hero, features, ejemplos, opiniones, prefooter),
 * colores, enlaces sociales, whatsapp/email de contacto, URLs de las demos...
 *
 * Se usa JSON unico para poder anadir campos/pestanas en el futuro sin migrar.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_config', function (Blueprint $table) {
            $table->id();
            $table->json('data')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_config');
    }
};
