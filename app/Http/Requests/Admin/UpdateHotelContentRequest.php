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
            'servicios.*.nombre' => ['required_with:servicios', 'string', 'max:80'],
            'servicios.*.descripcion' => ['nullable', 'string', 'max:300'],

            'color_primario' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'color_acento' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],

            'publicado' => ['nullable', 'boolean'],

            // Restaurante (opcional). Se guarda como JSON en hotel_content.restaurant_info
            'restaurant_enabled' => ['nullable', 'boolean'],
            'restaurant_name' => ['nullable', 'string', 'max:150'],
            'restaurant_description_html' => ['nullable', 'string', 'max:10000'],
            'restaurant_schedule' => ['nullable', 'string', 'max:300'],
            'restaurant_services' => ['nullable', 'array', 'max:5'],
            'restaurant_services.*' => ['nullable', 'string', 'max:60'],
            'restaurant_photo' => ['nullable', 'url', 'max:500'],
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
        // Servicios llegan como array de [nombre, descripcion]. Limpiamos espacios
        // y descartamos filas sin nombre.
        $servicios = $this->input('servicios', []);
        if (! is_array($servicios)) {
            $servicios = [];
        }

        $clean = [];
        foreach ($servicios as $s) {
            // Compat: si llega un string suelto (datos antiguos), lo tratamos como nombre.
            if (is_string($s)) {
                $nombre = trim($s);
                if ($nombre !== '') {
                    $clean[] = ['nombre' => $nombre, 'descripcion' => null];
                }
                continue;
            }
            if (is_array($s)) {
                $nombre = isset($s['nombre']) ? trim((string) $s['nombre']) : '';
                $descripcion = isset($s['descripcion']) ? trim((string) $s['descripcion']) : '';
                if ($nombre !== '') {
                    $clean[] = [
                        'nombre' => $nombre,
                        'descripcion' => $descripcion === '' ? null : $descripcion,
                    ];
                }
            }
        }

        $this->merge([
            'servicios' => $clean,
            'publicado' => $this->boolean('publicado'),
        ]);
    }
}
