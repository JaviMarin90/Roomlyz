<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            // 'monthly' o 'yearly'. Lo determinamos por el price_id usado en el checkout
            // y lo guardamos también en el metadata de la subscription de Stripe.
            $table->enum('plan_interval', ['monthly', 'yearly'])->default('monthly')->after('plan');
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn('plan_interval');
        });
    }
};
