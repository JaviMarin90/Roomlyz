<?php

namespace App\Http\Requests\Admin;

use App\Models\Hotel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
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
            // El slug ya no es visible en el formulario: se autogenera desde el nombre
            // (la regla sigue para integridad de BD, pero el valor lo pone prepareForValidation).
            'slug' => [
                'required', 'string', 'min:2', 'max:60',
                'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/',
                'unique:hotels,slug',
            ],
            'email_contacto' => ['nullable', 'email:rfc,dns', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:40'],
            // Solo gestionamos un dominio. Los campos legacy dominio_original / dominio_demo
            // se mantienen en BD por compatibilidad, pero no se editan desde el formulario.
            'dominio_custom' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9.-]+\.[a-z]{2,}$/i', 'unique:hotels,dominio_custom'],
            // Dominio propio reservado pero no publicado todavía (cuando se elige subdominio).
            'dominio_propio_objetivo' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9.-]+\.[a-z]{2,}$/i'],
            // Dónde publicar la web: dominio propio (custom) o subdominio Roomlyz.
            'domain_target' => ['nullable', Rule::in(['custom', 'subdomain'])],
            'numero_licencia' => ['nullable', 'string', 'max:60'],
            'social_instagram' => ['nullable', 'string', 'max:255'],
            'social_facebook' => ['nullable', 'string', 'max:255'],
            // Subdominio Roomlyz (nombrehotel.roomlyz.com): solo la etiqueta, sin puntos.
            'subdomain' => [
                'nullable', 'string', 'max:63',
                'regex:/^[a-z0-9]([a-z0-9-]*[a-z0-9])?$/',
                Rule::notIn(['app', 'panel', 'www', 'mail', 'api', 'admin']),
            ],
            // dominio_demo se compone desde 'subdomain' en prepareForValidation.
            'dominio_demo' => ['nullable', 'string', 'max:255', 'unique:hotels,dominio_demo'],
            // Redirección 301 al expirar la demo (opcional).
            'expired_redirect_url' => ['nullable', 'url', 'max:500'],
            'plan_activo' => ['required', Rule::in(['none', 'premium', 'booking'])],
            'estado' => ['required', Rule::in(['demo', 'activo', 'suspendido', 'inactivo'])],
            'idioma_default' => ['required', Rule::in($locales)],
            'pais' => ['required', 'string', 'size:2'],
            'demo_expires_at' => ['nullable', 'date', 'after_or_equal:today'],
            'notas_internas' => ['nullable', 'string', 'max:2000'],
            'recovery_offer_enabled' => ['nullable', 'boolean'],

            // Tipo de alojamiento
            'property_type' => ['nullable', Rule::in(['hotel', 'villa', 'apartment', 'rural'])],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:200'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'beds' => ['nullable', 'integer', 'min:0', 'max:100'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:50'],

            // Boton Reservar (plan unico)
            'reservation_platform' => ['nullable', Rule::in(['booking', 'airbnb', 'hotelescom', 'expedia', 'vrbo', 'direct', 'other'])],
            'reservation_url' => ['nullable', 'url', 'max:500'],
            'reservation_button_text' => ['nullable', 'string', 'max:80'],

            // Google Places (obligatorio al crear el hotel)
            'google_place_id' => ['required', 'string', 'max:191', 'regex:/^[A-Za-z0-9_\-]+$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.regex' => 'El slug solo puede contener letras minúsculas, números y guiones (sin guion al inicio o final).',
            'dominio_custom.regex' => 'El dominio no tiene un formato válido.',
            'subdomain.regex' => 'El subdominio solo puede tener letras minúsculas, números y guiones (sin guion al inicio o final).',
            'subdomain.not_in' => 'Ese subdominio está reservado por el sistema.',
            'dominio_demo.unique' => 'Ese subdominio ya está en uso por otro hotel.',
            'google_place_id.required' => 'El Google Place ID es obligatorio para crear el hotel.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Autogenera el slug desde el nombre si no se envía (es interno, no se muestra).
        $slugInput = trim((string) $this->input('slug'));
        $nombre = (string) $this->input('nombre', '');

        if ($slugInput === '' && $nombre !== '') {
            $base = Str::slug($nombre) ?: 'hotel';
            $slug = $base;
            $i = 2;
            while (Hotel::where('slug', $slug)->exists() && $i < 100) {
                $slug = $base.'-'.$i++;
            }
            $slugInput = $slug;
        }

        // Dominio propio: se publica en producción (dominio_custom) o se guarda como
        // objetivo según la elección "domain_target". La oferta de recuperar dominio
        // se activa siempre que se haya indicado un dominio propio.
        $typedCustom = $this->normalizeDomain($this->input('dominio_custom'));
        $useCustom = $this->input('domain_target') !== 'subdomain';

        $this->merge([
            'slug' => strtolower($slugInput),
            'dominio_custom' => $useCustom ? $typedCustom : null,
            'dominio_propio_objetivo' => $useCustom ? null : $typedCustom,
            'dominio_demo' => $this->composeDemoDomain(),
            // Al crear, el idioma por defecto es siempre español (no se pide en el alta).
            'idioma_default' => $this->input('idioma_default') ?: config('roomlyz.default_locale', 'es'),
            'pais' => strtoupper(trim((string) ($this->input('pais') ?: 'ES'))),
            'recovery_offer_enabled' => $this->boolean('recovery_offer_enabled') || ! empty($typedCustom),
        ]);
    }

    /** Compone dominio_demo desde 'subdomain' → "{sub}.roomlyz.com" (o null). */
    private function composeDemoDomain(): ?string
    {
        $sub = $this->normalizeSubdomain($this->input('subdomain'));
        if ($sub === null) {
            return null;
        }
        return $sub.'.'.(string) config('roomlyz.base_domain');
    }

    private function normalizeSubdomain(?string $value): ?string
    {
        if (! $value) {
            return null;
        }
        $value = strtolower(trim($value));
        $value = preg_replace('#^https?://#', '', $value);
        $value = explode('.', $value)[0];
        $value = trim($value, '-');

        return $value !== '' ? $value : null;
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
