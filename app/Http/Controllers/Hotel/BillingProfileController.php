<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Services\AdminNotificationService;
use App\Services\ViesService;
use Illuminate\Http\Request;

class BillingProfileController extends Controller
{
    public function __construct(private ViesService $vies)
    {
    }

    public function edit(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;
        return view('hotel.billing.profile', ['hotel' => $hotel]);
    }

    public function update(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;

        $data = $request->validate([
            'billing_name' => ['required', 'string', 'min:2', 'max:191'],
            'billing_address' => ['required', 'string', 'max:255'],
            'billing_city' => ['required', 'string', 'max:100'],
            'billing_postal_code' => ['required', 'string', 'max:20'],
            'billing_country' => ['required', 'string', 'size:2'],
            'billing_vat' => ['nullable', 'string', 'max:32', 'regex:/^[A-Z]{2}[A-Z0-9]{2,13}$/i'],
        ], [
            'billing_vat.regex' => 'El número de IVA/VAT debe empezar por código de país (ES, IT, FR...) seguido del número.',
        ]);

        $data['billing_country'] = strtoupper($data['billing_country']);
        $data['billing_vat'] = $data['billing_vat'] ? strtoupper(str_replace(' ', '', $data['billing_vat'])) : null;

        // Si es VAT europeo, validamos contra VIES (no bloqueante)
        if ($data['billing_vat'] && $this->isEuVat($data['billing_vat'])) {
            $viesResult = $this->vies->validate($data['billing_vat']);
            $data['billing_vat_vies_valid'] = (bool) $viesResult['valid'];
            $data['billing_vat_checked_at'] = now();
        } else {
            $data['billing_vat_vies_valid'] = false;
            $data['billing_vat_checked_at'] = null;
        }

        $hotel->update($data);

        // Avisa al admin solo si cambiaron datos fiscales reales (no validaciones VIES).
        if ($hotel->wasChanged(['billing_name', 'billing_address', 'billing_city', 'billing_postal_code', 'billing_country', 'billing_vat'])) {
            AdminNotificationService::fiscalUpdated($hotel);
        }

        return redirect()->route('hotel.billing.profile.edit')
            ->with('flash_success', 'Datos de facturación actualizados. Se aplicarán en las próximas facturas.');
    }

    private function isEuVat(string $vat): bool
    {
        $euCountries = ['AT','BE','BG','CY','CZ','DE','DK','EE','EL','GR','ES','FI','FR','HR','HU','IE','IT','LT','LU','LV','MT','NL','PL','PT','RO','SE','SI','SK'];
        return in_array(substr($vat, 0, 2), $euCountries, true);
    }
}
