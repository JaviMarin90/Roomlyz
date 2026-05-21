<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function forHotels(Request $request)
    {
        return $this->render($request, 'marketing.for-hotels', 'for_hotels');
    }

    public function forBnb(Request $request)
    {
        return $this->render($request, 'marketing.for-bnb', 'for_bnb');
    }

    public function forAgritourism(Request $request)
    {
        return $this->render($request, 'marketing.for-agritourism', 'for_agritourism');
    }

    public function pricing(Request $request)
    {
        return $this->render($request, 'marketing.pricing', 'pricing', [
            'plans' => config('roomlyz.plans'),
        ]);
    }

    public function advantages(Request $request)
    {
        return $this->render($request, 'marketing.advantages', 'advantages');
    }

    public function contact(Request $request)
    {
        return $this->render($request, 'marketing.contact', 'contact');
    }

    public function privacy(Request $request)
    {
        return $this->render($request, 'marketing.privacy', 'privacy');
    }

    public function terms(Request $request)
    {
        return $this->render($request, 'marketing.terms', 'terms');
    }

    private function render(Request $request, string $view, string $routeName, array $extra = [])
    {
        return view($view, array_merge([
            'currentRoute' => $routeName,
            'currentLocale' => $request->attributes->get('locale', app()->getLocale()),
        ], $extra));
    }
}
