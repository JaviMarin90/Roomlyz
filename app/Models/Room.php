<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'hotel_id', 'slug', 'orden',
        'capacity', 'beds', 'bathrooms', 'area_m2',
        'photos', 'reservation_url', 'publicado',
    ];

    protected $casts = [
        'photos' => 'array',
        'publicado' => 'boolean',
    ];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(RoomTranslation::class);
    }

    public function translation(string $idioma): ?RoomTranslation
    {
        return $this->translations->firstWhere('idioma', $idioma);
    }
}
