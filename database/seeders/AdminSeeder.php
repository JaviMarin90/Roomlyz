<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::firstOrCreate(
            ['email' => config('roomlyz.superadmin_email')],
            [
                'nombre' => 'Javier Marín',
                // Password temporal: hay que cambiarla en el primer login
                'password' => Hash::make('ChangeMeRoomlyz2026!'),
                'two_factor_enabled' => false,
                'activo' => true,
            ]
        );

        $this->command->info('  Admin creado: '.config('roomlyz.superadmin_email').'  (password temporal: ChangeMeRoomlyz2026!)');
        $this->command->warn('  CAMBIA LA CONTRASEÑA EN EL PRIMER LOGIN Y ACTIVA 2FA.');
    }
}
