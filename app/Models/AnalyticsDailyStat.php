<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnalyticsDailyStat extends Model
{
    protected $fillable = [
        'hotel_id',
        'date',
        'pageviews',
        'uniques',
        'booking_clicks',
        'phone_clicks',
        'email_clicks',
        'whatsapp_clicks',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }
}
