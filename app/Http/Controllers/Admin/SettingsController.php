<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Services\AuditService;
use App\Services\SettingsService;
use Illuminate\Http\Request;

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
            ],
        ]);
    }

    public function update(UpdateSettingsRequest $request)
    {
        $data = $request->validated();

        $this->settings->setMany([
            'booking_affiliate_id' => $data['booking_affiliate_id'] ?? null,
        ]);

        AuditService::log(
            accion: 'settings.update',
            datosNuevos: [
                'booking_affiliate_id' => ! empty($data['booking_affiliate_id']),
            ],
        );

        return redirect()
            ->route('admin.settings.edit')
            ->with('flash_success', __('admin.settings_saved'));
    }
}
