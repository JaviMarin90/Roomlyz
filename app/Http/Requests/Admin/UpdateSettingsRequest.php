<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'booking_affiliate_id' => ['nullable', 'string', 'max:20', 'regex:/^\d{4,15}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'booking_affiliate_id.regex' => 'El AID de Booking solo puede contener números (ej: 1234567).',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'booking_affiliate_id' => $this->normalizeBookingAid($this->input('booking_affiliate_id')),
        ]);
    }

    private function normalizeBookingAid(?string $value): ?string
    {
        if (! $value) return null;
        if (preg_match('/(\d{4,15})/', $value, $m)) {
            return $m[1];
        }
        return null;
    }
}
