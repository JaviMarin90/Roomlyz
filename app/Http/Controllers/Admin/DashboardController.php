<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Hotel;
use App\Models\Subscription;

class DashboardController extends Controller
{
    public function index()
    {
        $kpis = [
            'hotels_total' => Hotel::count(),
            'hotels_active' => Hotel::where('estado', 'activo')->count(),
            'hotels_demo' => Hotel::where('estado', 'demo')->count(),
            'demos_expiring' => Hotel::where('estado', 'demo')
                ->whereNotNull('demo_expires_at')
                ->whereBetween('demo_expires_at', [now(), now()->addDays(7)])
                ->count(),
            'mrr' => Subscription::whereIn('estado', ['active', 'trialing'])->get()->sum(function ($sub) {
                return (int) (config('roomlyz.plans.'.$sub->plan.'.price') ?? 0);
            }),
        ];

        $recent = AuditLog::query()
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'kpis' => $kpis,
            'recent' => $recent,
        ]);
    }
}
