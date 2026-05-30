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

        // Precios desde Stripe (cached 24h, fallback a .env).
        $planPricing = [
            'basic' => [
                'monthly' => $this->pricing->amount('basic', 'monthly') ?? 29,
                'yearly' => $this->pricing->amount('basic', 'yearly') ?? 290,
                'monthly_equivalent' => $this->pricing->monthlyEquivalent('basic') ?? 24.17,
            ],
            'premium' => [
                'monthly' => $this->pricing->amount('premium', 'monthly') ?? 59,
                'yearly' => $this->pricing->amount('premium', 'yearly') ?? 590,
                'monthly_equivalent' => $this->pricing->monthlyEquivalent('premium') ?? 49.17,
            ],
        ];

        // % de ahorro del plan anual (referencia: premium).
        $m = $planPricing['premium']['monthly'];
        $y = $planPricing['premium']['yearly'];
        $savingsPct = ($m > 0 && $y > 0) ? max(0, (int) round((1 - ($y / ($m * 12))) * 100)) : 17;

        return view('site.home', $this->siteData($locale) + [
            'currentRoute' => 'home',
            'planPricing' => $planPricing,
            'savingsPct' => $savingsPct,
        ]);
    }
}
