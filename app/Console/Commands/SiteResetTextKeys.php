<?php

namespace App\Console\Commands;

use App\Models\SiteContent;
use Illuminate\Console\Command;

/**
 * Elimina una o varias claves de texto de TODAS las filas de site_contents,
 * para que la landing vuelva a usar el valor por defecto (config/site-defaults.php).
 *
 * Útil cuando se cambia un texto por defecto pero la base de datos conserva un
 * override viejo (p. ej. una traducción anterior) que lo sigue pisando.
 *
 * Uso:
 *   php artisan site:reset-keys pricing.vat_note pricing.yearly_save
 */
class SiteResetTextKeys extends Command
{
    protected $signature = 'site:reset-keys {keys* : Claves a eliminar de todos los idiomas}';
    protected $description = 'Borra claves de site_contents en todos los idiomas para que vuelvan al texto por defecto';

    public function handle(): int
    {
        $keys = $this->argument('keys');
        $rows = SiteContent::all();
        $totalRemoved = 0;

        foreach ($rows as $row) {
            $data = (array) ($row->data ?? []);
            $removed = 0;
            foreach ($keys as $key) {
                if (array_key_exists($key, $data)) {
                    unset($data[$key]);
                    $removed++;
                }
            }
            if ($removed > 0) {
                $row->data = $data;
                $row->save();
                SiteContent::forgetCache($row->locale);
                $totalRemoved += $removed;
                $this->line("  {$row->locale}: {$removed} clave(s) eliminada(s)");
            }
        }

        $this->info("Hecho. {$totalRemoved} override(s) eliminado(s). Ahora se usa el valor por defecto.");

        return self::SUCCESS;
    }
}
