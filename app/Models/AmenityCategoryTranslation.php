<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AmenityCategoryTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = ['amenity_category_id', 'idioma', 'label'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(AmenityCategory::class);
    }
}
