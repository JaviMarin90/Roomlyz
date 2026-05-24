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
        ];
    }

    public function messages(): array
    {
        return [
            'slug.regex' => 'El slug solo puede contener letras minúsculas, números y guiones.',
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
