<?php

namespace App\Http\Requests\Admin;

use App\Support\Icons;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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

            // Características de la plantilla Básica (icono + texto)
            'hero_features' => ['nullable', 'array', 'max:5'],
            'hero_features.*.icon' => ['nullable', 'string', Rule::in(Icons::AMENITY_KEYS)],
            'hero_features.*.text' => ['required_with:hero_features', 'string', 'max:60'],
            'features' => ['nullable', 'array', 'max:8'],
            'features.*.icon' => ['nullable', 'string', Rule::in(Icons::AMENITY_KEYS)],
            'features.*.text' => ['required_with:features', 'string', 'max:60'],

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
            'hero_features' => $this->cleanFeatures($this->input('hero_features')),
            'features' => $this->cleanFeatures($this->input('features')),
            'publicado' => $this->boolean('publicado'),
        ]);
    }

    /**
     * Limpia una lista de características (icono + texto): descarta filas sin texto
     * y convierte el icono vacío en null (para que pase la regla nullable).
     */
    private function cleanFeatures($raw): array
    {
        if (! is_array($raw)) {
            return [];
        }

        $out = [];
        foreach ($raw as $f) {
            if (! is_array($f)) {
                continue;
            }
            $text = isset($f['text']) ? trim((string) $f['text']) : '';
            if ($text === '') {
                continue;
            }
            $icon = isset($f['icon']) ? trim((string) $f['icon']) : '';
            $out[] = [
                'icon' => $icon === '' ? null : $icon,
                'text' => $text,
            ];
        }

        return $out;
    }
}
