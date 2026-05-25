<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelContent;
use App\Services\Importer\HotelImporterService;
use App\Services\Importer\HtmlPasteImporter;
use App\Services\Importer\ImageDownloader;
use App\Services\Importer\ImageProcessor;
use App\Services\OpenAiService;
use App\Services\AuditService;
use App\Services\HotelOnboardingService;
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
        private HtmlPasteImporter $pasteImporter,
        private ImageDownloader $images,
        private ImageProcessor $imageProcessor,
        private OpenAiService $openai,
    ) {
    }

    // PASO 1: pedir URL o HTML pegado
    public function showStart()
    {
        return view('admin.hotels.importer.start');
    }

    // PASO 2-bis: previsualizar desde HTML pegado (recomendado, Booking/Airbnb bloquean fetch)
    public function previewPaste(Request $request)
    {
        // Subimos límites: el HTML pegado puede ser grande y la llamada a OpenAI
        // puede tardar varios segundos. Sin esto, PHP mata el proceso → 500.
        @set_time_limit(90);
        @ini_set('memory_limit', '512M');

        $data = $request->validate([
            'html' => ['required', 'string', 'min:200', 'max:8000000'],
            'source_url' => ['nullable', 'url', 'max:500'],
        ], [
            'html.max' => 'El HTML pesa más de 8 MB incluso después de limpiarlo. Sube solo la sección relevante del hotel, no la página entera.',
        ]);

        // Defensivo a tope: TODO va dentro de try/catch, incluido el render.
        // Si algo se rompe, devolvemos una vista de error sin 500.
        try {
            try {
                $imported = $this->pasteImporter->import($data['html'], $data['source_url'] ?? null);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Paste importer crashed', [
                    'err' => $e->getMessage(),
                    'file' => $e->getFile().':'.$e->getLine(),
                ]);
                $imported = [
                    'title' => null, 'description' => null, 'description_html' => null,
                    'images' => [], 'address' => null, 'city' => null, 'country' => null,
                    'latitude' => null, 'longitude' => null,
                    'capacity' => null, 'bedrooms' => null, 'beds' => null, 'bathrooms' => null,
                    'property_type' => null, 'slug' => null,
                    'meta_title' => null, 'meta_description' => null,
                    'ai_used' => false,
                    'error' => 'parse_error: '.mb_substr($e->getMessage(), 0, 200),
                ];
            }

            $compatible = [
                'url' => $data['source_url'] ?? null,
                'source' => 'paste',
                'title' => $imported['title'] ?? null,
                'description' => $imported['description_html'] ?? $imported['description'] ?? null,
                'images' => is_array($imported['images'] ?? null) ? $imported['images'] : [],
                'address' => $imported['address'] ?? null,
                'city' => $imported['city'] ?? null,
                'country' => $imported['country'] ?? null,
                'latitude' => $imported['latitude'] ?? null,
                'longitude' => $imported['longitude'] ?? null,
                'property_type' => $imported['property_type'] ?? null,
                'capacity' => $imported['capacity'] ?? null,
                'bedrooms' => $imported['bedrooms'] ?? null,
                'beds' => $imported['beds'] ?? null,
                'bathrooms' => $imported['bathrooms'] ?? null,
                'slug' => $imported['slug'] ?? null,
                'meta_title' => $imported['meta_title'] ?? null,
                'meta_description' => $imported['meta_description'] ?? null,
                'ai_used' => $imported['ai_used'] ?? false,
                'error' => $imported['error'] ?? null,
            ];

            Session::put('importer.preview.url', $compatible['url']);

            return view('admin.hotels.importer.preview', [
                'data' => $compatible,
                'aiAvailable' => $this->openai->isConfigured(),
            ]);
        } catch (\Throwable $e) {
            // Última red de seguridad: si pasa cualquier cosa devolvemos al usuario al start
            // con un error claro en vez de un 500 horrible.
            \Illuminate\Support\Facades\Log::error('previewPaste fatal', [
                'err' => $e->getMessage(),
                'file' => $e->getFile().':'.$e->getLine(),
            ]);
            return redirect()->route('admin.hotels.importer.start')->withErrors([
                'html' => 'No pudimos procesar el HTML. Causa: '.mb_substr($e->getMessage(), 0, 200).'. Prueba con un archivo más pequeño o pega solo la parte relevante.',
            ]);
        }
    }

    // PASO 2: previsualizar datos extraídos
    public function preview(Request $request)
    {
        @set_time_limit(60);
        @ini_set('memory_limit', '256M');

        $data = $request->validate([
            'url' => ['required', 'url', 'max:500'],
        ]);

        // Defensivo: NUNCA debe devolver 500. Si el parser explota,
        // mostramos campos vacíos para que rellene a mano.
        try {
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

            Session::put('importer.preview.url', $imported['url'] ?? $data['url']);

            return view('admin.hotels.importer.preview', [
                'data' => $imported,
                'aiAvailable' => $this->openai->isConfigured(),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('preview (url) fatal', [
                'err' => $e->getMessage(),
                'file' => $e->getFile().':'.$e->getLine(),
            ]);
            return redirect()->route('admin.hotels.importer.start')->withErrors([
                'url' => 'No pudimos extraer datos de esa URL. Causa: '.mb_substr($e->getMessage(), 0, 200).'. Prueba con la opción A (pegar HTML).',
            ]);
        }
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
    public function store(Request $request, HotelOnboardingService $onboarding)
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

        $result = DB::transaction(function () use ($data, $onboarding) {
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

            // 2. Procesar imágenes (descarga + sin EXIF + escala 110% + WebP)
            $localImages = [];
            if (! empty($data['images'])) {
                $localImages = $this->imageProcessor->processMany($data['images'], $hotel->slug, 20);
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

            // Crear usuario propietario + email con credenciales
            $ob = $onboarding->createOwner($hotel);

            return ['hotel' => $hotel, 'onboarding' => $ob];
        });

        Session::forget('importer.preview');

        $hotel = $result['hotel'];
        $msg = 'Hotel "'.$hotel->nombre.'" importado correctamente.';

        $redirect = redirect()
            ->route('admin.hotels.edit', $hotel)
            ->with('flash_success', $msg);

        if (! empty($result['onboarding']['plain_password'])) {
            $redirect->with('flash_credentials', [
                'username' => $result['onboarding']['user']->username,
                'email' => $result['onboarding']['user']->email,
                'password' => $result['onboarding']['plain_password'],
                'email_sent' => $result['onboarding']['email_sent'],
            ]);
        }

        return $redirect;
    }
}
