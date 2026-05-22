<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Servicio para validar VAT numbers contra el sistema VIES de la UE.
 *
 * Endpoint REST oficial: https://ec.europa.eu/taxation_customs/vies/rest-api/
 * (alternativa al antiguo SOAP, no requiere ext-soap).
 *
 * Cachea el resultado 7 días para no martillear el VIES (que rate-limita).
 */
class ViesService
{
    private const REST_URL = 'https://ec.europa.eu/taxation_customs/vies/rest-api/ms/{country}/vat/{vat}';
    private const CACHE_TTL_DAYS = 7;
    private const HTTP_TIMEOUT_SECONDS = 8;

    /**
     * Valida un VAT number. Formato esperado: prefix país (2 letras) + número.
     * Ej: "ESB12345678", "IT12345678901".
     *
     * @return array{valid: bool, country: ?string, vat: ?string, name: ?string, address: ?string}
     */
    public function validate(string $vatNumber): array
    {
        $normalized = $this->normalize($vatNumber);
        if ($normalized === null) {
            return ['valid' => false, 'country' => null, 'vat' => null, 'name' => null, 'address' => null];
        }

        [$country, $number] = $normalized;
        $cacheKey = 'vies:'.$country.':'.$number;

        return Cache::remember($cacheKey, now()->addDays(self::CACHE_TTL_DAYS), function () use ($country, $number) {
            return $this->callVies($country, $number);
        });
    }

    /**
     * Llama al endpoint REST del VIES. Devuelve el resultado o un fallback con valid=false
     * si el servicio está caído (NUNCA bloqueamos a un cliente por un fallo del VIES — el
     * fallback aplica IVA por defecto, que es lo correcto fiscalmente).
     */
    private function callVies(string $country, string $number): array
    {
        $url = strtr(self::REST_URL, ['{country}' => $country, '{vat}' => $number]);

        try {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => self::HTTP_TIMEOUT_SECONDS,
                CURLOPT_HTTPHEADER => ['Accept: application/json'],
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_FOLLOWLOCATION => false,
            ]);
            $body = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200 || $body === false) {
                Log::warning('VIES REST: respuesta inesperada', [
                    'country' => $country, 'vat' => $number, 'http' => $httpCode,
                ]);
                return $this->fallback($country, $number);
            }

            $json = json_decode((string) $body, true);
            if (! is_array($json)) {
                return $this->fallback($country, $number);
            }

            return [
                'valid' => (bool) ($json['valid'] ?? $json['isValid'] ?? false),
                'country' => $country,
                'vat' => $number,
                'name' => $json['name'] ?? $json['traderName'] ?? null,
                'address' => $json['address'] ?? $json['traderAddress'] ?? null,
            ];
        } catch (\Throwable $e) {
            Log::warning('VIES REST: excepción', ['msg' => $e->getMessage()]);
            return $this->fallback($country, $number);
        }
    }

    /**
     * Normaliza un VAT (quita espacios/guiones, mayúsculas, separa país y número).
     * Devuelve [country, number] o null si no es válido sintácticamente.
     *
     * @return array{0:string,1:string}|null
     */
    private function normalize(string $vat): ?array
    {
        $clean = strtoupper(preg_replace('/[\s\-\.]+/', '', $vat) ?? '');
        if (! preg_match('/^([A-Z]{2})([A-Z0-9]+)$/', $clean, $m)) {
            return null;
        }
        $country = $m[1];
        $number = $m[2];

        // VIES no valida VATs de UK ni países no-UE
        if (! in_array($country, [
            'AT','BE','BG','CY','CZ','DE','DK','EE','EL','ES','FI','FR',
            'HR','HU','IE','IT','LT','LU','LV','MT','NL','PL','PT','RO',
            'SE','SI','SK','XI', // XI = Irlanda del Norte post-Brexit
        ], true)) {
            return null;
        }

        return [$country, $number];
    }

    private function fallback(string $country, string $number): array
    {
        return [
            'valid' => false,
            'country' => $country,
            'vat' => $number,
            'name' => null,
            'address' => null,
        ];
    }
}
