<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Services\StripePricingService;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    use SiteViewData;

    public function __construct(private StripePricingService $pricing)
    {
    }

    public function home(Request $request)
    {
        $locale = $request->attributes->get('locale', app()->getLocale());

        // Precio del plan unico desde Stripe (cached 24h, fallback a .env).
        // La clave interna sigue siendo 'premium' (es el unico plan que se vende).
        $plan = [
            'monthly' => $this->pricing->amount('premium', 'monthly') ?? 29,
            'yearly' => $this->pricing->amount('premium', 'yearly') ?? 290,
            'monthly_equivalent' => $this->pricing->monthlyEquivalent('premium') ?? 24.17,
        ];

        return view('site.home', $this->siteData($locale) + [
            'currentRoute' => 'home',
            'plan' => $plan,
        ]);
    }
}
