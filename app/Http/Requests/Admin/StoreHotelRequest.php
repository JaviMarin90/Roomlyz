<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHotelRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Acceso ya controlado por el middleware `superadmin`.
        return true;
    }

    public function rules(): array
    {
        $locales = array_keys(config('roomlyz.locales', []));

        return [
            'nombre' => ['required', 'string', 'min:2', 'max:150'],
            'slug' => [
                'required', 'string', 'min:2', 'max:60',
                'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/',
                'unique:hotels,slug',
            ],
            'email_contacto' => ['nullable', 'email:rfc,dns', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:40'],
            'dominio_original' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9.-]+\.[a-z]{2,}$/i'],
            'dominio_demo' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9.-]+\.[a-z]{2,}$/i', 'unique:hotels,dominio_demo'],
            'dominio_custom' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9.-]+\.[a-z]{2,}$/i', 'unique:hotels,dominio_custom'],
            'plan_activo' => ['required', Rule::in(['none', 'basic', 'premium'])],
            'estado' => ['required', Rule::in(['demo', 'activo', 'suspendido', 'inactivo'])],
            'idioma_default' => ['required', Rule::in($locales)],
            'pais' => ['required', 'string', 'size:2'],
            'demo_expires_at' => ['nullable', 'date', 'after_or_equal:today'],
            'notas_internas' => ['nullable', 'string', 'max:2000'],
            'recovery_offer_enabled' => ['nullable', 'boolean'],

            // Tipo de alojamiento + capacidad general
            'property_type' => ['nullable', Rule::in(['hotel', 'villa', 'apartment', 'rural'])],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:200'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'beds' => ['nullable', 'integer', 'min:0', 'max:100'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:50'],

            // Botón Reservar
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
            'slug.regex' => 'El slug solo puede contener letras minúsculas, números y guiones (sin guion al inicio o final).',
            'dominio_original.regex' => 'El dominio original no tiene un formato válido.',
            'dominio_demo.regex' => 'El dominio demo no tiene un formato válido.',
            'dominio_custom.regex' => 'El dominio custom no tiene un formato válido.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => strtolower(trim((string) $this->input('slug'))),
            'dominio_original' => $this->normalizeDomain($this->input('dominio_original')),
            'dominio_demo' => $this->normalizeDomain($this->input('dominio_demo')),
            'dominio_custom' => $this->normalizeDomain($this->input('dominio_custom')),
            'pais' => strtoupper(trim((string) $this->input('pais', 'IT'))),
            'recovery_offer_enabled' => $this->boolean('recovery_offer_enabled'),
        ]);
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
