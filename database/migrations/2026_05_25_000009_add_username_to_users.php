<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Dominio del hotel — es lo que el propietario usa para hacer login.
            $table->string('username', 191)->nullable()->after('email');
        });

        // Backfill: username = dominio_custom o dominio_demo del hotel
        $rows = DB::table('users')
            ->join('hotels', 'users.hotel_id', '=', 'hotels.id')
            ->select('users.id as uid', 'hotels.dominio_custom', 'hotels.dominio_demo')
            ->get();

        foreach ($rows as $row) {
            $domain = $row->dominio_custom ?: $row->dominio_demo;
            if (! $domain) continue;
            DB::table('users')->where('id', $row->uid)->update([
                'username' => strtolower(trim($domain)),
            ]);
        }

        // Una vez backfill, lo hacemos único
        Schema::table('users', function (Blueprint $table) {
            $table->unique('username');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
