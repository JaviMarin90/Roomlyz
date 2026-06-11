<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\InvoiceService;
use App\Services\StripeBillingSyncService;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InvoiceAdminController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'concept' => ['nullable', 'in:subscription,recovery,other'],
        ]);

        $query = Invoice::query()->with('hotel:id,uuid,nombre');

        if ($q = $request->input('q')) {
            $query->where(function ($qq) use ($q) {
                $qq->where('number', 'LIKE', '%'.$q.'%')
                   ->orWhereHas('hotel', fn ($qh) => $qh->where('nombre', 'LIKE', '%'.$q.'%'));
            });
        }

        if ($concept = $request->input('concept')) {
            $query->where('concept', $concept);
        }

        $invoices = $query->orderByDesc('issued_at')->paginate(25)->withQueryString();

        return view('admin.invoices.index', [
            'invoices' => $invoices,
            'filters' => [
                'q' => $request->input('q'),
                'concept' => $request->input('concept'),
            ],
        ]);
    }

    /**
     * Regenera una factura con el MISMO número pero los importes correctos,
     * tomando el IVA REAL que cobró Stripe (arregla casos como reverse charge).
     */
    public function regenerate(
        Invoice $invoice,
        StripeService $stripe,
        StripeBillingSyncService $billingSync,
        InvoiceService $invoices,
    ) {
        $hotel = $invoice->hotel;

        // 1) Refresca los datos fiscales del cliente desde Stripe (país + VAT/VIES).
        if ($hotel) {
            $billingSync->sync($hotel);
            $invoice->setRelation('hotel', $hotel->refresh());
        }

        // 2) Importes reales desde Stripe (total + IVA cobrado). Si no hay factura
        //    de Stripe asociada, conservamos el total y se deduce el régimen.
        $totalCents = $invoice->total_cents;
        $taxCents = null;
        if ($invoice->stripe_invoice_id && ($si = $stripe->retrieveInvoice($invoice->stripe_invoice_id))) {
            $totalCents = (int) ($si->amount_paid ?? $si->total ?? $totalCents);
            $taxCents = $stripe->taxCentsFromInvoice($si);
        }

        $invoices->regenerate($invoice, $totalCents, $taxCents);

        return back()->with('flash_success', 'Factura '.$invoice->number.' regenerada con los importes correctos.');
    }

    /**
     * Descarga del PDF de la factura (el mismo archivo que se le adjunta al cliente).
     */
    public function download(Invoice $invoice)
    {
        if (! $invoice->pdf_path) {
            abort(404);
        }

        try {
            return Storage::disk('local')->download($invoice->pdf_path, 'Factura-'.$invoice->number.'.pdf');
        } catch (\Throwable $e) {
            abort(404);
        }
    }
}
