<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomTranslation extends Model
{
    protected $fillable = [
        'room_id', 'idioma',
        'nombre', 'subtitulo', 'descripcion_html', 'features',
        'meta_title', 'meta_description',
    ];

    protected $casts = [
        'features' => 'array',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Características normalizadas [{icon, text}] (descarta vacías; máx 12).
     */
    public function featureList(): array
    {
        if (! is_array($this->features)) {
            return [];
        }
        $out = [];
        foreach ($this->features as $f) {
            if (! is_array($f)) {
                continue;
            }
            $text = trim((string) ($f['text'] ?? ''));
            if ($text === '') {
                continue;
            }
            $out[] = ['icon' => (string) ($f['icon'] ?? ''), 'text' => $text];
            if (count($out) >= 12) {
                break;
            }
        }
        return $out;
    }
}
