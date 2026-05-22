<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\HotelContent;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;

        $contents = HotelContent::query()
            ->where('hotel_id', $hotel->id)
            ->select(['plan', 'idioma', 'publicado', 'updated_at'])
            ->get()
            ->groupBy('plan');

        $publishDomain = $hotel->dominio_custom ?: $hotel->dominio_demo;

        return view('hotel.dashboard', [
            'user' => $user,
            'hotel' => $hotel,
            'contents' => $contents,
            'publishDomain' => $publishDomain,
        ]);
    }
}
