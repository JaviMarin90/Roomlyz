<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Amenity extends Model
{
    protected $fillable = ['slug', 'category', 'icon_svg', 'orden', 'activo'];

    protected $casts = ['activo' => 'boolean'];

    public function translations(): HasMany
    {
        return $this->hasMany(AmenityTranslation::class);
    }

    public function label(string $idioma): string
    {
        $tr = $this->translations->firstWhere('idioma', $idioma);
        return $tr?->label ?? $this->translations->firstWhere('idioma', 'en')?->label ?? $this->slug;
    }

    public function hotels(): BelongsToMany
    {
        return $this->belongsToMany(Hotel::class, 'hotel_amenity')
            ->withPivot('disponible', 'orden')
            ->withTimestamps();
    }
}
