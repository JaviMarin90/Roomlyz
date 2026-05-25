<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelContent;
use App\Services\Importer\HotelImporterService;
use App\Services\Importer\ImageDownloader;
use App\Services\OpenAiService;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Wizard para importar un hotel desde su URL pública (Booking/Airbnb/etc.).
 *
 * 3 pasos:
 *   1) URL → form pidiendo el enlace
 *   2) Preview → muestra los datos extraídos + permite editar y reescribir con IA
 *   3) Confirm → crea el Hotel + HotelContent + descarga las fotos locales
 */
class HotelImporterController extends Controller
{
    public function __construct(
        private HotelImporterService $importer,
        private ImageDownloader $images,
        private OpenAiService $openai,
    ) {
    }

    // PASO 1: pedir URL
    public function showStart()
    {
        return view('admin.hotels.importer.start');
    }

    // PASO 2: previsualizar datos extraídos
    public function preview(Request $request)
    {
        $data = $request->validate([
            'url' => ['required', 'url', 'max:500'],
        ]);

        // Defensivo: NUNCA debe devolver 500. Si el parser explota,
        // mostramos campos vacíos para que rellene a mano.
        try {
            $imported = $this->importer->importFromUrl($data['url']);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Importer crashed', [
                'url' => $data['url'],
                'err' => $e->getMessage(),
            ]);
            $imported = [
                'url' => $data['url'],
                'source' => 'other',
                'title' => null, 'description' => null, 'images' => [],
                'address' => null, 'city' => null, 'country' => null,
                'latitude' => null, 'longitude' => null,
                'rating' => null, 'reviews_count' => null,
                'property_type' => null, 'raw_html_excerpt' => null,
                'error' => 'parse_error: '.mb_substr($e->getMessage(), 0, 200),
            ];
        }

        // Solo guardamos la URL en sesión, no el payload entero (puede ser grande)
        Session::put('importer.preview.url', $imported['url']);

        return view('admin.hotels.importer.preview', [
            'data' => $imported,
            'aiAvailable' => $this->openai->isConfigured(),
        ]);
    }

    // PASO 2.5 (AJAX): reescribir descripción con IA
    public function rewrite(Request $request)
    {
        $data = $request->validate([
            'text' => ['required', 'string', 'max:5000'],
            'locale' => ['required', Rule::in(['es','en','it','fr','de'])],
            'tone' => ['nullable', Rule::in(['editorial', 'concise', 'warm'])],
        ]);

        try {
            $rewritten = $this->openai->rewrite($data['text'], $data['locale'], $data['tone'] ?? 'editorial');
            return response()->json(['rewritten' => $rewritten]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // PASO 3: confirmar y crear el hotel
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'min:2', 'max:60', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/', 'unique:hotels,slug'],
            'dominio' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9.-]+\.[a-z]{2,}$/i', 'unique:hotels,dominio_demo'],
            'property_type' => ['required', Rule::in(['hotel','villa','apartment','rural'])],
            'plan_activo' => ['required', Rule::in(['none','basic','premium'])],
            'idioma_default' => ['required', Rule::in(['es','it','fr','de','en'])],
            'pais' => ['required', 'string', 'size:2'],

            'ciudad' => ['nullable', 'string', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'latitud' => ['nullable', 'numeric', 'between:-90,90'],
            'longitud' => ['nullable', 'numeric', 'between:-180,180'],

            'capacity' => ['nullable', 'integer', 'min:1', 'max:200'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'beds' => ['nullable', 'integer', 'min:0', 'max:100'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:50'],

            'reservation_platform' => ['nullable', Rule::in(['booking','airbnb','hotelescom','expedia','vrbo','direct','other'])],
            'reservation_url' => ['nullable', 'url', 'max:500'],
            'reservation_button_text' => ['nullable', 'string', 'max:80'],
            'google_place_id' => ['nullable', 'string', 'max:191', 'regex:/^[A-Za-z0-9_\-]+$/'],

            'hero_titulo' => ['nullable', 'string', 'max:200'],
            'hero_subtitulo' => ['nullable', 'string', 'max:300'],
            'descripcion' => ['nullable', 'string', 'max:5000'],

            'images' => ['nullable', 'array', 'max:20'],
            'images.*' => ['url'],
        ]);

        $hotel = DB::transaction(function () use ($data) {
            // 1. Crear el hotel
            $hotel = Hotel::create([
                'slug' => $data['slug'],
                'nombre' => $data['nombre'],
                'property_type' => $data['property_type'],
                'dominio_original' => $data['dominio'],
                'dominio_demo' => $data['dominio'],
                'plan_activo' => $data['plan_activo'],
                'estado' => 'demo',
                'idioma_default' => $data['idioma_default'],
                'pais' => strtoupper($data['pais']),
                'demo_expires_at' => now()->addDays((int) config('roomlyz.trial_days', 7)),
                'capacity' => $data['capacity'] ?? null,
                'bedrooms' => $data['bedrooms'] ?? null,
                'beds' => $data['beds'] ?? null,
                'bathrooms' => $data['bathrooms'] ?? null,
                'reservation_platform' => $data['reservation_platform'] ?? null,
                'reservation_url' => $data['reservation_url'] ?? null,
                'reservation_button_text' => $data['reservation_button_text'] ?? null,
                'google_place_id' => $data['google_place_id'] ?? null,
                'languages_enabled' => [$data['idioma_default']],
                'notas_internas' => 'Importado vía wizard desde URL externa.',
            ]);

            // 2. Descargar imágenes externas a storage local
            $localImages = [];
            if (! empty($data['images'])) {
                $localImages = $this->images->downloadMany($data['images'], $hotel->slug, 20);
            }

            // 3. Crear contenido (en idioma default) para premium y basic
            $contentPayload = [
                'hero_titulo' => $data['hero_titulo'] ?? $data['nombre'],
                'hero_subtitulo' => $data['hero_subtitulo'] ?? null,
                'descripcion' => $data['descripcion'] ?? null,
                'direccion' => $data['direccion'] ?? null,
                'ciudad' => $data['ciudad'] ?? null,
                'latitud' => $data['latitud'] ?? null,
                'longitud' => $data['longitud'] ?? null,
                'galeria_fotos' => $localImages,
                'meta_title' => mb_substr(($data['hero_titulo'] ?? $data['nombre']).' · '.$data['nombre'], 0, 200),
                'meta_description' => mb_substr($data['hero_subtitulo'] ?? ($data['descripcion'] ?? $data['nombre']), 0, 300),
                'servicios' => [],
                'publicado' => true,
                'color_primario' => '#a8693f',
                'color_acento' => '#d4af6a',
                'booking_url' => $data['reservation_url'] ?? null,
            ];

            foreach (['premium', 'basic'] as $plan) {
                HotelContent::create(array_merge($contentPayload, [
                    'hotel_id' => $hotel->id,
                    'plan' => $plan,
                    'idioma' => $data['idioma_default'],
                ]));
            }

            AuditService::log(
                accion: 'hotel.imported',
                hotelId: $hotel->id,
                datosNuevos: ['source_url' => Session::get('importer.preview.url')],
            );

            return $hotel;
        });

        Session::forget('importer.preview');

        return redirect()
            ->route('admin.hotels.edit', $hotel)
            ->with('flash_success', 'Hotel "'.$hotel->nombre.'" importado correctamente. Revisa los datos y completa lo que falte.');
    }
}
