<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHotelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $locales = array_keys(config('roomlyz.locales', []));
        $hotelId = $this->route('hotel')?->id;

        return [
            'nombre' => ['required', 'string', 'min:2', 'max:150'],
            // El slug ya no es un campo visible del formulario: se conserva el existente
            // (se usa internamente para rutas de imágenes y confirmaciones), o se autogenera
            // desde el nombre si no existe. La regla sigue para integridad.
            'slug' => [
                'required', 'string', 'min:2', 'max:60',
                'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/',
                Rule::unique('hotels', 'slug')->ignore($hotelId),
            ],
            'email_contacto' => ['nullable', 'email:rfc,dns', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:40'],
            // Solo gestionamos un dominio (dominio_custom). Los campos dominio_original y
            // dominio_demo se mantienen en BD por compatibilidad, pero no se editan desde
            // el formulario (no los incluimos en las reglas para que update() no los toque).
            'dominio_custom' => [
                'nullable', 'string', 'max:255', 'regex:/^[a-z0-9.-]+\.[a-z]{2,}$/i',
                Rule::unique('hotels', 'dominio_custom')->ignore($hotelId),
            ],
            'dominio_propio_objetivo' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9.-]+\.[a-z]{2,}$/i'],
            'domain_target' => ['nullable', Rule::in(['custom', 'subdomain'])],
            'numero_licencia' => ['nullable', 'string', 'max:60'],
            'social_instagram' => ['nullable', 'string', 'max:255'],
            'social_facebook' => ['nullable', 'string', 'max:255'],
            // Subdominio Roomlyz (nombrehotel.roomlyz.com): solo la etiqueta, sin puntos.
            // No puede ser un subdominio reservado del SaaS.
            'subdomain' => [
                'nullable', 'string', 'max:63',
                'regex:/^[a-z0-9]([a-z0-9-]*[a-z0-9])?$/',
                Rule::notIn(['app', 'panel', 'www', 'mail', 'api', 'admin']),
            ],
            // dominio_demo se compone desde 'subdomain' en prepareForValidation.
            // Lo validamos aqui para que update() lo persista y sea unico.
            'dominio_demo' => [
                'nullable', 'string', 'max:255',
                Rule::unique('hotels', 'dominio_demo')->ignore($hotelId),
            ],
            // Redirección 301 al expirar la demo (opcional).
            'expired_redirect_url' => ['nullable', 'url', 'max:500'],
            'plan_activo' => ['required', Rule::in(['none', 'premium', 'booking'])],
            'estado' => ['required', Rule::in(['demo', 'activo', 'suspendido', 'inactivo'])],
            'idioma_default' => ['required', Rule::in($locales)],
            'pais' => ['required', 'string', 'size:2'],
            'demo_expires_at' => ['nullable', 'date'],
            'notas_internas' => ['nullable', 'string', 'max:2000'],
            'recovery_offer_enabled' => ['nullable', 'boolean'],

            // CRM outreach
            'outreach_status' => ['nullable', Rule::in([
                'sin_contactar', 'email_enviado', 'whatsapp_enviado',
                'demo_activa', 'negociando', 'cliente', 'descartado',
            ])],
            'outreach_notes' => ['nullable', 'string', 'max:5000'],
            'last_contact_at' => ['nullable', 'date'],
            'contact_email' => ['nullable', 'email:rfc', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:40'],

            // Booking affiliate ID
            'booking_affiliate_id' => ['nullable', 'string', 'max:20', 'regex:/^\d{4,15}$/'],

            // Tipo de alojamiento
            'property_type' => ['nullable', Rule::in(['hotel', 'villa', 'apartment', 'rural'])],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:200'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'beds' => ['nullable', 'integer', 'min:0', 'max:100'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:50'],

            // Boton Reservar (plan unico - con modal de disponibilidad)
            'reservation_platform' => ['nullable', Rule::in(['booking', 'airbnb', 'hotelescom', 'expedia', 'vrbo', 'direct', 'other'])],
            'reservation_url' => ['nullable', 'url', 'max:500'],
            'reservation_button_text' => ['nullable', 'string', 'max:80'],

            // Google Places
            'google_place_id' => ['nullable', 'string', 'max:191', 'regex:/^[A-Za-z0-9_\-]+$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.regex' => 'El slug solo puede contener letras minúsculas, números y guiones.',
            'dominio_custom.regex' => 'El dominio no tiene un formato válido.',
            'subdomain.regex' => 'El subdominio solo puede tener letras minúsculas, números y guiones (sin guion al inicio o final).',
            'subdomain.not_in' => 'Ese subdominio está reservado por el sistema.',
            'dominio_demo.unique' => 'Ese subdominio ya está en uso por otro hotel.',
            'booking_affiliate_id.regex' => 'El AID de Booking solo puede contener números (ej: 1234567).',
        ];
    }

    protected function prepareForValidation(): void
    {
        // El slug ya no se envía desde el formulario. Conservamos el existente del hotel
        // (si por casualidad llega un valor manual, lo respetamos).
        $existingSlug = $this->route('hotel')?->slug;
        $slugInput = trim((string) $this->input('slug'));

        // Dominio propio: producción (dominio_custom) u objetivo, según "domain_target".
        $typedCustom = $this->normalizeDomain($this->input('dominio_custom'));
        $useCustom = $this->input('domain_target') !== 'subdomain';

        $this->merge([
            'slug' => $slugInput !== '' ? strtolower($slugInput) : $existingSlug,
            'dominio_custom' => $useCustom ? $typedCustom : null,
            'dominio_propio_objetivo' => $useCustom ? null : $typedCustom,
            'dominio_demo' => $this->composeDemoDomain(),
            'pais' => strtoupper(trim((string) $this->input('pais', 'IT'))),
            'recovery_offer_enabled' => $this->boolean('recovery_offer_enabled') || ! empty($typedCustom),
            'booking_affiliate_id' => $this->normalizeBookingAid($this->input('booking_affiliate_id')),
        ]);
    }

    /**
     * Compone dominio_demo a partir del campo 'subdomain':
     *  - si hay subdominio  → "{sub}.roomlyz.com"
     *  - si se vacía y el demo actual era un subdominio roomlyz → null (se borra)
     *  - si el demo actual es un dominio externo legado → se respeta (no se toca)
     */
    private function composeDemoDomain(): ?string
    {
        $base = (string) config('roomlyz.base_domain');
        $sub = $this->normalizeSubdomain($this->input('subdomain'));
        $current = $this->route('hotel')?->dominio_demo;

        if ($sub !== null) {
            return $sub.'.'.$base;
        }
        // Subdominio vacío: solo borramos si lo que había era un subdominio roomlyz.
        if ($current && str_ends_with(strtolower($current), '.'.$base)) {
            return null;
        }
        return $current;
    }

    private function normalizeSubdomain(?string $value): ?string
    {
        if (! $value) {
            return null;
        }
        $value = strtolower(trim($value));
        $value = preg_replace('#^https?://#', '', $value);
        // Si pegó el host completo, nos quedamos con la primera etiqueta.
        $value = explode('.', $value)[0];
        $value = trim($value, '-');

        return $value !== '' ? $value : null;
    }

    private function normalizeBookingAid(?string $value): ?string
    {
        if (! $value) return null;
        if (preg_match('/(\d{4,15})/', $value, $m)) {
            return $m[1];
        }
        return null;
    }

    private function normalizeDomain(?string $domain): ?string
    {
        if (! $domain) {
            return null;
        }

        $domain = strtolower(trim($domain));
        $domain = preg_replace('#^https?://#', '', $domain);
        $domain = preg_replace('#^www\.#', '', $domain);
        $domain = rtrim($domain, '/');

        return $domain ?: null;
    }
}
