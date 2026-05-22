<?php

namespace App\Console\Commands;

use App\Models\Hotel;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class HotelCreateUserCommand extends Command
{
    /**
     * Bcrypt cost para usuarios de hotel (CLAUDE.md: 12 rounds para hoteles).
     */
    private const HOTEL_HASH_ROUNDS = 12;

    protected $signature = 'hotel:create-user
        {hotel : UUID o slug del hotel}
        {email : Email del usuario}
        {nombre : Nombre del usuario}
        {--rol=hotel_owner : hotel_owner o hotel_staff}
        {--idioma=es : Idioma del panel (es/it/fr/de/en)}';

    protected $description = 'Crea un usuario para el panel del hotel (panel.roomlyz.com)';

    public function handle(): int
    {
        $hotel = Hotel::where('uuid', $this->argument('hotel'))
            ->orWhere('slug', $this->argument('hotel'))
            ->first();

        if (! $hotel) {
            $this->error('No existe hotel con UUID/slug: '.$this->argument('hotel'));
            return self::FAILURE;
        }

        $email = strtolower(trim($this->argument('email')));
        $nombre = trim($this->argument('nombre'));
        $rol = $this->option('rol');
        $idioma = $this->option('idioma');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email inválido.');
            return self::FAILURE;
        }

        if (! in_array($rol, ['hotel_owner', 'hotel_staff'], true)) {
            $this->error('Rol inválido. Debe ser hotel_owner o hotel_staff.');
            return self::FAILURE;
        }

        if (! in_array($idioma, ['es', 'it', 'fr', 'de', 'en'], true)) {
            $this->error('Idioma inválido. Debe ser es, it, fr, de o en.');
            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('Ya existe un usuario con ese email.');
            return self::FAILURE;
        }

        // Genera contraseña aleatoria 16 chars (mezcla mayus, minus, números, símbolos)
        $password = $this->generateStrongPassword(16);

        $user = User::create([
            'uuid' => (string) Str::uuid(),
            'hotel_id' => $hotel->id,
            'nombre' => $nombre,
            'email' => $email,
            'password' => Hash::make($password, ['rounds' => self::HOTEL_HASH_ROUNDS]),
            'rol' => $rol,
            'idioma_panel' => $idioma,
            'activo' => true,
        ]);

        AuditService::log(
            accion: 'hotel_user.create',
            hotelId: $hotel->id,
            datosNuevos: ['email' => $email, 'rol' => $rol, 'nombre' => $nombre],
        );

        $this->info('');
        $this->info('Usuario creado correctamente:');
        $this->info('  Hotel:      '.$hotel->nombre.' ('.$hotel->slug.')');
        $this->info('  Nombre:     '.$nombre);
        $this->info('  Email:      '.$email);
        $this->info('  Contraseña: '.$password);
        $this->info('  Rol:        '.$rol);
        $this->info('');
        $this->warn('Pasa la contraseña por canal seguro (Signal, WhatsApp cifrado, llamada). NO por email ni Slack.');
        $this->warn('El usuario podrá entrar en https://panel.'.config('roomlyz.base_domain'));

        return self::SUCCESS;
    }

    /**
     * Genera una contraseña aleatoria mezclando los 4 grupos de caracteres
     * requeridos por la política de Roomlyz.
     */
    private function generateStrongPassword(int $length): string
    {
        $lower = 'abcdefghijklmnopqrstuvwxyz';
        $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $digits = '0123456789';
        $symbols = '!@#$%&*()-_=+[]';
        $all = $lower.$upper.$digits.$symbols;

        // Garantiza al menos 1 de cada grupo
        $password = [
            $lower[random_int(0, strlen($lower) - 1)],
            $upper[random_int(0, strlen($upper) - 1)],
            $digits[random_int(0, strlen($digits) - 1)],
            $symbols[random_int(0, strlen($symbols) - 1)],
        ];
        for ($i = 4; $i < $length; $i++) {
            $password[] = $all[random_int(0, strlen($all) - 1)];
        }
        // Mezcla para que el orden no sea predecible
        shuffle($password);

        return implode('', $password);
    }
}
