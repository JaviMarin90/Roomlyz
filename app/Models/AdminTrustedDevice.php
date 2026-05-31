<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Dispositivo de confianza del 2FA del admin (ver TrustedDeviceService).
 * Solo se guarda el HASH del token, nunca el token en claro.
 */
class AdminTrustedDevice extends Model
{
    protected $fillable = [
        'admin_id',
        'token_hash',
        'expires_at',
        'last_used_at',
        'ip',
        'user_agent',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'last_used_at' => 'datetime',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
}
