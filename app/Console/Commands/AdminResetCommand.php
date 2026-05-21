<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class AdminResetCommand extends Command
{
    protected $signature = 'admin:reset
        {email : Email del admin}
        {--password : Cambiar contraseña}
        {--2fa : Resetear 2FA (forzará nueva configuración en el próximo login)}';

    protected $description = 'Resetea la contraseña o el 2FA de un admin desde la consola';

    public function handle(): int
    {
        $email = $this->argument('email');
        $admin = Admin::where('email', $email)->first();

        if (! $admin) {
            $this->error('No existe ningún admin con email '.$email);

            return self::FAILURE;
        }

        $changed = [];

        if ($this->option('password')) {
            $newPassword = $this->secret('Nueva contraseña (mín. 12 caracteres)');
            if (strlen($newPassword) < 12) {
                $this->error('La contraseña debe tener al menos 12 caracteres.');

                return self::FAILURE;
            }
            $confirm = $this->secret('Confirma la contraseña');
            if ($newPassword !== $confirm) {
                $this->error('Las contraseñas no coinciden.');

                return self::FAILURE;
            }

            $admin->password = Hash::make($newPassword);
            $changed[] = 'contraseña';
        }

        if ($this->option('2fa')) {
            $admin->two_factor_secret = null;
            $admin->two_factor_enabled = false;
            $changed[] = '2FA (deberá configurarse de nuevo en el próximo login)';
        }

        if (empty($changed)) {
            $this->warn('No has especificado --password ni --2fa. Nada que cambiar.');

            return self::SUCCESS;
        }

        $admin->save();

        $this->info('Admin '.$email.' actualizado: '.implode(', ', $changed));

        return self::SUCCESS;
    }
}
