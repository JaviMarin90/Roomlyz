<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\AuditService;
use App\Services\SettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    public function __construct(private SettingsService $settings)
    {
    }

    public function edit(Request $request)
    {
        return view('admin.settings.edit', [
            'values' => [
                'booking_affiliate_id' => $this->settings->get('booking_affiliate_id'),

                // Homepage demo hotel
                'home_demo_hotel_name' => Setting::get('home.demo_hotel_name', 'Acquazzurra Holidays'),
                'home_demo_hotel_url' => Setting::get('home.demo_hotel_url', 'https://acquazzurraholidays.com'),
                'home_demo_hotel_rating' => Setting::get('home.demo_hotel_rating', '8.8'),
                'home_demo_hotel_rooms' => Setting::get('home.demo_hotel_rooms', '5'),
                'home_demo_hotel_reviews' => Setting::get('home.demo_hotel_reviews', '93'),
                'home_demo_hotel_image' => Setting::get('home.demo_hotel_image'),

                'home_demo_basic_url' => Setting::get('home.demo_basic_url', 'https://demo-basic.roomlyz.com'),
                'home_demo_premium_url' => Setting::get('home.demo_premium_url', 'https://acquazzurraholidays.com'),

                // Contador de hoteles (suma artificial sobre los activos reales)
                'home_hotel_counter_base' => (int) Setting::get('home.hotel_counter_base', 143),

                // WhatsApp principal
                'home_whatsapp_number' => Setting::get('home.whatsapp_number', config('roomlyz.whatsapp_number') ?? env('ROOMLYZ_WHATSAPP_NUMBER', '')),
            ],
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'booking_affiliate_id' => ['nullable', 'string', 'max:32'],
            'home_demo_hotel_name' => ['nullable', 'string', 'max:120'],
            'home_demo_hotel_url' => ['nullable', 'url', 'max:255'],
            'home_demo_hotel_rating' => ['nullable', 'string', 'max:8'],
            'home_demo_hotel_rooms' => ['nullable', 'string', 'max:16'],
            'home_demo_hotel_reviews' => ['nullable', 'string', 'max:16'],
            'home_demo_hotel_image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'home_demo_basic_url' => ['nullable', 'url', 'max:255'],
            'home_demo_premium_url' => ['nullable', 'url', 'max:255'],
            'home_hotel_counter_base' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'home_whatsapp_number' => ['nullable', 'string', 'max:32'],
        ]);

        $this->settings->setMany([
            'booking_affiliate_id' => $data['booking_affiliate_id'] ?? null,
        ]);

        // Homepage settings (key separada)
        Setting::set('home.demo_hotel_name', $data['home_demo_hotel_name'] ?? null);
        Setting::set('home.demo_hotel_url', $data['home_demo_hotel_url'] ?? null);
        Setting::set('home.demo_hotel_rating', $data['home_demo_hotel_rating'] ?? null);
        Setting::set('home.demo_hotel_rooms', $data['home_demo_hotel_rooms'] ?? null);
        Setting::set('home.demo_hotel_reviews', $data['home_demo_hotel_reviews'] ?? null);
        Setting::set('home.demo_basic_url', $data['home_demo_basic_url'] ?? null);
        Setting::set('home.demo_premium_url', $data['home_demo_premium_url'] ?? null);
        Setting::set('home.hotel_counter_base', (string) ($data['home_hotel_counter_base'] ?? 143));
        Setting::set('home.whatsapp_number', $data['home_whatsapp_number'] ?? null);

        // Imagen del hotel demo (opcional, suple a la actual si la suben)
        if ($request->hasFile('home_demo_hotel_image_upload')) {
            $file = $request->file('home_demo_hotel_image_upload');
            $filename = 'home-demo-'.Str::random(8).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/home'), $filename);
            Setting::set('home.demo_hotel_image', '/uploads/home/'.$filename);
        }

        AuditService::log(
            accion: 'settings.update',
            datosNuevos: ['updated_keys' => array_keys($data)],
        );

        return redirect()
            ->route('admin.settings.edit')
            ->with('flash_success', __('admin.settings_saved'));
    }
}
