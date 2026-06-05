<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'uuid',
        'hotel_id',
        'nombre',
        'username',
        'email',
        'telefono',
        'pending_email',
        'email_change_token',
        'email_change_sent_at',
        'password',
        'initial_password',
        'rol',
        'idioma_panel',
        'two_factor_enabled',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
        'deletion_requested_at',
        'activo',
    ];

    protected $hidden = [
        'password',
        'initial_password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'initial_password' => 'encrypted',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_enabled' => 'boolean',
            'two_factor_confirmed_at' => 'datetime',
            'email_change_sent_at' => 'datetime',
            'deletion_requested_at' => 'datetime',
            'activo' => 'boolean',
            'ultimo_login' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (empty($user->uuid)) {
                $user->uuid = (string) Str::uuid();
            }
        });
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    /**
     * Idioma efectivo del panel: el que el cliente haya elegido y, si todavía no
     * ha elegido ninguno (idioma_panel vacío), el idioma por defecto del hotel.
     * Así, la primera vez que entra ve el panel en el idioma de su web.
     */
    public function panelLocale(): string
    {
        return $this->idioma_panel ?: ($this->hotel?->idioma_default ?? 'es');
    }

    public function isOwner(): bool
    {
        return $this->rol === 'hotel_owner';
    }
}
