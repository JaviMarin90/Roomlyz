<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;

class LandingController extends Controller
{
    public function index()
    {
        return view('marketing.landing', [
            'plans' => config('roomlyz.plans'),
        ]);
    }

    public function privacy()
    {
        return view('marketing.privacy');
    }

    public function terms()
    {
        return view('marketing.terms');
    }
}
