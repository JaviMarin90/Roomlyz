<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomTranslation extends Model
{
    protected $fillable = [
        'room_id', 'idioma',
        'nombre', 'subtitulo', 'descripcion_html',
        'meta_title', 'meta_description',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
