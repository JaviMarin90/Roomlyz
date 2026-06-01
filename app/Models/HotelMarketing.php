<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotelMarketing extends Model
{
    protected $table = 'hotel_marketing';

    protected $fillable = [
        'hotel_id',
        'input_lang',
        'output_lang',
        'fields',
        'steps',
    ];

    protected $casts = [
        'fields' => 'array',
        'steps' => 'array',
    ];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }
}
