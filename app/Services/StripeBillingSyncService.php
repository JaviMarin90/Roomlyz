<?php

namespace App\Services;

use App\Models\Hotel;
use Illuminate\Support\Facades\Log;

/**
 * Sincroniza los datos fiscales del hotel (nombre, dirección, país y VAT) desde
 * el Customer de Stripe. Si tiene un EU VAT, lo valida contra VIES.
 *
 * Lo usan el webhook de Stripe (al cobrar) y la regeneración de facturas (admin).
 */
class StripeBillingSyncService
{
    public function __construct(
        private StripeService $stripe,
        private ViesService $vies,
    ) {
    }

    public function sync(Hotel $hotel): void
    {
        if (! $hotel->stripe_customer_id) {
            return;
        }

        try {
            $customer = $this->stripe->client()->customers->retrieve(
                $hotel->stripe_customer_id,
                ['expand' => ['tax_ids']]
            );
        } catch (\Throwable $e) {
            Log::warning('No se pudo sincronizar customer Stripe', [
                'hotel' => $hotel->id, 'err' => $e->getMessage(),
            ]);
            return;
        }

        $update = [];

        if (! empty($customer->name)) {
            $update['billing_name'] = $customer->name;
        }

        $address = $customer->address ?? null;
        if ($address) {
            $line = trim(($address->line1 ?? '').' '.($address->line2 ?? ''));
            if ($line !== '') {
                $update['billing_address'] = $line;
            }
            if (! empty($address->city)) {
                $update['billing_city'] = $address->city;
            }
            if (! empty($address->postal_code)) {
                $update['billing_postal_code'] = $address->postal_code;
            }
            if (! empty($address->country)) {
                $update['billing_country'] = strtoupper($address->country);
            }
        }

        // Tax IDs: tomamos el primero de tipo eu_vat o es_cif.
        $taxIds = $customer->tax_ids->data ?? [];
        foreach ($taxIds as $taxId) {
            $type = $taxId->type ?? null;
            $value = $taxId->value ?? null;
            if (! $value) {
                continue;
            }
            if (in_array($type, ['eu_vat', 'es_cif'], true)) {
                $update['billing_vat'] = $value;

                if ($type === 'eu_vat') {
                    $vies = $this->vies->validate($value);
                    $update['billing_vat_vies_valid'] = $vies['valid'];
                    $update['billing_vat_checked_at'] = now();
                }
                break;
            }
        }

        if (! empty($update)) {
            $hotel->update($update);
        }
    }
}
