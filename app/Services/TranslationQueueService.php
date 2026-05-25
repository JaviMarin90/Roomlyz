<?php

namespace App\Services;

use App\Models\Hotel;
use App\Models\TranslationJob;

/**
 * Encola jobs de traducción a todos los idiomas habilitados del hotel
 * cuando se aprueba/guarda contenido en el idioma source.
 */
class TranslationQueueService
{
    public function enqueueHotelContent(Hotel $hotel, string $plan, string $sourceLocale): int
    {
        $targets = $this->targetsFor($hotel, $sourceLocale);
        $count = 0;
        foreach ($targets as $target) {
            TranslationJob::updateOrCreate(
                [
                    'hotel_id' => $hotel->id,
                    'source_type' => 'hotel_content',
                    'source_id' => 0,
                    'source_locale' => $sourceLocale,
                    'target_locale' => $target,
                ],
                [
                    'fields_json' => ['plan' => $plan],
                    'status' => 'pending',
                    'attempts' => 0,
                    'last_error' => null,
                ]
            );
            $count++;
        }
        return $count;
    }

    public function enqueueRoomTranslation(Hotel $hotel, int $roomId, string $sourceLocale): int
    {
        $targets = $this->targetsFor($hotel, $sourceLocale);
        $count = 0;
        foreach ($targets as $target) {
            TranslationJob::updateOrCreate(
                [
                    'hotel_id' => $hotel->id,
                    'source_type' => 'room_translation',
                    'source_id' => $roomId,
                    'source_locale' => $sourceLocale,
                    'target_locale' => $target,
                ],
                [
                    'fields_json' => [],
                    'status' => 'pending',
                    'attempts' => 0,
                    'last_error' => null,
                ]
            );
            $count++;
        }
        return $count;
    }

    private function targetsFor(Hotel $hotel, string $sourceLocale): array
    {
        $enabled = is_array($hotel->languages_enabled) && ! empty($hotel->languages_enabled)
            ? $hotel->languages_enabled
            : array_keys(config('roomlyz.locales'));
        return array_values(array_filter($enabled, fn ($l) => $l !== $sourceLocale));
    }
}
