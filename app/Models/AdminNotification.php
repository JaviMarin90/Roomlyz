<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Notificación interna del panel superadmin. Ver AdminNotificationService.
 */
class AdminNotification extends Model
{
    protected $fillable = [
        'type', 'title', 'body', 'hotel_id', 'data', 'dedupe_key', 'read_at', 'scheduled_for',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'read_at' => 'datetime',
            'scheduled_for' => 'datetime',
        ];
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    /** Ya visible: sin programar o cuya hora programada ya ha llegado. */
    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('scheduled_for')->orWhere('scheduled_for', '<=', now());
        });
    }

    /** Recordatorio programado que todavía no ha saltado (fecha/hora futura). */
    public function scopeScheduled($query)
    {
        return $query->whereNotNull('scheduled_for')->where('scheduled_for', '>', now());
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    public function isScheduled(): bool
    {
        return $this->scheduled_for !== null && $this->scheduled_for->isFuture();
    }
}
