<?php

namespace App\Console\Commands;

use App\Models\Hotel;
use App\Services\AuditService;
use App\Services\HotelPublisher;
use Illuminate\Console\Command;

class HotelPublishCommand extends Command
{
    protected $signature = 'hotel:publish {hotel : UUID o slug del hotel}';

    protected $description = 'Publica un hotel: instala vhost Nginx, emite SSL y recarga (requiere sudoers configurado).';

    public function handle(HotelPublisher $publisher): int
    {
        $identifier = $this->argument('hotel');

        $hotel = Hotel::where('uuid', $identifier)
            ->orWhere('slug', $identifier)
            ->first();

        if (! $hotel) {
            $this->error('No existe ningún hotel con UUID/slug: '.$identifier);

            return self::FAILURE;
        }

        $this->info('Publicando hotel: '.$hotel->nombre.' ('.$hotel->slug.')');

        $result = $publisher->publish($hotel);

        if (! $result->ok) {
            $this->error('Fallo al publicar: '.$result->message);

            return self::FAILURE;
        }

        // Si estaba en demo, lo marcamos como activo
        if ($hotel->estado === 'demo') {
            $hotel->update(['estado' => 'activo']);
        }

        AuditService::log(
            accion: 'hotel.publish',
            hotelId: $hotel->id,
            datosNuevos: ['domain' => $result->domain],
        );

        $this->info('OK: '.$result->message);

        return self::SUCCESS;
    }
}
