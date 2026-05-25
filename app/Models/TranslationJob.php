<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TranslationJob extends Model
{
    protected $fillable = [
        'hotel_id',
        'source_type', 'source_id', 'source_locale',
        'target_locale',
        'fields_json',
        'status', 'attempts', 'last_error', 'processed_at',
    ];

    protected $casts = [
        'fields_json' => 'array',
        'processed_at' => 'datetime',
    ];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }
}
