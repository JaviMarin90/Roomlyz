<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AmenityCategory extends Model
{
    public $timestamps = false;

    protected $fillable = ['slug', 'orden', 'icon_svg'];

    public function translations(): HasMany
    {
        return $this->hasMany(AmenityCategoryTranslation::class);
    }

    public function label(string $idioma): string
    {
        $tr = $this->translations->firstWhere('idioma', $idioma);
        return $tr?->label ?? $this->translations->firstWhere('idioma', 'en')?->label ?? $this->slug;
    }
}
