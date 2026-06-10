<?php

namespace App\Console\Commands;

use App\Models\HotelContent;
use App\Models\RoomTranslation;
use App\Models\TranslationJob;
use App\Services\OpenAiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Procesa la cola translation_jobs traduciendo contenido vía OpenAI.
 *
 * Tipos de source_type soportados:
 *   - hotel_content     → traduce campos: hero_titulo, hero_subtitulo, descripcion, meta_title, meta_description
 *   - room_translation  → traduce campos: nombre, subtitulo, descripcion_html
 *
 * Se programa cada minuto (schedule) y procesa hasta --limit jobs por ejecución.
 */
class ProcessTranslationJobs extends Command
{
    protected $signature = 'translate:process {--limit=5 : Jobs por ejecución}';
    protected $description = 'Procesa la cola translation_jobs traduciendo con OpenAI';

    public function handle(OpenAiService $openai): int
    {
        if (! $openai->isConfigured()) {
            $this->warn('OpenAI no configurado (OPENAI_API_KEY vacío). Saltando.');
            return self::SUCCESS;
        }

        $limit = max(1, (int) $this->option('limit'));
        $jobs = TranslationJob::where('status', 'pending')
            ->where('attempts', '<', 3)
            ->orderBy('created_at')
            ->limit($limit)
            ->get();

        if ($jobs->isEmpty()) {
            $this->line('No hay jobs pendientes.');
            return self::SUCCESS;
        }

        foreach ($jobs as $job) {
            $this->processOne($job, $openai);
        }

        return self::SUCCESS;
    }

    private function processOne(TranslationJob $job, OpenAiService $openai): void
    {
        $job->update(['status' => 'running', 'attempts' => $job->attempts + 1]);
        $this->line("Procesando job #{$job->id}: {$job->source_type} #{$job->source_id} → {$job->target_locale}");

        try {
            match ($job->source_type) {
                'hotel_content' => $this->translateHotelContent($job, $openai),
                'room_translation' => $this->translateRoomTranslation($job, $openai),
                default => throw new \RuntimeException("source_type desconocido: {$job->source_type}"),
            };

            $job->update([
                'status' => 'done',
                'processed_at' => now(),
                'last_error' => null,
            ]);
            $this->info("  → OK");
        } catch (\Throwable $e) {
            Log::warning('Translation job failed', ['job' => $job->id, 'err' => $e->getMessage()]);
            $job->update([
                'status' => $job->attempts >= 3 ? 'failed' : 'pending',
                'last_error' => mb_substr($e->getMessage(), 0, 1000),
            ]);
            $this->error("  → Error: ".$e->getMessage());
        }
    }

    private function translateHotelContent(TranslationJob $job, OpenAiService $openai): void
    {
        $source = HotelContent::where('hotel_id', $job->hotel_id)
            ->where('plan', $job->fields_json['plan'] ?? 'premium')
            ->where('idioma', $job->source_locale)
            ->first();
        if (! $source) throw new \RuntimeException('HotelContent source no encontrado');

        $fields = ['hero_titulo', 'hero_subtitulo', 'descripcion', 'meta_title', 'meta_description', 'restaurante_descripcion', 'restaurante_carta_label'];
        $translated = [];
        foreach ($fields as $f) {
            $value = $source->{$f};
            if (! $value) continue;
            $translated[$f] = $openai->translate((string) $value, $job->source_locale, $job->target_locale);
        }

        // Características (hero_features / features): traducimos el texto de cada
        // item y mantenemos el icono tal cual.
        foreach (['hero_features', 'features'] as $listField) {
            $list = $source->{$listField};
            if (! is_array($list) || empty($list)) continue;
            $items = [];
            foreach ($list as $item) {
                if (! is_array($item)) continue;
                $text = trim((string) ($item['text'] ?? ''));
                $items[] = [
                    'icon' => $item['icon'] ?? null,
                    'text' => $text !== '' ? $openai->translate($text, $job->source_locale, $job->target_locale) : '',
                ];
            }
            $translated[$listField] = $items;
        }

        // Crea/actualiza el target manteniendo campos compartidos (galería, colores, lat/lng, etc.)
        $shared = $source->only([
            'galeria_fotos', 'color_primario', 'color_acento', 'schema_markup', 'restaurant_info',
            'direccion', 'ciudad', 'codigo_postal', 'latitud', 'longitud', 'booking_url', 'servicios',
        ]);

        HotelContent::updateOrCreate(
            [
                'hotel_id' => $job->hotel_id,
                'plan' => $job->fields_json['plan'] ?? 'premium',
                'idioma' => $job->target_locale,
            ],
            array_merge($shared, $translated, ['publicado' => true])
        );
    }

    private function translateRoomTranslation(TranslationJob $job, OpenAiService $openai): void
    {
        $source = RoomTranslation::where('room_id', $job->source_id)
            ->where('idioma', $job->source_locale)
            ->first();
        if (! $source) throw new \RuntimeException('RoomTranslation source no encontrada');

        $fields = ['nombre', 'subtitulo', 'descripcion_html'];
        $translated = [];
        foreach ($fields as $f) {
            $value = $source->{$f};
            if (! $value) continue;
            $translated[$f] = $openai->translate((string) $value, $job->source_locale, $job->target_locale);
        }

        if (empty($translated['nombre'])) {
            throw new \RuntimeException('Traducción vacía');
        }

        RoomTranslation::updateOrCreate(
            ['room_id' => $job->source_id, 'idioma' => $job->target_locale],
            $translated,
        );
    }
}
