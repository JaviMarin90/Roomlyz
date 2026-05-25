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
            'slug' => [
                'required', 'string', 'min:2', 'max:60',
                'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/',
                Rule::unique('hotels', 'slug')->ignore($hotelId),
            ],
            'email_contacto' => ['nullable', 'email:rfc,dns', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:40'],
            'dominio_original' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9.-]+\.[a-z]{2,}$/i'],
            'dominio_demo' => [
                'nullable', 'string', 'max:255', 'regex:/^[a-z0-9.-]+\.[a-z]{2,}$/i',
                Rule::unique('hotels', 'dominio_demo')->ignore($hotelId),
            ],
            'dominio_custom' => [
                'nullable', 'string', 'max:255', 'regex:/^[a-z0-9.-]+\.[a-z]{2,}$/i',
                Rule::unique('hotels', 'dominio_custom')->ignore($hotelId),
            ],
            'plan_activo' => ['required', Rule::in(['none', 'basic', 'premium'])],
            'estado' => ['required', Rule::in(['demo', 'activo', 'suspendido', 'inactivo'])],
            'idioma_default' => ['required', Rule::in($locales)],
            'pais' => ['required', 'string', 'size:2'],
            'demo_expires_at' => ['nullable', 'date'],
            'notas_internas' => ['nullable', 'string', 'max:2000'],
            'recovery_offer_enabled' => ['nullable', 'boolean'],

            // CRM outreach (campos internos del admin)
            'outreach_status' => ['nullable', Rule::in([
                'sin_contactar',
                'email_enviado',
                'whatsapp_enviado',
                'demo_activa',
                'negociando',
                'cliente',
                'descartado',
            ])],
            'outreach_notes' => ['nullable', 'string', 'max:5000'],
            'last_contact_at' => ['nullable', 'date'],
            'contact_email' => ['nullable', 'email:rfc', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:40'],

            // Booking affiliate ID: solo dígitos (formato del aid de Booking partners)
            // Si está vacío, se hereda el AID global configurado en /ajustes.
            'booking_affiliate_id' => ['nullable', 'string', 'max:20', 'regex:/^\d{4,15}$/'],

            // Tipo de alojamiento + capacidad general (relevante para villas/casas rurales)
            'property_type' => ['nullable', Rule::in(['hotel', 'villa', 'apartment', 'rural'])],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:200'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'beds' => ['nullable', 'integer', 'min:0', 'max:100'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:50'],

            // Botón Reservar configurable (plataforma + URL + texto). AID solo aplica si platform=booking.
            'reservation_platform' => ['nullable', Rule::in(['booking', 'airbnb', 'hotelescom', 'expedia', 'vrbo', 'direct', 'other'])],
            'reservation_url' => ['nullable', 'url', 'max:500'],
            'reservation_button_text' => ['nullable', 'string', 'max:80'],

            // Google Places — place_id para reseñas (formato típico: cadena alfanumérica larga)
            'google_place_id' => ['nullable', 'string', 'max:191', 'regex:/^[A-Za-z0-9_\-]+$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.regex' => 'El slug solo puede contener letras minúsculas, números y guiones.',
            'dominio_original.regex' => 'El dominio original no tiene un formato válido.',
            'dominio_demo.regex' => 'El dominio demo no tiene un formato válido.',
            'dominio_custom.regex' => 'El dominio custom no tiene un formato válido.',
            'booking_affiliate_id.regex' => 'El AID de Booking solo puede contener números (ej: 1234567).',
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
            'booking_affiliate_id' => $this->normalizeBookingAid($this->input('booking_affiliate_id')),
        ]);
    }

    private function normalizeBookingAid(?string $value): ?string
    {
        if (! $value) return null;
        // Acepta tanto "1234567" como "aid=1234567" o "?aid=1234567" — extrae solo los dígitos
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
