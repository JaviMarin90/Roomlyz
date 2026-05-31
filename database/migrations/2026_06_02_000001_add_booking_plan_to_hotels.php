<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Anade el plan 'booking' (Solo Booking, gratis) al enum plan_activo.
     * Es un plan sin coste: NO cuenta como MRR (el dashboard ya filtra basic/premium).
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE hotels MODIFY plan_activo ENUM('none','basic','standard','premium','booking') NOT NULL DEFAULT 'none'");
    }

    public function down(): void
    {
        // Antes de revertir, devolvemos cualquier hotel 'booking' a 'none' para no perder filas.
        DB::table('hotels')->where('plan_activo', 'booking')->update(['plan_activo' => 'none']);
        DB::statement("ALTER TABLE hotels MODIFY plan_activo ENUM('none','basic','standard','premium') NOT NULL DEFAULT 'none'");
    }
};
