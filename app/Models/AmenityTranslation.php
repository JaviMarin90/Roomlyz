<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AmenityTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = ['amenity_id', 'idioma', 'label'];

    public function amenity(): BelongsTo
    {
        return $this->belongsTo(Amenity::class);
    }
}
