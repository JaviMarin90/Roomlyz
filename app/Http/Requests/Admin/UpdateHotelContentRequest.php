<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHotelContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hero_titulo' => ['required', 'string', 'min:3', 'max:200'],
            'hero_subtitulo' => ['nullable', 'string', 'max:300'],
            'descripcion' => ['nullable', 'string', 'max:5000'],
            'booking_url' => ['nullable', 'url', 'max:500', 'starts_with:https://'],

            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:160'],

            'direccion' => ['nullable', 'string', 'max:255'],
            'ciudad' => ['nullable', 'string', 'max:100'],
            'codigo_postal' => ['nullable', 'string', 'max:20'],
            'latitud' => ['nullable', 'numeric', 'between:-90,90'],
            'longitud' => ['nullable', 'numeric', 'between:-180,180'],

            'servicios' => ['nullable', 'array', 'max:30'],
            'servicios.*' => ['string', 'max:80'],

            'color_primario' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'color_acento' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],

            'publicado' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'booking_url.starts_with' => 'El enlace de Booking debe empezar por https:// (sin http).',
            'color_primario.regex' => 'El color primario debe ser un hex válido (ej: #1a3c5e).',
            'color_acento.regex' => 'El color de acento debe ser un hex válido (ej: #c8a04a).',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Limpia espacios y filtra servicios vacíos antes de validar
        $servicios = $this->input('servicios', []);
        if (is_array($servicios)) {
            $servicios = array_values(array_filter(array_map(
                fn ($s) => is_string($s) ? trim($s) : null,
                $servicios
            ), fn ($s) => $s !== null && $s !== ''));
        } else {
            $servicios = [];
        }

        $this->merge([
            'servicios' => $servicios,
            'publicado' => $this->boolean('publicado'),
        ]);
    }
}
