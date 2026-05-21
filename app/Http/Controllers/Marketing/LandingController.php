<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function home(Request $request)
    {
        return view('marketing.home', [
            'plans' => config('roomlyz.plans'),
            'currentRoute' => 'home',
            'currentLocale' => $request->attributes->get('locale', app()->getLocale()),
        ]);
    }
}
