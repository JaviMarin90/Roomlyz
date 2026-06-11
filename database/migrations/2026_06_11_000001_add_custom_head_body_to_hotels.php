<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            // Código/scripts inyectados en la web del hotel (solo lo edita el admin).
            $table->text('custom_head')->nullable();   // antes de </head>
            $table->text('custom_body')->nullable();   // antes de </body>
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn(['custom_head', 'custom_body']);
        });
    }
};
