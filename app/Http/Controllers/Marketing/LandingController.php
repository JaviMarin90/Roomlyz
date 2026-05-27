<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Setting;
use App\Services\StripePricingService;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function __construct(private StripePricingService $pricing)
    {
    }

    public function home(Request $request)
    {
        // Contador de hoteles: base configurable + reales activos
        $base = (int) Setting::get('home.hotel_counter_base', 143);
        $realActive = Hotel::where('estado', 'activo')->count();
        $hotelCount = $base + $realActive;

        $whatsapp = Setting::get('home.whatsapp_number',
            config('roomlyz.whatsapp_number') ?? env('ROOMLYZ_WHATSAPP_NUMBER', ''));

        // Limpiar whatsapp: solo dígitos
        $whatsappClean = preg_replace('/\D/', '', (string) $whatsapp);

        $demoHotel = [
            'name' => Setting::get('home.demo_hotel_name', 'Acquazzurra Holidays'),
            'url' => Setting::get('home.demo_hotel_url', 'https://acquazzurraholidays.com'),
            'rating' => Setting::get('home.demo_hotel_rating', '8.8'),
            'rooms' => Setting::get('home.demo_hotel_rooms', '5'),
            'reviews' => Setting::get('home.demo_hotel_reviews', '93'),
            'image' => Setting::get('home.demo_hotel_image')
                ?: 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=1200&q=85&auto=format',
        ];

        // Precios sincronizados desde Stripe (cached 24h, fallback a .env)
        $planPricing = [
            'basic' => [
                'monthly' => $this->pricing->amount('basic', 'monthly') ?? 29,
                'yearly' => $this->pricing->amount('basic', 'yearly') ?? 290,
                'monthly_equivalent' => $this->pricing->monthlyEquivalent('basic') ?? 24.17,
                'savings' => $this->pricing->annualSavings('basic') ?? 58,
            ],
            'premium' => [
                'monthly' => $this->pricing->amount('premium', 'monthly') ?? 59,
                'yearly' => $this->pricing->amount('premium', 'yearly') ?? 590,
                'monthly_equivalent' => $this->pricing->monthlyEquivalent('premium') ?? 49.17,
                'savings' => $this->pricing->annualSavings('premium') ?? 118,
            ],
        ];

        return view('marketing.home', [
            'plans' => config('roomlyz.plans'),
            'planPricing' => $planPricing,
            'currentRoute' => 'home',
            'currentLocale' => $request->attributes->get('locale', app()->getLocale()),
            'hotelCount' => $hotelCount,
            'whatsapp' => $whatsappClean,
            'demoHotel' => $demoHotel,
            'demoBasicUrl' => Setting::get('home.demo_basic_url', 'https://demo-basic.roomlyz.com'),
            'demoPremiumUrl' => Setting::get('home.demo_premium_url', $demoHotel['url']),
        ]);
    }
}
