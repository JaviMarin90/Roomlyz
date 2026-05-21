<?php

namespace App\Services;

use App\Models\Hotel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class HotelPublisher
{
    /** Disco de staging para configs antes de moverlas a /etc/nginx (vía sudo). */
    private const STAGING_DISK = 'local';

    /** Ruta absoluta al script bash con sudoers configurado en el servidor. */
    private const PUBLISH_SCRIPT = '/usr/local/sbin/roomlyz-publish-hotel';

    /** Timeout (segundos) para certbot. Puede tardar bastante por DNS y rate limits. */
    private const PROCESS_TIMEOUT = 120;

    public function publish(Hotel $hotel): PublishResult
    {
        $domain = $this->resolvePublishDomain($hotel);
        if (! $domain) {
            return PublishResult::failure('El hotel no tiene dominio_custom ni dominio_demo configurado.');
        }

        if (! $this->hasAtLeastOnePublishedContent($hotel)) {
            return PublishResult::failure('No hay ningún contenido marcado como publicado en este hotel.');
        }

        // 1) Generar las dos configs (pre-SSL y final) y guardarlas en staging
        try {
            $stagingPaths = $this->writeStagingConfigs($hotel, $domain);
        } catch (\Throwable $e) {
            Log::error('Roomlyz publisher: error escribiendo staging', ['hotel' => $hotel->id, 'err' => $e->getMessage()]);
            return PublishResult::failure('Error generando la configuración Nginx: '.$e->getMessage());
        }

        // 2) Invocar al script bash via sudo (debe estar en sudoers como NOPASSWD para www-data)
        try {
            $output = $this->runPublishScript($hotel, $domain, $stagingPaths);
        } catch (ProcessFailedException $e) {
            Log::error('Roomlyz publisher: script falló', [
                'hotel' => $hotel->id,
                'exit_code' => $e->getProcess()->getExitCode(),
                'stderr' => $e->getProcess()->getErrorOutput(),
                'stdout' => $e->getProcess()->getOutput(),
            ]);
            return PublishResult::failure('Fallo al publicar: '.trim($e->getProcess()->getErrorOutput() ?: $e->getProcess()->getOutput()));
        } catch (\Throwable $e) {
            Log::error('Roomlyz publisher: error inesperado', ['hotel' => $hotel->id, 'err' => $e->getMessage()]);
            return PublishResult::failure('Error inesperado: '.$e->getMessage());
        }

        return PublishResult::success($output, $domain);
    }

    private function resolvePublishDomain(Hotel $hotel): ?string
    {
        return $hotel->dominio_custom
            ?: $hotel->dominio_demo
            ?: null;
    }

    private function hasAtLeastOnePublishedContent(Hotel $hotel): bool
    {
        return $hotel->contents()->where('publicado', true)->exists();
    }

    /**
     * @return array{http: string, full: string} paths absolutos en disco local de staging
     */
    private function writeStagingConfigs(Hotel $hotel, string $domain): array
    {
        $httpConf = View::make('nginx.hotel-vhost-http', ['hotel' => $hotel, 'domain' => $domain])->render();
        $fullConf = View::make('nginx.hotel-vhost', ['hotel' => $hotel, 'domain' => $domain])->render();

        $stagingRel = 'roomlyz-publish/'.$hotel->slug;

        Storage::disk(self::STAGING_DISK)->put($stagingRel.'/pre-ssl.conf', $httpConf);
        Storage::disk(self::STAGING_DISK)->put($stagingRel.'/full.conf', $fullConf);

        return [
            'http' => Storage::disk(self::STAGING_DISK)->path($stagingRel.'/pre-ssl.conf'),
            'full' => Storage::disk(self::STAGING_DISK)->path($stagingRel.'/full.conf'),
        ];
    }

    /**
     * Ejecuta el script con argumentos posicionales (validados por el script).
     */
    private function runPublishScript(Hotel $hotel, string $domain, array $stagingPaths): string
    {
        $email = (string) config('roomlyz.superadmin_email');

        // Argumentos fijos en posiciones — el script bash los valida con regex.
        $process = new Process([
            'sudo', '-n', self::PUBLISH_SCRIPT,
            $hotel->slug,        // 1: identificador (a-z0-9-)
            $domain,             // 2: dominio raíz del hotel (sin protocolo)
            $stagingPaths['http'], // 3: ruta al http-only conf
            $stagingPaths['full'], // 4: ruta al full conf
            $email,              // 5: email para certbot
        ]);

        $process->setTimeout(self::PROCESS_TIMEOUT);
        $process->mustRun();

        return $process->getOutput();
    }
}
