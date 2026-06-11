<?php

namespace App\Services;

use App\Models\Hotel;
use App\Models\Invoice;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Genera facturas legales en PDF para los cobros (suscripciones y pago único).
 *
 * Lógica IVA (acorde a Ley 37/1992 y Directiva 2006/112/CE):
 *  - Cliente con país ES                       → IVA 21% normal (es_iva)
 *  - Cliente UE con VAT válido en VIES         → exento, inversión sujeto pasivo (eu_reverse)
 *  - Cliente UE sin VAT o VAT inválido         → eu_no_vat (de momento aplicamos IVA español;
 *                                                idealmente OSS pero queda fuera de scope inicial)
 *  - Cliente fuera UE                          → exportación, exento (export)
 *
 * Requiere `composer require barryvdh/laravel-dompdf` para la generación de PDF.
 */
class InvoiceService
{
    /** Países que actualmente pertenecen a la UE para efectos VIES. */
    private const EU_COUNTRIES = [
        'AT','BE','BG','CY','CZ','DE','DK','EE','EL','ES','FI','FR',
        'HR','HU','IE','IT','LT','LU','LV','MT','NL','PL','PT','RO',
        'SE','SI','SK',
        'XI', // Irlanda del Norte
    ];

    /**
     * Crea una factura a partir de un cobro Stripe.
     *
     * @param  Hotel  $hotel
     * @param  array  $payload  Datos del cobro: {amount_cents_total, concept, plan, period_label,
     *                          period_start, period_end, stripe_payment_intent_id, stripe_invoice_id}
     */
    public function createFromPayment(Hotel $hotel, array $payload): Invoice
    {
        return DB::transaction(function () use ($hotel, $payload) {
            $now = now();
            $year = (int) $now->format('Y');

            // Próximo número correlativo del año (lockeado para evitar duplicados en concurrencia)
            $lastSeq = (int) Invoice::query()
                ->where('year', $year)
                ->lockForUpdate()
                ->max('seq');
            $seq = $lastSeq + 1;

            $prefix = (string) config('roomlyz.tax.invoice_prefix', 'RYZ');
            $number = sprintf('%s-%d-%05d', $prefix, $year, $seq);

            // Desglose de IVA: si Stripe nos dice cuánto IVA cobró, lo usamos tal cual
            // (la factura debe reflejar EXACTAMENTE lo cobrado). Si no, lo deducimos
            // por país/VIES como fallback.
            $totalCents = (int) $payload['amount_cents_total'];
            $taxFromStripe = array_key_exists('amount_cents_tax', $payload) ? (int) $payload['amount_cents_tax'] : null;
            [$regime, $rate, $subtotalCents, $taxCents] = $this->resolveTaxBreakdown($hotel, $totalCents, $taxFromStripe);

            // Snapshot del EMISOR: leemos primero del Setting (DB, editable desde admin)
            // y caemos al config() como fallback.
            $iss = $this->issuerSnapshot();

            $invoice = Invoice::create([
                'number' => $number,
                'year' => $year,
                'seq' => $seq,
                'hotel_id' => $hotel->id,

                'concept' => $payload['concept'] ?? 'subscription',
                'plan' => $payload['plan'] ?? null,
                'plan_interval' => $payload['plan_interval'] ?? null,
                'period_label' => $payload['period_label'] ?? null,
                'period_start' => $payload['period_start'] ?? null,
                'period_end' => $payload['period_end'] ?? null,

                'subtotal_cents' => $subtotalCents,
                'tax_cents' => $taxCents,
                'total_cents' => $totalCents,
                'currency' => 'EUR',
                'tax_regime' => $regime,
                'tax_rate_percent' => $rate,

                // Snapshot de los datos del cliente (inmutable)
                'billing_name' => $hotel->billing_name ?? $hotel->nombre,
                'billing_address' => $hotel->billing_address ?? '',
                'billing_city' => $hotel->billing_city ?? '',
                'billing_postal_code' => $hotel->billing_postal_code ?? '',
                'billing_country' => $hotel->billing_country ?? $hotel->pais ?? 'ES',
                'billing_vat' => $hotel->billing_vat,

                // Snapshot Roomlyz (inmutable) — leido del Setting o config.
                'issuer_name'       => $iss['company_name'],
                'issuer_legal_name' => $iss['legal_name'],
                'issuer_address'    => $iss['street'],          // compat con plantilla antigua
                'issuer_street'     => $iss['street'],
                'issuer_postal_code'=> $iss['postal_code'],
                'issuer_city'       => $iss['city'],
                'issuer_province'   => $iss['province'],
                'issuer_country'    => $iss['country'],
                'issuer_vat'        => $iss['legal_id'],
                'issuer_email'      => $iss['email'],

                'stripe_payment_intent_id' => $payload['stripe_payment_intent_id'] ?? null,
                'stripe_invoice_id' => $payload['stripe_invoice_id'] ?? null,

                'status' => 'paid',
                'issued_at' => $now,
                'paid_at' => $now,
            ]);

            // Generar PDF y guardarlo
            $pdfPath = $this->renderAndStorePdf($invoice);
            $invoice->update(['pdf_path' => $pdfPath]);

            AuditService::log(
                accion: 'invoice.create',
                hotelId: $hotel->id,
                datosNuevos: [
                    'number' => $invoice->number,
                    'total_cents' => $invoice->total_cents,
                    'tax_regime' => $invoice->tax_regime,
                ],
            );

            return $invoice->fresh();
        });
    }

    /**
     * Desglose de IVA de una factura.
     *  - Si $taxCents viene de Stripe (no null): es la verdad. base = total - iva,
     *    tasa = iva/base, y el régimen se etiqueta según país + si hubo IVA o no.
     *  - Si no hay dato de Stripe: se deduce por país/VIES (comportamiento antiguo).
     *
     * @return array{0:string,1:int,2:int,3:int}  [regime, rate_percent, subtotal_cents, tax_cents]
     */
    public function resolveTaxBreakdown(Hotel $hotel, int $totalCents, ?int $taxCents = null): array
    {
        if ($taxCents === null) {
            [$regime, $rate] = $this->resolveRegime($hotel);
            [$subtotal, $tax] = $this->splitTotal($totalCents, $rate);

            return [$regime, $rate, $subtotal, $tax];
        }

        $taxCents = max(0, $taxCents);
        $subtotalCents = max(0, $totalCents - $taxCents);
        $rate = $subtotalCents > 0 ? (int) round($taxCents * 100 / $subtotalCents) : 0;
        $regime = $this->regimeLabel($hotel, $taxCents > 0);

        return [$regime, $rate, $subtotalCents, $taxCents];
    }

    /**
     * Etiqueta legal del régimen según el país del cliente y si se cobró IVA.
     * (La TASA siempre la marca lo que cobró Stripe; esto es solo el texto legal.)
     */
    private function regimeLabel(Hotel $hotel, bool $taxCharged): string
    {
        $country = strtoupper((string) ($hotel->billing_country ?? $hotel->pais ?? 'ES'));
        $companyCountry = strtoupper((string) config('roomlyz.tax.company_country', 'ES'));

        if ($taxCharged) {
            // Se cobró IVA: nacional, o IVA español a un consumidor UE sin VAT válido.
            return $country === $companyCountry ? 'es_iva' : 'eu_no_vat';
        }
        // Sin IVA cobrado:
        if ($country !== $companyCountry && in_array($country, self::EU_COUNTRIES, true)) {
            return 'eu_reverse'; // UE con VAT válido → inversión del sujeto pasivo
        }
        if (! in_array($country, self::EU_COUNTRIES, true)) {
            return 'export'; // fuera de la UE
        }
        return 'es_iva'; // caso residual (España sin IVA: no debería darse)
    }

    /**
     * Regenera una factura YA existente con los importes correctos (sin cambiar su
     * número). Recalcula el desglose con el IVA real de Stripe, refresca el snapshot
     * del cliente y del emisor, y vuelve a generar el PDF.
     */
    public function regenerate(Invoice $invoice, int $totalCents, ?int $taxCents): Invoice
    {
        $hotel = $invoice->hotel;
        [$regime, $rate, $subtotalCents, $tax] = $this->resolveTaxBreakdown($hotel, $totalCents, $taxCents);
        $iss = $this->issuerSnapshot();

        $invoice->update([
            'subtotal_cents' => $subtotalCents,
            'tax_cents' => $tax,
            'total_cents' => $totalCents,
            'tax_regime' => $regime,
            'tax_rate_percent' => $rate,

            // Refrescamos el snapshot del cliente (por si se sincronizó país/VAT).
            'billing_name' => $hotel->billing_name ?? $hotel->nombre,
            'billing_address' => $hotel->billing_address ?? '',
            'billing_city' => $hotel->billing_city ?? '',
            'billing_postal_code' => $hotel->billing_postal_code ?? '',
            'billing_country' => $hotel->billing_country ?? $hotel->pais ?? 'ES',
            'billing_vat' => $hotel->billing_vat,

            // Y el del emisor (por si cambiaron los datos fiscales en Ajustes).
            'issuer_name'        => $iss['company_name'],
            'issuer_legal_name'  => $iss['legal_name'],
            'issuer_address'     => $iss['street'],
            'issuer_street'      => $iss['street'],
            'issuer_postal_code' => $iss['postal_code'],
            'issuer_city'        => $iss['city'],
            'issuer_province'    => $iss['province'],
            'issuer_country'     => $iss['country'],
            'issuer_vat'         => $iss['legal_id'],
            'issuer_email'       => $iss['email'],
        ]);

        $pdfPath = $this->renderAndStorePdf($invoice->fresh());
        $invoice->update(['pdf_path' => $pdfPath]);

        AuditService::log(
            accion: 'invoice.regenerate',
            hotelId: $hotel->id,
            datosNuevos: [
                'number' => $invoice->number,
                'total_cents' => $totalCents,
                'tax_cents' => $tax,
                'tax_regime' => $regime,
            ],
        );

        return $invoice->fresh();
    }

    /**
     * Determina el régimen fiscal aplicable y la tasa de IVA según país + VIES.
     *
     * @return array{0:string,1:int}  [regime, rate_percent]
     */
    public function resolveRegime(Hotel $hotel): array
    {
        $country = strtoupper((string) ($hotel->billing_country ?? $hotel->pais ?? 'ES'));
        $companyCountry = strtoupper((string) config('roomlyz.tax.company_country', 'ES'));

        // Cliente en mismo país que emisor (España) → IVA normal
        if ($country === $companyCountry) {
            return ['es_iva', (int) config('roomlyz.tax.es_iva_rate', 21)];
        }

        // UE
        if (in_array($country, self::EU_COUNTRIES, true)) {
            // UE con VIES válido → inversión sujeto pasivo (exento)
            if ($hotel->billing_vat_vies_valid) {
                return ['eu_reverse', 0];
            }
            // UE sin VIES → de momento aplicamos IVA español (deberíamos usar OSS por país)
            // TODO: integrar régimen OSS para vender a particulares UE >10k€
            return ['eu_no_vat', (int) config('roomlyz.tax.es_iva_rate', 21)];
        }

        // Fuera UE → exportación
        return ['export', 0];
    }

    /**
     * Devuelve el snapshot completo del emisor leyendo del Setting (DB, editable
     * desde /ajustes del admin) y cayendo a config('roomlyz.tax') como fallback.
     */
    public function issuerSnapshot(): array
    {
        return [
            'company_name' => (string) Setting::get('tax.company_name', config('roomlyz.tax.company_name', 'Roomlyz')),
            'legal_name'   => (string) Setting::get('tax.legal_name', ''),
            'legal_id'     => (string) Setting::get('tax.legal_id', config('roomlyz.tax.company_vat', '')),
            'street'       => (string) Setting::get('tax.street', config('roomlyz.tax.company_address', '')),
            'postal_code'  => (string) Setting::get('tax.postal_code', ''),
            'city'         => (string) Setting::get('tax.city', ''),
            'province'     => (string) Setting::get('tax.province', ''),
            'country'      => (string) Setting::get('tax.country', config('roomlyz.tax.company_country', 'ES')),
            'email'        => (string) Setting::get('tax.email', ''),
        ];
    }

    /**
     * Dado un total IVA incluido y la tasa, devuelve [subtotal_cents, tax_cents].
     */
    private function splitTotal(int $totalCents, int $ratePercent): array
    {
        if ($ratePercent === 0) {
            return [$totalCents, 0];
        }

        $subtotalCents = (int) round($totalCents * 100 / (100 + $ratePercent));
        $taxCents = $totalCents - $subtotalCents;

        return [$subtotalCents, $taxCents];
    }

    /**
     * Renderiza el PDF de la factura usando la vista invoice.pdf.blade.php
     * y lo guarda en storage/app/private/invoices/{year}/{number}.pdf.
     */
    private function renderAndStorePdf(Invoice $invoice): string
    {
        $relative = 'invoices/'.$invoice->year.'/'.$invoice->number.'.pdf';

        $pdf = Pdf::loadView('invoice.pdf', [
            'invoice' => $invoice,
            'hotel' => $invoice->hotel,
        ])->setPaper('A4');

        Storage::disk('local')->put($relative, $pdf->output());

        return $relative;
    }
}
