<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotelContent extends Model
{
    use HasFactory;

    protected $table = 'hotel_content';

    protected $fillable = [
        'hotel_id',
        'plan',
        'idioma',
        'hero_titulo',
        'hero_subtitulo',
        'descripcion',
        'booking_url',
        'servicios',
        'galeria_fotos',
        'color_primario',
        'color_acento',
        'meta_title',
        'meta_description',
        'schema_markup',
        'restaurant_info',
        'direccion',
        'ciudad',
        'codigo_postal',
        'latitud',
        'longitud',
        'publicado',
    ];

    protected $casts = [
        'servicios' => 'array',
        'galeria_fotos' => 'array',
        'schema_markup' => 'array',
        'restaurant_info' => 'array',
        'publicado' => 'boolean',
        'latitud' => 'decimal:7',
        'longitud' => 'decimal:7',
    ];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function heroImage(): ?string
    {
        $gallery = $this->galeria_fotos ?? [];

        if (empty($gallery)) {
            return null;
        }

        $first = $gallery[0];

        return is_array($first) ? ($first['path'] ?? null) : $first;
    }

    /**
     * Convierte una ruta a URL pública. Acepta:
     *   - URL absoluta (https://...) → la devuelve tal cual
     *   - Ruta relativa (foto.jpg)    → la prefija con /hotels/{id}/
     */
    public function imageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset('hotels/'.$this->hotel_id.'/'.ltrim($path, '/'));
    }
}
