<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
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
