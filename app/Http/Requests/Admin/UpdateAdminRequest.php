<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $adminId = $this->route('admin')?->id;

        return [
            'nombre' => ['required', 'string', 'min:2', 'max:100'],
            'email' => [
                'required', 'email:rfc,dns', 'max:255',
                Rule::unique('admins', 'email')->ignore($adminId),
            ],
            'password' => [
                'nullable', 'confirmed', 'string',
                Password::min(12)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(),
            ],
            'activo' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'password.min' => 'La contraseña debe tener al menos 12 caracteres.',
            'password.uncompromised' => 'Esta contraseña aparece en listas públicas de filtraciones. Elige otra.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
            'activo' => $this->boolean('activo'),
        ]);
    }
}
