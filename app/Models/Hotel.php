<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'slug',
        'nombre',
        'property_type',
        'logo_type',
        'logo_path',
        'logo_width',
        'favicon_path',
        'logo_icon',
        'logo_icon_color',
        'logo_text_color',
        'nav_house_label',
        'about_image',
        'rooms_hero_image',
        'social_facebook',
        'social_instagram',
        'social_x',
        'social_tiktok',
        'reviews_source',
        'reviews_rating',
        'reviews_count',
        'whatsapp',
        'whatsapp_size',
        'email_contacto',
        'telefono',
        'dominio_original',
        'dominio_demo',
        'dominio_custom',
        'dominio_propio_objetivo',
        'numero_licencia',
        'expired_redirect_url',
        'plan_activo',
        'estado',
        'estado_set_by_admin',
        'pending_gallery',
        'stripe_customer_id',
        'notas_internas',
        'idioma_default',
        'languages_enabled',
        'pais',
        'demo_expires_at',
        'trial_reminder_sent_at',
        'gdpr_consent_at',
        'gdpr_consent_ip',
        'recovery_offer_enabled',
        'recovery_offer_paid_at',
        'domain_purchased_at',
        'domain_purchase_stripe_session',
        'billing_name',
        'billing_address',
        'billing_city',
        'billing_postal_code',
        'billing_country',
        'billing_vat',
        'billing_vat_vies_valid',
        'billing_vat_checked_at',
        'outreach_status',
        'outreach_notes',
        'last_contact_at',
        'contact_email',
        'contact_phone',
        'booking_affiliate_id',
        'reservation_platform',
        'reservation_url',
        'reservation_button_text',
        'reservation_mode',
        'reservation_label',
        'basic_reservation_platform',
        'basic_reservation_url',
        'basic_reservation_button_text',
        'google_place_id',
        'capacity',
        'bedrooms',
        'beds',
        'bathrooms',
        'restauracion_type',
        'restaurante_galeria',
        'restaurante_horario',
    ];

    protected $casts = [
        'email_contacto' => 'encrypted',
        'telefono' => 'encrypted',
        'whatsapp' => 'encrypted',
        'billing_name' => 'encrypted',
        'billing_address' => 'encrypted',
        'demo_expires_at' => 'datetime',
        'trial_reminder_sent_at' => 'datetime',
        'gdpr_consent_at' => 'datetime',
        'recovery_offer_enabled' => 'boolean',
        'recovery_offer_paid_at' => 'datetime',
        'domain_purchased_at' => 'datetime',
        'billing_vat_vies_valid' => 'boolean',
        'billing_vat_checked_at' => 'datetime',
        'languages_enabled' => 'array',
        'pending_gallery' => 'array',
        'restaurante_galeria' => 'array',
        'restaurante_horario' => 'array',
        'estado_set_by_admin' => 'boolean',
        'last_contact_at' => 'datetime',
        'contact_email' => 'encrypted',
        'contact_phone' => 'encrypted',
    ];

    protected $hidden = [
        'stripe_customer_id',
        'notas_internas',
        'outreach_status',
        'outreach_notes',
        'last_contact_at',
        'contact_email',
        'contact_phone',
    ];

    protected static function booted(): void
    {
        static::creating(function (Hotel $hotel) {
            if (empty($hotel->uuid)) {
                $hotel->uuid = (string) Str::uuid();
            }
        });

        // Cuando se actualiza un hotel (plan, estado, dominio…) invalidamos
        // los cache keys que TenantMiddleware usa para resolverlo. Sin esto
        // un cambio de plan_activo en el admin tardaria hasta 60s en verse
        // en el dominio publico (era el caso reportado por Javi).
        $invalidate = function (Hotel $hotel) {
            foreach (['dominio_custom', 'dominio_demo', 'dominio_original'] as $field) {
                $d = $hotel->{$field};
                if ($d) {
                    \Illuminate\Support\Facades\Cache::forget('tenant:hotel:domain:'.strtolower($d));
                }
                // Tambien limpiar el original si cambio (lo trae del modelo no recargado)
                $orig = $hotel->getOriginal($field);
                if ($orig && $orig !== $d) {
                    \Illuminate\Support\Facades\Cache::forget('tenant:hotel:domain:'.strtolower($orig));
                }
            }
        };
        static::updated($invalidate);
        static::saved($invalidate);
        static::deleted($invalidate);
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function contents(): HasMany
    {
        return $this->hasMany(HotelContent::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class)->orderBy('orden');
    }

    public function amenities()
    {
        return $this->belongsToMany(Amenity::class, 'hotel_amenity')
            ->withPivot('disponible', 'orden')
            ->withTimestamps()
            ->orderBy('hotel_amenity.orden');
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->whereIn('estado', ['active', 'trialing']);
    }

    public function marketing()
    {
        return $this->hasOne(HotelMarketing::class);
    }

    /**
     * Etapa del embudo de outreach para la columna de la lista admin.
     * Se deriva del progreso de los mensajes de marketing (hotel_marketing.steps,
     * con clave "paso:mensaje") según los pasos configurados en Ajustes. Cada
     * mensaje enviado/contestado llena un punto (máx 5). Devuelve la clave de
     * color, el índice alcanzado (0..5), el total, si está perdido y la etiqueta
     * dinámica (nombre del paso del último mensaje activo).
     */
    public function funnelStage(): array
    {
        // Total de puntos = nº de mensajes configurados en Ajustes (mín. 1).
        $svc = app(\App\Services\MarketingTemplateService::class);
        $steps = $svc->steps();
        $total = max(1, $svc->countMessages($steps));

        // Cliente: ha contratado el plan o se ha marcado como tal.
        if ($this->plan_activo === 'premium' || $this->outreach_status === 'cliente') {
            return ['key' => 'cliente', 'index' => $total, 'total' => $total, 'lost' => false, 'label' => null];
        }

        // Progreso: nº de mensajes enviados/contestados y nombre del último paso activo.
        $saved = (array) ($this->marketing->steps ?? []);
        $reached = 0;
        $label = null;
        foreach ($svc->flatMessages($steps) as $item) {
            $status = $saved[$item['key']]['status'] ?? 'none';
            if ($status === 'sent' || $status === 'answered') {
                $reached++;
                $label = $item['step_name'];
            }
        }
        $reached = min($reached, $total);

        if ($this->outreach_status === 'descartado') {
            return ['key' => 'descartado', 'index' => $reached, 'total' => $total, 'lost' => true, 'label' => null];
        }
        if ($reached === 0) {
            return ['key' => 'sin_contactar', 'index' => 0, 'total' => $total, 'lost' => false, 'label' => null];
        }

        return ['key' => 'progress', 'index' => $reached, 'total' => $total, 'lost' => false, 'label' => $label];
    }

    public function content(string $plan, string $idioma): ?HotelContent
    {
        return $this->contents()
            ->where('plan', $plan)
            ->where('idioma', $idioma)
            ->first();
    }

    /**
     * URL pública del logo subido (o null si usa icono SVG).
     * Acepta ruta /storage/... ya formada o ruta relativa.
     */
    public function logoUrl(): ?string
    {
        if ($this->logo_type !== 'image' || ! $this->logo_path) {
            return null;
        }

        $path = $this->logo_path;

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return asset('storage/'.ltrim($path, '/'));
    }

    /**
     * URL pública del favicon propio del hotel (.ico generado), o null si no tiene.
     * Acepta ruta relativa, /hotels/... ya formada o URL absoluta.
     */
    public function faviconUrl(): ?string
    {
        if (! $this->favicon_path) {
            return null;
        }

        $path = $this->favicon_path;

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return asset('storage/'.ltrim($path, '/'));
    }

    /**
     * URL pública de la imagen de la sección "Acerca de este espacio".
     * Acepta ruta relativa (se sirve desde /hotels/{id}/) o URL/absoluta.
     */
    public function aboutImageUrl(): ?string
    {
        if (! $this->about_image) {
            return null;
        }
        $path = $this->about_image;
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }
        return asset('hotels/'.$this->id.'/'.ltrim($path, '/'));
    }

    /**
     * URL pública de un archivo propio del hotel (foto o PDF). Acepta ruta
     * relativa (se sirve desde /hotels/{id}/), /hotels/... ya formada o URL absoluta.
     */
    public function fileUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }
        return asset('hotels/'.$this->id.'/'.ltrim($path, '/'));
    }

    /**
     * Galería del restaurante propio normalizada: lista de rutas (la [0] es la
     * principal). Acepta items como string o como ['path' => ...].
     */
    public function restauranteGaleria(): array
    {
        $out = [];
        foreach ((array) ($this->restaurante_galeria ?? []) as $item) {
            $p = is_array($item) ? ($item['path'] ?? null) : $item;
            $p = trim((string) $p);
            if ($p !== '') {
                $out[] = $p;
            }
        }
        return $out;
    }

    /**
     * URL pública de la imagen de cabecera de la página de Habitaciones.
     */
    public function roomsHeroImageUrl(): ?string
    {
        if (! $this->rooms_hero_image) {
            return null;
        }
        $path = $this->rooms_hero_image;
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }
        return asset('hotels/'.$this->id.'/'.ltrim($path, '/'));
    }

    /**
     * URL de WhatsApp (wa.me) con el número limpio (solo dígitos, sin + ni 00),
     * o null si no hay WhatsApp configurado (entonces no se muestra el botón).
     */
    public function whatsappLink(): ?string
    {
        if (! $this->whatsapp) {
            return null;
        }
        $digits = preg_replace('/\D+/', '', $this->whatsapp);
        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }
        return $digits !== '' ? 'https://wa.me/'.$digits : null;
    }

    /**
     * Datos del botón de reserva, resueltos para un idioma:
     *  - mode: 'modal' (formulario de disponibilidad) | 'booking' (link directo) | 'whatsapp'
     *  - text: etiqueta ya traducida (preset RESERVAR/DISPONIBILIDAD o el texto propio)
     *  - url: href directo "que siempre funciona" (Booking, o wa.me, o la base de Booking)
     *  - bookingBase: URL base de la plataforma (la usa el modal para montar la búsqueda)
     *  - whatsapp: enlace wa.me del hotel
     *  - platform: plataforma detectada
     *
     * @return array{mode:string, text:string, url:?string, bookingBase:?string, whatsapp:?string, platform:?string}
     */
    public function reservationData(string $locale, ?HotelContent $content = null, string $plan = 'premium'): array
    {
        // Web BASICA: configuracion independiente (sin modal de disponibilidad).
        // Si los basic_* estan vacios, hereda lo de premium para no dejar al
        // hotel sin enlace.
        if ($plan === 'basic') {
            $bPlatform = $this->basic_reservation_platform ?: $this->reservation_platform;
            $bUrl = $this->basic_reservation_url ?: $this->reservation_url;
            $bText = $this->basic_reservation_button_text ?: $this->reservation_button_text;

            $finalUrl = $bUrl
                ? \App\Support\BookingUrl::withAid($bUrl, $this)
                : (\App\Support\BookingUrl::resolve($this)['url'] ?? null);

            $maps = [
                'reservar' => ['es' => 'Reservar', 'en' => 'Book now', 'it' => 'Prenota', 'fr' => 'Réserver', 'de' => 'Buchen', 'nl' => 'Boeken', 'pt' => 'Reservar'],
            ];
            $text = $bText !== null && $bText !== ''
                ? $bText
                : mb_strtoupper($maps['reservar'][$locale] ?? 'Reservar', 'UTF-8');

            return [
                'mode' => 'booking',
                'text' => $text,
                'url' => $finalUrl,
                'bookingBase' => $finalUrl,
                'whatsapp' => $this->whatsappLink(),
                'platform' => $bPlatform,
            ];
        }

        $base = \App\Support\BookingUrl::resolve($this);
        $bookingBase = $base['url'];

        // Compatibilidad: fuente antigua en hotel_content.booking_url
        if (! $bookingBase && $content && $content->booking_url) {
            $bookingBase = \App\Support\BookingUrl::withAid($content->booking_url, $this);
            $base['platform'] = 'booking';
        }

        $mode = $this->reservation_mode ?: 'modal';
        $whatsapp = $this->whatsappLink();

        // Etiqueta del botón traducida según el tipo elegido.
        $maps = [
            'reservar' => ['es' => 'Reservar', 'en' => 'Book now', 'it' => 'Prenota', 'fr' => 'Réserver', 'de' => 'Buchen', 'nl' => 'Boeken', 'pt' => 'Reservar'],
            'disponibilidad' => ['es' => 'Disponibilidad', 'en' => 'Availability', 'it' => 'Disponibilità', 'fr' => 'Disponibilité', 'de' => 'Verfügbarkeit', 'nl' => 'Beschikbaarheid', 'pt' => 'Disponibilidade'],
        ];
        $labelType = $this->reservation_label ?: 'disponibilidad';
        if ($labelType === 'custom') {
            $text = ($content?->reservation_button_text)
                ?: $this->reservation_button_text
                ?: ($maps['reservar'][$locale] ?? 'Reservar');
        } else {
            // Las etiquetas predefinidas se muestran en mayúsculas (RESERVAR / DISPONIBILIDAD).
            $text = mb_strtoupper($maps[$labelType][$locale] ?? $maps['reservar'][$locale] ?? 'Reservar', 'UTF-8');
        }

        // href directo: WhatsApp, Booking directo, o la base (para contextos sin modal, p. ej. web básica)
        $url = $mode === 'whatsapp' ? $whatsapp : $bookingBase;

        return [
            'mode' => $mode,
            'text' => $text,
            'url' => $url,
            'bookingBase' => $bookingBase,
            'whatsapp' => $whatsapp,
            'platform' => $base['platform'] ?? null,
        ];
    }

    /**
     * Clave de la etiqueta del nav equivalente a "La casa". Si el hotel no la ha
     * fijado, la deriva del tipo de propiedad. La traducción vive en la plantilla.
     */
    public function navHouseLabelKey(): string
    {
        if ($this->nav_house_label) {
            return $this->nav_house_label;
        }

        return match ($this->property_type) {
            'apartment' => 'el_apartamento',
            'hotel' => 'el_hotel',
            'rural' => 'la_casa_rural',
            default => 'la_casa',
        };
    }

    public function isDemo(): bool
    {
        return $this->estado === 'demo';
    }

    public function isActive(): bool
    {
        return $this->estado === 'activo';
    }

    public function demoIsExpired(): bool
    {
        return $this->demo_expires_at !== null && $this->demo_expires_at->isPast();
    }

    /**
     * Está en periodo de prueba gratis (mismo concepto que demo, alias semántico).
     */
    public function inTrial(): bool
    {
        return $this->estado === 'demo'
            && $this->demo_expires_at !== null
            && $this->demo_expires_at->isFuture();
    }

    /**
     * Días enteros que quedan de prueba (0 si ya venció). Útil para el banner del panel cliente.
     */
    public function trialDaysLeft(): int
    {
        if (! $this->demo_expires_at) {
            return 0;
        }
        $diff = (int) now()->diffInDays($this->demo_expires_at, false);
        return max(0, $diff);
    }
}
