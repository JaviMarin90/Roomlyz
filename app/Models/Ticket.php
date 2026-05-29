<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'hotel_id',
        'user_id',
        'subject',
        'estado',
        'last_message_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    /**
     * Lista cerrada de estados del ticket. Permite ofrecerlos en formularios
     * sin tener que repetir el enum en mil sitios.
     */
    public const ESTADOS = ['abierto', 'resuelto', 'sin_resolver'];

    public const ESTADO_LABELS = [
        'abierto' => 'Abierto',
        'resuelto' => 'Resuelto',
        'sin_resolver' => 'Sin resolver',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $ticket) {
            if (empty($ticket->uuid)) {
                $ticket->uuid = (string) Str::uuid();
            }
            if (empty($ticket->last_message_at)) {
                $ticket->last_message_at = now();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TicketMessage::class)->orderBy('created_at');
    }

    public function estadoLabel(): string
    {
        return self::ESTADO_LABELS[$this->estado] ?? $this->estado;
    }
}
