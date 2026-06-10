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
        'hero_title_size',
        'hero_subtitulo',
        'hero_subtitle_size',
        'hero_features',
        'descripcion',
        'about_title',
        'booking_url',
        'reservation_button_text',
        'servicios',
        'features',
        'services_title',
        'faq',
        'faq_title',
        'reviews_title',
        'reviews',
        'entorno_title',
        'entorno_subtitle',
        'entorno_items',
        'restauracion_title',
        'restauracion_subtitle',
        'restauracion_items',
        'restaurante_descripcion',
        'restaurante_carta_label',
        'restaurante_carta_pdf',
        'rooms_items',
        'contact_title',
        'contact_subtitle',
        'rooms_title',
        'rooms_subtitle',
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
        'hero_features' => 'array',
        'features' => 'array',
        'faq' => 'array',
        'reviews' => 'array',
        'entorno_items' => 'array',
        'restauracion_items' => 'array',
        'rooms_items' => 'array',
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

    /**
     * Destacados del hero (3-5): array normalizado de ['icon' => ..., 'text' => ...].
     */
    public function heroFeatures(): array
    {
        return $this->normalizeFeatureList($this->hero_features, 5);
    }

    /**
     * Características en tarjetas (sin límite práctico): array normalizado de ['icon' => ..., 'text' => ...].
     */
    public function featureCards(): array
    {
        return $this->normalizeFeatureList($this->features, 100);
    }

    /**
     * Limpia una lista de características: descarta las que no tienen texto,
     * garantiza las claves icon/text y limita la cantidad.
     */
    private function normalizeFeatureList(mixed $list, int $max): array
    {
        if (! is_array($list)) {
            return [];
        }

        $out = [];
        foreach ($list as $item) {
            if (! is_array($item)) {
                continue;
            }
            $text = trim((string) ($item['text'] ?? ''));
            if ($text === '') {
                continue;
            }
            $out[] = [
                'icon' => (string) ($item['icon'] ?? ''),
                'text' => $text,
            ];
            if (count($out) >= $max) {
                break;
            }
        }

        return $out;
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
